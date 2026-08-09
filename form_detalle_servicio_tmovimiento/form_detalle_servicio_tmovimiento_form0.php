<?php
class form_detalle_servicio_tmovimiento_form extends form_detalle_servicio_tmovimiento_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - detalle_tcuenta_tmovimiento"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - detalle_tcuenta_tmovimiento"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_redir_atualiz'] == 'ok')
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_detalle_servicio_tmovimiento/form_detalle_servicio_tmovimiento_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_detalle_servicio_tmovimiento_sajax_js.php");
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

include_once('form_detalle_servicio_tmovimiento_jquery.php');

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

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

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
     if ($('#t').length>0) {
         scQuickSearchKeyUp('t', null);
     }
   });
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchKeyUp(sPos, e) {
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
       else
       {
           $('#SC_fast_search_submit_'+sPos).show();
       }
     }
   }
   function nm_gp_submit_qsearch(pos)
   {
        nm_move('fast_search', pos);
   }
   function nm_gp_open_qsearch_div(pos)
   {
        if($('#SC_fast_search_dropdown_' + pos).hasClass('fa-caret-down'))
        {
            if(($('#quicksearchph_' + pos).offset().top+$('#id_qs_div_' + pos).height()+10) >= $(document).height())
            {
                $('#id_qs_div_' + pos).offset({top:($('#quicksearchph_' + pos).offset().top-($('#quicksearchph_' + pos).height()/2)-$('#id_qs_div_' + pos).height()-4)});
            }

            nm_gp_open_qsearch_div_store_temp(pos);
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-down').addClass('fa-caret-up');
        }
        else
        {
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-up').addClass('fa-caret-down');
        }
        $('#id_qs_div_' + pos).toggle();
   }

   var tmp_qs_arr_fields = [], tmp_qs_arr_cond = "";
   function nm_gp_open_qsearch_div_store_temp(pos)
   {
        tmp_qs_arr_fields = [], tmp_qs_str_cond = "";

        if($('#fast_search_f0_' + pos).prop('type') == 'select-multiple')
        {
            tmp_qs_arr_fields = $('#fast_search_f0_' + pos).val();
        }
        else
        {
            tmp_qs_arr_fields.push($('#fast_search_f0_' + pos).val());
        }

        tmp_qs_str_cond = $('#cond_fast_search_f0_' + pos).val();
   }

   function nm_gp_cancel_qsearch_div_store_temp(pos)
   {
        $('#fast_search_f0_' + pos).val('');
        $("#fast_search_f0_" + pos + " option").prop('selected', false);
        for(it=0; it<tmp_qs_arr_fields.length; it++)
        {
            $("#fast_search_f0_" + pos + " option[value='"+ tmp_qs_arr_fields[it] +"']").prop('selected', true);
        }
        $("#fast_search_f0_" + pos).change();
        tmp_qs_arr_fields = [];

        $('#cond_fast_search_f0_' + pos).val(tmp_qs_str_cond);
        $('#cond_fast_search_f0_' + pos).change();
        tmp_qs_str_cond = "";

        nm_gp_open_qsearch_div(pos);
   } if($(".sc-ui-block-control").length) {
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

  var iSeq_cuenta_contable_ = $(".sc-ui-autocomp-cuenta_contable_", elem).attr("id").substr(22);

  $(".sc-ui-autocomp-cuenta_contable_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_contable_" != sId ? sId.substr(16) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange) { do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange(sRow); }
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
     url: "form_detalle_servicio_tmovimiento.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_contable_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_contable_' != sId ? sId.substr(16) : '';
    if ("" == $(this).val()) {
     do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_contable_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_contable_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_contable__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_contable_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_contable_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_contable_").trigger("blur");
  });
  var iSeq_cuenta_nif_deb_ = $(".sc-ui-autocomp-cuenta_nif_deb_", elem).attr("id").substr(21);

  $(".sc-ui-autocomp-cuenta_nif_deb_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_nif_deb_" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange) { do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange(sRow); }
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
     url: "form_detalle_servicio_tmovimiento.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_nif_deb_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_deb_' != sId ? sId.substr(15) : '';
    if ("" == $(this).val()) {
     do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_deb_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_deb_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_deb__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_nif_deb_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_nif_deb_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_nif_deb_").trigger("blur");
  });
  var iSeq_cuenta_nif_cre_ = $(".sc-ui-autocomp-cuenta_nif_cre_", elem).attr("id").substr(21);

  $(".sc-ui-autocomp-cuenta_nif_cre_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_nif_cre_" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange) { do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange(sRow); }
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
     url: "form_detalle_servicio_tmovimiento.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_nif_cre_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_cre_' != sId ? sId.substr(15) : '';
    if ("" == $(this).val()) {
     do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_cre_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_nif_cre_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_nif_cre__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_nif_cre_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_nif_cre_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_nif_cre_").trigger("blur");
  });
  var iSeq_cuenta_trib_deb_ = $(".sc-ui-autocomp-cuenta_trib_deb_", elem).attr("id").substr(22);

  $(".sc-ui-autocomp-cuenta_trib_deb_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_trib_deb_" != sId ? sId.substr(16) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange) { do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange(sRow); }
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
     url: "form_detalle_servicio_tmovimiento.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_trib_deb_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_deb_' != sId ? sId.substr(16) : '';
    if ("" == $(this).val()) {
     do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_deb_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_deb_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_deb__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_trib_deb_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_trib_deb_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_trib_deb_").trigger("blur");
  });
  var iSeq_cuenta_trib_cre_ = $(".sc-ui-autocomp-cuenta_trib_cre_", elem).attr("id").substr(22);

  $(".sc-ui-autocomp-cuenta_trib_cre_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cuenta_trib_cre_" != sId ? sId.substr(16) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange) { do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange(sRow); }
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
     url: "form_detalle_servicio_tmovimiento.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cuenta_trib_cre_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_cre_' != sId ? sId.substr(16) : '';
    if ("" == $(this).val()) {
     do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_cre_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cuenta_trib_cre_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_detalle_servicio_tmovimiento_event_cuenta_trib_cre__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cuenta_trib_cre_", elem).on("focus", function() {
    $("#id_sc_field_cuenta_trib_cre_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cuenta_trib_cre_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_detalle_servicio_tmovimiento_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_detalle_servicio_tmovimiento'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_detalle_servicio_tmovimiento'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - detalle_tcuenta_tmovimiento"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - detalle_tcuenta_tmovimiento"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['fast_search'][2] : "";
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
                  <input type="text" id="SC_fast_search_t" class="scFormToolbarInputText" style="border-width: 0px;;" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="15" onChange="change_fast_t = 'CH';">&nbsp;
                  <img style="display: <?php echo $stateSearchIconSearch ?>; "  id="SC_fast_search_submit_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
                  <img style="display: <?php echo $stateSearchIconClose ?>; " id="SC_fast_search_close_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
              </span>
          </span>  </div>
  <?php
      }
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
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_master_']))
   {
       $this->nmgp_cmp_hidden['id_master_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['id_master_']) && $this->nmgp_cmp_hidden['id_master_'] == 'off') { $sStyleHidden_id_master_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_master_']) || $this->nmgp_cmp_hidden['id_master_'] == 'on') {
      if (!isset($this->nm_new_label['id_master_'])) {
          $this->nm_new_label['id_master_'] = "Id Master"; } ?>

    <TD class="scFormLabelOddMult css_id_master__label" id="hidden_field_label_id_master_" style="<?php echo $sStyleHidden_id_master_; ?>" > <?php echo $this->nm_new_label['id_master_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['servicio_art_']) && $this->nmgp_cmp_hidden['servicio_art_'] == 'off') { $sStyleHidden_servicio_art_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['servicio_art_']) || $this->nmgp_cmp_hidden['servicio_art_'] == 'on') {
      if (!isset($this->nm_new_label['servicio_art_'])) {
          $this->nm_new_label['servicio_art_'] = "Concepto"; } ?>

    <TD class="scFormLabelOddMult css_servicio_art__label" id="hidden_field_label_servicio_art_" style="<?php echo $sStyleHidden_servicio_art_; ?>" > <?php echo $this->nm_new_label['servicio_art_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_contable_']) && $this->nmgp_cmp_hidden['cuenta_contable_'] == 'off') { $sStyleHidden_cuenta_contable_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_contable_']) || $this->nmgp_cmp_hidden['cuenta_contable_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_contable_'])) {
          $this->nm_new_label['cuenta_contable_'] = "Cuenta Contable"; } ?>

    <TD class="scFormLabelOddMult css_cuenta_contable__label" id="hidden_field_label_cuenta_contable_" style="<?php echo $sStyleHidden_cuenta_contable_; ?>" > <?php echo $this->nm_new_label['cuenta_contable_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off') { $sStyleHidden_new_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['new_']) || $this->nmgp_cmp_hidden['new_'] == 'on') {
      if (!isset($this->nm_new_label['new_'])) {
          $this->nm_new_label['new_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_new__label" id="hidden_field_label_new_" style="<?php echo $sStyleHidden_new_; ?>" > <?php echo $this->nm_new_label['new_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta_asiento_']) && $this->nmgp_cmp_hidden['tipo_cuenta_asiento_'] == 'off') { $sStyleHidden_tipo_cuenta_asiento_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_cuenta_asiento_']) || $this->nmgp_cmp_hidden['tipo_cuenta_asiento_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_cuenta_asiento_'])) {
          $this->nm_new_label['tipo_cuenta_asiento_'] = "Tipo Cuenta Asiento"; } ?>

    <TD class="scFormLabelOddMult css_tipo_cuenta_asiento__label" id="hidden_field_label_tipo_cuenta_asiento_" style="<?php echo $sStyleHidden_tipo_cuenta_asiento_; ?>" > <?php echo $this->nm_new_label['tipo_cuenta_asiento_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_nif_deb_']) && $this->nmgp_cmp_hidden['cuenta_nif_deb_'] == 'off') { $sStyleHidden_cuenta_nif_deb_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_nif_deb_']) || $this->nmgp_cmp_hidden['cuenta_nif_deb_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_nif_deb_'])) {
          $this->nm_new_label['cuenta_nif_deb_'] = "Cuenta NIIF Debito"; } ?>

    <TD class="scFormLabelOddMult css_cuenta_nif_deb__label" id="hidden_field_label_cuenta_nif_deb_" style="<?php echo $sStyleHidden_cuenta_nif_deb_; ?>" > <?php echo $this->nm_new_label['cuenta_nif_deb_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['new1_']) && $this->nmgp_cmp_hidden['new1_'] == 'off') { $sStyleHidden_new1_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['new1_']) || $this->nmgp_cmp_hidden['new1_'] == 'on') {
      if (!isset($this->nm_new_label['new1_'])) {
          $this->nm_new_label['new1_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_new1__label" id="hidden_field_label_new1_" style="<?php echo $sStyleHidden_new1_; ?>" > <?php echo $this->nm_new_label['new1_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_nif_cre_']) && $this->nmgp_cmp_hidden['cuenta_nif_cre_'] == 'off') { $sStyleHidden_cuenta_nif_cre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_nif_cre_']) || $this->nmgp_cmp_hidden['cuenta_nif_cre_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_nif_cre_'])) {
          $this->nm_new_label['cuenta_nif_cre_'] = "Cuenta NIIF Credito"; } ?>

    <TD class="scFormLabelOddMult css_cuenta_nif_cre__label" id="hidden_field_label_cuenta_nif_cre_" style="<?php echo $sStyleHidden_cuenta_nif_cre_; ?>" > <?php echo $this->nm_new_label['cuenta_nif_cre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['new2_']) && $this->nmgp_cmp_hidden['new2_'] == 'off') { $sStyleHidden_new2_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['new2_']) || $this->nmgp_cmp_hidden['new2_'] == 'on') {
      if (!isset($this->nm_new_label['new2_'])) {
          $this->nm_new_label['new2_'] = ""; } ?>

    <TD class="scFormLabelOddMult css_new2__label" id="hidden_field_label_new2_" style="<?php echo $sStyleHidden_new2_; ?>" > <?php echo $this->nm_new_label['new2_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_trib_deb_']) && $this->nmgp_cmp_hidden['cuenta_trib_deb_'] == 'off') { $sStyleHidden_cuenta_trib_deb_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_trib_deb_']) || $this->nmgp_cmp_hidden['cuenta_trib_deb_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_trib_deb_'])) {
          $this->nm_new_label['cuenta_trib_deb_'] = "Cta. Tributaria Debito"; } ?>

    <TD class="scFormLabelOddMult css_cuenta_trib_deb__label" id="hidden_field_label_cuenta_trib_deb_" style="<?php echo $sStyleHidden_cuenta_trib_deb_; ?>" > <?php echo $this->nm_new_label['cuenta_trib_deb_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_trib_cre_']) && $this->nmgp_cmp_hidden['cuenta_trib_cre_'] == 'off') { $sStyleHidden_cuenta_trib_cre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cuenta_trib_cre_']) || $this->nmgp_cmp_hidden['cuenta_trib_cre_'] == 'on') {
      if (!isset($this->nm_new_label['cuenta_trib_cre_'])) {
          $this->nm_new_label['cuenta_trib_cre_'] = "Cta. Tributaria Credito"; } ?>

    <TD class="scFormLabelOddMult css_cuenta_trib_cre__label" id="hidden_field_label_cuenta_trib_cre_" style="<?php echo $sStyleHidden_cuenta_trib_cre_; ?>" > <?php echo $this->nm_new_label['cuenta_trib_cre_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['porcentaje_']) && $this->nmgp_cmp_hidden['porcentaje_'] == 'off') { $sStyleHidden_porcentaje_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['porcentaje_']) || $this->nmgp_cmp_hidden['porcentaje_'] == 'on') {
      if (!isset($this->nm_new_label['porcentaje_'])) {
          $this->nm_new_label['porcentaje_'] = "Porcentaje (%)"; } ?>

    <TD class="scFormLabelOddMult css_porcentaje__label" id="hidden_field_label_porcentaje_" style="<?php echo $sStyleHidden_porcentaje_; ?>" > <?php echo $this->nm_new_label['porcentaje_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_detalle_servicio_tmovimiento);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_detalle_servicio_tmovimiento = $this->form_vert_form_detalle_servicio_tmovimiento;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_detalle_servicio_tmovimiento))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_detalle_servicio_tmovimiento as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->tipo_retencion_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_retencion_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['id_master_'] = true;
           $this->nmgp_cmp_readonly['servicio_art_'] = true;
           $this->nmgp_cmp_readonly['cuenta_contable_'] = true;
           $this->nmgp_cmp_readonly['new_'] = true;
           $this->nmgp_cmp_readonly['tipo_cuenta_asiento_'] = true;
           $this->nmgp_cmp_readonly['cuenta_nif_deb_'] = true;
           $this->nmgp_cmp_readonly['new1_'] = true;
           $this->nmgp_cmp_readonly['cuenta_nif_cre_'] = true;
           $this->nmgp_cmp_readonly['new2_'] = true;
           $this->nmgp_cmp_readonly['cuenta_trib_deb_'] = true;
           $this->nmgp_cmp_readonly['cuenta_trib_cre_'] = true;
           $this->nmgp_cmp_readonly['porcentaje_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['id_master_']) || $this->nmgp_cmp_readonly['id_master_'] != "on") {$this->nmgp_cmp_readonly['id_master_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['servicio_art_']) || $this->nmgp_cmp_readonly['servicio_art_'] != "on") {$this->nmgp_cmp_readonly['servicio_art_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_contable_']) || $this->nmgp_cmp_readonly['cuenta_contable_'] != "on") {$this->nmgp_cmp_readonly['cuenta_contable_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['new_']) || $this->nmgp_cmp_readonly['new_'] != "on") {$this->nmgp_cmp_readonly['new_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) || $this->nmgp_cmp_readonly['tipo_cuenta_asiento_'] != "on") {$this->nmgp_cmp_readonly['tipo_cuenta_asiento_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) || $this->nmgp_cmp_readonly['cuenta_nif_deb_'] != "on") {$this->nmgp_cmp_readonly['cuenta_nif_deb_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['new1_']) || $this->nmgp_cmp_readonly['new1_'] != "on") {$this->nmgp_cmp_readonly['new1_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) || $this->nmgp_cmp_readonly['cuenta_nif_cre_'] != "on") {$this->nmgp_cmp_readonly['cuenta_nif_cre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['new2_']) || $this->nmgp_cmp_readonly['new2_'] != "on") {$this->nmgp_cmp_readonly['new2_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) || $this->nmgp_cmp_readonly['cuenta_trib_deb_'] != "on") {$this->nmgp_cmp_readonly['cuenta_trib_deb_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) || $this->nmgp_cmp_readonly['cuenta_trib_cre_'] != "on") {$this->nmgp_cmp_readonly['cuenta_trib_cre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['porcentaje_']) || $this->nmgp_cmp_readonly['porcentaje_'] != "on") {$this->nmgp_cmp_readonly['porcentaje_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->id_master_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_master_']; 
       $id_master_ = $this->id_master_; 
       if (!isset($this->nmgp_cmp_hidden['id_master_']))
       {
           $this->nmgp_cmp_hidden['id_master_'] = 'off';
       }
       $sStyleHidden_id_master_ = '';
       if (isset($sCheckRead_id_master_))
       {
           unset($sCheckRead_id_master_);
       }
       if (isset($this->nmgp_cmp_readonly['id_master_']))
       {
           $sCheckRead_id_master_ = $this->nmgp_cmp_readonly['id_master_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_master_']) && $this->nmgp_cmp_hidden['id_master_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_master_']);
           $sStyleHidden_id_master_ = 'display: none;';
       }
       $bTestReadOnly_id_master_ = true;
       $sStyleReadLab_id_master_ = 'display: none;';
       $sStyleReadInp_id_master_ = '';
       if (isset($this->nmgp_cmp_readonly['id_master_']) && $this->nmgp_cmp_readonly['id_master_'] == 'on')
       {
           $bTestReadOnly_id_master_ = false;
           unset($this->nmgp_cmp_readonly['id_master_']);
           $sStyleReadLab_id_master_ = '';
           $sStyleReadInp_id_master_ = 'display: none;';
       }
       $this->servicio_art_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['servicio_art_']; 
       $servicio_art_ = $this->servicio_art_; 
       $sStyleHidden_servicio_art_ = '';
       if (isset($sCheckRead_servicio_art_))
       {
           unset($sCheckRead_servicio_art_);
       }
       if (isset($this->nmgp_cmp_readonly['servicio_art_']))
       {
           $sCheckRead_servicio_art_ = $this->nmgp_cmp_readonly['servicio_art_'];
       }
       if (isset($this->nmgp_cmp_hidden['servicio_art_']) && $this->nmgp_cmp_hidden['servicio_art_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['servicio_art_']);
           $sStyleHidden_servicio_art_ = 'display: none;';
       }
       $bTestReadOnly_servicio_art_ = true;
       $sStyleReadLab_servicio_art_ = 'display: none;';
       $sStyleReadInp_servicio_art_ = '';
       if (isset($this->nmgp_cmp_readonly['servicio_art_']) && $this->nmgp_cmp_readonly['servicio_art_'] == 'on')
       {
           $bTestReadOnly_servicio_art_ = false;
           unset($this->nmgp_cmp_readonly['servicio_art_']);
           $sStyleReadLab_servicio_art_ = '';
           $sStyleReadInp_servicio_art_ = 'display: none;';
       }
       $this->cuenta_contable_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_contable_']; 
       $cuenta_contable_ = $this->cuenta_contable_; 
       $sStyleHidden_cuenta_contable_ = '';
       if (isset($sCheckRead_cuenta_contable_))
       {
           unset($sCheckRead_cuenta_contable_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_contable_']))
       {
           $sCheckRead_cuenta_contable_ = $this->nmgp_cmp_readonly['cuenta_contable_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_contable_']) && $this->nmgp_cmp_hidden['cuenta_contable_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_contable_']);
           $sStyleHidden_cuenta_contable_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_contable_ = true;
       $sStyleReadLab_cuenta_contable_ = 'display: none;';
       $sStyleReadInp_cuenta_contable_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_contable_']) && $this->nmgp_cmp_readonly['cuenta_contable_'] == 'on')
       {
           $bTestReadOnly_cuenta_contable_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_contable_']);
           $sStyleReadLab_cuenta_contable_ = '';
           $sStyleReadInp_cuenta_contable_ = 'display: none;';
       }
       $this->new_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new_']; 
       $new_ = $this->new_; 
       $sStyleHidden_new_ = '';
       if (isset($sCheckRead_new_))
       {
           unset($sCheckRead_new_);
       }
       if (isset($this->nmgp_cmp_readonly['new_']))
       {
           $sCheckRead_new_ = $this->nmgp_cmp_readonly['new_'];
       }
       if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['new_']);
           $sStyleHidden_new_ = 'display: none;';
       }
       $bTestReadOnly_new_ = true;
       $sStyleReadLab_new_ = 'display: none;';
       $sStyleReadInp_new_ = '';
       if (isset($this->nmgp_cmp_readonly['new_']) && $this->nmgp_cmp_readonly['new_'] == 'on')
       {
           $bTestReadOnly_new_ = false;
           unset($this->nmgp_cmp_readonly['new_']);
           $sStyleReadLab_new_ = '';
           $sStyleReadInp_new_ = 'display: none;';
       }
       $this->tipo_cuenta_asiento_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['tipo_cuenta_asiento_']; 
       $tipo_cuenta_asiento_ = $this->tipo_cuenta_asiento_; 
       $sStyleHidden_tipo_cuenta_asiento_ = '';
       if (isset($sCheckRead_tipo_cuenta_asiento_))
       {
           unset($sCheckRead_tipo_cuenta_asiento_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']))
       {
           $sCheckRead_tipo_cuenta_asiento_ = $this->nmgp_cmp_readonly['tipo_cuenta_asiento_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_cuenta_asiento_']) && $this->nmgp_cmp_hidden['tipo_cuenta_asiento_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_cuenta_asiento_']);
           $sStyleHidden_tipo_cuenta_asiento_ = 'display: none;';
       }
       $bTestReadOnly_tipo_cuenta_asiento_ = true;
       $sStyleReadLab_tipo_cuenta_asiento_ = 'display: none;';
       $sStyleReadInp_tipo_cuenta_asiento_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']) && $this->nmgp_cmp_readonly['tipo_cuenta_asiento_'] == 'on')
       {
           $bTestReadOnly_tipo_cuenta_asiento_ = false;
           unset($this->nmgp_cmp_readonly['tipo_cuenta_asiento_']);
           $sStyleReadLab_tipo_cuenta_asiento_ = '';
           $sStyleReadInp_tipo_cuenta_asiento_ = 'display: none;';
       }
       $this->cuenta_nif_deb_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_deb_']; 
       $cuenta_nif_deb_ = $this->cuenta_nif_deb_; 
       $sStyleHidden_cuenta_nif_deb_ = '';
       if (isset($sCheckRead_cuenta_nif_deb_))
       {
           unset($sCheckRead_cuenta_nif_deb_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']))
       {
           $sCheckRead_cuenta_nif_deb_ = $this->nmgp_cmp_readonly['cuenta_nif_deb_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_nif_deb_']) && $this->nmgp_cmp_hidden['cuenta_nif_deb_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_nif_deb_']);
           $sStyleHidden_cuenta_nif_deb_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_nif_deb_ = true;
       $sStyleReadLab_cuenta_nif_deb_ = 'display: none;';
       $sStyleReadInp_cuenta_nif_deb_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_nif_deb_']) && $this->nmgp_cmp_readonly['cuenta_nif_deb_'] == 'on')
       {
           $bTestReadOnly_cuenta_nif_deb_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_nif_deb_']);
           $sStyleReadLab_cuenta_nif_deb_ = '';
           $sStyleReadInp_cuenta_nif_deb_ = 'display: none;';
       }
       $this->new1_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new1_']; 
       $new1_ = $this->new1_; 
       $sStyleHidden_new1_ = '';
       if (isset($sCheckRead_new1_))
       {
           unset($sCheckRead_new1_);
       }
       if (isset($this->nmgp_cmp_readonly['new1_']))
       {
           $sCheckRead_new1_ = $this->nmgp_cmp_readonly['new1_'];
       }
       if (isset($this->nmgp_cmp_hidden['new1_']) && $this->nmgp_cmp_hidden['new1_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['new1_']);
           $sStyleHidden_new1_ = 'display: none;';
       }
       $bTestReadOnly_new1_ = true;
       $sStyleReadLab_new1_ = 'display: none;';
       $sStyleReadInp_new1_ = '';
       if (isset($this->nmgp_cmp_readonly['new1_']) && $this->nmgp_cmp_readonly['new1_'] == 'on')
       {
           $bTestReadOnly_new1_ = false;
           unset($this->nmgp_cmp_readonly['new1_']);
           $sStyleReadLab_new1_ = '';
           $sStyleReadInp_new1_ = 'display: none;';
       }
       $this->cuenta_nif_cre_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_nif_cre_']; 
       $cuenta_nif_cre_ = $this->cuenta_nif_cre_; 
       $sStyleHidden_cuenta_nif_cre_ = '';
       if (isset($sCheckRead_cuenta_nif_cre_))
       {
           unset($sCheckRead_cuenta_nif_cre_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']))
       {
           $sCheckRead_cuenta_nif_cre_ = $this->nmgp_cmp_readonly['cuenta_nif_cre_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_nif_cre_']) && $this->nmgp_cmp_hidden['cuenta_nif_cre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_nif_cre_']);
           $sStyleHidden_cuenta_nif_cre_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_nif_cre_ = true;
       $sStyleReadLab_cuenta_nif_cre_ = 'display: none;';
       $sStyleReadInp_cuenta_nif_cre_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_nif_cre_']) && $this->nmgp_cmp_readonly['cuenta_nif_cre_'] == 'on')
       {
           $bTestReadOnly_cuenta_nif_cre_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_nif_cre_']);
           $sStyleReadLab_cuenta_nif_cre_ = '';
           $sStyleReadInp_cuenta_nif_cre_ = 'display: none;';
       }
       $this->new2_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['new2_']; 
       $new2_ = $this->new2_; 
       $sStyleHidden_new2_ = '';
       if (isset($sCheckRead_new2_))
       {
           unset($sCheckRead_new2_);
       }
       if (isset($this->nmgp_cmp_readonly['new2_']))
       {
           $sCheckRead_new2_ = $this->nmgp_cmp_readonly['new2_'];
       }
       if (isset($this->nmgp_cmp_hidden['new2_']) && $this->nmgp_cmp_hidden['new2_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['new2_']);
           $sStyleHidden_new2_ = 'display: none;';
       }
       $bTestReadOnly_new2_ = true;
       $sStyleReadLab_new2_ = 'display: none;';
       $sStyleReadInp_new2_ = '';
       if (isset($this->nmgp_cmp_readonly['new2_']) && $this->nmgp_cmp_readonly['new2_'] == 'on')
       {
           $bTestReadOnly_new2_ = false;
           unset($this->nmgp_cmp_readonly['new2_']);
           $sStyleReadLab_new2_ = '';
           $sStyleReadInp_new2_ = 'display: none;';
       }
       $this->cuenta_trib_deb_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_deb_']; 
       $cuenta_trib_deb_ = $this->cuenta_trib_deb_; 
       $sStyleHidden_cuenta_trib_deb_ = '';
       if (isset($sCheckRead_cuenta_trib_deb_))
       {
           unset($sCheckRead_cuenta_trib_deb_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']))
       {
           $sCheckRead_cuenta_trib_deb_ = $this->nmgp_cmp_readonly['cuenta_trib_deb_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_trib_deb_']) && $this->nmgp_cmp_hidden['cuenta_trib_deb_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_trib_deb_']);
           $sStyleHidden_cuenta_trib_deb_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_trib_deb_ = true;
       $sStyleReadLab_cuenta_trib_deb_ = 'display: none;';
       $sStyleReadInp_cuenta_trib_deb_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_trib_deb_']) && $this->nmgp_cmp_readonly['cuenta_trib_deb_'] == 'on')
       {
           $bTestReadOnly_cuenta_trib_deb_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_trib_deb_']);
           $sStyleReadLab_cuenta_trib_deb_ = '';
           $sStyleReadInp_cuenta_trib_deb_ = 'display: none;';
       }
       $this->cuenta_trib_cre_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['cuenta_trib_cre_']; 
       $cuenta_trib_cre_ = $this->cuenta_trib_cre_; 
       $sStyleHidden_cuenta_trib_cre_ = '';
       if (isset($sCheckRead_cuenta_trib_cre_))
       {
           unset($sCheckRead_cuenta_trib_cre_);
       }
       if (isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']))
       {
           $sCheckRead_cuenta_trib_cre_ = $this->nmgp_cmp_readonly['cuenta_trib_cre_'];
       }
       if (isset($this->nmgp_cmp_hidden['cuenta_trib_cre_']) && $this->nmgp_cmp_hidden['cuenta_trib_cre_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cuenta_trib_cre_']);
           $sStyleHidden_cuenta_trib_cre_ = 'display: none;';
       }
       $bTestReadOnly_cuenta_trib_cre_ = true;
       $sStyleReadLab_cuenta_trib_cre_ = 'display: none;';
       $sStyleReadInp_cuenta_trib_cre_ = '';
       if (isset($this->nmgp_cmp_readonly['cuenta_trib_cre_']) && $this->nmgp_cmp_readonly['cuenta_trib_cre_'] == 'on')
       {
           $bTestReadOnly_cuenta_trib_cre_ = false;
           unset($this->nmgp_cmp_readonly['cuenta_trib_cre_']);
           $sStyleReadLab_cuenta_trib_cre_ = '';
           $sStyleReadInp_cuenta_trib_cre_ = 'display: none;';
       }
       $this->porcentaje_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['porcentaje_']; 
       $porcentaje_ = $this->porcentaje_; 
       $sStyleHidden_porcentaje_ = '';
       if (isset($sCheckRead_porcentaje_))
       {
           unset($sCheckRead_porcentaje_);
       }
       if (isset($this->nmgp_cmp_readonly['porcentaje_']))
       {
           $sCheckRead_porcentaje_ = $this->nmgp_cmp_readonly['porcentaje_'];
       }
       if (isset($this->nmgp_cmp_hidden['porcentaje_']) && $this->nmgp_cmp_hidden['porcentaje_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['porcentaje_']);
           $sStyleHidden_porcentaje_ = 'display: none;';
       }
       $bTestReadOnly_porcentaje_ = true;
       $sStyleReadLab_porcentaje_ = 'display: none;';
       $sStyleReadInp_porcentaje_ = '';
       if (isset($this->nmgp_cmp_readonly['porcentaje_']) && $this->nmgp_cmp_readonly['porcentaje_'] == 'on')
       {
           $bTestReadOnly_porcentaje_ = false;
           unset($this->nmgp_cmp_readonly['porcentaje_']);
           $sStyleReadLab_porcentaje_ = '';
           $sStyleReadInp_porcentaje_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_detalle_servicio_tmovimiento[$sc_seq_vert]['id_']; 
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_detalle_servicio_tmovimiento_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_detalle_servicio_tmovimiento_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_detalle_servicio_tmovimiento_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_detalle_servicio_tmovimiento_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_detalle_servicio_tmovimiento_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_detalle_servicio_tmovimiento_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['id_master_']) && $this->nmgp_cmp_hidden['id_master_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_master_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_master_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_master__line" id="hidden_field_data_id_master_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_master_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_master__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_master_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_master_"]) &&  $this->nmgp_cmp_readonly["id_master_"] == "on") { 

 ?>
<input type="hidden" name="id_master_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_master_) . "\">" . $id_master_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_master_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_master_<?php echo $sc_seq_vert ?> css_id_master__line" style="<?php echo $sStyleReadLab_id_master_; ?>"><?php echo $this->form_format_readonly("id_master_", $this->form_encode_input($this->id_master_)); ?></span><span id="id_read_off_id_master_<?php echo $sc_seq_vert ?>" class="css_read_off_id_master_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_master_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_master__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_master_<?php echo $sc_seq_vert ?>" type=text name="id_master_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_master_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_master_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_master_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_master_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_master_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_master_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['servicio_art_']) && $this->nmgp_cmp_hidden['servicio_art_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="servicio_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->servicio_art_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_servicio_art__line" id="hidden_field_data_servicio_art_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_servicio_art_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_servicio_art__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_servicio_art_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["servicio_art_"]) &&  $this->nmgp_cmp_readonly["servicio_art_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
}
if ($this->id_master_ != "" && $this->servicio_art_ != "" && $this->servicio_art_ != "" && $this->id_master_ != "")
{ 
   $this->nm_clear_val("id_master_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("servicio_art_");
   $this->nm_clear_val("id_master_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT servicio_art, (if((select movimiento from relacion_tcuenta_tmovimiento where id=$this->id_master_)=23,(SELECT n.nombre  FROM rh_novedades as n WHERE n.idnovedades = '$this->servicio_art_' limit 1),(SELECT concat(d.referencia_anter,' - ',d.nombre)  FROM articulo as d  WHERE d.idarticulo = '$this->servicio_art_' limit 1)))  FROM detalle_servicos_tmovimiento where id_master=$this->id_master_  ORDER BY servicio_art";

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_servicio_art_'][] = $rs->fields[0];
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
   $servicio_art__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->servicio_art__1))
          {
              foreach ($this->servicio_art__1 as $tmp_servicio_art_)
              {
                  if (trim($tmp_servicio_art_) === trim($cadaselect[1])) { $servicio_art__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->servicio_art_) === trim($cadaselect[1])) { $servicio_art__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="servicio_art_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($servicio_art_) . "\">" . $servicio_art__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_servicio_art_();
   $x = 0 ; 
   $servicio_art__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->servicio_art__1))
          {
              foreach ($this->servicio_art__1 as $tmp_servicio_art_)
              {
                  if (trim($tmp_servicio_art_) === trim($cadaselect[1])) { $servicio_art__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->servicio_art_) === trim($cadaselect[1])) { $servicio_art__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($servicio_art__look))
          {
              $servicio_art__look = $this->servicio_art_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_servicio_art_" . $sc_seq_vert . "\" class=\"css_servicio_art__line\" style=\"" .  $sStyleReadLab_servicio_art_ . "\">" . $this->form_format_readonly("servicio_art_", $this->form_encode_input($servicio_art__look)) . "</span><span id=\"id_read_off_servicio_art_" . $sc_seq_vert . "\" class=\"css_read_off_servicio_art_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_servicio_art_ . "\">";
   echo " <span id=\"idAjaxSelect_servicio_art_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_servicio_art__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_servicio_art_" . $sc_seq_vert . "\" name=\"servicio_art_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->servicio_art_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->servicio_art_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_servicio_art_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_servicio_art_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_contable_']) && $this->nmgp_cmp_hidden['cuenta_contable_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_contable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_contable_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta_contable__line" id="hidden_field_data_cuenta_contable_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_contable_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta_contable__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_contable_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_contable_"]) &&  $this->nmgp_cmp_readonly["cuenta_contable_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_contable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_contable_) . "\">" . $cuenta_contable_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_contable_'] = $this->cuenta_contable_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_contable_ = $aRecData['cuenta_contable_'];
   $this->nm_clear_val("cuenta_contable_");
   $aRecData['cuenta_contable_'] = $this->cuenta_contable_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . $aRecData['cuenta_contable_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_contable_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_contable_])) ? $aLookup[0][$unformatted_value_cuenta_contable_] : $this->cuenta_contable_;
$cuenta_contable__look = (isset($aLookup[0][$unformatted_value_cuenta_contable_])) ? $aLookup[0][$unformatted_value_cuenta_contable_] : $this->cuenta_contable_;
?>
<span id="id_read_on_cuenta_contable_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_contable_<?php echo $sc_seq_vert ?> css_cuenta_contable__line" style="<?php echo $sStyleReadLab_cuenta_contable_; ?>"><?php echo $this->form_format_readonly("cuenta_contable_", str_replace("<", "&lt;", $cuenta_contable__look)); ?></span><span id="id_read_off_cuenta_contable_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_contable_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_contable_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta_contable__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_contable_<?php echo $sc_seq_vert ?>" type=text name="cuenta_contable_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_contable_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=9"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_contable_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_contable_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_contable_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_contable_'] = $this->cuenta_contable_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_contable_ = $aRecData['cuenta_contable_'];
   $this->nm_clear_val("cuenta_contable_");
   $aRecData['cuenta_contable_'] = $this->cuenta_contable_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . ") AND id_puc = " . $aRecData['cuenta_contable_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_contable_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_contable_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_contable_])) ? $aLookup[0][$unformatted_value_cuenta_contable_] : '';
$cuenta_contable__look = (isset($aLookup[0][$unformatted_value_cuenta_contable_])) ? $aLookup[0][$unformatted_value_cuenta_contable_] : '';
?>
<input type="text" id="id_ac_cuenta_contable_<?php echo $sc_seq_vert; ?>" name="cuenta_contable_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_contable_ css_cuenta_contable__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="9" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_contable_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_contable_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_contable_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_contable_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_contable_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['new_']) && $this->nmgp_cmp_hidden['new_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="new_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_new__line" id="hidden_field_data_new_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_new_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_new__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png";
                  $new_ = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
              else {
                  $new_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_new_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_insert*scinok*scout', '', 'modal', '550', '800', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new_ ; ?></font></a></span>
<?php if ($bTestReadOnly_new_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new_"]) &&  $this->nmgp_cmp_readonly["new_"] == "on") { 

 ?>
<input type="hidden" name="new_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new_) . "\">" . $new_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_new_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-new_<?php echo $sc_seq_vert ?> css_new__line" style="<?php echo $sStyleReadLab_new_; ?>"><?php echo $this->form_format_readonly("new_", $this->form_encode_input($this->new_)); ?></span><span id="id_read_off_new_<?php echo $sc_seq_vert ?>" class="css_read_off_new_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_new_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta_asiento_']) && $this->nmgp_cmp_hidden['tipo_cuenta_asiento_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_cuenta_asiento_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_cuenta_asiento__line" id="hidden_field_data_tipo_cuenta_asiento_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_cuenta_asiento_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_cuenta_asiento__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_cuenta_asiento_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta_asiento_"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta_asiento_"] == "on") { 

 if ("1" == $this->tipo_cuenta_asiento_) { $tipo_cuenta_asiento__look = "DEBITO";} 
 if ("2" == $this->tipo_cuenta_asiento_) { $tipo_cuenta_asiento__look = "CREDITO";} 
?>
<input type="hidden" name="tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_cuenta_asiento_) . "\">" . $tipo_cuenta_asiento__look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_cuenta_asiento_) { $tipo_cuenta_asiento__look = "DEBITO";} 
 if ("2" == $this->tipo_cuenta_asiento_) { $tipo_cuenta_asiento__look = "CREDITO";} 
?>
<span id="id_read_on_tipo_cuenta_asiento_<?php echo $sc_seq_vert ; ?>"  class="css_tipo_cuenta_asiento__line" style="<?php echo $sStyleReadLab_tipo_cuenta_asiento_; ?>"><?php echo $this->form_format_readonly("tipo_cuenta_asiento_", $this->form_encode_input($tipo_cuenta_asiento__look)); ?></span><span id="id_read_off_tipo_cuenta_asiento_<?php echo $sc_seq_vert ; ?>" class="css_read_off_tipo_cuenta_asiento_ css_tipo_cuenta_asiento__line" style="<?php echo $sStyleReadInp_tipo_cuenta_asiento_; ?>"><div id="idAjaxRadio_tipo_cuenta_asiento_<?php echo $sc_seq_vert ; ?>" style="display: inline-block"  class="css_tipo_cuenta_asiento__line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_tipo_cuenta_asiento__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_cuenta_asiento_" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_cuenta_asiento_ sc-ui-radio-tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" type=radio name="tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '1'; ?>
<?php  if ("1" == $this->tipo_cuenta_asiento_)  { echo " checked" ;} ?>  onClick="do_ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">DEBITO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOddMult css_tipo_cuenta_asiento__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_cuenta_asiento_" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_cuenta_asiento_ sc-ui-radio-tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" type=radio name="tipo_cuenta_asiento_<?php echo $sc_seq_vert ?>" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_tipo_cuenta_asiento_'][] = '2'; ?>
<?php  if ("2" == $this->tipo_cuenta_asiento_)  { echo " checked" ;} ?>  onClick="do_ajax_form_detalle_servicio_tmovimiento_event_tipo_cuenta_asiento__onclick(<?php echo $sc_seq_vert; ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">CREDITO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_asiento_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_asiento_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_nif_deb_']) && $this->nmgp_cmp_hidden['cuenta_nif_deb_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_nif_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_deb_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta_nif_deb__line" id="hidden_field_data_cuenta_nif_deb_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_nif_deb_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta_nif_deb__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_nif_deb_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_nif_deb_"]) &&  $this->nmgp_cmp_readonly["cuenta_nif_deb_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_nif_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_deb_) . "\">" . $cuenta_nif_deb_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_deb_ = $aRecData['cuenta_nif_deb_'];
   $this->nm_clear_val("cuenta_nif_deb_");
   $aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_deb_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_nif_deb_])) ? $aLookup[0][$unformatted_value_cuenta_nif_deb_] : $this->cuenta_nif_deb_;
$cuenta_nif_deb__look = (isset($aLookup[0][$unformatted_value_cuenta_nif_deb_])) ? $aLookup[0][$unformatted_value_cuenta_nif_deb_] : $this->cuenta_nif_deb_;
?>
<span id="id_read_on_cuenta_nif_deb_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_nif_deb_<?php echo $sc_seq_vert ?> css_cuenta_nif_deb__line" style="<?php echo $sStyleReadLab_cuenta_nif_deb_; ?>"><?php echo $this->form_format_readonly("cuenta_nif_deb_", str_replace("<", "&lt;", $cuenta_nif_deb__look)); ?></span><span id="id_read_off_cuenta_nif_deb_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_nif_deb_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_nif_deb_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta_nif_deb__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_nif_deb_<?php echo $sc_seq_vert ?>" type=text name="cuenta_nif_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_deb_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=9"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_nif_deb_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_nif_deb_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_deb_ = $aRecData['cuenta_nif_deb_'];
   $this->nm_clear_val("cuenta_nif_deb_");
   $aRecData['cuenta_nif_deb_'] = $this->cuenta_nif_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9 and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_deb_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_deb_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_nif_deb_])) ? $aLookup[0][$unformatted_value_cuenta_nif_deb_] : '';
$cuenta_nif_deb__look = (isset($aLookup[0][$unformatted_value_cuenta_nif_deb_])) ? $aLookup[0][$unformatted_value_cuenta_nif_deb_] : '';
?>
<input type="text" id="id_ac_cuenta_nif_deb_<?php echo $sc_seq_vert; ?>" name="cuenta_nif_deb_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_nif_deb_ css_cuenta_nif_deb__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="9" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_nif_deb_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_nif_deb_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_nif_deb_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_nif_deb_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['new1_']) && $this->nmgp_cmp_hidden['new1_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="new1_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new1_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_new1__line" id="hidden_field_data_new1_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_new1_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_new1__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new1_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png";
                  $new1_ = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
              else {
                  $new1_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_new1_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_insert*scinok*scout', '', 'modal', '550', '800', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new1_ ; ?></font></a></span>
<?php if ($bTestReadOnly_new1_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new1_"]) &&  $this->nmgp_cmp_readonly["new1_"] == "on") { 

 ?>
<input type="hidden" name="new1_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new1_) . "\">" . $new1_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_new1_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-new1_<?php echo $sc_seq_vert ?> css_new1__line" style="<?php echo $sStyleReadLab_new1_; ?>"><?php echo $this->form_format_readonly("new1_", $this->form_encode_input($this->new1_)); ?></span><span id="id_read_off_new1_<?php echo $sc_seq_vert ?>" class="css_read_off_new1_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_new1_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new1_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new1_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_nif_cre_']) && $this->nmgp_cmp_hidden['cuenta_nif_cre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_nif_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_cre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta_nif_cre__line" id="hidden_field_data_cuenta_nif_cre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_nif_cre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta_nif_cre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_nif_cre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_nif_cre_"]) &&  $this->nmgp_cmp_readonly["cuenta_nif_cre_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_nif_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_cre_) . "\">" . $cuenta_nif_cre_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_cre_ = $aRecData['cuenta_nif_cre_'];
   $this->nm_clear_val("cuenta_nif_cre_");
   $aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_cre_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_nif_cre_])) ? $aLookup[0][$unformatted_value_cuenta_nif_cre_] : $this->cuenta_nif_cre_;
$cuenta_nif_cre__look = (isset($aLookup[0][$unformatted_value_cuenta_nif_cre_])) ? $aLookup[0][$unformatted_value_cuenta_nif_cre_] : $this->cuenta_nif_cre_;
?>
<span id="id_read_on_cuenta_nif_cre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_nif_cre_<?php echo $sc_seq_vert ?> css_cuenta_nif_cre__line" style="<?php echo $sStyleReadLab_cuenta_nif_cre_; ?>"><?php echo $this->form_format_readonly("cuenta_nif_cre_", str_replace("<", "&lt;", $cuenta_nif_cre__look)); ?></span><span id="id_read_off_cuenta_nif_cre_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_nif_cre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_nif_cre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta_nif_cre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_nif_cre_<?php echo $sc_seq_vert ?>" type=text name="cuenta_nif_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_nif_cre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=9"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_nif_cre_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_nif_cre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_nif_cre_ = $aRecData['cuenta_nif_cre_'];
   $this->nm_clear_val("cuenta_nif_cre_");
   $aRecData['cuenta_nif_cre_'] = $this->cuenta_nif_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_nif_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_nif_cre_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_nif_cre_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_nif_cre_])) ? $aLookup[0][$unformatted_value_cuenta_nif_cre_] : '';
$cuenta_nif_cre__look = (isset($aLookup[0][$unformatted_value_cuenta_nif_cre_])) ? $aLookup[0][$unformatted_value_cuenta_nif_cre_] : '';
?>
<input type="text" id="id_ac_cuenta_nif_cre_<?php echo $sc_seq_vert; ?>" name="cuenta_nif_cre_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_nif_cre_ css_cuenta_nif_cre__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="9" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 9, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cuenta_nif_cre_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_nif_cre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_nif_cre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_nif_cre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['new2_']) && $this->nmgp_cmp_hidden['new2_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="new2_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new2_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_new2__line" id="hidden_field_data_new2_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_new2_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_new2__line" style="vertical-align: top;padding: 0px"><?php
          if (!is_file($this->Ini->root  . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png"))
          { 
              $new2_ = "&nbsp;" ;  
          } 
          else 
          { 
              if ($this->Ini->Export_img_zip) {
                  $this->Ini->Img_export_zip[] = $this->Ini->root . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png";
                  $new2_ = "<img border=\"0\" src=\"scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
              else {
                  $new2_ = "<img border=\"0\" src=\"" . $this->Ini->path_imag_cab . "/scriptcase__NM__ico__NM__form_red_add_16.png\"/>" ; 
              }
          } 
?>
<span id="id_imghtml_new2_<?php echo $sc_seq_vert; ?>"><a href="javascript:nm_gp_submit('<?php echo $this->Ini->link_control_puc_edit . "', '$this->nm_location', 'NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scout', '', 'modal', '550', '800', 'control_puc')\"><font color=\"" . $this->Ini->cor_link_dados . "\">" . $new2_ ; ?></font></a></span>
<?php if ($bTestReadOnly_new2_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new2_"]) &&  $this->nmgp_cmp_readonly["new2_"] == "on") { 

 ?>
<input type="hidden" name="new2_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($new2_) . "\">" . $new2_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_new2_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-new2_<?php echo $sc_seq_vert ?> css_new2__line" style="<?php echo $sStyleReadLab_new2_; ?>"><?php echo $this->form_format_readonly("new2_", $this->form_encode_input($this->new2_)); ?></span><span id="id_read_off_new2_<?php echo $sc_seq_vert ?>" class="css_read_off_new2_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_new2_; ?>"></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new2_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new2_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_trib_deb_']) && $this->nmgp_cmp_hidden['cuenta_trib_deb_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_trib_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_deb_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta_trib_deb__line" id="hidden_field_data_cuenta_trib_deb_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_trib_deb_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta_trib_deb__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_trib_deb_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_trib_deb_"]) &&  $this->nmgp_cmp_readonly["cuenta_trib_deb_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_trib_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_deb_) . "\">" . $cuenta_trib_deb_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_deb_ = $aRecData['cuenta_trib_deb_'];
   $this->nm_clear_val("cuenta_trib_deb_");
   $aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_deb_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_trib_deb_])) ? $aLookup[0][$unformatted_value_cuenta_trib_deb_] : $this->cuenta_trib_deb_;
$cuenta_trib_deb__look = (isset($aLookup[0][$unformatted_value_cuenta_trib_deb_])) ? $aLookup[0][$unformatted_value_cuenta_trib_deb_] : $this->cuenta_trib_deb_;
?>
<span id="id_read_on_cuenta_trib_deb_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_trib_deb_<?php echo $sc_seq_vert ?> css_cuenta_trib_deb__line" style="<?php echo $sStyleReadLab_cuenta_trib_deb_; ?>"><?php echo $this->form_format_readonly("cuenta_trib_deb_", str_replace("<", "&lt;", $cuenta_trib_deb__look)); ?></span><span id="id_read_off_cuenta_trib_deb_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_trib_deb_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_trib_deb_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta_trib_deb__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_trib_deb_<?php echo $sc_seq_vert ?>" type=text name="cuenta_trib_deb_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_deb_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_trib_deb_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_trib_deb_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_trib_deb_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_deb_ = $aRecData['cuenta_trib_deb_'];
   $this->nm_clear_val("cuenta_trib_deb_");
   $aRecData['cuenta_trib_deb_'] = $this->cuenta_trib_deb_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_deb_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_deb_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_deb_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_trib_deb_])) ? $aLookup[0][$unformatted_value_cuenta_trib_deb_] : '';
$cuenta_trib_deb__look = (isset($aLookup[0][$unformatted_value_cuenta_trib_deb_])) ? $aLookup[0][$unformatted_value_cuenta_trib_deb_] : '';
?>
<input type="text" id="id_ac_cuenta_trib_deb_<?php echo $sc_seq_vert; ?>" name="cuenta_trib_deb_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_trib_deb_ css_cuenta_trib_deb__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="20" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_trib_deb_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_trib_deb_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_trib_deb_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_trib_deb_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_trib_deb_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cuenta_trib_cre_']) && $this->nmgp_cmp_hidden['cuenta_trib_cre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuenta_trib_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_cre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cuenta_trib_cre__line" id="hidden_field_data_cuenta_trib_cre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cuenta_trib_cre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cuenta_trib_cre__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cuenta_trib_cre_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta_trib_cre_"]) &&  $this->nmgp_cmp_readonly["cuenta_trib_cre_"] == "on") { 

 ?>
<input type="hidden" name="cuenta_trib_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_cre_) . "\">" . $cuenta_trib_cre_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_cre_ = $aRecData['cuenta_trib_cre_'];
   $this->nm_clear_val("cuenta_trib_cre_");
   $aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_cre_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_trib_cre_])) ? $aLookup[0][$unformatted_value_cuenta_trib_cre_] : $this->cuenta_trib_cre_;
$cuenta_trib_cre__look = (isset($aLookup[0][$unformatted_value_cuenta_trib_cre_])) ? $aLookup[0][$unformatted_value_cuenta_trib_cre_] : $this->cuenta_trib_cre_;
?>
<span id="id_read_on_cuenta_trib_cre_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cuenta_trib_cre_<?php echo $sc_seq_vert ?> css_cuenta_trib_cre__line" style="<?php echo $sStyleReadLab_cuenta_trib_cre_; ?>"><?php echo $this->form_format_readonly("cuenta_trib_cre_", str_replace("<", "&lt;", $cuenta_trib_cre__look)); ?></span><span id="id_read_off_cuenta_trib_cre_<?php echo $sc_seq_vert ?>" class="css_read_off_cuenta_trib_cre_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cuenta_trib_cre_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cuenta_trib_cre__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cuenta_trib_cre_<?php echo $sc_seq_vert ?>" type=text name="cuenta_trib_cre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cuenta_trib_cre_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_trib_cre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_trib_cre_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_trib_cre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'] = array(); 
    }

   $old_value_id_master_ = $this->id_master_;
   $old_value_cuenta_contable_ = $this->cuenta_contable_;
   $old_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $old_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $old_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $old_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $old_value_porcentaje_ = $this->porcentaje_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();

   $this->cuenta_trib_cre_ = $aRecData['cuenta_trib_cre_'];
   $this->nm_clear_val("cuenta_trib_cre_");
   $aRecData['cuenta_trib_cre_'] = $this->cuenta_trib_cre_;

   $unformatted_value_id_master_ = $this->id_master_;
   $unformatted_value_cuenta_contable_ = $this->cuenta_contable_;
   $unformatted_value_cuenta_nif_deb_ = $this->cuenta_nif_deb_;
   $unformatted_value_cuenta_nif_cre_ = $this->cuenta_nif_cre_;
   $unformatted_value_cuenta_trib_deb_ = $this->cuenta_trib_deb_;
   $unformatted_value_cuenta_trib_cre_ = $this->cuenta_trib_cre_;
   $unformatted_value_porcentaje_ = $this->porcentaje_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id_puc, concat(cuenta_cmp,cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9  and tipo=" . $_SESSION['tip_puc'] . " " . $_SESSION['tip_niif'] . ") AND id_puc = " . $aRecData['cuenta_trib_cre_'] . " ORDER BY id_puc";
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

   $this->id_master_ = $old_value_id_master_;
   $this->cuenta_contable_ = $old_value_cuenta_contable_;
   $this->cuenta_nif_deb_ = $old_value_cuenta_nif_deb_;
   $this->cuenta_nif_cre_ = $old_value_cuenta_nif_cre_;
   $this->cuenta_trib_deb_ = $old_value_cuenta_trib_deb_;
   $this->cuenta_trib_cre_ = $old_value_cuenta_trib_cre_;
   $this->porcentaje_ = $old_value_porcentaje_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['cuenta_trib_cre_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['Lookup_cuenta_trib_cre_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cuenta_trib_cre_])) ? $aLookup[0][$unformatted_value_cuenta_trib_cre_] : '';
$cuenta_trib_cre__look = (isset($aLookup[0][$unformatted_value_cuenta_trib_cre_])) ? $aLookup[0][$unformatted_value_cuenta_trib_cre_] : '';
?>
<input type="text" id="id_ac_cuenta_trib_cre_<?php echo $sc_seq_vert; ?>" name="cuenta_trib_cre_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-cuenta_trib_cre_ css_cuenta_trib_cre__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="20" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cuenta_trib_cre_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cuenta_trib_cre_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cuenta_trib_cre_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_trib_cre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_trib_cre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['porcentaje_']) && $this->nmgp_cmp_hidden['porcentaje_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="porcentaje_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($porcentaje_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_porcentaje__line" id="hidden_field_data_porcentaje_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_porcentaje_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_porcentaje__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_porcentaje_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["porcentaje_"]) &&  $this->nmgp_cmp_readonly["porcentaje_"] == "on") { 

 ?>
<input type="hidden" name="porcentaje_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($porcentaje_) . "\">" . $porcentaje_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_porcentaje_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-porcentaje_<?php echo $sc_seq_vert ?> css_porcentaje__line" style="<?php echo $sStyleReadLab_porcentaje_; ?>"><?php echo $this->form_format_readonly("porcentaje_", $this->form_encode_input($this->porcentaje_)); ?></span><span id="id_read_off_porcentaje_<?php echo $sc_seq_vert ?>" class="css_read_off_porcentaje_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_porcentaje_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_porcentaje__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_porcentaje_<?php echo $sc_seq_vert ?>" type=text name="porcentaje_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($porcentaje_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['porcentaje_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['porcentaje_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['porcentaje_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_porcentaje_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_porcentaje_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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
        if (isset($sCheckRead_id_master_))
       {
           $this->nmgp_cmp_readonly['id_master_'] = $sCheckRead_id_master_;
       }
       if ('display: none;' == $sStyleHidden_id_master_)
       {
           $this->nmgp_cmp_hidden['id_master_'] = 'off';
       }
       if (isset($sCheckRead_servicio_art_))
       {
           $this->nmgp_cmp_readonly['servicio_art_'] = $sCheckRead_servicio_art_;
       }
       if ('display: none;' == $sStyleHidden_servicio_art_)
       {
           $this->nmgp_cmp_hidden['servicio_art_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_contable_))
       {
           $this->nmgp_cmp_readonly['cuenta_contable_'] = $sCheckRead_cuenta_contable_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_contable_)
       {
           $this->nmgp_cmp_hidden['cuenta_contable_'] = 'off';
       }
       if (isset($sCheckRead_new_))
       {
           $this->nmgp_cmp_readonly['new_'] = $sCheckRead_new_;
       }
       if ('display: none;' == $sStyleHidden_new_)
       {
           $this->nmgp_cmp_hidden['new_'] = 'off';
       }
       if (isset($sCheckRead_tipo_cuenta_asiento_))
       {
           $this->nmgp_cmp_readonly['tipo_cuenta_asiento_'] = $sCheckRead_tipo_cuenta_asiento_;
       }
       if ('display: none;' == $sStyleHidden_tipo_cuenta_asiento_)
       {
           $this->nmgp_cmp_hidden['tipo_cuenta_asiento_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_nif_deb_))
       {
           $this->nmgp_cmp_readonly['cuenta_nif_deb_'] = $sCheckRead_cuenta_nif_deb_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_nif_deb_)
       {
           $this->nmgp_cmp_hidden['cuenta_nif_deb_'] = 'off';
       }
       if (isset($sCheckRead_new1_))
       {
           $this->nmgp_cmp_readonly['new1_'] = $sCheckRead_new1_;
       }
       if ('display: none;' == $sStyleHidden_new1_)
       {
           $this->nmgp_cmp_hidden['new1_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_nif_cre_))
       {
           $this->nmgp_cmp_readonly['cuenta_nif_cre_'] = $sCheckRead_cuenta_nif_cre_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_nif_cre_)
       {
           $this->nmgp_cmp_hidden['cuenta_nif_cre_'] = 'off';
       }
       if (isset($sCheckRead_new2_))
       {
           $this->nmgp_cmp_readonly['new2_'] = $sCheckRead_new2_;
       }
       if ('display: none;' == $sStyleHidden_new2_)
       {
           $this->nmgp_cmp_hidden['new2_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_trib_deb_))
       {
           $this->nmgp_cmp_readonly['cuenta_trib_deb_'] = $sCheckRead_cuenta_trib_deb_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_trib_deb_)
       {
           $this->nmgp_cmp_hidden['cuenta_trib_deb_'] = 'off';
       }
       if (isset($sCheckRead_cuenta_trib_cre_))
       {
           $this->nmgp_cmp_readonly['cuenta_trib_cre_'] = $sCheckRead_cuenta_trib_cre_;
       }
       if ('display: none;' == $sStyleHidden_cuenta_trib_cre_)
       {
           $this->nmgp_cmp_hidden['cuenta_trib_cre_'] = 'off';
       }
       if (isset($sCheckRead_porcentaje_))
       {
           $this->nmgp_cmp_readonly['porcentaje_'] = $sCheckRead_porcentaje_;
       }
       if ('display: none;' == $sStyleHidden_porcentaje_)
       {
           $this->nmgp_cmp_hidden['porcentaje_'] = 'off';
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
       $this->form_vert_form_detalle_servicio_tmovimiento = $guarda_form_vert_form_detalle_servicio_tmovimiento;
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-6", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-9", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_detalle_servicio_tmovimiento");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_detalle_servicio_tmovimiento");
 parent.scAjaxDetailHeight("form_detalle_servicio_tmovimiento", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_detalle_servicio_tmovimiento", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_detalle_servicio_tmovimiento", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['sc_modal'])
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
		if ($("#sc_b_upd_b.sc-unique-btn-9").length && $("#sc_b_upd_b.sc-unique-btn-9").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_detalle_servicio_tmovimiento']['buttonStatus'] = $this->nmgp_botoes;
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
