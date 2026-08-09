<?php
class form__tmp_det_causa_egr_form extends form__tmp_det_causa_egr_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " _tmp_det_causa_egr"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " _tmp_det_causa_egr"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_redir_atualiz'] == 'ok')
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
</style>
<?php
}
?>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form__tmp_det_causa_egr/form__tmp_det_causa_egr_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form__tmp_det_causa_egr_sajax_js.php");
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

include_once('form__tmp_det_causa_egr_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "ctrl+shift+right";
applicationKeys += ",";
applicationKeys += "ctrl+shift+left";
applicationKeys += ",";
applicationKeys += "ctrl+right";
applicationKeys += ",";
applicationKeys += "ctrl+left";
applicationKeys += ",";
applicationKeys += "alt+q";
applicationKeys += ",";
applicationKeys += "escape";
applicationKeys += ",";
applicationKeys += "ctrl+enter";
applicationKeys += ",";
applicationKeys += "ctrl+s";
applicationKeys += ",";
applicationKeys += "ctrl+delete";
applicationKeys += ",";
applicationKeys += "f1";
applicationKeys += ",";
applicationKeys += "ctrl+shift+c";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["ctrl+shift+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_fim");
      break;
    case (["ctrl+shift+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ini");
      break;
    case (["ctrl+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ava");
      break;
    case (["ctrl+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ret");
      break;
    case (["alt+q"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_sai");
      break;
    case (["escape"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_cnl");
      break;
    case (["ctrl+enter"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_inc");
      break;
    case (["ctrl+s"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_alt");
      break;
    case (["ctrl+delete"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_exc");
      break;
    case (["f1"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_webh");
      break;
    case (["ctrl+shift+c"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_copy");
      break;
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
  if (hotkey == "sys_format_fim") {
    if (typeof scBtnFn_sys_format_fim !== "undefined" && typeof scBtnFn_sys_format_fim === "function") {
      scBtnFn_sys_format_fim();
        return true;
    }
  }
  if (hotkey == "sys_format_ini") {
    if (typeof scBtnFn_sys_format_ini !== "undefined" && typeof scBtnFn_sys_format_ini === "function") {
      scBtnFn_sys_format_ini();
        return true;
    }
  }
  if (hotkey == "sys_format_ava") {
    if (typeof scBtnFn_sys_format_ava !== "undefined" && typeof scBtnFn_sys_format_ava === "function") {
      scBtnFn_sys_format_ava();
        return true;
    }
  }
  if (hotkey == "sys_format_ret") {
    if (typeof scBtnFn_sys_format_ret !== "undefined" && typeof scBtnFn_sys_format_ret === "function") {
      scBtnFn_sys_format_ret();
        return true;
    }
  }
  if (hotkey == "sys_format_sai") {
    if (typeof scBtnFn_sys_format_sai !== "undefined" && typeof scBtnFn_sys_format_sai === "function") {
      scBtnFn_sys_format_sai();
        return true;
    }
  }
  if (hotkey == "sys_format_cnl") {
    if (typeof scBtnFn_sys_format_cnl !== "undefined" && typeof scBtnFn_sys_format_cnl === "function") {
      scBtnFn_sys_format_cnl();
        return true;
    }
  }
  if (hotkey == "sys_format_inc") {
    if (typeof scBtnFn_sys_format_inc !== "undefined" && typeof scBtnFn_sys_format_inc === "function") {
      scBtnFn_sys_format_inc();
        return true;
    }
  }
  if (hotkey == "sys_format_alt") {
    if (typeof scBtnFn_sys_format_alt !== "undefined" && typeof scBtnFn_sys_format_alt === "function") {
      scBtnFn_sys_format_alt();
        return true;
    }
  }
  if (hotkey == "sys_format_exc") {
    if (typeof scBtnFn_sys_format_exc !== "undefined" && typeof scBtnFn_sys_format_exc === "function") {
      scBtnFn_sys_format_exc();
        return true;
    }
  }
  if (hotkey == "sys_format_webh") {
    if (typeof scBtnFn_sys_format_webh !== "undefined" && typeof scBtnFn_sys_format_webh === "function") {
      scBtnFn_sys_format_webh();
        return true;
    }
  }
  if (hotkey == "sys_format_copy") {
    if (typeof scBtnFn_sys_format_copy !== "undefined" && typeof scBtnFn_sys_format_copy === "function") {
      scBtnFn_sys_format_copy();
        return true;
    }
  }
    return false;
}

 var Dyn_Ini  = true;
 $(function() {


  scJQGeneralAdd();

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('fecha_1');

<?php
}
?>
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

  var iSeq_prov_ = $(".sc-ui-autocomp-prov_", elem).attr("id").substr(11);

  $(".sc-ui-autocomp-prov_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "prov_" != sId ? sId.substr(5) : "";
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
   language: {
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "form__tmp_det_causa_egr.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_prov_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "prov_" != sId ? sId.substr(5) : "";
   sc_form__tmp_det_causa_egr_prov__onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });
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
   language: {
    noResults: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_notfound'] ?>";
    },
    searching: function() {
     return "<?php echo $this->Ini->Nm_lang['lang_autocomp_searching'] ?>";
    }
   },
   width: "300px",
   ajax: {
    url: "form__tmp_det_causa_egr.php",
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
   sc_form__tmp_det_causa_egr_producto__onfocus("id_sc_field_" + sId, sRow);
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form__tmp_det_causa_egr_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               onsubmit="return false;" 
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
$_SESSION['scriptcase']['error_span_title']['form__tmp_det_causa_egr'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form__tmp_det_causa_egr'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " _tmp_det_causa_egr"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " _tmp_det_causa_egr"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idmaestro_']))
   {
       $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['sede_']))
   {
       $this->nmgp_cmp_hidden['sede_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['grupo_art_']))
   {
       $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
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


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") { $Col_span = " colspan=2"; }
    if (!$this->Embutida_form && $this->nmgp_opcao == "novo") { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['doc_soporte_']) && $this->nmgp_cmp_hidden['doc_soporte_'] == 'off') { $sStyleHidden_doc_soporte_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['doc_soporte_']) || $this->nmgp_cmp_hidden['doc_soporte_'] == 'on') {
      if (!isset($this->nm_new_label['doc_soporte_'])) {
          $this->nm_new_label['doc_soporte_'] = "Doc. Equivalente"; } ?>

    <TD class="scFormLabelOddMult css_doc_soporte__label" id="hidden_field_label_doc_soporte_" style="<?php echo $sStyleHidden_doc_soporte_; ?>" > <?php echo $this->nm_new_label['doc_soporte_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sStyleHidden_fecha_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_']) || $this->nmgp_cmp_hidden['fecha_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_'])) {
          $this->nm_new_label['fecha_'] = "Fecha"; } ?>

    <TD class="scFormLabelOddMult css_fecha__label" id="hidden_field_label_fecha_" style="<?php echo $sStyleHidden_fecha_; ?>" > <?php echo $this->nm_new_label['fecha_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sStyleHidden_subcentro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['subcentro_']) || $this->nmgp_cmp_hidden['subcentro_'] == 'on') {
      if (!isset($this->nm_new_label['subcentro_'])) {
          $this->nm_new_label['subcentro_'] = "Subcentro"; } ?>

    <TD class="scFormLabelOddMult css_subcentro__label" id="hidden_field_label_subcentro_" style="<?php echo $sStyleHidden_subcentro_; ?>" > <?php echo $this->nm_new_label['subcentro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['prov_']) && $this->nmgp_cmp_hidden['prov_'] == 'off') { $sStyleHidden_prov_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['prov_']) || $this->nmgp_cmp_hidden['prov_'] == 'on') {
      if (!isset($this->nm_new_label['prov_'])) {
          $this->nm_new_label['prov_'] = "Prov"; } ?>

    <TD class="scFormLabelOddMult css_prov__label" id="hidden_field_label_prov_" style="<?php echo $sStyleHidden_prov_; ?>" > <?php echo $this->nm_new_label['prov_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off') { $sStyleHidden_factura_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['factura_']) || $this->nmgp_cmp_hidden['factura_'] == 'on') {
      if (!isset($this->nm_new_label['factura_'])) {
          $this->nm_new_label['factura_'] = "Factura"; } ?>

    <TD class="scFormLabelOddMult css_factura__label" id="hidden_field_label_factura_" style="<?php echo $sStyleHidden_factura_; ?>" > <?php echo $this->nm_new_label['factura_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['producto_']) && $this->nmgp_cmp_hidden['producto_'] == 'off') { $sStyleHidden_producto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['producto_']) || $this->nmgp_cmp_hidden['producto_'] == 'on') {
      if (!isset($this->nm_new_label['producto_'])) {
          $this->nm_new_label['producto_'] = "Producto"; } ?>

    <TD class="scFormLabelOddMult css_producto__label" id="hidden_field_label_producto_" style="<?php echo $sStyleHidden_producto_; ?>" > <?php echo $this->nm_new_label['producto_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['undid_']) && $this->nmgp_cmp_hidden['undid_'] == 'off') { $sStyleHidden_undid_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['undid_']) || $this->nmgp_cmp_hidden['undid_'] == 'on') {
      if (!isset($this->nm_new_label['undid_'])) {
          $this->nm_new_label['undid_'] = "Und"; } ?>

    <TD class="scFormLabelOddMult css_undid__label" id="hidden_field_label_undid_" style="<?php echo $sStyleHidden_undid_; ?>" > <?php echo $this->nm_new_label['undid_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sStyleHidden_cant_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_']) || $this->nmgp_cmp_hidden['cant_'] == 'on') {
      if (!isset($this->nm_new_label['cant_'])) {
          $this->nm_new_label['cant_'] = "Cant"; } ?>

    <TD class="scFormLabelOddMult css_cant__label" id="hidden_field_label_cant_" style="<?php echo $sStyleHidden_cant_; ?>" > <?php echo $this->nm_new_label['cant_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_']) && $this->nmgp_cmp_hidden['vlr_'] == 'off') { $sStyleHidden_vlr_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vlr_']) || $this->nmgp_cmp_hidden['vlr_'] == 'on') {
      if (!isset($this->nm_new_label['vlr_'])) {
          $this->nm_new_label['vlr_'] = "Vlr"; } ?>

    <TD class="scFormLabelOddMult css_vlr__label" id="hidden_field_label_vlr_" style="<?php echo $sStyleHidden_vlr_; ?>" > <?php echo $this->nm_new_label['vlr_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sStyleHidden_iva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['iva_']) || $this->nmgp_cmp_hidden['iva_'] == 'on') {
      if (!isset($this->nm_new_label['iva_'])) {
          $this->nm_new_label['iva_'] = "IVA"; } ?>

    <TD class="scFormLabelOddMult css_iva__label" id="hidden_field_label_iva_" style="<?php echo $sStyleHidden_iva_; ?>" > <?php echo $this->nm_new_label['iva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['retefuente_']) && $this->nmgp_cmp_hidden['retefuente_'] == 'off') { $sStyleHidden_retefuente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['retefuente_']) || $this->nmgp_cmp_hidden['retefuente_'] == 'on') {
      if (!isset($this->nm_new_label['retefuente_'])) {
          $this->nm_new_label['retefuente_'] = "Retefuente"; } ?>

    <TD class="scFormLabelOddMult css_retefuente__label" id="hidden_field_label_retefuente_" style="<?php echo $sStyleHidden_retefuente_; ?>" > <?php echo $this->nm_new_label['retefuente_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['reteica_']) && $this->nmgp_cmp_hidden['reteica_'] == 'off') { $sStyleHidden_reteica_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['reteica_']) || $this->nmgp_cmp_hidden['reteica_'] == 'on') {
      if (!isset($this->nm_new_label['reteica_'])) {
          $this->nm_new_label['reteica_'] = "Reteica"; } ?>

    <TD class="scFormLabelOddMult css_reteica__label" id="hidden_field_label_reteica_" style="<?php echo $sStyleHidden_reteica_; ?>" > <?php echo $this->nm_new_label['reteica_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['reteiva_']) && $this->nmgp_cmp_hidden['reteiva_'] == 'off') { $sStyleHidden_reteiva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['reteiva_']) || $this->nmgp_cmp_hidden['reteiva_'] == 'on') {
      if (!isset($this->nm_new_label['reteiva_'])) {
          $this->nm_new_label['reteiva_'] = "Reteiva"; } ?>

    <TD class="scFormLabelOddMult css_reteiva__label" id="hidden_field_label_reteiva_" style="<?php echo $sStyleHidden_reteiva_; ?>" > <?php echo $this->nm_new_label['reteiva_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sStyleHidden_total_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['total_']) || $this->nmgp_cmp_hidden['total_'] == 'on') {
      if (!isset($this->nm_new_label['total_'])) {
          $this->nm_new_label['total_'] = "Total"; } ?>

    <TD class="scFormLabelOddMult css_total__label" id="hidden_field_label_total_" style="<?php echo $sStyleHidden_total_; ?>" > <?php echo $this->nm_new_label['total_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off') { $sStyleHidden_idmaestro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idmaestro_']) || $this->nmgp_cmp_hidden['idmaestro_'] == 'on') {
      if (!isset($this->nm_new_label['idmaestro_'])) {
          $this->nm_new_label['idmaestro_'] = "Idmaestro"; } ?>

    <TD class="scFormLabelOddMult css_idmaestro__label" id="hidden_field_label_idmaestro_" style="<?php echo $sStyleHidden_idmaestro_; ?>" > <?php echo $this->nm_new_label['idmaestro_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['sede_']) && $this->nmgp_cmp_hidden['sede_'] == 'off') { $sStyleHidden_sede_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['sede_']) || $this->nmgp_cmp_hidden['sede_'] == 'on') {
      if (!isset($this->nm_new_label['sede_'])) {
          $this->nm_new_label['sede_'] = "Sede"; } ?>

    <TD class="scFormLabelOddMult css_sede__label" id="hidden_field_label_sede_" style="<?php echo $sStyleHidden_sede_; ?>" > <?php echo $this->nm_new_label['sede_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off') { $sStyleHidden_grupo_art_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['grupo_art_']) || $this->nmgp_cmp_hidden['grupo_art_'] == 'on') {
      if (!isset($this->nm_new_label['grupo_art_'])) {
          $this->nm_new_label['grupo_art_'] = "Grupo Art"; } ?>

    <TD class="scFormLabelOddMult css_grupo_art__label" id="hidden_field_label_grupo_art_" style="<?php echo $sStyleHidden_grupo_art_; ?>" > <?php echo $this->nm_new_label['grupo_art_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sStyleHidden_obs_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['obs_']) || $this->nmgp_cmp_hidden['obs_'] == 'on') {
      if (!isset($this->nm_new_label['obs_'])) {
          $this->nm_new_label['obs_'] = "Obs."; } ?>

    <TD class="scFormLabelOddMult css_obs__label" id="hidden_field_label_obs_" style="<?php echo $sStyleHidden_obs_; ?>" > <?php echo $this->nm_new_label['obs_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form__tmp_det_causa_egr);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form__tmp_det_causa_egr = $this->form_vert_form__tmp_det_causa_egr;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form__tmp_det_causa_egr))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_form__tmp_det_causa_egr as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['id_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['doc_soporte_'] = true;
           $this->nmgp_cmp_readonly['fecha_'] = true;
           $this->nmgp_cmp_readonly['subcentro_'] = true;
           $this->nmgp_cmp_readonly['prov_'] = true;
           $this->nmgp_cmp_readonly['factura_'] = true;
           $this->nmgp_cmp_readonly['producto_'] = true;
           $this->nmgp_cmp_readonly['undid_'] = true;
           $this->nmgp_cmp_readonly['cant_'] = true;
           $this->nmgp_cmp_readonly['vlr_'] = true;
           $this->nmgp_cmp_readonly['iva_'] = true;
           $this->nmgp_cmp_readonly['retefuente_'] = true;
           $this->nmgp_cmp_readonly['reteica_'] = true;
           $this->nmgp_cmp_readonly['reteiva_'] = true;
           $this->nmgp_cmp_readonly['total_'] = true;
           $this->nmgp_cmp_readonly['idmaestro_'] = true;
           $this->nmgp_cmp_readonly['sede_'] = true;
           $this->nmgp_cmp_readonly['grupo_art_'] = true;
           $this->nmgp_cmp_readonly['obs_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['doc_soporte_']) || $this->nmgp_cmp_readonly['doc_soporte_'] != "on") {$this->nmgp_cmp_readonly['doc_soporte_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_']) || $this->nmgp_cmp_readonly['fecha_'] != "on") {$this->nmgp_cmp_readonly['fecha_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['subcentro_']) || $this->nmgp_cmp_readonly['subcentro_'] != "on") {$this->nmgp_cmp_readonly['subcentro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['prov_']) || $this->nmgp_cmp_readonly['prov_'] != "on") {$this->nmgp_cmp_readonly['prov_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['factura_']) || $this->nmgp_cmp_readonly['factura_'] != "on") {$this->nmgp_cmp_readonly['factura_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['producto_']) || $this->nmgp_cmp_readonly['producto_'] != "on") {$this->nmgp_cmp_readonly['producto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['undid_']) || $this->nmgp_cmp_readonly['undid_'] != "on") {$this->nmgp_cmp_readonly['undid_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_']) || $this->nmgp_cmp_readonly['cant_'] != "on") {$this->nmgp_cmp_readonly['cant_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vlr_']) || $this->nmgp_cmp_readonly['vlr_'] != "on") {$this->nmgp_cmp_readonly['vlr_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['iva_']) || $this->nmgp_cmp_readonly['iva_'] != "on") {$this->nmgp_cmp_readonly['iva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['retefuente_']) || $this->nmgp_cmp_readonly['retefuente_'] != "on") {$this->nmgp_cmp_readonly['retefuente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['reteica_']) || $this->nmgp_cmp_readonly['reteica_'] != "on") {$this->nmgp_cmp_readonly['reteica_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['reteiva_']) || $this->nmgp_cmp_readonly['reteiva_'] != "on") {$this->nmgp_cmp_readonly['reteiva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['total_']) || $this->nmgp_cmp_readonly['total_'] != "on") {$this->nmgp_cmp_readonly['total_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idmaestro_']) || $this->nmgp_cmp_readonly['idmaestro_'] != "on") {$this->nmgp_cmp_readonly['idmaestro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['sede_']) || $this->nmgp_cmp_readonly['sede_'] != "on") {$this->nmgp_cmp_readonly['sede_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['grupo_art_']) || $this->nmgp_cmp_readonly['grupo_art_'] != "on") {$this->nmgp_cmp_readonly['grupo_art_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['obs_']) || $this->nmgp_cmp_readonly['obs_'] != "on") {$this->nmgp_cmp_readonly['obs_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->doc_soporte_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['doc_soporte_']; 
       $doc_soporte_ = $this->doc_soporte_; 
       $sStyleHidden_doc_soporte_ = '';
       if (isset($sCheckRead_doc_soporte_))
       {
           unset($sCheckRead_doc_soporte_);
       }
       if (isset($this->nmgp_cmp_readonly['doc_soporte_']))
       {
           $sCheckRead_doc_soporte_ = $this->nmgp_cmp_readonly['doc_soporte_'];
       }
       if (isset($this->nmgp_cmp_hidden['doc_soporte_']) && $this->nmgp_cmp_hidden['doc_soporte_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['doc_soporte_']);
           $sStyleHidden_doc_soporte_ = 'display: none;';
       }
       $bTestReadOnly_doc_soporte_ = true;
       $sStyleReadLab_doc_soporte_ = 'display: none;';
       $sStyleReadInp_doc_soporte_ = '';
       if (isset($this->nmgp_cmp_readonly['doc_soporte_']) && $this->nmgp_cmp_readonly['doc_soporte_'] == 'on')
       {
           $bTestReadOnly_doc_soporte_ = false;
           unset($this->nmgp_cmp_readonly['doc_soporte_']);
           $sStyleReadLab_doc_soporte_ = '';
           $sStyleReadInp_doc_soporte_ = 'display: none;';
       }
       $this->fecha_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['fecha_']; 
       $fecha_ = $this->fecha_; 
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
       $this->subcentro_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['subcentro_']; 
       $subcentro_ = $this->subcentro_; 
       $sStyleHidden_subcentro_ = '';
       if (isset($sCheckRead_subcentro_))
       {
           unset($sCheckRead_subcentro_);
       }
       if (isset($this->nmgp_cmp_readonly['subcentro_']))
       {
           $sCheckRead_subcentro_ = $this->nmgp_cmp_readonly['subcentro_'];
       }
       if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['subcentro_']);
           $sStyleHidden_subcentro_ = 'display: none;';
       }
       $bTestReadOnly_subcentro_ = true;
       $sStyleReadLab_subcentro_ = 'display: none;';
       $sStyleReadInp_subcentro_ = '';
       if (isset($this->nmgp_cmp_readonly['subcentro_']) && $this->nmgp_cmp_readonly['subcentro_'] == 'on')
       {
           $bTestReadOnly_subcentro_ = false;
           unset($this->nmgp_cmp_readonly['subcentro_']);
           $sStyleReadLab_subcentro_ = '';
           $sStyleReadInp_subcentro_ = 'display: none;';
       }
       $this->prov_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['prov_']; 
       $prov_ = $this->prov_; 
       $sStyleHidden_prov_ = '';
       if (isset($sCheckRead_prov_))
       {
           unset($sCheckRead_prov_);
       }
       if (isset($this->nmgp_cmp_readonly['prov_']))
       {
           $sCheckRead_prov_ = $this->nmgp_cmp_readonly['prov_'];
       }
       if (isset($this->nmgp_cmp_hidden['prov_']) && $this->nmgp_cmp_hidden['prov_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['prov_']);
           $sStyleHidden_prov_ = 'display: none;';
       }
       $bTestReadOnly_prov_ = true;
       $sStyleReadLab_prov_ = 'display: none;';
       $sStyleReadInp_prov_ = '';
       if (isset($this->nmgp_cmp_readonly['prov_']) && $this->nmgp_cmp_readonly['prov_'] == 'on')
       {
           $bTestReadOnly_prov_ = false;
           unset($this->nmgp_cmp_readonly['prov_']);
           $sStyleReadLab_prov_ = '';
           $sStyleReadInp_prov_ = 'display: none;';
       }
       $this->factura_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['factura_']; 
       $factura_ = $this->factura_; 
       $sStyleHidden_factura_ = '';
       if (isset($sCheckRead_factura_))
       {
           unset($sCheckRead_factura_);
       }
       if (isset($this->nmgp_cmp_readonly['factura_']))
       {
           $sCheckRead_factura_ = $this->nmgp_cmp_readonly['factura_'];
       }
       if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['factura_']);
           $sStyleHidden_factura_ = 'display: none;';
       }
       $bTestReadOnly_factura_ = true;
       $sStyleReadLab_factura_ = 'display: none;';
       $sStyleReadInp_factura_ = '';
       if (isset($this->nmgp_cmp_readonly['factura_']) && $this->nmgp_cmp_readonly['factura_'] == 'on')
       {
           $bTestReadOnly_factura_ = false;
           unset($this->nmgp_cmp_readonly['factura_']);
           $sStyleReadLab_factura_ = '';
           $sStyleReadInp_factura_ = 'display: none;';
       }
       $this->producto_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['producto_']; 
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
       $this->undid_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['undid_']; 
       $undid_ = $this->undid_; 
       $sStyleHidden_undid_ = '';
       if (isset($sCheckRead_undid_))
       {
           unset($sCheckRead_undid_);
       }
       if (isset($this->nmgp_cmp_readonly['undid_']))
       {
           $sCheckRead_undid_ = $this->nmgp_cmp_readonly['undid_'];
       }
       if (isset($this->nmgp_cmp_hidden['undid_']) && $this->nmgp_cmp_hidden['undid_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['undid_']);
           $sStyleHidden_undid_ = 'display: none;';
       }
       $bTestReadOnly_undid_ = true;
       $sStyleReadLab_undid_ = 'display: none;';
       $sStyleReadInp_undid_ = '';
       if (isset($this->nmgp_cmp_readonly['undid_']) && $this->nmgp_cmp_readonly['undid_'] == 'on')
       {
           $bTestReadOnly_undid_ = false;
           unset($this->nmgp_cmp_readonly['undid_']);
           $sStyleReadLab_undid_ = '';
           $sStyleReadInp_undid_ = 'display: none;';
       }
       $this->cant_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['cant_']; 
       $cant_ = $this->cant_; 
       $sStyleHidden_cant_ = '';
       if (isset($sCheckRead_cant_))
       {
           unset($sCheckRead_cant_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_']))
       {
           $sCheckRead_cant_ = $this->nmgp_cmp_readonly['cant_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_']);
           $sStyleHidden_cant_ = 'display: none;';
       }
       $bTestReadOnly_cant_ = true;
       $sStyleReadLab_cant_ = 'display: none;';
       $sStyleReadInp_cant_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_']) && $this->nmgp_cmp_readonly['cant_'] == 'on')
       {
           $bTestReadOnly_cant_ = false;
           unset($this->nmgp_cmp_readonly['cant_']);
           $sStyleReadLab_cant_ = '';
           $sStyleReadInp_cant_ = 'display: none;';
       }
       $this->vlr_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['vlr_']; 
       $vlr_ = $this->vlr_; 
       $sStyleHidden_vlr_ = '';
       if (isset($sCheckRead_vlr_))
       {
           unset($sCheckRead_vlr_);
       }
       if (isset($this->nmgp_cmp_readonly['vlr_']))
       {
           $sCheckRead_vlr_ = $this->nmgp_cmp_readonly['vlr_'];
       }
       if (isset($this->nmgp_cmp_hidden['vlr_']) && $this->nmgp_cmp_hidden['vlr_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vlr_']);
           $sStyleHidden_vlr_ = 'display: none;';
       }
       $bTestReadOnly_vlr_ = true;
       $sStyleReadLab_vlr_ = 'display: none;';
       $sStyleReadInp_vlr_ = '';
       if (isset($this->nmgp_cmp_readonly['vlr_']) && $this->nmgp_cmp_readonly['vlr_'] == 'on')
       {
           $bTestReadOnly_vlr_ = false;
           unset($this->nmgp_cmp_readonly['vlr_']);
           $sStyleReadLab_vlr_ = '';
           $sStyleReadInp_vlr_ = 'display: none;';
       }
       $this->iva_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['iva_']; 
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
       $this->retefuente_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['retefuente_']; 
       $retefuente_ = $this->retefuente_; 
       $sStyleHidden_retefuente_ = '';
       if (isset($sCheckRead_retefuente_))
       {
           unset($sCheckRead_retefuente_);
       }
       if (isset($this->nmgp_cmp_readonly['retefuente_']))
       {
           $sCheckRead_retefuente_ = $this->nmgp_cmp_readonly['retefuente_'];
       }
       if (isset($this->nmgp_cmp_hidden['retefuente_']) && $this->nmgp_cmp_hidden['retefuente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['retefuente_']);
           $sStyleHidden_retefuente_ = 'display: none;';
       }
       $bTestReadOnly_retefuente_ = true;
       $sStyleReadLab_retefuente_ = 'display: none;';
       $sStyleReadInp_retefuente_ = '';
       if (isset($this->nmgp_cmp_readonly['retefuente_']) && $this->nmgp_cmp_readonly['retefuente_'] == 'on')
       {
           $bTestReadOnly_retefuente_ = false;
           unset($this->nmgp_cmp_readonly['retefuente_']);
           $sStyleReadLab_retefuente_ = '';
           $sStyleReadInp_retefuente_ = 'display: none;';
       }
       $this->reteica_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['reteica_']; 
       $reteica_ = $this->reteica_; 
       $sStyleHidden_reteica_ = '';
       if (isset($sCheckRead_reteica_))
       {
           unset($sCheckRead_reteica_);
       }
       if (isset($this->nmgp_cmp_readonly['reteica_']))
       {
           $sCheckRead_reteica_ = $this->nmgp_cmp_readonly['reteica_'];
       }
       if (isset($this->nmgp_cmp_hidden['reteica_']) && $this->nmgp_cmp_hidden['reteica_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['reteica_']);
           $sStyleHidden_reteica_ = 'display: none;';
       }
       $bTestReadOnly_reteica_ = true;
       $sStyleReadLab_reteica_ = 'display: none;';
       $sStyleReadInp_reteica_ = '';
       if (isset($this->nmgp_cmp_readonly['reteica_']) && $this->nmgp_cmp_readonly['reteica_'] == 'on')
       {
           $bTestReadOnly_reteica_ = false;
           unset($this->nmgp_cmp_readonly['reteica_']);
           $sStyleReadLab_reteica_ = '';
           $sStyleReadInp_reteica_ = 'display: none;';
       }
       $this->reteiva_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['reteiva_']; 
       $reteiva_ = $this->reteiva_; 
       $sStyleHidden_reteiva_ = '';
       if (isset($sCheckRead_reteiva_))
       {
           unset($sCheckRead_reteiva_);
       }
       if (isset($this->nmgp_cmp_readonly['reteiva_']))
       {
           $sCheckRead_reteiva_ = $this->nmgp_cmp_readonly['reteiva_'];
       }
       if (isset($this->nmgp_cmp_hidden['reteiva_']) && $this->nmgp_cmp_hidden['reteiva_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['reteiva_']);
           $sStyleHidden_reteiva_ = 'display: none;';
       }
       $bTestReadOnly_reteiva_ = true;
       $sStyleReadLab_reteiva_ = 'display: none;';
       $sStyleReadInp_reteiva_ = '';
       if (isset($this->nmgp_cmp_readonly['reteiva_']) && $this->nmgp_cmp_readonly['reteiva_'] == 'on')
       {
           $bTestReadOnly_reteiva_ = false;
           unset($this->nmgp_cmp_readonly['reteiva_']);
           $sStyleReadLab_reteiva_ = '';
           $sStyleReadInp_reteiva_ = 'display: none;';
       }
       $this->total_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['total_']; 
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
       $this->idmaestro_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['idmaestro_']; 
       $idmaestro_ = $this->idmaestro_; 
       if (!isset($this->nmgp_cmp_hidden['idmaestro_']))
       {
           $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
       }
       $sStyleHidden_idmaestro_ = '';
       if (isset($sCheckRead_idmaestro_))
       {
           unset($sCheckRead_idmaestro_);
       }
       if (isset($this->nmgp_cmp_readonly['idmaestro_']))
       {
           $sCheckRead_idmaestro_ = $this->nmgp_cmp_readonly['idmaestro_'];
       }
       if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idmaestro_']);
           $sStyleHidden_idmaestro_ = 'display: none;';
       }
       $bTestReadOnly_idmaestro_ = true;
       $sStyleReadLab_idmaestro_ = 'display: none;';
       $sStyleReadInp_idmaestro_ = '';
       if (isset($this->nmgp_cmp_readonly['idmaestro_']) && $this->nmgp_cmp_readonly['idmaestro_'] == 'on')
       {
           $bTestReadOnly_idmaestro_ = false;
           unset($this->nmgp_cmp_readonly['idmaestro_']);
           $sStyleReadLab_idmaestro_ = '';
           $sStyleReadInp_idmaestro_ = 'display: none;';
       }
       $this->sede_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['sede_']; 
       $sede_ = $this->sede_; 
       if (!isset($this->nmgp_cmp_hidden['sede_']))
       {
           $this->nmgp_cmp_hidden['sede_'] = 'off';
       }
       $sStyleHidden_sede_ = '';
       if (isset($sCheckRead_sede_))
       {
           unset($sCheckRead_sede_);
       }
       if (isset($this->nmgp_cmp_readonly['sede_']))
       {
           $sCheckRead_sede_ = $this->nmgp_cmp_readonly['sede_'];
       }
       if (isset($this->nmgp_cmp_hidden['sede_']) && $this->nmgp_cmp_hidden['sede_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['sede_']);
           $sStyleHidden_sede_ = 'display: none;';
       }
       $bTestReadOnly_sede_ = true;
       $sStyleReadLab_sede_ = 'display: none;';
       $sStyleReadInp_sede_ = '';
       if (isset($this->nmgp_cmp_readonly['sede_']) && $this->nmgp_cmp_readonly['sede_'] == 'on')
       {
           $bTestReadOnly_sede_ = false;
           unset($this->nmgp_cmp_readonly['sede_']);
           $sStyleReadLab_sede_ = '';
           $sStyleReadInp_sede_ = 'display: none;';
       }
       $this->grupo_art_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['grupo_art_']; 
       $grupo_art_ = $this->grupo_art_; 
       if (!isset($this->nmgp_cmp_hidden['grupo_art_']))
       {
           $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
       }
       $sStyleHidden_grupo_art_ = '';
       if (isset($sCheckRead_grupo_art_))
       {
           unset($sCheckRead_grupo_art_);
       }
       if (isset($this->nmgp_cmp_readonly['grupo_art_']))
       {
           $sCheckRead_grupo_art_ = $this->nmgp_cmp_readonly['grupo_art_'];
       }
       if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['grupo_art_']);
           $sStyleHidden_grupo_art_ = 'display: none;';
       }
       $bTestReadOnly_grupo_art_ = true;
       $sStyleReadLab_grupo_art_ = 'display: none;';
       $sStyleReadInp_grupo_art_ = '';
       if (isset($this->nmgp_cmp_readonly['grupo_art_']) && $this->nmgp_cmp_readonly['grupo_art_'] == 'on')
       {
           $bTestReadOnly_grupo_art_ = false;
           unset($this->nmgp_cmp_readonly['grupo_art_']);
           $sStyleReadLab_grupo_art_ = '';
           $sStyleReadInp_grupo_art_ = 'display: none;';
       }
       $this->obs_ = $this->form_vert_form__tmp_det_causa_egr[$sc_seq_vert]['obs_']; 
       $obs_ = $this->obs_; 
       $sStyleHidden_obs_ = '';
       if (isset($sCheckRead_obs_))
       {
           unset($sCheckRead_obs_);
       }
       if (isset($this->nmgp_cmp_readonly['obs_']))
       {
           $sCheckRead_obs_ = $this->nmgp_cmp_readonly['obs_'];
       }
       if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['obs_']);
           $sStyleHidden_obs_ = 'display: none;';
       }
       $bTestReadOnly_obs_ = true;
       $sStyleReadLab_obs_ = 'display: none;';
       $sStyleReadInp_obs_ = '';
       if (isset($this->nmgp_cmp_readonly['obs_']) && $this->nmgp_cmp_readonly['obs_'] == 'on')
       {
           $bTestReadOnly_obs_ = false;
           unset($this->nmgp_cmp_readonly['obs_']);
           $sStyleReadLab_obs_ = '';
           $sStyleReadInp_obs_ = 'display: none;';
       }

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
   <?php }?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form__tmp_det_causa_egr_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form__tmp_det_causa_egr_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form__tmp_det_causa_egr_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form__tmp_det_causa_egr_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form__tmp_det_causa_egr_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form__tmp_det_causa_egr_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['doc_soporte_']) && $this->nmgp_cmp_hidden['doc_soporte_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="doc_soporte_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->doc_soporte_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->doc_soporte__1 = explode(";", trim($this->doc_soporte_));
  } 
  else
  {
      if (empty($this->doc_soporte_))
      {
          $this->doc_soporte__1= array(); 
      } 
      else
      {
          $this->doc_soporte__1= $this->doc_soporte_; 
          $this->doc_soporte_= ""; 
          foreach ($this->doc_soporte__1 as $cada_doc_soporte_)
          {
             if (!empty($doc_soporte_))
             {
                 $this->doc_soporte_.= ";"; 
             } 
             $this->doc_soporte_.= $cada_doc_soporte_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_doc_soporte__line" id="hidden_field_data_doc_soporte_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_doc_soporte_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_doc_soporte__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_doc_soporte_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["doc_soporte_"]) &&  $this->nmgp_cmp_readonly["doc_soporte_"] == "on") { 

$doc_soporte__look = "";
 if (in_array("1", $this->doc_soporte__1))  { $doc_soporte__look .= "SI<br />";} 
?>
<input type="hidden" name="doc_soporte_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($doc_soporte_) . "\">" . $doc_soporte__look . ""; ?>
<?php } else { ?>

<?php

$doc_soporte__look = "";
 if (in_array("1", $this->doc_soporte__1))  { $doc_soporte__look .= "SI<br />";} 
?>
<span id="id_read_on_doc_soporte_<?php echo $sc_seq_vert ; ?>" class="css_doc_soporte__line" style="<?php echo $sStyleReadLab_doc_soporte_; ?>"><?php echo $this->form_format_readonly("doc_soporte_", $this->form_encode_input($doc_soporte__look)); ?></span><span id="id_read_off_doc_soporte_<?php echo $sc_seq_vert ; ?>" class="css_read_off_doc_soporte_ css_doc_soporte__line" style="<?php echo $sStyleReadInp_doc_soporte_; ?>"><?php echo "<div id=\"idAjaxCheckbox_doc_soporte_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_doc_soporte__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_doc_soporte__line"><?php $tempOptionId = "id-opt-doc_soporte_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-doc_soporte_ sc-ui-checkbox-doc_soporte_<?php echo $sc_seq_vert ?> sc-js-input" name="doc_soporte_<?php echo $sc_seq_vert ?>[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_doc_soporte_'][] = '1'; ?>
<?php  if (in_array("1", $this->doc_soporte__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doc_soporte_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doc_soporte_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_']) && $this->nmgp_cmp_hidden['fecha_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha__line" id="hidden_field_data_fecha_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_"]) &&  $this->nmgp_cmp_readonly["fecha_"] == "on") { 

 ?>
<input type="hidden" name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) . "\">" . $fecha_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_<?php echo $sc_seq_vert ?> css_fecha__line" style="<?php echo $sStyleReadLab_fecha_; ?>"><?php echo $this->form_format_readonly("fecha_", $this->form_encode_input($fecha_)); ?></span><span id="id_read_off_fecha_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_; ?>"><?php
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
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOddMult css_fecha__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_<?php echo $sc_seq_vert ?>" type=text name="fecha_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->subcentro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_subcentro__line" id="hidden_field_data_subcentro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_subcentro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_subcentro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_subcentro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro_"]) &&  $this->nmgp_cmp_readonly["subcentro_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $nm_comando = "SELECT id, TRIM(CONCAT(codigo, ' ', nombre )) FROM empresa_subcentrocosto  where estado=0 ORDER BY nombre";

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'][] = $rs->fields[0];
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
   $subcentro__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro__1))
          {
              foreach ($this->subcentro__1 as $tmp_subcentro_)
              {
                  if (trim($tmp_subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subcentro_) . "\">" . $subcentro__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentro_();
   $x = 0 ; 
   $subcentro__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro__1))
          {
              foreach ($this->subcentro__1 as $tmp_subcentro_)
              {
                  if (trim($tmp_subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro_) === trim($cadaselect[1])) { $subcentro__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentro__look))
          {
              $subcentro__look = $this->subcentro_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentro_" . $sc_seq_vert . "\" class=\"css_subcentro__line\" style=\"" .  $sStyleReadLab_subcentro_ . "\">" . $this->form_format_readonly("subcentro_", $this->form_encode_input($subcentro__look)) . "</span><span id=\"id_read_off_subcentro_" . $sc_seq_vert . "\" class=\"css_read_off_subcentro_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcentro_ . "\">";
   echo " <span id=\"idAjaxSelect_subcentro_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_subcentro__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcentro_" . $sc_seq_vert . "\" name=\"subcentro_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_subcentro_'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentro_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentro_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['prov_']) && $this->nmgp_cmp_hidden['prov_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prov_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_prov__line" id="hidden_field_data_prov_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_prov_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_prov__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_prov_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prov_"]) &&  $this->nmgp_cmp_readonly["prov_"] == "on") { 

 ?>
<input type="hidden" name="prov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prov_) . "\">" . $prov_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['prov_'] = $this->prov_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->prov_ = $aRecData['prov_'];
   $this->nm_clear_val("prov_");
   $aRecData['prov_'] = $this->prov_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $doc_soporte__val_str = "";
   if (!empty($this->doc_soporte_))
   {
       if (is_array($this->doc_soporte_))
       {
           $Tmp_array = $this->doc_soporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->doc_soporte_);
       }
       $doc_soporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doc_soporte__val_str)
          {
             $doc_soporte__val_str .= ", ";
          }
          $doc_soporte__val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idproveedores, concat(identificacion,' ',razon_social) FROM proveedores WHERE idproveedores = " . $aRecData['prov_'] . " ORDER BY razon_social";

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

   if ('' != $aRecData['prov_'])
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prov_])) ? $aLookup[0][$unformatted_value_prov_] : $this->prov_;
$prov__look = (isset($aLookup[0][$unformatted_value_prov_])) ? $aLookup[0][$unformatted_value_prov_] : $this->prov_;
?>
<span id="id_read_on_prov_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-prov_<?php echo $sc_seq_vert ?> css_prov__line" style="<?php echo $sStyleReadLab_prov_; ?>"><?php echo $this->form_format_readonly("prov_", str_replace("<", "&lt;", $prov__look)); ?></span><span id="id_read_off_prov_<?php echo $sc_seq_vert ?>" class="css_read_off_prov_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prov_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_prov__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prov_<?php echo $sc_seq_vert ?>" type=text name="prov_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($prov_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['prov_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['prov_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['prov_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prov_'] = $this->prov_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->prov_ = $aRecData['prov_'];
   $this->nm_clear_val("prov_");
   $aRecData['prov_'] = $this->prov_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $doc_soporte__val_str = "";
   if (!empty($this->doc_soporte_))
   {
       if (is_array($this->doc_soporte_))
       {
           $Tmp_array = $this->doc_soporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->doc_soporte_);
       }
       $doc_soporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doc_soporte__val_str)
          {
             $doc_soporte__val_str .= ", ";
          }
          $doc_soporte__val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idproveedores, concat(identificacion,' ',razon_social) FROM proveedores WHERE idproveedores = " . $aRecData['prov_'] . " ORDER BY razon_social";

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

   if ('' != $aRecData['prov_'])
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_prov_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_prov_])) ? $aLookup[0][$unformatted_value_prov_] : '';
$prov__look = (isset($aLookup[0][$unformatted_value_prov_])) ? $aLookup[0][$unformatted_value_prov_] : '';
?>
<select id="id_ac_prov_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-prov_ css_prov__obj sc-js-input"><?php if ('' != $unformatted_value_prov_) { ?><option value="<?php echo $unformatted_value_prov_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select>
<?php
   if (isset($this->Ini->sc_lig_md5["form_suppliers"]) && $this->Ini->sc_lig_md5["form_suppliers"] == "S") {
       $Parms_Lig  = "SC_glo_par_usr_login*scinusr_login*scouttype_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form__tmp_det_causa_egr_lkpedt_refresh_prov_*scoutnmgp_url_saida*scin*scoutnm_evt_ret_row*scin" . $sc_seq_vert . "*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form__tmp_det_causa_egr@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "SC_glo_par_usr_login*scinusr_login*scouttype_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form__tmp_det_causa_egr_lkpedt_refresh_prov_*scoutnmgp_url_saida*scin*scoutnm_evt_ret_row*scin" . $sc_seq_vert . "*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_suppliers_edit. "', '" . $Md5_Lig . "')", "fldedt_prov_" . $sc_seq_vert . "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prov_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prov_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['factura_']) && $this->nmgp_cmp_hidden['factura_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($factura_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_factura__line" id="hidden_field_data_factura_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_factura_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_factura__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_factura_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factura_"]) &&  $this->nmgp_cmp_readonly["factura_"] == "on") { 

 ?>
<input type="hidden" name="factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($factura_) . "\">" . $factura_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_factura_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-factura_<?php echo $sc_seq_vert ?> css_factura__line" style="<?php echo $sStyleReadLab_factura_; ?>"><?php echo $this->form_format_readonly("factura_", $this->form_encode_input($this->factura_)); ?></span><span id="id_read_off_factura_<?php echo $sc_seq_vert ?>" class="css_read_off_factura_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_factura_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_factura__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factura_<?php echo $sc_seq_vert ?>" type=text name="factura_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($factura_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=80 alt="{datatype: 'text', maxLength: 80, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789 -") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factura_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factura_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->producto_ = $aRecData['producto_'];
   $this->nm_clear_val("producto_");
   $aRecData['producto_'] = $this->producto_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $doc_soporte__val_str = "";
   if (!empty($this->doc_soporte_))
   {
       if (is_array($this->doc_soporte_))
       {
           $Tmp_array = $this->doc_soporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->doc_soporte_);
       }
       $doc_soporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doc_soporte__val_str)
          {
             $doc_soporte__val_str .= ", ";
          }
          $doc_soporte__val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' - ', nombre) FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

   if ('' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'])
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['producto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['producto_'] = $this->producto_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->producto_ = $aRecData['producto_'];
   $this->nm_clear_val("producto_");
   $aRecData['producto_'] = $this->producto_;

   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $doc_soporte__val_str = "";
   if (!empty($this->doc_soporte_))
   {
       if (is_array($this->doc_soporte_))
       {
           $Tmp_array = $this->doc_soporte_;
       }
       else
       {
           $Tmp_array = explode(";", $this->doc_soporte_);
       }
       $doc_soporte__val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $doc_soporte__val_str)
          {
             $doc_soporte__val_str .= ", ";
          }
          $doc_soporte__val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' - ', nombre) FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' - '&nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' - ' + nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' - '||nombre FROM articulo WHERE (1 " . $_SESSION['busqueda'] . ") AND idarticulo = " . $aRecData['producto_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

   if ('' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'] && '' != $aRecData['producto_'])
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_producto_'][] = $rs->fields[0];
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
<select id="id_ac_producto_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-producto_ css_producto__obj sc-js-input"><?php if ('' != $unformatted_value_producto_) { ?><option value="<?php echo $unformatted_value_producto_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_producto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_producto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['undid_']) && $this->nmgp_cmp_hidden['undid_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="undid_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->undid_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_undid__line" id="hidden_field_data_undid_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_undid_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_undid__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_undid_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["undid_"]) &&  $this->nmgp_cmp_readonly["undid_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_'] = array(); 
}
if ($this->producto_ != "" && $this->producto_ != "")
{ 
   $this->nm_clear_val("producto_");
   $this->nm_clear_val("producto_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_'] = array(); 
    }

   $old_value_fecha_ = $this->fecha_;
   $old_value_prov_ = $this->prov_;
   $old_value_producto_ = $this->producto_;
   $old_value_cant_ = $this->cant_;
   $old_value_vlr_ = $this->vlr_;
   $old_value_iva_ = $this->iva_;
   $old_value_retefuente_ = $this->retefuente_;
   $old_value_reteica_ = $this->reteica_;
   $old_value_reteiva_ = $this->reteiva_;
   $old_value_total_ = $this->total_;
   $old_value_idmaestro_ = $this->idmaestro_;
   $old_value_sede_ = $this->sede_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ = $this->fecha_;
   $unformatted_value_prov_ = $this->prov_;
   $unformatted_value_producto_ = $this->producto_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vlr_ = $this->vlr_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_retefuente_ = $this->retefuente_;
   $unformatted_value_reteica_ = $this->reteica_;
   $unformatted_value_reteiva_ = $this->reteiva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_idmaestro_ = $this->idmaestro_;
   $unformatted_value_sede_ = $this->sede_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->producto_ AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->producto_ AND un_medida != '')";

   $this->fecha_ = $old_value_fecha_;
   $this->prov_ = $old_value_prov_;
   $this->producto_ = $old_value_producto_;
   $this->cant_ = $old_value_cant_;
   $this->vlr_ = $old_value_vlr_;
   $this->iva_ = $old_value_iva_;
   $this->retefuente_ = $old_value_retefuente_;
   $this->reteica_ = $old_value_reteica_;
   $this->reteiva_ = $old_value_reteiva_;
   $this->total_ = $old_value_total_;
   $this->idmaestro_ = $old_value_idmaestro_;
   $this->sede_ = $old_value_sede_;
   $this->grupo_art_ = $old_value_grupo_art_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['Lookup_undid_'][] = $rs->fields[0];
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
   $undid__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->undid__1))
          {
              foreach ($this->undid__1 as $tmp_undid_)
              {
                  if (trim($tmp_undid_) === trim($cadaselect[1])) { $undid__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->undid_) === trim($cadaselect[1])) { $undid__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="undid_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($undid_) . "\">" . $undid__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_undid_();
   $x = 0 ; 
   $undid__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->undid__1))
          {
              foreach ($this->undid__1 as $tmp_undid_)
              {
                  if (trim($tmp_undid_) === trim($cadaselect[1])) { $undid__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->undid_) === trim($cadaselect[1])) { $undid__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($undid__look))
          {
              $undid__look = $this->undid_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_undid_" . $sc_seq_vert . "\" class=\"css_undid__line\" style=\"" .  $sStyleReadLab_undid_ . "\">" . $this->form_format_readonly("undid_", $this->form_encode_input($undid__look)) . "</span><span id=\"id_read_off_undid_" . $sc_seq_vert . "\" class=\"css_read_off_undid_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_undid_ . "\">";
   echo " <span id=\"idAjaxSelect_undid_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_undid__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_undid_" . $sc_seq_vert . "\" name=\"undid_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->undid_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->undid_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_undid_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_undid_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant__line" id="hidden_field_data_cant_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cant_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_"]) &&  $this->nmgp_cmp_readonly["cant_"] == "on") { 

 ?>
<input type="hidden" name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) . "\">" . $cant_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cant_<?php echo $sc_seq_vert ?> css_cant__line" style="<?php echo $sStyleReadLab_cant_; ?>"><?php echo $this->form_format_readonly("cant_", $this->form_encode_input($this->cant_)); ?></span><span id="id_read_off_cant_<?php echo $sc_seq_vert ?>" class="css_read_off_cant_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cant__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_<?php echo $sc_seq_vert ?>" type=text name="cant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vlr_']) && $this->nmgp_cmp_hidden['vlr_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vlr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vlr__line" id="hidden_field_data_vlr_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vlr_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vlr__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vlr_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vlr_"]) &&  $this->nmgp_cmp_readonly["vlr_"] == "on") { 

 ?>
<input type="hidden" name="vlr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_) . "\">" . $vlr_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vlr_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vlr_<?php echo $sc_seq_vert ?> css_vlr__line" style="<?php echo $sStyleReadLab_vlr_; ?>"><?php echo $this->form_format_readonly("vlr_", $this->form_encode_input($this->vlr_)); ?></span><span id="id_read_off_vlr_<?php echo $sc_seq_vert ?>" class="css_read_off_vlr_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vlr_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vlr__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vlr_<?php echo $sc_seq_vert ?>" type=text name="vlr_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vlr_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=8"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vlr_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vlr_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vlr_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vlr_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vlr_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_iva__line" id="hidden_field_data_iva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_iva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_iva__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_); ?>"><span id="id_ajax_label_iva_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($iva_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['retefuente_']) && $this->nmgp_cmp_hidden['retefuente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="retefuente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($retefuente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_retefuente__line" id="hidden_field_data_retefuente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_retefuente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_retefuente__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="retefuente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($retefuente_); ?>"><span id="id_ajax_label_retefuente_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($retefuente_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['reteica_']) && $this->nmgp_cmp_hidden['reteica_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteica_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($reteica_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_reteica__line" id="hidden_field_data_reteica_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_reteica_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_reteica__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="reteica_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($reteica_); ?>"><span id="id_ajax_label_reteica_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($reteica_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteica_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteica_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['reteiva_']) && $this->nmgp_cmp_hidden['reteiva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($reteiva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_reteiva__line" id="hidden_field_data_reteiva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_reteiva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_reteiva__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="reteiva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($reteiva_); ?>"><span id="id_ajax_label_reteiva_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($reteiva_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteiva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteiva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_total__line" id="hidden_field_data_total_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_total_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_total__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_); ?>"><span id="id_ajax_label_total_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($total_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idmaestro_']) && $this->nmgp_cmp_hidden['idmaestro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idmaestro__line" id="hidden_field_data_idmaestro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idmaestro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idmaestro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idmaestro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idmaestro_"]) &&  $this->nmgp_cmp_readonly["idmaestro_"] == "on") { 

 ?>
<input type="hidden" name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) . "\">" . $idmaestro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idmaestro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idmaestro_<?php echo $sc_seq_vert ?> css_idmaestro__line" style="<?php echo $sStyleReadLab_idmaestro_; ?>"><?php echo $this->form_format_readonly("idmaestro_", $this->form_encode_input($this->idmaestro_)); ?></span><span id="id_read_off_idmaestro_<?php echo $sc_seq_vert ?>" class="css_read_off_idmaestro_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idmaestro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idmaestro__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_idmaestro_<?php echo $sc_seq_vert ?>" type=text name="idmaestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idmaestro_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idmaestro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idmaestro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idmaestro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idmaestro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idmaestro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['sede_']) && $this->nmgp_cmp_hidden['sede_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sede_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sede_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_sede__line" id="hidden_field_data_sede_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_sede_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_sede__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_sede_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sede_"]) &&  $this->nmgp_cmp_readonly["sede_"] == "on") { 

 ?>
<input type="hidden" name="sede_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sede_) . "\">" . $sede_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_sede_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-sede_<?php echo $sc_seq_vert ?> css_sede__line" style="<?php echo $sStyleReadLab_sede_; ?>"><?php echo $this->form_format_readonly("sede_", $this->form_encode_input($this->sede_)); ?></span><span id="id_read_off_sede_<?php echo $sc_seq_vert ?>" class="css_read_off_sede_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sede_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_sede__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sede_<?php echo $sc_seq_vert ?>" type=text name="sede_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sede_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sede_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sede_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sede_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sede_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sede_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_grupo_art__line" id="hidden_field_data_grupo_art_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_grupo_art_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_grupo_art__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_grupo_art_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_art_"]) &&  $this->nmgp_cmp_readonly["grupo_art_"] == "on") { 

 ?>
<input type="hidden" name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) . "\">" . $grupo_art_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_grupo_art_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-grupo_art_<?php echo $sc_seq_vert ?> css_grupo_art__line" style="<?php echo $sStyleReadLab_grupo_art_; ?>"><?php echo $this->form_format_readonly("grupo_art_", $this->form_encode_input($this->grupo_art_)); ?></span><span id="id_read_off_grupo_art_<?php echo $sc_seq_vert ?>" class="css_read_off_grupo_art_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_grupo_art_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_grupo_art__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_grupo_art_<?php echo $sc_seq_vert ?>" type=text name="grupo_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($grupo_art_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['grupo_art_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['grupo_art_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['grupo_art_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_art_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_art_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['obs_']) && $this->nmgp_cmp_hidden['obs_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_obs__line" id="hidden_field_data_obs_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_obs_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_obs__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_obs_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_"]) &&  $this->nmgp_cmp_readonly["obs_"] == "on") { 

 ?>
<input type="hidden" name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) . "\">" . $obs_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-obs_<?php echo $sc_seq_vert ?> css_obs__line" style="<?php echo $sStyleReadLab_obs_; ?>"><?php echo $this->form_format_readonly("obs_", $this->form_encode_input($this->obs_)); ?></span><span id="id_read_off_obs_<?php echo $sc_seq_vert ?>" class="css_read_off_obs_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_obs__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_<?php echo $sc_seq_vert ?>" type=text name="obs_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($obs_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=32767 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_doc_soporte_))
       {
           $this->nmgp_cmp_readonly['doc_soporte_'] = $sCheckRead_doc_soporte_;
       }
       if ('display: none;' == $sStyleHidden_doc_soporte_)
       {
           $this->nmgp_cmp_hidden['doc_soporte_'] = 'off';
       }
       if (isset($sCheckRead_fecha_))
       {
           $this->nmgp_cmp_readonly['fecha_'] = $sCheckRead_fecha_;
       }
       if ('display: none;' == $sStyleHidden_fecha_)
       {
           $this->nmgp_cmp_hidden['fecha_'] = 'off';
       }
       if (isset($sCheckRead_subcentro_))
       {
           $this->nmgp_cmp_readonly['subcentro_'] = $sCheckRead_subcentro_;
       }
       if ('display: none;' == $sStyleHidden_subcentro_)
       {
           $this->nmgp_cmp_hidden['subcentro_'] = 'off';
       }
       if (isset($sCheckRead_prov_))
       {
           $this->nmgp_cmp_readonly['prov_'] = $sCheckRead_prov_;
       }
       if ('display: none;' == $sStyleHidden_prov_)
       {
           $this->nmgp_cmp_hidden['prov_'] = 'off';
       }
       if (isset($sCheckRead_factura_))
       {
           $this->nmgp_cmp_readonly['factura_'] = $sCheckRead_factura_;
       }
       if ('display: none;' == $sStyleHidden_factura_)
       {
           $this->nmgp_cmp_hidden['factura_'] = 'off';
       }
       if (isset($sCheckRead_producto_))
       {
           $this->nmgp_cmp_readonly['producto_'] = $sCheckRead_producto_;
       }
       if ('display: none;' == $sStyleHidden_producto_)
       {
           $this->nmgp_cmp_hidden['producto_'] = 'off';
       }
       if (isset($sCheckRead_undid_))
       {
           $this->nmgp_cmp_readonly['undid_'] = $sCheckRead_undid_;
       }
       if ('display: none;' == $sStyleHidden_undid_)
       {
           $this->nmgp_cmp_hidden['undid_'] = 'off';
       }
       if (isset($sCheckRead_cant_))
       {
           $this->nmgp_cmp_readonly['cant_'] = $sCheckRead_cant_;
       }
       if ('display: none;' == $sStyleHidden_cant_)
       {
           $this->nmgp_cmp_hidden['cant_'] = 'off';
       }
       if (isset($sCheckRead_vlr_))
       {
           $this->nmgp_cmp_readonly['vlr_'] = $sCheckRead_vlr_;
       }
       if ('display: none;' == $sStyleHidden_vlr_)
       {
           $this->nmgp_cmp_hidden['vlr_'] = 'off';
       }
       if (isset($sCheckRead_iva_))
       {
           $this->nmgp_cmp_readonly['iva_'] = $sCheckRead_iva_;
       }
       if ('display: none;' == $sStyleHidden_iva_)
       {
           $this->nmgp_cmp_hidden['iva_'] = 'off';
       }
       if (isset($sCheckRead_retefuente_))
       {
           $this->nmgp_cmp_readonly['retefuente_'] = $sCheckRead_retefuente_;
       }
       if ('display: none;' == $sStyleHidden_retefuente_)
       {
           $this->nmgp_cmp_hidden['retefuente_'] = 'off';
       }
       if (isset($sCheckRead_reteica_))
       {
           $this->nmgp_cmp_readonly['reteica_'] = $sCheckRead_reteica_;
       }
       if ('display: none;' == $sStyleHidden_reteica_)
       {
           $this->nmgp_cmp_hidden['reteica_'] = 'off';
       }
       if (isset($sCheckRead_reteiva_))
       {
           $this->nmgp_cmp_readonly['reteiva_'] = $sCheckRead_reteiva_;
       }
       if ('display: none;' == $sStyleHidden_reteiva_)
       {
           $this->nmgp_cmp_hidden['reteiva_'] = 'off';
       }
       if (isset($sCheckRead_total_))
       {
           $this->nmgp_cmp_readonly['total_'] = $sCheckRead_total_;
       }
       if ('display: none;' == $sStyleHidden_total_)
       {
           $this->nmgp_cmp_hidden['total_'] = 'off';
       }
       if (isset($sCheckRead_idmaestro_))
       {
           $this->nmgp_cmp_readonly['idmaestro_'] = $sCheckRead_idmaestro_;
       }
       if ('display: none;' == $sStyleHidden_idmaestro_)
       {
           $this->nmgp_cmp_hidden['idmaestro_'] = 'off';
       }
       if (isset($sCheckRead_sede_))
       {
           $this->nmgp_cmp_readonly['sede_'] = $sCheckRead_sede_;
       }
       if ('display: none;' == $sStyleHidden_sede_)
       {
           $this->nmgp_cmp_hidden['sede_'] = 'off';
       }
       if (isset($sCheckRead_grupo_art_))
       {
           $this->nmgp_cmp_readonly['grupo_art_'] = $sCheckRead_grupo_art_;
       }
       if ('display: none;' == $sStyleHidden_grupo_art_)
       {
           $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
       }
       if (isset($sCheckRead_obs_))
       {
           $this->nmgp_cmp_readonly['obs_'] = $sCheckRead_obs_;
       }
       if ('display: none;' == $sStyleHidden_obs_)
       {
           $this->nmgp_cmp_hidden['obs_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form__tmp_det_causa_egr = $guarda_form_vert_form__tmp_det_causa_egr;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-12", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-14", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form__tmp_det_causa_egr");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form__tmp_det_causa_egr");
 parent.scAjaxDetailHeight("form__tmp_det_causa_egr", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form__tmp_det_causa_egr", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form__tmp_det_causa_egr", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['sc_modal'])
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
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			do_ajax_form__tmp_det_causa_egr_add_new_line(); return false;
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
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
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_det_causa_egr']['buttonStatus'] = $this->nmgp_botoes;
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
