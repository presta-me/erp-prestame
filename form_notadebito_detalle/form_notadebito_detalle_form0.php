<?php
class form_notadebito_detalle_form extends form_notadebito_detalle_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - notacredito_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - notacredito_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_redir_atualiz'] == 'ok')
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_notadebito_detalle/form_notadebito_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_notadebito_detalle_sajax_js.php");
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

 function nm_field_disabled(Fields, Opt, Seq, Opcao) {
  if (Opcao != null) {
      opcao = Opcao;
  }
  else {
      opcao = "<?php if ($GLOBALS["erro_incl"] == 1) {echo "novo";} else {echo $this->nmgp_opcao;} ?>";
  }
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
     ini = 1;
     xx = document.F1.sc_contr_vert.value;
     if (Seq != null) 
     {
         ini = parseInt(Seq);
         xx  = ini + 1;
     }
     if (F_name == "vruni_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "vruni_" + ii;
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
        }
     }
  }
 } // nm_field_disabled
 function nm_field_disabled_reset() {
  for (var i = 0; i < iAjaxNewLine; i++) {
    nm_field_disabled("vruni_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('form_notadebito_detalle_jquery.php');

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

  var iSeq_articulo_ = $(".sc-ui-autocomp-articulo_", elem).attr("id").substr(15);

  $(".sc-ui-autocomp-articulo_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "articulo_" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_notadebito_detalle_event_articulo__onchange) { do_ajax_form_notadebito_detalle_event_articulo__onchange(sRow); }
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
     url: "form_notadebito_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_articulo_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'articulo_' != sId ? sId.substr(9) : '';
    if ("" == $(this).val()) {
     do_ajax_form_notadebito_detalle_event_articulo__onchange(sRow);
    }
   },
   focus: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'articulo_' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'articulo_' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    do_ajax_form_notadebito_detalle_event_articulo__onchange(sRow);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_articulo_", elem).on("focus", function() {
    $("#id_sc_field_articulo_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_articulo_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_notadebito_detalle_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_notadebito_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_notadebito_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - notacredito_detalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - notacredito_detalle"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_nd_']))
   {
       $this->nmgp_cmp_hidden['id_nd_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['notacreditoid_']))
   {
       $this->nmgp_cmp_hidden['notacreditoid_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['grupo_art_']))
   {
       $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_detalle_incons_']))
   {
       $this->nmgp_cmp_hidden['id_detalle_incons_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['impoconsumo_valor_']))
   {
       $this->nmgp_cmp_hidden['impoconsumo_valor_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['sobretasa_valor_']))
   {
       $this->nmgp_cmp_hidden['sobretasa_valor_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['cant_presentacion_']))
   {
       $this->nmgp_cmp_hidden['cant_presentacion_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['notacreditoid_']) && $this->nmgp_cmp_hidden['notacreditoid_'] == 'off') { $sStyleHidden_notacreditoid_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['notacreditoid_']) || $this->nmgp_cmp_hidden['notacreditoid_'] == 'on') {
      if (!isset($this->nm_new_label['notacreditoid_'])) {
          $this->nm_new_label['notacreditoid_'] = "Notacreditoid"; } ?>

    <TD class="scFormLabelOddMult css_notacreditoid__label" id="hidden_field_label_notacreditoid_" style="<?php echo $sStyleHidden_notacreditoid_; ?>" > <?php echo $this->nm_new_label['notacreditoid_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sStyleHidden_articulo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulo_']) || $this->nmgp_cmp_hidden['articulo_'] == 'on') {
      if (!isset($this->nm_new_label['articulo_'])) {
          $this->nm_new_label['articulo_'] = "Articulo"; } ?>

    <TD class="scFormLabelOddMult css_articulo__label" id="hidden_field_label_articulo_" style="<?php echo $sStyleHidden_articulo_; ?>" > <?php echo $this->nm_new_label['articulo_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['un_medida_']) && $this->nmgp_cmp_hidden['un_medida_'] == 'off') { $sStyleHidden_un_medida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['un_medida_']) || $this->nmgp_cmp_hidden['un_medida_'] == 'on') {
      if (!isset($this->nm_new_label['un_medida_'])) {
          $this->nm_new_label['un_medida_'] = "Und"; } ?>

    <TD class="scFormLabelOddMult css_un_medida__label" id="hidden_field_label_un_medida_" style="<?php echo $sStyleHidden_un_medida_; ?>" > <?php echo $this->nm_new_label['un_medida_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_dev_']) && $this->nmgp_cmp_hidden['cant_dev_'] == 'off') { $sStyleHidden_cant_dev_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_dev_']) || $this->nmgp_cmp_hidden['cant_dev_'] == 'on') {
      if (!isset($this->nm_new_label['cant_dev_'])) {
          $this->nm_new_label['cant_dev_'] = "Cant Comp."; } ?>

    <TD class="scFormLabelOddMult css_cant_dev__label" id="hidden_field_label_cant_dev_" style="<?php echo $sStyleHidden_cant_dev_; ?>" > <?php echo $this->nm_new_label['cant_dev_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_']) && $this->nmgp_cmp_hidden['cant_'] == 'off') { $sStyleHidden_cant_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_']) || $this->nmgp_cmp_hidden['cant_'] == 'on') {
      if (!isset($this->nm_new_label['cant_'])) {
          $this->nm_new_label['cant_'] = "Cant Dev"; } ?>

    <TD class="scFormLabelOddMult css_cant__label" id="hidden_field_label_cant_" style="<?php echo $sStyleHidden_cant_; ?>" > <?php echo $this->nm_new_label['cant_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['vruni_']) && $this->nmgp_cmp_hidden['vruni_'] == 'off') { $sStyleHidden_vruni_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['vruni_']) || $this->nmgp_cmp_hidden['vruni_'] == 'on') {
      if (!isset($this->nm_new_label['vruni_'])) {
          $this->nm_new_label['vruni_'] = "Vruni"; } ?>

    <TD class="scFormLabelOddMult css_vruni__label" id="hidden_field_label_vruni_" style="<?php echo $sStyleHidden_vruni_; ?>" > <?php echo $this->nm_new_label['vruni_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['descuento_']) && $this->nmgp_cmp_hidden['descuento_'] == 'off') { $sStyleHidden_descuento_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['descuento_']) || $this->nmgp_cmp_hidden['descuento_'] == 'on') {
      if (!isset($this->nm_new_label['descuento_'])) {
          $this->nm_new_label['descuento_'] = "Descuento"; } ?>

    <TD class="scFormLabelOddMult css_descuento__label" id="hidden_field_label_descuento_" style="<?php echo $sStyleHidden_descuento_; ?>" > <?php echo $this->nm_new_label['descuento_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['otro_dscto_']) && $this->nmgp_cmp_hidden['otro_dscto_'] == 'off') { $sStyleHidden_otro_dscto_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['otro_dscto_']) || $this->nmgp_cmp_hidden['otro_dscto_'] == 'on') {
      if (!isset($this->nm_new_label['otro_dscto_'])) {
          $this->nm_new_label['otro_dscto_'] = "Otro Dscto"; } ?>

    <TD class="scFormLabelOddMult css_otro_dscto__label" id="hidden_field_label_otro_dscto_" style="<?php echo $sStyleHidden_otro_dscto_; ?>" > <?php echo $this->nm_new_label['otro_dscto_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sStyleHidden_iva_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['iva_']) || $this->nmgp_cmp_hidden['iva_'] == 'on') {
      if (!isset($this->nm_new_label['iva_'])) {
          $this->nm_new_label['iva_'] = "VR IVA"; } ?>

    <TD class="scFormLabelOddMult css_iva__label" id="hidden_field_label_iva_" style="<?php echo $sStyleHidden_iva_; ?>" > <?php echo $this->nm_new_label['iva_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sStyleHidden_total_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['total_']) || $this->nmgp_cmp_hidden['total_'] == 'on') {
      if (!isset($this->nm_new_label['total_'])) {
          $this->nm_new_label['total_'] = "Total"; } ?>

    <TD class="scFormLabelOddMult css_total__label" id="hidden_field_label_total_" style="<?php echo $sStyleHidden_total_; ?>" > <?php echo $this->nm_new_label['total_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['grupo_art_']) && $this->nmgp_cmp_hidden['grupo_art_'] == 'off') { $sStyleHidden_grupo_art_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['grupo_art_']) || $this->nmgp_cmp_hidden['grupo_art_'] == 'on') {
      if (!isset($this->nm_new_label['grupo_art_'])) {
          $this->nm_new_label['grupo_art_'] = "Grupo Art"; } ?>

    <TD class="scFormLabelOddMult css_grupo_art__label" id="hidden_field_label_grupo_art_" style="<?php echo $sStyleHidden_grupo_art_; ?>" > <?php echo $this->nm_new_label['grupo_art_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_detalle_incons_']) && $this->nmgp_cmp_hidden['id_detalle_incons_'] == 'off') { $sStyleHidden_id_detalle_incons_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_detalle_incons_']) || $this->nmgp_cmp_hidden['id_detalle_incons_'] == 'on') {
      if (!isset($this->nm_new_label['id_detalle_incons_'])) {
          $this->nm_new_label['id_detalle_incons_'] = "Id Detalle Incons"; } ?>

    <TD class="scFormLabelOddMult css_id_detalle_incons__label" id="hidden_field_label_id_detalle_incons_" style="<?php echo $sStyleHidden_id_detalle_incons_; ?>" > <?php echo $this->nm_new_label['id_detalle_incons_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_nd_']) || $this->nmgp_cmp_hidden['id_nd_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_nd_'])) {
          $this->nm_new_label['id_nd_'] = "Id Nd"; } ?>

    <TD class="scFormLabelOddMult css_id_nd__label" id="hidden_field_label_id_nd_" style="<?php echo $sStyleHidden_id_nd_; ?>" > <?php echo $this->nm_new_label['id_nd_'] ?> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['impoconsumo_valor_']) && $this->nmgp_cmp_hidden['impoconsumo_valor_'] == 'off') { $sStyleHidden_impoconsumo_valor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['impoconsumo_valor_']) || $this->nmgp_cmp_hidden['impoconsumo_valor_'] == 'on') {
      if (!isset($this->nm_new_label['impoconsumo_valor_'])) {
          $this->nm_new_label['impoconsumo_valor_'] = "Impoconsumo Valor"; } ?>

    <TD class="scFormLabelOddMult css_impoconsumo_valor__label" id="hidden_field_label_impoconsumo_valor_" style="<?php echo $sStyleHidden_impoconsumo_valor_; ?>" > <?php echo $this->nm_new_label['impoconsumo_valor_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['sobretasa_valor_']) && $this->nmgp_cmp_hidden['sobretasa_valor_'] == 'off') { $sStyleHidden_sobretasa_valor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['sobretasa_valor_']) || $this->nmgp_cmp_hidden['sobretasa_valor_'] == 'on') {
      if (!isset($this->nm_new_label['sobretasa_valor_'])) {
          $this->nm_new_label['sobretasa_valor_'] = "Sobretasa Valor"; } ?>

    <TD class="scFormLabelOddMult css_sobretasa_valor__label" id="hidden_field_label_sobretasa_valor_" style="<?php echo $sStyleHidden_sobretasa_valor_; ?>" > <?php echo $this->nm_new_label['sobretasa_valor_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['virtual_atributos_']) && $this->nmgp_cmp_hidden['virtual_atributos_'] == 'off') { $sStyleHidden_virtual_atributos_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['virtual_atributos_']) || $this->nmgp_cmp_hidden['virtual_atributos_'] == 'on') {
      if (!isset($this->nm_new_label['virtual_atributos_'])) {
          $this->nm_new_label['virtual_atributos_'] = "Atributos (Color, talla...)"; } ?>

    <TD class="scFormLabelOddMult css_virtual_atributos__label" id="hidden_field_label_virtual_atributos_" style="<?php echo $sStyleHidden_virtual_atributos_; ?>" > <?php echo $this->nm_new_label['virtual_atributos_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_presentacion_']) && $this->nmgp_cmp_hidden['cant_presentacion_'] == 'off') { $sStyleHidden_cant_presentacion_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_presentacion_']) || $this->nmgp_cmp_hidden['cant_presentacion_'] == 'on') {
      if (!isset($this->nm_new_label['cant_presentacion_'])) {
          $this->nm_new_label['cant_presentacion_'] = "Cant Presentacion"; } ?>

    <TD class="scFormLabelOddMult css_cant_presentacion__label" id="hidden_field_label_cant_presentacion_" style="<?php echo $sStyleHidden_cant_presentacion_; ?>" > <?php echo $this->nm_new_label['cant_presentacion_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_notadebito_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_notadebito_detalle = $this->form_vert_form_notadebito_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_notadebito_detalle))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['articulo_']))
           {
               $this->nmgp_cmp_readonly['articulo_'] = 'on';
           }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_nd_']))
           {
               $this->nmgp_cmp_readonly['id_nd_'] = 'on';
           }
   foreach ($this->form_vert_form_notadebito_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->porcentaje_iva_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['porcentaje_iva_'];
       $this->id_remision_compra_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['id_remision_compra_'];
       $this->color_nota_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['color_nota_'];
       $this->cant_comprada_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['cant_comprada_'];
       $this->un_medida_comprada_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['un_medida_comprada_'];
       $this->valor_uni_comprado_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['valor_uni_comprado_'];
       $this->descuento_comp_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['descuento_comp_'];
       $this->otros_dscto_compra_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['otros_dscto_compra_'];
       $this->unidades_devueltas_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['unidades_devueltas_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['notacreditoid_'] = true;
           $this->nmgp_cmp_readonly['articulo_'] = true;
           $this->nmgp_cmp_readonly['un_medida_'] = true;
           $this->nmgp_cmp_readonly['cant_dev_'] = true;
           $this->nmgp_cmp_readonly['cant_'] = true;
           $this->nmgp_cmp_readonly['vruni_'] = true;
           $this->nmgp_cmp_readonly['descuento_'] = true;
           $this->nmgp_cmp_readonly['otro_dscto_'] = true;
           $this->nmgp_cmp_readonly['iva_'] = true;
           $this->nmgp_cmp_readonly['total_'] = true;
           $this->nmgp_cmp_readonly['grupo_art_'] = true;
           $this->nmgp_cmp_readonly['id_detalle_incons_'] = true;
           $this->nmgp_cmp_readonly['id_nd_'] = true;
           $this->nmgp_cmp_readonly['impoconsumo_valor_'] = true;
           $this->nmgp_cmp_readonly['sobretasa_valor_'] = true;
           $this->nmgp_cmp_readonly['virtual_atributos_'] = true;
           $this->nmgp_cmp_readonly['cant_presentacion_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['notacreditoid_']) || $this->nmgp_cmp_readonly['notacreditoid_'] != "on") {$this->nmgp_cmp_readonly['notacreditoid_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['articulo_']) || $this->nmgp_cmp_readonly['articulo_'] != "on") {$this->nmgp_cmp_readonly['articulo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['un_medida_']) || $this->nmgp_cmp_readonly['un_medida_'] != "on") {$this->nmgp_cmp_readonly['un_medida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_dev_']) || $this->nmgp_cmp_readonly['cant_dev_'] != "on") {$this->nmgp_cmp_readonly['cant_dev_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_']) || $this->nmgp_cmp_readonly['cant_'] != "on") {$this->nmgp_cmp_readonly['cant_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['vruni_']) || $this->nmgp_cmp_readonly['vruni_'] != "on") {$this->nmgp_cmp_readonly['vruni_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['descuento_']) || $this->nmgp_cmp_readonly['descuento_'] != "on") {$this->nmgp_cmp_readonly['descuento_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['otro_dscto_']) || $this->nmgp_cmp_readonly['otro_dscto_'] != "on") {$this->nmgp_cmp_readonly['otro_dscto_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['iva_']) || $this->nmgp_cmp_readonly['iva_'] != "on") {$this->nmgp_cmp_readonly['iva_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['total_']) || $this->nmgp_cmp_readonly['total_'] != "on") {$this->nmgp_cmp_readonly['total_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['grupo_art_']) || $this->nmgp_cmp_readonly['grupo_art_'] != "on") {$this->nmgp_cmp_readonly['grupo_art_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_detalle_incons_']) || $this->nmgp_cmp_readonly['id_detalle_incons_'] != "on") {$this->nmgp_cmp_readonly['id_detalle_incons_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_nd_']) || $this->nmgp_cmp_readonly['id_nd_'] != "on") {$this->nmgp_cmp_readonly['id_nd_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['impoconsumo_valor_']) || $this->nmgp_cmp_readonly['impoconsumo_valor_'] != "on") {$this->nmgp_cmp_readonly['impoconsumo_valor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['sobretasa_valor_']) || $this->nmgp_cmp_readonly['sobretasa_valor_'] != "on") {$this->nmgp_cmp_readonly['sobretasa_valor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['virtual_atributos_']) || $this->nmgp_cmp_readonly['virtual_atributos_'] != "on") {$this->nmgp_cmp_readonly['virtual_atributos_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_presentacion_']) || $this->nmgp_cmp_readonly['cant_presentacion_'] != "on") {$this->nmgp_cmp_readonly['cant_presentacion_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->notacreditoid_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['notacreditoid_']; 
       $notacreditoid_ = $this->notacreditoid_; 
       if (!isset($this->nmgp_cmp_hidden['notacreditoid_']))
       {
           $this->nmgp_cmp_hidden['notacreditoid_'] = 'off';
       }
       $sStyleHidden_notacreditoid_ = '';
       if (isset($sCheckRead_notacreditoid_))
       {
           unset($sCheckRead_notacreditoid_);
       }
       if (isset($this->nmgp_cmp_readonly['notacreditoid_']))
       {
           $sCheckRead_notacreditoid_ = $this->nmgp_cmp_readonly['notacreditoid_'];
       }
       if (isset($this->nmgp_cmp_hidden['notacreditoid_']) && $this->nmgp_cmp_hidden['notacreditoid_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['notacreditoid_']);
           $sStyleHidden_notacreditoid_ = 'display: none;';
       }
       $bTestReadOnly_notacreditoid_ = true;
       $sStyleReadLab_notacreditoid_ = 'display: none;';
       $sStyleReadInp_notacreditoid_ = '';
       if (isset($this->nmgp_cmp_readonly['notacreditoid_']) && $this->nmgp_cmp_readonly['notacreditoid_'] == 'on')
       {
           $bTestReadOnly_notacreditoid_ = false;
           unset($this->nmgp_cmp_readonly['notacreditoid_']);
           $sStyleReadLab_notacreditoid_ = '';
           $sStyleReadInp_notacreditoid_ = 'display: none;';
       }
       $this->articulo_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['articulo_']; 
       $articulo_ = $this->articulo_; 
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
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on"))
       {
           $bTestReadOnly_articulo_ = false;
           unset($this->nmgp_cmp_readonly['articulo_']);
           $sStyleReadLab_articulo_ = '';
           $sStyleReadInp_articulo_ = 'display: none;';
       }
       $this->un_medida_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['un_medida_']; 
       $un_medida_ = $this->un_medida_; 
       $sStyleHidden_un_medida_ = '';
       if (isset($sCheckRead_un_medida_))
       {
           unset($sCheckRead_un_medida_);
       }
       if (isset($this->nmgp_cmp_readonly['un_medida_']))
       {
           $sCheckRead_un_medida_ = $this->nmgp_cmp_readonly['un_medida_'];
       }
       if (isset($this->nmgp_cmp_hidden['un_medida_']) && $this->nmgp_cmp_hidden['un_medida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['un_medida_']);
           $sStyleHidden_un_medida_ = 'display: none;';
       }
       $bTestReadOnly_un_medida_ = true;
       $sStyleReadLab_un_medida_ = 'display: none;';
       $sStyleReadInp_un_medida_ = '';
       if (isset($this->nmgp_cmp_readonly['un_medida_']) && $this->nmgp_cmp_readonly['un_medida_'] == 'on')
       {
           $bTestReadOnly_un_medida_ = false;
           unset($this->nmgp_cmp_readonly['un_medida_']);
           $sStyleReadLab_un_medida_ = '';
           $sStyleReadInp_un_medida_ = 'display: none;';
       }
       $this->cant_dev_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['cant_dev_']; 
       $cant_dev_ = $this->cant_dev_; 
       $sStyleHidden_cant_dev_ = '';
       if (isset($sCheckRead_cant_dev_))
       {
           unset($sCheckRead_cant_dev_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_dev_']))
       {
           $sCheckRead_cant_dev_ = $this->nmgp_cmp_readonly['cant_dev_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_dev_']) && $this->nmgp_cmp_hidden['cant_dev_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_dev_']);
           $sStyleHidden_cant_dev_ = 'display: none;';
       }
       $bTestReadOnly_cant_dev_ = true;
       $sStyleReadLab_cant_dev_ = 'display: none;';
       $sStyleReadInp_cant_dev_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_dev_']) && $this->nmgp_cmp_readonly['cant_dev_'] == 'on')
       {
           $bTestReadOnly_cant_dev_ = false;
           unset($this->nmgp_cmp_readonly['cant_dev_']);
           $sStyleReadLab_cant_dev_ = '';
           $sStyleReadInp_cant_dev_ = 'display: none;';
       }
       $this->cant_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['cant_']; 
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
       $this->vruni_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['vruni_']; 
       $vruni_ = $this->vruni_; 
       $sStyleHidden_vruni_ = '';
       if (isset($sCheckRead_vruni_))
       {
           unset($sCheckRead_vruni_);
       }
       if (isset($this->nmgp_cmp_readonly['vruni_']))
       {
           $sCheckRead_vruni_ = $this->nmgp_cmp_readonly['vruni_'];
       }
       if (isset($this->nmgp_cmp_hidden['vruni_']) && $this->nmgp_cmp_hidden['vruni_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['vruni_']);
           $sStyleHidden_vruni_ = 'display: none;';
       }
       $bTestReadOnly_vruni_ = true;
       $sStyleReadLab_vruni_ = 'display: none;';
       $sStyleReadInp_vruni_ = '';
       if (isset($this->nmgp_cmp_readonly['vruni_']) && $this->nmgp_cmp_readonly['vruni_'] == 'on')
       {
           $bTestReadOnly_vruni_ = false;
           unset($this->nmgp_cmp_readonly['vruni_']);
           $sStyleReadLab_vruni_ = '';
           $sStyleReadInp_vruni_ = 'display: none;';
       }
       $this->descuento_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['descuento_']; 
       $descuento_ = $this->descuento_; 
       $sStyleHidden_descuento_ = '';
       if (isset($sCheckRead_descuento_))
       {
           unset($sCheckRead_descuento_);
       }
       if (isset($this->nmgp_cmp_readonly['descuento_']))
       {
           $sCheckRead_descuento_ = $this->nmgp_cmp_readonly['descuento_'];
       }
       if (isset($this->nmgp_cmp_hidden['descuento_']) && $this->nmgp_cmp_hidden['descuento_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['descuento_']);
           $sStyleHidden_descuento_ = 'display: none;';
       }
       $bTestReadOnly_descuento_ = true;
       $sStyleReadLab_descuento_ = 'display: none;';
       $sStyleReadInp_descuento_ = '';
       if (isset($this->nmgp_cmp_readonly['descuento_']) && $this->nmgp_cmp_readonly['descuento_'] == 'on')
       {
           $bTestReadOnly_descuento_ = false;
           unset($this->nmgp_cmp_readonly['descuento_']);
           $sStyleReadLab_descuento_ = '';
           $sStyleReadInp_descuento_ = 'display: none;';
       }
       $this->otro_dscto_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['otro_dscto_']; 
       $otro_dscto_ = $this->otro_dscto_; 
       $sStyleHidden_otro_dscto_ = '';
       if (isset($sCheckRead_otro_dscto_))
       {
           unset($sCheckRead_otro_dscto_);
       }
       if (isset($this->nmgp_cmp_readonly['otro_dscto_']))
       {
           $sCheckRead_otro_dscto_ = $this->nmgp_cmp_readonly['otro_dscto_'];
       }
       if (isset($this->nmgp_cmp_hidden['otro_dscto_']) && $this->nmgp_cmp_hidden['otro_dscto_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['otro_dscto_']);
           $sStyleHidden_otro_dscto_ = 'display: none;';
       }
       $bTestReadOnly_otro_dscto_ = true;
       $sStyleReadLab_otro_dscto_ = 'display: none;';
       $sStyleReadInp_otro_dscto_ = '';
       if (isset($this->nmgp_cmp_readonly['otro_dscto_']) && $this->nmgp_cmp_readonly['otro_dscto_'] == 'on')
       {
           $bTestReadOnly_otro_dscto_ = false;
           unset($this->nmgp_cmp_readonly['otro_dscto_']);
           $sStyleReadLab_otro_dscto_ = '';
           $sStyleReadInp_otro_dscto_ = 'display: none;';
       }
       $this->iva_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['iva_']; 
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
       $this->total_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['total_']; 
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
       $this->grupo_art_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['grupo_art_']; 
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
       $this->id_detalle_incons_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['id_detalle_incons_']; 
       $id_detalle_incons_ = $this->id_detalle_incons_; 
       if (!isset($this->nmgp_cmp_hidden['id_detalle_incons_']))
       {
           $this->nmgp_cmp_hidden['id_detalle_incons_'] = 'off';
       }
       $sStyleHidden_id_detalle_incons_ = '';
       if (isset($sCheckRead_id_detalle_incons_))
       {
           unset($sCheckRead_id_detalle_incons_);
       }
       if (isset($this->nmgp_cmp_readonly['id_detalle_incons_']))
       {
           $sCheckRead_id_detalle_incons_ = $this->nmgp_cmp_readonly['id_detalle_incons_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_detalle_incons_']) && $this->nmgp_cmp_hidden['id_detalle_incons_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_detalle_incons_']);
           $sStyleHidden_id_detalle_incons_ = 'display: none;';
       }
       $bTestReadOnly_id_detalle_incons_ = true;
       $sStyleReadLab_id_detalle_incons_ = 'display: none;';
       $sStyleReadInp_id_detalle_incons_ = '';
       if (isset($this->nmgp_cmp_readonly['id_detalle_incons_']) && $this->nmgp_cmp_readonly['id_detalle_incons_'] == 'on')
       {
           $bTestReadOnly_id_detalle_incons_ = false;
           unset($this->nmgp_cmp_readonly['id_detalle_incons_']);
           $sStyleReadLab_id_detalle_incons_ = '';
           $sStyleReadInp_id_detalle_incons_ = 'display: none;';
       }
       $this->id_nd_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['id_nd_']; 
       $id_nd_ = $this->id_nd_; 
       if (!isset($this->nmgp_cmp_hidden['id_nd_']))
       {
           $this->nmgp_cmp_hidden['id_nd_'] = 'off';
       }
       $sStyleHidden_id_nd_ = '';
       if (isset($sCheckRead_id_nd_))
       {
           unset($sCheckRead_id_nd_);
       }
       if (isset($this->nmgp_cmp_readonly['id_nd_']))
       {
           $sCheckRead_id_nd_ = $this->nmgp_cmp_readonly['id_nd_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_nd_']) && $this->nmgp_cmp_hidden['id_nd_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_nd_']);
           $sStyleHidden_id_nd_ = 'display: none;';
       }
       $bTestReadOnly_id_nd_ = true;
       $sStyleReadLab_id_nd_ = 'display: none;';
       $sStyleReadInp_id_nd_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id_nd_"]) &&  $this->nmgp_cmp_readonly["id_nd_"] == "on"))
       {
           $bTestReadOnly_id_nd_ = false;
           unset($this->nmgp_cmp_readonly['id_nd_']);
           $sStyleReadLab_id_nd_ = '';
           $sStyleReadInp_id_nd_ = 'display: none;';
       }
       $this->impoconsumo_valor_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['impoconsumo_valor_']; 
       $impoconsumo_valor_ = $this->impoconsumo_valor_; 
       if (!isset($this->nmgp_cmp_hidden['impoconsumo_valor_']))
       {
           $this->nmgp_cmp_hidden['impoconsumo_valor_'] = 'off';
       }
       $sStyleHidden_impoconsumo_valor_ = '';
       if (isset($sCheckRead_impoconsumo_valor_))
       {
           unset($sCheckRead_impoconsumo_valor_);
       }
       if (isset($this->nmgp_cmp_readonly['impoconsumo_valor_']))
       {
           $sCheckRead_impoconsumo_valor_ = $this->nmgp_cmp_readonly['impoconsumo_valor_'];
       }
       if (isset($this->nmgp_cmp_hidden['impoconsumo_valor_']) && $this->nmgp_cmp_hidden['impoconsumo_valor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['impoconsumo_valor_']);
           $sStyleHidden_impoconsumo_valor_ = 'display: none;';
       }
       $bTestReadOnly_impoconsumo_valor_ = true;
       $sStyleReadLab_impoconsumo_valor_ = 'display: none;';
       $sStyleReadInp_impoconsumo_valor_ = '';
       if (isset($this->nmgp_cmp_readonly['impoconsumo_valor_']) && $this->nmgp_cmp_readonly['impoconsumo_valor_'] == 'on')
       {
           $bTestReadOnly_impoconsumo_valor_ = false;
           unset($this->nmgp_cmp_readonly['impoconsumo_valor_']);
           $sStyleReadLab_impoconsumo_valor_ = '';
           $sStyleReadInp_impoconsumo_valor_ = 'display: none;';
       }
       $this->sobretasa_valor_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['sobretasa_valor_']; 
       $sobretasa_valor_ = $this->sobretasa_valor_; 
       if (!isset($this->nmgp_cmp_hidden['sobretasa_valor_']))
       {
           $this->nmgp_cmp_hidden['sobretasa_valor_'] = 'off';
       }
       $sStyleHidden_sobretasa_valor_ = '';
       if (isset($sCheckRead_sobretasa_valor_))
       {
           unset($sCheckRead_sobretasa_valor_);
       }
       if (isset($this->nmgp_cmp_readonly['sobretasa_valor_']))
       {
           $sCheckRead_sobretasa_valor_ = $this->nmgp_cmp_readonly['sobretasa_valor_'];
       }
       if (isset($this->nmgp_cmp_hidden['sobretasa_valor_']) && $this->nmgp_cmp_hidden['sobretasa_valor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['sobretasa_valor_']);
           $sStyleHidden_sobretasa_valor_ = 'display: none;';
       }
       $bTestReadOnly_sobretasa_valor_ = true;
       $sStyleReadLab_sobretasa_valor_ = 'display: none;';
       $sStyleReadInp_sobretasa_valor_ = '';
       if (isset($this->nmgp_cmp_readonly['sobretasa_valor_']) && $this->nmgp_cmp_readonly['sobretasa_valor_'] == 'on')
       {
           $bTestReadOnly_sobretasa_valor_ = false;
           unset($this->nmgp_cmp_readonly['sobretasa_valor_']);
           $sStyleReadLab_sobretasa_valor_ = '';
           $sStyleReadInp_sobretasa_valor_ = 'display: none;';
       }
       $this->virtual_atributos_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['virtual_atributos_']; 
       if (empty($this->virtual_atributos_))
       {
           $this->virtual_atributos_ = "";
       }
       $virtual_atributos_ = $this->virtual_atributos_; 
       $sStyleHidden_virtual_atributos_ = '';
       if (isset($sCheckRead_virtual_atributos_))
       {
           unset($sCheckRead_virtual_atributos_);
       }
       if (isset($this->nmgp_cmp_readonly['virtual_atributos_']))
       {
           $sCheckRead_virtual_atributos_ = $this->nmgp_cmp_readonly['virtual_atributos_'];
       }
       if (isset($this->nmgp_cmp_hidden['virtual_atributos_']) && $this->nmgp_cmp_hidden['virtual_atributos_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['virtual_atributos_']);
           $sStyleHidden_virtual_atributos_ = 'display: none;';
       }
       $bTestReadOnly_virtual_atributos_ = true;
       $sStyleReadLab_virtual_atributos_ = 'display: none;';
       $sStyleReadInp_virtual_atributos_ = '';
       if (isset($this->nmgp_cmp_readonly['virtual_atributos_']) && $this->nmgp_cmp_readonly['virtual_atributos_'] == 'on')
       {
           $bTestReadOnly_virtual_atributos_ = false;
           unset($this->nmgp_cmp_readonly['virtual_atributos_']);
           $sStyleReadLab_virtual_atributos_ = '';
           $sStyleReadInp_virtual_atributos_ = 'display: none;';
       }
       $this->cant_presentacion_ = $this->form_vert_form_notadebito_detalle[$sc_seq_vert]['cant_presentacion_']; 
       $cant_presentacion_ = $this->cant_presentacion_; 
       if (!isset($this->nmgp_cmp_hidden['cant_presentacion_']))
       {
           $this->nmgp_cmp_hidden['cant_presentacion_'] = 'off';
       }
       $sStyleHidden_cant_presentacion_ = '';
       if (isset($sCheckRead_cant_presentacion_))
       {
           unset($sCheckRead_cant_presentacion_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_presentacion_']))
       {
           $sCheckRead_cant_presentacion_ = $this->nmgp_cmp_readonly['cant_presentacion_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_presentacion_']) && $this->nmgp_cmp_hidden['cant_presentacion_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_presentacion_']);
           $sStyleHidden_cant_presentacion_ = 'display: none;';
       }
       $bTestReadOnly_cant_presentacion_ = true;
       $sStyleReadLab_cant_presentacion_ = 'display: none;';
       $sStyleReadInp_cant_presentacion_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_presentacion_']) && $this->nmgp_cmp_readonly['cant_presentacion_'] == 'on')
       {
           $bTestReadOnly_cant_presentacion_ = false;
           unset($this->nmgp_cmp_readonly['cant_presentacion_']);
           $sStyleReadLab_cant_presentacion_ = '';
           $sStyleReadInp_cant_presentacion_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_notadebito_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_notadebito_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_notadebito_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_notadebito_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_notadebito_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_notadebito_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['notacreditoid_']) && $this->nmgp_cmp_hidden['notacreditoid_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="notacreditoid_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($notacreditoid_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_notacreditoid__line" id="hidden_field_data_notacreditoid_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_notacreditoid_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_notacreditoid__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_notacreditoid_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["notacreditoid_"]) &&  $this->nmgp_cmp_readonly["notacreditoid_"] == "on") { 

 ?>
<input type="hidden" name="notacreditoid_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($notacreditoid_) . "\">" . $notacreditoid_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_notacreditoid_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-notacreditoid_<?php echo $sc_seq_vert ?> css_notacreditoid__line" style="<?php echo $sStyleReadLab_notacreditoid_; ?>"><?php echo $this->form_format_readonly("notacreditoid_", $this->form_encode_input($this->notacreditoid_)); ?></span><span id="id_read_off_notacreditoid_<?php echo $sc_seq_vert ?>" class="css_read_off_notacreditoid_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_notacreditoid_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_notacreditoid__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_notacreditoid_<?php echo $sc_seq_vert ?>" type=text name="notacreditoid_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($notacreditoid_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['notacreditoid_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['notacreditoid_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['notacreditoid_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_notacreditoid_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_notacreditoid_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulo__line" id="hidden_field_data_articulo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulo_ && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on")) { 

 ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\"><span id=\"id_ajax_label_articulo_" . $sc_seq_vert . "\">" . $articulo_ . "</span>"; ?>
<?php } else { ?>

<?php
$aRecData['articulo_'] = $this->articulo_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'] = array(); 
    }

   $old_value_notacreditoid_ = $this->notacreditoid_;
   $old_value_articulo_ = $this->articulo_;
   $old_value_cant_dev_ = $this->cant_dev_;
   $old_value_cant_ = $this->cant_;
   $old_value_vruni_ = $this->vruni_;
   $old_value_descuento_ = $this->descuento_;
   $old_value_otro_dscto_ = $this->otro_dscto_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $old_value_id_nd_ = $this->id_nd_;
   $old_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_cant_presentacion_ = $this->cant_presentacion_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_notacreditoid_ = $this->notacreditoid_;
   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cant_dev_ = $this->cant_dev_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vruni_ = $this->vruni_;
   $unformatted_value_descuento_ = $this->descuento_;
   $unformatted_value_otro_dscto_ = $this->otro_dscto_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $unformatted_value_id_nd_ = $this->id_nd_;
   $unformatted_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_cant_presentacion_ = $this->cant_presentacion_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre) FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->notacreditoid_ = $old_value_notacreditoid_;
   $this->articulo_ = $old_value_articulo_;
   $this->cant_dev_ = $old_value_cant_dev_;
   $this->cant_ = $old_value_cant_;
   $this->vruni_ = $old_value_vruni_;
   $this->descuento_ = $old_value_descuento_;
   $this->otro_dscto_ = $old_value_otro_dscto_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->id_detalle_incons_ = $old_value_id_detalle_incons_;
   $this->id_nd_ = $old_value_id_nd_;
   $this->impoconsumo_valor_ = $old_value_impoconsumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->cant_presentacion_ = $old_value_cant_presentacion_;

   if ('' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo_])) ? $aLookup[0][$unformatted_value_articulo_] : $this->articulo_;
$articulo__look = (isset($aLookup[0][$unformatted_value_articulo_])) ? $aLookup[0][$unformatted_value_articulo_] : $this->articulo_;
?>
<span id="id_read_on_articulo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-articulo_<?php echo $sc_seq_vert ?> css_articulo__line" style="<?php echo $sStyleReadLab_articulo_; ?>"><?php echo $this->form_format_readonly("articulo_", str_replace("<", "&lt;", $articulo__look)); ?></span><span id="id_read_off_articulo_<?php echo $sc_seq_vert ?>" class="css_read_off_articulo_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_articulo__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_articulo_<?php echo $sc_seq_vert ?>" type=text name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['articulo_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['articulo_'] = $this->articulo_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'] = array(); 
    }

   $old_value_notacreditoid_ = $this->notacreditoid_;
   $old_value_articulo_ = $this->articulo_;
   $old_value_cant_dev_ = $this->cant_dev_;
   $old_value_cant_ = $this->cant_;
   $old_value_vruni_ = $this->vruni_;
   $old_value_descuento_ = $this->descuento_;
   $old_value_otro_dscto_ = $this->otro_dscto_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $old_value_id_nd_ = $this->id_nd_;
   $old_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_cant_presentacion_ = $this->cant_presentacion_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_notacreditoid_ = $this->notacreditoid_;
   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cant_dev_ = $this->cant_dev_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vruni_ = $this->vruni_;
   $unformatted_value_descuento_ = $this->descuento_;
   $unformatted_value_otro_dscto_ = $this->otro_dscto_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $unformatted_value_id_nd_ = $this->id_nd_;
   $unformatted_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_cant_presentacion_ = $this->cant_presentacion_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter,' ', nombre) FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }

   $this->notacreditoid_ = $old_value_notacreditoid_;
   $this->articulo_ = $old_value_articulo_;
   $this->cant_dev_ = $old_value_cant_dev_;
   $this->cant_ = $old_value_cant_;
   $this->vruni_ = $old_value_vruni_;
   $this->descuento_ = $old_value_descuento_;
   $this->otro_dscto_ = $old_value_otro_dscto_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->id_detalle_incons_ = $old_value_id_detalle_incons_;
   $this->id_nd_ = $old_value_id_nd_;
   $this->impoconsumo_valor_ = $old_value_impoconsumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->cant_presentacion_ = $old_value_cant_presentacion_;

   if ('' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'] && '' != $aRecData['articulo_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_articulo_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo_])) ? $aLookup[0][$unformatted_value_articulo_] : '';
$articulo__look = (isset($aLookup[0][$unformatted_value_articulo_])) ? $aLookup[0][$unformatted_value_articulo_] : '';
?>
<input type="text" id="id_ac_articulo_<?php echo $sc_seq_vert; ?>" name="articulo_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-articulo_ sc-js-input css_articulo__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['un_medida_']) && $this->nmgp_cmp_hidden['un_medida_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="un_medida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->un_medida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_un_medida__line" id="hidden_field_data_un_medida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_un_medida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_un_medida__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_un_medida_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["un_medida_"]) &&  $this->nmgp_cmp_readonly["un_medida_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_'] = array(); 
}
if ($this->articulo_ != "" && $this->articulo_ != "")
{ 
   $this->nm_clear_val("articulo_");
   $this->nm_clear_val("articulo_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_'] = array(); 
    }

   $old_value_notacreditoid_ = $this->notacreditoid_;
   $old_value_articulo_ = $this->articulo_;
   $old_value_cant_dev_ = $this->cant_dev_;
   $old_value_cant_ = $this->cant_;
   $old_value_vruni_ = $this->vruni_;
   $old_value_descuento_ = $this->descuento_;
   $old_value_otro_dscto_ = $this->otro_dscto_;
   $old_value_iva_ = $this->iva_;
   $old_value_total_ = $this->total_;
   $old_value_grupo_art_ = $this->grupo_art_;
   $old_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $old_value_id_nd_ = $this->id_nd_;
   $old_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $old_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $old_value_cant_presentacion_ = $this->cant_presentacion_;
   $this->nm_tira_formatacao();


   $unformatted_value_notacreditoid_ = $this->notacreditoid_;
   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_cant_dev_ = $this->cant_dev_;
   $unformatted_value_cant_ = $this->cant_;
   $unformatted_value_vruni_ = $this->vruni_;
   $unformatted_value_descuento_ = $this->descuento_;
   $unformatted_value_otro_dscto_ = $this->otro_dscto_;
   $unformatted_value_iva_ = $this->iva_;
   $unformatted_value_total_ = $this->total_;
   $unformatted_value_grupo_art_ = $this->grupo_art_;
   $unformatted_value_id_detalle_incons_ = $this->id_detalle_incons_;
   $unformatted_value_id_nd_ = $this->id_nd_;
   $unformatted_value_impoconsumo_valor_ = $this->impoconsumo_valor_;
   $unformatted_value_sobretasa_valor_ = $this->sobretasa_valor_;
   $unformatted_value_cant_presentacion_ = $this->cant_presentacion_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->articulo_ AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->articulo_ AND un_medida != '')";

   $this->notacreditoid_ = $old_value_notacreditoid_;
   $this->articulo_ = $old_value_articulo_;
   $this->cant_dev_ = $old_value_cant_dev_;
   $this->cant_ = $old_value_cant_;
   $this->vruni_ = $old_value_vruni_;
   $this->descuento_ = $old_value_descuento_;
   $this->otro_dscto_ = $old_value_otro_dscto_;
   $this->iva_ = $old_value_iva_;
   $this->total_ = $old_value_total_;
   $this->grupo_art_ = $old_value_grupo_art_;
   $this->id_detalle_incons_ = $old_value_id_detalle_incons_;
   $this->id_nd_ = $old_value_id_nd_;
   $this->impoconsumo_valor_ = $old_value_impoconsumo_valor_;
   $this->sobretasa_valor_ = $old_value_sobretasa_valor_;
   $this->cant_presentacion_ = $old_value_cant_presentacion_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['Lookup_un_medida_'][] = $rs->fields[0];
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
   $un_medida__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->un_medida__1))
          {
              foreach ($this->un_medida__1 as $tmp_un_medida_)
              {
                  if (trim($tmp_un_medida_) === trim($cadaselect[1])) { $un_medida__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->un_medida_) === trim($cadaselect[1])) { $un_medida__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="un_medida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($un_medida_) . "\">" . $un_medida__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_un_medida_();
   $x = 0 ; 
   $un_medida__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->un_medida__1))
          {
              foreach ($this->un_medida__1 as $tmp_un_medida_)
              {
                  if (trim($tmp_un_medida_) === trim($cadaselect[1])) { $un_medida__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->un_medida_) === trim($cadaselect[1])) { $un_medida__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($un_medida__look))
          {
              $un_medida__look = $this->un_medida_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_un_medida_" . $sc_seq_vert . "\" class=\"css_un_medida__line\" style=\"" .  $sStyleReadLab_un_medida_ . "\">" . $this->form_format_readonly("un_medida_", $this->form_encode_input($un_medida__look)) . "</span><span id=\"id_read_off_un_medida_" . $sc_seq_vert . "\" class=\"css_read_off_un_medida_" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_un_medida_ . "\">";
   echo " <span id=\"idAjaxSelect_un_medida_" .  $sc_seq_vert . "\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOddMult css_un_medida__obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_un_medida_" . $sc_seq_vert . "\" name=\"un_medida_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->un_medida_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->un_medida_)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_un_medida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_un_medida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_dev_']) && $this->nmgp_cmp_hidden['cant_dev_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_dev_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_dev_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant_dev__line" id="hidden_field_data_cant_dev_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_dev_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant_dev__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="cant_dev_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_dev_); ?>"><span id="id_ajax_label_cant_dev_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($cant_dev_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_dev_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_dev_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=6"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['vruni_']) && $this->nmgp_cmp_hidden['vruni_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vruni_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vruni_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_vruni__line" id="hidden_field_data_vruni_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_vruni_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_vruni__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_vruni_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vruni_"]) &&  $this->nmgp_cmp_readonly["vruni_"] == "on") { 

 ?>
<input type="hidden" name="vruni_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vruni_) . "\">" . $vruni_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_vruni_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-vruni_<?php echo $sc_seq_vert ?> css_vruni__line" style="<?php echo $sStyleReadLab_vruni_; ?>"><?php echo $this->form_format_readonly("vruni_", $this->form_encode_input($this->vruni_)); ?></span><span id="id_read_off_vruni_<?php echo $sc_seq_vert ?>" class="css_read_off_vruni_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vruni_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_vruni__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vruni_<?php echo $sc_seq_vert ?>" type=text name="vruni_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($vruni_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['vruni_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vruni_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vruni_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vruni_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vruni_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vruni_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['descuento_']) && $this->nmgp_cmp_hidden['descuento_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descuento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($descuento_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_descuento__line" id="hidden_field_data_descuento_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_descuento_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_descuento__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_descuento_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descuento_"]) &&  $this->nmgp_cmp_readonly["descuento_"] == "on") { 

 ?>
<input type="hidden" name="descuento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($descuento_) . "\">" . $descuento_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_descuento_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-descuento_<?php echo $sc_seq_vert ?> css_descuento__line" style="<?php echo $sStyleReadLab_descuento_; ?>"><?php echo $this->form_format_readonly("descuento_", $this->form_encode_input($this->descuento_)); ?></span><span id="id_read_off_descuento_<?php echo $sc_seq_vert ?>" class="css_read_off_descuento_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_descuento_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_descuento__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_descuento_<?php echo $sc_seq_vert ?>" type=text name="descuento_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($descuento_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['descuento_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['descuento_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['descuento_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['descuento_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['otro_dscto_']) && $this->nmgp_cmp_hidden['otro_dscto_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otro_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otro_dscto_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_otro_dscto__line" id="hidden_field_data_otro_dscto_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_otro_dscto_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_otro_dscto__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_otro_dscto_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otro_dscto_"]) &&  $this->nmgp_cmp_readonly["otro_dscto_"] == "on") { 

 ?>
<input type="hidden" name="otro_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otro_dscto_) . "\">" . $otro_dscto_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_otro_dscto_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-otro_dscto_<?php echo $sc_seq_vert ?> css_otro_dscto__line" style="<?php echo $sStyleReadLab_otro_dscto_; ?>"><?php echo $this->form_format_readonly("otro_dscto_", $this->form_encode_input($this->otro_dscto_)); ?></span><span id="id_read_off_otro_dscto_<?php echo $sc_seq_vert ?>" class="css_read_off_otro_dscto_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otro_dscto_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_otro_dscto__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_otro_dscto_<?php echo $sc_seq_vert ?>" type=text name="otro_dscto_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($otro_dscto_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['otro_dscto_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otro_dscto_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otro_dscto_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otro_dscto_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otro_dscto_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otro_dscto_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['iva_']) && $this->nmgp_cmp_hidden['iva_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_iva__line" id="hidden_field_data_iva_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_iva_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_iva__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="iva_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($iva_); ?>"><span id="id_ajax_label_iva_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($iva_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['total_']) && $this->nmgp_cmp_hidden['total_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_total__line" id="hidden_field_data_total_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_total_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_total__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="total_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($total_); ?>"><span id="id_ajax_label_total_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($total_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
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

   <?php if (isset($this->nmgp_cmp_hidden['id_detalle_incons_']) && $this->nmgp_cmp_hidden['id_detalle_incons_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_detalle_incons_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_detalle_incons_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_detalle_incons__line" id="hidden_field_data_id_detalle_incons_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_detalle_incons_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_detalle_incons__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_detalle_incons_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_detalle_incons_"]) &&  $this->nmgp_cmp_readonly["id_detalle_incons_"] == "on") { 

 ?>
<input type="hidden" name="id_detalle_incons_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_detalle_incons_) . "\">" . $id_detalle_incons_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_detalle_incons_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_detalle_incons_<?php echo $sc_seq_vert ?> css_id_detalle_incons__line" style="<?php echo $sStyleReadLab_id_detalle_incons_; ?>"><?php echo $this->form_format_readonly("id_detalle_incons_", $this->form_encode_input($this->id_detalle_incons_)); ?></span><span id="id_read_off_id_detalle_incons_<?php echo $sc_seq_vert ?>" class="css_read_off_id_detalle_incons_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_detalle_incons_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_detalle_incons__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_detalle_incons_<?php echo $sc_seq_vert ?>" type=text name="id_detalle_incons_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_detalle_incons_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_detalle_incons_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_detalle_incons_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_detalle_incons_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_detalle_incons_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_detalle_incons_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_nd_']) && $this->nmgp_cmp_hidden['id_nd_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_nd_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_nd_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id_nd__line" id="hidden_field_data_id_nd_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_nd_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_nd__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_nd_<?php echo $sc_seq_vert ?>" class="css_id_nd__line" style="<?php echo $sStyleReadLab_id_nd_; ?>"><?php echo $this->form_format_readonly("id_nd_", $this->form_encode_input($this->id_nd_)); ?></span><span id="id_read_off_id_nd_<?php echo $sc_seq_vert ?>" class="css_read_off_id_nd_" style="<?php echo $sStyleReadInp_id_nd_; ?>"><input type="hidden" id="id_sc_field_id_nd_<?php echo $sc_seq_vert ?>" name="id_nd_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_nd_) . "\">"?>
<span id="id_ajax_label_id_nd_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_nd_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_nd_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_nd_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['impoconsumo_valor_']) && $this->nmgp_cmp_hidden['impoconsumo_valor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impoconsumo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impoconsumo_valor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_impoconsumo_valor__line" id="hidden_field_data_impoconsumo_valor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_impoconsumo_valor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_impoconsumo_valor__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_impoconsumo_valor_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impoconsumo_valor_"]) &&  $this->nmgp_cmp_readonly["impoconsumo_valor_"] == "on") { 

 ?>
<input type="hidden" name="impoconsumo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impoconsumo_valor_) . "\">" . $impoconsumo_valor_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_impoconsumo_valor_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-impoconsumo_valor_<?php echo $sc_seq_vert ?> css_impoconsumo_valor__line" style="<?php echo $sStyleReadLab_impoconsumo_valor_; ?>"><?php echo $this->form_format_readonly("impoconsumo_valor_", $this->form_encode_input($this->impoconsumo_valor_)); ?></span><span id="id_read_off_impoconsumo_valor_<?php echo $sc_seq_vert ?>" class="css_read_off_impoconsumo_valor_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_impoconsumo_valor_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_impoconsumo_valor__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_impoconsumo_valor_<?php echo $sc_seq_vert ?>" type=text name="impoconsumo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($impoconsumo_valor_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> alt="{datatype: 'decimal', maxLength: 13, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['impoconsumo_valor_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['impoconsumo_valor_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['impoconsumo_valor_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['impoconsumo_valor_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impoconsumo_valor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impoconsumo_valor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['sobretasa_valor_']) && $this->nmgp_cmp_hidden['sobretasa_valor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sobretasa_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sobretasa_valor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_sobretasa_valor__line" id="hidden_field_data_sobretasa_valor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_sobretasa_valor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_sobretasa_valor__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_sobretasa_valor_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sobretasa_valor_"]) &&  $this->nmgp_cmp_readonly["sobretasa_valor_"] == "on") { 

 ?>
<input type="hidden" name="sobretasa_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sobretasa_valor_) . "\">" . $sobretasa_valor_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_sobretasa_valor_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-sobretasa_valor_<?php echo $sc_seq_vert ?> css_sobretasa_valor__line" style="<?php echo $sStyleReadLab_sobretasa_valor_; ?>"><?php echo $this->form_format_readonly("sobretasa_valor_", $this->form_encode_input($this->sobretasa_valor_)); ?></span><span id="id_read_off_sobretasa_valor_<?php echo $sc_seq_vert ?>" class="css_read_off_sobretasa_valor_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sobretasa_valor_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_sobretasa_valor__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_sobretasa_valor_<?php echo $sc_seq_vert ?>" type=text name="sobretasa_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($sobretasa_valor_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=13"; } ?> alt="{datatype: 'decimal', maxLength: 13, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa_valor_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sobretasa_valor_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sobretasa_valor_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sobretasa_valor_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sobretasa_valor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sobretasa_valor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['virtual_atributos_']) && $this->nmgp_cmp_hidden['virtual_atributos_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="virtual_atributos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($virtual_atributos_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_virtual_atributos__line" id="hidden_field_data_virtual_atributos_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_virtual_atributos_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_virtual_atributos__line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_virtual_atributos_<?php echo $sc_seq_vert; ?>"><?php echo $virtual_atributos_?></span>
<input type="hidden" name="virtual_atributos_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($virtual_atributos_); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_virtual_atributos_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_virtual_atributos_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_presentacion_']) && $this->nmgp_cmp_hidden['cant_presentacion_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_presentacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_presentacion_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant_presentacion__line" id="hidden_field_data_cant_presentacion_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_presentacion_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant_presentacion__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cant_presentacion_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_presentacion_"]) &&  $this->nmgp_cmp_readonly["cant_presentacion_"] == "on") { 

 ?>
<input type="hidden" name="cant_presentacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_presentacion_) . "\">" . $cant_presentacion_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_presentacion_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cant_presentacion_<?php echo $sc_seq_vert ?> css_cant_presentacion__line" style="<?php echo $sStyleReadLab_cant_presentacion_; ?>"><?php echo $this->form_format_readonly("cant_presentacion_", $this->form_encode_input($this->cant_presentacion_)); ?></span><span id="id_read_off_cant_presentacion_<?php echo $sc_seq_vert ?>" class="css_read_off_cant_presentacion_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_presentacion_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cant_presentacion__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_presentacion_<?php echo $sc_seq_vert ?>" type=text name="cant_presentacion_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_presentacion_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_presentacion_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_presentacion_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_presentacion_']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_presentacion_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_presentacion_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_presentacion_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_notacreditoid_))
       {
           $this->nmgp_cmp_readonly['notacreditoid_'] = $sCheckRead_notacreditoid_;
       }
       if ('display: none;' == $sStyleHidden_notacreditoid_)
       {
           $this->nmgp_cmp_hidden['notacreditoid_'] = 'off';
       }
       if (isset($sCheckRead_articulo_))
       {
           $this->nmgp_cmp_readonly['articulo_'] = $sCheckRead_articulo_;
       }
       if ('display: none;' == $sStyleHidden_articulo_)
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       if (isset($sCheckRead_un_medida_))
       {
           $this->nmgp_cmp_readonly['un_medida_'] = $sCheckRead_un_medida_;
       }
       if ('display: none;' == $sStyleHidden_un_medida_)
       {
           $this->nmgp_cmp_hidden['un_medida_'] = 'off';
       }
       if (isset($sCheckRead_cant_dev_))
       {
           $this->nmgp_cmp_readonly['cant_dev_'] = $sCheckRead_cant_dev_;
       }
       if ('display: none;' == $sStyleHidden_cant_dev_)
       {
           $this->nmgp_cmp_hidden['cant_dev_'] = 'off';
       }
       if (isset($sCheckRead_cant_))
       {
           $this->nmgp_cmp_readonly['cant_'] = $sCheckRead_cant_;
       }
       if ('display: none;' == $sStyleHidden_cant_)
       {
           $this->nmgp_cmp_hidden['cant_'] = 'off';
       }
       if (isset($sCheckRead_vruni_))
       {
           $this->nmgp_cmp_readonly['vruni_'] = $sCheckRead_vruni_;
       }
       if ('display: none;' == $sStyleHidden_vruni_)
       {
           $this->nmgp_cmp_hidden['vruni_'] = 'off';
       }
       if (isset($sCheckRead_descuento_))
       {
           $this->nmgp_cmp_readonly['descuento_'] = $sCheckRead_descuento_;
       }
       if ('display: none;' == $sStyleHidden_descuento_)
       {
           $this->nmgp_cmp_hidden['descuento_'] = 'off';
       }
       if (isset($sCheckRead_otro_dscto_))
       {
           $this->nmgp_cmp_readonly['otro_dscto_'] = $sCheckRead_otro_dscto_;
       }
       if ('display: none;' == $sStyleHidden_otro_dscto_)
       {
           $this->nmgp_cmp_hidden['otro_dscto_'] = 'off';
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
       if (isset($sCheckRead_grupo_art_))
       {
           $this->nmgp_cmp_readonly['grupo_art_'] = $sCheckRead_grupo_art_;
       }
       if ('display: none;' == $sStyleHidden_grupo_art_)
       {
           $this->nmgp_cmp_hidden['grupo_art_'] = 'off';
       }
       if (isset($sCheckRead_id_detalle_incons_))
       {
           $this->nmgp_cmp_readonly['id_detalle_incons_'] = $sCheckRead_id_detalle_incons_;
       }
       if ('display: none;' == $sStyleHidden_id_detalle_incons_)
       {
           $this->nmgp_cmp_hidden['id_detalle_incons_'] = 'off';
       }
       if (isset($sCheckRead_id_nd_))
       {
           $this->nmgp_cmp_readonly['id_nd_'] = $sCheckRead_id_nd_;
       }
       if ('display: none;' == $sStyleHidden_id_nd_)
       {
           $this->nmgp_cmp_hidden['id_nd_'] = 'off';
       }
       if (isset($sCheckRead_impoconsumo_valor_))
       {
           $this->nmgp_cmp_readonly['impoconsumo_valor_'] = $sCheckRead_impoconsumo_valor_;
       }
       if ('display: none;' == $sStyleHidden_impoconsumo_valor_)
       {
           $this->nmgp_cmp_hidden['impoconsumo_valor_'] = 'off';
       }
       if (isset($sCheckRead_sobretasa_valor_))
       {
           $this->nmgp_cmp_readonly['sobretasa_valor_'] = $sCheckRead_sobretasa_valor_;
       }
       if ('display: none;' == $sStyleHidden_sobretasa_valor_)
       {
           $this->nmgp_cmp_hidden['sobretasa_valor_'] = 'off';
       }
       if (isset($sCheckRead_virtual_atributos_))
       {
           $this->nmgp_cmp_readonly['virtual_atributos_'] = $sCheckRead_virtual_atributos_;
       }
       if ('display: none;' == $sStyleHidden_virtual_atributos_)
       {
           $this->nmgp_cmp_hidden['virtual_atributos_'] = 'off';
       }
       if (isset($sCheckRead_cant_presentacion_))
       {
           $this->nmgp_cmp_readonly['cant_presentacion_'] = $sCheckRead_cant_presentacion_;
       }
       if ('display: none;' == $sStyleHidden_cant_presentacion_)
       {
           $this->nmgp_cmp_hidden['cant_presentacion_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_notadebito_detalle = $guarda_form_vert_form_notadebito_detalle;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_notadebito_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_notadebito_detalle");
 parent.scAjaxDetailHeight("form_notadebito_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_notadebito_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_notadebito_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['sc_modal'])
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
			do_ajax_form_notadebito_detalle_add_new_line(); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_notadebito_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
