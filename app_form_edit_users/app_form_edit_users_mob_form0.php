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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Nuevo usuario"); } else { echo strip_tags("Actualizar usuario"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>app_form_edit_users/app_form_edit_users_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("app_form_edit_users_mob_sajax_js.php");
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
     if (F_name == "pswd")
     {
        $('input[name="pswd"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="pswd"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="pswd"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('app_form_edit_users_mob_jquery.php');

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

  $("#hidden_bloco_0,#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5,#hidden_bloco_6,#hidden_bloco_7,#hidden_bloco_8").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
    "hidden_bloco_0": true,
    "hidden_bloco_1": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": false,
    "hidden_bloco_6": false,
    "hidden_bloco_7": true,
    "hidden_bloco_8": true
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


  $(".sc-ui-autocomp-name", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "name" != sId ? sId.substr(4) : "";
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
   ajax: {
    url: "app_form_edit_users_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_name",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "name" != sId ? sId.substr(4) : "";
   sc_app_form_edit_users_mob_name_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-prefijo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "prefijo" != sId ? sId.substr(7) : "";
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
   width: "320px",
   ajax: {
    url: "app_form_edit_users_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_prefijo",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "prefijo" != sId ? sId.substr(7) : "";
   sc_app_form_edit_users_mob_prefijo_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-nom_ext", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "nom_ext" != sId ? sId.substr(7) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_app_form_edit_users_mob_event_nom_ext_onchange) { do_ajax_app_form_edit_users_mob_event_nom_ext_onchange(sRow); }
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
     url: "app_form_edit_users_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_nom_ext",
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
   change: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nom_ext' != sId ? sId.substr(7) : '';
    if ("" == $(this).val()) {
     do_ajax_app_form_edit_users_mob_event_nom_ext_onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nom_ext' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'nom_ext' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_app_form_edit_users_mob_event_nom_ext_onchange(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_nom_ext", elem).on("focus", function() {
    $("#id_sc_field_nom_ext").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_nom_ext").trigger("blur");
  });

  $(".sc-ui-autocomp-cliente_default", elem).on("focus", function() {
  }).on("blur", function() {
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
    url: "app_form_edit_users_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cliente_default",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "cliente_default" != sId ? sId.substr(15) : "";
   sc_app_form_edit_users_mob_cliente_default_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['app_form_edit_users']['error_buffer']) && '' != $_SESSION['scriptcase']['app_form_edit_users']['error_buffer'])
{
    echo $_SESSION['scriptcase']['app_form_edit_users']['error_buffer'];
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
 include_once("app_form_edit_users_mob_js0.php");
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
               action="app_form_edit_users_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['app_form_edit_users_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['app_form_edit_users_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable scFormToastTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle scFormToastTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?>ERROR</td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<style>
#lin1_col1 { padding-left:9px; padding-top:7px;  height:27px; overflow:hidden; text-align:left;}			 
#lin1_col2 { padding-right:9px; padding-top:7px; height:27px; text-align:right; overflow:hidden;   font-size:12px; font-weight:normal;}
</style>

<div style="width: 100%">
 <div class="scFormHeader" style="height:11px; display: block; border-width:0px; "></div>
 <div style="height:37px; background-color:#FFFFFF; border-width:0px 0px 1px 0px;  border-style: dashed; border-color:#ddd; display: block">
 	<table style="width:100%; border-collapse:collapse; padding:0;">
    	<tr>
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Nuevo usuario"; } else { echo "Actualizar usuario"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-8", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Enter)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-11", "", "");?>
 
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
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "app_form_edit_users_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'app_form_edit_users_mob_form0' => array(
            'title' => "Datos Principales",
            'class' => $nmgp_num_form == "app_form_edit_users_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'app_form_edit_users_mob_form1' => array(
            'title' => "Parametros Cotización / V.Credito",
            'class' => $nmgp_num_form == "app_form_edit_users_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos Principales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['app_form_edit_users_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Parametros Cotización / V.Credito' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['app_form_edit_users_mob_form1']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["app_form_edit_users_mob_form0"]['class'];
?>
   <li id="id_app_form_edit_users_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('app_form_edit_users_mob_form0')">
     Datos Principales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["app_form_edit_users_mob_form1"]['class'];
?>
   <li id="id_app_form_edit_users_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('app_form_edit_users_mob_form1')">
     Parametros Cotización / V.Credito
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="app_form_edit_users_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Info. de usuario<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['int_ext']))
   {
       $this->nm_new_label['int_ext'] = "Tipo de usuario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $int_ext = $this->int_ext;
   $sStyleHidden_int_ext = '';
   if (isset($this->nmgp_cmp_hidden['int_ext']) && $this->nmgp_cmp_hidden['int_ext'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['int_ext']);
       $sStyleHidden_int_ext = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_int_ext = 'display: none;';
   $sStyleReadInp_int_ext = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['int_ext']) && $this->nmgp_cmp_readonly['int_ext'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['int_ext']);
       $sStyleReadLab_int_ext = '';
       $sStyleReadInp_int_ext = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['int_ext']) && $this->nmgp_cmp_hidden['int_ext'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="int_ext" value="<?php echo $this->form_encode_input($this->int_ext) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_int_ext_line" id="hidden_field_data_int_ext" style="<?php echo $sStyleHidden_int_ext; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_int_ext_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_int_ext_label" style=""><span id="id_label_int_ext"><?php echo $this->nm_new_label['int_ext']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['int_ext']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['int_ext'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["int_ext"]) &&  $this->nmgp_cmp_readonly["int_ext"] == "on") { 

$int_ext_look = "";
 if ($this->int_ext == "0") { $int_ext_look .= "Empleado" ;} 
 if ($this->int_ext == "1") { $int_ext_look .= "Externo" ;} 
 if (empty($int_ext_look)) { $int_ext_look = $this->int_ext; }
?>
<input type="hidden" name="int_ext" value="<?php echo $this->form_encode_input($int_ext) . "\">" . $int_ext_look . ""; ?>
<?php } else { ?>
<?php

$int_ext_look = "";
 if ($this->int_ext == "0") { $int_ext_look .= "Empleado" ;} 
 if ($this->int_ext == "1") { $int_ext_look .= "Externo" ;} 
 if (empty($int_ext_look)) { $int_ext_look = $this->int_ext; }
?>
<span id="id_read_on_int_ext" class="css_int_ext_line"  style="<?php echo $sStyleReadLab_int_ext; ?>"><?php echo $this->form_format_readonly("int_ext", $this->form_encode_input($int_ext_look)); ?></span><span id="id_read_off_int_ext" class="css_read_off_int_ext<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_int_ext; ?>">
 <span id="idAjaxSelect_int_ext" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_int_ext_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_int_ext" name="int_ext" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->int_ext == "0") { echo " selected" ;} ?>>Empleado</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_int_ext'][] = '0'; ?>
 <option  value="1" <?php  if ($this->int_ext == "1") { echo " selected" ;} ?>>Externo</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_int_ext'][] = '1'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_int_ext_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_int_ext_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['name']))
    {
        $this->nm_new_label['name'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $name = $this->name;
   $sStyleHidden_name = '';
   if (isset($this->nmgp_cmp_hidden['name']) && $this->nmgp_cmp_hidden['name'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['name']);
       $sStyleHidden_name = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_name = 'display: none;';
   $sStyleReadInp_name = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['name']) && $this->nmgp_cmp_readonly['name'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['name']);
       $sStyleReadLab_name = '';
       $sStyleReadInp_name = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['name']) && $this->nmgp_cmp_hidden['name'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="name" value="<?php echo $this->form_encode_input($name) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_name_line" id="hidden_field_data_name" style="<?php echo $sStyleHidden_name; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_name_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_name_label" style=""><span id="id_label_name"><?php echo $this->nm_new_label['name']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["name"]) &&  $this->nmgp_cmp_readonly["name"] == "on") { 

 ?>
<input type="hidden" name="name" value="<?php echo $this->form_encode_input($name) . "\">" . $name . ""; ?>
<?php } else { ?>

<?php
$aRecData['name'] = $this->name;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("name");

   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_t, CONCAT_WS(' ', id_empleado, '-', primer_nombre, segundo_nombre, primer_apellido, segundo_apellido) FROM empleados WHERE id_t = '" . substr($this->Db->qstr($this->name), 1, -1) . "' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_name])) ? $aLookup[0][$unformatted_value_name] : $this->name;
$name_look = (isset($aLookup[0][$unformatted_value_name])) ? $aLookup[0][$unformatted_value_name] : $this->name;
?>
<span id="id_read_on_name" class="sc-ui-readonly-name css_name_line" style="<?php echo $sStyleReadLab_name; ?>"><?php echo $this->form_format_readonly("name", str_replace("<", "&lt;", $name_look)); ?></span><span id="id_read_off_name" class="css_read_off_name<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_name; ?>">
 <input class="sc-js-input scFormObjectOdd css_name_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_name" type=text name="name" value="<?php echo $this->form_encode_input($name) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 64, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['name']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['name']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['name']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['name'] = $this->name;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("name");

   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_t, CONCAT_WS(' ', id_empleado, '-', primer_nombre, segundo_nombre, primer_apellido, segundo_apellido) FROM empleados WHERE id_t = '" . substr($this->Db->qstr($this->name), 1, -1) . "' ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_apellido";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_name'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_name])) ? $aLookup[0][$unformatted_value_name] : '';
$name_look = (isset($aLookup[0][$unformatted_value_name])) ? $aLookup[0][$unformatted_value_name] : '';
?>
<select id="id_ac_name" class="scFormObjectOdd sc-ui-autocomp-name css_name_obj"><?php if ('' != $unformatted_value_name) { ?><option value="<?php echo $unformatted_value_name ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_name_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_name_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nom_ext']))
    {
        $this->nm_new_label['nom_ext'] = "Usuario externo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom_ext = $this->nom_ext;
   $sStyleHidden_nom_ext = '';
   if (isset($this->nmgp_cmp_hidden['nom_ext']) && $this->nmgp_cmp_hidden['nom_ext'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom_ext']);
       $sStyleHidden_nom_ext = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom_ext = 'display: none;';
   $sStyleReadInp_nom_ext = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom_ext']) && $this->nmgp_cmp_readonly['nom_ext'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom_ext']);
       $sStyleReadLab_nom_ext = '';
       $sStyleReadInp_nom_ext = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom_ext']) && $this->nmgp_cmp_hidden['nom_ext'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom_ext" value="<?php echo $this->form_encode_input($nom_ext) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_ext_line" id="hidden_field_data_nom_ext" style="<?php echo $sStyleHidden_nom_ext; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nom_ext_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nom_ext_label" style=""><span id="id_label_nom_ext"><?php echo $this->nm_new_label['nom_ext']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nom_ext"]) &&  $this->nmgp_cmp_readonly["nom_ext"] == "on") { 

 ?>
<input type="hidden" name="nom_ext" value="<?php echo $this->form_encode_input($nom_ext) . "\">" . $nom_ext . ""; ?>
<?php } else { ?>

<?php
$aRecData['nom_ext'] = $this->nom_ext;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nom_ext");

   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, CONCAT(identificacion, ' - ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->nom_ext), 1, -1) . " ORDER BY razonsocial";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

   if ('' != $this->nom_ext)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_nom_ext])) ? $aLookup[0][$unformatted_value_nom_ext] : $this->nom_ext;
$nom_ext_look = (isset($aLookup[0][$unformatted_value_nom_ext])) ? $aLookup[0][$unformatted_value_nom_ext] : $this->nom_ext;
?>
<span id="id_read_on_nom_ext" class="sc-ui-readonly-nom_ext css_nom_ext_line" style="<?php echo $sStyleReadLab_nom_ext; ?>"><?php echo $this->form_format_readonly("nom_ext", str_replace("<", "&lt;", $nom_ext_look)); ?></span><span id="id_read_off_nom_ext" class="css_read_off_nom_ext<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nom_ext; ?>">
 <input class="sc-js-input scFormObjectOdd css_nom_ext_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_nom_ext" type=text name="nom_ext" value="<?php echo $this->form_encode_input($nom_ext) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 50, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nom_ext']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nom_ext']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['nom_ext']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['nom_ext'] = $this->nom_ext;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("nom_ext");

   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, CONCAT(identificacion, ' - ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->nom_ext), 1, -1) . " ORDER BY razonsocial";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

   if ('' != $this->nom_ext)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_nom_ext'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_nom_ext])) ? $aLookup[0][$unformatted_value_nom_ext] : '';
$nom_ext_look = (isset($aLookup[0][$unformatted_value_nom_ext])) ? $aLookup[0][$unformatted_value_nom_ext] : '';
?>
<input type="text" id="id_ac_nom_ext" name="nom_ext_autocomp" class="scFormObjectOdd sc-ui-autocomp-nom_ext css_nom_ext_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 50, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['nom_ext']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['nom_ext']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['nom_ext']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}"  />
<?php
   if (isset($this->Ini->sc_lig_md5["form_vendedores"]) && $this->Ini->sc_lig_md5["form_vendedores"] == "S") {
       $Parms_Lig  = "from_user_form*scin1*scoutnm_evt_ret_edit*scindo_ajax_app_form_edit_users_mob_lkpedt_refresh_nom_ext*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@app_form_edit_users_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "from_user_form*scin1*scoutnm_evt_ret_edit*scindo_ajax_app_form_edit_users_mob_lkpedt_refresh_nom_ext*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_nom_ext", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_vendedores_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=app_form_edit_users_mob&KeepThis=true&TB_iframe=true&height=650&width=800&modal=true", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nom_ext_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nom_ext_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['login']))
           {
               $this->nmgp_cmp_readonly['login'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['email']))
    {
        $this->nm_new_label['email'] = "" . $this->Ini->Nm_lang['lang_sec_users_fild_email'] . "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $email = $this->email;
   $sStyleHidden_email = '';
   if (isset($this->nmgp_cmp_hidden['email']) && $this->nmgp_cmp_hidden['email'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['email']);
       $sStyleHidden_email = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_email = 'display: none;';
   $sStyleReadInp_email = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['email']) && $this->nmgp_cmp_readonly['email'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['email']);
       $sStyleReadLab_email = '';
       $sStyleReadInp_email = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['email']) && $this->nmgp_cmp_hidden['email'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="email" value="<?php echo $this->form_encode_input($email) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_email_line" id="hidden_field_data_email" style="<?php echo $sStyleHidden_email; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_email_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_email_label" style=""><span id="id_label_email"><?php echo $this->nm_new_label['email']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['email']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['email'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["email"]) &&  $this->nmgp_cmp_readonly["email"] == "on") { 

 ?>
<input type="hidden" name="email" value="<?php echo $this->form_encode_input($email) . "\">" . $email . ""; ?>
<?php } else { ?>
<span id="id_read_on_email" class="sc-ui-readonly-email css_email_line" style="<?php echo $sStyleReadLab_email; ?>"><?php echo $this->form_format_readonly("email", $this->form_encode_input($this->email)); ?></span><span id="id_read_off_email" class="css_read_off_email<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_email_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_email" type=text name="email" value="<?php echo $this->form_encode_input($email) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=64 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><img src="../_lib/img/scriptcase__NM__nm_transparent.gif" style="vertical-align: middle; display: none" class="sc-js-ui-statusimg" id="id_sc_status_email" />&nbsp;<?php if ($this->nmgp_opcao != "novo"){ ?><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.email.value != '') {window.open('mailto:' + document.F1.email.value); }", "if (document.F1.email.value != '') {window.open('mailto:' + document.F1.email.value); }", "email_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php } ?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_email_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_email_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_email_dumb = ('' == $sStyleHidden_email) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_email_dumb" style="<?php echo $sStyleHidden_email_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Seguridad<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['login']))
    {
        $this->nm_new_label['login'] = "" . $this->Ini->Nm_lang['lang_sec_users_fild_login'] . "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $login = $this->login;
   $sStyleHidden_login = '';
   if (isset($this->nmgp_cmp_hidden['login']) && $this->nmgp_cmp_hidden['login'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['login']);
       $sStyleHidden_login = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_login = 'display: none;';
   $sStyleReadInp_login = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["login"]) &&  $this->nmgp_cmp_readonly["login"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['login']);
       $sStyleReadLab_login = '';
       $sStyleReadInp_login = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['login']) && $this->nmgp_cmp_hidden['login'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="login" value="<?php echo $this->form_encode_input($login) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_login_line" id="hidden_field_data_login" style="<?php echo $sStyleHidden_login; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_login_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_login_label" style=""><span id="id_label_login"><?php echo $this->nm_new_label['login']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['login']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['login'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["login"]) &&  $this->nmgp_cmp_readonly["login"] == "on")) { 

 ?>
<input type="hidden" name="login" value="<?php echo $this->form_encode_input($login) . "\"><span id=\"id_ajax_label_login\">" . $login . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_login" class="sc-ui-readonly-login css_login_line" style="<?php echo $sStyleReadLab_login; ?>"><?php echo $this->form_format_readonly("login", $this->form_encode_input($this->login)); ?></span><span id="id_read_off_login" class="css_read_off_login<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_login; ?>">
 <input class="sc-js-input scFormObjectOdd css_login_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_login" type=text name="login" value="<?php echo $this->form_encode_input($login) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789.") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_login_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_login_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pswd']))
    {
        $this->nm_new_label['pswd'] = "" . $this->Ini->Nm_lang['lang_sec_users_fild_pswd'] . "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pswd = $this->pswd;
   $sStyleHidden_pswd = '';
   if (isset($this->nmgp_cmp_hidden['pswd']) && $this->nmgp_cmp_hidden['pswd'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pswd']);
       $sStyleHidden_pswd = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pswd = 'display: none;';
   $sStyleReadInp_pswd = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pswd']) && $this->nmgp_cmp_readonly['pswd'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pswd']);
       $sStyleReadLab_pswd = '';
       $sStyleReadInp_pswd = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pswd']) && $this->nmgp_cmp_hidden['pswd'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pswd" value="<?php echo $this->form_encode_input($pswd) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pswd_line" id="hidden_field_data_pswd" style="<?php echo $sStyleHidden_pswd; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pswd_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pswd_label" style=""><span id="id_label_pswd"><?php echo $this->nm_new_label['pswd']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['pswd']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['pswd'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('pswd')", "nm_mostra_mens('pswd')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pswd"]) &&  $this->nmgp_cmp_readonly["pswd"] == "on") { ?>
<input type="hidden" name="pswd" value="">
<?php } else { ?>
<span id="id_read_on_pswd" class="sc-ui-readonly-pswd css_pswd_line" style="<?php echo $sStyleReadLab_pswd; ?>"><?php echo $this->form_format_readonly("pswd", $this->form_encode_input($this->pswd)); ?></span><span id="id_read_off_pswd" class="css_read_off_pswd<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pswd; ?>"><input class="sc-js-input scFormObjectOdd css_pswd_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pswd" type="password" autocomplete="off" name="pswd" value="" 
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: 'Tone12345@', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pswd_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pswd_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['confirm_pswd']))
    {
        $this->nm_new_label['confirm_pswd'] = "" . $this->Ini->Nm_lang['lang_sec_users_fild_pswd_confirm'] . "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $confirm_pswd = $this->confirm_pswd;
   $sStyleHidden_confirm_pswd = '';
   if (isset($this->nmgp_cmp_hidden['confirm_pswd']) && $this->nmgp_cmp_hidden['confirm_pswd'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['confirm_pswd']);
       $sStyleHidden_confirm_pswd = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_confirm_pswd = 'display: none;';
   $sStyleReadInp_confirm_pswd = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['confirm_pswd']) && $this->nmgp_cmp_readonly['confirm_pswd'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['confirm_pswd']);
       $sStyleReadLab_confirm_pswd = '';
       $sStyleReadInp_confirm_pswd = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['confirm_pswd']) && $this->nmgp_cmp_hidden['confirm_pswd'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="confirm_pswd" value="<?php echo $this->form_encode_input($confirm_pswd) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_confirm_pswd_line" id="hidden_field_data_confirm_pswd" style="<?php echo $sStyleHidden_confirm_pswd; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_confirm_pswd_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_confirm_pswd_label" style=""><span id="id_label_confirm_pswd"><?php echo $this->nm_new_label['confirm_pswd']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['confirm_pswd']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['confirm_pswd'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["confirm_pswd"]) &&  $this->nmgp_cmp_readonly["confirm_pswd"] == "on") { ?>
<input type="hidden" name="confirm_pswd" value="">
<?php } else { ?>
<span id="id_read_on_confirm_pswd" class="sc-ui-readonly-confirm_pswd css_confirm_pswd_line" style="<?php echo $sStyleReadLab_confirm_pswd; ?>"><?php echo $this->form_format_readonly("confirm_pswd", $this->form_encode_input($this->confirm_pswd)); ?></span><span id="id_read_off_confirm_pswd" class="css_read_off_confirm_pswd<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_confirm_pswd; ?>"><input class="sc-js-input scFormObjectOdd css_confirm_pswd_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_confirm_pswd" type="password" autocomplete="off" name="confirm_pswd" value="" 
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_confirm_pswd_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_confirm_pswd_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_confirm_pswd_dumb = ('' == $sStyleHidden_confirm_pswd) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_confirm_pswd_dumb" style="<?php echo $sStyleHidden_confirm_pswd_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información administrativa<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['centro']))
   {
       $this->nm_new_label['centro'] = "Subcentro de costos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $centro = $this->centro;
   $sStyleHidden_centro = '';
   if (isset($this->nmgp_cmp_hidden['centro']) && $this->nmgp_cmp_hidden['centro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['centro']);
       $sStyleHidden_centro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_centro = 'display: none;';
   $sStyleReadInp_centro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['centro']) && $this->nmgp_cmp_readonly['centro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['centro']);
       $sStyleReadLab_centro = '';
       $sStyleReadInp_centro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['centro']) && $this->nmgp_cmp_hidden['centro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="centro" value="<?php echo $this->form_encode_input($this->centro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_centro_line" id="hidden_field_data_centro" style="<?php echo $sStyleHidden_centro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_centro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_centro_label" style=""><span id="id_label_centro"><?php echo $this->nm_new_label['centro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["centro"]) &&  $this->nmgp_cmp_readonly["centro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + ' - ' + nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo,' - ',nombre)  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&' - '&nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||' - '||nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + ' - ' + nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||' - '||nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||' - '||nombre  FROM empresa_subcentrocosto  ORDER BY codigo, nombre";
   }

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'][] = $rs->fields[0];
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
   $centro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_1))
          {
              foreach ($this->centro_1 as $tmp_centro)
              {
                  if (trim($tmp_centro) === trim($cadaselect[1])) { $centro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro) === trim($cadaselect[1])) { $centro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="centro" value="<?php echo $this->form_encode_input($centro) . "\">" . $centro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_centro();
   $x = 0 ; 
   $centro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->centro_1))
          {
              foreach ($this->centro_1 as $tmp_centro)
              {
                  if (trim($tmp_centro) === trim($cadaselect[1])) { $centro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->centro) === trim($cadaselect[1])) { $centro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($centro_look))
          {
              $centro_look = $this->centro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_centro\" class=\"css_centro_line\" style=\"" .  $sStyleReadLab_centro . "\">" . $this->form_format_readonly("centro", $this->form_encode_input($centro_look)) . "</span><span id=\"id_read_off_centro\" class=\"css_read_off_centro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_centro . "\">";
   echo " <span id=\"idAjaxSelect_centro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_centro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_centro\" name=\"centro\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_centro'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->centro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->centro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_centro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_centro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prefijo']))
    {
        $this->nm_new_label['prefijo'] = "Prefijo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prefijo = $this->prefijo;
   $sStyleHidden_prefijo = '';
   if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prefijo']);
       $sStyleHidden_prefijo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prefijo = 'display: none;';
   $sStyleReadInp_prefijo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prefijo']) && $this->nmgp_cmp_readonly['prefijo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prefijo']);
       $sStyleReadLab_prefijo = '';
       $sStyleReadInp_prefijo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label" style=""><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo"]) &&  $this->nmgp_cmp_readonly["prefijo"] == "on") { 

 ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">" . $prefijo . ""; ?>
<?php } else { ?>

<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT DISTINCT prefijo, prefijo FROM tipo_formulario_prefijo WHERE prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
?>
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo $this->form_format_readonly("prefijo", str_replace("<", "&lt;", $prefijo_look)); ?></span><span id="id_read_off_prefijo" class="css_read_off_prefijo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT DISTINCT prefijo, prefijo FROM tipo_formulario_prefijo WHERE prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
?>
<select id="id_ac_prefijo" class="scFormObjectOdd sc-ui-autocomp-prefijo css_prefijo_obj"><?php if ('' != $this->prefijo) { ?><option value="<?php echo $this->prefijo ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['aplica_comision_venta']))
    {
        $this->nm_new_label['aplica_comision_venta'] = "¿Aplica para comisión de venta?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aplica_comision_venta = $this->aplica_comision_venta;
   $sStyleHidden_aplica_comision_venta = '';
   if (isset($this->nmgp_cmp_hidden['aplica_comision_venta']) && $this->nmgp_cmp_hidden['aplica_comision_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aplica_comision_venta']);
       $sStyleHidden_aplica_comision_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aplica_comision_venta = 'display: none;';
   $sStyleReadInp_aplica_comision_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aplica_comision_venta']) && $this->nmgp_cmp_readonly['aplica_comision_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aplica_comision_venta']);
       $sStyleReadLab_aplica_comision_venta = '';
       $sStyleReadInp_aplica_comision_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aplica_comision_venta']) && $this->nmgp_cmp_hidden['aplica_comision_venta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="aplica_comision_venta" value="<?php echo $this->form_encode_input($aplica_comision_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aplica_comision_venta_line" id="hidden_field_data_aplica_comision_venta" style="<?php echo $sStyleHidden_aplica_comision_venta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aplica_comision_venta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aplica_comision_venta_label" style=""><span id="id_label_aplica_comision_venta"><?php echo $this->nm_new_label['aplica_comision_venta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aplica_comision_venta"]) &&  $this->nmgp_cmp_readonly["aplica_comision_venta"] == "on") { 

 if ("1" == $this->aplica_comision_venta) { $aplica_comision_venta_look = "Si";} 
 if ("0" == $this->aplica_comision_venta) { $aplica_comision_venta_look = "No";} 
?>
<input type="hidden" name="aplica_comision_venta" value="<?php echo $this->form_encode_input($aplica_comision_venta) . "\">" . $aplica_comision_venta_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->aplica_comision_venta) { $aplica_comision_venta_look = "Si";} 
 if ("0" == $this->aplica_comision_venta) { $aplica_comision_venta_look = "No";} 
?>
<span id="id_read_on_aplica_comision_venta"  class="css_aplica_comision_venta_line" style="<?php echo $sStyleReadLab_aplica_comision_venta; ?>"><?php echo $this->form_format_readonly("aplica_comision_venta", $this->form_encode_input($aplica_comision_venta_look)); ?></span><span id="id_read_off_aplica_comision_venta" class="css_read_off_aplica_comision_venta css_aplica_comision_venta_line" style="<?php echo $sStyleReadInp_aplica_comision_venta; ?>"><div id="idAjaxRadio_aplica_comision_venta" style="display: inline-block"  class="css_aplica_comision_venta_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aplica_comision_venta_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aplica_comision_venta" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aplica_comision_venta sc-ui-radio-aplica_comision_venta" type=radio name="aplica_comision_venta" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_aplica_comision_venta'][] = '1'; ?>
<?php  if ("1" == $this->aplica_comision_venta)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Si</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_aplica_comision_venta_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aplica_comision_venta" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aplica_comision_venta sc-ui-radio-aplica_comision_venta" type=radio name="aplica_comision_venta" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_aplica_comision_venta'][] = '0'; ?>
<?php  if ("0" == $this->aplica_comision_venta)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">No</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aplica_comision_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aplica_comision_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_aplica_comision_venta_dumb = ('' == $sStyleHidden_aplica_comision_venta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_aplica_comision_venta_dumb" style="<?php echo $sStyleHidden_aplica_comision_venta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Funciones<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['active']))
    {
        $this->nm_new_label['active'] = "¿Usuario " . $this->Ini->Nm_lang['lang_sec_users_fild_active'] . "?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $active = $this->active;
   $sStyleHidden_active = '';
   if (isset($this->nmgp_cmp_hidden['active']) && $this->nmgp_cmp_hidden['active'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['active']);
       $sStyleHidden_active = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_active = 'display: none;';
   $sStyleReadInp_active = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['active']) && $this->nmgp_cmp_readonly['active'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['active']);
       $sStyleReadLab_active = '';
       $sStyleReadInp_active = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['active']) && $this->nmgp_cmp_hidden['active'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="active" value="<?php echo $this->form_encode_input($active) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_active_line" id="hidden_field_data_active" style="<?php echo $sStyleHidden_active; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_active_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_active_label" style=""><span id="id_label_active"><?php echo $this->nm_new_label['active']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['active']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['active'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["active"]) &&  $this->nmgp_cmp_readonly["active"] == "on") { 

 if ("Y" == $this->active) { $active_look = "" . $this->Ini->Nm_lang['lang_opt_yes'] . "";} 
 if ("N" == $this->active) { $active_look = "" . $this->Ini->Nm_lang['lang_opt_no'] . "";} 
?>
<input type="hidden" name="active" value="<?php echo $this->form_encode_input($active) . "\">" . $active_look . ""; ?>
<?php } else { ?>

<?php

 if ("Y" == $this->active) { $active_look = "" . $this->Ini->Nm_lang['lang_opt_yes'] . "";} 
 if ("N" == $this->active) { $active_look = "" . $this->Ini->Nm_lang['lang_opt_no'] . "";} 
?>
<span id="id_read_on_active"  class="css_active_line" style="<?php echo $sStyleReadLab_active; ?>"><?php echo $this->form_format_readonly("active", $this->form_encode_input($active_look)); ?></span><span id="id_read_off_active" class="css_read_off_active css_active_line" style="<?php echo $sStyleReadInp_active; ?>"><div id="idAjaxRadio_active" style="display: inline-block"  class="css_active_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_active_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-active" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-active sc-ui-radio-active" type=radio name="active" value="Y"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_active'][] = 'Y'; ?>
<?php  if ("Y" == $this->active)  { echo " checked" ;} ?><?php  if (empty($this->active)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"><?php echo $this->Ini->Nm_lang['lang_opt_yes']; ?></label> </div>
</TD>
  <TD class="scFormDataFontOdd css_active_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-active" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-active sc-ui-radio-active" type=radio name="active" value="N"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_active'][] = 'N'; ?>
<?php  if ("N" == $this->active)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"><?php echo $this->Ini->Nm_lang['lang_opt_no']; ?></label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_active_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_active_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usa_ptv']))
    {
        $this->nm_new_label['usa_ptv'] = "¿Usa PTV?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usa_ptv = $this->usa_ptv;
   $sStyleHidden_usa_ptv = '';
   if (isset($this->nmgp_cmp_hidden['usa_ptv']) && $this->nmgp_cmp_hidden['usa_ptv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usa_ptv']);
       $sStyleHidden_usa_ptv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usa_ptv = 'display: none;';
   $sStyleReadInp_usa_ptv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usa_ptv']) && $this->nmgp_cmp_readonly['usa_ptv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usa_ptv']);
       $sStyleReadLab_usa_ptv = '';
       $sStyleReadInp_usa_ptv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usa_ptv']) && $this->nmgp_cmp_hidden['usa_ptv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usa_ptv" value="<?php echo $this->form_encode_input($usa_ptv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usa_ptv_line" id="hidden_field_data_usa_ptv" style="<?php echo $sStyleHidden_usa_ptv; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usa_ptv_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usa_ptv_label" style=""><span id="id_label_usa_ptv"><?php echo $this->nm_new_label['usa_ptv']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['usa_ptv']) || $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['php_cmp_required']['usa_ptv'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usa_ptv"]) &&  $this->nmgp_cmp_readonly["usa_ptv"] == "on") { 

 if ("0" == $this->usa_ptv) { $usa_ptv_look = "NO";} 
 if ("1" == $this->usa_ptv) { $usa_ptv_look = "SI";} 
?>
<input type="hidden" name="usa_ptv" value="<?php echo $this->form_encode_input($usa_ptv) . "\">" . $usa_ptv_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->usa_ptv) { $usa_ptv_look = "NO";} 
 if ("1" == $this->usa_ptv) { $usa_ptv_look = "SI";} 
?>
<span id="id_read_on_usa_ptv"  class="css_usa_ptv_line" style="<?php echo $sStyleReadLab_usa_ptv; ?>"><?php echo $this->form_format_readonly("usa_ptv", $this->form_encode_input($usa_ptv_look)); ?></span><span id="id_read_off_usa_ptv" class="css_read_off_usa_ptv css_usa_ptv_line" style="<?php echo $sStyleReadInp_usa_ptv; ?>"><div id="idAjaxRadio_usa_ptv" style="display: inline-block"  class="css_usa_ptv_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_usa_ptv_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-usa_ptv" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-usa_ptv sc-ui-radio-usa_ptv" type=radio name="usa_ptv" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_usa_ptv'][] = '0'; ?>
<?php  if ("0" == $this->usa_ptv)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_usa_ptv_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-usa_ptv" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-usa_ptv sc-ui-radio-usa_ptv" type=radio name="usa_ptv" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_usa_ptv'][] = '1'; ?>
<?php  if ("1" == $this->usa_ptv)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usa_ptv_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usa_ptv_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['horario_id']))
   {
       $this->nm_new_label['horario_id'] = "Horas de inicio de sesión";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $horario_id = $this->horario_id;
   $sStyleHidden_horario_id = '';
   if (isset($this->nmgp_cmp_hidden['horario_id']) && $this->nmgp_cmp_hidden['horario_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['horario_id']);
       $sStyleHidden_horario_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_horario_id = 'display: none;';
   $sStyleReadInp_horario_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['horario_id']) && $this->nmgp_cmp_readonly['horario_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['horario_id']);
       $sStyleReadLab_horario_id = '';
       $sStyleReadInp_horario_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['horario_id']) && $this->nmgp_cmp_hidden['horario_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="horario_id" value="<?php echo $this->form_encode_input($this->horario_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_horario_id_line" id="hidden_field_data_horario_id" style="<?php echo $sStyleHidden_horario_id; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_horario_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_horario_id_label" style=""><span id="id_label_horario_id"><?php echo $this->nm_new_label['horario_id']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Puede agragar un horario de ingreso al sistema <br>personalizado para este usuario individual.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Puede agragar un horario de ingreso al sistema <br>personalizado para este usuario individual.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["horario_id"]) &&  $this->nmgp_cmp_readonly["horario_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

   $nm_comando = "SELECT DISTINCT h.id, h.titulo  FROM      sec_horarios h     INNER JOIN sec_horario_detalle hd ON hd.horario_id = h.id ORDER BY titulo";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'][] = $rs->fields[0];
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
   $horario_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->horario_id_1))
          {
              foreach ($this->horario_id_1 as $tmp_horario_id)
              {
                  if (trim($tmp_horario_id) === trim($cadaselect[1])) { $horario_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->horario_id) === trim($cadaselect[1])) { $horario_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="horario_id" value="<?php echo $this->form_encode_input($horario_id) . "\">" . $horario_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_horario_id();
   $x = 0 ; 
   $horario_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->horario_id_1))
          {
              foreach ($this->horario_id_1 as $tmp_horario_id)
              {
                  if (trim($tmp_horario_id) === trim($cadaselect[1])) { $horario_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->horario_id) === trim($cadaselect[1])) { $horario_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($horario_id_look))
          {
              $horario_id_look = $this->horario_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_horario_id\" class=\"css_horario_id_line\" style=\"" .  $sStyleReadLab_horario_id . "\">" . $this->form_format_readonly("horario_id", $this->form_encode_input($horario_id_look)) . "</span><span id=\"id_read_off_horario_id\" class=\"css_read_off_horario_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_horario_id . "\">";
   echo " <span id=\"idAjaxSelect_horario_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_horario_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_horario_id\" name=\"horario_id\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_horario_id'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Sin restricción de horario") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->horario_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->horario_id)) 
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
   if (isset($this->Ini->sc_lig_md5["form_sec_horarios"]) && $this->Ini->sc_lig_md5["form_sec_horarios"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_app_form_edit_users_mob_lkpedt_refresh_horario_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@app_form_edit_users_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_app_form_edit_users_mob_lkpedt_refresh_horario_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_horario_id", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_sec_horarios_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=app_form_edit_users_mob&KeepThis=true&TB_iframe=true&height=650&width=720&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_horario_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_horario_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['report_campo']))
   {
       $this->nm_new_label['report_campo'] = "Permiso para ver indicadores";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $report_campo = $this->report_campo;
   $sStyleHidden_report_campo = '';
   if (isset($this->nmgp_cmp_hidden['report_campo']) && $this->nmgp_cmp_hidden['report_campo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['report_campo']);
       $sStyleHidden_report_campo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_report_campo = 'display: none;';
   $sStyleReadInp_report_campo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['report_campo']) && $this->nmgp_cmp_readonly['report_campo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['report_campo']);
       $sStyleReadLab_report_campo = '';
       $sStyleReadInp_report_campo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['report_campo']) && $this->nmgp_cmp_hidden['report_campo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="report_campo" value="<?php echo $this->form_encode_input($this->report_campo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->report_campo_1 = explode(";", trim($this->report_campo));
  } 
  else
  {
      if (empty($this->report_campo))
      {
          $this->report_campo_1= array(); 
      } 
      else
      {
          $this->report_campo_1= $this->report_campo; 
          $this->report_campo= ""; 
          foreach ($this->report_campo_1 as $cada_report_campo)
          {
             if (!empty($report_campo))
             {
                 $this->report_campo.= ";"; 
             } 
             $this->report_campo.= $cada_report_campo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_report_campo_line" id="hidden_field_data_report_campo" style="<?php echo $sStyleHidden_report_campo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_report_campo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_report_campo_label" style=""><span id="id_label_report_campo"><?php echo $this->nm_new_label['report_campo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["report_campo"]) &&  $this->nmgp_cmp_readonly["report_campo"] == "on") { 

$report_campo_look = "";
 if (in_array("1", $this->report_campo_1))  { $report_campo_look .= "<br />";} 
?>
<input type="hidden" name="report_campo" value="<?php echo $this->form_encode_input($report_campo) . "\">" . $report_campo_look . ""; ?>
<?php } else { ?>

<?php

$report_campo_look = "";
 if (in_array("1", $this->report_campo_1))  { $report_campo_look .= "<br />";} 
?>
<span id="id_read_on_report_campo" class="css_report_campo_line" style="<?php echo $sStyleReadLab_report_campo; ?>"><?php echo $this->form_format_readonly("report_campo", $this->form_encode_input($report_campo_look)); ?></span><span id="id_read_off_report_campo" class="css_read_off_report_campo css_report_campo_line" style="<?php echo $sStyleReadInp_report_campo; ?>"><?php echo "<div id=\"idAjaxCheckbox_report_campo\" style=\"display: inline-block\" class=\"css_report_campo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_report_campo_line"><?php $tempOptionId = "id-opt-report_campo" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-report_campo sc-ui-checkbox-report_campo" name="report_campo[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_report_campo'][] = '1'; ?>
<?php  if (in_array("1", $this->report_campo_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_report_campo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_report_campo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['no_tramitar_requisiciones']))
   {
       $this->nm_new_label['no_tramitar_requisiciones'] = "No Tramitar Requisiciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $no_tramitar_requisiciones = $this->no_tramitar_requisiciones;
   $sStyleHidden_no_tramitar_requisiciones = '';
   if (isset($this->nmgp_cmp_hidden['no_tramitar_requisiciones']) && $this->nmgp_cmp_hidden['no_tramitar_requisiciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['no_tramitar_requisiciones']);
       $sStyleHidden_no_tramitar_requisiciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_no_tramitar_requisiciones = 'display: none;';
   $sStyleReadInp_no_tramitar_requisiciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['no_tramitar_requisiciones']) && $this->nmgp_cmp_readonly['no_tramitar_requisiciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['no_tramitar_requisiciones']);
       $sStyleReadLab_no_tramitar_requisiciones = '';
       $sStyleReadInp_no_tramitar_requisiciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['no_tramitar_requisiciones']) && $this->nmgp_cmp_hidden['no_tramitar_requisiciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="no_tramitar_requisiciones" value="<?php echo $this->form_encode_input($this->no_tramitar_requisiciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->no_tramitar_requisiciones_1 = explode(";", trim($this->no_tramitar_requisiciones));
  } 
  else
  {
      if (empty($this->no_tramitar_requisiciones))
      {
          $this->no_tramitar_requisiciones_1= array(); 
      } 
      else
      {
          $this->no_tramitar_requisiciones_1= $this->no_tramitar_requisiciones; 
          $this->no_tramitar_requisiciones= ""; 
          foreach ($this->no_tramitar_requisiciones_1 as $cada_no_tramitar_requisiciones)
          {
             if (!empty($no_tramitar_requisiciones))
             {
                 $this->no_tramitar_requisiciones.= ";"; 
             } 
             $this->no_tramitar_requisiciones.= $cada_no_tramitar_requisiciones; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_no_tramitar_requisiciones_line" id="hidden_field_data_no_tramitar_requisiciones" style="<?php echo $sStyleHidden_no_tramitar_requisiciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_no_tramitar_requisiciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_no_tramitar_requisiciones_label" style=""><span id="id_label_no_tramitar_requisiciones"><?php echo $this->nm_new_label['no_tramitar_requisiciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["no_tramitar_requisiciones"]) &&  $this->nmgp_cmp_readonly["no_tramitar_requisiciones"] == "on") { 

$no_tramitar_requisiciones_look = "";
 if (in_array("1", $this->no_tramitar_requisiciones_1))  { $no_tramitar_requisiciones_look .= "<br />";} 
?>
<input type="hidden" name="no_tramitar_requisiciones" value="<?php echo $this->form_encode_input($no_tramitar_requisiciones) . "\">" . $no_tramitar_requisiciones_look . ""; ?>
<?php } else { ?>

<?php

$no_tramitar_requisiciones_look = "";
 if (in_array("1", $this->no_tramitar_requisiciones_1))  { $no_tramitar_requisiciones_look .= "<br />";} 
?>
<span id="id_read_on_no_tramitar_requisiciones" class="css_no_tramitar_requisiciones_line" style="<?php echo $sStyleReadLab_no_tramitar_requisiciones; ?>"><?php echo $this->form_format_readonly("no_tramitar_requisiciones", $this->form_encode_input($no_tramitar_requisiciones_look)); ?></span><span id="id_read_off_no_tramitar_requisiciones" class="css_read_off_no_tramitar_requisiciones css_no_tramitar_requisiciones_line" style="<?php echo $sStyleReadInp_no_tramitar_requisiciones; ?>"><?php echo "<div id=\"idAjaxCheckbox_no_tramitar_requisiciones\" style=\"display: inline-block\" class=\"css_no_tramitar_requisiciones_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_no_tramitar_requisiciones_line"><?php $tempOptionId = "id-opt-no_tramitar_requisiciones" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-no_tramitar_requisiciones sc-ui-checkbox-no_tramitar_requisiciones" name="no_tramitar_requisiciones[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_no_tramitar_requisiciones'][] = '1'; ?>
<?php  if (in_array("1", $this->no_tramitar_requisiciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_no_tramitar_requisiciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_no_tramitar_requisiciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['all_sedes']))
   {
       $this->nm_new_label['all_sedes'] = "Ver todas las sedes";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $all_sedes = $this->all_sedes;
   $sStyleHidden_all_sedes = '';
   if (isset($this->nmgp_cmp_hidden['all_sedes']) && $this->nmgp_cmp_hidden['all_sedes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['all_sedes']);
       $sStyleHidden_all_sedes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_all_sedes = 'display: none;';
   $sStyleReadInp_all_sedes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['all_sedes']) && $this->nmgp_cmp_readonly['all_sedes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['all_sedes']);
       $sStyleReadLab_all_sedes = '';
       $sStyleReadInp_all_sedes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['all_sedes']) && $this->nmgp_cmp_hidden['all_sedes'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="all_sedes" value="<?php echo $this->form_encode_input($this->all_sedes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->all_sedes_1 = explode(";", trim($this->all_sedes));
  } 
  else
  {
      if (empty($this->all_sedes))
      {
          $this->all_sedes_1= array(); 
      } 
      else
      {
          $this->all_sedes_1= $this->all_sedes; 
          $this->all_sedes= ""; 
          foreach ($this->all_sedes_1 as $cada_all_sedes)
          {
             if (!empty($all_sedes))
             {
                 $this->all_sedes.= ";"; 
             } 
             $this->all_sedes.= $cada_all_sedes; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_all_sedes_line" id="hidden_field_data_all_sedes" style="<?php echo $sStyleHidden_all_sedes; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_all_sedes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_all_sedes_label" style=""><span id="id_label_all_sedes"><?php echo $this->nm_new_label['all_sedes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["all_sedes"]) &&  $this->nmgp_cmp_readonly["all_sedes"] == "on") { 

$all_sedes_look = "";
 if (in_array("1", $this->all_sedes_1))  { $all_sedes_look .= "<br />";} 
?>
<input type="hidden" name="all_sedes" value="<?php echo $this->form_encode_input($all_sedes) . "\">" . $all_sedes_look . ""; ?>
<?php } else { ?>

<?php

$all_sedes_look = "";
 if (in_array("1", $this->all_sedes_1))  { $all_sedes_look .= "<br />";} 
?>
<span id="id_read_on_all_sedes" class="css_all_sedes_line" style="<?php echo $sStyleReadLab_all_sedes; ?>"><?php echo $this->form_format_readonly("all_sedes", $this->form_encode_input($all_sedes_look)); ?></span><span id="id_read_off_all_sedes" class="css_read_off_all_sedes css_all_sedes_line" style="<?php echo $sStyleReadInp_all_sedes; ?>"><?php echo "<div id=\"idAjaxCheckbox_all_sedes\" style=\"display: inline-block\" class=\"css_all_sedes_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_all_sedes_line"><?php $tempOptionId = "id-opt-all_sedes" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-all_sedes sc-ui-checkbox-all_sedes" name="all_sedes[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_all_sedes'][] = '1'; ?>
<?php  if (in_array("1", $this->all_sedes_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_all_sedes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_all_sedes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['especialidad_medica']))
   {
       $this->nm_new_label['especialidad_medica'] = "Especialidad Medica";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $especialidad_medica = $this->especialidad_medica;
   $sStyleHidden_especialidad_medica = '';
   if (isset($this->nmgp_cmp_hidden['especialidad_medica']) && $this->nmgp_cmp_hidden['especialidad_medica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['especialidad_medica']);
       $sStyleHidden_especialidad_medica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_especialidad_medica = 'display: none;';
   $sStyleReadInp_especialidad_medica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['especialidad_medica']) && $this->nmgp_cmp_readonly['especialidad_medica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['especialidad_medica']);
       $sStyleReadLab_especialidad_medica = '';
       $sStyleReadInp_especialidad_medica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['especialidad_medica']) && $this->nmgp_cmp_hidden['especialidad_medica'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="especialidad_medica" value="<?php echo $this->form_encode_input($this->especialidad_medica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_especialidad_medica_line" id="hidden_field_data_especialidad_medica" style="<?php echo $sStyleHidden_especialidad_medica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_especialidad_medica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_especialidad_medica_label" style=""><span id="id_label_especialidad_medica"><?php echo $this->nm_new_label['especialidad_medica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["especialidad_medica"]) &&  $this->nmgp_cmp_readonly["especialidad_medica"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_especialidad, especialidad  FROM gs_list_especialidades  ORDER BY especialidad";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'][] = $rs->fields[0];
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
   $especialidad_medica_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->especialidad_medica_1))
          {
              foreach ($this->especialidad_medica_1 as $tmp_especialidad_medica)
              {
                  if (trim($tmp_especialidad_medica) === trim($cadaselect[1])) { $especialidad_medica_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->especialidad_medica) === trim($cadaselect[1])) { $especialidad_medica_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="especialidad_medica" value="<?php echo $this->form_encode_input($especialidad_medica) . "\">" . $especialidad_medica_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_especialidad_medica();
   $x = 0 ; 
   $especialidad_medica_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->especialidad_medica_1))
          {
              foreach ($this->especialidad_medica_1 as $tmp_especialidad_medica)
              {
                  if (trim($tmp_especialidad_medica) === trim($cadaselect[1])) { $especialidad_medica_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->especialidad_medica) === trim($cadaselect[1])) { $especialidad_medica_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($especialidad_medica_look))
          {
              $especialidad_medica_look = $this->especialidad_medica;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_especialidad_medica\" class=\"css_especialidad_medica_line\" style=\"" .  $sStyleReadLab_especialidad_medica . "\">" . $this->form_format_readonly("especialidad_medica", $this->form_encode_input($especialidad_medica_look)) . "</span><span id=\"id_read_off_especialidad_medica\" class=\"css_read_off_especialidad_medica" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_especialidad_medica . "\">";
   echo " <span id=\"idAjaxSelect_especialidad_medica\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_especialidad_medica_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_especialidad_medica\" name=\"especialidad_medica\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_especialidad_medica'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->especialidad_medica) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->especialidad_medica)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_especialidad_medica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_especialidad_medica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_especialidad_medica_dumb = ('' == $sStyleHidden_especialidad_medica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_especialidad_medica_dumb" style="<?php echo $sStyleHidden_especialidad_medica_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Grupos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['groups']))
    {
        $this->nm_new_label['groups'] = "" . $this->Ini->Nm_lang['lang_list_groups'] . "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $groups = $this->groups;
   $sStyleHidden_groups = '';
   if (isset($this->nmgp_cmp_hidden['groups']) && $this->nmgp_cmp_hidden['groups'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['groups']);
       $sStyleHidden_groups = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_groups = 'display: none;';
   $sStyleReadInp_groups = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['groups']) && $this->nmgp_cmp_readonly['groups'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['groups']);
       $sStyleReadLab_groups = '';
       $sStyleReadInp_groups = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['groups']) && $this->nmgp_cmp_hidden['groups'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="groups" value="<?php echo $this->form_encode_input($groups) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_groups_line" id="hidden_field_data_groups" style="<?php echo $sStyleHidden_groups; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_groups_line" style="vertical-align: top;padding: 0px"> 
<?php  
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $old_value_cliente_default = $this->cliente_default;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;
   $unformatted_value_cliente_default = $this->cliente_default;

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
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $all_sedes_val_str = "";
   if (!empty($this->all_sedes))
   {
       if (is_array($this->all_sedes))
       {
           $Tmp_array = $this->all_sedes;
       }
       else
       {
           $Tmp_array = explode(";", $this->all_sedes);
       }
       $all_sedes_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $all_sedes_val_str)
          {
             $all_sedes_val_str .= ", ";
          }
          $all_sedes_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT group_id, description FROM sec_groups ORDER BY description";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;
   $this->cliente_default = $old_value_cliente_default;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_groups'][] = $rs->fields[0];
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
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   $x = 0 ; 
   $groups_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->groups_1))
          {
              foreach ($this->groups_1 as $tmp_groups)
              {
                  if (trim($tmp_groups) === trim($cadaselect[1])) { $groups_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->groups) === trim($cadaselect[1])) { $groups_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_groups\" class=\"css_groups_line\" style=\"" .  $sStyleReadLab_groups . "\">" . $this->form_format_readonly("groups", $this->form_encode_input($groups_look)) . "</span><span id=\"id_read_off_groups\" class=\"css_read_off_groups css_groups_line\" style=\"" . $sStyleReadInp_groups . "\">";
   echo "<div id=\"idAjaxRadio_groups\" class=\"css_groups_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 6)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_groups_line\">\r\n";
          $tempOptionId = "id-opt-groups-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"groups\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-groups sc-ui-radio-groups\"";
          if (trim($this->groups) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->groups)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_groups_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_groups_text"></span></td></tr></table></td></tr></table> </TD>
   




<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_groups_dumb = ('' == $sStyleHidden_groups) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_groups_dumb" style="<?php echo $sStyleHidden_groups_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Configuración APP móvil<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['puede_usar_app']))
    {
        $this->nm_new_label['puede_usar_app'] = "¿Puede usar APP móvil?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $puede_usar_app = $this->puede_usar_app;
   $sStyleHidden_puede_usar_app = '';
   if (isset($this->nmgp_cmp_hidden['puede_usar_app']) && $this->nmgp_cmp_hidden['puede_usar_app'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['puede_usar_app']);
       $sStyleHidden_puede_usar_app = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_puede_usar_app = 'display: none;';
   $sStyleReadInp_puede_usar_app = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['puede_usar_app']) && $this->nmgp_cmp_readonly['puede_usar_app'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['puede_usar_app']);
       $sStyleReadLab_puede_usar_app = '';
       $sStyleReadInp_puede_usar_app = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['puede_usar_app']) && $this->nmgp_cmp_hidden['puede_usar_app'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="puede_usar_app" value="<?php echo $this->form_encode_input($puede_usar_app) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_puede_usar_app_line" id="hidden_field_data_puede_usar_app" style="<?php echo $sStyleHidden_puede_usar_app; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_puede_usar_app_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_puede_usar_app_label" style=""><span id="id_label_puede_usar_app"><?php echo $this->nm_new_label['puede_usar_app']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["puede_usar_app"]) &&  $this->nmgp_cmp_readonly["puede_usar_app"] == "on") { 

 if ("1" == $this->puede_usar_app) { $puede_usar_app_look = "SI";} 
 if ("0" == $this->puede_usar_app) { $puede_usar_app_look = "NO";} 
?>
<input type="hidden" name="puede_usar_app" value="<?php echo $this->form_encode_input($puede_usar_app) . "\">" . $puede_usar_app_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->puede_usar_app) { $puede_usar_app_look = "SI";} 
 if ("0" == $this->puede_usar_app) { $puede_usar_app_look = "NO";} 
?>
<span id="id_read_on_puede_usar_app"  class="css_puede_usar_app_line" style="<?php echo $sStyleReadLab_puede_usar_app; ?>"><?php echo $this->form_format_readonly("puede_usar_app", $this->form_encode_input($puede_usar_app_look)); ?></span><span id="id_read_off_puede_usar_app" class="css_read_off_puede_usar_app css_puede_usar_app_line" style="<?php echo $sStyleReadInp_puede_usar_app; ?>"><div id="idAjaxRadio_puede_usar_app" style="display: inline-block"  class="css_puede_usar_app_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_puede_usar_app_line"><?php $tempOptionId = "id-opt-puede_usar_app" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puede_usar_app sc-ui-radio-puede_usar_app" type=radio name="puede_usar_app" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_puede_usar_app'][] = '1'; ?>
<?php  if ("1" == $this->puede_usar_app)  { echo " checked" ;} ?><?php  if (empty($this->puede_usar_app)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_puede_usar_app_line"><?php $tempOptionId = "id-opt-puede_usar_app" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-puede_usar_app sc-ui-radio-puede_usar_app" type=radio name="puede_usar_app" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_puede_usar_app'][] = '0'; ?>
<?php  if ("0" == $this->puede_usar_app)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_puede_usar_app_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_puede_usar_app_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_puede_usar_app_dumb = ('' == $sStyleHidden_puede_usar_app) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_puede_usar_app_dumb" style="<?php echo $sStyleHidden_puede_usar_app_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CAMBIAR CONTRASEÑA<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pass']))
    {
        $this->nm_new_label['pass'] = "Nueva contraseña";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pass = $this->pass;
   $sStyleHidden_pass = '';
   if (isset($this->nmgp_cmp_hidden['pass']) && $this->nmgp_cmp_hidden['pass'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pass']);
       $sStyleHidden_pass = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pass = 'display: none;';
   $sStyleReadInp_pass = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pass']) && $this->nmgp_cmp_readonly['pass'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pass']);
       $sStyleReadLab_pass = '';
       $sStyleReadInp_pass = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pass']) && $this->nmgp_cmp_hidden['pass'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pass" value="<?php echo $this->form_encode_input($pass) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pass_line" id="hidden_field_data_pass" style="<?php echo $sStyleHidden_pass; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pass_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pass_label" style=""><span id="id_label_pass"><?php echo $this->nm_new_label['pass']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Mínimo 8 caracteres,</br> Debe contener al menos una letra, </br>Debe contener al menos un número y </br>Debe contener al menos un carácter especial de los siguientes: </br>@, #, $, %, ^, &, +, =</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Mínimo 8 caracteres,</br> Debe contener al menos una letra, </br>Debe contener al menos un número y </br>Debe contener al menos un carácter especial de los siguientes: </br>@, #, $, %, ^, &, +, =</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pass"]) &&  $this->nmgp_cmp_readonly["pass"] == "on") { ?>
<input type="hidden" name="pass" value="">
<?php } else { ?>
<span id="id_read_on_pass" class="sc-ui-readonly-pass css_pass_line" style="<?php echo $sStyleReadLab_pass; ?>"><?php echo $this->form_format_readonly("pass", $this->form_encode_input($this->pass)); ?></span><span id="id_read_off_pass" class="css_read_off_pass<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pass; ?>"><input class="sc-js-input scFormObjectOdd css_pass_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pass" type="password" autocomplete="off" name="pass" value="" 
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: 'T-one2023@', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pass_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pass_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['confirm_pass']))
    {
        $this->nm_new_label['confirm_pass'] = "Confirmar contraseña";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $confirm_pass = $this->confirm_pass;
   $sStyleHidden_confirm_pass = '';
   if (isset($this->nmgp_cmp_hidden['confirm_pass']) && $this->nmgp_cmp_hidden['confirm_pass'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['confirm_pass']);
       $sStyleHidden_confirm_pass = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_confirm_pass = 'display: none;';
   $sStyleReadInp_confirm_pass = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['confirm_pass']) && $this->nmgp_cmp_readonly['confirm_pass'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['confirm_pass']);
       $sStyleReadLab_confirm_pass = '';
       $sStyleReadInp_confirm_pass = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['confirm_pass']) && $this->nmgp_cmp_hidden['confirm_pass'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="confirm_pass" value="<?php echo $this->form_encode_input($confirm_pass) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_confirm_pass_line" id="hidden_field_data_confirm_pass" style="<?php echo $sStyleHidden_confirm_pass; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_confirm_pass_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_confirm_pass_label" style=""><span id="id_label_confirm_pass"><?php echo $this->nm_new_label['confirm_pass']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["confirm_pass"]) &&  $this->nmgp_cmp_readonly["confirm_pass"] == "on") { ?>
<input type="hidden" name="confirm_pass" value="">
<?php } else { ?>
<span id="id_read_on_confirm_pass" class="sc-ui-readonly-confirm_pass css_confirm_pass_line" style="<?php echo $sStyleReadLab_confirm_pass; ?>"><?php echo $this->form_format_readonly("confirm_pass", $this->form_encode_input($this->confirm_pass)); ?></span><span id="id_read_off_confirm_pass" class="css_read_off_confirm_pass<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_confirm_pass; ?>"><input class="sc-js-input scFormObjectOdd css_confirm_pass_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_confirm_pass" type="password" autocomplete="off" name="confirm_pass" value="" 
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=32"; } ?> maxlength=32 alt="{datatype: 'text', maxLength: 32, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_confirm_pass_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_confirm_pass_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
