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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("GRUPOS"); } else { echo strip_tags("GRUPOS"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_categories/form_categories_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_categories_mob_sajax_js.php");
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
     if (F_name == "cod_interno")
     {
        $('input[name="cod_interno"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cod_interno"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cod_interno"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_categories_mob_jquery.php');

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

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5,#hidden_bloco_6").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  $(".scUiLabelWidthFix").css("width", "120px");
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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true,
    "hidden_bloco_6": true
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


  $(".sc-ui-autocomp-otros_imp_ventas", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "otros_imp_ventas" != sId ? sId.substr(16) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_otros_imp_ventas_onchange) { do_ajax_form_categories_mob_event_otros_imp_ventas_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_otros_imp_ventas",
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
    var sId = $(this).attr("id").substr(6), sRow = 'otros_imp_ventas' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'otros_imp_ventas' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_otros_imp_ventas", elem).on("focus", function() {
    $("#id_sc_field_otros_imp_ventas").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_otros_imp_ventas").trigger("blur");
  });

  $(".sc-ui-autocomp-otros_imp_ventas2", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "otros_imp_ventas2" != sId ? sId.substr(17) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_otros_imp_ventas2_onchange) { do_ajax_form_categories_mob_event_otros_imp_ventas2_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_otros_imp_ventas2",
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
    var sId = $(this).attr("id").substr(6), sRow = 'otros_imp_ventas2' != sId ? sId.substr(17) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'otros_imp_ventas2' != sId ? sId.substr(17) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_otros_imp_ventas2", elem).on("focus", function() {
    $("#id_sc_field_otros_imp_ventas2").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_otros_imp_ventas2").trigger("blur");
  });

  $(".sc-ui-autocomp-otros_imp_dev2", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "otros_imp_dev2" != sId ? sId.substr(14) : "";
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
   minimumInputLength: 3,
   language: {
    inputTooShort: function() {
     return "<?php echo sprintf($this->Ini->Nm_lang['lang_autocomp_tooshort'], 3) ?>";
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
    url: "form_categories_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_otros_imp_dev2",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "otros_imp_dev2" != sId ? sId.substr(14) : "";
   sc_form_categories_mob_otros_imp_dev2_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-imp_consumo_compra", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "imp_consumo_compra" != sId ? sId.substr(18) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_imp_consumo_compra_onchange) { do_ajax_form_categories_mob_event_imp_consumo_compra_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_imp_consumo_compra",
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
    var sId = $(this).attr("id").substr(6), sRow = 'imp_consumo_compra' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'imp_consumo_compra' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_imp_consumo_compra", elem).on("focus", function() {
    $("#id_sc_field_imp_consumo_compra").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_imp_consumo_compra").trigger("blur");
  });

  $(".sc-ui-autocomp-imp_consumo_devcompra", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "imp_consumo_devcompra" != sId ? sId.substr(21) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_imp_consumo_devcompra_onchange) { do_ajax_form_categories_mob_event_imp_consumo_devcompra_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_imp_consumo_devcompra",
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
    var sId = $(this).attr("id").substr(6), sRow = 'imp_consumo_devcompra' != sId ? sId.substr(21) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'imp_consumo_devcompra' != sId ? sId.substr(21) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_imp_consumo_devcompra", elem).on("focus", function() {
    $("#id_sc_field_imp_consumo_devcompra").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_imp_consumo_devcompra").trigger("blur");
  });

  $(".sc-ui-autocomp-sob_tasa_compra", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "sob_tasa_compra" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_sob_tasa_compra_onchange) { do_ajax_form_categories_mob_event_sob_tasa_compra_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_sob_tasa_compra",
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
    var sId = $(this).attr("id").substr(6), sRow = 'sob_tasa_compra' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'sob_tasa_compra' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_sob_tasa_compra", elem).on("focus", function() {
    $("#id_sc_field_sob_tasa_compra").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_sob_tasa_compra").trigger("blur");
  });

  $(".sc-ui-autocomp-sob_tasa_devcompra", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "sob_tasa_devcompra" != sId ? sId.substr(18) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_categories_mob_event_sob_tasa_devcompra_onchange) { do_ajax_form_categories_mob_event_sob_tasa_devcompra_onchange(sRow); }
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
   minLength: 3,
   source: function (request, response) {
    $.ajax({
     url: "form_categories_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_sob_tasa_devcompra",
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
    var sId = $(this).attr("id").substr(6), sRow = 'sob_tasa_devcompra' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'sob_tasa_devcompra' != sId ? sId.substr(18) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_sob_tasa_devcompra", elem).on("focus", function() {
    $("#id_sc_field_sob_tasa_devcompra").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_sob_tasa_devcompra").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_categories']['error_buffer']) && '' != $_SESSION['scriptcase']['form_categories']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_categories']['error_buffer'];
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
 include_once("form_categories_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               action="form_categories_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['insert_validation']; ?>">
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
<input type="hidden" name="idgrupo" value="<?php  echo $this->form_encode_input($this->idgrupo) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_categories_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_categories_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "GRUPOS"; } else { echo "GRUPOS"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <?php echo date($this->dateDefaultFormat()); ?> &nbsp;&nbsp;</span></td>
         <td width="3px" class="scFormHeader"></td>
       </tr>
     </table>
 </TD>
</TR>
<TR align="center" >
  <TD height="5px" class="scFormHeader"></TD>
  <TD height="1px" class="scFormHeader"></TD>
  <TD height="1px" class="scFormHeader"></TD>
</TR>
</TABLE></td></tr>
<?php
  }
?>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-16", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-19", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcopy", "scBtnFn_sys_format_copy()", "scBtnFn_sys_format_copy()", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + C)", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_categories_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_categories_mob_form0' => array(
            'title' => "INFORMACION BASICA",
            'class' => $nmgp_num_form == "form_categories_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_categories_mob_form1' => array(
            'title' => "CTAS. CONTABLES COMPRAS /VENTAS",
            'class' => $nmgp_num_form == "form_categories_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_categories_mob_form2' => array(
            'title' => "CTAS. CONTABLES DEVOLUCIONES",
            'class' => $nmgp_num_form == "form_categories_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_categories_mob_form3' => array(
            'title' => "CTA. CONTABLE CONSUMO OBRA / ALMACEN",
            'class' => $nmgp_num_form == "form_categories_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACION BASICA' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_categories_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('CTAS. CONTABLES COMPRAS /VENTAS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_categories_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('CTAS. CONTABLES DEVOLUCIONES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_categories_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('CTA. CONTABLE CONSUMO OBRA / ALMACEN' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_categories_mob_form3']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_categories_mob_form0"]['class'];
?>
   <li id="id_form_categories_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_categories_mob_form0')">
     INFORMACION BASICA
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_categories_mob_form1"]['class'];
?>
   <li id="id_form_categories_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_categories_mob_form1')">
     CTAS. CONTABLES COMPRAS /VENTAS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_categories_mob_form2"]['class'];
?>
   <li id="id_form_categories_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_categories_mob_form2')">
     CTAS. CONTABLES DEVOLUCIONES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_categories_mob_form3"]['class'];
?>
   <li id="id_form_categories_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_categories_mob_form3')">
     CTA. CONTABLE CONSUMO OBRA / ALMACEN
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_categories_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['linea_negocio']))
   {
       $this->nm_new_label['linea_negocio'] = "Línea de negocio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $linea_negocio = $this->linea_negocio;
   $sStyleHidden_linea_negocio = '';
   if (isset($this->nmgp_cmp_hidden['linea_negocio']) && $this->nmgp_cmp_hidden['linea_negocio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['linea_negocio']);
       $sStyleHidden_linea_negocio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_linea_negocio = 'display: none;';
   $sStyleReadInp_linea_negocio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['linea_negocio']) && $this->nmgp_cmp_readonly['linea_negocio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['linea_negocio']);
       $sStyleReadLab_linea_negocio = '';
       $sStyleReadInp_linea_negocio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['linea_negocio']) && $this->nmgp_cmp_hidden['linea_negocio'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="linea_negocio" value="<?php echo $this->form_encode_input($this->linea_negocio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_linea_negocio_line" id="hidden_field_data_linea_negocio" style="<?php echo $sStyleHidden_linea_negocio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_linea_negocio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_linea_negocio_label" style=""><span id="id_label_linea_negocio"><?php echo $this->nm_new_label['linea_negocio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['linea_negocio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['linea_negocio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["linea_negocio"]) &&  $this->nmgp_cmp_readonly["linea_negocio"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'][] = $rs->fields[0];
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
   $linea_negocio_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->linea_negocio_1))
          {
              foreach ($this->linea_negocio_1 as $tmp_linea_negocio)
              {
                  if (trim($tmp_linea_negocio) === trim($cadaselect[1])) { $linea_negocio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->linea_negocio) === trim($cadaselect[1])) { $linea_negocio_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="linea_negocio" value="<?php echo $this->form_encode_input($linea_negocio) . "\">" . $linea_negocio_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_linea_negocio();
   $x = 0 ; 
   $linea_negocio_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->linea_negocio_1))
          {
              foreach ($this->linea_negocio_1 as $tmp_linea_negocio)
              {
                  if (trim($tmp_linea_negocio) === trim($cadaselect[1])) { $linea_negocio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->linea_negocio) === trim($cadaselect[1])) { $linea_negocio_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($linea_negocio_look))
          {
              $linea_negocio_look = $this->linea_negocio;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_linea_negocio\" class=\"css_linea_negocio_line\" style=\"" .  $sStyleReadLab_linea_negocio . "\">" . $this->form_format_readonly("linea_negocio", $this->form_encode_input($linea_negocio_look)) . "</span><span id=\"id_read_off_linea_negocio\" class=\"css_read_off_linea_negocio" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_linea_negocio . "\">";
   echo " <span id=\"idAjaxSelect_linea_negocio\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_linea_negocio_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_linea_negocio\" name=\"linea_negocio\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_linea_negocio'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->linea_negocio) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->linea_negocio)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_linea_negocio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_linea_negocio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo_tipo']))
   {
       $this->nm_new_label['grupo_tipo'] = "Tipo de artículos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $grupo_tipo = $this->grupo_tipo;
   $sStyleHidden_grupo_tipo = '';
   if (isset($this->nmgp_cmp_hidden['grupo_tipo']) && $this->nmgp_cmp_hidden['grupo_tipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['grupo_tipo']);
       $sStyleHidden_grupo_tipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_grupo_tipo = 'display: none;';
   $sStyleReadInp_grupo_tipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['grupo_tipo']) && $this->nmgp_cmp_readonly['grupo_tipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['grupo_tipo']);
       $sStyleReadLab_grupo_tipo = '';
       $sStyleReadInp_grupo_tipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['grupo_tipo']) && $this->nmgp_cmp_hidden['grupo_tipo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo_tipo" value="<?php echo $this->form_encode_input($this->grupo_tipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_grupo_tipo_line" id="hidden_field_data_grupo_tipo" style="<?php echo $sStyleHidden_grupo_tipo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_grupo_tipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_grupo_tipo_label" style=""><span id="id_label_grupo_tipo"><?php echo $this->nm_new_label['grupo_tipo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['grupo_tipo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['grupo_tipo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_tipo"]) &&  $this->nmgp_cmp_readonly["grupo_tipo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM tipo_articulo  ORDER BY descripcion";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'][] = $rs->fields[0];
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
   $grupo_tipo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_tipo_1))
          {
              foreach ($this->grupo_tipo_1 as $tmp_grupo_tipo)
              {
                  if (trim($tmp_grupo_tipo) === trim($cadaselect[1])) { $grupo_tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_tipo) === trim($cadaselect[1])) { $grupo_tipo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo_tipo" value="<?php echo $this->form_encode_input($grupo_tipo) . "\">" . $grupo_tipo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo_tipo();
   $x = 0 ; 
   $grupo_tipo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_tipo_1))
          {
              foreach ($this->grupo_tipo_1 as $tmp_grupo_tipo)
              {
                  if (trim($tmp_grupo_tipo) === trim($cadaselect[1])) { $grupo_tipo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_tipo) === trim($cadaselect[1])) { $grupo_tipo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_tipo_look))
          {
              $grupo_tipo_look = $this->grupo_tipo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo_tipo\" class=\"css_grupo_tipo_line\" style=\"" .  $sStyleReadLab_grupo_tipo . "\">" . $this->form_format_readonly("grupo_tipo", $this->form_encode_input($grupo_tipo_look)) . "</span><span id=\"id_read_off_grupo_tipo\" class=\"css_read_off_grupo_tipo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo_tipo . "\">";
   echo " <span id=\"idAjaxSelect_grupo_tipo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_tipo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo_tipo\" name=\"grupo_tipo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_grupo_tipo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->grupo_tipo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->grupo_tipo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_grupo_tipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_grupo_tipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre']))
    {
        $this->nm_new_label['nombre'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre = $this->nombre;
   $sStyleHidden_nombre = '';
   if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre']);
       $sStyleHidden_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre = 'display: none;';
   $sStyleReadInp_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre']) && $this->nmgp_cmp_readonly['nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre']);
       $sStyleReadLab_nombre = '';
       $sStyleReadInp_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['nombre']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['nombre'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre"]) &&  $this->nmgp_cmp_readonly["nombre"] == "on") { 

 ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">" . $nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre" class="sc-ui-readonly-nombre css_nombre_line" style="<?php echo $sStyleReadLab_nombre; ?>"><?php echo $this->form_format_readonly("nombre", $this->form_encode_input($this->nombre)); ?></span><span id="id_read_off_nombre" class="css_read_off_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre" type=text name="nombre" value="<?php echo $this->form_encode_input($nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_interno']))
    {
        $this->nm_new_label['cod_interno'] = "Cod.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_interno = $this->cod_interno;
   $sStyleHidden_cod_interno = '';
   if (isset($this->nmgp_cmp_hidden['cod_interno']) && $this->nmgp_cmp_hidden['cod_interno'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_interno']);
       $sStyleHidden_cod_interno = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_interno = 'display: none;';
   $sStyleReadInp_cod_interno = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_interno']) && $this->nmgp_cmp_readonly['cod_interno'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_interno']);
       $sStyleReadLab_cod_interno = '';
       $sStyleReadInp_cod_interno = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_interno']) && $this->nmgp_cmp_hidden['cod_interno'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_interno" value="<?php echo $this->form_encode_input($cod_interno) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_interno_line" id="hidden_field_data_cod_interno" style="<?php echo $sStyleHidden_cod_interno; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_interno_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_interno_label" style=""><span id="id_label_cod_interno"><?php echo $this->nm_new_label['cod_interno']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_interno"]) &&  $this->nmgp_cmp_readonly["cod_interno"] == "on") { 

 ?>
<input type="hidden" name="cod_interno" value="<?php echo $this->form_encode_input($cod_interno) . "\">" . $cod_interno . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_interno" class="sc-ui-readonly-cod_interno css_cod_interno_line" style="<?php echo $sStyleReadLab_cod_interno; ?>"><?php echo $this->form_format_readonly("cod_interno", $this->form_encode_input($this->cod_interno)); ?></span><span id="id_read_off_cod_interno" class="css_read_off_cod_interno<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_interno; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_interno_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cod_interno" type=text name="cod_interno" value="<?php echo $this->form_encode_input($cod_interno) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=4"; } ?> maxlength=4 alt="{datatype: 'text', maxLength: 4, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_interno_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_interno_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['control_inv']))
    {
        $this->nm_new_label['control_inv'] = "¿Maneja control de inventario?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_inv = $this->control_inv;
   $sStyleHidden_control_inv = '';
   if (isset($this->nmgp_cmp_hidden['control_inv']) && $this->nmgp_cmp_hidden['control_inv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_inv']);
       $sStyleHidden_control_inv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_inv = 'display: none;';
   $sStyleReadInp_control_inv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_inv']) && $this->nmgp_cmp_readonly['control_inv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_inv']);
       $sStyleReadLab_control_inv = '';
       $sStyleReadInp_control_inv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_inv']) && $this->nmgp_cmp_hidden['control_inv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="control_inv" value="<?php echo $this->form_encode_input($control_inv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_control_inv_line" id="hidden_field_data_control_inv" style="<?php echo $sStyleHidden_control_inv; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_inv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_inv_label" style=""><span id="id_label_control_inv"><?php echo $this->nm_new_label['control_inv']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['control_inv']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['control_inv'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_inv"]) &&  $this->nmgp_cmp_readonly["control_inv"] == "on") { 

 if ("0" == $this->control_inv) { $control_inv_look = "SI";} 
 if ("1" == $this->control_inv) { $control_inv_look = "NO";} 
?>
<input type="hidden" name="control_inv" value="<?php echo $this->form_encode_input($control_inv) . "\">" . $control_inv_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->control_inv) { $control_inv_look = "SI";} 
 if ("1" == $this->control_inv) { $control_inv_look = "NO";} 
?>
<span id="id_read_on_control_inv"  class="css_control_inv_line" style="<?php echo $sStyleReadLab_control_inv; ?>"><?php echo $this->form_format_readonly("control_inv", $this->form_encode_input($control_inv_look)); ?></span><span id="id_read_off_control_inv" class="css_read_off_control_inv css_control_inv_line" style="<?php echo $sStyleReadInp_control_inv; ?>"><div id="idAjaxRadio_control_inv" style="display: inline-block"  class="css_control_inv_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_control_inv_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-control_inv" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-control_inv sc-ui-radio-control_inv sc-js-input" type=radio name="control_inv" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_control_inv'][] = '0'; ?>
<?php  if ("0" == $this->control_inv)  { echo " checked" ;} ?><?php  if (empty($this->control_inv)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_control_inv_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-control_inv" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-control_inv sc-ui-radio-control_inv sc-js-input" type=radio name="control_inv" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_control_inv'][] = '1'; ?>
<?php  if ("1" == $this->control_inv)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_inv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_inv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['manejo_contol_inv']))
   {
       $this->nm_new_label['manejo_contol_inv'] = "Control de existencias por:";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $manejo_contol_inv = $this->manejo_contol_inv;
   $sStyleHidden_manejo_contol_inv = '';
   if (isset($this->nmgp_cmp_hidden['manejo_contol_inv']) && $this->nmgp_cmp_hidden['manejo_contol_inv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['manejo_contol_inv']);
       $sStyleHidden_manejo_contol_inv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_manejo_contol_inv = 'display: none;';
   $sStyleReadInp_manejo_contol_inv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['manejo_contol_inv']) && $this->nmgp_cmp_readonly['manejo_contol_inv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['manejo_contol_inv']);
       $sStyleReadLab_manejo_contol_inv = '';
       $sStyleReadInp_manejo_contol_inv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['manejo_contol_inv']) && $this->nmgp_cmp_hidden['manejo_contol_inv'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="manejo_contol_inv" value="<?php echo $this->form_encode_input($this->manejo_contol_inv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_manejo_contol_inv_line" id="hidden_field_data_manejo_contol_inv" style="<?php echo $sStyleHidden_manejo_contol_inv; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_manejo_contol_inv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_manejo_contol_inv_label" style=""><span id="id_label_manejo_contol_inv"><?php echo $this->nm_new_label['manejo_contol_inv']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['manejo_contol_inv']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['php_cmp_required']['manejo_contol_inv'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["manejo_contol_inv"]) &&  $this->nmgp_cmp_readonly["manejo_contol_inv"] == "on") { 

$manejo_contol_inv_look = "";
 if ($this->manejo_contol_inv == "1") { $manejo_contol_inv_look .= "Cantidad" ;} 
 if ($this->manejo_contol_inv == "2") { $manejo_contol_inv_look .= "Lote/ Serie No." ;} 
 if ($this->manejo_contol_inv == "3") { $manejo_contol_inv_look .= "No requiere control" ;} 
 if (empty($manejo_contol_inv_look)) { $manejo_contol_inv_look = $this->manejo_contol_inv; }
?>
<input type="hidden" name="manejo_contol_inv" value="<?php echo $this->form_encode_input($manejo_contol_inv) . "\">" . $manejo_contol_inv_look . ""; ?>
<?php } else { ?>
<?php

$manejo_contol_inv_look = "";
 if ($this->manejo_contol_inv == "1") { $manejo_contol_inv_look .= "Cantidad" ;} 
 if ($this->manejo_contol_inv == "2") { $manejo_contol_inv_look .= "Lote/ Serie No." ;} 
 if ($this->manejo_contol_inv == "3") { $manejo_contol_inv_look .= "No requiere control" ;} 
 if (empty($manejo_contol_inv_look)) { $manejo_contol_inv_look = $this->manejo_contol_inv; }
?>
<span id="id_read_on_manejo_contol_inv" class="css_manejo_contol_inv_line"  style="<?php echo $sStyleReadLab_manejo_contol_inv; ?>"><?php echo $this->form_format_readonly("manejo_contol_inv", $this->form_encode_input($manejo_contol_inv_look)); ?></span><span id="id_read_off_manejo_contol_inv" class="css_read_off_manejo_contol_inv<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_manejo_contol_inv; ?>">
 <span id="idAjaxSelect_manejo_contol_inv" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_manejo_contol_inv_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_manejo_contol_inv" name="manejo_contol_inv" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_manejo_contol_inv'][] = ''; ?>
 <option value="">Elija un opción</option>
 <option  value="1" <?php  if ($this->manejo_contol_inv == "1") { echo " selected" ;} ?>>Cantidad</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_manejo_contol_inv'][] = '1'; ?>
 <option  value="2" <?php  if ($this->manejo_contol_inv == "2") { echo " selected" ;} ?>>Lote/ Serie No.</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_manejo_contol_inv'][] = '2'; ?>
 <option  value="3" <?php  if ($this->manejo_contol_inv == "3") { echo " selected" ;} ?>>No requiere control</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_manejo_contol_inv'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_manejo_contol_inv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_manejo_contol_inv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['impuesto_bolsa']))
    {
        $this->nm_new_label['impuesto_bolsa'] = "¿Con impuesto de bolsa?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impuesto_bolsa = $this->impuesto_bolsa;
   $sStyleHidden_impuesto_bolsa = '';
   if (isset($this->nmgp_cmp_hidden['impuesto_bolsa']) && $this->nmgp_cmp_hidden['impuesto_bolsa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impuesto_bolsa']);
       $sStyleHidden_impuesto_bolsa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impuesto_bolsa = 'display: none;';
   $sStyleReadInp_impuesto_bolsa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impuesto_bolsa']) && $this->nmgp_cmp_readonly['impuesto_bolsa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impuesto_bolsa']);
       $sStyleReadLab_impuesto_bolsa = '';
       $sStyleReadInp_impuesto_bolsa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impuesto_bolsa']) && $this->nmgp_cmp_hidden['impuesto_bolsa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impuesto_bolsa" value="<?php echo $this->form_encode_input($impuesto_bolsa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_impuesto_bolsa_line" id="hidden_field_data_impuesto_bolsa" style="<?php echo $sStyleHidden_impuesto_bolsa; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuesto_bolsa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuesto_bolsa_label" style=""><span id="id_label_impuesto_bolsa"><?php echo $this->nm_new_label['impuesto_bolsa']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Opción:<br />
SI:Grupo para artículos que representan el impuesto a la bolsa. <br />
<br />
<br />
 </td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Opción:<br />
SI:Grupo para artículos que representan el impuesto a la bolsa. <br />
<br />
<br />
 </td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuesto_bolsa"]) &&  $this->nmgp_cmp_readonly["impuesto_bolsa"] == "on") { 

 if ("1" == $this->impuesto_bolsa) { $impuesto_bolsa_look = "SI";} 
 if ("0" == $this->impuesto_bolsa) { $impuesto_bolsa_look = "NO";} 
?>
<input type="hidden" name="impuesto_bolsa" value="<?php echo $this->form_encode_input($impuesto_bolsa) . "\">" . $impuesto_bolsa_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->impuesto_bolsa) { $impuesto_bolsa_look = "SI";} 
 if ("0" == $this->impuesto_bolsa) { $impuesto_bolsa_look = "NO";} 
?>
<span id="id_read_on_impuesto_bolsa"  class="css_impuesto_bolsa_line" style="<?php echo $sStyleReadLab_impuesto_bolsa; ?>"><?php echo $this->form_format_readonly("impuesto_bolsa", $this->form_encode_input($impuesto_bolsa_look)); ?></span><span id="id_read_off_impuesto_bolsa" class="css_read_off_impuesto_bolsa css_impuesto_bolsa_line" style="<?php echo $sStyleReadInp_impuesto_bolsa; ?>"><div id="idAjaxRadio_impuesto_bolsa" style="display: inline-block"  class="css_impuesto_bolsa_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuesto_bolsa_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-impuesto_bolsa" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impuesto_bolsa sc-ui-radio-impuesto_bolsa sc-js-input" type=radio name="impuesto_bolsa" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuesto_bolsa'][] = '1'; ?>
<?php  if ("1" == $this->impuesto_bolsa)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuesto_bolsa_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-impuesto_bolsa" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impuesto_bolsa sc-ui-radio-impuesto_bolsa sc-js-input" type=radio name="impuesto_bolsa" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuesto_bolsa'][] = '0'; ?>
<?php  if ("0" == $this->impuesto_bolsa)  { echo " checked" ;} ?><?php  if (empty($this->impuesto_bolsa)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuesto_bolsa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuesto_bolsa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['excluido']))
    {
        $this->nm_new_label['excluido'] = "Excluido De Impuestos?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $excluido = $this->excluido;
   $sStyleHidden_excluido = '';
   if (isset($this->nmgp_cmp_hidden['excluido']) && $this->nmgp_cmp_hidden['excluido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['excluido']);
       $sStyleHidden_excluido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_excluido = 'display: none;';
   $sStyleReadInp_excluido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['excluido']) && $this->nmgp_cmp_readonly['excluido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['excluido']);
       $sStyleReadLab_excluido = '';
       $sStyleReadInp_excluido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['excluido']) && $this->nmgp_cmp_hidden['excluido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="excluido" value="<?php echo $this->form_encode_input($excluido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_excluido_line" id="hidden_field_data_excluido" style="<?php echo $sStyleHidden_excluido; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_excluido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_excluido_label" style=""><span id="id_label_excluido"><?php echo $this->nm_new_label['excluido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["excluido"]) &&  $this->nmgp_cmp_readonly["excluido"] == "on") { 

 if ("1" == $this->excluido) { $excluido_look = "SI";} 
 if ("0" == $this->excluido) { $excluido_look = "NO";} 
?>
<input type="hidden" name="excluido" value="<?php echo $this->form_encode_input($excluido) . "\">" . $excluido_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->excluido) { $excluido_look = "SI";} 
 if ("0" == $this->excluido) { $excluido_look = "NO";} 
?>
<span id="id_read_on_excluido"  class="css_excluido_line" style="<?php echo $sStyleReadLab_excluido; ?>"><?php echo $this->form_format_readonly("excluido", $this->form_encode_input($excluido_look)); ?></span><span id="id_read_off_excluido" class="css_read_off_excluido css_excluido_line" style="<?php echo $sStyleReadInp_excluido; ?>"><div id="idAjaxRadio_excluido" style="display: inline-block"  class="css_excluido_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_excluido_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-excluido" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-excluido sc-ui-radio-excluido sc-js-input" type=radio name="excluido" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_excluido'][] = '1'; ?>
<?php  if ("1" == $this->excluido)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_excluido_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-excluido" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-excluido sc-ui-radio-excluido sc-js-input" type=radio name="excluido" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_excluido'][] = '0'; ?>
<?php  if ("0" == $this->excluido)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_excluido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_excluido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ocultar_venta']))
   {
       $this->nm_new_label['ocultar_venta'] = "Ocultar En Venta?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ocultar_venta = $this->ocultar_venta;
   $sStyleHidden_ocultar_venta = '';
   if (isset($this->nmgp_cmp_hidden['ocultar_venta']) && $this->nmgp_cmp_hidden['ocultar_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ocultar_venta']);
       $sStyleHidden_ocultar_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ocultar_venta = 'display: none;';
   $sStyleReadInp_ocultar_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ocultar_venta']) && $this->nmgp_cmp_readonly['ocultar_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ocultar_venta']);
       $sStyleReadLab_ocultar_venta = '';
       $sStyleReadInp_ocultar_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ocultar_venta']) && $this->nmgp_cmp_hidden['ocultar_venta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ocultar_venta" value="<?php echo $this->form_encode_input($this->ocultar_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->ocultar_venta_1 = explode(";", trim($this->ocultar_venta));
  } 
  else
  {
      if (empty($this->ocultar_venta))
      {
          $this->ocultar_venta_1= array(); 
      } 
      else
      {
          $this->ocultar_venta_1= $this->ocultar_venta; 
          $this->ocultar_venta= ""; 
          foreach ($this->ocultar_venta_1 as $cada_ocultar_venta)
          {
             if (!empty($ocultar_venta))
             {
                 $this->ocultar_venta.= ";"; 
             } 
             $this->ocultar_venta.= $cada_ocultar_venta; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_ocultar_venta_line" id="hidden_field_data_ocultar_venta" style="<?php echo $sStyleHidden_ocultar_venta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ocultar_venta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ocultar_venta_label" style=""><span id="id_label_ocultar_venta"><?php echo $this->nm_new_label['ocultar_venta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ocultar_venta"]) &&  $this->nmgp_cmp_readonly["ocultar_venta"] == "on") { 

$ocultar_venta_look = "";
 if (in_array("1", $this->ocultar_venta_1))  { $ocultar_venta_look .= "<br />";} 
?>
<input type="hidden" name="ocultar_venta" value="<?php echo $this->form_encode_input($ocultar_venta) . "\">" . $ocultar_venta_look . ""; ?>
<?php } else { ?>

<?php

$ocultar_venta_look = "";
 if (in_array("1", $this->ocultar_venta_1))  { $ocultar_venta_look .= "<br />";} 
?>
<span id="id_read_on_ocultar_venta" class="css_ocultar_venta_line" style="<?php echo $sStyleReadLab_ocultar_venta; ?>"><?php echo $this->form_format_readonly("ocultar_venta", $this->form_encode_input($ocultar_venta_look)); ?></span><span id="id_read_off_ocultar_venta" class="css_read_off_ocultar_venta css_ocultar_venta_line" style="<?php echo $sStyleReadInp_ocultar_venta; ?>"><?php echo "<div id=\"idAjaxCheckbox_ocultar_venta\" style=\"display: inline-block\" class=\"css_ocultar_venta_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ocultar_venta_line"><?php $tempOptionId = "id-opt-ocultar_venta" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-ocultar_venta sc-ui-checkbox-ocultar_venta sc-js-input" name="ocultar_venta[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_ocultar_venta'][] = '1'; ?>
<?php  if (in_array("1", $this->ocultar_venta_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ocultar_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ocultar_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['g_gastos']))
   {
       $this->nm_new_label['g_gastos'] = "Grupo de Gastos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $g_gastos = $this->g_gastos;
   $sStyleHidden_g_gastos = '';
   if (isset($this->nmgp_cmp_hidden['g_gastos']) && $this->nmgp_cmp_hidden['g_gastos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['g_gastos']);
       $sStyleHidden_g_gastos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_g_gastos = 'display: none;';
   $sStyleReadInp_g_gastos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['g_gastos']) && $this->nmgp_cmp_readonly['g_gastos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['g_gastos']);
       $sStyleReadLab_g_gastos = '';
       $sStyleReadInp_g_gastos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['g_gastos']) && $this->nmgp_cmp_hidden['g_gastos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="g_gastos" value="<?php echo $this->form_encode_input($this->g_gastos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->g_gastos_1 = explode(";", trim($this->g_gastos));
  } 
  else
  {
      if (empty($this->g_gastos))
      {
          $this->g_gastos_1= array(); 
      } 
      else
      {
          $this->g_gastos_1= $this->g_gastos; 
          $this->g_gastos= ""; 
          foreach ($this->g_gastos_1 as $cada_g_gastos)
          {
             if (!empty($g_gastos))
             {
                 $this->g_gastos.= ";"; 
             } 
             $this->g_gastos.= $cada_g_gastos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_g_gastos_line" id="hidden_field_data_g_gastos" style="<?php echo $sStyleHidden_g_gastos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_g_gastos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_g_gastos_label" style=""><span id="id_label_g_gastos"><?php echo $this->nm_new_label['g_gastos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["g_gastos"]) &&  $this->nmgp_cmp_readonly["g_gastos"] == "on") { 

$g_gastos_look = "";
 if (in_array("1", $this->g_gastos_1))  { $g_gastos_look .= "SI<br />";} 
?>
<input type="hidden" name="g_gastos" value="<?php echo $this->form_encode_input($g_gastos) . "\">" . $g_gastos_look . ""; ?>
<?php } else { ?>

<?php

$g_gastos_look = "";
 if (in_array("1", $this->g_gastos_1))  { $g_gastos_look .= "SI<br />";} 
?>
<span id="id_read_on_g_gastos" class="css_g_gastos_line" style="<?php echo $sStyleReadLab_g_gastos; ?>"><?php echo $this->form_format_readonly("g_gastos", $this->form_encode_input($g_gastos_look)); ?></span><span id="id_read_off_g_gastos" class="css_read_off_g_gastos css_g_gastos_line" style="<?php echo $sStyleReadInp_g_gastos; ?>"><?php echo "<div id=\"idAjaxCheckbox_g_gastos\" style=\"display: inline-block\" class=\"css_g_gastos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_g_gastos_line"><?php $tempOptionId = "id-opt-g_gastos" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-g_gastos sc-ui-checkbox-g_gastos sc-js-input" name="g_gastos[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_g_gastos'][] = '1'; ?>
<?php  if (in_array("1", $this->g_gastos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('g_gastos')", "nm_mostra_mens('g_gastos')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_g_gastos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_g_gastos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_g_gastos_dumb = ('' == $sStyleHidden_g_gastos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_g_gastos_dumb" style="<?php echo $sStyleHidden_g_gastos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descripcion']))
    {
        $this->nm_new_label['descripcion'] = "Observación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descripcion = $this->descripcion;
   $sStyleHidden_descripcion = '';
   if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descripcion']);
       $sStyleHidden_descripcion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descripcion = 'display: none;';
   $sStyleReadInp_descripcion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descripcion']) && $this->nmgp_cmp_readonly['descripcion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descripcion']);
       $sStyleReadLab_descripcion = '';
       $sStyleReadInp_descripcion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descripcion']) && $this->nmgp_cmp_hidden['descripcion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descripcion" value="<?php echo $this->form_encode_input($descripcion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descripcion_line" id="hidden_field_data_descripcion" style="<?php echo $sStyleHidden_descripcion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descripcion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descripcion_label" style=""><span id="id_label_descripcion"><?php echo $this->nm_new_label['descripcion']; ?></span></span><br>
<?php
$descripcion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($descripcion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descripcion"]) &&  $this->nmgp_cmp_readonly["descripcion"] == "on") { 

 ?>
<input type="hidden" name="descripcion" value="<?php echo $this->form_encode_input($descripcion) . "\">" . $descripcion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_descripcion" class="sc-ui-readonly-descripcion css_descripcion_line" style="<?php echo $sStyleReadLab_descripcion; ?>"><?php echo $this->form_format_readonly("descripcion", $this->form_encode_input($descripcion_val)); ?></span><span id="id_read_off_descripcion" class="css_read_off_descripcion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_descripcion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_descripcion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="descripcion" id="id_sc_field_descripcion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $descripcion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descripcion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descripcion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
