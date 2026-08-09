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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Nueva caja"); } else { echo strip_tags("Modificar caja"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_ptv/form_ptv_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_ptv_mob_sajax_js.php");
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
 function nm_marca_check(check_obj, tem_seq)
 {
    seq = 0;
    len_check = document.F1.elements.length;
    if (document.F1.elements[check_obj + "[]"])
    {
        tem_seq = "N";
    }
    else if (document.F1.elements[check_obj + "[0]"])
    {
        tem_seq = "S";
    }
    for (i = 0; i < len_check; i++)
    {
        tst_obj = check_obj + "[]";
        if (tem_seq == "S")
        {
            tst_obj = check_obj + "[" + seq + "]";
        }
        if (document.F1.elements[i].name == tst_obj)
        {
            document.F1.elements[i].checked = true;
            var lcsObjects = $('input[name="' + tst_obj + '"]').parent().find(".lcs_switch");
            if (lcsObjects.length) {
                lcsObjects.lcs_on();
            }
            seq++;
        }
    }
 }
 function nm_limpa_check(check_obj, tem_seq)
 {
    seq = 0;
    len_check = document.F1.elements.length;
    if (document.F1.elements[check_obj + "[]"])
    {
        tem_seq = "N";
    }
    else if (document.F1.elements[check_obj + "[0]"])
    {
        tem_seq = "S";
    }
    for (i = 0; i < len_check; i++)
    {
        tst_obj = check_obj + "[]";
        if (tem_seq == "S")
        {
            tst_obj = check_obj + "[" + seq + "]";
        }
        if (document.F1.elements[i].name == tst_obj)
        {
            document.F1.elements[i].checked = false;
            var lcsObjects = $('input[name="' + tst_obj + '"]').parent().find(".lcs_switch");
            if (lcsObjects.length) {
                lcsObjects.lcs_off();
            }
            seq++;
        }
    }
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
     if (F_name == "sigla")
     {
        $('input[name="sigla"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="sigla"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="sigla"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_ptv_mob_jquery.php');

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


  $(".sc-ui-autocomp-t_sobrante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "t_sobrante" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_t_sobrante_onchange) { do_ajax_form_ptv_mob_event_t_sobrante_onchange(sRow); }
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
   source: function (request, response) {
    $.ajax({
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_t_sobrante",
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
    var sId = $(this).attr("id").substr(6), sRow = 't_sobrante' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 't_sobrante' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_t_sobrante", elem).on("focus", function() {
    $("#id_sc_field_t_sobrante").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_t_sobrante").trigger("blur");
  });

  $(".sc-ui-autocomp-cc_sobrante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cc_sobrante" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_cc_sobrante_onchange) { do_ajax_form_ptv_mob_event_cc_sobrante_onchange(sRow); }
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
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cc_sobrante",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cc_sobrante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cc_sobrante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cc_sobrante", elem).on("focus", function() {
    $("#id_sc_field_cc_sobrante").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cc_sobrante").trigger("blur");
  });

  $(".sc-ui-autocomp-cc_faltante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cc_faltante" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_cc_faltante_onchange) { do_ajax_form_ptv_mob_event_cc_faltante_onchange(sRow); }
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
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cc_faltante",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cc_faltante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cc_faltante' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cc_faltante", elem).on("focus", function() {
    $("#id_sc_field_cc_faltante").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cc_faltante").trigger("blur");
  });

  $(".sc-ui-autocomp-t_faltante", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "t_faltante" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_t_faltante_onchange) { do_ajax_form_ptv_mob_event_t_faltante_onchange(sRow); }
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
   source: function (request, response) {
    $.ajax({
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_t_faltante",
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
    var sId = $(this).attr("id").substr(6), sRow = 't_faltante' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 't_faltante' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_t_faltante", elem).on("focus", function() {
    $("#id_sc_field_t_faltante").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_t_faltante").trigger("blur");
  });

  $(".sc-ui-autocomp-cliente", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cliente" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_cliente_onchange) { do_ajax_form_ptv_mob_event_cliente_onchange(sRow); }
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
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cliente",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cliente' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cliente' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cliente", elem).on("focus", function() {
    $("#id_sc_field_cliente").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cliente").trigger("blur");
  });

  $(".sc-ui-autocomp-cta_contable", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cta_contable" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_cta_contable_onchange) { do_ajax_form_ptv_mob_event_cta_contable_onchange(sRow); }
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
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cta_contable",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cta_contable' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cta_contable", elem).on("focus", function() {
    $("#id_sc_field_cta_contable").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cta_contable").trigger("blur");
  });

  $(".sc-ui-autocomp-id_caja_ptv", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "id_caja_ptv" != sId ? sId.substr(11) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_ptv_mob_event_id_caja_ptv_onchange) { do_ajax_form_ptv_mob_event_id_caja_ptv_onchange(sRow); }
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
     url: "form_ptv_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_id_caja_ptv",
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
    var sId = $(this).attr("id").substr(6), sRow = 'id_caja_ptv' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'id_caja_ptv' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_id_caja_ptv", elem).on("focus", function() {
    $("#id_sc_field_id_caja_ptv").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_id_caja_ptv").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_ptv']['error_buffer']) && '' != $_SESSION['scriptcase']['form_ptv']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_ptv']['error_buffer'];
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
 include_once("form_ptv_mob_js0.php");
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
               action="form_ptv_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id_ptv" value="<?php  echo $this->form_encode_input($this->id_ptv) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_ptv_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_ptv_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="80%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Nueva caja"; } else { echo "Modificar caja"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-15", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Escape)", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-19", "", "");?>
 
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-20", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-21", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-22", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-23", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-24", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_caja_ptv']))
   {
       $this->nmgp_cmp_hidden['id_caja_ptv'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Detalles de caja</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sigla']))
    {
        $this->nm_new_label['sigla'] = "Caja";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sigla = $this->sigla;
   $sStyleHidden_sigla = '';
   if (isset($this->nmgp_cmp_hidden['sigla']) && $this->nmgp_cmp_hidden['sigla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sigla']);
       $sStyleHidden_sigla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sigla = 'display: none;';
   $sStyleReadInp_sigla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sigla']) && $this->nmgp_cmp_readonly['sigla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sigla']);
       $sStyleReadLab_sigla = '';
       $sStyleReadInp_sigla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sigla']) && $this->nmgp_cmp_hidden['sigla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sigla" value="<?php echo $this->form_encode_input($sigla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sigla_line" id="hidden_field_data_sigla" style="<?php echo $sStyleHidden_sigla; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sigla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sigla_label" style=""><span id="id_label_sigla"><?php echo $this->nm_new_label['sigla']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['sigla']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['sigla'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sigla"]) &&  $this->nmgp_cmp_readonly["sigla"] == "on") { 

 ?>
<input type="hidden" name="sigla" value="<?php echo $this->form_encode_input($sigla) . "\">" . $sigla . ""; ?>
<?php } else { ?>
<span id="id_read_on_sigla" class="sc-ui-readonly-sigla css_sigla_line" style="<?php echo $sStyleReadLab_sigla; ?>"><?php echo $this->form_format_readonly("sigla", $this->form_encode_input($this->sigla)); ?></span><span id="id_read_off_sigla" class="css_read_off_sigla<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sigla; ?>">
 <input class="sc-js-input scFormObjectOdd css_sigla_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sigla" type=text name="sigla" value="<?php echo $this->form_encode_input($sigla) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sigla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sigla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cajero']))
   {
       $this->nm_new_label['cajero'] = "Cajero";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cajero = $this->cajero;
   $sStyleHidden_cajero = '';
   if (isset($this->nmgp_cmp_hidden['cajero']) && $this->nmgp_cmp_hidden['cajero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cajero']);
       $sStyleHidden_cajero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cajero = 'display: none;';
   $sStyleReadInp_cajero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cajero']) && $this->nmgp_cmp_readonly['cajero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cajero']);
       $sStyleReadLab_cajero = '';
       $sStyleReadInp_cajero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cajero']) && $this->nmgp_cmp_hidden['cajero'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cajero" value="<?php echo $this->form_encode_input($this->cajero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cajero_line" id="hidden_field_data_cajero" style="<?php echo $sStyleHidden_cajero; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cajero_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cajero_label" style=""><span id="id_label_cajero"><?php echo $this->nm_new_label['cajero']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cajero"]) &&  $this->nmgp_cmp_readonly["cajero"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido)  FROM empleados, sec_users  where id_t=name and usa_ptv = 1 ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'][] = $rs->fields[0];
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
   $cajero_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cajero_1))
          {
              foreach ($this->cajero_1 as $tmp_cajero)
              {
                  if (trim($tmp_cajero) === trim($cadaselect[1])) { $cajero_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cajero) === trim($cadaselect[1])) { $cajero_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cajero" value="<?php echo $this->form_encode_input($cajero) . "\">" . $cajero_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cajero();
   $x = 0 ; 
   $cajero_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cajero_1))
          {
              foreach ($this->cajero_1 as $tmp_cajero)
              {
                  if (trim($tmp_cajero) === trim($cadaselect[1])) { $cajero_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cajero) === trim($cadaselect[1])) { $cajero_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cajero_look))
          {
              $cajero_look = $this->cajero;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cajero\" class=\"css_cajero_line\" style=\"" .  $sStyleReadLab_cajero . "\">" . $this->form_format_readonly("cajero", $this->form_encode_input($cajero_look)) . "</span><span id=\"id_read_off_cajero\" class=\"css_read_off_cajero" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cajero . "\">";
   echo " <span id=\"idAjaxSelect_cajero\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cajero_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cajero\" name=\"cajero\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cajero'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","SIN CAJERO") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cajero) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cajero)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cajero_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cajero_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['centro_costo']))
   {
       $this->nm_new_label['centro_costo'] = "Sede";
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

    <TD class="scFormDataOdd css_centro_costo_line" id="hidden_field_data_centro_costo" style="<?php echo $sStyleHidden_centro_costo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centro_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centro_costo_label" style=""><span id="id_label_centro_costo"><?php echo $this->nm_new_label['centro_costo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['centro_costo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['centro_costo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro_costo"]) &&  $this->nmgp_cmp_readonly["centro_costo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'][] = $rs->fields[0];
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
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_centro_costo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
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
    if (!isset($this->nm_new_label['cola']))
    {
        $this->nm_new_label['cola'] = "Cola de Resolucion ?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cola = $this->cola;
   $sStyleHidden_cola = '';
   if (isset($this->nmgp_cmp_hidden['cola']) && $this->nmgp_cmp_hidden['cola'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cola']);
       $sStyleHidden_cola = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cola = 'display: none;';
   $sStyleReadInp_cola = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cola']) && $this->nmgp_cmp_readonly['cola'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cola']);
       $sStyleReadLab_cola = '';
       $sStyleReadInp_cola = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cola']) && $this->nmgp_cmp_hidden['cola'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cola" value="<?php echo $this->form_encode_input($cola) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cola_line" id="hidden_field_data_cola" style="<?php echo $sStyleHidden_cola; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cola_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cola_label" style=""><span id="id_label_cola"><?php echo $this->nm_new_label['cola']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['cola']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['cola'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cola"]) &&  $this->nmgp_cmp_readonly["cola"] == "on") { 

 if ("0" == $this->cola) { $cola_look = "NO";} 
 if ("1" == $this->cola) { $cola_look = "SI";} 
?>
<input type="hidden" name="cola" value="<?php echo $this->form_encode_input($cola) . "\">" . $cola_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->cola) { $cola_look = "NO";} 
 if ("1" == $this->cola) { $cola_look = "SI";} 
?>
<span id="id_read_on_cola"  class="css_cola_line" style="<?php echo $sStyleReadLab_cola; ?>"><?php echo $this->form_format_readonly("cola", $this->form_encode_input($cola_look)); ?></span><span id="id_read_off_cola" class="css_read_off_cola css_cola_line" style="<?php echo $sStyleReadInp_cola; ?>"><div id="idAjaxRadio_cola" style="display: inline-block"  class="css_cola_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_cola_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-cola" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-cola sc-ui-radio-cola" type=radio name="cola" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola'][] = '0'; ?>
<?php  if ("0" == $this->cola)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_cola_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-cola" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-cola sc-ui-radio-cola" type=radio name="cola" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cola'][] = '1'; ?>
<?php  if ("1" == $this->cola)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cola_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cola_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serialact']))
    {
        $this->nm_new_label['serialact'] = "Serial Bascula";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $serialact = $this->serialact;
   $sStyleHidden_serialact = '';
   if (isset($this->nmgp_cmp_hidden['serialact']) && $this->nmgp_cmp_hidden['serialact'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['serialact']);
       $sStyleHidden_serialact = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_serialact = 'display: none;';
   $sStyleReadInp_serialact = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['serialact']) && $this->nmgp_cmp_readonly['serialact'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['serialact']);
       $sStyleReadLab_serialact = '';
       $sStyleReadInp_serialact = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['serialact']) && $this->nmgp_cmp_hidden['serialact'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="serialact" value="<?php echo $this->form_encode_input($serialact) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_serialact_line" id="hidden_field_data_serialact" style="<?php echo $sStyleHidden_serialact; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serialact_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serialact_label" style=""><span id="id_label_serialact"><?php echo $this->nm_new_label['serialact']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["serialact"]) &&  $this->nmgp_cmp_readonly["serialact"] == "on") { 

 ?>
<input type="hidden" name="serialact" value="<?php echo $this->form_encode_input($serialact) . "\">" . $serialact . ""; ?>
<?php } else { ?>
<span id="id_read_on_serialact" class="sc-ui-readonly-serialact css_serialact_line" style="<?php echo $sStyleReadLab_serialact; ?>"><?php echo $this->form_format_readonly("serialact", $this->form_encode_input($this->serialact)); ?></span><span id="id_read_off_serialact" class="css_read_off_serialact<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_serialact; ?>">
 <input class="sc-js-input scFormObjectOdd css_serialact_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_serialact" type=text name="serialact" value="<?php echo $this->form_encode_input($serialact) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serialact_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serialact_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['anular_factu_ante']))
   {
       $this->nm_new_label['anular_factu_ante'] = "Solicitar anulación de FV. de fechas anteriores";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anular_factu_ante = $this->anular_factu_ante;
   $sStyleHidden_anular_factu_ante = '';
   if (isset($this->nmgp_cmp_hidden['anular_factu_ante']) && $this->nmgp_cmp_hidden['anular_factu_ante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anular_factu_ante']);
       $sStyleHidden_anular_factu_ante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anular_factu_ante = 'display: none;';
   $sStyleReadInp_anular_factu_ante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anular_factu_ante']) && $this->nmgp_cmp_readonly['anular_factu_ante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anular_factu_ante']);
       $sStyleReadLab_anular_factu_ante = '';
       $sStyleReadInp_anular_factu_ante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anular_factu_ante']) && $this->nmgp_cmp_hidden['anular_factu_ante'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="anular_factu_ante" value="<?php echo $this->form_encode_input($this->anular_factu_ante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->anular_factu_ante_1 = explode(";", trim($this->anular_factu_ante));
  } 
  else
  {
      if (empty($this->anular_factu_ante))
      {
          $this->anular_factu_ante_1= array(); 
          $this->anular_factu_ante= "";
      } 
      else
      {
          $this->anular_factu_ante_1= $this->anular_factu_ante; 
          $this->anular_factu_ante= ""; 
          foreach ($this->anular_factu_ante_1 as $cada_anular_factu_ante)
          {
             if (!empty($anular_factu_ante))
             {
                 $this->anular_factu_ante.= ";"; 
             } 
             $this->anular_factu_ante.= $cada_anular_factu_ante; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_anular_factu_ante_line" id="hidden_field_data_anular_factu_ante" style="<?php echo $sStyleHidden_anular_factu_ante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anular_factu_ante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anular_factu_ante_label" style=""><span id="id_label_anular_factu_ante"><?php echo $this->nm_new_label['anular_factu_ante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anular_factu_ante"]) &&  $this->nmgp_cmp_readonly["anular_factu_ante"] == "on") { 

$anular_factu_ante_look = "";
 if ($this->anular_factu_ante == "1") { $anular_factu_ante_look .= "SI" ;} 
 if (empty($anular_factu_ante_look)) { $anular_factu_ante_look = $this->anular_factu_ante; }
?>
<input type="hidden" name="anular_factu_ante" value="<?php echo $this->form_encode_input($anular_factu_ante) . "\">" . $anular_factu_ante_look . ""; ?>
<?php } else { ?>

<?php

$anular_factu_ante_look = "";
 if ($this->anular_factu_ante == "1") { $anular_factu_ante_look .= "SI" ;} 
 if (empty($anular_factu_ante_look)) { $anular_factu_ante_look = $this->anular_factu_ante; }
?>
<span id="id_read_on_anular_factu_ante" class="css_anular_factu_ante_line" style="<?php echo $sStyleReadLab_anular_factu_ante; ?>"><?php echo $this->form_format_readonly("anular_factu_ante", $this->form_encode_input($anular_factu_ante_look)); ?></span><span id="id_read_off_anular_factu_ante" class="css_read_off_anular_factu_ante css_anular_factu_ante_line" style="<?php echo $sStyleReadInp_anular_factu_ante; ?>"><?php echo "<div id=\"idAjaxCheckbox_anular_factu_ante\" style=\"display: inline-block\" class=\"css_anular_factu_ante_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_anular_factu_ante_line"><?php $tempOptionId = "id-opt-anular_factu_ante" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-anular_factu_ante sc-ui-checkbox-anular_factu_ante" name="anular_factu_ante[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_anular_factu_ante'][] = '1'; ?>
<?php  if (in_array("1", $this->anular_factu_ante_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('anular_factu_ante')", "nm_mostra_mens('anular_factu_ante')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anular_factu_ante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anular_factu_ante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cta_contable']))
    {
        $this->nm_new_label['cta_contable'] = "Cuenta Contable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_contable = $this->cta_contable;
   $sStyleHidden_cta_contable = '';
   if (isset($this->nmgp_cmp_hidden['cta_contable']) && $this->nmgp_cmp_hidden['cta_contable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_contable']);
       $sStyleHidden_cta_contable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_contable = 'display: none;';
   $sStyleReadInp_cta_contable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_contable']) && $this->nmgp_cmp_readonly['cta_contable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_contable']);
       $sStyleReadLab_cta_contable = '';
       $sStyleReadInp_cta_contable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_contable']) && $this->nmgp_cmp_hidden['cta_contable'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cta_contable" value="<?php echo $this->form_encode_input($cta_contable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_contable_line" id="hidden_field_data_cta_contable" style="<?php echo $sStyleHidden_cta_contable; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_contable_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_contable_label" style=""><span id="id_label_cta_contable"><?php echo $this->nm_new_label['cta_contable']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_contable"]) &&  $this->nmgp_cmp_readonly["cta_contable"] == "on") { 

 ?>
<input type="hidden" name="cta_contable" value="<?php echo $this->form_encode_input($cta_contable) . "\">" . $cta_contable . ""; ?>
<?php } else { ?>

<?php
$aRecData['cta_contable'] = $this->cta_contable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cta_contable), 1, -1) . " ORDER BY id_puc";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cta_contable)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable])) ? $aLookup[0][$unformatted_value_cta_contable] : $this->cta_contable;
$cta_contable_look = (isset($aLookup[0][$unformatted_value_cta_contable])) ? $aLookup[0][$unformatted_value_cta_contable] : $this->cta_contable;
?>
<span id="id_read_on_cta_contable" class="sc-ui-readonly-cta_contable css_cta_contable_line" style="<?php echo $sStyleReadLab_cta_contable; ?>"><?php echo $this->form_format_readonly("cta_contable", str_replace("<", "&lt;", $cta_contable_look)); ?></span><span id="id_read_off_cta_contable" class="css_read_off_cta_contable<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cta_contable; ?>">
 <input class="sc-js-input scFormObjectOdd css_cta_contable_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cta_contable" type=text name="cta_contable" value="<?php echo $this->form_encode_input($cta_contable) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cta_contable'] = $this->cta_contable;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cta_contable");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cta_contable), 1, -1) . " ORDER BY id_puc";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cta_contable)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cta_contable'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_contable])) ? $aLookup[0][$unformatted_value_cta_contable] : '';
$cta_contable_look = (isset($aLookup[0][$unformatted_value_cta_contable])) ? $aLookup[0][$unformatted_value_cta_contable] : '';
?>
<input type="text" id="id_ac_cta_contable" name="cta_contable_autocomp" class="scFormObjectOdd sc-ui-autocomp-cta_contable css_cta_contable_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_contable']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_contable']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_contable']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_contable_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_contable_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_caja_ptv']))
           {
               $this->nmgp_cmp_readonly['id_caja_ptv'] = 'on';
           }
?>


   <?php
   if (!isset($this->nm_new_label['caja_principal']))
   {
       $this->nm_new_label['caja_principal'] = "Caja Principal";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caja_principal = $this->caja_principal;
   $sStyleHidden_caja_principal = '';
   if (isset($this->nmgp_cmp_hidden['caja_principal']) && $this->nmgp_cmp_hidden['caja_principal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caja_principal']);
       $sStyleHidden_caja_principal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caja_principal = 'display: none;';
   $sStyleReadInp_caja_principal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caja_principal']) && $this->nmgp_cmp_readonly['caja_principal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caja_principal']);
       $sStyleReadLab_caja_principal = '';
       $sStyleReadInp_caja_principal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caja_principal']) && $this->nmgp_cmp_hidden['caja_principal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="caja_principal" value="<?php echo $this->form_encode_input($this->caja_principal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_caja_principal_line" id="hidden_field_data_caja_principal" style="<?php echo $sStyleHidden_caja_principal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_caja_principal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_caja_principal_label" style=""><span id="id_label_caja_principal"><?php echo $this->nm_new_label['caja_principal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["caja_principal"]) &&  $this->nmgp_cmp_readonly["caja_principal"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT login, (select concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) from empleados where id_t=name) FROM sec_users  where active = 'Y' and usa_ptv=1 and int_ext!=1 and (select id_sede from empresa_subcentrocosto where id=centro)=$this->centro_costo";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'][] = $rs->fields[0];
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
   $caja_principal_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->caja_principal_1))
          {
              foreach ($this->caja_principal_1 as $tmp_caja_principal)
              {
                  if (trim($tmp_caja_principal) === trim($cadaselect[1])) { $caja_principal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->caja_principal) === trim($cadaselect[1])) { $caja_principal_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="caja_principal" value="<?php echo $this->form_encode_input($caja_principal) . "\">" . $caja_principal_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_caja_principal();
   $x = 0 ; 
   $caja_principal_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->caja_principal_1))
          {
              foreach ($this->caja_principal_1 as $tmp_caja_principal)
              {
                  if (trim($tmp_caja_principal) === trim($cadaselect[1])) { $caja_principal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->caja_principal) === trim($cadaselect[1])) { $caja_principal_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($caja_principal_look))
          {
              $caja_principal_look = $this->caja_principal;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_caja_principal\" class=\"css_caja_principal_line\" style=\"" .  $sStyleReadLab_caja_principal . "\">" . $this->form_format_readonly("caja_principal", $this->form_encode_input($caja_principal_look)) . "</span><span id=\"id_read_off_caja_principal\" class=\"css_read_off_caja_principal" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_caja_principal . "\">";
   echo " <span id=\"idAjaxSelect_caja_principal\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_caja_principal_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_caja_principal\" name=\"caja_principal\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_caja_principal'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->caja_principal) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->caja_principal)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caja_principal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caja_principal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_caja_ptv']))
    {
        $this->nm_new_label['id_caja_ptv'] = "Caja Maestra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_caja_ptv = $this->id_caja_ptv;
   if (!isset($this->nmgp_cmp_hidden['id_caja_ptv']))
   {
       $this->nmgp_cmp_hidden['id_caja_ptv'] = 'off';
   }
   $sStyleHidden_id_caja_ptv = '';
   if (isset($this->nmgp_cmp_hidden['id_caja_ptv']) && $this->nmgp_cmp_hidden['id_caja_ptv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_caja_ptv']);
       $sStyleHidden_id_caja_ptv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_caja_ptv = 'display: none;';
   $sStyleReadInp_id_caja_ptv = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_caja_ptv"]) &&  $this->nmgp_cmp_readonly["id_caja_ptv"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_caja_ptv']);
       $sStyleReadLab_id_caja_ptv = '';
       $sStyleReadInp_id_caja_ptv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_caja_ptv']) && $this->nmgp_cmp_hidden['id_caja_ptv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_caja_ptv" value="<?php echo $this->form_encode_input($id_caja_ptv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_caja_ptv_line" id="hidden_field_data_id_caja_ptv" style="<?php echo $sStyleHidden_id_caja_ptv; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_caja_ptv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_caja_ptv_label" style=""><span id="id_label_id_caja_ptv"><?php echo $this->nm_new_label['id_caja_ptv']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["id_caja_ptv"]) &&  $this->nmgp_cmp_readonly["id_caja_ptv"] == "on")) { 

 ?>
<input type="hidden" name="id_caja_ptv" value="<?php echo $this->form_encode_input($id_caja_ptv) . "\"><span id=\"id_ajax_label_id_caja_ptv\">" . $id_caja_ptv . "</span>"; ?>
<?php } else { ?>

<?php
$aRecData['id_caja_ptv'] = $this->id_caja_ptv;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_caja_ptv");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, nombre FROM caja_ptv WHERE id = " . substr($this->Db->qstr($this->id_caja_ptv), 1, -1) . " ORDER BY nombre";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->id_caja_ptv)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_caja_ptv])) ? $aLookup[0][$unformatted_value_id_caja_ptv] : $this->id_caja_ptv;
$id_caja_ptv_look = (isset($aLookup[0][$unformatted_value_id_caja_ptv])) ? $aLookup[0][$unformatted_value_id_caja_ptv] : $this->id_caja_ptv;
?>
<span id="id_read_on_id_caja_ptv" class="sc-ui-readonly-id_caja_ptv css_id_caja_ptv_line" style="<?php echo $sStyleReadLab_id_caja_ptv; ?>"><?php echo $this->form_format_readonly("id_caja_ptv", str_replace("<", "&lt;", $id_caja_ptv_look)); ?></span><span id="id_read_off_id_caja_ptv" class="css_read_off_id_caja_ptv<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_caja_ptv; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_caja_ptv_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_id_caja_ptv" type=text name="id_caja_ptv" value="<?php echo $this->form_encode_input($id_caja_ptv) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_caja_ptv']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_caja_ptv']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_caja_ptv']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['id_caja_ptv'] = $this->id_caja_ptv;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("id_caja_ptv");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, nombre FROM caja_ptv WHERE id = " . substr($this->Db->qstr($this->id_caja_ptv), 1, -1) . " ORDER BY nombre";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->id_caja_ptv)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_id_caja_ptv'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_caja_ptv])) ? $aLookup[0][$unformatted_value_id_caja_ptv] : '';
$id_caja_ptv_look = (isset($aLookup[0][$unformatted_value_id_caja_ptv])) ? $aLookup[0][$unformatted_value_id_caja_ptv] : '';
?>
<input type="text" id="id_ac_id_caja_ptv" name="id_caja_ptv_autocomp" class="scFormObjectOdd sc-ui-autocomp-id_caja_ptv css_id_caja_ptv_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_caja_ptv']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_caja_ptv']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_caja_ptv']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_caja_ptv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_caja_ptv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_id_caja_ptv_dumb = ('' == $sStyleHidden_id_caja_ptv) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_caja_ptv_dumb" style="<?php echo $sStyleHidden_id_caja_ptv_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Venta Contado</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuenta']))
   {
       $this->nm_new_label['tipo_cuenta'] = "Tipo cuenta por defecto";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuenta = $this->tipo_cuenta;
   $sStyleHidden_tipo_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuenta']);
       $sStyleHidden_tipo_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuenta = 'display: none;';
   $sStyleReadInp_tipo_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuenta']) && $this->nmgp_cmp_readonly['tipo_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuenta']);
       $sStyleReadLab_tipo_cuenta = '';
       $sStyleReadInp_tipo_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuenta" value="<?php echo $this->form_encode_input($this->tipo_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuenta_line" id="hidden_field_data_tipo_cuenta" style="<?php echo $sStyleHidden_tipo_cuenta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta_label" style=""><span id="id_label_tipo_cuenta"><?php echo $this->nm_new_label['tipo_cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where movimiento in (16,43) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'][] = $rs->fields[0];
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
   $tipo_cuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_1))
          {
              foreach ($this->tipo_cuenta_1 as $tmp_tipo_cuenta)
              {
                  if (trim($tmp_tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_cuenta" value="<?php echo $this->form_encode_input($tipo_cuenta) . "\">" . $tipo_cuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_cuenta();
   $x = 0 ; 
   $tipo_cuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_1))
          {
              foreach ($this->tipo_cuenta_1 as $tmp_tipo_cuenta)
              {
                  if (trim($tmp_tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta) === trim($cadaselect[1])) { $tipo_cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_cuenta_look))
          {
              $tipo_cuenta_look = $this->tipo_cuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_cuenta\" class=\"css_tipo_cuenta_line\" style=\"" .  $sStyleReadLab_tipo_cuenta . "\">" . $this->form_format_readonly("tipo_cuenta", $this->form_encode_input($tipo_cuenta_look)) . "</span><span id=\"id_read_off_tipo_cuenta\" class=\"css_read_off_tipo_cuenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_cuenta . "\">";
   echo " <span id=\"idAjaxSelect_tipo_cuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cuenta\" name=\"tipo_cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_cuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_cuenta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resolucion_dian']))
   {
       $this->nm_new_label['resolucion_dian'] = "Resolución DIAN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion_dian = $this->resolucion_dian;
   $sStyleHidden_resolucion_dian = '';
   if (isset($this->nmgp_cmp_hidden['resolucion_dian']) && $this->nmgp_cmp_hidden['resolucion_dian'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion_dian']);
       $sStyleHidden_resolucion_dian = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion_dian = 'display: none;';
   $sStyleReadInp_resolucion_dian = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion_dian']) && $this->nmgp_cmp_readonly['resolucion_dian'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion_dian']);
       $sStyleReadLab_resolucion_dian = '';
       $sStyleReadInp_resolucion_dian = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion_dian']) && $this->nmgp_cmp_hidden['resolucion_dian'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resolucion_dian" value="<?php echo $this->form_encode_input($this->resolucion_dian) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_dian_line" id="hidden_field_data_resolucion_dian" style="<?php echo $sStyleHidden_resolucion_dian; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resolucion_dian_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resolucion_dian_label" style=""><span id="id_label_resolucion_dian"><?php echo $this->nm_new_label['resolucion_dian']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_dian"]) &&  $this->nmgp_cmp_readonly["resolucion_dian"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN(0,$this->centro_costo) and movimiento in (5,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'][] = $rs->fields[0];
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
   $resolucion_dian_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_dian_1))
          {
              foreach ($this->resolucion_dian_1 as $tmp_resolucion_dian)
              {
                  if (trim($tmp_resolucion_dian) === trim($cadaselect[1])) { $resolucion_dian_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_dian) === trim($cadaselect[1])) { $resolucion_dian_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resolucion_dian" value="<?php echo $this->form_encode_input($resolucion_dian) . "\">" . $resolucion_dian_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resolucion_dian();
   $x = 0 ; 
   $resolucion_dian_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_dian_1))
          {
              foreach ($this->resolucion_dian_1 as $tmp_resolucion_dian)
              {
                  if (trim($tmp_resolucion_dian) === trim($cadaselect[1])) { $resolucion_dian_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_dian) === trim($cadaselect[1])) { $resolucion_dian_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resolucion_dian_look))
          {
              $resolucion_dian_look = $this->resolucion_dian;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resolucion_dian\" class=\"css_resolucion_dian_line\" style=\"" .  $sStyleReadLab_resolucion_dian . "\">" . $this->form_format_readonly("resolucion_dian", $this->form_encode_input($resolucion_dian_look)) . "</span><span id=\"id_read_off_resolucion_dian\" class=\"css_read_off_resolucion_dian" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resolucion_dian . "\">";
   echo " <span id=\"idAjaxSelect_resolucion_dian\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resolucion_dian_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resolucion_dian\" name=\"resolucion_dian\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resolucion_dian) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resolucion_dian)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_dian_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_dian_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resolucion_dian_dumb = ('' == $sStyleHidden_resolucion_dian) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resolucion_dian_dumb" style="<?php echo $sStyleHidden_resolucion_dian_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Venta Credito</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuenta2']))
   {
       $this->nm_new_label['tipo_cuenta2'] = "Tipo cuenta por defecto";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuenta2 = $this->tipo_cuenta2;
   $sStyleHidden_tipo_cuenta2 = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuenta2']) && $this->nmgp_cmp_hidden['tipo_cuenta2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuenta2']);
       $sStyleHidden_tipo_cuenta2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuenta2 = 'display: none;';
   $sStyleReadInp_tipo_cuenta2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuenta2']) && $this->nmgp_cmp_readonly['tipo_cuenta2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuenta2']);
       $sStyleReadLab_tipo_cuenta2 = '';
       $sStyleReadInp_tipo_cuenta2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta2']) && $this->nmgp_cmp_hidden['tipo_cuenta2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuenta2" value="<?php echo $this->form_encode_input($this->tipo_cuenta2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuenta2_line" id="hidden_field_data_tipo_cuenta2" style="<?php echo $sStyleHidden_tipo_cuenta2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta2_label" style=""><span id="id_label_tipo_cuenta2"><?php echo $this->nm_new_label['tipo_cuenta2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta2"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 									FROM relacion_tcuenta_tmovimiento where movimiento in (2,47) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'][] = $rs->fields[0];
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
   $tipo_cuenta2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta2_1))
          {
              foreach ($this->tipo_cuenta2_1 as $tmp_tipo_cuenta2)
              {
                  if (trim($tmp_tipo_cuenta2) === trim($cadaselect[1])) { $tipo_cuenta2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta2) === trim($cadaselect[1])) { $tipo_cuenta2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_cuenta2" value="<?php echo $this->form_encode_input($tipo_cuenta2) . "\">" . $tipo_cuenta2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_cuenta2();
   $x = 0 ; 
   $tipo_cuenta2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta2_1))
          {
              foreach ($this->tipo_cuenta2_1 as $tmp_tipo_cuenta2)
              {
                  if (trim($tmp_tipo_cuenta2) === trim($cadaselect[1])) { $tipo_cuenta2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta2) === trim($cadaselect[1])) { $tipo_cuenta2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_cuenta2_look))
          {
              $tipo_cuenta2_look = $this->tipo_cuenta2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_cuenta2\" class=\"css_tipo_cuenta2_line\" style=\"" .  $sStyleReadLab_tipo_cuenta2 . "\">" . $this->form_format_readonly("tipo_cuenta2", $this->form_encode_input($tipo_cuenta2_look)) . "</span><span id=\"id_read_off_tipo_cuenta2\" class=\"css_read_off_tipo_cuenta2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_cuenta2 . "\">";
   echo " <span id=\"idAjaxSelect_tipo_cuenta2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cuenta2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cuenta2\" name=\"tipo_cuenta2\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_cuenta2'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_cuenta2) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_cuenta2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resolucion_dian2']))
   {
       $this->nm_new_label['resolucion_dian2'] = "Resolucion DIAN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion_dian2 = $this->resolucion_dian2;
   $sStyleHidden_resolucion_dian2 = '';
   if (isset($this->nmgp_cmp_hidden['resolucion_dian2']) && $this->nmgp_cmp_hidden['resolucion_dian2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion_dian2']);
       $sStyleHidden_resolucion_dian2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion_dian2 = 'display: none;';
   $sStyleReadInp_resolucion_dian2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion_dian2']) && $this->nmgp_cmp_readonly['resolucion_dian2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion_dian2']);
       $sStyleReadLab_resolucion_dian2 = '';
       $sStyleReadInp_resolucion_dian2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion_dian2']) && $this->nmgp_cmp_hidden['resolucion_dian2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resolucion_dian2" value="<?php echo $this->form_encode_input($this->resolucion_dian2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_dian2_line" id="hidden_field_data_resolucion_dian2" style="<?php echo $sStyleHidden_resolucion_dian2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resolucion_dian2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resolucion_dian2_label" style=""><span id="id_label_resolucion_dian2"><?php echo $this->nm_new_label['resolucion_dian2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_dian2"]) &&  $this->nmgp_cmp_readonly["resolucion_dian2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array(); 
}
if ($this->centro_costo != "")
{ 
   $this->nm_clear_val("centro_costo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_factp, prefijo&' - '&resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_factp, prefijo + ' - ' + resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }
   else
   {
       $nm_comando = "SELECT id_factp, prefijo||' - '||resolucion  FROM factura_parametros  where idcentrocosto IN (0,$this->centro_costo) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'][] = $rs->fields[0];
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
   $resolucion_dian2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_dian2_1))
          {
              foreach ($this->resolucion_dian2_1 as $tmp_resolucion_dian2)
              {
                  if (trim($tmp_resolucion_dian2) === trim($cadaselect[1])) { $resolucion_dian2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_dian2) === trim($cadaselect[1])) { $resolucion_dian2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resolucion_dian2" value="<?php echo $this->form_encode_input($resolucion_dian2) . "\">" . $resolucion_dian2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resolucion_dian2();
   $x = 0 ; 
   $resolucion_dian2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_dian2_1))
          {
              foreach ($this->resolucion_dian2_1 as $tmp_resolucion_dian2)
              {
                  if (trim($tmp_resolucion_dian2) === trim($cadaselect[1])) { $resolucion_dian2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_dian2) === trim($cadaselect[1])) { $resolucion_dian2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resolucion_dian2_look))
          {
              $resolucion_dian2_look = $this->resolucion_dian2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resolucion_dian2\" class=\"css_resolucion_dian2_line\" style=\"" .  $sStyleReadLab_resolucion_dian2 . "\">" . $this->form_format_readonly("resolucion_dian2", $this->form_encode_input($resolucion_dian2_look)) . "</span><span id=\"id_read_off_resolucion_dian2\" class=\"css_read_off_resolucion_dian2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resolucion_dian2 . "\">";
   echo " <span id=\"idAjaxSelect_resolucion_dian2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resolucion_dian2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resolucion_dian2\" name=\"resolucion_dian2\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_resolucion_dian2'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resolucion_dian2) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resolucion_dian2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_dian2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_dian2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resolucion_dian2_dumb = ('' == $sStyleHidden_resolucion_dian2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resolucion_dian2_dumb" style="<?php echo $sStyleHidden_resolucion_dian2_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Funciones Venta Contado</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['funciones']))
   {
       $this->nm_new_label['funciones'] = "Funciones de la caja";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $funciones = $this->funciones;
   $sStyleHidden_funciones = '';
   if (isset($this->nmgp_cmp_hidden['funciones']) && $this->nmgp_cmp_hidden['funciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['funciones']);
       $sStyleHidden_funciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_funciones = 'display: none;';
   $sStyleReadInp_funciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['funciones']) && $this->nmgp_cmp_readonly['funciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['funciones']);
       $sStyleReadLab_funciones = '';
       $sStyleReadInp_funciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['funciones']) && $this->nmgp_cmp_hidden['funciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="funciones" value="<?php echo $this->form_encode_input($this->funciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->funciones_1 = explode(";", trim($this->funciones));
  } 
  else
  {
      if (empty($this->funciones))
      {
          $this->funciones_1= array(); 
      } 
      else
      {
          $this->funciones_1= $this->funciones; 
          $this->funciones= ""; 
          foreach ($this->funciones_1 as $cada_funciones)
          {
             if (!empty($funciones))
             {
                 $this->funciones.= ";"; 
             } 
             $this->funciones.= $cada_funciones; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_funciones_line" id="hidden_field_data_funciones" style="<?php echo $sStyleHidden_funciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_funciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_funciones_label" style=""><span id="id_label_funciones"><?php echo $this->nm_new_label['funciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["funciones"]) &&  $this->nmgp_cmp_readonly["funciones"] == "on") { 

$funciones_look = "";
 if (in_array("C", $this->funciones_1))  { $funciones_look .= "COTIZAR<br />";} 
 if (in_array("F", $this->funciones_1))  { $funciones_look .= "FACTURAR<br />";} 
 if (in_array("S", $this->funciones_1))  { $funciones_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones_1))  { $funciones_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones_1))  { $funciones_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("Z", $this->funciones_1))  { $funciones_look .= "SERIALIZAR<br />";} 
 if (in_array("P", $this->funciones_1))  { $funciones_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones_1))  { $funciones_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones_1))  { $funciones_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones_1))  { $funciones_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones_1))  { $funciones_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones_1))  { $funciones_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones_1))  { $funciones_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("X", $this->funciones_1))  { $funciones_look .= "AUTORIZACION PTV<br />";} 
 if (in_array("L", $this->funciones_1))  { $funciones_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones_1))  { $funciones_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones_1))  { $funciones_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones_1))  { $funciones_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("Q", $this->funciones_1))  { $funciones_look .= "VOUCHER OBLIGATORIO<br />";} 
 if (in_array("V", $this->funciones_1))  { $funciones_look .= "CLIENTE x DEFECTO<br />";} 
 if (in_array("J", $this->funciones_1))  { $funciones_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones_1))  { $funciones_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("N", $this->funciones_1))  { $funciones_look .= "VALOR PAGADO X DEFECTO<br />";} 
 if (in_array("G", $this->funciones_1))  { $funciones_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones_1))  { $funciones_look .= "OBSEQUIO<br />";} 
 if (in_array("I", $this->funciones_1))  { $funciones_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("FM", $this->funciones_1))  { $funciones_look .= "FACTURA x MANDANTE<br />";} 
 if (in_array("CR", $this->funciones_1))  { $funciones_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones_1))  { $funciones_look .= "CREAR REMISION<br />";} 
 if (in_array("SSA", $this->funciones_1))  { $funciones_look .= "SALDOS X SEDE ACTUAL<br />";} 
 if (in_array("OC", $this->funciones_1))  { $funciones_look .= "ORDEN COMPRA<br />";} 
 if (in_array("CN", $this->funciones_1))  { $funciones_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones_1))  { $funciones_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones_1))  { $funciones_look .= "SUPERMERCADO<br />";} 
 if (in_array("LF", $this->funciones_1))  { $funciones_look .= "LISTADO DE FACTURA<br />";} 
 if (in_array("EPA", $this->funciones_1))  { $funciones_look .= "ENTREGA PARCIAL ARTICULOS<br />";} 
 if (in_array("NVC", $this->funciones_1))  { $funciones_look .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO<br />";} 
 if (in_array("LPC", $this->funciones_1))  { $funciones_look .= "MODIFICAR LISTA PRECIO CLIENTE<br />";} 
 if (in_array("HUM", $this->funciones_1))  { $funciones_look .= "HABILITAR UNIDAD MEDIDA<br />";} 
 if (in_array("B", $this->funciones_1))  { $funciones_look .= "BASCULA<br />";} 
?>
<input type="hidden" name="funciones" value="<?php echo $this->form_encode_input($funciones) . "\">" . $funciones_look . ""; ?>
<?php } else { ?>

<?php

$funciones_look = "";
 if (in_array("C", $this->funciones_1))  { $funciones_look .= "COTIZAR<br />";} 
 if (in_array("F", $this->funciones_1))  { $funciones_look .= "FACTURAR<br />";} 
 if (in_array("S", $this->funciones_1))  { $funciones_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones_1))  { $funciones_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones_1))  { $funciones_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("Z", $this->funciones_1))  { $funciones_look .= "SERIALIZAR<br />";} 
 if (in_array("P", $this->funciones_1))  { $funciones_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones_1))  { $funciones_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones_1))  { $funciones_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones_1))  { $funciones_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones_1))  { $funciones_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones_1))  { $funciones_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones_1))  { $funciones_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("X", $this->funciones_1))  { $funciones_look .= "AUTORIZACION PTV<br />";} 
 if (in_array("L", $this->funciones_1))  { $funciones_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones_1))  { $funciones_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones_1))  { $funciones_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones_1))  { $funciones_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("Q", $this->funciones_1))  { $funciones_look .= "VOUCHER OBLIGATORIO<br />";} 
 if (in_array("V", $this->funciones_1))  { $funciones_look .= "CLIENTE x DEFECTO<br />";} 
 if (in_array("J", $this->funciones_1))  { $funciones_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones_1))  { $funciones_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("N", $this->funciones_1))  { $funciones_look .= "VALOR PAGADO X DEFECTO<br />";} 
 if (in_array("G", $this->funciones_1))  { $funciones_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones_1))  { $funciones_look .= "OBSEQUIO<br />";} 
 if (in_array("I", $this->funciones_1))  { $funciones_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("FM", $this->funciones_1))  { $funciones_look .= "FACTURA x MANDANTE<br />";} 
 if (in_array("CR", $this->funciones_1))  { $funciones_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones_1))  { $funciones_look .= "CREAR REMISION<br />";} 
 if (in_array("SSA", $this->funciones_1))  { $funciones_look .= "SALDOS X SEDE ACTUAL<br />";} 
 if (in_array("OC", $this->funciones_1))  { $funciones_look .= "ORDEN COMPRA<br />";} 
 if (in_array("CN", $this->funciones_1))  { $funciones_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones_1))  { $funciones_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones_1))  { $funciones_look .= "SUPERMERCADO<br />";} 
 if (in_array("LF", $this->funciones_1))  { $funciones_look .= "LISTADO DE FACTURA<br />";} 
 if (in_array("EPA", $this->funciones_1))  { $funciones_look .= "ENTREGA PARCIAL ARTICULOS<br />";} 
 if (in_array("NVC", $this->funciones_1))  { $funciones_look .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO<br />";} 
 if (in_array("LPC", $this->funciones_1))  { $funciones_look .= "MODIFICAR LISTA PRECIO CLIENTE<br />";} 
 if (in_array("HUM", $this->funciones_1))  { $funciones_look .= "HABILITAR UNIDAD MEDIDA<br />";} 
 if (in_array("B", $this->funciones_1))  { $funciones_look .= "BASCULA<br />";} 
?>
<span id="id_read_on_funciones" class="css_funciones_line" style="<?php echo $sStyleReadLab_funciones; ?>"><?php echo $this->form_format_readonly("funciones", $this->form_encode_input($funciones_look)); ?></span><span id="id_read_off_funciones" class="css_read_off_funciones css_funciones_line" style="<?php echo $sStyleReadInp_funciones; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_funciones\" style=\"display: inline-block\" class=\"css_funciones_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="C"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'C'; ?>
<?php  if (in_array("C", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="F"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'F'; ?>
<?php  if (in_array("F", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FACTURAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="S"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'S'; ?>
<?php  if (in_array("S", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="U"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'U'; ?>
<?php  if (in_array("U", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ACTUALIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="A"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'A'; ?>
<?php  if (in_array("A", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AGREGAR POR LISTA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="Z"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'Z'; ?>
<?php  if (in_array("Z", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SERIALIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-7"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="P"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'P'; ?>
<?php  if (in_array("P", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR PRECIO </label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-8"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="PZ"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'PZ'; ?>
<?php  if (in_array("PZ", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO HASTA COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-9"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="T"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'T'; ?>
<?php  if (in_array("T", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO DEBAJO COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-10"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="BC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'BC'; ?>
<?php  if (in_array("BC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">BLOQUEO PVP PROM. BAJO COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-11"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="H"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'H'; ?>
<?php  if (in_array("H", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR CANTIDAD</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-12"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="M"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'M'; ?>
<?php  if (in_array("M", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO x ITEM</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-13"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="DG"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'DG'; ?>
<?php  if (in_array("DG", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO GENERAL</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-14"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="X"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'X'; ?>
<?php  if (in_array("X", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AUTORIZACION PTV</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-15"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="L"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'L'; ?>
<?php  if (in_array("L", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">LINEA POR LINEA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-16"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="D"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'D'; ?>
<?php  if (in_array("D", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DEVOLUCION VENTA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-17"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="VP"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'VP'; ?>
<?php  if (in_array("VP", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR PRECIO COT</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-18"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="K"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'K'; ?>
<?php  if (in_array("K", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (FACT, COT)</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-19"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="RV"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'RV'; ?>
<?php  if (in_array("RV", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (REMISION)</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-20"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="KL"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'KL'; ?>
<?php  if (in_array("KL", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR SIN EXISTENCIA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-21"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="Q"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'Q'; ?>
<?php  if (in_array("Q", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VOUCHER OBLIGATORIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-22"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="V"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'V'; ?>
<?php  if (in_array("V", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CLIENTE x DEFECTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-23"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="J"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'J'; ?>
<?php  if (in_array("J", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR FECHA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-24"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="O"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'O'; ?>
<?php  if (in_array("O", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DECIMALES EN PRECIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-25"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="N"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'N'; ?>
<?php  if (in_array("N", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALOR PAGADO X DEFECTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-26"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="G"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'G'; ?>
<?php  if (in_array("G", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR VENDEDOR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-27"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="OB"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'OB'; ?>
<?php  if (in_array("OB", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">OBSEQUIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-28"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="I"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'I'; ?>
<?php  if (in_array("I", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DETALLES CLIENTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-29"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="FM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'FM'; ?>
<?php  if (in_array("FM", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FACTURA x MANDANTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-30"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="CR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'CR'; ?>
<?php  if (in_array("CR", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR REMISION</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-31"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="EC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'EC'; ?>
<?php  if (in_array("EC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CREAR REMISION</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-32"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="SSA"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'SSA'; ?>
<?php  if (in_array("SSA", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SALDOS X SEDE ACTUAL</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-33"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="OC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'OC'; ?>
<?php  if (in_array("OC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ORDEN COMPRA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-34"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="CN"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'CN'; ?>
<?php  if (in_array("CN", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CAMBIAR NOMBRE ARTICULO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-35"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="HI"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'HI'; ?>
<?php  if (in_array("HI", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">IMP. COTIZACION COMPLETA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-36"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="SM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'SM'; ?>
<?php  if (in_array("SM", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SUPERMERCADO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-37"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="LF"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'LF'; ?>
<?php  if (in_array("LF", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">LISTADO DE FACTURA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-38"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="EPA"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'EPA'; ?>
<?php  if (in_array("EPA", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ENTREGA PARCIAL ARTICULOS</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-39"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="NVC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'NVC'; ?>
<?php  if (in_array("NVC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO VENDER AL COSTO PRODUCTOS SIN PRECIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-40"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="LPC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'LPC'; ?>
<?php  if (in_array("LPC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR LISTA PRECIO CLIENTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-41"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="HUM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'HUM'; ?>
<?php  if (in_array("HUM", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR UNIDAD MEDIDA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-42"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="B"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones'][] = 'B'; ?>
<?php  if (in_array("B", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">BASCULA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_funciones" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('funciones', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('funciones', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_funciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_funciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['busqueda']))
   {
       $this->nm_new_label['busqueda'] = "Criterios de busqueda";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $busqueda = $this->busqueda;
   $sStyleHidden_busqueda = '';
   if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['busqueda']);
       $sStyleHidden_busqueda = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_busqueda = 'display: none;';
   $sStyleReadInp_busqueda = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['busqueda']) && $this->nmgp_cmp_readonly['busqueda'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['busqueda']);
       $sStyleReadLab_busqueda = '';
       $sStyleReadInp_busqueda = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="busqueda" value="<?php echo $this->form_encode_input($this->busqueda) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->busqueda_1 = explode(";", trim($this->busqueda));
  } 
  else
  {
      if (empty($this->busqueda))
      {
          $this->busqueda_1= array(); 
      } 
      else
      {
          $this->busqueda_1= $this->busqueda; 
          $this->busqueda= ""; 
          foreach ($this->busqueda_1 as $cada_busqueda)
          {
             if (!empty($busqueda))
             {
                 $this->busqueda.= ";"; 
             } 
             $this->busqueda.= $cada_busqueda; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_busqueda_line" id="hidden_field_data_busqueda" style="<?php echo $sStyleHidden_busqueda; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_busqueda_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_busqueda_label" style=""><span id="id_label_busqueda"><?php echo $this->nm_new_label['busqueda']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["busqueda"]) &&  $this->nmgp_cmp_readonly["busqueda"] == "on") { 

$busqueda_look = "";
 if (in_array("referencia_anter", $this->busqueda_1))  { $busqueda_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda_1))  { $busqueda_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda_1))  { $busqueda_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda_1))  { $busqueda_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { $busqueda_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { $busqueda_look .= "Lote<br />";} 
?>
<input type="hidden" name="busqueda" value="<?php echo $this->form_encode_input($busqueda) . "\">" . $busqueda_look . ""; ?>
<?php } else { ?>

<?php

$busqueda_look = "";
 if (in_array("referencia_anter", $this->busqueda_1))  { $busqueda_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda_1))  { $busqueda_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda_1))  { $busqueda_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda_1))  { $busqueda_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { $busqueda_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { $busqueda_look .= "Lote<br />";} 
?>
<span id="id_read_on_busqueda" class="css_busqueda_line" style="<?php echo $sStyleReadLab_busqueda; ?>"><?php echo $this->form_format_readonly("busqueda", $this->form_encode_input($busqueda_look)); ?></span><span id="id_read_off_busqueda" class="css_read_off_busqueda css_busqueda_line" style="<?php echo $sStyleReadInp_busqueda; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_busqueda\" style=\"display: inline-block\" class=\"css_busqueda_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="referencia_anter"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'referencia_anter'; ?>
<?php  if (in_array("referencia_anter", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Referencia</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="codigo_bar"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'codigo_bar'; ?>
<?php  if (in_array("codigo_bar", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="nombre"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'nombre'; ?>
<?php  if (in_array("nombre", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Nombre</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="parte_numero"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = 'parte_numero'; ?>
<?php  if (in_array("parte_numero", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Parte numero</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = '(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')'; ?>
<?php  if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras proveedor</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda'][] = '(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)'; ?>
<?php  if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Lote</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_busqueda" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('busqueda', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('busqueda', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_busqueda_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_busqueda_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_imp']))
    {
        $this->nm_new_label['tipo_imp'] = "Tipo impresión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_imp = $this->tipo_imp;
   $sStyleHidden_tipo_imp = '';
   if (isset($this->nmgp_cmp_hidden['tipo_imp']) && $this->nmgp_cmp_hidden['tipo_imp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_imp']);
       $sStyleHidden_tipo_imp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_imp = 'display: none;';
   $sStyleReadInp_tipo_imp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_imp']) && $this->nmgp_cmp_readonly['tipo_imp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_imp']);
       $sStyleReadLab_tipo_imp = '';
       $sStyleReadInp_tipo_imp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_imp']) && $this->nmgp_cmp_hidden['tipo_imp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_imp" value="<?php echo $this->form_encode_input($tipo_imp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_imp_line" id="hidden_field_data_tipo_imp" style="<?php echo $sStyleHidden_tipo_imp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_imp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_imp_label" style=""><span id="id_label_tipo_imp"><?php echo $this->nm_new_label['tipo_imp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_imp"]) &&  $this->nmgp_cmp_readonly["tipo_imp"] == "on") { 

 if ("1" == $this->tipo_imp) { $tipo_imp_look = "TICKET POS";} 
 if ("2" == $this->tipo_imp) { $tipo_imp_look = "HOJA PDF";} 
 if ("3" == $this->tipo_imp) { $tipo_imp_look = "TICKET POS 2";} 
?>
<input type="hidden" name="tipo_imp" value="<?php echo $this->form_encode_input($tipo_imp) . "\">" . $tipo_imp_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_imp) { $tipo_imp_look = "TICKET POS";} 
 if ("2" == $this->tipo_imp) { $tipo_imp_look = "HOJA PDF";} 
 if ("3" == $this->tipo_imp) { $tipo_imp_look = "TICKET POS 2";} 
?>
<span id="id_read_on_tipo_imp"  class="css_tipo_imp_line" style="<?php echo $sStyleReadLab_tipo_imp; ?>"><?php echo $this->form_format_readonly("tipo_imp", $this->form_encode_input($tipo_imp_look)); ?></span><span id="id_read_off_tipo_imp" class="css_read_off_tipo_imp css_tipo_imp_line" style="<?php echo $sStyleReadInp_tipo_imp; ?>"><div id="idAjaxRadio_tipo_imp" style="display: inline-block"  class="css_tipo_imp_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_imp_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp sc-ui-radio-tipo_imp" type=radio name="tipo_imp" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '1'; ?>
<?php  if ("1" == $this->tipo_imp)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_imp_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp sc-ui-radio-tipo_imp" type=radio name="tipo_imp" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '2'; ?>
<?php  if ("2" == $this->tipo_imp)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HOJA PDF</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_tipo_imp_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp sc-ui-radio-tipo_imp" type=radio name="tipo_imp" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp'][] = '3'; ?>
<?php  if ("3" == $this->tipo_imp)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS 2</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_imp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_imp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente']))
    {
        $this->nm_new_label['cliente'] = "Cliente x Defecto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cliente = $this->cliente;
   $sStyleHidden_cliente = '';
   if (isset($this->nmgp_cmp_hidden['cliente']) && $this->nmgp_cmp_hidden['cliente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cliente']);
       $sStyleHidden_cliente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cliente = 'display: none;';
   $sStyleReadInp_cliente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cliente']) && $this->nmgp_cmp_readonly['cliente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cliente']);
       $sStyleReadLab_cliente = '';
       $sStyleReadInp_cliente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cliente']) && $this->nmgp_cmp_hidden['cliente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cliente" value="<?php echo $this->form_encode_input($cliente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cliente_line" id="hidden_field_data_cliente" style="<?php echo $sStyleHidden_cliente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cliente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cliente_label" style=""><span id="id_label_cliente"><?php echo $this->nm_new_label['cliente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cliente"]) &&  $this->nmgp_cmp_readonly["cliente"] == "on") { 

 ?>
<input type="hidden" name="cliente" value="<?php echo $this->form_encode_input($cliente) . "\">" . $cliente . ""; ?>
<?php } else { ?>

<?php
$aRecData['cliente'] = $this->cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cliente])) ? $aLookup[0][$this->cliente] : $this->cliente;
$cliente_look = (isset($aLookup[0][$this->cliente])) ? $aLookup[0][$this->cliente] : $this->cliente;
?>
<span id="id_read_on_cliente" class="sc-ui-readonly-cliente css_cliente_line" style="<?php echo $sStyleReadLab_cliente; ?>"><?php echo $this->form_format_readonly("cliente", str_replace("<", "&lt;", $cliente_look)); ?></span><span id="id_read_off_cliente" class="css_read_off_cliente<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cliente; ?>">
 <input class="sc-js-input scFormObjectOdd css_cliente_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cliente" type=text name="cliente" value="<?php echo $this->form_encode_input($cliente) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=20 style="display: none" alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente'] = $this->cliente;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente), 1, -1) . "' ORDER BY identificacion, razon_social";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cliente'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cliente])) ? $aLookup[0][$this->cliente] : '';
$cliente_look = (isset($aLookup[0][$this->cliente])) ? $aLookup[0][$this->cliente] : '';
?>
<input type="text" id="id_ac_cliente" name="cliente_autocomp" class="scFormObjectOdd sc-ui-autocomp-cliente css_cliente_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cliente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cliente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_1']))
   {
       $this->nm_new_label['lista_1'] = "Lista Precio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_1 = $this->lista_1;
   $sStyleHidden_lista_1 = '';
   if (isset($this->nmgp_cmp_hidden['lista_1']) && $this->nmgp_cmp_hidden['lista_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_1']);
       $sStyleHidden_lista_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_1 = 'display: none;';
   $sStyleReadInp_lista_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_1']) && $this->nmgp_cmp_readonly['lista_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_1']);
       $sStyleReadLab_lista_1 = '';
       $sStyleReadInp_lista_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_1']) && $this->nmgp_cmp_hidden['lista_1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_1" value="<?php echo $this->form_encode_input($this->lista_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_1_line" id="hidden_field_data_lista_1" style="<?php echo $sStyleHidden_lista_1; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_1_label" style=""><span id="id_label_lista_1"><?php echo $this->nm_new_label['lista_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_1"]) &&  $this->nmgp_cmp_readonly["lista_1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'][] = $rs->fields[0];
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
   $lista_1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_1_1))
          {
              foreach ($this->lista_1_1 as $tmp_lista_1)
              {
                  if (trim($tmp_lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lista_1" value="<?php echo $this->form_encode_input($lista_1) . "\">" . $lista_1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lista_1();
   $x = 0 ; 
   $lista_1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_1_1))
          {
              foreach ($this->lista_1_1 as $tmp_lista_1)
              {
                  if (trim($tmp_lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lista_1_look))
          {
              $lista_1_look = $this->lista_1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lista_1\" class=\"css_lista_1_line\" style=\"" .  $sStyleReadLab_lista_1 . "\">" . $this->form_format_readonly("lista_1", $this->form_encode_input($lista_1_look)) . "</span><span id=\"id_read_off_lista_1\" class=\"css_read_off_lista_1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lista_1 . "\">";
   echo " <span id=\"idAjaxSelect_lista_1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lista_1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lista_1\" name=\"lista_1\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_1'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccionar...") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lista_1) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lista_1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_1_dumb = ('' == $sStyleHidden_lista_1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_1_dumb" style="<?php echo $sStyleHidden_lista_1_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">Funciones Venta Credito</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['funciones2']))
   {
       $this->nm_new_label['funciones2'] = "Funciones de la caja";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $funciones2 = $this->funciones2;
   $sStyleHidden_funciones2 = '';
   if (isset($this->nmgp_cmp_hidden['funciones2']) && $this->nmgp_cmp_hidden['funciones2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['funciones2']);
       $sStyleHidden_funciones2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_funciones2 = 'display: none;';
   $sStyleReadInp_funciones2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['funciones2']) && $this->nmgp_cmp_readonly['funciones2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['funciones2']);
       $sStyleReadLab_funciones2 = '';
       $sStyleReadInp_funciones2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['funciones2']) && $this->nmgp_cmp_hidden['funciones2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="funciones2" value="<?php echo $this->form_encode_input($this->funciones2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->funciones2_1 = explode(";", trim($this->funciones2));
  } 
  else
  {
      if (empty($this->funciones2))
      {
          $this->funciones2_1= array(); 
      } 
      else
      {
          $this->funciones2_1= $this->funciones2; 
          $this->funciones2= ""; 
          foreach ($this->funciones2_1 as $cada_funciones2)
          {
             if (!empty($funciones2))
             {
                 $this->funciones2.= ";"; 
             } 
             $this->funciones2.= $cada_funciones2; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_funciones2_line" id="hidden_field_data_funciones2" style="<?php echo $sStyleHidden_funciones2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_funciones2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_funciones2_label" style=""><span id="id_label_funciones2"><?php echo $this->nm_new_label['funciones2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["funciones2"]) &&  $this->nmgp_cmp_readonly["funciones2"] == "on") { 

$funciones2_look = "";
 if (in_array("C", $this->funciones2_1))  { $funciones2_look .= "COTIZAR<br />";} 
 if (in_array("F", $this->funciones2_1))  { $funciones2_look .= "FACTURAR<br />";} 
 if (in_array("S", $this->funciones2_1))  { $funciones2_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones2_1))  { $funciones2_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones2_1))  { $funciones2_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("Z", $this->funciones2_1))  { $funciones2_look .= "SERIALIZAR<br />";} 
 if (in_array("P", $this->funciones2_1))  { $funciones2_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones2_1))  { $funciones2_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones2_1))  { $funciones2_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones2_1))  { $funciones2_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones2_1))  { $funciones2_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones2_1))  { $funciones2_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones2_1))  { $funciones2_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("L", $this->funciones2_1))  { $funciones2_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones2_1))  { $funciones2_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones2_1))  { $funciones2_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones2_1))  { $funciones2_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones2_1))  { $funciones2_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones2_1))  { $funciones2_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("J", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones2_1))  { $funciones2_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("G", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones2_1))  { $funciones2_look .= "OBSEQUIO<br />";} 
 if (in_array("OC", $this->funciones2_1))  { $funciones2_look .= "OMITIR CUPO CREDITO<br />";} 
 if (in_array("I", $this->funciones2_1))  { $funciones2_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("FM", $this->funciones2_1))  { $funciones2_look .= "FACTURA x MANDANTE<br />";} 
 if (in_array("CR", $this->funciones2_1))  { $funciones2_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones2_1))  { $funciones2_look .= "CREA REMISION<br />";} 
 if (in_array("SSA", $this->funciones2_1))  { $funciones2_look .= "SALDOS X SEDE ACTUAL<br />";} 
 if (in_array("OCC", $this->funciones2_1))  { $funciones2_look .= "ORDEN COMPRA<br />";} 
 if (in_array("CN", $this->funciones2_1))  { $funciones2_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones2_1))  { $funciones2_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones2_1))  { $funciones2_look .= "SUPERMERCADO<br />";} 
 if (in_array("RIM", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR RETEICA MANUAL<br />";} 
 if (in_array("EPA", $this->funciones2_1))  { $funciones2_look .= "ENTREGA PARCIAL ARTICULOS<br />";} 
 if (in_array("NVC", $this->funciones2_1))  { $funciones2_look .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO<br />";} 
 if (in_array("LPC", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR LISTA PRECIO CLIENTE<br />";} 
 if (in_array("HUM", $this->funciones2_1))  { $funciones2_look .= "HABILITAR UNIDAD MEDIDA<br />";} 
 if (in_array("B", $this->funciones2_1))  { $funciones2_look .= "BASCULA<br />";} 
?>
<input type="hidden" name="funciones2" value="<?php echo $this->form_encode_input($funciones2) . "\">" . $funciones2_look . ""; ?>
<?php } else { ?>

<?php

$funciones2_look = "";
 if (in_array("C", $this->funciones2_1))  { $funciones2_look .= "COTIZAR<br />";} 
 if (in_array("F", $this->funciones2_1))  { $funciones2_look .= "FACTURAR<br />";} 
 if (in_array("S", $this->funciones2_1))  { $funciones2_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones2_1))  { $funciones2_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones2_1))  { $funciones2_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("Z", $this->funciones2_1))  { $funciones2_look .= "SERIALIZAR<br />";} 
 if (in_array("P", $this->funciones2_1))  { $funciones2_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones2_1))  { $funciones2_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones2_1))  { $funciones2_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones2_1))  { $funciones2_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones2_1))  { $funciones2_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones2_1))  { $funciones2_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones2_1))  { $funciones2_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("L", $this->funciones2_1))  { $funciones2_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones2_1))  { $funciones2_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones2_1))  { $funciones2_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones2_1))  { $funciones2_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones2_1))  { $funciones2_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones2_1))  { $funciones2_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("J", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones2_1))  { $funciones2_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("G", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones2_1))  { $funciones2_look .= "OBSEQUIO<br />";} 
 if (in_array("OC", $this->funciones2_1))  { $funciones2_look .= "OMITIR CUPO CREDITO<br />";} 
 if (in_array("I", $this->funciones2_1))  { $funciones2_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("FM", $this->funciones2_1))  { $funciones2_look .= "FACTURA x MANDANTE<br />";} 
 if (in_array("CR", $this->funciones2_1))  { $funciones2_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones2_1))  { $funciones2_look .= "CREA REMISION<br />";} 
 if (in_array("SSA", $this->funciones2_1))  { $funciones2_look .= "SALDOS X SEDE ACTUAL<br />";} 
 if (in_array("OCC", $this->funciones2_1))  { $funciones2_look .= "ORDEN COMPRA<br />";} 
 if (in_array("CN", $this->funciones2_1))  { $funciones2_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones2_1))  { $funciones2_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones2_1))  { $funciones2_look .= "SUPERMERCADO<br />";} 
 if (in_array("RIM", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR RETEICA MANUAL<br />";} 
 if (in_array("EPA", $this->funciones2_1))  { $funciones2_look .= "ENTREGA PARCIAL ARTICULOS<br />";} 
 if (in_array("NVC", $this->funciones2_1))  { $funciones2_look .= "NO VENDER AL COSTO PRODUCTOS SIN PRECIO<br />";} 
 if (in_array("LPC", $this->funciones2_1))  { $funciones2_look .= "MODIFICAR LISTA PRECIO CLIENTE<br />";} 
 if (in_array("HUM", $this->funciones2_1))  { $funciones2_look .= "HABILITAR UNIDAD MEDIDA<br />";} 
 if (in_array("B", $this->funciones2_1))  { $funciones2_look .= "BASCULA<br />";} 
?>
<span id="id_read_on_funciones2" class="css_funciones2_line" style="<?php echo $sStyleReadLab_funciones2; ?>"><?php echo $this->form_format_readonly("funciones2", $this->form_encode_input($funciones2_look)); ?></span><span id="id_read_off_funciones2" class="css_read_off_funciones2 css_funciones2_line" style="<?php echo $sStyleReadInp_funciones2; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_funciones2\" style=\"display: inline-block\" class=\"css_funciones2_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="C"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'C'; ?>
<?php  if (in_array("C", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="F"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'F'; ?>
<?php  if (in_array("F", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FACTURAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="S"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'S'; ?>
<?php  if (in_array("S", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="U"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'U'; ?>
<?php  if (in_array("U", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ACTUALIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="A"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'A'; ?>
<?php  if (in_array("A", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AGREGAR POR LISTA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="Z"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'Z'; ?>
<?php  if (in_array("Z", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SERIALIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-7"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="P"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'P'; ?>
<?php  if (in_array("P", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR PRECIO </label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-8"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="PZ"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'PZ'; ?>
<?php  if (in_array("PZ", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO HASTA COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-9"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="T"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'T'; ?>
<?php  if (in_array("T", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO DEBAJO COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-10"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="BC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'BC'; ?>
<?php  if (in_array("BC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">BLOQUEO PVP PROM. BAJO COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-11"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="H"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'H'; ?>
<?php  if (in_array("H", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR CANTIDAD</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-12"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="M"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'M'; ?>
<?php  if (in_array("M", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO x ITEM</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-13"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="DG"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'DG'; ?>
<?php  if (in_array("DG", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO GENERAL</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-14"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="L"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'L'; ?>
<?php  if (in_array("L", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">LINEA POR LINEA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-15"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="D"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'D'; ?>
<?php  if (in_array("D", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DEVOLUCION VENTA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-16"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="VP"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'VP'; ?>
<?php  if (in_array("VP", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR PRECIO COT</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-17"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="K"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'K'; ?>
<?php  if (in_array("K", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (FACT, COT)</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-18"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="RV"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'RV'; ?>
<?php  if (in_array("RV", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (REMISION)</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-19"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="KL"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'KL'; ?>
<?php  if (in_array("KL", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR SIN EXISTENCIA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-20"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="J"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'J'; ?>
<?php  if (in_array("J", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR FECHA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-21"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="O"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'O'; ?>
<?php  if (in_array("O", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DECIMALES EN PRECIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-22"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="G"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'G'; ?>
<?php  if (in_array("G", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR VENDEDOR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-23"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="OB"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OB'; ?>
<?php  if (in_array("OB", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">OBSEQUIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-24"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="OC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OC'; ?>
<?php  if (in_array("OC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">OMITIR CUPO CREDITO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-25"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="I"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'I'; ?>
<?php  if (in_array("I", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DETALLES CLIENTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-26"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="FM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'FM'; ?>
<?php  if (in_array("FM", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FACTURA x MANDANTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-27"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="CR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'CR'; ?>
<?php  if (in_array("CR", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR REMISION</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-28"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="EC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'EC'; ?>
<?php  if (in_array("EC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CREA REMISION</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-29"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="SSA"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'SSA'; ?>
<?php  if (in_array("SSA", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SALDOS X SEDE ACTUAL</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-30"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="OCC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'OCC'; ?>
<?php  if (in_array("OCC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ORDEN COMPRA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-31"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="CN"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'CN'; ?>
<?php  if (in_array("CN", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CAMBIAR NOMBRE ARTICULO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-32"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="HI"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'HI'; ?>
<?php  if (in_array("HI", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">IMP. COTIZACION COMPLETA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-33"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="SM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'SM'; ?>
<?php  if (in_array("SM", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SUPERMERCADO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-34"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="RIM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'RIM'; ?>
<?php  if (in_array("RIM", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR RETEICA MANUAL</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-35"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="EPA"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'EPA'; ?>
<?php  if (in_array("EPA", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ENTREGA PARCIAL ARTICULOS</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-36"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="NVC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'NVC'; ?>
<?php  if (in_array("NVC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO VENDER AL COSTO PRODUCTOS SIN PRECIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-37"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="LPC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'LPC'; ?>
<?php  if (in_array("LPC", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR LISTA PRECIO CLIENTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-38"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="HUM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'HUM'; ?>
<?php  if (in_array("HUM", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR UNIDAD MEDIDA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones2_line"><?php $tempOptionId = "id-opt-funciones2" . $sc_seq_vert . "-39"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones2 sc-ui-checkbox-funciones2" name="funciones2[]" value="B"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_funciones2'][] = 'B'; ?>
<?php  if (in_array("B", $this->funciones2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">BASCULA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_funciones2" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('funciones2', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('funciones2', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_funciones2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_funciones2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['busqueda2']))
   {
       $this->nm_new_label['busqueda2'] = "Criterios de busqueda";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $busqueda2 = $this->busqueda2;
   $sStyleHidden_busqueda2 = '';
   if (isset($this->nmgp_cmp_hidden['busqueda2']) && $this->nmgp_cmp_hidden['busqueda2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['busqueda2']);
       $sStyleHidden_busqueda2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_busqueda2 = 'display: none;';
   $sStyleReadInp_busqueda2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['busqueda2']) && $this->nmgp_cmp_readonly['busqueda2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['busqueda2']);
       $sStyleReadLab_busqueda2 = '';
       $sStyleReadInp_busqueda2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['busqueda2']) && $this->nmgp_cmp_hidden['busqueda2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="busqueda2" value="<?php echo $this->form_encode_input($this->busqueda2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->busqueda2_1 = explode(";", trim($this->busqueda2));
  } 
  else
  {
      if (empty($this->busqueda2))
      {
          $this->busqueda2_1= array(); 
      } 
      else
      {
          $this->busqueda2_1= $this->busqueda2; 
          $this->busqueda2= ""; 
          foreach ($this->busqueda2_1 as $cada_busqueda2)
          {
             if (!empty($busqueda2))
             {
                 $this->busqueda2.= ";"; 
             } 
             $this->busqueda2.= $cada_busqueda2; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_busqueda2_line" id="hidden_field_data_busqueda2" style="<?php echo $sStyleHidden_busqueda2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_busqueda2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_busqueda2_label" style=""><span id="id_label_busqueda2"><?php echo $this->nm_new_label['busqueda2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["busqueda2"]) &&  $this->nmgp_cmp_readonly["busqueda2"] == "on") { 

$busqueda2_look = "";
 if (in_array("referencia_anter", $this->busqueda2_1))  { $busqueda2_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda2_1))  { $busqueda2_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda2_1))  { $busqueda2_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda2_1))  { $busqueda2_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda2_1))  { $busqueda2_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda2_1))  { $busqueda2_look .= "Lote<br />";} 
?>
<input type="hidden" name="busqueda2" value="<?php echo $this->form_encode_input($busqueda2) . "\">" . $busqueda2_look . ""; ?>
<?php } else { ?>

<?php

$busqueda2_look = "";
 if (in_array("referencia_anter", $this->busqueda2_1))  { $busqueda2_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda2_1))  { $busqueda2_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda2_1))  { $busqueda2_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda2_1))  { $busqueda2_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda2_1))  { $busqueda2_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda2_1))  { $busqueda2_look .= "Lote<br />";} 
?>
<span id="id_read_on_busqueda2" class="css_busqueda2_line" style="<?php echo $sStyleReadLab_busqueda2; ?>"><?php echo $this->form_format_readonly("busqueda2", $this->form_encode_input($busqueda2_look)); ?></span><span id="id_read_off_busqueda2" class="css_read_off_busqueda2 css_busqueda2_line" style="<?php echo $sStyleReadInp_busqueda2; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_busqueda2\" style=\"display: inline-block\" class=\"css_busqueda2_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="referencia_anter"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'referencia_anter'; ?>
<?php  if (in_array("referencia_anter", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Referencia</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="codigo_bar"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'codigo_bar'; ?>
<?php  if (in_array("codigo_bar", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="nombre"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'nombre'; ?>
<?php  if (in_array("nombre", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Nombre</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="parte_numero"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = 'parte_numero'; ?>
<?php  if (in_array("parte_numero", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Parte numero</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = '(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')'; ?>
<?php  if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras proveedor</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda2_line"><?php $tempOptionId = "id-opt-busqueda2" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda2 sc-ui-checkbox-busqueda2" name="busqueda2[]" value="(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra='#id_art#' limit 1)"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_busqueda2'][] = '(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)'; ?>
<?php  if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda2_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Lote</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_busqueda2" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('busqueda2', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('busqueda2', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_busqueda2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_busqueda2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_imp2']))
    {
        $this->nm_new_label['tipo_imp2'] = "Tipo impresión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_imp2 = $this->tipo_imp2;
   $sStyleHidden_tipo_imp2 = '';
   if (isset($this->nmgp_cmp_hidden['tipo_imp2']) && $this->nmgp_cmp_hidden['tipo_imp2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_imp2']);
       $sStyleHidden_tipo_imp2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_imp2 = 'display: none;';
   $sStyleReadInp_tipo_imp2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_imp2']) && $this->nmgp_cmp_readonly['tipo_imp2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_imp2']);
       $sStyleReadLab_tipo_imp2 = '';
       $sStyleReadInp_tipo_imp2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_imp2']) && $this->nmgp_cmp_hidden['tipo_imp2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_imp2" value="<?php echo $this->form_encode_input($tipo_imp2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_imp2_line" id="hidden_field_data_tipo_imp2" style="<?php echo $sStyleHidden_tipo_imp2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_imp2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_imp2_label" style=""><span id="id_label_tipo_imp2"><?php echo $this->nm_new_label['tipo_imp2']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp2']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['php_cmp_required']['tipo_imp2'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_imp2"]) &&  $this->nmgp_cmp_readonly["tipo_imp2"] == "on") { 

 if ("1" == $this->tipo_imp2) { $tipo_imp2_look = "TICKET POS";} 
 if ("2" == $this->tipo_imp2) { $tipo_imp2_look = "HOJA PDF";} 
 if ("3" == $this->tipo_imp2) { $tipo_imp2_look = "TICKET POS 2";} 
?>
<input type="hidden" name="tipo_imp2" value="<?php echo $this->form_encode_input($tipo_imp2) . "\">" . $tipo_imp2_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_imp2) { $tipo_imp2_look = "TICKET POS";} 
 if ("2" == $this->tipo_imp2) { $tipo_imp2_look = "HOJA PDF";} 
 if ("3" == $this->tipo_imp2) { $tipo_imp2_look = "TICKET POS 2";} 
?>
<span id="id_read_on_tipo_imp2"  class="css_tipo_imp2_line" style="<?php echo $sStyleReadLab_tipo_imp2; ?>"><?php echo $this->form_format_readonly("tipo_imp2", $this->form_encode_input($tipo_imp2_look)); ?></span><span id="id_read_off_tipo_imp2" class="css_read_off_tipo_imp2 css_tipo_imp2_line" style="<?php echo $sStyleReadInp_tipo_imp2; ?>"><div id="idAjaxRadio_tipo_imp2" style="display: inline-block"  class="css_tipo_imp2_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_imp2_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp2" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp2 sc-ui-radio-tipo_imp2" type=radio name="tipo_imp2" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '1'; ?>
<?php  if ("1" == $this->tipo_imp2)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_imp2_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp2" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp2 sc-ui-radio-tipo_imp2" type=radio name="tipo_imp2" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '2'; ?>
<?php  if ("2" == $this->tipo_imp2)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HOJA PDF</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_tipo_imp2_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_imp2" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_imp2 sc-ui-radio-tipo_imp2" type=radio name="tipo_imp2" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_tipo_imp2'][] = '3'; ?>
<?php  if ("3" == $this->tipo_imp2)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS 2</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_imp2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_imp2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta_reserva']))
   {
       $this->nm_new_label['cuenta_reserva'] = "Cuenta Reserva";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta_reserva = $this->cuenta_reserva;
   $sStyleHidden_cuenta_reserva = '';
   if (isset($this->nmgp_cmp_hidden['cuenta_reserva']) && $this->nmgp_cmp_hidden['cuenta_reserva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta_reserva']);
       $sStyleHidden_cuenta_reserva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta_reserva = 'display: none;';
   $sStyleReadInp_cuenta_reserva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta_reserva']) && $this->nmgp_cmp_readonly['cuenta_reserva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta_reserva']);
       $sStyleReadLab_cuenta_reserva = '';
       $sStyleReadInp_cuenta_reserva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta_reserva']) && $this->nmgp_cmp_hidden['cuenta_reserva'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cuenta_reserva" value="<?php echo $this->form_encode_input($this->cuenta_reserva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_reserva_line" id="hidden_field_data_cuenta_reserva" style="<?php echo $sStyleHidden_cuenta_reserva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_reserva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_reserva_label" style=""><span id="id_label_cuenta_reserva"><?php echo $this->nm_new_label['cuenta_reserva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_reserva"]) &&  $this->nmgp_cmp_readonly["cuenta_reserva"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where (movimiento = 16 or movimiento = 2) ORDER BY tipo_cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'][] = $rs->fields[0];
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
   $cuenta_reserva_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_reserva_1))
          {
              foreach ($this->cuenta_reserva_1 as $tmp_cuenta_reserva)
              {
                  if (trim($tmp_cuenta_reserva) === trim($cadaselect[1])) { $cuenta_reserva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_reserva) === trim($cadaselect[1])) { $cuenta_reserva_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cuenta_reserva" value="<?php echo $this->form_encode_input($cuenta_reserva) . "\">" . $cuenta_reserva_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cuenta_reserva();
   $x = 0 ; 
   $cuenta_reserva_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_reserva_1))
          {
              foreach ($this->cuenta_reserva_1 as $tmp_cuenta_reserva)
              {
                  if (trim($tmp_cuenta_reserva) === trim($cadaselect[1])) { $cuenta_reserva_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta_reserva) === trim($cadaselect[1])) { $cuenta_reserva_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cuenta_reserva_look))
          {
              $cuenta_reserva_look = $this->cuenta_reserva;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cuenta_reserva\" class=\"css_cuenta_reserva_line\" style=\"" .  $sStyleReadLab_cuenta_reserva . "\">" . $this->form_format_readonly("cuenta_reserva", $this->form_encode_input($cuenta_reserva_look)) . "</span><span id=\"id_read_off_cuenta_reserva\" class=\"css_read_off_cuenta_reserva" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cuenta_reserva . "\">";
   echo " <span id=\"idAjaxSelect_cuenta_reserva\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_reserva_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cuenta_reserva\" name=\"cuenta_reserva\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cuenta_reserva'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cuenta_reserva) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cuenta_reserva)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_reserva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_reserva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_2']))
   {
       $this->nm_new_label['lista_2'] = "Lista Precio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_2 = $this->lista_2;
   $sStyleHidden_lista_2 = '';
   if (isset($this->nmgp_cmp_hidden['lista_2']) && $this->nmgp_cmp_hidden['lista_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_2']);
       $sStyleHidden_lista_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_2 = 'display: none;';
   $sStyleReadInp_lista_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_2']) && $this->nmgp_cmp_readonly['lista_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_2']);
       $sStyleReadLab_lista_2 = '';
       $sStyleReadInp_lista_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_2']) && $this->nmgp_cmp_hidden['lista_2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_2" value="<?php echo $this->form_encode_input($this->lista_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_2_line" id="hidden_field_data_lista_2" style="<?php echo $sStyleHidden_lista_2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_2_label" style=""><span id="id_label_lista_2"><?php echo $this->nm_new_label['lista_2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_2"]) &&  $this->nmgp_cmp_readonly["lista_2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();


   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'][] = $rs->fields[0];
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
   $lista_2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_2_1))
          {
              foreach ($this->lista_2_1 as $tmp_lista_2)
              {
                  if (trim($tmp_lista_2) === trim($cadaselect[1])) { $lista_2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_2) === trim($cadaselect[1])) { $lista_2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lista_2" value="<?php echo $this->form_encode_input($lista_2) . "\">" . $lista_2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lista_2();
   $x = 0 ; 
   $lista_2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_2_1))
          {
              foreach ($this->lista_2_1 as $tmp_lista_2)
              {
                  if (trim($tmp_lista_2) === trim($cadaselect[1])) { $lista_2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_2) === trim($cadaselect[1])) { $lista_2_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lista_2_look))
          {
              $lista_2_look = $this->lista_2;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lista_2\" class=\"css_lista_2_line\" style=\"" .  $sStyleReadLab_lista_2 . "\">" . $this->form_format_readonly("lista_2", $this->form_encode_input($lista_2_look)) . "</span><span id=\"id_read_off_lista_2\" class=\"css_read_off_lista_2" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lista_2 . "\">";
   echo " <span id=\"idAjaxSelect_lista_2\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lista_2_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lista_2\" name=\"lista_2\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_lista_2'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccionar ...") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lista_2) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lista_2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_2_dumb = ('' == $sStyleHidden_lista_2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_2_dumb" style="<?php echo $sStyleHidden_lista_2_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">Parametros Descuadre Caja</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['t_faltante']))
    {
        $this->nm_new_label['t_faltante'] = "Tercero Faltante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $t_faltante = $this->t_faltante;
   $sStyleHidden_t_faltante = '';
   if (isset($this->nmgp_cmp_hidden['t_faltante']) && $this->nmgp_cmp_hidden['t_faltante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['t_faltante']);
       $sStyleHidden_t_faltante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_t_faltante = 'display: none;';
   $sStyleReadInp_t_faltante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['t_faltante']) && $this->nmgp_cmp_readonly['t_faltante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['t_faltante']);
       $sStyleReadLab_t_faltante = '';
       $sStyleReadInp_t_faltante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['t_faltante']) && $this->nmgp_cmp_hidden['t_faltante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="t_faltante" value="<?php echo $this->form_encode_input($t_faltante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_t_faltante_line" id="hidden_field_data_t_faltante" style="<?php echo $sStyleHidden_t_faltante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_t_faltante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_t_faltante_label" style=""><span id="id_label_t_faltante"><?php echo $this->nm_new_label['t_faltante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["t_faltante"]) &&  $this->nmgp_cmp_readonly["t_faltante"] == "on") { 

 ?>
<input type="hidden" name="t_faltante" value="<?php echo $this->form_encode_input($t_faltante) . "\">" . $t_faltante . ""; ?>
<?php } else { ?>

<?php
$aRecData['t_faltante'] = $this->t_faltante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_t_faltante])) ? $aLookup[0][$unformatted_value_t_faltante] : $this->t_faltante;
$t_faltante_look = (isset($aLookup[0][$unformatted_value_t_faltante])) ? $aLookup[0][$unformatted_value_t_faltante] : $this->t_faltante;
?>
<span id="id_read_on_t_faltante" class="sc-ui-readonly-t_faltante css_t_faltante_line" style="<?php echo $sStyleReadLab_t_faltante; ?>"><?php echo $this->form_format_readonly("t_faltante", str_replace("<", "&lt;", $t_faltante_look)); ?></span><span id="id_read_off_t_faltante" class="css_read_off_t_faltante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_t_faltante; ?>">
 <input class="sc-js-input scFormObjectOdd css_t_faltante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_t_faltante" type=text name="t_faltante" value="<?php echo $this->form_encode_input($t_faltante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['t_faltante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['t_faltante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['t_faltante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['t_faltante'] = $this->t_faltante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_faltante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante && '' != $this->t_faltante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_faltante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_t_faltante])) ? $aLookup[0][$unformatted_value_t_faltante] : '';
$t_faltante_look = (isset($aLookup[0][$unformatted_value_t_faltante])) ? $aLookup[0][$unformatted_value_t_faltante] : '';
?>
<input type="text" id="id_ac_t_faltante" name="t_faltante_autocomp" class="scFormObjectOdd sc-ui-autocomp-t_faltante css_t_faltante_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['t_faltante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['t_faltante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['t_faltante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_t_faltante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_t_faltante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cc_faltante']))
    {
        $this->nm_new_label['cc_faltante'] = "Cuenta contable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cc_faltante = $this->cc_faltante;
   $sStyleHidden_cc_faltante = '';
   if (isset($this->nmgp_cmp_hidden['cc_faltante']) && $this->nmgp_cmp_hidden['cc_faltante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cc_faltante']);
       $sStyleHidden_cc_faltante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cc_faltante = 'display: none;';
   $sStyleReadInp_cc_faltante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cc_faltante']) && $this->nmgp_cmp_readonly['cc_faltante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cc_faltante']);
       $sStyleReadLab_cc_faltante = '';
       $sStyleReadInp_cc_faltante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cc_faltante']) && $this->nmgp_cmp_hidden['cc_faltante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cc_faltante" value="<?php echo $this->form_encode_input($cc_faltante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cc_faltante_line" id="hidden_field_data_cc_faltante" style="<?php echo $sStyleHidden_cc_faltante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cc_faltante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cc_faltante_label" style=""><span id="id_label_cc_faltante"><?php echo $this->nm_new_label['cc_faltante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cc_faltante"]) &&  $this->nmgp_cmp_readonly["cc_faltante"] == "on") { 

 ?>
<input type="hidden" name="cc_faltante" value="<?php echo $this->form_encode_input($cc_faltante) . "\">" . $cc_faltante . ""; ?>
<?php } else { ?>

<?php
$aRecData['cc_faltante'] = $this->cc_faltante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_faltante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_faltante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cc_faltante])) ? $aLookup[0][$unformatted_value_cc_faltante] : $this->cc_faltante;
$cc_faltante_look = (isset($aLookup[0][$unformatted_value_cc_faltante])) ? $aLookup[0][$unformatted_value_cc_faltante] : $this->cc_faltante;
?>
<span id="id_read_on_cc_faltante" class="sc-ui-readonly-cc_faltante css_cc_faltante_line" style="<?php echo $sStyleReadLab_cc_faltante; ?>"><?php echo $this->form_format_readonly("cc_faltante", str_replace("<", "&lt;", $cc_faltante_look)); ?></span><span id="id_read_off_cc_faltante" class="css_read_off_cc_faltante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cc_faltante; ?>">
 <input class="sc-js-input scFormObjectOdd css_cc_faltante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cc_faltante" type=text name="cc_faltante" value="<?php echo $this->form_encode_input($cc_faltante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cc_faltante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cc_faltante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cc_faltante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cc_faltante'] = $this->cc_faltante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_faltante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_faltante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_faltante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_faltante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cc_faltante])) ? $aLookup[0][$unformatted_value_cc_faltante] : '';
$cc_faltante_look = (isset($aLookup[0][$unformatted_value_cc_faltante])) ? $aLookup[0][$unformatted_value_cc_faltante] : '';
?>
<input type="text" id="id_ac_cc_faltante" name="cc_faltante_autocomp" class="scFormObjectOdd sc-ui-autocomp-cc_faltante css_cc_faltante_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cc_faltante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cc_faltante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cc_faltante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cc_faltante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cc_faltante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['faltante']))
    {
        $this->nm_new_label['faltante'] = "Desea hacer egreso automático";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $faltante = $this->faltante;
   $sStyleHidden_faltante = '';
   if (isset($this->nmgp_cmp_hidden['faltante']) && $this->nmgp_cmp_hidden['faltante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['faltante']);
       $sStyleHidden_faltante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_faltante = 'display: none;';
   $sStyleReadInp_faltante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['faltante']) && $this->nmgp_cmp_readonly['faltante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['faltante']);
       $sStyleReadLab_faltante = '';
       $sStyleReadInp_faltante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['faltante']) && $this->nmgp_cmp_hidden['faltante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="faltante" value="<?php echo $this->form_encode_input($faltante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_faltante_line" id="hidden_field_data_faltante" style="<?php echo $sStyleHidden_faltante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_faltante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_faltante_label" style=""><span id="id_label_faltante"><?php echo $this->nm_new_label['faltante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["faltante"]) &&  $this->nmgp_cmp_readonly["faltante"] == "on") { 

 if ("0" == $this->faltante) { $faltante_look = "NO";} 
 if ("1" == $this->faltante) { $faltante_look = "SI";} 
?>
<input type="hidden" name="faltante" value="<?php echo $this->form_encode_input($faltante) . "\">" . $faltante_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->faltante) { $faltante_look = "NO";} 
 if ("1" == $this->faltante) { $faltante_look = "SI";} 
?>
<span id="id_read_on_faltante"  class="css_faltante_line" style="<?php echo $sStyleReadLab_faltante; ?>"><?php echo $this->form_format_readonly("faltante", $this->form_encode_input($faltante_look)); ?></span><span id="id_read_off_faltante" class="css_read_off_faltante css_faltante_line" style="<?php echo $sStyleReadInp_faltante; ?>"><div id="idAjaxRadio_faltante" style="display: inline-block"  class="css_faltante_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_faltante_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-faltante" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-faltante sc-ui-radio-faltante" type=radio name="faltante" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante'][] = '0'; ?>
<?php  if ("0" == $this->faltante)  { echo " checked" ;} ?>  onClick="do_ajax_form_ptv_mob_event_faltante_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_faltante_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-faltante" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-faltante sc-ui-radio-faltante" type=radio name="faltante" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_faltante'][] = '1'; ?>
<?php  if ("1" == $this->faltante)  { echo " checked" ;} ?>  onClick="do_ajax_form_ptv_mob_event_faltante_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_faltante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_faltante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['t_sobrante']))
    {
        $this->nm_new_label['t_sobrante'] = "Tercero Sobrante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $t_sobrante = $this->t_sobrante;
   $sStyleHidden_t_sobrante = '';
   if (isset($this->nmgp_cmp_hidden['t_sobrante']) && $this->nmgp_cmp_hidden['t_sobrante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['t_sobrante']);
       $sStyleHidden_t_sobrante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_t_sobrante = 'display: none;';
   $sStyleReadInp_t_sobrante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['t_sobrante']) && $this->nmgp_cmp_readonly['t_sobrante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['t_sobrante']);
       $sStyleReadLab_t_sobrante = '';
       $sStyleReadInp_t_sobrante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['t_sobrante']) && $this->nmgp_cmp_hidden['t_sobrante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="t_sobrante" value="<?php echo $this->form_encode_input($t_sobrante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_t_sobrante_line" id="hidden_field_data_t_sobrante" style="<?php echo $sStyleHidden_t_sobrante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_t_sobrante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_t_sobrante_label" style=""><span id="id_label_t_sobrante"><?php echo $this->nm_new_label['t_sobrante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["t_sobrante"]) &&  $this->nmgp_cmp_readonly["t_sobrante"] == "on") { 

 ?>
<input type="hidden" name="t_sobrante" value="<?php echo $this->form_encode_input($t_sobrante) . "\">" . $t_sobrante . ""; ?>
<?php } else { ?>

<?php
$aRecData['t_sobrante'] = $this->t_sobrante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_t_sobrante])) ? $aLookup[0][$unformatted_value_t_sobrante] : $this->t_sobrante;
$t_sobrante_look = (isset($aLookup[0][$unformatted_value_t_sobrante])) ? $aLookup[0][$unformatted_value_t_sobrante] : $this->t_sobrante;
?>
<span id="id_read_on_t_sobrante" class="sc-ui-readonly-t_sobrante css_t_sobrante_line" style="<?php echo $sStyleReadLab_t_sobrante; ?>"><?php echo $this->form_format_readonly("t_sobrante", str_replace("<", "&lt;", $t_sobrante_look)); ?></span><span id="id_read_off_t_sobrante" class="css_read_off_t_sobrante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_t_sobrante; ?>">
 <input class="sc-js-input scFormObjectOdd css_t_sobrante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_t_sobrante" type=text name="t_sobrante" value="<?php echo $this->form_encode_input($t_sobrante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['t_sobrante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['t_sobrante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['t_sobrante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['t_sobrante'] = $this->t_sobrante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("t_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $funciones2_val_str = "''";
   if (!empty($this->funciones2))
   {
       if (is_array($this->funciones2))
       {
           $Tmp_array = $this->funciones2;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones2);
       }
       $funciones2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones2_val_str)
          {
             $funciones2_val_str .= ", ";
          }
          $funciones2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda2_val_str = "''";
   if (!empty($this->busqueda2))
   {
       if (is_array($this->busqueda2))
       {
           $Tmp_array = $this->busqueda2;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda2);
       }
       $busqueda2_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda2_val_str)
          {
             $busqueda2_val_str .= ", ";
          }
          $busqueda2_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $anular_factu_ante_val_str = "";
   if (!empty($this->anular_factu_ante))
   {
       if (is_array($this->anular_factu_ante))
       {
           $Tmp_array = $this->anular_factu_ante;
       }
       else
       {
           $Tmp_array = explode(";", $this->anular_factu_ante);
       }
       $anular_factu_ante_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $anular_factu_ante_val_str)
          {
             $anular_factu_ante_val_str .= ", ";
          }
          $anular_factu_ante_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->t_sobrante), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante && '' != $this->t_sobrante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_t_sobrante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_t_sobrante])) ? $aLookup[0][$unformatted_value_t_sobrante] : '';
$t_sobrante_look = (isset($aLookup[0][$unformatted_value_t_sobrante])) ? $aLookup[0][$unformatted_value_t_sobrante] : '';
?>
<input type="text" id="id_ac_t_sobrante" name="t_sobrante_autocomp" class="scFormObjectOdd sc-ui-autocomp-t_sobrante css_t_sobrante_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['t_sobrante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['t_sobrante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['t_sobrante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_t_sobrante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_t_sobrante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cc_sobrante']))
    {
        $this->nm_new_label['cc_sobrante'] = "Cuenta contable";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cc_sobrante = $this->cc_sobrante;
   $sStyleHidden_cc_sobrante = '';
   if (isset($this->nmgp_cmp_hidden['cc_sobrante']) && $this->nmgp_cmp_hidden['cc_sobrante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cc_sobrante']);
       $sStyleHidden_cc_sobrante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cc_sobrante = 'display: none;';
   $sStyleReadInp_cc_sobrante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cc_sobrante']) && $this->nmgp_cmp_readonly['cc_sobrante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cc_sobrante']);
       $sStyleReadLab_cc_sobrante = '';
       $sStyleReadInp_cc_sobrante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cc_sobrante']) && $this->nmgp_cmp_hidden['cc_sobrante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cc_sobrante" value="<?php echo $this->form_encode_input($cc_sobrante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cc_sobrante_line" id="hidden_field_data_cc_sobrante" style="<?php echo $sStyleHidden_cc_sobrante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cc_sobrante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cc_sobrante_label" style=""><span id="id_label_cc_sobrante"><?php echo $this->nm_new_label['cc_sobrante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cc_sobrante"]) &&  $this->nmgp_cmp_readonly["cc_sobrante"] == "on") { 

 ?>
<input type="hidden" name="cc_sobrante" value="<?php echo $this->form_encode_input($cc_sobrante) . "\">" . $cc_sobrante . ""; ?>
<?php } else { ?>

<?php
$aRecData['cc_sobrante'] = $this->cc_sobrante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_sobrante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_sobrante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cc_sobrante])) ? $aLookup[0][$unformatted_value_cc_sobrante] : $this->cc_sobrante;
$cc_sobrante_look = (isset($aLookup[0][$unformatted_value_cc_sobrante])) ? $aLookup[0][$unformatted_value_cc_sobrante] : $this->cc_sobrante;
?>
<span id="id_read_on_cc_sobrante" class="sc-ui-readonly-cc_sobrante css_cc_sobrante_line" style="<?php echo $sStyleReadLab_cc_sobrante; ?>"><?php echo $this->form_format_readonly("cc_sobrante", str_replace("<", "&lt;", $cc_sobrante_look)); ?></span><span id="id_read_off_cc_sobrante" class="css_read_off_cc_sobrante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cc_sobrante; ?>">
 <input class="sc-js-input scFormObjectOdd css_cc_sobrante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cc_sobrante" type=text name="cc_sobrante" value="<?php echo $this->form_encode_input($cc_sobrante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cc_sobrante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cc_sobrante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cc_sobrante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cc_sobrante'] = $this->cc_sobrante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'] = array(); 
    }

   $old_value_cta_contable = $this->cta_contable;
   $old_value_id_caja_ptv = $this->id_caja_ptv;
   $old_value_t_faltante = $this->t_faltante;
   $old_value_cc_faltante = $this->cc_faltante;
   $old_value_t_sobrante = $this->t_sobrante;
   $old_value_cc_sobrante = $this->cc_sobrante;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("cc_sobrante");

   $unformatted_value_cta_contable = $this->cta_contable;
   $unformatted_value_id_caja_ptv = $this->id_caja_ptv;
   $unformatted_value_t_faltante = $this->t_faltante;
   $unformatted_value_cc_faltante = $this->cc_faltante;
   $unformatted_value_t_sobrante = $this->t_sobrante;
   $unformatted_value_cc_sobrante = $this->cc_sobrante;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '') AND id_puc = " . substr($this->Db->qstr($this->cc_sobrante), 1, -1) . " ORDER BY cuenta";

   $this->cta_contable = $old_value_cta_contable;
   $this->id_caja_ptv = $old_value_id_caja_ptv;
   $this->t_faltante = $old_value_t_faltante;
   $this->cc_faltante = $old_value_cc_faltante;
   $this->t_sobrante = $old_value_t_sobrante;
   $this->cc_sobrante = $old_value_cc_sobrante;

   if ('' != $this->cc_sobrante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_cc_sobrante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cc_sobrante])) ? $aLookup[0][$unformatted_value_cc_sobrante] : '';
$cc_sobrante_look = (isset($aLookup[0][$unformatted_value_cc_sobrante])) ? $aLookup[0][$unformatted_value_cc_sobrante] : '';
?>
<input type="text" id="id_ac_cc_sobrante" name="cc_sobrante_autocomp" class="scFormObjectOdd sc-ui-autocomp-cc_sobrante css_cc_sobrante_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cc_sobrante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cc_sobrante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cc_sobrante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cc_sobrante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cc_sobrante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sobrante']))
    {
        $this->nm_new_label['sobrante'] = "Desea hacer ingreso automático";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sobrante = $this->sobrante;
   $sStyleHidden_sobrante = '';
   if (isset($this->nmgp_cmp_hidden['sobrante']) && $this->nmgp_cmp_hidden['sobrante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sobrante']);
       $sStyleHidden_sobrante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sobrante = 'display: none;';
   $sStyleReadInp_sobrante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sobrante']) && $this->nmgp_cmp_readonly['sobrante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sobrante']);
       $sStyleReadLab_sobrante = '';
       $sStyleReadInp_sobrante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sobrante']) && $this->nmgp_cmp_hidden['sobrante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sobrante" value="<?php echo $this->form_encode_input($sobrante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sobrante_line" id="hidden_field_data_sobrante" style="<?php echo $sStyleHidden_sobrante; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sobrante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sobrante_label" style=""><span id="id_label_sobrante"><?php echo $this->nm_new_label['sobrante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sobrante"]) &&  $this->nmgp_cmp_readonly["sobrante"] == "on") { 

 if ("0" == $this->sobrante) { $sobrante_look = "NO";} 
 if ("1" == $this->sobrante) { $sobrante_look = "SI";} 
?>
<input type="hidden" name="sobrante" value="<?php echo $this->form_encode_input($sobrante) . "\">" . $sobrante_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->sobrante) { $sobrante_look = "NO";} 
 if ("1" == $this->sobrante) { $sobrante_look = "SI";} 
?>
<span id="id_read_on_sobrante"  class="css_sobrante_line" style="<?php echo $sStyleReadLab_sobrante; ?>"><?php echo $this->form_format_readonly("sobrante", $this->form_encode_input($sobrante_look)); ?></span><span id="id_read_off_sobrante" class="css_read_off_sobrante css_sobrante_line" style="<?php echo $sStyleReadInp_sobrante; ?>"><div id="idAjaxRadio_sobrante" style="display: inline-block"  class="css_sobrante_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sobrante_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-sobrante" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-sobrante sc-ui-radio-sobrante" type=radio name="sobrante" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante'][] = '0'; ?>
<?php  if ("0" == $this->sobrante)  { echo " checked" ;} ?>  onClick="do_ajax_form_ptv_mob_event_sobrante_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_sobrante_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-sobrante" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-sobrante sc-ui-radio-sobrante" type=radio name="sobrante" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['Lookup_sobrante'][] = '1'; ?>
<?php  if ("1" == $this->sobrante)  { echo " checked" ;} ?>  onClick="do_ajax_form_ptv_mob_event_sobrante_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sobrante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sobrante_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-26", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-28", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_ptv_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_ptv_mob");
 parent.scAjaxDetailHeight("form_ptv_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_ptv_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_ptv_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['sc_modal'])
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
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-16").length && $("#sc_b_new_t.sc-unique-btn-16").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-17").length && $("#sc_b_ins_t.sc-unique-btn-17").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-18").length && $("#sc_b_sai_t.sc-unique-btn-18").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-19").length && $("#sc_b_upd_t.sc-unique-btn-19").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_ptv_mob']['buttonStatus'] = $this->nmgp_botoes;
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
