<?php
class form_inconsistencias_detalles_form extends form_inconsistencias_detalles_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - inconsistencias_detalles"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - inconsistencias_detalles"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_redir_atualiz'] == 'ok')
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_inconsistencias_detalles/form_inconsistencias_detalles_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_inconsistencias_detalles_sajax_js.php");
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

include_once('form_inconsistencias_detalles_jquery.php');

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

  var iSeq_arttrucado_ = $(".sc-ui-autocomp-arttrucado_", elem).attr("id").substr(17);

  $(".sc-ui-autocomp-arttrucado_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "arttrucado_" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_inconsistencias_detalles_event_arttrucado__onchange) { do_ajax_form_inconsistencias_detalles_event_arttrucado__onchange(sRow); }
    }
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
     url: "form_inconsistencias_detalles.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_arttrucado_",
      script_case_init: document.F2.script_case_init.value
     },
     success: function (data) {
      if (data == "ss_time_out") {
          nm_move('novo');
      }
      response(data);
     }
    });
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'arttrucado_' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'arttrucado_' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_arttrucado_", elem).on("focus", function() {
    $("#id_sc_field_arttrucado_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_arttrucado_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_inconsistencias_detalles_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_inconsistencias_detalles'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_inconsistencias_detalles'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['add_sobrante'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "add_sobrante", "scBtnFn_add_sobrante()", "scBtnFn_add_sobrante()", "sc_add_sobrante_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_incons_det_']))
   {
       $this->nmgp_cmp_hidden['id_incons_det_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']))
   {
       $this->nmgp_cmp_hidden['inconsistencia_maestro_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['articulo_']))
   {
       $this->nmgp_cmp_hidden['articulo_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['bandera_']))
   {
       $this->nmgp_cmp_hidden['bandera_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['idcau_']))
   {
       $this->nmgp_cmp_hidden['idcau_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sStyleHidden_nombre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nombre_']) || $this->nmgp_cmp_hidden['nombre_'] == 'on') {
      if (!isset($this->nm_new_label['nombre_'])) {
          $this->nm_new_label['nombre_'] = "Nombre"; } ?>

    <TD class="scFormLabelOddMult css_nombre__label" id="hidden_field_label_nombre_" style="<?php echo $sStyleHidden_nombre_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['nombre_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "nombre")
      {
          $orderColName = "nombre";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-nombre\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'nombre')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sStyleHidden_cantidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_']) || $this->nmgp_cmp_hidden['cantidad_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_'])) {
          $this->nm_new_label['cantidad_'] = "Cantidad"; } ?>

    <TD class="scFormLabelOddMult css_cantidad__label" id="hidden_field_label_cantidad_" style="<?php echo $sStyleHidden_cantidad_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cantidad_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "cantidad")
      {
          $orderColName = "cantidad";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cantidad\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cantidad')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_incon_']) && $this->nmgp_cmp_hidden['tipo_incon_'] == 'off') { $sStyleHidden_tipo_incon_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_incon_']) || $this->nmgp_cmp_hidden['tipo_incon_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_incon_'])) {
          $this->nm_new_label['tipo_incon_'] = "Tipo Inconsistencia"; } ?>

    <TD class="scFormLabelOddMult css_tipo_incon__label" id="hidden_field_label_tipo_incon_" style="<?php echo $sStyleHidden_tipo_incon_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['tipo_incon_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "tipo_incon")
      {
          $orderColName = "tipo_incon";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-tipo_incon\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'tipo_incon')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['arttrucado_']) && $this->nmgp_cmp_hidden['arttrucado_'] == 'off') { $sStyleHidden_arttrucado_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['arttrucado_']) || $this->nmgp_cmp_hidden['arttrucado_'] == 'on') {
      if (!isset($this->nm_new_label['arttrucado_'])) {
          $this->nm_new_label['arttrucado_'] = "Articulo trucado"; } ?>

    <TD class="scFormLabelOddMult css_arttrucado__label" id="hidden_field_label_arttrucado_" style="<?php echo $sStyleHidden_arttrucado_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['arttrucado_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "arttrucado")
      {
          $orderColName = "arttrucado";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-arttrucado\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'arttrucado')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off') { $sStyleHidden_observacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['observacion_']) || $this->nmgp_cmp_hidden['observacion_'] == 'on') {
      if (!isset($this->nm_new_label['observacion_'])) {
          $this->nm_new_label['observacion_'] = "Observacion"; } ?>

    <TD class="scFormLabelOddMult css_observacion__label" id="hidden_field_label_observacion_" style="<?php echo $sStyleHidden_observacion_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['observacion_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "observacion")
      {
          $orderColName = "observacion";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-observacion\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'observacion')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['bandera_']) && $this->nmgp_cmp_hidden['bandera_'] == 'off') { $sStyleHidden_bandera_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['bandera_']) || $this->nmgp_cmp_hidden['bandera_'] == 'on') {
      if (!isset($this->nm_new_label['bandera_'])) {
          $this->nm_new_label['bandera_'] = "Bandera"; } ?>

    <TD class="scFormLabelOddMult css_bandera__label" id="hidden_field_label_bandera_" style="<?php echo $sStyleHidden_bandera_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['bandera_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "bandera")
      {
          $orderColName = "bandera";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-bandera\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'bandera')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sStyleHidden_articulo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulo_']) || $this->nmgp_cmp_hidden['articulo_'] == 'on') {
      if (!isset($this->nm_new_label['articulo_'])) {
          $this->nm_new_label['articulo_'] = "Articulo"; } ?>

    <TD class="scFormLabelOddMult css_articulo__label" id="hidden_field_label_articulo_" style="<?php echo $sStyleHidden_articulo_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['articulo_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "articulo")
      {
          $orderColName = "articulo";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-articulo\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'articulo')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']) && $this->nmgp_cmp_hidden['inconsistencia_maestro_'] == 'off') { $sStyleHidden_inconsistencia_maestro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']) || $this->nmgp_cmp_hidden['inconsistencia_maestro_'] == 'on') {
      if (!isset($this->nm_new_label['inconsistencia_maestro_'])) {
          $this->nm_new_label['inconsistencia_maestro_'] = "Inconsistencia Maestro"; } ?>

    <TD class="scFormLabelOddMult css_inconsistencia_maestro__label" id="hidden_field_label_inconsistencia_maestro_" style="<?php echo $sStyleHidden_inconsistencia_maestro_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['inconsistencia_maestro_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "inconsistencia_maestro")
      {
          $orderColName = "inconsistencia_maestro";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-inconsistencia_maestro\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'inconsistencia_maestro')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idcau_']) && $this->nmgp_cmp_hidden['idcau_'] == 'off') { $sStyleHidden_idcau_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idcau_']) || $this->nmgp_cmp_hidden['idcau_'] == 'on') {
      if (!isset($this->nm_new_label['idcau_'])) {
          $this->nm_new_label['idcau_'] = "Idcau"; } ?>

    <TD class="scFormLabelOddMult css_idcau__label" id="hidden_field_label_idcau_" style="<?php echo $sStyleHidden_idcau_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['idcau_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "idcau")
      {
          $orderColName = "idcau";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-idcau\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'idcau')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_incons_det_']) || $this->nmgp_cmp_hidden['id_incons_det_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_incons_det_'])) {
          $this->nm_new_label['id_incons_det_'] = "Id Incons Det"; } ?>

    <TD class="scFormLabelOddMult css_id_incons_det__label" id="hidden_field_label_id_incons_det_" style="<?php echo $sStyleHidden_id_incons_det_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_incons_det_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_cmp'] == "id_incons_det")
      {
          $orderColName = "id_incons_det";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id_incons_det\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id_incons_det')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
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
       $iStart = sizeof($this->form_vert_form_inconsistencias_detalles);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_inconsistencias_detalles = $this->form_vert_form_inconsistencias_detalles;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_inconsistencias_detalles))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_incons_det_']))
           {
               $this->nmgp_cmp_readonly['id_incons_det_'] = 'on';
           }
   foreach ($this->form_vert_form_inconsistencias_detalles as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['nombre_'] = true;
           $this->nmgp_cmp_readonly['cantidad_'] = true;
           $this->nmgp_cmp_readonly['tipo_incon_'] = true;
           $this->nmgp_cmp_readonly['arttrucado_'] = true;
           $this->nmgp_cmp_readonly['observacion_'] = true;
           $this->nmgp_cmp_readonly['bandera_'] = true;
           $this->nmgp_cmp_readonly['articulo_'] = true;
           $this->nmgp_cmp_readonly['inconsistencia_maestro_'] = true;
           $this->nmgp_cmp_readonly['idcau_'] = true;
           $this->nmgp_cmp_readonly['id_incons_det_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['nombre_']) || $this->nmgp_cmp_readonly['nombre_'] != "on") {$this->nmgp_cmp_readonly['nombre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_']) || $this->nmgp_cmp_readonly['cantidad_'] != "on") {$this->nmgp_cmp_readonly['cantidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_incon_']) || $this->nmgp_cmp_readonly['tipo_incon_'] != "on") {$this->nmgp_cmp_readonly['tipo_incon_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['arttrucado_']) || $this->nmgp_cmp_readonly['arttrucado_'] != "on") {$this->nmgp_cmp_readonly['arttrucado_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['observacion_']) || $this->nmgp_cmp_readonly['observacion_'] != "on") {$this->nmgp_cmp_readonly['observacion_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['bandera_']) || $this->nmgp_cmp_readonly['bandera_'] != "on") {$this->nmgp_cmp_readonly['bandera_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['articulo_']) || $this->nmgp_cmp_readonly['articulo_'] != "on") {$this->nmgp_cmp_readonly['articulo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['inconsistencia_maestro_']) || $this->nmgp_cmp_readonly['inconsistencia_maestro_'] != "on") {$this->nmgp_cmp_readonly['inconsistencia_maestro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idcau_']) || $this->nmgp_cmp_readonly['idcau_'] != "on") {$this->nmgp_cmp_readonly['idcau_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_incons_det_']) || $this->nmgp_cmp_readonly['id_incons_det_'] != "on") {$this->nmgp_cmp_readonly['id_incons_det_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->nombre_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['nombre_']; 
       $nombre_ = $this->nombre_; 
       $sStyleHidden_nombre_ = '';
       if (isset($sCheckRead_nombre_))
       {
           unset($sCheckRead_nombre_);
       }
       if (isset($this->nmgp_cmp_readonly['nombre_']))
       {
           $sCheckRead_nombre_ = $this->nmgp_cmp_readonly['nombre_'];
       }
       if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['nombre_']);
           $sStyleHidden_nombre_ = 'display: none;';
       }
       $bTestReadOnly_nombre_ = true;
       $sStyleReadLab_nombre_ = 'display: none;';
       $sStyleReadInp_nombre_ = '';
       if (isset($this->nmgp_cmp_readonly['nombre_']) && $this->nmgp_cmp_readonly['nombre_'] == 'on')
       {
           $bTestReadOnly_nombre_ = false;
           unset($this->nmgp_cmp_readonly['nombre_']);
           $sStyleReadLab_nombre_ = '';
           $sStyleReadInp_nombre_ = 'display: none;';
       }
       $this->cantidad_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['cantidad_']; 
       $cantidad_ = $this->cantidad_; 
       $sStyleHidden_cantidad_ = '';
       if (isset($sCheckRead_cantidad_))
       {
           unset($sCheckRead_cantidad_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_']))
       {
           $sCheckRead_cantidad_ = $this->nmgp_cmp_readonly['cantidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_']);
           $sStyleHidden_cantidad_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_ = true;
       $sStyleReadLab_cantidad_ = 'display: none;';
       $sStyleReadInp_cantidad_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_']) && $this->nmgp_cmp_readonly['cantidad_'] == 'on')
       {
           $bTestReadOnly_cantidad_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_']);
           $sStyleReadLab_cantidad_ = '';
           $sStyleReadInp_cantidad_ = 'display: none;';
       }
       $this->tipo_incon_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['tipo_incon_']; 
       $tipo_incon_ = $this->tipo_incon_; 
       $sStyleHidden_tipo_incon_ = '';
       if (isset($sCheckRead_tipo_incon_))
       {
           unset($sCheckRead_tipo_incon_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_incon_']))
       {
           $sCheckRead_tipo_incon_ = $this->nmgp_cmp_readonly['tipo_incon_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_incon_']) && $this->nmgp_cmp_hidden['tipo_incon_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_incon_']);
           $sStyleHidden_tipo_incon_ = 'display: none;';
       }
       $bTestReadOnly_tipo_incon_ = true;
       $sStyleReadLab_tipo_incon_ = 'display: none;';
       $sStyleReadInp_tipo_incon_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_incon_']) && $this->nmgp_cmp_readonly['tipo_incon_'] == 'on')
       {
           $bTestReadOnly_tipo_incon_ = false;
           unset($this->nmgp_cmp_readonly['tipo_incon_']);
           $sStyleReadLab_tipo_incon_ = '';
           $sStyleReadInp_tipo_incon_ = 'display: none;';
       }
       $this->arttrucado_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['arttrucado_']; 
       $arttrucado_ = $this->arttrucado_; 
       $sStyleHidden_arttrucado_ = '';
       if (isset($sCheckRead_arttrucado_))
       {
           unset($sCheckRead_arttrucado_);
       }
       if (isset($this->nmgp_cmp_readonly['arttrucado_']))
       {
           $sCheckRead_arttrucado_ = $this->nmgp_cmp_readonly['arttrucado_'];
       }
       if (isset($this->nmgp_cmp_hidden['arttrucado_']) && $this->nmgp_cmp_hidden['arttrucado_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['arttrucado_']);
           $sStyleHidden_arttrucado_ = 'display: none;';
       }
       $bTestReadOnly_arttrucado_ = true;
       $sStyleReadLab_arttrucado_ = 'display: none;';
       $sStyleReadInp_arttrucado_ = '';
       if (isset($this->nmgp_cmp_readonly['arttrucado_']) && $this->nmgp_cmp_readonly['arttrucado_'] == 'on')
       {
           $bTestReadOnly_arttrucado_ = false;
           unset($this->nmgp_cmp_readonly['arttrucado_']);
           $sStyleReadLab_arttrucado_ = '';
           $sStyleReadInp_arttrucado_ = 'display: none;';
       }
       $this->observacion_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['observacion_']; 
       $observacion_ = $this->observacion_; 
       $observacion__tmp = str_replace(array('\r\n', '\n\r', '\n', '\r'), array("\r\n", "\n\r", "\n", "\r"), $observacion_);
       $observacion__val = $observacion__tmp;
       $sStyleHidden_observacion_ = '';
       if (isset($sCheckRead_observacion_))
       {
           unset($sCheckRead_observacion_);
       }
       if (isset($this->nmgp_cmp_readonly['observacion_']))
       {
           $sCheckRead_observacion_ = $this->nmgp_cmp_readonly['observacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['observacion_']);
           $sStyleHidden_observacion_ = 'display: none;';
       }
       $bTestReadOnly_observacion_ = true;
       $sStyleReadLab_observacion_ = 'display: none;';
       $sStyleReadInp_observacion_ = '';
       if (isset($this->nmgp_cmp_readonly['observacion_']) && $this->nmgp_cmp_readonly['observacion_'] == 'on')
       {
           $bTestReadOnly_observacion_ = false;
           unset($this->nmgp_cmp_readonly['observacion_']);
           $sStyleReadLab_observacion_ = '';
           $sStyleReadInp_observacion_ = 'display: none;';
       }
       $this->bandera_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['bandera_']; 
       $bandera_ = $this->bandera_; 
       if (!isset($this->nmgp_cmp_hidden['bandera_']))
       {
           $this->nmgp_cmp_hidden['bandera_'] = 'off';
       }
       $sStyleHidden_bandera_ = '';
       if (isset($sCheckRead_bandera_))
       {
           unset($sCheckRead_bandera_);
       }
       if (isset($this->nmgp_cmp_readonly['bandera_']))
       {
           $sCheckRead_bandera_ = $this->nmgp_cmp_readonly['bandera_'];
       }
       if (isset($this->nmgp_cmp_hidden['bandera_']) && $this->nmgp_cmp_hidden['bandera_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['bandera_']);
           $sStyleHidden_bandera_ = 'display: none;';
       }
       $bTestReadOnly_bandera_ = true;
       $sStyleReadLab_bandera_ = 'display: none;';
       $sStyleReadInp_bandera_ = '';
       if (isset($this->nmgp_cmp_readonly['bandera_']) && $this->nmgp_cmp_readonly['bandera_'] == 'on')
       {
           $bTestReadOnly_bandera_ = false;
           unset($this->nmgp_cmp_readonly['bandera_']);
           $sStyleReadLab_bandera_ = '';
           $sStyleReadInp_bandera_ = 'display: none;';
       }
       $this->articulo_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['articulo_']; 
       $articulo_ = $this->articulo_; 
       if (!isset($this->nmgp_cmp_hidden['articulo_']))
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       $sStyleHidden_articulo_ = '';
       if (isset($sCheckRead_articulo_))
       {
           unset($sCheckRead_articulo_);
       }
       if (isset($this->nmgp_cmp_readonly['articulo_']))
       {
           $sCheckRead_articulo_ = $this->nmgp_cmp_readonly['articulo_'];
       }
       if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['articulo_']);
           $sStyleHidden_articulo_ = 'display: none;';
       }
       $bTestReadOnly_articulo_ = true;
       $sStyleReadLab_articulo_ = 'display: none;';
       $sStyleReadInp_articulo_ = '';
       if (isset($this->nmgp_cmp_readonly['articulo_']) && $this->nmgp_cmp_readonly['articulo_'] == 'on')
       {
           $bTestReadOnly_articulo_ = false;
           unset($this->nmgp_cmp_readonly['articulo_']);
           $sStyleReadLab_articulo_ = '';
           $sStyleReadInp_articulo_ = 'display: none;';
       }
       $this->inconsistencia_maestro_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['inconsistencia_maestro_']; 
       $inconsistencia_maestro_ = $this->inconsistencia_maestro_; 
       if (!isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']))
       {
           $this->nmgp_cmp_hidden['inconsistencia_maestro_'] = 'off';
       }
       $sStyleHidden_inconsistencia_maestro_ = '';
       if (isset($sCheckRead_inconsistencia_maestro_))
       {
           unset($sCheckRead_inconsistencia_maestro_);
       }
       if (isset($this->nmgp_cmp_readonly['inconsistencia_maestro_']))
       {
           $sCheckRead_inconsistencia_maestro_ = $this->nmgp_cmp_readonly['inconsistencia_maestro_'];
       }
       if (isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']) && $this->nmgp_cmp_hidden['inconsistencia_maestro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['inconsistencia_maestro_']);
           $sStyleHidden_inconsistencia_maestro_ = 'display: none;';
       }
       $bTestReadOnly_inconsistencia_maestro_ = true;
       $sStyleReadLab_inconsistencia_maestro_ = 'display: none;';
       $sStyleReadInp_inconsistencia_maestro_ = '';
       if (isset($this->nmgp_cmp_readonly['inconsistencia_maestro_']) && $this->nmgp_cmp_readonly['inconsistencia_maestro_'] == 'on')
       {
           $bTestReadOnly_inconsistencia_maestro_ = false;
           unset($this->nmgp_cmp_readonly['inconsistencia_maestro_']);
           $sStyleReadLab_inconsistencia_maestro_ = '';
           $sStyleReadInp_inconsistencia_maestro_ = 'display: none;';
       }
       $this->idcau_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['idcau_']; 
       $idcau_ = $this->idcau_; 
       if (!isset($this->nmgp_cmp_hidden['idcau_']))
       {
           $this->nmgp_cmp_hidden['idcau_'] = 'off';
       }
       $sStyleHidden_idcau_ = '';
       if (isset($sCheckRead_idcau_))
       {
           unset($sCheckRead_idcau_);
       }
       if (isset($this->nmgp_cmp_readonly['idcau_']))
       {
           $sCheckRead_idcau_ = $this->nmgp_cmp_readonly['idcau_'];
       }
       if (isset($this->nmgp_cmp_hidden['idcau_']) && $this->nmgp_cmp_hidden['idcau_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idcau_']);
           $sStyleHidden_idcau_ = 'display: none;';
       }
       $bTestReadOnly_idcau_ = true;
       $sStyleReadLab_idcau_ = 'display: none;';
       $sStyleReadInp_idcau_ = '';
       if (isset($this->nmgp_cmp_readonly['idcau_']) && $this->nmgp_cmp_readonly['idcau_'] == 'on')
       {
           $bTestReadOnly_idcau_ = false;
           unset($this->nmgp_cmp_readonly['idcau_']);
           $sStyleReadLab_idcau_ = '';
           $sStyleReadInp_idcau_ = 'display: none;';
       }
       $this->id_incons_det_ = $this->form_vert_form_inconsistencias_detalles[$sc_seq_vert]['id_incons_det_']; 
       $id_incons_det_ = $this->id_incons_det_; 
       if (!isset($this->nmgp_cmp_hidden['id_incons_det_']))
       {
           $this->nmgp_cmp_hidden['id_incons_det_'] = 'off';
       }
       $sStyleHidden_id_incons_det_ = '';
       if (isset($sCheckRead_id_incons_det_))
       {
           unset($sCheckRead_id_incons_det_);
       }
       if (isset($this->nmgp_cmp_readonly['id_incons_det_']))
       {
           $sCheckRead_id_incons_det_ = $this->nmgp_cmp_readonly['id_incons_det_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_incons_det_']) && $this->nmgp_cmp_hidden['id_incons_det_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_incons_det_']);
           $sStyleHidden_id_incons_det_ = 'display: none;';
       }
       $bTestReadOnly_id_incons_det_ = true;
       $sStyleReadLab_id_incons_det_ = 'display: none;';
       $sStyleReadInp_id_incons_det_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_incons_det_"]) &&  $this->nmgp_cmp_readonly["id_incons_det_"] == "on"))
       {
           $bTestReadOnly_id_incons_det_ = false;
           unset($this->nmgp_cmp_readonly['id_incons_det_']);
           $sStyleReadLab_id_incons_det_ = '';
           $sStyleReadInp_id_incons_det_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_inconsistencias_detalles_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_inconsistencias_detalles_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_inconsistencias_detalles_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_inconsistencias_detalles_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_inconsistencias_detalles_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_inconsistencias_detalles_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nombre__line" id="hidden_field_data_nombre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nombre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nombre__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_); ?>"><span id="id_ajax_label_nombre_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($nombre_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad__line" id="hidden_field_data_cantidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_"]) &&  $this->nmgp_cmp_readonly["cantidad_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">" . $cantidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_<?php echo $sc_seq_vert ?> css_cantidad__line" style="<?php echo $sStyleReadLab_cantidad_; ?>"><?php echo $this->form_format_readonly("cantidad_", $this->form_encode_input($this->cantidad_)); ?></span><span id="id_read_off_cantidad_<?php echo $sc_seq_vert ?>" class="css_read_off_cantidad_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidad_<?php echo $sc_seq_vert ?>" type=text name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_incon_']) && $this->nmgp_cmp_hidden['tipo_incon_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_incon_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_incon_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_incon__line" id="hidden_field_data_tipo_incon_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_incon_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_incon__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_incon_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_incon_"]) &&  $this->nmgp_cmp_readonly["tipo_incon_"] == "on") { 

 if ("0" == $this->tipo_incon_) { $tipo_incon__look = "NO APLICA";} 
 if ("1" == $this->tipo_incon_) { $tipo_incon__look = "FALTANTE";} 
 if ("2" == $this->tipo_incon_) { $tipo_incon__look = "SOBRANTE";} 
 if ("3" == $this->tipo_incon_) { $tipo_incon__look = "TRUCADO";} 
?>
<input type="hidden" name="tipo_incon_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_incon_) . "\">" . $tipo_incon__look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->tipo_incon_) { $tipo_incon__look = "NO APLICA";} 
 if ("1" == $this->tipo_incon_) { $tipo_incon__look = "FALTANTE";} 
 if ("2" == $this->tipo_incon_) { $tipo_incon__look = "SOBRANTE";} 
 if ("3" == $this->tipo_incon_) { $tipo_incon__look = "TRUCADO";} 
?>
<span id="id_read_on_tipo_incon_<?php echo $sc_seq_vert ; ?>"  class="css_tipo_incon__line" style="<?php echo $sStyleReadLab_tipo_incon_; ?>"><?php echo $this->form_format_readonly("tipo_incon_", $this->form_encode_input($tipo_incon__look)); ?></span><span id="id_read_off_tipo_incon_<?php echo $sc_seq_vert ; ?>" class="css_read_off_tipo_incon_ css_tipo_incon__line" style="<?php echo $sStyleReadInp_tipo_incon_; ?>"><div id="idAjaxRadio_tipo_incon_<?php echo $sc_seq_vert ; ?>" style="display: inline-block"  class="css_tipo_incon__line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_tipo_incon__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_incon_" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_incon_ sc-ui-radio-tipo_incon_<?php echo $sc_seq_vert ?> sc-js-input" type=radio name="tipo_incon_<?php echo $sc_seq_vert ?>" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_tipo_incon_'][] = '0'; ?>
<?php  if ("0" == $this->tipo_incon_)  { echo " checked" ;} ?><?php  if (empty($this->tipo_incon_)) { echo " checked" ;} ?>  onClick="do_ajax_form_inconsistencias_detalles_event_tipo_incon__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO APLICA</label> </div>
</TD>
  <TD class="scFormDataFontOddMult css_tipo_incon__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_incon_" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_incon_ sc-ui-radio-tipo_incon_<?php echo $sc_seq_vert ?> sc-js-input" type=radio name="tipo_incon_<?php echo $sc_seq_vert ?>" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_tipo_incon_'][] = '1'; ?>
<?php  if ("1" == $this->tipo_incon_)  { echo " checked" ;} ?>  onClick="do_ajax_form_inconsistencias_detalles_event_tipo_incon__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">FALTANTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_tipo_incon__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_incon_" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_incon_ sc-ui-radio-tipo_incon_<?php echo $sc_seq_vert ?> sc-js-input" type=radio name="tipo_incon_<?php echo $sc_seq_vert ?>" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_tipo_incon_'][] = '2'; ?>
<?php  if ("2" == $this->tipo_incon_)  { echo " checked" ;} ?>  onClick="do_ajax_form_inconsistencias_detalles_event_tipo_incon__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SOBRANTE</label> </div>
</TD>
  <TD class="scFormDataFontOddMult css_tipo_incon__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_incon_" . $sc_seq_vert . "-4"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_incon_ sc-ui-radio-tipo_incon_<?php echo $sc_seq_vert ?> sc-js-input" type=radio name="tipo_incon_<?php echo $sc_seq_vert ?>" value="3"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_tipo_incon_'][] = '3'; ?>
<?php  if ("3" == $this->tipo_incon_)  { echo " checked" ;} ?>  onClick="do_ajax_form_inconsistencias_detalles_event_tipo_incon__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">TRUCADO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_incon_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_incon_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['arttrucado_']) && $this->nmgp_cmp_hidden['arttrucado_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arttrucado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($arttrucado_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_arttrucado__line" id="hidden_field_data_arttrucado_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_arttrucado_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_arttrucado__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_arttrucado_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arttrucado_"]) &&  $this->nmgp_cmp_readonly["arttrucado_"] == "on") { 

 ?>
<input type="hidden" name="arttrucado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($arttrucado_) . "\">" . $arttrucado_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['arttrucado_'] = $this->arttrucado_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'] = array(); 
    }

   $old_value_cantidad_ = $this->cantidad_;
   $old_value_arttrucado_ = $this->arttrucado_;
   $old_value_bandera_ = $this->bandera_;
   $old_value_articulo_ = $this->articulo_;
   $old_value_inconsistencia_maestro_ = $this->inconsistencia_maestro_;
   $old_value_idcau_ = $this->idcau_;
   $old_value_id_incons_det_ = $this->id_incons_det_;
   $this->nm_tira_formatacao();

   $this->arttrucado_ = $aRecData['arttrucado_'];
   $this->nm_clear_val("arttrucado_");
   $aRecData['arttrucado_'] = $this->arttrucado_;

   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_arttrucado_ = $this->arttrucado_;
   $unformatted_value_bandera_ = $this->bandera_;
   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_inconsistencia_maestro_ = $this->inconsistencia_maestro_;
   $unformatted_value_idcau_ = $this->idcau_;
   $unformatted_value_id_incons_det_ = $this->id_incons_det_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre + ' ' + parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre,' ', parte_numero) FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre&' '&parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre + ' ' + parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->cantidad_ = $old_value_cantidad_;
   $this->arttrucado_ = $old_value_arttrucado_;
   $this->bandera_ = $old_value_bandera_;
   $this->articulo_ = $old_value_articulo_;
   $this->inconsistencia_maestro_ = $old_value_inconsistencia_maestro_;
   $this->idcau_ = $old_value_idcau_;
   $this->id_incons_det_ = $old_value_id_incons_det_;

   if ('' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_arttrucado_])) ? $aLookup[0][$unformatted_value_arttrucado_] : $this->arttrucado_;
$arttrucado__look = (isset($aLookup[0][$unformatted_value_arttrucado_])) ? $aLookup[0][$unformatted_value_arttrucado_] : $this->arttrucado_;
?>
<span id="id_read_on_arttrucado_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-arttrucado_<?php echo $sc_seq_vert ?> css_arttrucado__line" style="<?php echo $sStyleReadLab_arttrucado_; ?>"><?php echo $this->form_format_readonly("arttrucado_", str_replace("<", "&lt;", $arttrucado__look)); ?></span><span id="id_read_off_arttrucado_<?php echo $sc_seq_vert ?>" class="css_read_off_arttrucado_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arttrucado_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_arttrucado__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_arttrucado_<?php echo $sc_seq_vert ?>" type=text name="arttrucado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($arttrucado_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['arttrucado_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['arttrucado_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['arttrucado_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['arttrucado_'] = $this->arttrucado_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'] = array(); 
    }

   $old_value_cantidad_ = $this->cantidad_;
   $old_value_arttrucado_ = $this->arttrucado_;
   $old_value_bandera_ = $this->bandera_;
   $old_value_articulo_ = $this->articulo_;
   $old_value_inconsistencia_maestro_ = $this->inconsistencia_maestro_;
   $old_value_idcau_ = $this->idcau_;
   $old_value_id_incons_det_ = $this->id_incons_det_;
   $this->nm_tira_formatacao();

   $this->arttrucado_ = $aRecData['arttrucado_'];
   $this->nm_clear_val("arttrucado_");
   $aRecData['arttrucado_'] = $this->arttrucado_;

   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_arttrucado_ = $this->arttrucado_;
   $unformatted_value_bandera_ = $this->bandera_;
   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_inconsistencia_maestro_ = $this->inconsistencia_maestro_;
   $unformatted_value_idcau_ = $this->idcau_;
   $unformatted_value_id_incons_det_ = $this->id_incons_det_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre + ' ' + parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre,' ', parte_numero) FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre&' '&parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre + ' ' + parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre||' '||parte_numero FROM articulo WHERE (centrocost = '" . $_SESSION['usr_empresa'] . "') AND idarticulo = " . $aRecData['arttrucado_'] . " ORDER BY referencia_anter, nombre, parte_numero";
   }
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->cantidad_ = $old_value_cantidad_;
   $this->arttrucado_ = $old_value_arttrucado_;
   $this->bandera_ = $old_value_bandera_;
   $this->articulo_ = $old_value_articulo_;
   $this->inconsistencia_maestro_ = $old_value_inconsistencia_maestro_;
   $this->idcau_ = $old_value_idcau_;
   $this->id_incons_det_ = $old_value_id_incons_det_;

   if ('' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'] && '' != $aRecData['arttrucado_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['Lookup_arttrucado_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_arttrucado_])) ? $aLookup[0][$unformatted_value_arttrucado_] : '';
$arttrucado__look = (isset($aLookup[0][$unformatted_value_arttrucado_])) ? $aLookup[0][$unformatted_value_arttrucado_] : '';
?>
<input type="text" id="id_ac_arttrucado_<?php echo $sc_seq_vert; ?>" name="arttrucado_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-arttrucado_ sc-js-input css_arttrucado__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="35" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arttrucado_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arttrucado_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['observacion_']) && $this->nmgp_cmp_hidden['observacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($observacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_observacion__line" id="hidden_field_data_observacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_observacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_observacion__line" style="vertical-align: top;padding: 0px">
<?php
$observacion__val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion_));

?>

<?php if ($bTestReadOnly_observacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion_"]) &&  $this->nmgp_cmp_readonly["observacion_"] == "on") { 

 ?>
<input type="hidden" name="observacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($observacion_) . "\">" . $observacion__val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-observacion_<?php echo $sc_seq_vert ?> css_observacion__line" style="<?php echo $sStyleReadLab_observacion_; ?>"><?php echo $this->form_format_readonly("observacion_", $this->form_encode_input($observacion__val)); ?></span><span id="id_read_off_observacion_<?php echo $sc_seq_vert ?>" class="css_read_off_observacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion_; ?>">
 <textarea class="sc-js-input scFormObjectOddMult css_observacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion_<?php echo $sc_seq_vert ?>" id="id_sc_field_observacion_<?php echo $sc_seq_vert ?>" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion_; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['bandera_']) && $this->nmgp_cmp_hidden['bandera_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bandera_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($bandera_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_bandera__line" id="hidden_field_data_bandera_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_bandera_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_bandera__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_bandera_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bandera_"]) &&  $this->nmgp_cmp_readonly["bandera_"] == "on") { 

 ?>
<input type="hidden" name="bandera_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($bandera_) . "\">" . $bandera_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_bandera_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-bandera_<?php echo $sc_seq_vert ?> css_bandera__line" style="<?php echo $sStyleReadLab_bandera_; ?>"><?php echo $this->form_format_readonly("bandera_", $this->form_encode_input($this->bandera_)); ?></span><span id="id_read_off_bandera_<?php echo $sc_seq_vert ?>" class="css_read_off_bandera_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_bandera_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_bandera__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_bandera_<?php echo $sc_seq_vert ?>" type=text name="bandera_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($bandera_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['bandera_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['bandera_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['bandera_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bandera_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bandera_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulo__line" id="hidden_field_data_articulo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on") { 

 ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">" . $articulo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_articulo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-articulo_<?php echo $sc_seq_vert ?> css_articulo__line" style="<?php echo $sStyleReadLab_articulo_; ?>"><?php echo $this->form_format_readonly("articulo_", $this->form_encode_input($this->articulo_)); ?></span><span id="id_read_off_articulo_<?php echo $sc_seq_vert ?>" class="css_read_off_articulo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_articulo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_articulo_<?php echo $sc_seq_vert ?>" type=text name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['articulo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['inconsistencia_maestro_']) && $this->nmgp_cmp_hidden['inconsistencia_maestro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inconsistencia_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($inconsistencia_maestro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_inconsistencia_maestro__line" id="hidden_field_data_inconsistencia_maestro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_inconsistencia_maestro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_inconsistencia_maestro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_inconsistencia_maestro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inconsistencia_maestro_"]) &&  $this->nmgp_cmp_readonly["inconsistencia_maestro_"] == "on") { 

 ?>
<input type="hidden" name="inconsistencia_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($inconsistencia_maestro_) . "\">" . $inconsistencia_maestro_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_inconsistencia_maestro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-inconsistencia_maestro_<?php echo $sc_seq_vert ?> css_inconsistencia_maestro__line" style="<?php echo $sStyleReadLab_inconsistencia_maestro_; ?>"><?php echo $this->form_format_readonly("inconsistencia_maestro_", $this->form_encode_input($this->inconsistencia_maestro_)); ?></span><span id="id_read_off_inconsistencia_maestro_<?php echo $sc_seq_vert ?>" class="css_read_off_inconsistencia_maestro_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inconsistencia_maestro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_inconsistencia_maestro__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inconsistencia_maestro_<?php echo $sc_seq_vert ?>" type=text name="inconsistencia_maestro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($inconsistencia_maestro_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inconsistencia_maestro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inconsistencia_maestro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inconsistencia_maestro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inconsistencia_maestro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inconsistencia_maestro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idcau_']) && $this->nmgp_cmp_hidden['idcau_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idcau_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcau_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idcau__line" id="hidden_field_data_idcau_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idcau_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idcau__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idcau_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idcau_"]) &&  $this->nmgp_cmp_readonly["idcau_"] == "on") { 

 ?>
<input type="hidden" name="idcau_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcau_) . "\">" . $idcau_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idcau_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idcau_<?php echo $sc_seq_vert ?> css_idcau__line" style="<?php echo $sStyleReadLab_idcau_; ?>"><?php echo $this->form_format_readonly("idcau_", $this->form_encode_input($this->idcau_)); ?></span><span id="id_read_off_idcau_<?php echo $sc_seq_vert ?>" class="css_read_off_idcau_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idcau_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idcau__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_idcau_<?php echo $sc_seq_vert ?>" type=text name="idcau_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idcau_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idcau_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idcau_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idcau_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idcau_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idcau_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_incons_det_']) && $this->nmgp_cmp_hidden['id_incons_det_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_incons_det_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_incons_det_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_incons_det__line" id="hidden_field_data_id_incons_det_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_incons_det_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_incons_det__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_incons_det_<?php echo $sc_seq_vert ?>" class="css_id_incons_det__line" style="<?php echo $sStyleReadLab_id_incons_det_; ?>"><?php echo $this->form_format_readonly("id_incons_det_", $this->form_encode_input($this->id_incons_det_)); ?></span><span id="id_read_off_id_incons_det_<?php echo $sc_seq_vert ?>" class="css_read_off_id_incons_det_" style="<?php echo $sStyleReadInp_id_incons_det_; ?>"><input type="hidden" id="id_sc_field_id_incons_det_<?php echo $sc_seq_vert ?>" name="id_incons_det_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_incons_det_) . "\">"?>
<span id="id_ajax_label_id_incons_det_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_incons_det_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_incons_det_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_incons_det_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_nombre_))
       {
           $this->nmgp_cmp_readonly['nombre_'] = $sCheckRead_nombre_;
       }
       if ('display: none;' == $sStyleHidden_nombre_)
       {
           $this->nmgp_cmp_hidden['nombre_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_))
       {
           $this->nmgp_cmp_readonly['cantidad_'] = $sCheckRead_cantidad_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_)
       {
           $this->nmgp_cmp_hidden['cantidad_'] = 'off';
       }
       if (isset($sCheckRead_tipo_incon_))
       {
           $this->nmgp_cmp_readonly['tipo_incon_'] = $sCheckRead_tipo_incon_;
       }
       if ('display: none;' == $sStyleHidden_tipo_incon_)
       {
           $this->nmgp_cmp_hidden['tipo_incon_'] = 'off';
       }
       if (isset($sCheckRead_arttrucado_))
       {
           $this->nmgp_cmp_readonly['arttrucado_'] = $sCheckRead_arttrucado_;
       }
       if ('display: none;' == $sStyleHidden_arttrucado_)
       {
           $this->nmgp_cmp_hidden['arttrucado_'] = 'off';
       }
       if (isset($sCheckRead_observacion_))
       {
           $this->nmgp_cmp_readonly['observacion_'] = $sCheckRead_observacion_;
       }
       if ('display: none;' == $sStyleHidden_observacion_)
       {
           $this->nmgp_cmp_hidden['observacion_'] = 'off';
       }
       if (isset($sCheckRead_bandera_))
       {
           $this->nmgp_cmp_readonly['bandera_'] = $sCheckRead_bandera_;
       }
       if ('display: none;' == $sStyleHidden_bandera_)
       {
           $this->nmgp_cmp_hidden['bandera_'] = 'off';
       }
       if (isset($sCheckRead_articulo_))
       {
           $this->nmgp_cmp_readonly['articulo_'] = $sCheckRead_articulo_;
       }
       if ('display: none;' == $sStyleHidden_articulo_)
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       if (isset($sCheckRead_inconsistencia_maestro_))
       {
           $this->nmgp_cmp_readonly['inconsistencia_maestro_'] = $sCheckRead_inconsistencia_maestro_;
       }
       if ('display: none;' == $sStyleHidden_inconsistencia_maestro_)
       {
           $this->nmgp_cmp_hidden['inconsistencia_maestro_'] = 'off';
       }
       if (isset($sCheckRead_idcau_))
       {
           $this->nmgp_cmp_readonly['idcau_'] = $sCheckRead_idcau_;
       }
       if ('display: none;' == $sStyleHidden_idcau_)
       {
           $this->nmgp_cmp_hidden['idcau_'] = 'off';
       }
       if (isset($sCheckRead_id_incons_det_))
       {
           $this->nmgp_cmp_readonly['id_incons_det_'] = $sCheckRead_id_incons_det_;
       }
       if ('display: none;' == $sStyleHidden_id_incons_det_)
       {
           $this->nmgp_cmp_hidden['id_incons_det_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_inconsistencias_detalles = $guarda_form_vert_form_inconsistencias_detalles;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-6", "", "");?>
 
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
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_inconsistencias_detalles");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_inconsistencias_detalles");
 parent.scAjaxDetailHeight("form_inconsistencias_detalles", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_inconsistencias_detalles", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_inconsistencias_detalles", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['sc_modal'])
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
		if ($("#sc_b_upd_b.sc-unique-btn-4").length && $("#sc_b_upd_b.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_add_sobrante() {
		if ($("#sc_add_sobrante_top").length && $("#sc_add_sobrante_top").is(":visible")) {
			sc_btn_add_sobrante()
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
		if ($("#sc_b_ini_b.sc-unique-btn-2").length && $("#sc_b_ini_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-3").length && $("#sc_b_ret_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-5").length && $("#sc_b_avc_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-6").length && $("#sc_b_fim_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-7").length && $("#sc_b_sai_b.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_inconsistencias_detalles']['buttonStatus'] = $this->nmgp_botoes;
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
