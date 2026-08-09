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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " gs_audio"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " gs_audio"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_form_audio/gs_form_audio_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_form_audio_mob_sajax_js.php");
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
<?php

include_once('gs_form_audio_mob_jquery.php');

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

  $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
     $(".scBtnGrpClick").mouseup(function(){
          event.preventDefault();
          if(event.target !== event.currentTarget) return;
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

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_3,#hidden_bloco_5,#hidden_bloco_6,#hidden_bloco_7,#hidden_bloco_8,#hidden_bloco_9,#hidden_bloco_10").each(function() {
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
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_0": true,
    "hidden_bloco_1": true,
    "hidden_bloco_3": true,
    "hidden_bloco_5": true,
    "hidden_bloco_6": true,
    "hidden_bloco_7": true,
    "hidden_bloco_8": true,
    "hidden_bloco_9": true,
    "hidden_bloco_10": true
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['gs_form_audio']['error_buffer']) && '' != $_SESSION['scriptcase']['gs_form_audio']['error_buffer'])
{
    echo $_SESSION['scriptcase']['gs_form_audio']['error_buffer'];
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
 include_once("gs_form_audio_mob_js0.php");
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
               action="gs_form_audio_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_audio" value="<?php  echo $this->form_encode_input($this->id_audio) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_form_audio_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_form_audio_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="90%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['fast_search'][2] : "";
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
        $sCondStyle = ($this->nmgp_botoes['new'] != 'off' || $this->nmgp_botoes['insert'] != 'off' || $this->nmgp_botoes['exit'] != 'off' || $this->nmgp_botoes['update'] != 'off' || $this->nmgp_botoes['delete'] != 'off' || $this->nmgp_botoes['copy'] != 'off') ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_2", "scBtnGrpShow('group_2_t')", "scBtnGrpShow('group_2_t')", "sc_btgp_btn_group_2_t", "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "", "", "__sc_grp__");?>
 
<?php
        $NM_btn = true;
echo nmButtonGroupTableOutput($this->arr_buttons, "group_group_2", 'group_2', 't', '', 'ini');
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_new_t">
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "group_2");?>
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
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "group_2");?>
  </div>
 
<?php
        $NM_btn = true;
    }
echo nmButtonGroupTableOutput($this->arr_buttons, "", '', '', '', 'fim');
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-19", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['empty_filter'] = true;
       }
  }
?>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>INFORMACIÓN DEL TRABAJADOR<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ocupacion_anterior']))
    {
        $this->nm_new_label['ocupacion_anterior'] = "Ocupacion Anterior";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ocupacion_anterior = $this->ocupacion_anterior;
   $sStyleHidden_ocupacion_anterior = '';
   if (isset($this->nmgp_cmp_hidden['ocupacion_anterior']) && $this->nmgp_cmp_hidden['ocupacion_anterior'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ocupacion_anterior']);
       $sStyleHidden_ocupacion_anterior = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ocupacion_anterior = 'display: none;';
   $sStyleReadInp_ocupacion_anterior = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ocupacion_anterior']) && $this->nmgp_cmp_readonly['ocupacion_anterior'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ocupacion_anterior']);
       $sStyleReadLab_ocupacion_anterior = '';
       $sStyleReadInp_ocupacion_anterior = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ocupacion_anterior']) && $this->nmgp_cmp_hidden['ocupacion_anterior'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ocupacion_anterior" value="<?php echo $this->form_encode_input($ocupacion_anterior) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ocupacion_anterior_line" id="hidden_field_data_ocupacion_anterior" style="<?php echo $sStyleHidden_ocupacion_anterior; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ocupacion_anterior_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ocupacion_anterior_label" style=""><span id="id_label_ocupacion_anterior"><?php echo $this->nm_new_label['ocupacion_anterior']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ocupacion_anterior"]) &&  $this->nmgp_cmp_readonly["ocupacion_anterior"] == "on") { 

 ?>
<input type="hidden" name="ocupacion_anterior" value="<?php echo $this->form_encode_input($ocupacion_anterior) . "\">" . $ocupacion_anterior . ""; ?>
<?php } else { ?>
<span id="id_read_on_ocupacion_anterior" class="sc-ui-readonly-ocupacion_anterior css_ocupacion_anterior_line" style="<?php echo $sStyleReadLab_ocupacion_anterior; ?>"><?php echo $this->form_format_readonly("ocupacion_anterior", $this->form_encode_input($this->ocupacion_anterior)); ?></span><span id="id_read_off_ocupacion_anterior" class="css_read_off_ocupacion_anterior<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ocupacion_anterior; ?>">
 <input class="sc-js-input scFormObjectOdd css_ocupacion_anterior_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ocupacion_anterior" type=text name="ocupacion_anterior" value="<?php echo $this->form_encode_input($ocupacion_anterior) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=200 alt="{datatype: 'text', maxLength: 200, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ocupacion_anterior_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ocupacion_anterior_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exposicion_ruido']))
    {
        $this->nm_new_label['exposicion_ruido'] = "Exposicion a Ruido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exposicion_ruido = $this->exposicion_ruido;
   $sStyleHidden_exposicion_ruido = '';
   if (isset($this->nmgp_cmp_hidden['exposicion_ruido']) && $this->nmgp_cmp_hidden['exposicion_ruido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exposicion_ruido']);
       $sStyleHidden_exposicion_ruido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exposicion_ruido = 'display: none;';
   $sStyleReadInp_exposicion_ruido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exposicion_ruido']) && $this->nmgp_cmp_readonly['exposicion_ruido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exposicion_ruido']);
       $sStyleReadLab_exposicion_ruido = '';
       $sStyleReadInp_exposicion_ruido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exposicion_ruido']) && $this->nmgp_cmp_hidden['exposicion_ruido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exposicion_ruido" value="<?php echo $this->form_encode_input($exposicion_ruido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exposicion_ruido_line" id="hidden_field_data_exposicion_ruido" style="<?php echo $sStyleHidden_exposicion_ruido; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exposicion_ruido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exposicion_ruido_label" style=""><span id="id_label_exposicion_ruido"><?php echo $this->nm_new_label['exposicion_ruido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exposicion_ruido"]) &&  $this->nmgp_cmp_readonly["exposicion_ruido"] == "on") { 

 if ("1" == $this->exposicion_ruido) { $exposicion_ruido_look = "Si";} 
 if ("2" == $this->exposicion_ruido) { $exposicion_ruido_look = "No";} 
?>
<input type="hidden" name="exposicion_ruido" value="<?php echo $this->form_encode_input($exposicion_ruido) . "\">" . $exposicion_ruido_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->exposicion_ruido) { $exposicion_ruido_look = "Si";} 
 if ("2" == $this->exposicion_ruido) { $exposicion_ruido_look = "No";} 
?>
<span id="id_read_on_exposicion_ruido"  class="css_exposicion_ruido_line" style="<?php echo $sStyleReadLab_exposicion_ruido; ?>"><?php echo $this->form_format_readonly("exposicion_ruido", $this->form_encode_input($exposicion_ruido_look)); ?></span><span id="id_read_off_exposicion_ruido" class="css_read_off_exposicion_ruido css_exposicion_ruido_line" style="<?php echo $sStyleReadInp_exposicion_ruido; ?>"><div id="idAjaxRadio_exposicion_ruido" style="display: inline-block"  class="css_exposicion_ruido_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_exposicion_ruido_line"><?php $tempOptionId = "id-opt-exposicion_ruido" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-exposicion_ruido sc-ui-radio-exposicion_ruido" type=radio name="exposicion_ruido" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido'][] = '1'; ?>
<?php  if ("1" == $this->exposicion_ruido)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Si</label></TD>
  <TD class="scFormDataFontOdd css_exposicion_ruido_line"><?php $tempOptionId = "id-opt-exposicion_ruido" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-exposicion_ruido sc-ui-radio-exposicion_ruido" type=radio name="exposicion_ruido" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_exposicion_ruido'][] = '2'; ?>
<?php  if ("2" == $this->exposicion_ruido)  { echo " checked" ;} ?><?php  if (empty($this->exposicion_ruido)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">No</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exposicion_ruido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exposicion_ruido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['antiguedad_anterior']))
    {
        $this->nm_new_label['antiguedad_anterior'] = "Antiguedad en Cargo Anterior";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antiguedad_anterior = $this->antiguedad_anterior;
   $sStyleHidden_antiguedad_anterior = '';
   if (isset($this->nmgp_cmp_hidden['antiguedad_anterior']) && $this->nmgp_cmp_hidden['antiguedad_anterior'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antiguedad_anterior']);
       $sStyleHidden_antiguedad_anterior = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antiguedad_anterior = 'display: none;';
   $sStyleReadInp_antiguedad_anterior = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antiguedad_anterior']) && $this->nmgp_cmp_readonly['antiguedad_anterior'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antiguedad_anterior']);
       $sStyleReadLab_antiguedad_anterior = '';
       $sStyleReadInp_antiguedad_anterior = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antiguedad_anterior']) && $this->nmgp_cmp_hidden['antiguedad_anterior'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="antiguedad_anterior" value="<?php echo $this->form_encode_input($antiguedad_anterior) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_antiguedad_anterior_line" id="hidden_field_data_antiguedad_anterior" style="<?php echo $sStyleHidden_antiguedad_anterior; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antiguedad_anterior_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antiguedad_anterior_label" style=""><span id="id_label_antiguedad_anterior"><?php echo $this->nm_new_label['antiguedad_anterior']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antiguedad_anterior"]) &&  $this->nmgp_cmp_readonly["antiguedad_anterior"] == "on") { 

 ?>
<input type="hidden" name="antiguedad_anterior" value="<?php echo $this->form_encode_input($antiguedad_anterior) . "\">" . $antiguedad_anterior . ""; ?>
<?php } else { ?>
<span id="id_read_on_antiguedad_anterior" class="sc-ui-readonly-antiguedad_anterior css_antiguedad_anterior_line" style="<?php echo $sStyleReadLab_antiguedad_anterior; ?>"><?php echo $this->form_format_readonly("antiguedad_anterior", $this->form_encode_input($this->antiguedad_anterior)); ?></span><span id="id_read_off_antiguedad_anterior" class="css_read_off_antiguedad_anterior<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_antiguedad_anterior; ?>">
 <input class="sc-js-input scFormObjectOdd css_antiguedad_anterior_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_antiguedad_anterior" type=text name="antiguedad_anterior" value="<?php echo $this->form_encode_input($antiguedad_anterior) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antiguedad_anterior_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antiguedad_anterior_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['utilizaba_proteccion']))
    {
        $this->nm_new_label['utilizaba_proteccion'] = "Utilizaba Elementos de Protección Auditiva?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $utilizaba_proteccion = $this->utilizaba_proteccion;
   $sStyleHidden_utilizaba_proteccion = '';
   if (isset($this->nmgp_cmp_hidden['utilizaba_proteccion']) && $this->nmgp_cmp_hidden['utilizaba_proteccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['utilizaba_proteccion']);
       $sStyleHidden_utilizaba_proteccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_utilizaba_proteccion = 'display: none;';
   $sStyleReadInp_utilizaba_proteccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['utilizaba_proteccion']) && $this->nmgp_cmp_readonly['utilizaba_proteccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['utilizaba_proteccion']);
       $sStyleReadLab_utilizaba_proteccion = '';
       $sStyleReadInp_utilizaba_proteccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['utilizaba_proteccion']) && $this->nmgp_cmp_hidden['utilizaba_proteccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="utilizaba_proteccion" value="<?php echo $this->form_encode_input($utilizaba_proteccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_utilizaba_proteccion_line" id="hidden_field_data_utilizaba_proteccion" style="<?php echo $sStyleHidden_utilizaba_proteccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_utilizaba_proteccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_utilizaba_proteccion_label" style=""><span id="id_label_utilizaba_proteccion"><?php echo $this->nm_new_label['utilizaba_proteccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["utilizaba_proteccion"]) &&  $this->nmgp_cmp_readonly["utilizaba_proteccion"] == "on") { 

 if ("1" == $this->utilizaba_proteccion) { $utilizaba_proteccion_look = "Si";} 
 if ("2" == $this->utilizaba_proteccion) { $utilizaba_proteccion_look = "No";} 
?>
<input type="hidden" name="utilizaba_proteccion" value="<?php echo $this->form_encode_input($utilizaba_proteccion) . "\">" . $utilizaba_proteccion_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->utilizaba_proteccion) { $utilizaba_proteccion_look = "Si";} 
 if ("2" == $this->utilizaba_proteccion) { $utilizaba_proteccion_look = "No";} 
?>
<span id="id_read_on_utilizaba_proteccion"  class="css_utilizaba_proteccion_line" style="<?php echo $sStyleReadLab_utilizaba_proteccion; ?>"><?php echo $this->form_format_readonly("utilizaba_proteccion", $this->form_encode_input($utilizaba_proteccion_look)); ?></span><span id="id_read_off_utilizaba_proteccion" class="css_read_off_utilizaba_proteccion css_utilizaba_proteccion_line" style="<?php echo $sStyleReadInp_utilizaba_proteccion; ?>"><div id="idAjaxRadio_utilizaba_proteccion" style="display: inline-block"  class="css_utilizaba_proteccion_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_utilizaba_proteccion_line"><?php $tempOptionId = "id-opt-utilizaba_proteccion" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-utilizaba_proteccion sc-ui-radio-utilizaba_proteccion" type=radio name="utilizaba_proteccion" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion'][] = '1'; ?>
<?php  if ("1" == $this->utilizaba_proteccion)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Si</label></TD>
  <TD class="scFormDataFontOdd css_utilizaba_proteccion_line"><?php $tempOptionId = "id-opt-utilizaba_proteccion" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-utilizaba_proteccion sc-ui-radio-utilizaba_proteccion" type=radio name="utilizaba_proteccion" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_utilizaba_proteccion'][] = '2'; ?>
<?php  if ("2" == $this->utilizaba_proteccion)  { echo " checked" ;} ?><?php  if (empty($this->utilizaba_proteccion)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">No</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_utilizaba_proteccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_utilizaba_proteccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_proteccion']))
    {
        $this->nm_new_label['tipo_proteccion'] = "Tipo de Protección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_proteccion = $this->tipo_proteccion;
   $sStyleHidden_tipo_proteccion = '';
   if (isset($this->nmgp_cmp_hidden['tipo_proteccion']) && $this->nmgp_cmp_hidden['tipo_proteccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_proteccion']);
       $sStyleHidden_tipo_proteccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_proteccion = 'display: none;';
   $sStyleReadInp_tipo_proteccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_proteccion']) && $this->nmgp_cmp_readonly['tipo_proteccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_proteccion']);
       $sStyleReadLab_tipo_proteccion = '';
       $sStyleReadInp_tipo_proteccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_proteccion']) && $this->nmgp_cmp_hidden['tipo_proteccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_proteccion" value="<?php echo $this->form_encode_input($tipo_proteccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_proteccion_line" id="hidden_field_data_tipo_proteccion" style="<?php echo $sStyleHidden_tipo_proteccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_proteccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_proteccion_label" style=""><span id="id_label_tipo_proteccion"><?php echo $this->nm_new_label['tipo_proteccion']; ?></span></span><br>
<?php
$tipo_proteccion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($tipo_proteccion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_proteccion"]) &&  $this->nmgp_cmp_readonly["tipo_proteccion"] == "on") { 

 ?>
<input type="hidden" name="tipo_proteccion" value="<?php echo $this->form_encode_input($tipo_proteccion) . "\">" . $tipo_proteccion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_tipo_proteccion" class="sc-ui-readonly-tipo_proteccion css_tipo_proteccion_line" style="<?php echo $sStyleReadLab_tipo_proteccion; ?>"><?php echo $this->form_format_readonly("tipo_proteccion", $this->form_encode_input($tipo_proteccion_val)); ?></span><span id="id_read_off_tipo_proteccion" class="css_read_off_tipo_proteccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tipo_proteccion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_tipo_proteccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="tipo_proteccion" id="id_sc_field_tipo_proteccion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $tipo_proteccion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_proteccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_proteccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_proteccion_dumb = ('' == $sStyleHidden_tipo_proteccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_proteccion_dumb" style="<?php echo $sStyleHidden_tipo_proteccion_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>HISTORIAL LABORAL EXPOSICIÓN ACTUAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['motivo_evaluacion']))
   {
       $this->nm_new_label['motivo_evaluacion'] = "Motivo de Evaluación Auditiva";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motivo_evaluacion = $this->motivo_evaluacion;
   $sStyleHidden_motivo_evaluacion = '';
   if (isset($this->nmgp_cmp_hidden['motivo_evaluacion']) && $this->nmgp_cmp_hidden['motivo_evaluacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motivo_evaluacion']);
       $sStyleHidden_motivo_evaluacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motivo_evaluacion = 'display: none;';
   $sStyleReadInp_motivo_evaluacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motivo_evaluacion']) && $this->nmgp_cmp_readonly['motivo_evaluacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motivo_evaluacion']);
       $sStyleReadLab_motivo_evaluacion = '';
       $sStyleReadInp_motivo_evaluacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motivo_evaluacion']) && $this->nmgp_cmp_hidden['motivo_evaluacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="motivo_evaluacion" value="<?php echo $this->form_encode_input($this->motivo_evaluacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->motivo_evaluacion_1 = explode(";", trim($this->motivo_evaluacion));
  } 
  else
  {
      if (empty($this->motivo_evaluacion))
      {
          $this->motivo_evaluacion_1 = array(); 
      } 
      else
      {
          $this->motivo_evaluacion_1 = $this->motivo_evaluacion; 
          $this->motivo_evaluacion= ""; 
          foreach ($this->motivo_evaluacion_1 as $cada_motivo_evaluacion)
          {
             if (!empty($this->motivo_evaluacion))
             {
                 $this->motivo_evaluacion.= ";"; 
             } 
             $this->motivo_evaluacion.= $cada_motivo_evaluacion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_motivo_evaluacion_line" id="hidden_field_data_motivo_evaluacion" style="<?php echo $sStyleHidden_motivo_evaluacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motivo_evaluacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motivo_evaluacion_label" style=""><span id="id_label_motivo_evaluacion"><?php echo $this->nm_new_label['motivo_evaluacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivo_evaluacion"]) &&  $this->nmgp_cmp_readonly["motivo_evaluacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_motivo, motivo  FROM gs_list_lab_motivo_audiometria  ORDER BY id_motivo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_motivo_evaluacion'][] = $rs->fields[0];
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
   $motivo_evaluacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->motivo_evaluacion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $motivo_evaluacion_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="motivo_evaluacion" value="<?php echo $this->form_encode_input($motivo_evaluacion) . "\">" . $motivo_evaluacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_motivo_evaluacion();
   $x = 0 ; 
   $motivo_evaluacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->motivo_evaluacion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $motivo_evaluacion_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_motivo_evaluacion\" class=\"css_motivo_evaluacion_line\" style=\"" .  $sStyleReadLab_motivo_evaluacion . "\">" . $this->form_format_readonly("motivo_evaluacion", $this->form_encode_input($motivo_evaluacion_look)) . "</span><span id=\"id_read_off_motivo_evaluacion\" class=\"css_read_off_motivo_evaluacion css_motivo_evaluacion_line\" style=\"" . $sStyleReadInp_motivo_evaluacion . "\">";
   echo "<div id=\"idAjaxCheckbox_motivo_evaluacion\" class=\"css_motivo_evaluacion_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_motivo_evaluacion_line\">\r\n";
          $tempOptionId = "id-opt-motivo_evaluacion-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-motivo_evaluacion sc-ui-checkbox-motivo_evaluacion\" name=\"motivo_evaluacion[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->motivo_evaluacion_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->motivo_evaluacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivo_evaluacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivo_evaluacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_motivo_evaluacion_dumb = ('' == $sStyleHidden_motivo_evaluacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_motivo_evaluacion_dumb" style="<?php echo $sStyleHidden_motivo_evaluacion_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['ocupacion_actual']))
    {
        $this->nm_new_label['ocupacion_actual'] = "Ocupación  - Actividad Actual";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ocupacion_actual = $this->ocupacion_actual;
   $sStyleHidden_ocupacion_actual = '';
   if (isset($this->nmgp_cmp_hidden['ocupacion_actual']) && $this->nmgp_cmp_hidden['ocupacion_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ocupacion_actual']);
       $sStyleHidden_ocupacion_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ocupacion_actual = 'display: none;';
   $sStyleReadInp_ocupacion_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ocupacion_actual']) && $this->nmgp_cmp_readonly['ocupacion_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ocupacion_actual']);
       $sStyleReadLab_ocupacion_actual = '';
       $sStyleReadInp_ocupacion_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ocupacion_actual']) && $this->nmgp_cmp_hidden['ocupacion_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ocupacion_actual" value="<?php echo $this->form_encode_input($ocupacion_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ocupacion_actual_line" id="hidden_field_data_ocupacion_actual" style="<?php echo $sStyleHidden_ocupacion_actual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ocupacion_actual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ocupacion_actual_label" style=""><span id="id_label_ocupacion_actual"><?php echo $this->nm_new_label['ocupacion_actual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ocupacion_actual"]) &&  $this->nmgp_cmp_readonly["ocupacion_actual"] == "on") { 

 ?>
<input type="hidden" name="ocupacion_actual" value="<?php echo $this->form_encode_input($ocupacion_actual) . "\">" . $ocupacion_actual . ""; ?>
<?php } else { ?>
<span id="id_read_on_ocupacion_actual" class="sc-ui-readonly-ocupacion_actual css_ocupacion_actual_line" style="<?php echo $sStyleReadLab_ocupacion_actual; ?>"><?php echo $this->form_format_readonly("ocupacion_actual", $this->form_encode_input($this->ocupacion_actual)); ?></span><span id="id_read_off_ocupacion_actual" class="css_read_off_ocupacion_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ocupacion_actual; ?>">
 <input class="sc-js-input scFormObjectOdd css_ocupacion_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ocupacion_actual" type=text name="ocupacion_actual" value="<?php echo $this->form_encode_input($ocupacion_actual) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ocupacion_actual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ocupacion_actual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['antiguedad_actual']))
    {
        $this->nm_new_label['antiguedad_actual'] = "Antiguedad en Cargo Actual";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antiguedad_actual = $this->antiguedad_actual;
   $sStyleHidden_antiguedad_actual = '';
   if (isset($this->nmgp_cmp_hidden['antiguedad_actual']) && $this->nmgp_cmp_hidden['antiguedad_actual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antiguedad_actual']);
       $sStyleHidden_antiguedad_actual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antiguedad_actual = 'display: none;';
   $sStyleReadInp_antiguedad_actual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antiguedad_actual']) && $this->nmgp_cmp_readonly['antiguedad_actual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antiguedad_actual']);
       $sStyleReadLab_antiguedad_actual = '';
       $sStyleReadInp_antiguedad_actual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antiguedad_actual']) && $this->nmgp_cmp_hidden['antiguedad_actual'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="antiguedad_actual" value="<?php echo $this->form_encode_input($antiguedad_actual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_antiguedad_actual_line" id="hidden_field_data_antiguedad_actual" style="<?php echo $sStyleHidden_antiguedad_actual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antiguedad_actual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antiguedad_actual_label" style=""><span id="id_label_antiguedad_actual"><?php echo $this->nm_new_label['antiguedad_actual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antiguedad_actual"]) &&  $this->nmgp_cmp_readonly["antiguedad_actual"] == "on") { 

 ?>
<input type="hidden" name="antiguedad_actual" value="<?php echo $this->form_encode_input($antiguedad_actual) . "\">" . $antiguedad_actual . ""; ?>
<?php } else { ?>
<span id="id_read_on_antiguedad_actual" class="sc-ui-readonly-antiguedad_actual css_antiguedad_actual_line" style="<?php echo $sStyleReadLab_antiguedad_actual; ?>"><?php echo $this->form_format_readonly("antiguedad_actual", $this->form_encode_input($this->antiguedad_actual)); ?></span><span id="id_read_off_antiguedad_actual" class="css_read_off_antiguedad_actual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_antiguedad_actual; ?>">
 <input class="sc-js-input scFormObjectOdd css_antiguedad_actual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_antiguedad_actual" type=text name="antiguedad_actual" value="<?php echo $this->form_encode_input($antiguedad_actual) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antiguedad_actual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antiguedad_actual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_antiguedad_actual_dumb = ('' == $sStyleHidden_antiguedad_actual) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_antiguedad_actual_dumb" style="<?php echo $sStyleHidden_antiguedad_actual_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>UTILIZACIÓN DE ELEMENTO DE PROTECCION AUDITIVA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['elementos_proteccion']))
   {
       $this->nm_new_label['elementos_proteccion'] = "Utilización de Elementos de Proteccion";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $elementos_proteccion = $this->elementos_proteccion;
   $sStyleHidden_elementos_proteccion = '';
   if (isset($this->nmgp_cmp_hidden['elementos_proteccion']) && $this->nmgp_cmp_hidden['elementos_proteccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['elementos_proteccion']);
       $sStyleHidden_elementos_proteccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_elementos_proteccion = 'display: none;';
   $sStyleReadInp_elementos_proteccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['elementos_proteccion']) && $this->nmgp_cmp_readonly['elementos_proteccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['elementos_proteccion']);
       $sStyleReadLab_elementos_proteccion = '';
       $sStyleReadInp_elementos_proteccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['elementos_proteccion']) && $this->nmgp_cmp_hidden['elementos_proteccion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="elementos_proteccion" value="<?php echo $this->form_encode_input($this->elementos_proteccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->elementos_proteccion_1 = explode(";", trim($this->elementos_proteccion));
  } 
  else
  {
      if (empty($this->elementos_proteccion))
      {
          $this->elementos_proteccion_1 = array(); 
      } 
      else
      {
          $this->elementos_proteccion_1 = $this->elementos_proteccion; 
          $this->elementos_proteccion= ""; 
          foreach ($this->elementos_proteccion_1 as $cada_elementos_proteccion)
          {
             if (!empty($this->elementos_proteccion))
             {
                 $this->elementos_proteccion.= ";"; 
             } 
             $this->elementos_proteccion.= $cada_elementos_proteccion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_elementos_proteccion_line" id="hidden_field_data_elementos_proteccion" style="<?php echo $sStyleHidden_elementos_proteccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_elementos_proteccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_elementos_proteccion_label" style=""><span id="id_label_elementos_proteccion"><?php echo $this->nm_new_label['elementos_proteccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["elementos_proteccion"]) &&  $this->nmgp_cmp_readonly["elementos_proteccion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_proteccion, proteccion  FROM gs_list_lab_proteccion_audio  ORDER BY id_proteccion";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_elementos_proteccion'][] = $rs->fields[0];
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
   $elementos_proteccion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->elementos_proteccion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $elementos_proteccion_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="elementos_proteccion" value="<?php echo $this->form_encode_input($elementos_proteccion) . "\">" . $elementos_proteccion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_elementos_proteccion();
   $x = 0 ; 
   $elementos_proteccion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->elementos_proteccion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $elementos_proteccion_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_elementos_proteccion\" class=\"css_elementos_proteccion_line\" style=\"" .  $sStyleReadLab_elementos_proteccion . "\">" . $this->form_format_readonly("elementos_proteccion", $this->form_encode_input($elementos_proteccion_look)) . "</span><span id=\"id_read_off_elementos_proteccion\" class=\"css_read_off_elementos_proteccion css_elementos_proteccion_line\" style=\"" . $sStyleReadInp_elementos_proteccion . "\">";
   echo "<div id=\"idAjaxCheckbox_elementos_proteccion\" class=\"css_elementos_proteccion_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_elementos_proteccion_line\">\r\n";
          $tempOptionId = "id-opt-elementos_proteccion-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-elementos_proteccion sc-ui-checkbox-elementos_proteccion\" name=\"elementos_proteccion[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->elementos_proteccion_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->elementos_proteccion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_elementos_proteccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_elementos_proteccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_elementos_proteccion_dumb = ('' == $sStyleHidden_elementos_proteccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_elementos_proteccion_dumb" style="<?php echo $sStyleHidden_elementos_proteccion_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['frecuecia_proteccion']))
    {
        $this->nm_new_label['frecuecia_proteccion'] = "Frecuencia de Uso de Proteccion";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $frecuecia_proteccion = $this->frecuecia_proteccion;
   $sStyleHidden_frecuecia_proteccion = '';
   if (isset($this->nmgp_cmp_hidden['frecuecia_proteccion']) && $this->nmgp_cmp_hidden['frecuecia_proteccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['frecuecia_proteccion']);
       $sStyleHidden_frecuecia_proteccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_frecuecia_proteccion = 'display: none;';
   $sStyleReadInp_frecuecia_proteccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['frecuecia_proteccion']) && $this->nmgp_cmp_readonly['frecuecia_proteccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['frecuecia_proteccion']);
       $sStyleReadLab_frecuecia_proteccion = '';
       $sStyleReadInp_frecuecia_proteccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['frecuecia_proteccion']) && $this->nmgp_cmp_hidden['frecuecia_proteccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="frecuecia_proteccion" value="<?php echo $this->form_encode_input($frecuecia_proteccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_frecuecia_proteccion_line" id="hidden_field_data_frecuecia_proteccion" style="<?php echo $sStyleHidden_frecuecia_proteccion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_frecuecia_proteccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_frecuecia_proteccion_label" style=""><span id="id_label_frecuecia_proteccion"><?php echo $this->nm_new_label['frecuecia_proteccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["frecuecia_proteccion"]) &&  $this->nmgp_cmp_readonly["frecuecia_proteccion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_frecuencia, frecuencia  FROM gs_list_lab_freq_proteccion  ORDER BY id_frecuencia";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_frecuecia_proteccion'][] = $rs->fields[0];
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
   $frecuecia_proteccion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->frecuecia_proteccion_1))
          {
              foreach ($this->frecuecia_proteccion_1 as $tmp_frecuecia_proteccion)
              {
                  if (trim($tmp_frecuecia_proteccion) === trim($cadaselect[1])) { $frecuecia_proteccion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->frecuecia_proteccion) === trim($cadaselect[1])) { $frecuecia_proteccion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="frecuecia_proteccion" value="<?php echo $this->form_encode_input($frecuecia_proteccion) . "\">" . $frecuecia_proteccion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_frecuecia_proteccion();
   $x = 0 ; 
   $frecuecia_proteccion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->frecuecia_proteccion_1))
          {
              foreach ($this->frecuecia_proteccion_1 as $tmp_frecuecia_proteccion)
              {
                  if (trim($tmp_frecuecia_proteccion) === trim($cadaselect[1])) { $frecuecia_proteccion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->frecuecia_proteccion) === trim($cadaselect[1])) { $frecuecia_proteccion_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_frecuecia_proteccion\" class=\"css_frecuecia_proteccion_line\" style=\"" .  $sStyleReadLab_frecuecia_proteccion . "\">" . $this->form_format_readonly("frecuecia_proteccion", $this->form_encode_input($frecuecia_proteccion_look)) . "</span><span id=\"id_read_off_frecuecia_proteccion\" class=\"css_read_off_frecuecia_proteccion css_frecuecia_proteccion_line\" style=\"" . $sStyleReadInp_frecuecia_proteccion . "\">";
   echo "<div id=\"idAjaxRadio_frecuecia_proteccion\" class=\"css_frecuecia_proteccion_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 3)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_frecuecia_proteccion_line\">\r\n";
          $tempOptionId = "id-opt-frecuecia_proteccion-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"frecuecia_proteccion\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-frecuecia_proteccion sc-ui-radio-frecuecia_proteccion\"";
          if (trim($this->frecuecia_proteccion) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->frecuecia_proteccion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_frecuecia_proteccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_frecuecia_proteccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proteccion_texto']))
    {
        $this->nm_new_label['proteccion_texto'] = "Por qué?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proteccion_texto = $this->proteccion_texto;
   $sStyleHidden_proteccion_texto = '';
   if (isset($this->nmgp_cmp_hidden['proteccion_texto']) && $this->nmgp_cmp_hidden['proteccion_texto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proteccion_texto']);
       $sStyleHidden_proteccion_texto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proteccion_texto = 'display: none;';
   $sStyleReadInp_proteccion_texto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proteccion_texto']) && $this->nmgp_cmp_readonly['proteccion_texto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proteccion_texto']);
       $sStyleReadLab_proteccion_texto = '';
       $sStyleReadInp_proteccion_texto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proteccion_texto']) && $this->nmgp_cmp_hidden['proteccion_texto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proteccion_texto" value="<?php echo $this->form_encode_input($proteccion_texto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proteccion_texto_line" id="hidden_field_data_proteccion_texto" style="<?php echo $sStyleHidden_proteccion_texto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proteccion_texto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proteccion_texto_label" style=""><span id="id_label_proteccion_texto"><?php echo $this->nm_new_label['proteccion_texto']; ?></span></span><br>
<?php
$proteccion_texto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($proteccion_texto));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proteccion_texto"]) &&  $this->nmgp_cmp_readonly["proteccion_texto"] == "on") { 

 ?>
<input type="hidden" name="proteccion_texto" value="<?php echo $this->form_encode_input($proteccion_texto) . "\">" . $proteccion_texto_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_proteccion_texto" class="sc-ui-readonly-proteccion_texto css_proteccion_texto_line" style="<?php echo $sStyleReadLab_proteccion_texto; ?>"><?php echo $this->form_format_readonly("proteccion_texto", $this->form_encode_input($proteccion_texto_val)); ?></span><span id="id_read_off_proteccion_texto" class="css_read_off_proteccion_texto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proteccion_texto; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_proteccion_texto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="proteccion_texto" id="id_sc_field_proteccion_texto" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $proteccion_texto; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proteccion_texto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proteccion_texto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_proteccion_texto_dumb = ('' == $sStyleHidden_proteccion_texto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_proteccion_texto_dumb" style="<?php echo $sStyleHidden_proteccion_texto_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>EXPOSICION A FACTORES DE RIESGO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['factores_riesgo']))
   {
       $this->nm_new_label['factores_riesgo'] = "Factores de Riesgo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factores_riesgo = $this->factores_riesgo;
   $sStyleHidden_factores_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['factores_riesgo']) && $this->nmgp_cmp_hidden['factores_riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factores_riesgo']);
       $sStyleHidden_factores_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factores_riesgo = 'display: none;';
   $sStyleReadInp_factores_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factores_riesgo']) && $this->nmgp_cmp_readonly['factores_riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factores_riesgo']);
       $sStyleReadLab_factores_riesgo = '';
       $sStyleReadInp_factores_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factores_riesgo']) && $this->nmgp_cmp_hidden['factores_riesgo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factores_riesgo" value="<?php echo $this->form_encode_input($this->factores_riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->factores_riesgo_1 = explode(";", trim($this->factores_riesgo));
  } 
  else
  {
      if (empty($this->factores_riesgo))
      {
          $this->factores_riesgo_1 = array(); 
      } 
      else
      {
          $this->factores_riesgo_1 = $this->factores_riesgo; 
          $this->factores_riesgo= ""; 
          foreach ($this->factores_riesgo_1 as $cada_factores_riesgo)
          {
             if (!empty($this->factores_riesgo))
             {
                 $this->factores_riesgo.= ";"; 
             } 
             $this->factores_riesgo.= $cada_factores_riesgo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_factores_riesgo_line" id="hidden_field_data_factores_riesgo" style="<?php echo $sStyleHidden_factores_riesgo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factores_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factores_riesgo_label" style=""><span id="id_label_factores_riesgo"><?php echo $this->nm_new_label['factores_riesgo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factores_riesgo"]) &&  $this->nmgp_cmp_readonly["factores_riesgo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_expo, factores_riesgo  FROM gs_list_lab_expo_riesgo  ORDER BY id_expo";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_factores_riesgo'][] = $rs->fields[0];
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
   $factores_riesgo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->factores_riesgo_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $factores_riesgo_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="factores_riesgo" value="<?php echo $this->form_encode_input($factores_riesgo) . "\">" . $factores_riesgo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_factores_riesgo();
   $x = 0 ; 
   $factores_riesgo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->factores_riesgo_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $factores_riesgo_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_factores_riesgo\" class=\"css_factores_riesgo_line\" style=\"" .  $sStyleReadLab_factores_riesgo . "\">" . $this->form_format_readonly("factores_riesgo", $this->form_encode_input($factores_riesgo_look)) . "</span><span id=\"id_read_off_factores_riesgo\" class=\"css_read_off_factores_riesgo css_factores_riesgo_line\" style=\"" . $sStyleReadInp_factores_riesgo . "\">";
   echo "<div id=\"idAjaxCheckbox_factores_riesgo\" class=\"css_factores_riesgo_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_factores_riesgo_line\">\r\n";
          $tempOptionId = "id-opt-factores_riesgo-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-factores_riesgo sc-ui-checkbox-factores_riesgo\" name=\"factores_riesgo[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->factores_riesgo_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->factores_riesgo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factores_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factores_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otro_riesgo']))
    {
        $this->nm_new_label['otro_riesgo'] = "Otros Riesgos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otro_riesgo = $this->otro_riesgo;
   $sStyleHidden_otro_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['otro_riesgo']) && $this->nmgp_cmp_hidden['otro_riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otro_riesgo']);
       $sStyleHidden_otro_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otro_riesgo = 'display: none;';
   $sStyleReadInp_otro_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otro_riesgo']) && $this->nmgp_cmp_readonly['otro_riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otro_riesgo']);
       $sStyleReadLab_otro_riesgo = '';
       $sStyleReadInp_otro_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otro_riesgo']) && $this->nmgp_cmp_hidden['otro_riesgo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otro_riesgo" value="<?php echo $this->form_encode_input($otro_riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otro_riesgo_line" id="hidden_field_data_otro_riesgo" style="<?php echo $sStyleHidden_otro_riesgo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otro_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otro_riesgo_label" style=""><span id="id_label_otro_riesgo"><?php echo $this->nm_new_label['otro_riesgo']; ?></span></span><br>
<?php
$otro_riesgo_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($otro_riesgo));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otro_riesgo"]) &&  $this->nmgp_cmp_readonly["otro_riesgo"] == "on") { 

 ?>
<input type="hidden" name="otro_riesgo" value="<?php echo $this->form_encode_input($otro_riesgo) . "\">" . $otro_riesgo_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_otro_riesgo" class="sc-ui-readonly-otro_riesgo css_otro_riesgo_line" style="<?php echo $sStyleReadLab_otro_riesgo; ?>"><?php echo $this->form_format_readonly("otro_riesgo", $this->form_encode_input($otro_riesgo_val)); ?></span><span id="id_read_off_otro_riesgo" class="css_read_off_otro_riesgo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otro_riesgo; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_otro_riesgo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="otro_riesgo" id="id_sc_field_otro_riesgo" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $otro_riesgo; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otro_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otro_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['frecuencia_riesgo']))
    {
        $this->nm_new_label['frecuencia_riesgo'] = "Frecuencia  de Exposición al Riesgo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $frecuencia_riesgo = $this->frecuencia_riesgo;
   $sStyleHidden_frecuencia_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['frecuencia_riesgo']) && $this->nmgp_cmp_hidden['frecuencia_riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['frecuencia_riesgo']);
       $sStyleHidden_frecuencia_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_frecuencia_riesgo = 'display: none;';
   $sStyleReadInp_frecuencia_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['frecuencia_riesgo']) && $this->nmgp_cmp_readonly['frecuencia_riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['frecuencia_riesgo']);
       $sStyleReadLab_frecuencia_riesgo = '';
       $sStyleReadInp_frecuencia_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['frecuencia_riesgo']) && $this->nmgp_cmp_hidden['frecuencia_riesgo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="frecuencia_riesgo" value="<?php echo $this->form_encode_input($frecuencia_riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_frecuencia_riesgo_line" id="hidden_field_data_frecuencia_riesgo" style="<?php echo $sStyleHidden_frecuencia_riesgo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_frecuencia_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_frecuencia_riesgo_label" style=""><span id="id_label_frecuencia_riesgo"><?php echo $this->nm_new_label['frecuencia_riesgo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["frecuencia_riesgo"]) &&  $this->nmgp_cmp_readonly["frecuencia_riesgo"] == "on") { 

 ?>
<input type="hidden" name="frecuencia_riesgo" value="<?php echo $this->form_encode_input($frecuencia_riesgo) . "\">" . $frecuencia_riesgo . ""; ?>
<?php } else { ?>
<span id="id_read_on_frecuencia_riesgo" class="sc-ui-readonly-frecuencia_riesgo css_frecuencia_riesgo_line" style="<?php echo $sStyleReadLab_frecuencia_riesgo; ?>"><?php echo $this->form_format_readonly("frecuencia_riesgo", $this->form_encode_input($this->frecuencia_riesgo)); ?></span><span id="id_read_off_frecuencia_riesgo" class="css_read_off_frecuencia_riesgo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_frecuencia_riesgo; ?>">
 <input class="sc-js-input scFormObjectOdd css_frecuencia_riesgo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_frecuencia_riesgo" type=text name="frecuencia_riesgo" value="<?php echo $this->form_encode_input($frecuencia_riesgo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=200 alt="{datatype: 'text', maxLength: 200, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_frecuencia_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_frecuencia_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_frecuencia_riesgo_dumb = ('' == $sStyleHidden_frecuencia_riesgo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_frecuencia_riesgo_dumb" style="<?php echo $sStyleHidden_frecuencia_riesgo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>EXPOSICIÓN LABORAL A OTOTÓXICOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['solventes_organicos']))
   {
       $this->nm_new_label['solventes_organicos'] = "Solventes Orgánicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $solventes_organicos = $this->solventes_organicos;
   $sStyleHidden_solventes_organicos = '';
   if (isset($this->nmgp_cmp_hidden['solventes_organicos']) && $this->nmgp_cmp_hidden['solventes_organicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['solventes_organicos']);
       $sStyleHidden_solventes_organicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_solventes_organicos = 'display: none;';
   $sStyleReadInp_solventes_organicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['solventes_organicos']) && $this->nmgp_cmp_readonly['solventes_organicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['solventes_organicos']);
       $sStyleReadLab_solventes_organicos = '';
       $sStyleReadInp_solventes_organicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['solventes_organicos']) && $this->nmgp_cmp_hidden['solventes_organicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="solventes_organicos" value="<?php echo $this->form_encode_input($this->solventes_organicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->solventes_organicos_1 = explode(";", trim($this->solventes_organicos));
  } 
  else
  {
      if (empty($this->solventes_organicos))
      {
          $this->solventes_organicos_1 = array(); 
      } 
      else
      {
          $this->solventes_organicos_1 = $this->solventes_organicos; 
          $this->solventes_organicos= ""; 
          foreach ($this->solventes_organicos_1 as $cada_solventes_organicos)
          {
             if (!empty($this->solventes_organicos))
             {
                 $this->solventes_organicos.= ";"; 
             } 
             $this->solventes_organicos.= $cada_solventes_organicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_solventes_organicos_line" id="hidden_field_data_solventes_organicos" style="<?php echo $sStyleHidden_solventes_organicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_solventes_organicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_solventes_organicos_label" style=""><span id="id_label_solventes_organicos"><?php echo $this->nm_new_label['solventes_organicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["solventes_organicos"]) &&  $this->nmgp_cmp_readonly["solventes_organicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_solventes, solventes_organicos  FROM gs_list_lab_solventes  ORDER BY id_solventes";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_solventes_organicos'][] = $rs->fields[0];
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
   $solventes_organicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->solventes_organicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $solventes_organicos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="solventes_organicos" value="<?php echo $this->form_encode_input($solventes_organicos) . "\">" . $solventes_organicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_solventes_organicos();
   $x = 0 ; 
   $solventes_organicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->solventes_organicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $solventes_organicos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_solventes_organicos\" class=\"css_solventes_organicos_line\" style=\"" .  $sStyleReadLab_solventes_organicos . "\">" . $this->form_format_readonly("solventes_organicos", $this->form_encode_input($solventes_organicos_look)) . "</span><span id=\"id_read_off_solventes_organicos\" class=\"css_read_off_solventes_organicos css_solventes_organicos_line\" style=\"" . $sStyleReadInp_solventes_organicos . "\">";
   echo "<div id=\"idAjaxCheckbox_solventes_organicos\" class=\"css_solventes_organicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_solventes_organicos_line\">\r\n";
          $tempOptionId = "id-opt-solventes_organicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-solventes_organicos sc-ui-checkbox-solventes_organicos\" name=\"solventes_organicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->solventes_organicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->solventes_organicos)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_solventes_organicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_solventes_organicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['soventes_otros']))
    {
        $this->nm_new_label['soventes_otros'] = "Otros Solventes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $soventes_otros = $this->soventes_otros;
   $sStyleHidden_soventes_otros = '';
   if (isset($this->nmgp_cmp_hidden['soventes_otros']) && $this->nmgp_cmp_hidden['soventes_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['soventes_otros']);
       $sStyleHidden_soventes_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_soventes_otros = 'display: none;';
   $sStyleReadInp_soventes_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['soventes_otros']) && $this->nmgp_cmp_readonly['soventes_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['soventes_otros']);
       $sStyleReadLab_soventes_otros = '';
       $sStyleReadInp_soventes_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['soventes_otros']) && $this->nmgp_cmp_hidden['soventes_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="soventes_otros" value="<?php echo $this->form_encode_input($soventes_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_soventes_otros_line" id="hidden_field_data_soventes_otros" style="<?php echo $sStyleHidden_soventes_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_soventes_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_soventes_otros_label" style=""><span id="id_label_soventes_otros"><?php echo $this->nm_new_label['soventes_otros']; ?></span></span><br>
<?php
$soventes_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($soventes_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["soventes_otros"]) &&  $this->nmgp_cmp_readonly["soventes_otros"] == "on") { 

 ?>
<input type="hidden" name="soventes_otros" value="<?php echo $this->form_encode_input($soventes_otros) . "\">" . $soventes_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_soventes_otros" class="sc-ui-readonly-soventes_otros css_soventes_otros_line" style="<?php echo $sStyleReadLab_soventes_otros; ?>"><?php echo $this->form_format_readonly("soventes_otros", $this->form_encode_input($soventes_otros_val)); ?></span><span id="id_read_off_soventes_otros" class="css_read_off_soventes_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_soventes_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_soventes_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="soventes_otros" id="id_sc_field_soventes_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $soventes_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_soventes_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_soventes_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['quimicos_industriales']))
   {
       $this->nm_new_label['quimicos_industriales'] = "Quimicos Industriales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $quimicos_industriales = $this->quimicos_industriales;
   $sStyleHidden_quimicos_industriales = '';
   if (isset($this->nmgp_cmp_hidden['quimicos_industriales']) && $this->nmgp_cmp_hidden['quimicos_industriales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['quimicos_industriales']);
       $sStyleHidden_quimicos_industriales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_quimicos_industriales = 'display: none;';
   $sStyleReadInp_quimicos_industriales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['quimicos_industriales']) && $this->nmgp_cmp_readonly['quimicos_industriales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['quimicos_industriales']);
       $sStyleReadLab_quimicos_industriales = '';
       $sStyleReadInp_quimicos_industriales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['quimicos_industriales']) && $this->nmgp_cmp_hidden['quimicos_industriales'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="quimicos_industriales" value="<?php echo $this->form_encode_input($this->quimicos_industriales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->quimicos_industriales_1 = explode(";", trim($this->quimicos_industriales));
  } 
  else
  {
      if (empty($this->quimicos_industriales))
      {
          $this->quimicos_industriales_1 = array(); 
      } 
      else
      {
          $this->quimicos_industriales_1 = $this->quimicos_industriales; 
          $this->quimicos_industriales= ""; 
          foreach ($this->quimicos_industriales_1 as $cada_quimicos_industriales)
          {
             if (!empty($this->quimicos_industriales))
             {
                 $this->quimicos_industriales.= ";"; 
             } 
             $this->quimicos_industriales.= $cada_quimicos_industriales; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_quimicos_industriales_line" id="hidden_field_data_quimicos_industriales" style="<?php echo $sStyleHidden_quimicos_industriales; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_quimicos_industriales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_quimicos_industriales_label" style=""><span id="id_label_quimicos_industriales"><?php echo $this->nm_new_label['quimicos_industriales']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["quimicos_industriales"]) &&  $this->nmgp_cmp_readonly["quimicos_industriales"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_quimicos, quimicos_industriales  FROM gs_list_lab_quimicos  ORDER BY  id_quimicos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_quimicos_industriales'][] = $rs->fields[0];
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
   $quimicos_industriales_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->quimicos_industriales_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $quimicos_industriales_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="quimicos_industriales" value="<?php echo $this->form_encode_input($quimicos_industriales) . "\">" . $quimicos_industriales_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_quimicos_industriales();
   $x = 0 ; 
   $quimicos_industriales_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->quimicos_industriales_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $quimicos_industriales_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_quimicos_industriales\" class=\"css_quimicos_industriales_line\" style=\"" .  $sStyleReadLab_quimicos_industriales . "\">" . $this->form_format_readonly("quimicos_industriales", $this->form_encode_input($quimicos_industriales_look)) . "</span><span id=\"id_read_off_quimicos_industriales\" class=\"css_read_off_quimicos_industriales css_quimicos_industriales_line\" style=\"" . $sStyleReadInp_quimicos_industriales . "\">";
   echo "<div id=\"idAjaxCheckbox_quimicos_industriales\" class=\"css_quimicos_industriales_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_quimicos_industriales_line\">\r\n";
          $tempOptionId = "id-opt-quimicos_industriales-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-quimicos_industriales sc-ui-checkbox-quimicos_industriales\" name=\"quimicos_industriales[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->quimicos_industriales_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->quimicos_industriales)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_quimicos_industriales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_quimicos_industriales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['industriales_otros']))
    {
        $this->nm_new_label['industriales_otros'] = "Otros Químicos Industriales";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $industriales_otros = $this->industriales_otros;
   $sStyleHidden_industriales_otros = '';
   if (isset($this->nmgp_cmp_hidden['industriales_otros']) && $this->nmgp_cmp_hidden['industriales_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['industriales_otros']);
       $sStyleHidden_industriales_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_industriales_otros = 'display: none;';
   $sStyleReadInp_industriales_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['industriales_otros']) && $this->nmgp_cmp_readonly['industriales_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['industriales_otros']);
       $sStyleReadLab_industriales_otros = '';
       $sStyleReadInp_industriales_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['industriales_otros']) && $this->nmgp_cmp_hidden['industriales_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="industriales_otros" value="<?php echo $this->form_encode_input($industriales_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_industriales_otros_line" id="hidden_field_data_industriales_otros" style="<?php echo $sStyleHidden_industriales_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_industriales_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_industriales_otros_label" style=""><span id="id_label_industriales_otros"><?php echo $this->nm_new_label['industriales_otros']; ?></span></span><br>
<?php
$industriales_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($industriales_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["industriales_otros"]) &&  $this->nmgp_cmp_readonly["industriales_otros"] == "on") { 

 ?>
<input type="hidden" name="industriales_otros" value="<?php echo $this->form_encode_input($industriales_otros) . "\">" . $industriales_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_industriales_otros" class="sc-ui-readonly-industriales_otros css_industriales_otros_line" style="<?php echo $sStyleReadLab_industriales_otros; ?>"><?php echo $this->form_format_readonly("industriales_otros", $this->form_encode_input($industriales_otros_val)); ?></span><span id="id_read_off_industriales_otros" class="css_read_off_industriales_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_industriales_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_industriales_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="industriales_otros" id="id_sc_field_industriales_otros" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $industriales_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_industriales_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_industriales_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_industriales_otros_dumb = ('' == $sStyleHidden_industriales_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_industriales_otros_dumb" style="<?php echo $sStyleHidden_industriales_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ANTECEDENTES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['antecedentes_morbidos']))
   {
       $this->nm_new_label['antecedentes_morbidos'] = "Antecedentes Mórbidos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antecedentes_morbidos = $this->antecedentes_morbidos;
   $sStyleHidden_antecedentes_morbidos = '';
   if (isset($this->nmgp_cmp_hidden['antecedentes_morbidos']) && $this->nmgp_cmp_hidden['antecedentes_morbidos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antecedentes_morbidos']);
       $sStyleHidden_antecedentes_morbidos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antecedentes_morbidos = 'display: none;';
   $sStyleReadInp_antecedentes_morbidos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antecedentes_morbidos']) && $this->nmgp_cmp_readonly['antecedentes_morbidos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antecedentes_morbidos']);
       $sStyleReadLab_antecedentes_morbidos = '';
       $sStyleReadInp_antecedentes_morbidos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antecedentes_morbidos']) && $this->nmgp_cmp_hidden['antecedentes_morbidos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="antecedentes_morbidos" value="<?php echo $this->form_encode_input($this->antecedentes_morbidos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->antecedentes_morbidos_1 = explode(";", trim($this->antecedentes_morbidos));
  } 
  else
  {
      if (empty($this->antecedentes_morbidos))
      {
          $this->antecedentes_morbidos_1 = array(); 
      } 
      else
      {
          $this->antecedentes_morbidos_1 = $this->antecedentes_morbidos; 
          $this->antecedentes_morbidos= ""; 
          foreach ($this->antecedentes_morbidos_1 as $cada_antecedentes_morbidos)
          {
             if (!empty($this->antecedentes_morbidos))
             {
                 $this->antecedentes_morbidos.= ";"; 
             } 
             $this->antecedentes_morbidos.= $cada_antecedentes_morbidos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_antecedentes_morbidos_line" id="hidden_field_data_antecedentes_morbidos" style="<?php echo $sStyleHidden_antecedentes_morbidos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antecedentes_morbidos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_antecedentes_morbidos_label" style=""><span id="id_label_antecedentes_morbidos"><?php echo $this->nm_new_label['antecedentes_morbidos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antecedentes_morbidos"]) &&  $this->nmgp_cmp_readonly["antecedentes_morbidos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_morbidos, antecedente_morbido  FROM gs_list_lab_morbidos  ORDER BY id_morbidos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_morbidos'][] = $rs->fields[0];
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
   $antecedentes_morbidos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_morbidos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_morbidos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="antecedentes_morbidos" value="<?php echo $this->form_encode_input($antecedentes_morbidos) . "\">" . $antecedentes_morbidos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_antecedentes_morbidos();
   $x = 0 ; 
   $antecedentes_morbidos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_morbidos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_morbidos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_antecedentes_morbidos\" class=\"css_antecedentes_morbidos_line\" style=\"" .  $sStyleReadLab_antecedentes_morbidos . "\">" . $this->form_format_readonly("antecedentes_morbidos", $this->form_encode_input($antecedentes_morbidos_look)) . "</span><span id=\"id_read_off_antecedentes_morbidos\" class=\"css_read_off_antecedentes_morbidos css_antecedentes_morbidos_line\" style=\"" . $sStyleReadInp_antecedentes_morbidos . "\">";
   echo "<div id=\"idAjaxCheckbox_antecedentes_morbidos\" class=\"css_antecedentes_morbidos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_antecedentes_morbidos_line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-antecedentes_morbidos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-antecedentes_morbidos sc-ui-checkbox-antecedentes_morbidos\" name=\"antecedentes_morbidos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->antecedentes_morbidos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->antecedentes_morbidos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          echo "      </div>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antecedentes_morbidos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antecedentes_morbidos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['antecedentes_otologicos']))
   {
       $this->nm_new_label['antecedentes_otologicos'] = "Antecedentes Otológicos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $antecedentes_otologicos = $this->antecedentes_otologicos;
   $sStyleHidden_antecedentes_otologicos = '';
   if (isset($this->nmgp_cmp_hidden['antecedentes_otologicos']) && $this->nmgp_cmp_hidden['antecedentes_otologicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['antecedentes_otologicos']);
       $sStyleHidden_antecedentes_otologicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_antecedentes_otologicos = 'display: none;';
   $sStyleReadInp_antecedentes_otologicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['antecedentes_otologicos']) && $this->nmgp_cmp_readonly['antecedentes_otologicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['antecedentes_otologicos']);
       $sStyleReadLab_antecedentes_otologicos = '';
       $sStyleReadInp_antecedentes_otologicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['antecedentes_otologicos']) && $this->nmgp_cmp_hidden['antecedentes_otologicos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="antecedentes_otologicos" value="<?php echo $this->form_encode_input($this->antecedentes_otologicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->antecedentes_otologicos_1 = explode(";", trim($this->antecedentes_otologicos));
  } 
  else
  {
      if (empty($this->antecedentes_otologicos))
      {
          $this->antecedentes_otologicos_1 = array(); 
      } 
      else
      {
          $this->antecedentes_otologicos_1 = $this->antecedentes_otologicos; 
          $this->antecedentes_otologicos= ""; 
          foreach ($this->antecedentes_otologicos_1 as $cada_antecedentes_otologicos)
          {
             if (!empty($this->antecedentes_otologicos))
             {
                 $this->antecedentes_otologicos.= ";"; 
             } 
             $this->antecedentes_otologicos.= $cada_antecedentes_otologicos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_antecedentes_otologicos_line" id="hidden_field_data_antecedentes_otologicos" style="<?php echo $sStyleHidden_antecedentes_otologicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_antecedentes_otologicos_line" style="padding: 0px"><span class="scFormLabelOddFormat css_antecedentes_otologicos_label" style=""><span id="id_label_antecedentes_otologicos"><?php echo $this->nm_new_label['antecedentes_otologicos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["antecedentes_otologicos"]) &&  $this->nmgp_cmp_readonly["antecedentes_otologicos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_otologicos, antecedente_otologico FROM gs_list_lab_otologicos  ORDER BY id_otologicos";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_antecedentes_otologicos'][] = $rs->fields[0];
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
   $antecedentes_otologicos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_otologicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_otologicos_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="antecedentes_otologicos" value="<?php echo $this->form_encode_input($antecedentes_otologicos) . "\">" . $antecedentes_otologicos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_antecedentes_otologicos();
   $x = 0 ; 
   $antecedentes_otologicos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->antecedentes_otologicos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $antecedentes_otologicos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_antecedentes_otologicos\" class=\"css_antecedentes_otologicos_line\" style=\"" .  $sStyleReadLab_antecedentes_otologicos . "\">" . $this->form_format_readonly("antecedentes_otologicos", $this->form_encode_input($antecedentes_otologicos_look)) . "</span><span id=\"id_read_off_antecedentes_otologicos\" class=\"css_read_off_antecedentes_otologicos css_antecedentes_otologicos_line\" style=\"" . $sStyleReadInp_antecedentes_otologicos . "\">";
   echo "<div id=\"idAjaxCheckbox_antecedentes_otologicos\" class=\"css_antecedentes_otologicos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_antecedentes_otologicos_line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-antecedentes_otologicos-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-antecedentes_otologicos sc-ui-checkbox-antecedentes_otologicos\" name=\"antecedentes_otologicos[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->antecedentes_otologicos_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->antecedentes_otologicos)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          echo "      </div>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_antecedentes_otologicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_antecedentes_otologicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_antecedentes_otologicos_dumb = ('' == $sStyleHidden_antecedentes_otologicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_antecedentes_otologicos_dumb" style="<?php echo $sStyleHidden_antecedentes_otologicos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>AUDIOMETRIAS ANTERIORES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['audiometrias_anteriores']))
    {
        $this->nm_new_label['audiometrias_anteriores'] = "Audiometrias Anteriores";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $audiometrias_anteriores = $this->audiometrias_anteriores;
   $sStyleHidden_audiometrias_anteriores = '';
   if (isset($this->nmgp_cmp_hidden['audiometrias_anteriores']) && $this->nmgp_cmp_hidden['audiometrias_anteriores'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['audiometrias_anteriores']);
       $sStyleHidden_audiometrias_anteriores = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_audiometrias_anteriores = 'display: none;';
   $sStyleReadInp_audiometrias_anteriores = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['audiometrias_anteriores']) && $this->nmgp_cmp_readonly['audiometrias_anteriores'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['audiometrias_anteriores']);
       $sStyleReadLab_audiometrias_anteriores = '';
       $sStyleReadInp_audiometrias_anteriores = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['audiometrias_anteriores']) && $this->nmgp_cmp_hidden['audiometrias_anteriores'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="audiometrias_anteriores" value="<?php echo $this->form_encode_input($audiometrias_anteriores) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_audiometrias_anteriores_line" id="hidden_field_data_audiometrias_anteriores" style="<?php echo $sStyleHidden_audiometrias_anteriores; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_audiometrias_anteriores_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_audiometrias_anteriores_label" style=""><span id="id_label_audiometrias_anteriores"><?php echo $this->nm_new_label['audiometrias_anteriores']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["audiometrias_anteriores"]) &&  $this->nmgp_cmp_readonly["audiometrias_anteriores"] == "on") { 

 if ("1" == $this->audiometrias_anteriores) { $audiometrias_anteriores_look = "Si";} 
 if ("2" == $this->audiometrias_anteriores) { $audiometrias_anteriores_look = "No";} 
?>
<input type="hidden" name="audiometrias_anteriores" value="<?php echo $this->form_encode_input($audiometrias_anteriores) . "\">" . $audiometrias_anteriores_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->audiometrias_anteriores) { $audiometrias_anteriores_look = "Si";} 
 if ("2" == $this->audiometrias_anteriores) { $audiometrias_anteriores_look = "No";} 
?>
<span id="id_read_on_audiometrias_anteriores"  class="css_audiometrias_anteriores_line" style="<?php echo $sStyleReadLab_audiometrias_anteriores; ?>"><?php echo $this->form_format_readonly("audiometrias_anteriores", $this->form_encode_input($audiometrias_anteriores_look)); ?></span><span id="id_read_off_audiometrias_anteriores" class="css_read_off_audiometrias_anteriores css_audiometrias_anteriores_line" style="<?php echo $sStyleReadInp_audiometrias_anteriores; ?>"><div id="idAjaxRadio_audiometrias_anteriores" style="display: inline-block"  class="css_audiometrias_anteriores_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_audiometrias_anteriores_line"><?php $tempOptionId = "id-opt-audiometrias_anteriores" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-audiometrias_anteriores sc-ui-radio-audiometrias_anteriores" type=radio name="audiometrias_anteriores" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores'][] = '1'; ?>
<?php  if ("1" == $this->audiometrias_anteriores)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Si</label></TD>
  <TD class="scFormDataFontOdd css_audiometrias_anteriores_line"><?php $tempOptionId = "id-opt-audiometrias_anteriores" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-audiometrias_anteriores sc-ui-radio-audiometrias_anteriores" type=radio name="audiometrias_anteriores" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_audiometrias_anteriores'][] = '2'; ?>
<?php  if ("2" == $this->audiometrias_anteriores)  { echo " checked" ;} ?><?php  if (empty($this->audiometrias_anteriores)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">No</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_audiometrias_anteriores_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_audiometrias_anteriores_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['audiometria_ago']))
    {
        $this->nm_new_label['audiometria_ago'] = "Hace Cuánto Tiempo?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $audiometria_ago = $this->audiometria_ago;
   $sStyleHidden_audiometria_ago = '';
   if (isset($this->nmgp_cmp_hidden['audiometria_ago']) && $this->nmgp_cmp_hidden['audiometria_ago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['audiometria_ago']);
       $sStyleHidden_audiometria_ago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_audiometria_ago = 'display: none;';
   $sStyleReadInp_audiometria_ago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['audiometria_ago']) && $this->nmgp_cmp_readonly['audiometria_ago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['audiometria_ago']);
       $sStyleReadLab_audiometria_ago = '';
       $sStyleReadInp_audiometria_ago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['audiometria_ago']) && $this->nmgp_cmp_hidden['audiometria_ago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="audiometria_ago" value="<?php echo $this->form_encode_input($audiometria_ago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_audiometria_ago_line" id="hidden_field_data_audiometria_ago" style="<?php echo $sStyleHidden_audiometria_ago; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_audiometria_ago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_audiometria_ago_label" style=""><span id="id_label_audiometria_ago"><?php echo $this->nm_new_label['audiometria_ago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["audiometria_ago"]) &&  $this->nmgp_cmp_readonly["audiometria_ago"] == "on") { 

 ?>
<input type="hidden" name="audiometria_ago" value="<?php echo $this->form_encode_input($audiometria_ago) . "\">" . $audiometria_ago . ""; ?>
<?php } else { ?>
<span id="id_read_on_audiometria_ago" class="sc-ui-readonly-audiometria_ago css_audiometria_ago_line" style="<?php echo $sStyleReadLab_audiometria_ago; ?>"><?php echo $this->form_format_readonly("audiometria_ago", $this->form_encode_input($this->audiometria_ago)); ?></span><span id="id_read_off_audiometria_ago" class="css_read_off_audiometria_ago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_audiometria_ago; ?>">
 <input class="sc-js-input scFormObjectOdd css_audiometria_ago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_audiometria_ago" type=text name="audiometria_ago" value="<?php echo $this->form_encode_input($audiometria_ago) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_audiometria_ago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_audiometria_ago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resultado_audiometria']))
    {
        $this->nm_new_label['resultado_audiometria'] = "Resultado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resultado_audiometria = $this->resultado_audiometria;
   $sStyleHidden_resultado_audiometria = '';
   if (isset($this->nmgp_cmp_hidden['resultado_audiometria']) && $this->nmgp_cmp_hidden['resultado_audiometria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resultado_audiometria']);
       $sStyleHidden_resultado_audiometria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resultado_audiometria = 'display: none;';
   $sStyleReadInp_resultado_audiometria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resultado_audiometria']) && $this->nmgp_cmp_readonly['resultado_audiometria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resultado_audiometria']);
       $sStyleReadLab_resultado_audiometria = '';
       $sStyleReadInp_resultado_audiometria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resultado_audiometria']) && $this->nmgp_cmp_hidden['resultado_audiometria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resultado_audiometria" value="<?php echo $this->form_encode_input($resultado_audiometria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resultado_audiometria_line" id="hidden_field_data_resultado_audiometria" style="<?php echo $sStyleHidden_resultado_audiometria; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resultado_audiometria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resultado_audiometria_label" style=""><span id="id_label_resultado_audiometria"><?php echo $this->nm_new_label['resultado_audiometria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resultado_audiometria"]) &&  $this->nmgp_cmp_readonly["resultado_audiometria"] == "on") { 

 if ("1" == $this->resultado_audiometria) { $resultado_audiometria_look = "Normal";} 
 if ("2" == $this->resultado_audiometria) { $resultado_audiometria_look = "Alterado";} 
?>
<input type="hidden" name="resultado_audiometria" value="<?php echo $this->form_encode_input($resultado_audiometria) . "\">" . $resultado_audiometria_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->resultado_audiometria) { $resultado_audiometria_look = "Normal";} 
 if ("2" == $this->resultado_audiometria) { $resultado_audiometria_look = "Alterado";} 
?>
<span id="id_read_on_resultado_audiometria"  class="css_resultado_audiometria_line" style="<?php echo $sStyleReadLab_resultado_audiometria; ?>"><?php echo $this->form_format_readonly("resultado_audiometria", $this->form_encode_input($resultado_audiometria_look)); ?></span><span id="id_read_off_resultado_audiometria" class="css_read_off_resultado_audiometria css_resultado_audiometria_line" style="<?php echo $sStyleReadInp_resultado_audiometria; ?>"><div id="idAjaxRadio_resultado_audiometria" style="display: inline-block"  class="css_resultado_audiometria_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_resultado_audiometria_line"><?php $tempOptionId = "id-opt-resultado_audiometria" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-resultado_audiometria sc-ui-radio-resultado_audiometria" type=radio name="resultado_audiometria" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria'][] = '1'; ?>
<?php  if ("1" == $this->resultado_audiometria)  { echo " checked" ;} ?><?php  if (empty($this->resultado_audiometria)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
  <TD class="scFormDataFontOdd css_resultado_audiometria_line"><?php $tempOptionId = "id-opt-resultado_audiometria" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-resultado_audiometria sc-ui-radio-resultado_audiometria" type=radio name="resultado_audiometria" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_resultado_audiometria'][] = '2'; ?>
<?php  if ("2" == $this->resultado_audiometria)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Alterado</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resultado_audiometria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resultado_audiometria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle_audiometria']))
    {
        $this->nm_new_label['detalle_audiometria'] = "Detalle";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle_audiometria = $this->detalle_audiometria;
   $sStyleHidden_detalle_audiometria = '';
   if (isset($this->nmgp_cmp_hidden['detalle_audiometria']) && $this->nmgp_cmp_hidden['detalle_audiometria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle_audiometria']);
       $sStyleHidden_detalle_audiometria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle_audiometria = 'display: none;';
   $sStyleReadInp_detalle_audiometria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle_audiometria']) && $this->nmgp_cmp_readonly['detalle_audiometria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle_audiometria']);
       $sStyleReadLab_detalle_audiometria = '';
       $sStyleReadInp_detalle_audiometria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle_audiometria']) && $this->nmgp_cmp_hidden['detalle_audiometria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle_audiometria" value="<?php echo $this->form_encode_input($detalle_audiometria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_audiometria_line" id="hidden_field_data_detalle_audiometria" style="<?php echo $sStyleHidden_detalle_audiometria; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_detalle_audiometria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalle_audiometria_label" style=""><span id="id_label_detalle_audiometria"><?php echo $this->nm_new_label['detalle_audiometria']; ?></span></span><br>
<?php
$detalle_audiometria_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($detalle_audiometria));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["detalle_audiometria"]) &&  $this->nmgp_cmp_readonly["detalle_audiometria"] == "on") { 

 ?>
<input type="hidden" name="detalle_audiometria" value="<?php echo $this->form_encode_input($detalle_audiometria) . "\">" . $detalle_audiometria_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_detalle_audiometria" class="sc-ui-readonly-detalle_audiometria css_detalle_audiometria_line" style="<?php echo $sStyleReadLab_detalle_audiometria; ?>"><?php echo $this->form_format_readonly("detalle_audiometria", $this->form_encode_input($detalle_audiometria_val)); ?></span><span id="id_read_off_detalle_audiometria" class="css_read_off_detalle_audiometria<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_detalle_audiometria; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_detalle_audiometria_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="detalle_audiometria" id="id_sc_field_detalle_audiometria" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $detalle_audiometria; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_audiometria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_audiometria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_detalle_audiometria_dumb = ('' == $sStyleHidden_detalle_audiometria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_detalle_audiometria_dumb" style="<?php echo $sStyleHidden_detalle_audiometria_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf9\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>OTOSCOPIA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otoscopia_derecho_mt']))
    {
        $this->nm_new_label['otoscopia_derecho_mt'] = "Oido Derecho MT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otoscopia_derecho_mt = $this->otoscopia_derecho_mt;
   $sStyleHidden_otoscopia_derecho_mt = '';
   if (isset($this->nmgp_cmp_hidden['otoscopia_derecho_mt']) && $this->nmgp_cmp_hidden['otoscopia_derecho_mt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otoscopia_derecho_mt']);
       $sStyleHidden_otoscopia_derecho_mt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otoscopia_derecho_mt = 'display: none;';
   $sStyleReadInp_otoscopia_derecho_mt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otoscopia_derecho_mt']) && $this->nmgp_cmp_readonly['otoscopia_derecho_mt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otoscopia_derecho_mt']);
       $sStyleReadLab_otoscopia_derecho_mt = '';
       $sStyleReadInp_otoscopia_derecho_mt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otoscopia_derecho_mt']) && $this->nmgp_cmp_hidden['otoscopia_derecho_mt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otoscopia_derecho_mt" value="<?php echo $this->form_encode_input($otoscopia_derecho_mt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otoscopia_derecho_mt_line" id="hidden_field_data_otoscopia_derecho_mt" style="<?php echo $sStyleHidden_otoscopia_derecho_mt; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otoscopia_derecho_mt_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otoscopia_derecho_mt_label" style=""><span id="id_label_otoscopia_derecho_mt"><?php echo $this->nm_new_label['otoscopia_derecho_mt']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otoscopia_derecho_mt"]) &&  $this->nmgp_cmp_readonly["otoscopia_derecho_mt"] == "on") { 

 if ("1" == $this->otoscopia_derecho_mt) { $otoscopia_derecho_mt_look = "Normal";} 
 if ("2" == $this->otoscopia_derecho_mt) { $otoscopia_derecho_mt_look = "Anormal";} 
?>
<input type="hidden" name="otoscopia_derecho_mt" value="<?php echo $this->form_encode_input($otoscopia_derecho_mt) . "\">" . $otoscopia_derecho_mt_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->otoscopia_derecho_mt) { $otoscopia_derecho_mt_look = "Normal";} 
 if ("2" == $this->otoscopia_derecho_mt) { $otoscopia_derecho_mt_look = "Anormal";} 
?>
<span id="id_read_on_otoscopia_derecho_mt"  class="css_otoscopia_derecho_mt_line" style="<?php echo $sStyleReadLab_otoscopia_derecho_mt; ?>"><?php echo $this->form_format_readonly("otoscopia_derecho_mt", $this->form_encode_input($otoscopia_derecho_mt_look)); ?></span><span id="id_read_off_otoscopia_derecho_mt" class="css_read_off_otoscopia_derecho_mt css_otoscopia_derecho_mt_line" style="<?php echo $sStyleReadInp_otoscopia_derecho_mt; ?>"><div id="idAjaxRadio_otoscopia_derecho_mt" style="display: inline-block"  class="css_otoscopia_derecho_mt_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otoscopia_derecho_mt_line"><?php $tempOptionId = "id-opt-otoscopia_derecho_mt" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_derecho_mt sc-ui-radio-otoscopia_derecho_mt" type=radio name="otoscopia_derecho_mt" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt'][] = '1'; ?>
<?php  if ("1" == $this->otoscopia_derecho_mt)  { echo " checked" ;} ?><?php  if (empty($this->otoscopia_derecho_mt)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_otoscopia_derecho_mt_line"><?php $tempOptionId = "id-opt-otoscopia_derecho_mt" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_derecho_mt sc-ui-radio-otoscopia_derecho_mt" type=radio name="otoscopia_derecho_mt" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_mt'][] = '2'; ?>
<?php  if ("2" == $this->otoscopia_derecho_mt)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otoscopia_derecho_mt_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otoscopia_derecho_mt_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otoscopia_derecho_cae']))
    {
        $this->nm_new_label['otoscopia_derecho_cae'] = "Oido Derecho CAE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otoscopia_derecho_cae = $this->otoscopia_derecho_cae;
   $sStyleHidden_otoscopia_derecho_cae = '';
   if (isset($this->nmgp_cmp_hidden['otoscopia_derecho_cae']) && $this->nmgp_cmp_hidden['otoscopia_derecho_cae'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otoscopia_derecho_cae']);
       $sStyleHidden_otoscopia_derecho_cae = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otoscopia_derecho_cae = 'display: none;';
   $sStyleReadInp_otoscopia_derecho_cae = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otoscopia_derecho_cae']) && $this->nmgp_cmp_readonly['otoscopia_derecho_cae'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otoscopia_derecho_cae']);
       $sStyleReadLab_otoscopia_derecho_cae = '';
       $sStyleReadInp_otoscopia_derecho_cae = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otoscopia_derecho_cae']) && $this->nmgp_cmp_hidden['otoscopia_derecho_cae'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otoscopia_derecho_cae" value="<?php echo $this->form_encode_input($otoscopia_derecho_cae) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otoscopia_derecho_cae_line" id="hidden_field_data_otoscopia_derecho_cae" style="<?php echo $sStyleHidden_otoscopia_derecho_cae; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otoscopia_derecho_cae_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otoscopia_derecho_cae_label" style=""><span id="id_label_otoscopia_derecho_cae"><?php echo $this->nm_new_label['otoscopia_derecho_cae']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otoscopia_derecho_cae"]) &&  $this->nmgp_cmp_readonly["otoscopia_derecho_cae"] == "on") { 

 if ("1" == $this->otoscopia_derecho_cae) { $otoscopia_derecho_cae_look = "Normal";} 
 if ("2" == $this->otoscopia_derecho_cae) { $otoscopia_derecho_cae_look = "Anormal";} 
?>
<input type="hidden" name="otoscopia_derecho_cae" value="<?php echo $this->form_encode_input($otoscopia_derecho_cae) . "\">" . $otoscopia_derecho_cae_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->otoscopia_derecho_cae) { $otoscopia_derecho_cae_look = "Normal";} 
 if ("2" == $this->otoscopia_derecho_cae) { $otoscopia_derecho_cae_look = "Anormal";} 
?>
<span id="id_read_on_otoscopia_derecho_cae"  class="css_otoscopia_derecho_cae_line" style="<?php echo $sStyleReadLab_otoscopia_derecho_cae; ?>"><?php echo $this->form_format_readonly("otoscopia_derecho_cae", $this->form_encode_input($otoscopia_derecho_cae_look)); ?></span><span id="id_read_off_otoscopia_derecho_cae" class="css_read_off_otoscopia_derecho_cae css_otoscopia_derecho_cae_line" style="<?php echo $sStyleReadInp_otoscopia_derecho_cae; ?>"><div id="idAjaxRadio_otoscopia_derecho_cae" style="display: inline-block"  class="css_otoscopia_derecho_cae_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otoscopia_derecho_cae_line"><?php $tempOptionId = "id-opt-otoscopia_derecho_cae" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_derecho_cae sc-ui-radio-otoscopia_derecho_cae" type=radio name="otoscopia_derecho_cae" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae'][] = '1'; ?>
<?php  if ("1" == $this->otoscopia_derecho_cae)  { echo " checked" ;} ?><?php  if (empty($this->otoscopia_derecho_cae)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_otoscopia_derecho_cae_line"><?php $tempOptionId = "id-opt-otoscopia_derecho_cae" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_derecho_cae sc-ui-radio-otoscopia_derecho_cae" type=radio name="otoscopia_derecho_cae" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_derecho_cae'][] = '2'; ?>
<?php  if ("2" == $this->otoscopia_derecho_cae)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otoscopia_derecho_cae_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otoscopia_derecho_cae_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otoscopia_izquierdo_mt']))
    {
        $this->nm_new_label['otoscopia_izquierdo_mt'] = "Oido Izquierdo MT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otoscopia_izquierdo_mt = $this->otoscopia_izquierdo_mt;
   $sStyleHidden_otoscopia_izquierdo_mt = '';
   if (isset($this->nmgp_cmp_hidden['otoscopia_izquierdo_mt']) && $this->nmgp_cmp_hidden['otoscopia_izquierdo_mt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otoscopia_izquierdo_mt']);
       $sStyleHidden_otoscopia_izquierdo_mt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otoscopia_izquierdo_mt = 'display: none;';
   $sStyleReadInp_otoscopia_izquierdo_mt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otoscopia_izquierdo_mt']) && $this->nmgp_cmp_readonly['otoscopia_izquierdo_mt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otoscopia_izquierdo_mt']);
       $sStyleReadLab_otoscopia_izquierdo_mt = '';
       $sStyleReadInp_otoscopia_izquierdo_mt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otoscopia_izquierdo_mt']) && $this->nmgp_cmp_hidden['otoscopia_izquierdo_mt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otoscopia_izquierdo_mt" value="<?php echo $this->form_encode_input($otoscopia_izquierdo_mt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otoscopia_izquierdo_mt_line" id="hidden_field_data_otoscopia_izquierdo_mt" style="<?php echo $sStyleHidden_otoscopia_izquierdo_mt; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otoscopia_izquierdo_mt_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otoscopia_izquierdo_mt_label" style=""><span id="id_label_otoscopia_izquierdo_mt"><?php echo $this->nm_new_label['otoscopia_izquierdo_mt']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otoscopia_izquierdo_mt"]) &&  $this->nmgp_cmp_readonly["otoscopia_izquierdo_mt"] == "on") { 

 if ("1" == $this->otoscopia_izquierdo_mt) { $otoscopia_izquierdo_mt_look = "Normal";} 
 if ("2" == $this->otoscopia_izquierdo_mt) { $otoscopia_izquierdo_mt_look = "Anormal";} 
?>
<input type="hidden" name="otoscopia_izquierdo_mt" value="<?php echo $this->form_encode_input($otoscopia_izquierdo_mt) . "\">" . $otoscopia_izquierdo_mt_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->otoscopia_izquierdo_mt) { $otoscopia_izquierdo_mt_look = "Normal";} 
 if ("2" == $this->otoscopia_izquierdo_mt) { $otoscopia_izquierdo_mt_look = "Anormal";} 
?>
<span id="id_read_on_otoscopia_izquierdo_mt"  class="css_otoscopia_izquierdo_mt_line" style="<?php echo $sStyleReadLab_otoscopia_izquierdo_mt; ?>"><?php echo $this->form_format_readonly("otoscopia_izquierdo_mt", $this->form_encode_input($otoscopia_izquierdo_mt_look)); ?></span><span id="id_read_off_otoscopia_izquierdo_mt" class="css_read_off_otoscopia_izquierdo_mt css_otoscopia_izquierdo_mt_line" style="<?php echo $sStyleReadInp_otoscopia_izquierdo_mt; ?>"><div id="idAjaxRadio_otoscopia_izquierdo_mt" style="display: inline-block"  class="css_otoscopia_izquierdo_mt_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otoscopia_izquierdo_mt_line"><?php $tempOptionId = "id-opt-otoscopia_izquierdo_mt" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_izquierdo_mt sc-ui-radio-otoscopia_izquierdo_mt" type=radio name="otoscopia_izquierdo_mt" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt'][] = '1'; ?>
<?php  if ("1" == $this->otoscopia_izquierdo_mt)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_otoscopia_izquierdo_mt_line"><?php $tempOptionId = "id-opt-otoscopia_izquierdo_mt" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_izquierdo_mt sc-ui-radio-otoscopia_izquierdo_mt" type=radio name="otoscopia_izquierdo_mt" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_mt'][] = '2'; ?>
<?php  if ("2" == $this->otoscopia_izquierdo_mt)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otoscopia_izquierdo_mt_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otoscopia_izquierdo_mt_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otoscopia_izquierdo_cae']))
    {
        $this->nm_new_label['otoscopia_izquierdo_cae'] = "Oido Izquierdo CAE";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otoscopia_izquierdo_cae = $this->otoscopia_izquierdo_cae;
   $sStyleHidden_otoscopia_izquierdo_cae = '';
   if (isset($this->nmgp_cmp_hidden['otoscopia_izquierdo_cae']) && $this->nmgp_cmp_hidden['otoscopia_izquierdo_cae'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otoscopia_izquierdo_cae']);
       $sStyleHidden_otoscopia_izquierdo_cae = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otoscopia_izquierdo_cae = 'display: none;';
   $sStyleReadInp_otoscopia_izquierdo_cae = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otoscopia_izquierdo_cae']) && $this->nmgp_cmp_readonly['otoscopia_izquierdo_cae'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otoscopia_izquierdo_cae']);
       $sStyleReadLab_otoscopia_izquierdo_cae = '';
       $sStyleReadInp_otoscopia_izquierdo_cae = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otoscopia_izquierdo_cae']) && $this->nmgp_cmp_hidden['otoscopia_izquierdo_cae'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otoscopia_izquierdo_cae" value="<?php echo $this->form_encode_input($otoscopia_izquierdo_cae) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otoscopia_izquierdo_cae_line" id="hidden_field_data_otoscopia_izquierdo_cae" style="<?php echo $sStyleHidden_otoscopia_izquierdo_cae; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otoscopia_izquierdo_cae_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otoscopia_izquierdo_cae_label" style=""><span id="id_label_otoscopia_izquierdo_cae"><?php echo $this->nm_new_label['otoscopia_izquierdo_cae']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otoscopia_izquierdo_cae"]) &&  $this->nmgp_cmp_readonly["otoscopia_izquierdo_cae"] == "on") { 

 if ("1" == $this->otoscopia_izquierdo_cae) { $otoscopia_izquierdo_cae_look = "Normal";} 
 if ("2" == $this->otoscopia_izquierdo_cae) { $otoscopia_izquierdo_cae_look = "Anormal";} 
?>
<input type="hidden" name="otoscopia_izquierdo_cae" value="<?php echo $this->form_encode_input($otoscopia_izquierdo_cae) . "\">" . $otoscopia_izquierdo_cae_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->otoscopia_izquierdo_cae) { $otoscopia_izquierdo_cae_look = "Normal";} 
 if ("2" == $this->otoscopia_izquierdo_cae) { $otoscopia_izquierdo_cae_look = "Anormal";} 
?>
<span id="id_read_on_otoscopia_izquierdo_cae"  class="css_otoscopia_izquierdo_cae_line" style="<?php echo $sStyleReadLab_otoscopia_izquierdo_cae; ?>"><?php echo $this->form_format_readonly("otoscopia_izquierdo_cae", $this->form_encode_input($otoscopia_izquierdo_cae_look)); ?></span><span id="id_read_off_otoscopia_izquierdo_cae" class="css_read_off_otoscopia_izquierdo_cae css_otoscopia_izquierdo_cae_line" style="<?php echo $sStyleReadInp_otoscopia_izquierdo_cae; ?>"><div id="idAjaxRadio_otoscopia_izquierdo_cae" style="display: inline-block"  class="css_otoscopia_izquierdo_cae_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otoscopia_izquierdo_cae_line"><?php $tempOptionId = "id-opt-otoscopia_izquierdo_cae" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_izquierdo_cae sc-ui-radio-otoscopia_izquierdo_cae" type=radio name="otoscopia_izquierdo_cae" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae'][] = '1'; ?>
<?php  if ("1" == $this->otoscopia_izquierdo_cae)  { echo " checked" ;} ?><?php  if (empty($this->otoscopia_izquierdo_cae)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_otoscopia_izquierdo_cae_line"><?php $tempOptionId = "id-opt-otoscopia_izquierdo_cae" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otoscopia_izquierdo_cae sc-ui-radio-otoscopia_izquierdo_cae" type=radio name="otoscopia_izquierdo_cae" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_otoscopia_izquierdo_cae'][] = '2'; ?>
<?php  if ("2" == $this->otoscopia_izquierdo_cae)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otoscopia_izquierdo_cae_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otoscopia_izquierdo_cae_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_otoscopia_izquierdo_cae_dumb = ('' == $sStyleHidden_otoscopia_izquierdo_cae) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_otoscopia_izquierdo_cae_dumb" style="<?php echo $sStyleHidden_otoscopia_izquierdo_cae_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>DIAGNÓSTICO Y CONDUCTA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['impresion_diagnostica']))
    {
        $this->nm_new_label['impresion_diagnostica'] = "Impresión Diagnóstica Oido Derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impresion_diagnostica = $this->impresion_diagnostica;
   $sStyleHidden_impresion_diagnostica = '';
   if (isset($this->nmgp_cmp_hidden['impresion_diagnostica']) && $this->nmgp_cmp_hidden['impresion_diagnostica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impresion_diagnostica']);
       $sStyleHidden_impresion_diagnostica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impresion_diagnostica = 'display: none;';
   $sStyleReadInp_impresion_diagnostica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impresion_diagnostica']) && $this->nmgp_cmp_readonly['impresion_diagnostica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impresion_diagnostica']);
       $sStyleReadLab_impresion_diagnostica = '';
       $sStyleReadInp_impresion_diagnostica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impresion_diagnostica']) && $this->nmgp_cmp_hidden['impresion_diagnostica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impresion_diagnostica" value="<?php echo $this->form_encode_input($impresion_diagnostica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_impresion_diagnostica_line" id="hidden_field_data_impresion_diagnostica" style="<?php echo $sStyleHidden_impresion_diagnostica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impresion_diagnostica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impresion_diagnostica_label" style=""><span id="id_label_impresion_diagnostica"><?php echo $this->nm_new_label['impresion_diagnostica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impresion_diagnostica"]) &&  $this->nmgp_cmp_readonly["impresion_diagnostica"] == "on") { 

 if ("1" == $this->impresion_diagnostica) { $impresion_diagnostica_look = "Normal";} 
 if ("2" == $this->impresion_diagnostica) { $impresion_diagnostica_look = "Alterado";} 
?>
<input type="hidden" name="impresion_diagnostica" value="<?php echo $this->form_encode_input($impresion_diagnostica) . "\">" . $impresion_diagnostica_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->impresion_diagnostica) { $impresion_diagnostica_look = "Normal";} 
 if ("2" == $this->impresion_diagnostica) { $impresion_diagnostica_look = "Alterado";} 
?>
<span id="id_read_on_impresion_diagnostica"  class="css_impresion_diagnostica_line" style="<?php echo $sStyleReadLab_impresion_diagnostica; ?>"><?php echo $this->form_format_readonly("impresion_diagnostica", $this->form_encode_input($impresion_diagnostica_look)); ?></span><span id="id_read_off_impresion_diagnostica" class="css_read_off_impresion_diagnostica css_impresion_diagnostica_line" style="<?php echo $sStyleReadInp_impresion_diagnostica; ?>"><div id="idAjaxRadio_impresion_diagnostica" style="display: inline-block"  class="css_impresion_diagnostica_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impresion_diagnostica_line"><?php $tempOptionId = "id-opt-impresion_diagnostica" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion_diagnostica sc-ui-radio-impresion_diagnostica" type=radio name="impresion_diagnostica" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica'][] = '1'; ?>
<?php  if ("1" == $this->impresion_diagnostica)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_impresion_diagnostica_line"><?php $tempOptionId = "id-opt-impresion_diagnostica" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion_diagnostica sc-ui-radio-impresion_diagnostica" type=radio name="impresion_diagnostica" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica'][] = '2'; ?>
<?php  if ("2" == $this->impresion_diagnostica)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Alterado</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impresion_diagnostica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impresion_diagnostica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['texto_diagnostico']))
    {
        $this->nm_new_label['texto_diagnostico'] = "Observaciones Oido Derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $texto_diagnostico = $this->texto_diagnostico;
   $sStyleHidden_texto_diagnostico = '';
   if (isset($this->nmgp_cmp_hidden['texto_diagnostico']) && $this->nmgp_cmp_hidden['texto_diagnostico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['texto_diagnostico']);
       $sStyleHidden_texto_diagnostico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_texto_diagnostico = 'display: none;';
   $sStyleReadInp_texto_diagnostico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['texto_diagnostico']) && $this->nmgp_cmp_readonly['texto_diagnostico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['texto_diagnostico']);
       $sStyleReadLab_texto_diagnostico = '';
       $sStyleReadInp_texto_diagnostico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['texto_diagnostico']) && $this->nmgp_cmp_hidden['texto_diagnostico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="texto_diagnostico" value="<?php echo $this->form_encode_input($texto_diagnostico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_texto_diagnostico_line" id="hidden_field_data_texto_diagnostico" style="<?php echo $sStyleHidden_texto_diagnostico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_texto_diagnostico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_texto_diagnostico_label" style=""><span id="id_label_texto_diagnostico"><?php echo $this->nm_new_label['texto_diagnostico']; ?></span></span><br>
<?php
$texto_diagnostico_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($texto_diagnostico));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["texto_diagnostico"]) &&  $this->nmgp_cmp_readonly["texto_diagnostico"] == "on") { 

 ?>
<input type="hidden" name="texto_diagnostico" value="<?php echo $this->form_encode_input($texto_diagnostico) . "\">" . $texto_diagnostico_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_texto_diagnostico" class="sc-ui-readonly-texto_diagnostico css_texto_diagnostico_line" style="<?php echo $sStyleReadLab_texto_diagnostico; ?>"><?php echo $this->form_format_readonly("texto_diagnostico", $this->form_encode_input($texto_diagnostico_val)); ?></span><span id="id_read_off_texto_diagnostico" class="css_read_off_texto_diagnostico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_texto_diagnostico; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_texto_diagnostico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="texto_diagnostico" id="id_sc_field_texto_diagnostico" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $texto_diagnostico; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_texto_diagnostico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_texto_diagnostico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['impresion_diagnostica_i']))
    {
        $this->nm_new_label['impresion_diagnostica_i'] = "Impresión Diagnostica Oido Izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impresion_diagnostica_i = $this->impresion_diagnostica_i;
   $sStyleHidden_impresion_diagnostica_i = '';
   if (isset($this->nmgp_cmp_hidden['impresion_diagnostica_i']) && $this->nmgp_cmp_hidden['impresion_diagnostica_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impresion_diagnostica_i']);
       $sStyleHidden_impresion_diagnostica_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impresion_diagnostica_i = 'display: none;';
   $sStyleReadInp_impresion_diagnostica_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impresion_diagnostica_i']) && $this->nmgp_cmp_readonly['impresion_diagnostica_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impresion_diagnostica_i']);
       $sStyleReadLab_impresion_diagnostica_i = '';
       $sStyleReadInp_impresion_diagnostica_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impresion_diagnostica_i']) && $this->nmgp_cmp_hidden['impresion_diagnostica_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impresion_diagnostica_i" value="<?php echo $this->form_encode_input($impresion_diagnostica_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_impresion_diagnostica_i_line" id="hidden_field_data_impresion_diagnostica_i" style="<?php echo $sStyleHidden_impresion_diagnostica_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impresion_diagnostica_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impresion_diagnostica_i_label" style=""><span id="id_label_impresion_diagnostica_i"><?php echo $this->nm_new_label['impresion_diagnostica_i']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['php_cmp_required']['impresion_diagnostica_i']) || $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['php_cmp_required']['impresion_diagnostica_i'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impresion_diagnostica_i"]) &&  $this->nmgp_cmp_readonly["impresion_diagnostica_i"] == "on") { 

 if ("1" == $this->impresion_diagnostica_i) { $impresion_diagnostica_i_look = "Normal";} 
 if ("2" == $this->impresion_diagnostica_i) { $impresion_diagnostica_i_look = "Alterado";} 
?>
<input type="hidden" name="impresion_diagnostica_i" value="<?php echo $this->form_encode_input($impresion_diagnostica_i) . "\">" . $impresion_diagnostica_i_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->impresion_diagnostica_i) { $impresion_diagnostica_i_look = "Normal";} 
 if ("2" == $this->impresion_diagnostica_i) { $impresion_diagnostica_i_look = "Alterado";} 
?>
<span id="id_read_on_impresion_diagnostica_i"  class="css_impresion_diagnostica_i_line" style="<?php echo $sStyleReadLab_impresion_diagnostica_i; ?>"><?php echo $this->form_format_readonly("impresion_diagnostica_i", $this->form_encode_input($impresion_diagnostica_i_look)); ?></span><span id="id_read_off_impresion_diagnostica_i" class="css_read_off_impresion_diagnostica_i css_impresion_diagnostica_i_line" style="<?php echo $sStyleReadInp_impresion_diagnostica_i; ?>"><div id="idAjaxRadio_impresion_diagnostica_i" style="display: inline-block"  class="css_impresion_diagnostica_i_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impresion_diagnostica_i_line"><?php $tempOptionId = "id-opt-impresion_diagnostica_i" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion_diagnostica_i sc-ui-radio-impresion_diagnostica_i" type=radio name="impresion_diagnostica_i" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i'][] = '1'; ?>
<?php  if ("1" == $this->impresion_diagnostica_i)  { echo " checked" ;} ?><?php  if (empty($this->impresion_diagnostica_i)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_impresion_diagnostica_i_line"><?php $tempOptionId = "id-opt-impresion_diagnostica_i" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion_diagnostica_i sc-ui-radio-impresion_diagnostica_i" type=radio name="impresion_diagnostica_i" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_impresion_diagnostica_i'][] = '2'; ?>
<?php  if ("2" == $this->impresion_diagnostica_i)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Alterado</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impresion_diagnostica_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impresion_diagnostica_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['texto_diagnostico_i']))
    {
        $this->nm_new_label['texto_diagnostico_i'] = "Observaciones Oido Izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $texto_diagnostico_i = $this->texto_diagnostico_i;
   $sStyleHidden_texto_diagnostico_i = '';
   if (isset($this->nmgp_cmp_hidden['texto_diagnostico_i']) && $this->nmgp_cmp_hidden['texto_diagnostico_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['texto_diagnostico_i']);
       $sStyleHidden_texto_diagnostico_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_texto_diagnostico_i = 'display: none;';
   $sStyleReadInp_texto_diagnostico_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['texto_diagnostico_i']) && $this->nmgp_cmp_readonly['texto_diagnostico_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['texto_diagnostico_i']);
       $sStyleReadLab_texto_diagnostico_i = '';
       $sStyleReadInp_texto_diagnostico_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['texto_diagnostico_i']) && $this->nmgp_cmp_hidden['texto_diagnostico_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="texto_diagnostico_i" value="<?php echo $this->form_encode_input($texto_diagnostico_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_texto_diagnostico_i_line" id="hidden_field_data_texto_diagnostico_i" style="<?php echo $sStyleHidden_texto_diagnostico_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_texto_diagnostico_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_texto_diagnostico_i_label" style=""><span id="id_label_texto_diagnostico_i"><?php echo $this->nm_new_label['texto_diagnostico_i']; ?></span></span><br>
<?php
$texto_diagnostico_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($texto_diagnostico_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["texto_diagnostico_i"]) &&  $this->nmgp_cmp_readonly["texto_diagnostico_i"] == "on") { 

 ?>
<input type="hidden" name="texto_diagnostico_i" value="<?php echo $this->form_encode_input($texto_diagnostico_i) . "\">" . $texto_diagnostico_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_texto_diagnostico_i" class="sc-ui-readonly-texto_diagnostico_i css_texto_diagnostico_i_line" style="<?php echo $sStyleReadLab_texto_diagnostico_i; ?>"><?php echo $this->form_format_readonly("texto_diagnostico_i", $this->form_encode_input($texto_diagnostico_i_val)); ?></span><span id="id_read_off_texto_diagnostico_i" class="css_read_off_texto_diagnostico_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_texto_diagnostico_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_texto_diagnostico_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="texto_diagnostico_i" id="id_sc_field_texto_diagnostico_i" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $texto_diagnostico_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_texto_diagnostico_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_texto_diagnostico_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['conducta']))
   {
       $this->nm_new_label['conducta'] = "Conducta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $conducta = $this->conducta;
   $sStyleHidden_conducta = '';
   if (isset($this->nmgp_cmp_hidden['conducta']) && $this->nmgp_cmp_hidden['conducta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['conducta']);
       $sStyleHidden_conducta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_conducta = 'display: none;';
   $sStyleReadInp_conducta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['conducta']) && $this->nmgp_cmp_readonly['conducta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['conducta']);
       $sStyleReadLab_conducta = '';
       $sStyleReadInp_conducta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['conducta']) && $this->nmgp_cmp_hidden['conducta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="conducta" value="<?php echo $this->form_encode_input($this->conducta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->conducta_1 = explode(";", trim($this->conducta));
  } 
  else
  {
      if (empty($this->conducta))
      {
          $this->conducta_1 = array(); 
      } 
      else
      {
          $this->conducta_1 = $this->conducta; 
          $this->conducta= ""; 
          foreach ($this->conducta_1 as $cada_conducta)
          {
             if (!empty($this->conducta))
             {
                 $this->conducta.= ";"; 
             } 
             $this->conducta.= $cada_conducta; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_conducta_line" id="hidden_field_data_conducta" style="<?php echo $sStyleHidden_conducta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_conducta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_conducta_label" style=""><span id="id_label_conducta"><?php echo $this->nm_new_label['conducta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["conducta"]) &&  $this->nmgp_cmp_readonly["conducta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'] = array(); 
    }
   $motivo_evaluacion_val_str = "''";
   if (!empty($this->motivo_evaluacion))
   {
       if (is_array($this->motivo_evaluacion))
       {
           $Tmp_array = $this->motivo_evaluacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->motivo_evaluacion);
       }
       $motivo_evaluacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $motivo_evaluacion_val_str)
          {
             $motivo_evaluacion_val_str .= ", ";
          }
          $motivo_evaluacion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elementos_proteccion_val_str = "''";
   if (!empty($this->elementos_proteccion))
   {
       if (is_array($this->elementos_proteccion))
       {
           $Tmp_array = $this->elementos_proteccion;
       }
       else
       {
           $Tmp_array = explode(";", $this->elementos_proteccion);
       }
       $elementos_proteccion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elementos_proteccion_val_str)
          {
             $elementos_proteccion_val_str .= ", ";
          }
          $elementos_proteccion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $factores_riesgo_val_str = "''";
   if (!empty($this->factores_riesgo))
   {
       if (is_array($this->factores_riesgo))
       {
           $Tmp_array = $this->factores_riesgo;
       }
       else
       {
           $Tmp_array = explode(";", $this->factores_riesgo);
       }
       $factores_riesgo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $factores_riesgo_val_str)
          {
             $factores_riesgo_val_str .= ", ";
          }
          $factores_riesgo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $solventes_organicos_val_str = "''";
   if (!empty($this->solventes_organicos))
   {
       if (is_array($this->solventes_organicos))
       {
           $Tmp_array = $this->solventes_organicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->solventes_organicos);
       }
       $solventes_organicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $solventes_organicos_val_str)
          {
             $solventes_organicos_val_str .= ", ";
          }
          $solventes_organicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $quimicos_industriales_val_str = "''";
   if (!empty($this->quimicos_industriales))
   {
       if (is_array($this->quimicos_industriales))
       {
           $Tmp_array = $this->quimicos_industriales;
       }
       else
       {
           $Tmp_array = explode(";", $this->quimicos_industriales);
       }
       $quimicos_industriales_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $quimicos_industriales_val_str)
          {
             $quimicos_industriales_val_str .= ", ";
          }
          $quimicos_industriales_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_morbidos_val_str = "''";
   if (!empty($this->antecedentes_morbidos))
   {
       if (is_array($this->antecedentes_morbidos))
       {
           $Tmp_array = $this->antecedentes_morbidos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_morbidos);
       }
       $antecedentes_morbidos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_morbidos_val_str)
          {
             $antecedentes_morbidos_val_str .= ", ";
          }
          $antecedentes_morbidos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $antecedentes_otologicos_val_str = "''";
   if (!empty($this->antecedentes_otologicos))
   {
       if (is_array($this->antecedentes_otologicos))
       {
           $Tmp_array = $this->antecedentes_otologicos;
       }
       else
       {
           $Tmp_array = explode(";", $this->antecedentes_otologicos);
       }
       $antecedentes_otologicos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $antecedentes_otologicos_val_str)
          {
             $antecedentes_otologicos_val_str .= ", ";
          }
          $antecedentes_otologicos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $conducta_val_str = "''";
   if (!empty($this->conducta))
   {
       if (is_array($this->conducta))
       {
           $Tmp_array = $this->conducta;
       }
       else
       {
           $Tmp_array = explode(";", $this->conducta);
       }
       $conducta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $conducta_val_str)
          {
             $conducta_val_str .= ", ";
          }
          $conducta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_conducta, conducta  FROM gs_list_lab_conducta  ORDER BY id_conducta";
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['Lookup_conducta'][] = $rs->fields[0];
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
   $conducta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->conducta_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $conducta_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="conducta" value="<?php echo $this->form_encode_input($conducta) . "\">" . $conducta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_conducta();
   $x = 0 ; 
   $conducta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->conducta_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $conducta_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_conducta\" class=\"css_conducta_line\" style=\"" .  $sStyleReadLab_conducta . "\">" . $this->form_format_readonly("conducta", $this->form_encode_input($conducta_look)) . "</span><span id=\"id_read_off_conducta\" class=\"css_read_off_conducta css_conducta_line\" style=\"" . $sStyleReadInp_conducta . "\">";
   echo "<div id=\"idAjaxCheckbox_conducta\" class=\"css_conducta_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_conducta_line\">\r\n";
          $tempOptionId = "id-opt-conducta-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-conducta sc-ui-checkbox-conducta\" name=\"conducta[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->conducta_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->conducta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_conducta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_conducta_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_audio_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_audio_mob");
 parent.scAjaxDetailHeight("gs_form_audio_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_audio_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_audio_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['sc_modal'])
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
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-1").length && $("#sc_b_ret_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-21").length && $("#sc_b_ret_b.sc-unique-btn-21").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-2").length && $("#sc_b_avc_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-22").length && $("#sc_b_avc_b.sc-unique-btn-22").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_b.sc-unique-btn-3").length && $("#sc_b_new_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_b.sc-unique-btn-4").length && $("#sc_b_ins_b.sc-unique-btn-4").is(":visible")) {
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
		if ($("#sc_b_upd_b.sc-unique-btn-5").length && $("#sc_b_upd_b.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-11").length && $("#sc_b_upd_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_b.sc-unique-btn-6").length && $("#sc_b_sai_b.sc-unique-btn-6").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-7").length && $("#sc_b_sai_b.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-12").length && $("#sc_b_del_t.sc-unique-btn-12").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-13").length && $("#sys_separator.sc-unique-btn-13").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_copy() {
		if ($("#sc_b_clone_t.sc-unique-btn-14").length && $("#sc_b_clone_t.sc-unique-btn-14").is(":visible")) {
			nm_move ('clone');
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
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-16").length && $("#sc_b_sai_t.sc-unique-btn-16").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-17").length && $("#sc_b_sai_t.sc-unique-btn-17").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-20").length && $("#sc_b_ini_b.sc-unique-btn-20").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-23").length && $("#sc_b_fim_b.sc-unique-btn-23").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_audio_mob']['buttonStatus'] = $this->nmgp_botoes;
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
