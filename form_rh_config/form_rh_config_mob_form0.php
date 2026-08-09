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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Configuración avanzada"); } else { echo strip_tags("Configuración  avanzada"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_config/form_rh_config_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_config_mob_sajax_js.php");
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
<?php

include_once('form_rh_config_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4").each(function() {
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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_rh_config']['error_buffer']) && '' != $_SESSION['scriptcase']['form_rh_config']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_rh_config']['error_buffer'];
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
 include_once("form_rh_config_mob_js0.php");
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
               action="form_rh_config_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form_rh_config_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_config_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="60%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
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
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_rh_config_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_rh_config_mob_form0' => array(
            'title' => "PARAMETROS BASICOS",
            'class' => $nmgp_num_form == "form_rh_config_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_rh_config_mob_form1' => array(
            'title' => "OTROS PARAMETROS",
            'class' => $nmgp_num_form == "form_rh_config_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('PARAMETROS BASICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_config_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('OTROS PARAMETROS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_rh_config_mob_form1']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_rh_config_mob_form0"]['class'];
?>
   <li id="id_form_rh_config_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_config_mob_form0')">
     PARAMETROS BASICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_rh_config_mob_form1"]['class'];
?>
   <li id="id_form_rh_config_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_rh_config_mob_form1')">
     OTROS PARAMETROS
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_rh_config_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['factor_inca']))
   {
       $this->nm_new_label['factor_inca'] = "Calculo para incapacidad por enfermedad general";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factor_inca = $this->factor_inca;
   $sStyleHidden_factor_inca = '';
   if (isset($this->nmgp_cmp_hidden['factor_inca']) && $this->nmgp_cmp_hidden['factor_inca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factor_inca']);
       $sStyleHidden_factor_inca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factor_inca = 'display: none;';
   $sStyleReadInp_factor_inca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factor_inca']) && $this->nmgp_cmp_readonly['factor_inca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factor_inca']);
       $sStyleReadLab_factor_inca = '';
       $sStyleReadInp_factor_inca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factor_inca']) && $this->nmgp_cmp_hidden['factor_inca'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factor_inca" value="<?php echo $this->form_encode_input($this->factor_inca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factor_inca_line" id="hidden_field_data_factor_inca" style="<?php echo $sStyleHidden_factor_inca; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factor_inca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factor_inca_label" style=""><span id="id_label_factor_inca"><?php echo $this->nm_new_label['factor_inca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factor_inca"]) &&  $this->nmgp_cmp_readonly["factor_inca"] == "on") { 

$factor_inca_look = "";
 if ($this->factor_inca == "1") { $factor_inca_look .= "AL 100% LOS PRIMEROS 2 DIAS Y DEL DIA 3 AL 90 AL 66.67%" ;} 
 if ($this->factor_inca == "2") { $factor_inca_look .= "AL 66.67% DEL DIA 1 AL 90" ;} 
 if ($this->factor_inca == "3") { $factor_inca_look .= "AL 100% DEL DIA 1 AL 90" ;} 
 if (empty($factor_inca_look)) { $factor_inca_look = $this->factor_inca; }
?>
<input type="hidden" name="factor_inca" value="<?php echo $this->form_encode_input($factor_inca) . "\">" . $factor_inca_look . ""; ?>
<?php } else { ?>
<?php

$factor_inca_look = "";
 if ($this->factor_inca == "1") { $factor_inca_look .= "AL 100% LOS PRIMEROS 2 DIAS Y DEL DIA 3 AL 90 AL 66.67%" ;} 
 if ($this->factor_inca == "2") { $factor_inca_look .= "AL 66.67% DEL DIA 1 AL 90" ;} 
 if ($this->factor_inca == "3") { $factor_inca_look .= "AL 100% DEL DIA 1 AL 90" ;} 
 if (empty($factor_inca_look)) { $factor_inca_look = $this->factor_inca; }
?>
<span id="id_read_on_factor_inca" class="css_factor_inca_line"  style="<?php echo $sStyleReadLab_factor_inca; ?>"><?php echo $this->form_format_readonly("factor_inca", $this->form_encode_input($factor_inca_look)); ?></span><span id="id_read_off_factor_inca" class="css_read_off_factor_inca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_factor_inca; ?>">
 <span id="idAjaxSelect_factor_inca" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_factor_inca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factor_inca" name="factor_inca" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_factor_inca'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->factor_inca == "1") { echo " selected" ;} ?>>AL 100% LOS PRIMEROS 2 DIAS Y DEL DIA 3 AL 90 AL 66.67%</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_factor_inca'][] = '1'; ?>
 <option  value="2" <?php  if ($this->factor_inca == "2") { echo " selected" ;} ?>>AL 66.67% DEL DIA 1 AL 90</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_factor_inca'][] = '2'; ?>
 <option  value="3" <?php  if ($this->factor_inca == "3") { echo " selected" ;} ?>>AL 100% DEL DIA 1 AL 90</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_factor_inca'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factor_inca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factor_inca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['horas_sub_tra']))
   {
       $this->nm_new_label['horas_sub_tra'] = "Horas extras y recargos afectan subsidio de transporte ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $horas_sub_tra = $this->horas_sub_tra;
   $sStyleHidden_horas_sub_tra = '';
   if (isset($this->nmgp_cmp_hidden['horas_sub_tra']) && $this->nmgp_cmp_hidden['horas_sub_tra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['horas_sub_tra']);
       $sStyleHidden_horas_sub_tra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_horas_sub_tra = 'display: none;';
   $sStyleReadInp_horas_sub_tra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['horas_sub_tra']) && $this->nmgp_cmp_readonly['horas_sub_tra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['horas_sub_tra']);
       $sStyleReadLab_horas_sub_tra = '';
       $sStyleReadInp_horas_sub_tra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['horas_sub_tra']) && $this->nmgp_cmp_hidden['horas_sub_tra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="horas_sub_tra" value="<?php echo $this->form_encode_input($this->horas_sub_tra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_horas_sub_tra_line" id="hidden_field_data_horas_sub_tra" style="<?php echo $sStyleHidden_horas_sub_tra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_horas_sub_tra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_horas_sub_tra_label" style=""><span id="id_label_horas_sub_tra"><?php echo $this->nm_new_label['horas_sub_tra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["horas_sub_tra"]) &&  $this->nmgp_cmp_readonly["horas_sub_tra"] == "on") { 

$horas_sub_tra_look = "";
 if ($this->horas_sub_tra == "1") { $horas_sub_tra_look .= "SI" ;} 
 if ($this->horas_sub_tra == "2") { $horas_sub_tra_look .= "NO" ;} 
 if (empty($horas_sub_tra_look)) { $horas_sub_tra_look = $this->horas_sub_tra; }
?>
<input type="hidden" name="horas_sub_tra" value="<?php echo $this->form_encode_input($horas_sub_tra) . "\">" . $horas_sub_tra_look . ""; ?>
<?php } else { ?>
<?php

$horas_sub_tra_look = "";
 if ($this->horas_sub_tra == "1") { $horas_sub_tra_look .= "SI" ;} 
 if ($this->horas_sub_tra == "2") { $horas_sub_tra_look .= "NO" ;} 
 if (empty($horas_sub_tra_look)) { $horas_sub_tra_look = $this->horas_sub_tra; }
?>
<span id="id_read_on_horas_sub_tra" class="css_horas_sub_tra_line"  style="<?php echo $sStyleReadLab_horas_sub_tra; ?>"><?php echo $this->form_format_readonly("horas_sub_tra", $this->form_encode_input($horas_sub_tra_look)); ?></span><span id="id_read_off_horas_sub_tra" class="css_read_off_horas_sub_tra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_horas_sub_tra; ?>">
 <span id="idAjaxSelect_horas_sub_tra" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_horas_sub_tra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_horas_sub_tra" name="horas_sub_tra" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_horas_sub_tra'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->horas_sub_tra == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_horas_sub_tra'][] = '1'; ?>
 <option  value="2" <?php  if ($this->horas_sub_tra == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_horas_sub_tra'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_horas_sub_tra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_horas_sub_tra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['calc_cesantia']))
   {
       $this->nm_new_label['calc_cesantia'] = "Salario Base para liquidar auxilio de Cesantías";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $calc_cesantia = $this->calc_cesantia;
   $sStyleHidden_calc_cesantia = '';
   if (isset($this->nmgp_cmp_hidden['calc_cesantia']) && $this->nmgp_cmp_hidden['calc_cesantia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['calc_cesantia']);
       $sStyleHidden_calc_cesantia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_calc_cesantia = 'display: none;';
   $sStyleReadInp_calc_cesantia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['calc_cesantia']) && $this->nmgp_cmp_readonly['calc_cesantia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['calc_cesantia']);
       $sStyleReadLab_calc_cesantia = '';
       $sStyleReadInp_calc_cesantia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['calc_cesantia']) && $this->nmgp_cmp_hidden['calc_cesantia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="calc_cesantia" value="<?php echo $this->form_encode_input($this->calc_cesantia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_calc_cesantia_line" id="hidden_field_data_calc_cesantia" style="<?php echo $sStyleHidden_calc_cesantia; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_calc_cesantia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_calc_cesantia_label" style=""><span id="id_label_calc_cesantia"><?php echo $this->nm_new_label['calc_cesantia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["calc_cesantia"]) &&  $this->nmgp_cmp_readonly["calc_cesantia"] == "on") { 

$calc_cesantia_look = "";
 if ($this->calc_cesantia == "0") { $calc_cesantia_look .= "Se toma como base el último salario mensual devengado por el trabajador, siempre que no haya tenido variación en los tres (3) últimos meses" ;} 
 if ($this->calc_cesantia == "1") { $calc_cesantia_look .= "Se toma el promedio de lo devengado en el último año de servicio o en todo el tiempo servido si fuere menor de un año" ;} 
 if (empty($calc_cesantia_look)) { $calc_cesantia_look = $this->calc_cesantia; }
?>
<input type="hidden" name="calc_cesantia" value="<?php echo $this->form_encode_input($calc_cesantia) . "\">" . $calc_cesantia_look . ""; ?>
<?php } else { ?>
<?php

$calc_cesantia_look = "";
 if ($this->calc_cesantia == "0") { $calc_cesantia_look .= "Se toma como base el último salario mensual devengado por el trabajador, siempre que no haya tenido variación en los tres (3) últimos meses" ;} 
 if ($this->calc_cesantia == "1") { $calc_cesantia_look .= "Se toma el promedio de lo devengado en el último año de servicio o en todo el tiempo servido si fuere menor de un año" ;} 
 if (empty($calc_cesantia_look)) { $calc_cesantia_look = $this->calc_cesantia; }
?>
<span id="id_read_on_calc_cesantia" class="css_calc_cesantia_line"  style="<?php echo $sStyleReadLab_calc_cesantia; ?>"><?php echo $this->form_format_readonly("calc_cesantia", $this->form_encode_input($calc_cesantia_look)); ?></span><span id="id_read_off_calc_cesantia" class="css_read_off_calc_cesantia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_calc_cesantia; ?>">
 <span id="idAjaxSelect_calc_cesantia" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_calc_cesantia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_calc_cesantia" name="calc_cesantia" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->calc_cesantia == "0") { echo " selected" ;} ?>>Se toma como base el último salario mensual devengado por el trabajador, siempre que no haya tenido variación en los tres (3) últimos meses</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_calc_cesantia'][] = '0'; ?>
 <option  value="1" <?php  if ($this->calc_cesantia == "1") { echo " selected" ;} ?>>Se toma el promedio de lo devengado en el último año de servicio o en todo el tiempo servido si fuere menor de un año</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_calc_cesantia'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_calc_cesantia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_calc_cesantia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['licencia_pension']))
   {
       $this->nm_new_label['licencia_pension'] = "Aporte a Salud y Pensión por parte del empleado en LICENCIA NO REMUNERADA ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $licencia_pension = $this->licencia_pension;
   $sStyleHidden_licencia_pension = '';
   if (isset($this->nmgp_cmp_hidden['licencia_pension']) && $this->nmgp_cmp_hidden['licencia_pension'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['licencia_pension']);
       $sStyleHidden_licencia_pension = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_licencia_pension = 'display: none;';
   $sStyleReadInp_licencia_pension = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['licencia_pension']) && $this->nmgp_cmp_readonly['licencia_pension'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['licencia_pension']);
       $sStyleReadLab_licencia_pension = '';
       $sStyleReadInp_licencia_pension = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['licencia_pension']) && $this->nmgp_cmp_hidden['licencia_pension'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="licencia_pension" value="<?php echo $this->form_encode_input($this->licencia_pension) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_licencia_pension_line" id="hidden_field_data_licencia_pension" style="<?php echo $sStyleHidden_licencia_pension; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_licencia_pension_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_licencia_pension_label" style=""><span id="id_label_licencia_pension"><?php echo $this->nm_new_label['licencia_pension']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["licencia_pension"]) &&  $this->nmgp_cmp_readonly["licencia_pension"] == "on") { 

$licencia_pension_look = "";
 if ($this->licencia_pension == "0") { $licencia_pension_look .= "SI" ;} 
 if ($this->licencia_pension == "1") { $licencia_pension_look .= "NO" ;} 
 if (empty($licencia_pension_look)) { $licencia_pension_look = $this->licencia_pension; }
?>
<input type="hidden" name="licencia_pension" value="<?php echo $this->form_encode_input($licencia_pension) . "\">" . $licencia_pension_look . ""; ?>
<?php } else { ?>
<?php

$licencia_pension_look = "";
 if ($this->licencia_pension == "0") { $licencia_pension_look .= "SI" ;} 
 if ($this->licencia_pension == "1") { $licencia_pension_look .= "NO" ;} 
 if (empty($licencia_pension_look)) { $licencia_pension_look = $this->licencia_pension; }
?>
<span id="id_read_on_licencia_pension" class="css_licencia_pension_line"  style="<?php echo $sStyleReadLab_licencia_pension; ?>"><?php echo $this->form_format_readonly("licencia_pension", $this->form_encode_input($licencia_pension_look)); ?></span><span id="id_read_off_licencia_pension" class="css_read_off_licencia_pension<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_licencia_pension; ?>">
 <span id="idAjaxSelect_licencia_pension" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_licencia_pension_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_licencia_pension" name="licencia_pension" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->licencia_pension == "0") { echo " selected" ;} ?><?php  if (empty($this->licencia_pension)) { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_licencia_pension'][] = '0'; ?>
 <option  value="1" <?php  if ($this->licencia_pension == "1") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_licencia_pension'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_licencia_pension_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_licencia_pension_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['h_ord_diarias']))
    {
        $this->nm_new_label['h_ord_diarias'] = "Horas Ordinarias Diarias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $h_ord_diarias = $this->h_ord_diarias;
   $sStyleHidden_h_ord_diarias = '';
   if (isset($this->nmgp_cmp_hidden['h_ord_diarias']) && $this->nmgp_cmp_hidden['h_ord_diarias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['h_ord_diarias']);
       $sStyleHidden_h_ord_diarias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_h_ord_diarias = 'display: none;';
   $sStyleReadInp_h_ord_diarias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['h_ord_diarias']) && $this->nmgp_cmp_readonly['h_ord_diarias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['h_ord_diarias']);
       $sStyleReadLab_h_ord_diarias = '';
       $sStyleReadInp_h_ord_diarias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['h_ord_diarias']) && $this->nmgp_cmp_hidden['h_ord_diarias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="h_ord_diarias" value="<?php echo $this->form_encode_input($h_ord_diarias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_h_ord_diarias_line" id="hidden_field_data_h_ord_diarias" style="<?php echo $sStyleHidden_h_ord_diarias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_h_ord_diarias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_h_ord_diarias_label" style=""><span id="id_label_h_ord_diarias"><?php echo $this->nm_new_label['h_ord_diarias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["h_ord_diarias"]) &&  $this->nmgp_cmp_readonly["h_ord_diarias"] == "on") { 

 ?>
<input type="hidden" name="h_ord_diarias" value="<?php echo $this->form_encode_input($h_ord_diarias) . "\">" . $h_ord_diarias . ""; ?>
<?php } else { ?>
<span id="id_read_on_h_ord_diarias" class="sc-ui-readonly-h_ord_diarias css_h_ord_diarias_line" style="<?php echo $sStyleReadLab_h_ord_diarias; ?>"><?php echo $this->form_format_readonly("h_ord_diarias", $this->form_encode_input($this->h_ord_diarias)); ?></span><span id="id_read_off_h_ord_diarias" class="css_read_off_h_ord_diarias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_h_ord_diarias; ?>">
 <input class="sc-js-input scFormObjectOdd css_h_ord_diarias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_h_ord_diarias" type=text name="h_ord_diarias" value="<?php echo $this->form_encode_input($h_ord_diarias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 5, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['h_ord_diarias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['h_ord_diarias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['h_ord_diarias']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['h_ord_diarias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('h_ord_diarias')", "nm_mostra_mens('h_ord_diarias')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_h_ord_diarias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_h_ord_diarias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_h_ord_diarias_dumb = ('' == $sStyleHidden_h_ord_diarias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_h_ord_diarias_dumb" style="<?php echo $sStyleHidden_h_ord_diarias_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PRESTACIONES SOCIALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prima_serv']))
    {
        $this->nm_new_label['prima_serv'] = "Prima Servicio (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prima_serv = $this->prima_serv;
   $sStyleHidden_prima_serv = '';
   if (isset($this->nmgp_cmp_hidden['prima_serv']) && $this->nmgp_cmp_hidden['prima_serv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prima_serv']);
       $sStyleHidden_prima_serv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prima_serv = 'display: none;';
   $sStyleReadInp_prima_serv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prima_serv']) && $this->nmgp_cmp_readonly['prima_serv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prima_serv']);
       $sStyleReadLab_prima_serv = '';
       $sStyleReadInp_prima_serv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prima_serv']) && $this->nmgp_cmp_hidden['prima_serv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prima_serv" value="<?php echo $this->form_encode_input($prima_serv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prima_serv_line" id="hidden_field_data_prima_serv" style="<?php echo $sStyleHidden_prima_serv; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prima_serv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prima_serv_label" style=""><span id="id_label_prima_serv"><?php echo $this->nm_new_label['prima_serv']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prima_serv"]) &&  $this->nmgp_cmp_readonly["prima_serv"] == "on") { 

 ?>
<input type="hidden" name="prima_serv" value="<?php echo $this->form_encode_input($prima_serv) . "\">" . $prima_serv . ""; ?>
<?php } else { ?>
<span id="id_read_on_prima_serv" class="sc-ui-readonly-prima_serv css_prima_serv_line" style="<?php echo $sStyleReadLab_prima_serv; ?>"><?php echo $this->form_format_readonly("prima_serv", $this->form_encode_input($this->prima_serv)); ?></span><span id="id_read_off_prima_serv" class="css_read_off_prima_serv<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prima_serv; ?>">
 <input class="sc-js-input scFormObjectOdd css_prima_serv_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_prima_serv" type=text name="prima_serv" value="<?php echo $this->form_encode_input($prima_serv) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 5, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['prima_serv']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['prima_serv']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['prima_serv']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['prima_serv']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prima_serv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prima_serv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cesantias']))
    {
        $this->nm_new_label['cesantias'] = "Cesantias (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cesantias = $this->cesantias;
   $sStyleHidden_cesantias = '';
   if (isset($this->nmgp_cmp_hidden['cesantias']) && $this->nmgp_cmp_hidden['cesantias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cesantias']);
       $sStyleHidden_cesantias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cesantias = 'display: none;';
   $sStyleReadInp_cesantias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cesantias']) && $this->nmgp_cmp_readonly['cesantias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cesantias']);
       $sStyleReadLab_cesantias = '';
       $sStyleReadInp_cesantias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cesantias']) && $this->nmgp_cmp_hidden['cesantias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cesantias" value="<?php echo $this->form_encode_input($cesantias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cesantias_line" id="hidden_field_data_cesantias" style="<?php echo $sStyleHidden_cesantias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cesantias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cesantias_label" style=""><span id="id_label_cesantias"><?php echo $this->nm_new_label['cesantias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cesantias"]) &&  $this->nmgp_cmp_readonly["cesantias"] == "on") { 

 ?>
<input type="hidden" name="cesantias" value="<?php echo $this->form_encode_input($cesantias) . "\">" . $cesantias . ""; ?>
<?php } else { ?>
<span id="id_read_on_cesantias" class="sc-ui-readonly-cesantias css_cesantias_line" style="<?php echo $sStyleReadLab_cesantias; ?>"><?php echo $this->form_format_readonly("cesantias", $this->form_encode_input($this->cesantias)); ?></span><span id="id_read_off_cesantias" class="css_read_off_cesantias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cesantias; ?>">
 <input class="sc-js-input scFormObjectOdd css_cesantias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cesantias" type=text name="cesantias" value="<?php echo $this->form_encode_input($cesantias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 5, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cesantias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cesantias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cesantias']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cesantias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cesantias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cesantias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['int_cesantias']))
    {
        $this->nm_new_label['int_cesantias'] = "Intereses sobre Cesantias (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $int_cesantias = $this->int_cesantias;
   $sStyleHidden_int_cesantias = '';
   if (isset($this->nmgp_cmp_hidden['int_cesantias']) && $this->nmgp_cmp_hidden['int_cesantias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['int_cesantias']);
       $sStyleHidden_int_cesantias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_int_cesantias = 'display: none;';
   $sStyleReadInp_int_cesantias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['int_cesantias']) && $this->nmgp_cmp_readonly['int_cesantias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['int_cesantias']);
       $sStyleReadLab_int_cesantias = '';
       $sStyleReadInp_int_cesantias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['int_cesantias']) && $this->nmgp_cmp_hidden['int_cesantias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="int_cesantias" value="<?php echo $this->form_encode_input($int_cesantias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_int_cesantias_line" id="hidden_field_data_int_cesantias" style="<?php echo $sStyleHidden_int_cesantias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_int_cesantias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_int_cesantias_label" style=""><span id="id_label_int_cesantias"><?php echo $this->nm_new_label['int_cesantias']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["int_cesantias"]) &&  $this->nmgp_cmp_readonly["int_cesantias"] == "on") { 

 ?>
<input type="hidden" name="int_cesantias" value="<?php echo $this->form_encode_input($int_cesantias) . "\">" . $int_cesantias . ""; ?>
<?php } else { ?>
<span id="id_read_on_int_cesantias" class="sc-ui-readonly-int_cesantias css_int_cesantias_line" style="<?php echo $sStyleReadLab_int_cesantias; ?>"><?php echo $this->form_format_readonly("int_cesantias", $this->form_encode_input($this->int_cesantias)); ?></span><span id="id_read_off_int_cesantias" class="css_read_off_int_cesantias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_int_cesantias; ?>">
 <input class="sc-js-input scFormObjectOdd css_int_cesantias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_int_cesantias" type=text name="int_cesantias" value="<?php echo $this->form_encode_input($int_cesantias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['int_cesantias']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['int_cesantias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['int_cesantias']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['int_cesantias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_int_cesantias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_int_cesantias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vaca']))
    {
        $this->nm_new_label['vaca'] = "Vacaciones (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vaca = $this->vaca;
   $sStyleHidden_vaca = '';
   if (isset($this->nmgp_cmp_hidden['vaca']) && $this->nmgp_cmp_hidden['vaca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vaca']);
       $sStyleHidden_vaca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vaca = 'display: none;';
   $sStyleReadInp_vaca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vaca']) && $this->nmgp_cmp_readonly['vaca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vaca']);
       $sStyleReadLab_vaca = '';
       $sStyleReadInp_vaca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vaca']) && $this->nmgp_cmp_hidden['vaca'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vaca" value="<?php echo $this->form_encode_input($vaca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vaca_line" id="hidden_field_data_vaca" style="<?php echo $sStyleHidden_vaca; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vaca_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vaca_label" style=""><span id="id_label_vaca"><?php echo $this->nm_new_label['vaca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vaca"]) &&  $this->nmgp_cmp_readonly["vaca"] == "on") { 

 ?>
<input type="hidden" name="vaca" value="<?php echo $this->form_encode_input($vaca) . "\">" . $vaca . ""; ?>
<?php } else { ?>
<span id="id_read_on_vaca" class="sc-ui-readonly-vaca css_vaca_line" style="<?php echo $sStyleReadLab_vaca; ?>"><?php echo $this->form_format_readonly("vaca", $this->form_encode_input($this->vaca)); ?></span><span id="id_read_off_vaca" class="css_read_off_vaca<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vaca; ?>">
 <input class="sc-js-input scFormObjectOdd css_vaca_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vaca" type=text name="vaca" value="<?php echo $this->form_encode_input($vaca) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vaca']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vaca']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vaca']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vaca']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vaca_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vaca_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_vaca_dumb = ('' == $sStyleHidden_vaca) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_vaca_dumb" style="<?php echo $sStyleHidden_vaca_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PARAFISCALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['caja_comp']))
    {
        $this->nm_new_label['caja_comp'] = "Caja Compensación (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caja_comp = $this->caja_comp;
   $sStyleHidden_caja_comp = '';
   if (isset($this->nmgp_cmp_hidden['caja_comp']) && $this->nmgp_cmp_hidden['caja_comp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caja_comp']);
       $sStyleHidden_caja_comp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caja_comp = 'display: none;';
   $sStyleReadInp_caja_comp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caja_comp']) && $this->nmgp_cmp_readonly['caja_comp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caja_comp']);
       $sStyleReadLab_caja_comp = '';
       $sStyleReadInp_caja_comp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caja_comp']) && $this->nmgp_cmp_hidden['caja_comp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="caja_comp" value="<?php echo $this->form_encode_input($caja_comp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_caja_comp_line" id="hidden_field_data_caja_comp" style="<?php echo $sStyleHidden_caja_comp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_caja_comp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_caja_comp_label" style=""><span id="id_label_caja_comp"><?php echo $this->nm_new_label['caja_comp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["caja_comp"]) &&  $this->nmgp_cmp_readonly["caja_comp"] == "on") { 

 ?>
<input type="hidden" name="caja_comp" value="<?php echo $this->form_encode_input($caja_comp) . "\">" . $caja_comp . ""; ?>
<?php } else { ?>
<span id="id_read_on_caja_comp" class="sc-ui-readonly-caja_comp css_caja_comp_line" style="<?php echo $sStyleReadLab_caja_comp; ?>"><?php echo $this->form_format_readonly("caja_comp", $this->form_encode_input($this->caja_comp)); ?></span><span id="id_read_off_caja_comp" class="css_read_off_caja_comp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_caja_comp; ?>">
 <input class="sc-js-input scFormObjectOdd css_caja_comp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_caja_comp" type=text name="caja_comp" value="<?php echo $this->form_encode_input($caja_comp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['caja_comp']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['caja_comp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['caja_comp']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['caja_comp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caja_comp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caja_comp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['icbf']))
    {
        $this->nm_new_label['icbf'] = "ICBF (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $icbf = $this->icbf;
   $sStyleHidden_icbf = '';
   if (isset($this->nmgp_cmp_hidden['icbf']) && $this->nmgp_cmp_hidden['icbf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['icbf']);
       $sStyleHidden_icbf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_icbf = 'display: none;';
   $sStyleReadInp_icbf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['icbf']) && $this->nmgp_cmp_readonly['icbf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['icbf']);
       $sStyleReadLab_icbf = '';
       $sStyleReadInp_icbf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['icbf']) && $this->nmgp_cmp_hidden['icbf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="icbf" value="<?php echo $this->form_encode_input($icbf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_icbf_line" id="hidden_field_data_icbf" style="<?php echo $sStyleHidden_icbf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_icbf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_icbf_label" style=""><span id="id_label_icbf"><?php echo $this->nm_new_label['icbf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["icbf"]) &&  $this->nmgp_cmp_readonly["icbf"] == "on") { 

 ?>
<input type="hidden" name="icbf" value="<?php echo $this->form_encode_input($icbf) . "\">" . $icbf . ""; ?>
<?php } else { ?>
<span id="id_read_on_icbf" class="sc-ui-readonly-icbf css_icbf_line" style="<?php echo $sStyleReadLab_icbf; ?>"><?php echo $this->form_format_readonly("icbf", $this->form_encode_input($this->icbf)); ?></span><span id="id_read_off_icbf" class="css_read_off_icbf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_icbf; ?>">
 <input class="sc-js-input scFormObjectOdd css_icbf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_icbf" type=text name="icbf" value="<?php echo $this->form_encode_input($icbf) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['icbf']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['icbf']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['icbf']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['icbf']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_icbf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_icbf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sena']))
    {
        $this->nm_new_label['sena'] = "Sena (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sena = $this->sena;
   $sStyleHidden_sena = '';
   if (isset($this->nmgp_cmp_hidden['sena']) && $this->nmgp_cmp_hidden['sena'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sena']);
       $sStyleHidden_sena = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sena = 'display: none;';
   $sStyleReadInp_sena = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sena']) && $this->nmgp_cmp_readonly['sena'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sena']);
       $sStyleReadLab_sena = '';
       $sStyleReadInp_sena = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sena']) && $this->nmgp_cmp_hidden['sena'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sena" value="<?php echo $this->form_encode_input($sena) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sena_line" id="hidden_field_data_sena" style="<?php echo $sStyleHidden_sena; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sena_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sena_label" style=""><span id="id_label_sena"><?php echo $this->nm_new_label['sena']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sena"]) &&  $this->nmgp_cmp_readonly["sena"] == "on") { 

 ?>
<input type="hidden" name="sena" value="<?php echo $this->form_encode_input($sena) . "\">" . $sena . ""; ?>
<?php } else { ?>
<span id="id_read_on_sena" class="sc-ui-readonly-sena css_sena_line" style="<?php echo $sStyleReadLab_sena; ?>"><?php echo $this->form_format_readonly("sena", $this->form_encode_input($this->sena)); ?></span><span id="id_read_off_sena" class="css_read_off_sena<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sena; ?>">
 <input class="sc-js-input scFormObjectOdd css_sena_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sena" type=text name="sena" value="<?php echo $this->form_encode_input($sena) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sena']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sena']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sena']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sena']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sena_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sena_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
