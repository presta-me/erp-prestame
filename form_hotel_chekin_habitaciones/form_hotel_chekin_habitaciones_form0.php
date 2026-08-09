<?php
class form_hotel_chekin_habitaciones_form extends form_hotel_chekin_habitaciones_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " hotel_chekin_habitaciones"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " hotel_chekin_habitaciones"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_hotel_chekin_habitaciones/form_hotel_chekin_habitaciones_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_hotel_chekin_habitaciones_sajax_js.php");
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

 function autoreload_frame() {
  parent.document.getElementById("nmsc_iframe_liga_form_hotel_chekin_habitaciones").contentDocument.location.reload(true);
 } // autoreload_frame

 function refresh_consolidado() {
  parent.document.getElementById("nmsc_iframe_liga_grid_hotel_checkin_totales").contentDocument.location.reload(true);
 } // refresh_consolidado
<?php

include_once('form_hotel_chekin_habitaciones_jquery.php');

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

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_hotel_chekin_habitaciones_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_hotel_chekin_habitaciones'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_hotel_chekin_habitaciones'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " hotel_chekin_habitaciones"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " hotel_chekin_habitaciones"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_']))
   {
       $this->nmgp_cmp_hidden['id_'] = 'off';
   }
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
   <?php if (isset($this->nmgp_cmp_hidden['habitacion_id_']) && $this->nmgp_cmp_hidden['habitacion_id_'] == 'off') { $sStyleHidden_habitacion_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['habitacion_id_']) || $this->nmgp_cmp_hidden['habitacion_id_'] == 'on') {
      if (!isset($this->nm_new_label['habitacion_id_'])) {
          $this->nm_new_label['habitacion_id_'] = "Habitación"; } ?>

    <TD class="scFormLabelOddMult css_habitacion_id__label" id="hidden_field_label_habitacion_id_" style="<?php echo $sStyleHidden_habitacion_id_; ?>" > <?php echo $this->nm_new_label['habitacion_id_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tarifa_id_']) && $this->nmgp_cmp_hidden['tarifa_id_'] == 'off') { $sStyleHidden_tarifa_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tarifa_id_']) || $this->nmgp_cmp_hidden['tarifa_id_'] == 'on') {
      if (!isset($this->nm_new_label['tarifa_id_'])) {
          $this->nm_new_label['tarifa_id_'] = "Tarifa"; } ?>

    <TD class="scFormLabelOddMult css_tarifa_id__label" id="hidden_field_label_tarifa_id_" style="<?php echo $sStyleHidden_tarifa_id_; ?>" > <?php echo $this->nm_new_label['tarifa_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['hab_ppal_']) && $this->nmgp_cmp_hidden['hab_ppal_'] == 'off') { $sStyleHidden_hab_ppal_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['hab_ppal_']) || $this->nmgp_cmp_hidden['hab_ppal_'] == 'on') {
      if (!isset($this->nm_new_label['hab_ppal_'])) {
          $this->nm_new_label['hab_ppal_'] = "¿Es principal?"; } ?>

    <TD class="scFormLabelOddMult css_hab_ppal__label" id="hidden_field_label_hab_ppal_" style="<?php echo $sStyleHidden_hab_ppal_; ?>" > <?php echo $this->nm_new_label['hab_ppal_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_noches_']) && $this->nmgp_cmp_hidden['cantidad_noches_'] == 'off') { $sStyleHidden_cantidad_noches_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_noches_']) || $this->nmgp_cmp_hidden['cantidad_noches_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_noches_'])) {
          $this->nm_new_label['cantidad_noches_'] = "Cantidad Noches"; } ?>

    <TD class="scFormLabelOddMult css_cantidad_noches__label" id="hidden_field_label_cantidad_noches_" style="<?php echo $sStyleHidden_cantidad_noches_; ?>" > <?php echo $this->nm_new_label['cantidad_noches_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tarifa_']) && $this->nmgp_cmp_hidden['tarifa_'] == 'off') { $sStyleHidden_tarifa_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tarifa_']) || $this->nmgp_cmp_hidden['tarifa_'] == 'on') {
      if (!isset($this->nm_new_label['tarifa_'])) {
          $this->nm_new_label['tarifa_'] = "Valor"; } ?>

    <TD class="scFormLabelOddMult css_tarifa__label" id="hidden_field_label_tarifa_" style="<?php echo $sStyleHidden_tarifa_; ?>" > <?php echo $this->nm_new_label['tarifa_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sStyleHidden_iva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['iva_']) || $this->nmgp_cmp_hidden['iva_'] == 'on') {
      if (!isset($this->nm_new_label['iva_'])) {
          $this->nm_new_label['iva_'] = "Iva"; } ?>

    <TD class="scFormLabelOddMult css_iva__label" id="hidden_field_label_iva_" style="<?php echo $sStyleHidden_iva_; ?>" > <?php echo $this->nm_new_label['iva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sStyleHidden_total_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['total_']) || $this->nmgp_cmp_hidden['total_'] == 'on') {
      if (!isset($this->nm_new_label['total_'])) {
          $this->nm_new_label['total_'] = "Total"; } ?>

    <TD class="scFormLabelOddMult css_total__label" id="hidden_field_label_total_" style="<?php echo $sStyleHidden_total_; ?>" > <?php echo $this->nm_new_label['total_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['habitacion_master_id_']) && $this->nmgp_cmp_hidden['habitacion_master_id_'] == 'off') { $sStyleHidden_habitacion_master_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['habitacion_master_id_']) || $this->nmgp_cmp_hidden['habitacion_master_id_'] == 'on') {
      if (!isset($this->nm_new_label['habitacion_master_id_'])) {
          $this->nm_new_label['habitacion_master_id_'] = "Pertenece a"; } ?>

    <TD class="scFormLabelOddMult css_habitacion_master_id__label" id="hidden_field_label_habitacion_master_id_" style="<?php echo $sStyleHidden_habitacion_master_id_; ?>" > <?php echo $this->nm_new_label['habitacion_master_id_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="<?php echo $sStyleHidden_id_; ?>" > <?php echo $this->nm_new_label['id_'] ?> </TD>
   <?php }?>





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
       $iStart = sizeof($this->form_vert_form_hotel_chekin_habitaciones);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_hotel_chekin_habitaciones = $this->form_vert_form_hotel_chekin_habitaciones;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_hotel_chekin_habitaciones))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_hotel_chekin_habitaciones as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->chekin_id_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['chekin_id_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['habitacion_id_'] = true;
           $this->nmgp_cmp_readonly['tarifa_id_'] = true;
           $this->nmgp_cmp_readonly['hab_ppal_'] = true;
           $this->nmgp_cmp_readonly['cantidad_noches_'] = true;
           $this->nmgp_cmp_readonly['tarifa_'] = true;
           $this->nmgp_cmp_readonly['iva_'] = true;
           $this->nmgp_cmp_readonly['total_'] = true;
           $this->nmgp_cmp_readonly['habitacion_master_id_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['habitacion_id_']) || $this->nmgp_cmp_readonly['habitacion_id_'] != "on") {$this->nmgp_cmp_readonly['habitacion_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tarifa_id_']) || $this->nmgp_cmp_readonly['tarifa_id_'] != "on") {$this->nmgp_cmp_readonly['tarifa_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['hab_ppal_']) || $this->nmgp_cmp_readonly['hab_ppal_'] != "on") {$this->nmgp_cmp_readonly['hab_ppal_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_noches_']) || $this->nmgp_cmp_readonly['cantidad_noches_'] != "on") {$this->nmgp_cmp_readonly['cantidad_noches_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tarifa_']) || $this->nmgp_cmp_readonly['tarifa_'] != "on") {$this->nmgp_cmp_readonly['tarifa_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['iva_']) || $this->nmgp_cmp_readonly['iva_'] != "on") {$this->nmgp_cmp_readonly['iva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['total_']) || $this->nmgp_cmp_readonly['total_'] != "on") {$this->nmgp_cmp_readonly['total_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['habitacion_master_id_']) || $this->nmgp_cmp_readonly['habitacion_master_id_'] != "on") {$this->nmgp_cmp_readonly['habitacion_master_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->habitacion_id_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['habitacion_id_']; 
       $habitacion_id_ = $this->habitacion_id_; 
       $sStyleHidden_habitacion_id_ = '';
       if (isset($sCheckRead_habitacion_id_))
       {
           unset($sCheckRead_habitacion_id_);
       }
       if (isset($this->nmgp_cmp_readonly['habitacion_id_']))
       {
           $sCheckRead_habitacion_id_ = $this->nmgp_cmp_readonly['habitacion_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['habitacion_id_']) && $this->nmgp_cmp_hidden['habitacion_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['habitacion_id_']);
           $sStyleHidden_habitacion_id_ = 'display: none;';
       }
       $bTestReadOnly_habitacion_id_ = true;
       $sStyleReadLab_habitacion_id_ = 'display: none;';
       $sStyleReadInp_habitacion_id_ = '';
       if (isset($this->nmgp_cmp_readonly['habitacion_id_']) && $this->nmgp_cmp_readonly['habitacion_id_'] == 'on')
       {
           $bTestReadOnly_habitacion_id_ = false;
           unset($this->nmgp_cmp_readonly['habitacion_id_']);
           $sStyleReadLab_habitacion_id_ = '';
           $sStyleReadInp_habitacion_id_ = 'display: none;';
       }
       $this->tarifa_id_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['tarifa_id_']; 
       $tarifa_id_ = $this->tarifa_id_; 
       $sStyleHidden_tarifa_id_ = '';
       if (isset($sCheckRead_tarifa_id_))
       {
           unset($sCheckRead_tarifa_id_);
       }
       if (isset($this->nmgp_cmp_readonly['tarifa_id_']))
       {
           $sCheckRead_tarifa_id_ = $this->nmgp_cmp_readonly['tarifa_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['tarifa_id_']) && $this->nmgp_cmp_hidden['tarifa_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tarifa_id_']);
           $sStyleHidden_tarifa_id_ = 'display: none;';
       }
       $bTestReadOnly_tarifa_id_ = true;
       $sStyleReadLab_tarifa_id_ = 'display: none;';
       $sStyleReadInp_tarifa_id_ = '';
       if (isset($this->nmgp_cmp_readonly['tarifa_id_']) && $this->nmgp_cmp_readonly['tarifa_id_'] == 'on')
       {
           $bTestReadOnly_tarifa_id_ = false;
           unset($this->nmgp_cmp_readonly['tarifa_id_']);
           $sStyleReadLab_tarifa_id_ = '';
           $sStyleReadInp_tarifa_id_ = 'display: none;';
       }
       $this->hab_ppal_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['hab_ppal_']; 
       $hab_ppal_ = $this->hab_ppal_; 
       $sStyleHidden_hab_ppal_ = '';
       if (isset($sCheckRead_hab_ppal_))
       {
           unset($sCheckRead_hab_ppal_);
       }
       if (isset($this->nmgp_cmp_readonly['hab_ppal_']))
       {
           $sCheckRead_hab_ppal_ = $this->nmgp_cmp_readonly['hab_ppal_'];
       }
       if (isset($this->nmgp_cmp_hidden['hab_ppal_']) && $this->nmgp_cmp_hidden['hab_ppal_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['hab_ppal_']);
           $sStyleHidden_hab_ppal_ = 'display: none;';
       }
       $bTestReadOnly_hab_ppal_ = true;
       $sStyleReadLab_hab_ppal_ = 'display: none;';
       $sStyleReadInp_hab_ppal_ = '';
       if (isset($this->nmgp_cmp_readonly['hab_ppal_']) && $this->nmgp_cmp_readonly['hab_ppal_'] == 'on')
       {
           $bTestReadOnly_hab_ppal_ = false;
           unset($this->nmgp_cmp_readonly['hab_ppal_']);
           $sStyleReadLab_hab_ppal_ = '';
           $sStyleReadInp_hab_ppal_ = 'display: none;';
       }
       $this->cantidad_noches_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['cantidad_noches_']; 
       $cantidad_noches_ = $this->cantidad_noches_; 
       $sStyleHidden_cantidad_noches_ = '';
       if (isset($sCheckRead_cantidad_noches_))
       {
           unset($sCheckRead_cantidad_noches_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_noches_']))
       {
           $sCheckRead_cantidad_noches_ = $this->nmgp_cmp_readonly['cantidad_noches_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_noches_']) && $this->nmgp_cmp_hidden['cantidad_noches_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_noches_']);
           $sStyleHidden_cantidad_noches_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_noches_ = true;
       $sStyleReadLab_cantidad_noches_ = 'display: none;';
       $sStyleReadInp_cantidad_noches_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_noches_']) && $this->nmgp_cmp_readonly['cantidad_noches_'] == 'on')
       {
           $bTestReadOnly_cantidad_noches_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_noches_']);
           $sStyleReadLab_cantidad_noches_ = '';
           $sStyleReadInp_cantidad_noches_ = 'display: none;';
       }
       $this->tarifa_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['tarifa_']; 
       $tarifa_ = $this->tarifa_; 
       $sStyleHidden_tarifa_ = '';
       if (isset($sCheckRead_tarifa_))
       {
           unset($sCheckRead_tarifa_);
       }
       if (isset($this->nmgp_cmp_readonly['tarifa_']))
       {
           $sCheckRead_tarifa_ = $this->nmgp_cmp_readonly['tarifa_'];
       }
       if (isset($this->nmgp_cmp_hidden['tarifa_']) && $this->nmgp_cmp_hidden['tarifa_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tarifa_']);
           $sStyleHidden_tarifa_ = 'display: none;';
       }
       $bTestReadOnly_tarifa_ = true;
       $sStyleReadLab_tarifa_ = 'display: none;';
       $sStyleReadInp_tarifa_ = '';
       if (isset($this->nmgp_cmp_readonly['tarifa_']) && $this->nmgp_cmp_readonly['tarifa_'] == 'on')
       {
           $bTestReadOnly_tarifa_ = false;
           unset($this->nmgp_cmp_readonly['tarifa_']);
           $sStyleReadLab_tarifa_ = '';
           $sStyleReadInp_tarifa_ = 'display: none;';
       }
       $this->iva_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['iva_']; 
       $iva_ = $this->iva_; 
       $sStyleHidden_iva_ = '';
       if (isset($sCheckRead_iva_))
       {
           unset($sCheckRead_iva_);
       }
       if (isset($this->nmgp_cmp_readonly['iva_']))
       {
           $sCheckRead_iva_ = $this->nmgp_cmp_readonly['iva_'];
       }
       if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['iva_']);
           $sStyleHidden_iva_ = 'display: none;';
       }
       $bTestReadOnly_iva_ = true;
       $sStyleReadLab_iva_ = 'display: none;';
       $sStyleReadInp_iva_ = '';
       if (isset($this->nmgp_cmp_readonly['iva_']) && $this->nmgp_cmp_readonly['iva_'] == 'on')
       {
           $bTestReadOnly_iva_ = false;
           unset($this->nmgp_cmp_readonly['iva_']);
           $sStyleReadLab_iva_ = '';
           $sStyleReadInp_iva_ = 'display: none;';
       }
       $this->total_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['total_']; 
       $total_ = $this->total_; 
       $sStyleHidden_total_ = '';
       if (isset($sCheckRead_total_))
       {
           unset($sCheckRead_total_);
       }
       if (isset($this->nmgp_cmp_readonly['total_']))
       {
           $sCheckRead_total_ = $this->nmgp_cmp_readonly['total_'];
       }
       if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['total_']);
           $sStyleHidden_total_ = 'display: none;';
       }
       $bTestReadOnly_total_ = true;
       $sStyleReadLab_total_ = 'display: none;';
       $sStyleReadInp_total_ = '';
       if (isset($this->nmgp_cmp_readonly['total_']) && $this->nmgp_cmp_readonly['total_'] == 'on')
       {
           $bTestReadOnly_total_ = false;
           unset($this->nmgp_cmp_readonly['total_']);
           $sStyleReadLab_total_ = '';
           $sStyleReadInp_total_ = 'display: none;';
       }
       $this->habitacion_master_id_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['habitacion_master_id_']; 
       $habitacion_master_id_ = $this->habitacion_master_id_; 
       $sStyleHidden_habitacion_master_id_ = '';
       if (isset($sCheckRead_habitacion_master_id_))
       {
           unset($sCheckRead_habitacion_master_id_);
       }
       if (isset($this->nmgp_cmp_readonly['habitacion_master_id_']))
       {
           $sCheckRead_habitacion_master_id_ = $this->nmgp_cmp_readonly['habitacion_master_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['habitacion_master_id_']) && $this->nmgp_cmp_hidden['habitacion_master_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['habitacion_master_id_']);
           $sStyleHidden_habitacion_master_id_ = 'display: none;';
       }
       $bTestReadOnly_habitacion_master_id_ = true;
       $sStyleReadLab_habitacion_master_id_ = 'display: none;';
       $sStyleReadInp_habitacion_master_id_ = '';
       if (isset($this->nmgp_cmp_readonly['habitacion_master_id_']) && $this->nmgp_cmp_readonly['habitacion_master_id_'] == 'on')
       {
           $bTestReadOnly_habitacion_master_id_ = false;
           unset($this->nmgp_cmp_readonly['habitacion_master_id_']);
           $sStyleReadLab_habitacion_master_id_ = '';
           $sStyleReadInp_habitacion_master_id_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_hotel_chekin_habitaciones[$sc_seq_vert]['id_']; 
       $id_ = $this->id_; 
       if (!isset($this->nmgp_cmp_hidden['id_']))
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }
       $sStyleHidden_id_ = '';
       if (isset($sCheckRead_id_))
       {
           unset($sCheckRead_id_);
       }
       if (isset($this->nmgp_cmp_readonly['id_']))
       {
           $sCheckRead_id_ = $this->nmgp_cmp_readonly['id_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_']);
           $sStyleHidden_id_ = 'display: none;';
       }
       $bTestReadOnly_id_ = true;
       $sStyleReadLab_id_ = 'display: none;';
       $sStyleReadInp_id_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_"]) &&  $this->nmgp_cmp_readonly["id_"] == "on"))
       {
           $bTestReadOnly_id_ = false;
           unset($this->nmgp_cmp_readonly['id_']);
           $sStyleReadLab_id_ = '';
           $sStyleReadInp_id_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_hotel_chekin_habitaciones_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_hotel_chekin_habitaciones_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_hotel_chekin_habitaciones_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_hotel_chekin_habitaciones_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_hotel_chekin_habitaciones_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_hotel_chekin_habitaciones_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['habitacion_id_']) && $this->nmgp_cmp_hidden['habitacion_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habitacion_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->habitacion_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_habitacion_id__line" id="hidden_field_data_habitacion_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_habitacion_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_habitacion_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_habitacion_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habitacion_id_"]) &&  $this->nmgp_cmp_readonly["habitacion_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_'] = array(); 
    }

   $old_value_cantidad_noches_ = $this->cantidad_noches_;
   $old_value_tarifa_ = $this->tarifa_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_cantidad_noches_ = $this->cantidad_noches_;
   $unformatted_value_tarifa_ = $this->tarifa_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT data.id, data.titulo  FROM  (SELECT id, titulo FROM      (SELECT  	hh.id as id, 	CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo, 	CONCAT(             (COALESCE((SELECT hr.estado as est  	    FROM hotel_reservas hr  	    WHERE                  hr.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_reserva_habitaciones WHERE reserva_id = hr.id) AND 		((hr.fecha_ingreso BETWEEN '" . $_SESSION['fecha_in'] . "' AND '" . $_SESSION['fecha_fi'] . "') OR 		(hr.fecha_salida BETWEEN '" . $_SESSION['fecha_in'] . "' AND '" . $_SESSION['fecha_fi'] . "') OR 		(('" . $_SESSION['fecha_in'] . "' >= hr.fecha_ingreso) AND  		('" . $_SESSION['fecha_fi'] . "' <= hr.fecha_salida))) LIMIT 1), 0)), 	    (COALESCE((SELECT hc.estado as estado_checkin  	    FROM hotel_checkin hc  	    WHERE  	       	hc.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = hc.id) AND  		((hc.fecha_entrada BETWEEN '" . $_SESSION['fecha_in'] . "' AND '" . $_SESSION['fecha_fi'] . "') OR 		(hc.fecha_salida BETWEEN '" . $_SESSION['fecha_in'] . "' AND '" . $_SESSION['fecha_fi'] . "') OR 		(('" . $_SESSION['fecha_in'] . "' >= hc.fecha_entrada) AND  		('" . $_SESSION['fecha_fi'] . "' <= hc.fecha_salida))) LIMIT 1), 0))) AS estado     FROM  	hotel_habitaciones hh     WHERE         hh.centro_costo = '" . $_SESSION['usr_centrocostos'] . "' AND estado = 0 ORDER BY es_opcional asc, codigo) AS habitaciones WHERE estado in (30, 22, 00, 02) UNION SELECT  habitacion_id AS id,      (SELECT CONCAT(hha.codigo, ' - ', hha.descripcion) FROM hotel_habitaciones hha WHERE id = hch.habitacion_id)  FROM      hotel_chekin_habitaciones hch WHERE chekin_id = '" . $_SESSION['checkin_id'] . "') as data";

   $this->cantidad_noches_ = $old_value_cantidad_noches_;
   $this->tarifa_ = $old_value_tarifa_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_id_'][] = $rs->fields[0];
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
   $habitacion_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitacion_id__1))
          {
              foreach ($this->habitacion_id__1 as $tmp_habitacion_id_)
              {
                  if (trim($tmp_habitacion_id_) === trim($cadaselect[1])) { $habitacion_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitacion_id_) === trim($cadaselect[1])) { $habitacion_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habitacion_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($habitacion_id_) . "\">" . $habitacion_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habitacion_id_();
   $x = 0 ; 
   $habitacion_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitacion_id__1))
          {
              foreach ($this->habitacion_id__1 as $tmp_habitacion_id_)
              {
                  if (trim($tmp_habitacion_id_) === trim($cadaselect[1])) { $habitacion_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitacion_id_) === trim($cadaselect[1])) { $habitacion_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habitacion_id__look))
          {
              $habitacion_id__look = $this->habitacion_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habitacion_id_" . $sc_seq_vert . "\" class=\"css_habitacion_id__line\" style=\"" .  $sStyleReadLab_habitacion_id_ . "\">" . $this->form_format_readonly("habitacion_id_", $this->form_encode_input($habitacion_id__look)) . "</span><span id=\"id_read_off_habitacion_id_" . $sc_seq_vert . "\" class=\"css_read_off_habitacion_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habitacion_id_ . "\">";
   echo " <span id=\"idAjaxSelect_habitacion_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_habitacion_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habitacion_id_" . $sc_seq_vert . "\" name=\"habitacion_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habitacion_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habitacion_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habitacion_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habitacion_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tarifa_id_']) && $this->nmgp_cmp_hidden['tarifa_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tarifa_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tarifa_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tarifa_id__line" id="hidden_field_data_tarifa_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tarifa_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tarifa_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tarifa_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tarifa_id_"]) &&  $this->nmgp_cmp_readonly["tarifa_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_'] = array(); 
    }

   $old_value_cantidad_noches_ = $this->cantidad_noches_;
   $old_value_tarifa_ = $this->tarifa_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_cantidad_noches_ = $this->cantidad_noches_;
   $unformatted_value_tarifa_ = $this->tarifa_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_id_ = $this->id_;

      $hab_ppal__val_str = str_replace("'", "", $hab_ppal__val_str);
   $hab_ppal__val_str = "";
   if (!empty($this->hab_ppal_))
   {
       if (is_array($this->hab_ppal_))
       {
           $Tmp_array = $this->hab_ppal_;
       }
       else
       {
           $Tmp_array = explode(";", $this->hab_ppal_);
       }
       $hab_ppal__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hab_ppal__val_str)
          {
             $hab_ppal__val_str .= ", ";
          }
          $hab_ppal__val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT     idarticulo,     CONCAT(referencia_anter, ' - ', nombre)  FROM      articulo  WHERE FIND_IN_SET(idarticulo, (select tarifas_habitaciones from hotel_config))";

   $this->cantidad_noches_ = $old_value_cantidad_noches_;
   $this->tarifa_ = $old_value_tarifa_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_tarifa_id_'][] = $rs->fields[0];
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
   $tarifa_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_id__1))
          {
              foreach ($this->tarifa_id__1 as $tmp_tarifa_id_)
              {
                  if (trim($tmp_tarifa_id_) === trim($cadaselect[1])) { $tarifa_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_id_) === trim($cadaselect[1])) { $tarifa_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tarifa_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tarifa_id_) . "\">" . $tarifa_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tarifa_id_();
   $x = 0 ; 
   $tarifa_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_id__1))
          {
              foreach ($this->tarifa_id__1 as $tmp_tarifa_id_)
              {
                  if (trim($tmp_tarifa_id_) === trim($cadaselect[1])) { $tarifa_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_id_) === trim($cadaselect[1])) { $tarifa_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tarifa_id__look))
          {
              $tarifa_id__look = $this->tarifa_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tarifa_id_" . $sc_seq_vert . "\" class=\"css_tarifa_id__line\" style=\"" .  $sStyleReadLab_tarifa_id_ . "\">" . $this->form_format_readonly("tarifa_id_", $this->form_encode_input($tarifa_id__look)) . "</span><span id=\"id_read_off_tarifa_id_" . $sc_seq_vert . "\" class=\"css_read_off_tarifa_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tarifa_id_ . "\">";
   echo " <span id=\"idAjaxSelect_tarifa_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_tarifa_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tarifa_id_" . $sc_seq_vert . "\" name=\"tarifa_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tarifa_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tarifa_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tarifa_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tarifa_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['hab_ppal_']) && $this->nmgp_cmp_hidden['hab_ppal_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="hab_ppal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->hab_ppal_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->hab_ppal__1 = explode(";", trim($this->hab_ppal_));
  } 
  else
  {
      if (empty($this->hab_ppal_))
      {
          $this->hab_ppal__1= array(); 
          $this->hab_ppal_= "";
      } 
      else
      {
          $this->hab_ppal__1= $this->hab_ppal_; 
          $this->hab_ppal_= ""; 
          foreach ($this->hab_ppal__1 as $cada_hab_ppal_)
          {
             if (!empty($hab_ppal_))
             {
                 $this->hab_ppal_.= ";"; 
             } 
             $this->hab_ppal_.= $cada_hab_ppal_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_hab_ppal__line" id="hidden_field_data_hab_ppal_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_hab_ppal_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_hab_ppal__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_hab_ppal_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hab_ppal_"]) &&  $this->nmgp_cmp_readonly["hab_ppal_"] == "on") { 

$hab_ppal__look = "";
 if ($this->hab_ppal_ == "1") { $hab_ppal__look .= "SI" ;} 
 if (empty($hab_ppal__look)) { $hab_ppal__look = $this->hab_ppal_; }
?>
<input type="hidden" name="hab_ppal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($hab_ppal_) . "\">" . $hab_ppal__look . ""; ?>
<?php } else { ?>

<?php

$hab_ppal__look = "";
 if ($this->hab_ppal_ == "1") { $hab_ppal__look .= "SI" ;} 
 if (empty($hab_ppal__look)) { $hab_ppal__look = $this->hab_ppal_; }
?>
<span id="id_read_on_hab_ppal_<?php echo $sc_seq_vert ; ?>" class="css_hab_ppal__line" style="<?php echo $sStyleReadLab_hab_ppal_; ?>"><?php echo $this->form_format_readonly("hab_ppal_", $this->form_encode_input($hab_ppal__look)); ?></span><span id="id_read_off_hab_ppal_<?php echo $sc_seq_vert ; ?>" class="css_read_off_hab_ppal_ css_hab_ppal__line" style="<?php echo $sStyleReadInp_hab_ppal_; ?>"><?php echo "<div id=\"idAjaxCheckbox_hab_ppal_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_hab_ppal__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_hab_ppal__line"><?php $tempOptionId = "id-opt-hab_ppal_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-hab_ppal_ sc-ui-checkbox-hab_ppal_<?php echo $sc_seq_vert ?>" name="hab_ppal_<?php echo $sc_seq_vert ?>[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_hab_ppal_'][] = '1'; ?>
<?php  if (in_array("1", $this->hab_ppal__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);do_ajax_form_hotel_chekin_habitaciones_event_hab_ppal__onclick(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hab_ppal_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hab_ppal_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_noches_']) && $this->nmgp_cmp_hidden['cantidad_noches_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_noches_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_noches_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad_noches__line" id="hidden_field_data_cantidad_noches_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_noches_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad_noches__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_noches_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_noches_"]) &&  $this->nmgp_cmp_readonly["cantidad_noches_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_noches_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_noches_) . "\">" . $cantidad_noches_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_noches_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_noches_<?php echo $sc_seq_vert ?> css_cantidad_noches__line" style="<?php echo $sStyleReadLab_cantidad_noches_; ?>"><?php echo $this->form_format_readonly("cantidad_noches_", $this->form_encode_input($this->cantidad_noches_)); ?></span><span id="id_read_off_cantidad_noches_<?php echo $sc_seq_vert ?>" class="css_read_off_cantidad_noches_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_noches_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad_noches__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidad_noches_<?php echo $sc_seq_vert ?>" type=text name="cantidad_noches_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_noches_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_noches_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_noches_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_noches_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_noches_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_noches_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tarifa_']) && $this->nmgp_cmp_hidden['tarifa_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tarifa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tarifa_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tarifa__line" id="hidden_field_data_tarifa_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tarifa_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tarifa__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tarifa_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tarifa_"]) &&  $this->nmgp_cmp_readonly["tarifa_"] == "on") { 

 ?>
<input type="hidden" name="tarifa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tarifa_) . "\">" . $tarifa_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_tarifa_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-tarifa_<?php echo $sc_seq_vert ?> css_tarifa__line" style="<?php echo $sStyleReadLab_tarifa_; ?>"><?php echo $this->form_format_readonly("tarifa_", $this->form_encode_input($this->tarifa_)); ?></span><span id="id_read_off_tarifa_<?php echo $sc_seq_vert ?>" class="css_read_off_tarifa_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tarifa_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_tarifa__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tarifa_<?php echo $sc_seq_vert ?>" type=text name="tarifa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tarifa_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['tarifa_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tarifa_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tarifa_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tarifa_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tarifa_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tarifa_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_iva__line" id="hidden_field_data_iva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_iva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_iva__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_iva_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_"]) &&  $this->nmgp_cmp_readonly["iva_"] == "on") { 

 ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">" . $iva_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-iva_<?php echo $sc_seq_vert ?> css_iva__line" style="<?php echo $sStyleReadLab_iva_; ?>"><?php echo $this->form_format_readonly("iva_", $this->form_encode_input($this->iva_)); ?></span><span id="id_read_off_iva_<?php echo $sc_seq_vert ?>" class="css_read_off_iva_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_iva_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_iva__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_iva_<?php echo $sc_seq_vert ?>" type=text name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_total__line" id="hidden_field_data_total_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_total_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_total__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_total_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["total_"]) &&  $this->nmgp_cmp_readonly["total_"] == "on") { 

 ?>
<input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_) . "\">" . $total_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_total_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-total_<?php echo $sc_seq_vert ?> css_total__line" style="<?php echo $sStyleReadLab_total_; ?>"><?php echo $this->form_format_readonly("total_", $this->form_encode_input($this->total_)); ?></span><span id="id_read_off_total_<?php echo $sc_seq_vert ?>" class="css_read_off_total_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_total_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_total__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_total_<?php echo $sc_seq_vert ?>" type=text name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['total_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['total_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['total_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['total_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['habitacion_master_id_']) && $this->nmgp_cmp_hidden['habitacion_master_id_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="habitacion_master_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->habitacion_master_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_habitacion_master_id__line" id="hidden_field_data_habitacion_master_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_habitacion_master_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_habitacion_master_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_habitacion_master_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["habitacion_master_id_"]) &&  $this->nmgp_cmp_readonly["habitacion_master_id_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'] = array(); 
    }

   $old_value_cantidad_noches_ = $this->cantidad_noches_;
   $old_value_tarifa_ = $this->tarifa_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_cantidad_noches_ = $this->cantidad_noches_;
   $unformatted_value_tarifa_ = $this->tarifa_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, (SELECT CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo FROM hotel_habitaciones hh WHERE hh.id = habitacion_id) FROM hotel_chekin_habitaciones  ORDER BY habitacion_id";

   $this->cantidad_noches_ = $old_value_cantidad_noches_;
   $this->tarifa_ = $old_value_tarifa_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'][] = $rs->fields[0];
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
   $habitacion_master_id__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitacion_master_id__1))
          {
              foreach ($this->habitacion_master_id__1 as $tmp_habitacion_master_id_)
              {
                  if (trim($tmp_habitacion_master_id_) === trim($cadaselect[1])) { $habitacion_master_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitacion_master_id_) === trim($cadaselect[1])) { $habitacion_master_id__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="habitacion_master_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($habitacion_master_id_) . "\">" . $habitacion_master_id__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_habitacion_master_id_();
   $x = 0 ; 
   $habitacion_master_id__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->habitacion_master_id__1))
          {
              foreach ($this->habitacion_master_id__1 as $tmp_habitacion_master_id_)
              {
                  if (trim($tmp_habitacion_master_id_) === trim($cadaselect[1])) { $habitacion_master_id__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->habitacion_master_id_) === trim($cadaselect[1])) { $habitacion_master_id__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($habitacion_master_id__look))
          {
              $habitacion_master_id__look = $this->habitacion_master_id_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_habitacion_master_id_" . $sc_seq_vert . "\" class=\"css_habitacion_master_id__line\" style=\"" .  $sStyleReadLab_habitacion_master_id_ . "\">" . $this->form_format_readonly("habitacion_master_id_", $this->form_encode_input($habitacion_master_id__look)) . "</span><span id=\"id_read_off_habitacion_master_id_" . $sc_seq_vert . "\" class=\"css_read_off_habitacion_master_id_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_habitacion_master_id_ . "\">";
   echo " <span id=\"idAjaxSelect_habitacion_master_id_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_habitacion_master_id__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_habitacion_master_id_" . $sc_seq_vert . "\" name=\"habitacion_master_id_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['Lookup_habitacion_master_id_'][] = 'NULL'; 
   echo "  <option value=\"NULL\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->habitacion_master_id_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->habitacion_master_id_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_habitacion_master_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_habitacion_master_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_format_readonly("id_", $this->form_encode_input($this->id_)); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" class="css_read_off_id_" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_habitacion_id_))
       {
           $this->nmgp_cmp_readonly['habitacion_id_'] = $sCheckRead_habitacion_id_;
       }
       if ('display: none;' == $sStyleHidden_habitacion_id_)
       {
           $this->nmgp_cmp_hidden['habitacion_id_'] = 'off';
       }
       if (isset($sCheckRead_tarifa_id_))
       {
           $this->nmgp_cmp_readonly['tarifa_id_'] = $sCheckRead_tarifa_id_;
       }
       if ('display: none;' == $sStyleHidden_tarifa_id_)
       {
           $this->nmgp_cmp_hidden['tarifa_id_'] = 'off';
       }
       if (isset($sCheckRead_hab_ppal_))
       {
           $this->nmgp_cmp_readonly['hab_ppal_'] = $sCheckRead_hab_ppal_;
       }
       if ('display: none;' == $sStyleHidden_hab_ppal_)
       {
           $this->nmgp_cmp_hidden['hab_ppal_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_noches_))
       {
           $this->nmgp_cmp_readonly['cantidad_noches_'] = $sCheckRead_cantidad_noches_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_noches_)
       {
           $this->nmgp_cmp_hidden['cantidad_noches_'] = 'off';
       }
       if (isset($sCheckRead_tarifa_))
       {
           $this->nmgp_cmp_readonly['tarifa_'] = $sCheckRead_tarifa_;
       }
       if ('display: none;' == $sStyleHidden_tarifa_)
       {
           $this->nmgp_cmp_hidden['tarifa_'] = 'off';
       }
       if (isset($sCheckRead_iva_))
       {
           $this->nmgp_cmp_readonly['iva_'] = $sCheckRead_iva_;
       }
       if ('display: none;' == $sStyleHidden_iva_)
       {
           $this->nmgp_cmp_hidden['iva_'] = 'off';
       }
       if (isset($sCheckRead_total_))
       {
           $this->nmgp_cmp_readonly['total_'] = $sCheckRead_total_;
       }
       if ('display: none;' == $sStyleHidden_total_)
       {
           $this->nmgp_cmp_hidden['total_'] = 'off';
       }
       if (isset($sCheckRead_habitacion_master_id_))
       {
           $this->nmgp_cmp_readonly['habitacion_master_id_'] = $sCheckRead_habitacion_master_id_;
       }
       if ('display: none;' == $sStyleHidden_habitacion_master_id_)
       {
           $this->nmgp_cmp_hidden['habitacion_master_id_'] = 'off';
       }
       if (isset($sCheckRead_id_))
       {
           $this->nmgp_cmp_readonly['id_'] = $sCheckRead_id_;
       }
       if ('display: none;' == $sStyleHidden_id_)
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_hotel_chekin_habitaciones = $guarda_form_vert_form_hotel_chekin_habitaciones;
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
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
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_hotel_chekin_habitaciones");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_hotel_chekin_habitaciones");
 parent.scAjaxDetailHeight("form_hotel_chekin_habitaciones", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_hotel_chekin_habitaciones", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_hotel_chekin_habitaciones", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['sc_modal'])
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
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-1").length && $("#sc_b_sai_t.sc-unique-btn-1").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-4").length && $("#sc_b_ini_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-5").length && $("#sc_b_ret_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-6").length && $("#sc_b_avc_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-7").length && $("#sc_b_fim_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_chekin_habitaciones']['buttonStatus'] = $this->nmgp_botoes;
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
