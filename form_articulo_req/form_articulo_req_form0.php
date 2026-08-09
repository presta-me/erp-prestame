<?php
class form_articulo_req_form extends form_articulo_req_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Articulos"); } else { echo strip_tags("Articulos"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_redir_atualiz'] == 'ok')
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
        <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_articulo_req/form_articulo_req_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_articulo_req_sajax_js.php");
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
     if (F_name == "undmedida_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "undmedida_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "undmedida_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
  }
 } // nm_field_disabled
 function nm_field_disabled_reset() {
  for (var i = 0; i < iAjaxNewLine; i++) {
    nm_field_disabled("undmedida_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('form_articulo_req_jquery.php');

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
<script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
<script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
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
  scFocusField('cantidad_1');

<?php
}
?>
  addAutocomplete(this);

  sc_form_onload();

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

  var iSeq_undmedida_ = $(".sc-ui-autocomp-undmedida_", elem).attr("id").substr(16);

  $(".sc-ui-autocomp-undmedida_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "undmedida_" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_articulo_req_event_undmedida__onchange) { do_ajax_form_articulo_req_event_undmedida__onchange(sRow); }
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
     url: "form_articulo_req.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_undmedida_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'undmedida_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'undmedida_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_undmedida_", elem).on("focus", function() {
    $("#id_sc_field_undmedida_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_undmedida_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 include_once("form_articulo_req_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
<script type="text/javascript"> 
nmdg_enter_tab = true;
  sc_quant_excl = <?php echo count($sc_check_excl); ?>; 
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
$_SESSION['scriptcase']['error_span_title']['form_articulo_req'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_articulo_req'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
var scMsgDefTitle = "<?php echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl']; ?>";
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Articulos"; } else { echo "Articulos"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluirsel", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-1", "", "");?>
 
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
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_1";
        echo "<img id=\"NM_sep_1\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_2";
        echo "<img id=\"NM_sep_2\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idrequi_']))
   {
       $this->nmgp_cmp_hidden['idrequi_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php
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


       if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) { $Col_span = " colspan=2"; }
 ?>

    <TD class="scFormLabelOddMult" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['refp_']) && $this->nmgp_cmp_hidden['refp_'] == 'off') { $sStyleHidden_refp_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['refp_']) || $this->nmgp_cmp_hidden['refp_'] == 'on') {
      if (!isset($this->nm_new_label['refp_'])) {
          $this->nm_new_label['refp_'] = "Ref."; } ?>

    <TD class="scFormLabelOddMult css_refp__label" id="hidden_field_label_refp_" style="white-space:nowrap;<?php echo $sStyleHidden_refp_; ?>" > <?php echo $this->nm_new_label['refp_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sStyleHidden_nombre_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['nombre_']) || $this->nmgp_cmp_hidden['nombre_'] == 'on') {
      if (!isset($this->nm_new_label['nombre_'])) {
          $this->nm_new_label['nombre_'] = "Producto"; } ?>

    <TD class="scFormLabelOddMult css_nombre__label" id="hidden_field_label_nombre_" style="white-space:nowrap;<?php echo $sStyleHidden_nombre_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['nombre_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "nombre")
      {
          $orderColName = "nombre";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'nombre')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-nombre\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['undmedida_']) && $this->nmgp_cmp_hidden['undmedida_'] == 'off') { $sStyleHidden_undmedida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['undmedida_']) || $this->nmgp_cmp_hidden['undmedida_'] == 'on') {
      if (!isset($this->nm_new_label['undmedida_'])) {
          $this->nm_new_label['undmedida_'] = "Und"; } ?>

    <TD class="scFormLabelOddMult css_undmedida__label" id="hidden_field_label_undmedida_" style="white-space:nowrap;<?php echo $sStyleHidden_undmedida_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['undmedida_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "undmedida")
      {
          $orderColName = "undmedida";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'undmedida')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-undmedida\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sStyleHidden_cantidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_']) || $this->nmgp_cmp_hidden['cantidad_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_'])) {
          $this->nm_new_label['cantidad_'] = "Cant. Sugerida"; } ?>

    <TD class="scFormLabelOddMult css_cantidad__label" id="hidden_field_label_cantidad_" style="white-space:nowrap;<?php echo $sStyleHidden_cantidad_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cantidad_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "cantidad")
      {
          $orderColName = "cantidad";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cantidad')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cantidad\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['costopromedio_']) && $this->nmgp_cmp_hidden['costopromedio_'] == 'off') { $sStyleHidden_costopromedio_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['costopromedio_']) || $this->nmgp_cmp_hidden['costopromedio_'] == 'on') {
      if (!isset($this->nm_new_label['costopromedio_'])) {
          $this->nm_new_label['costopromedio_'] = "Costo"; } ?>

    <TD class="scFormLabelOddMult css_costopromedio__label" id="hidden_field_label_costopromedio_" style="white-space:nowrap;<?php echo $sStyleHidden_costopromedio_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['costopromedio_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "costopromedio")
      {
          $orderColName = "costopromedio";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'costopromedio')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-costopromedio\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['preciototal_']) && $this->nmgp_cmp_hidden['preciototal_'] == 'off') { $sStyleHidden_preciototal_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['preciototal_']) || $this->nmgp_cmp_hidden['preciototal_'] == 'on') {
      if (!isset($this->nm_new_label['preciototal_'])) {
          $this->nm_new_label['preciototal_'] = "Total"; } ?>

    <TD class="scFormLabelOddMult css_preciototal__label" id="hidden_field_label_preciototal_" style="white-space:nowrap;<?php echo $sStyleHidden_preciototal_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['preciototal_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "preciototal")
      {
          $orderColName = "preciototal";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'preciototal')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-preciototal\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['venta_mes_actual_']) && $this->nmgp_cmp_hidden['venta_mes_actual_'] == 'off') { $sStyleHidden_venta_mes_actual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['venta_mes_actual_']) || $this->nmgp_cmp_hidden['venta_mes_actual_'] == 'on') {
      if (!isset($this->nm_new_label['venta_mes_actual_'])) {
          $this->nm_new_label['venta_mes_actual_'] = "Vta. Mes Actual"; } ?>

    <TD class="scFormLabelOddMult css_venta_mes_actual__label" id="hidden_field_label_venta_mes_actual_" style="white-space:nowrap;<?php echo $sStyleHidden_venta_mes_actual_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['venta_mes_actual_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "venta_mes_actual")
      {
          $orderColName = "venta_mes_actual";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'venta_mes_actual')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-venta_mes_actual\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['venta_mes_ant_']) && $this->nmgp_cmp_hidden['venta_mes_ant_'] == 'off') { $sStyleHidden_venta_mes_ant_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['venta_mes_ant_']) || $this->nmgp_cmp_hidden['venta_mes_ant_'] == 'on') {
      if (!isset($this->nm_new_label['venta_mes_ant_'])) {
          $this->nm_new_label['venta_mes_ant_'] = "Vta. Mes Ant"; } ?>

    <TD class="scFormLabelOddMult css_venta_mes_ant__label" id="hidden_field_label_venta_mes_ant_" style="white-space:nowrap;<?php echo $sStyleHidden_venta_mes_ant_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['venta_mes_ant_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "venta_mes_ant")
      {
          $orderColName = "venta_mes_ant";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'venta_mes_ant')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-venta_mes_ant\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['bodega_']) && $this->nmgp_cmp_hidden['bodega_'] == 'off') { $sStyleHidden_bodega_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['bodega_']) || $this->nmgp_cmp_hidden['bodega_'] == 'on') {
      if (!isset($this->nm_new_label['bodega_'])) {
          $this->nm_new_label['bodega_'] = "Cant.Bodega"; } ?>

    <TD class="scFormLabelOddMult css_bodega__label" id="hidden_field_label_bodega_" style="white-space:nowrap;<?php echo $sStyleHidden_bodega_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['bodega_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "bodega")
      {
          $orderColName = "bodega";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'bodega')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-bodega\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_pendiente_']) && $this->nmgp_cmp_hidden['cant_pendiente_'] == 'off') { $sStyleHidden_cant_pendiente_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cant_pendiente_']) || $this->nmgp_cmp_hidden['cant_pendiente_'] == 'on') {
      if (!isset($this->nm_new_label['cant_pendiente_'])) {
          $this->nm_new_label['cant_pendiente_'] = "Cant. Pendiente"; } ?>

    <TD class="scFormLabelOddMult css_cant_pendiente__label" id="hidden_field_label_cant_pendiente_" style="white-space:nowrap;<?php echo $sStyleHidden_cant_pendiente_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cant_pendiente_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "cant_pendiente")
      {
          $orderColName = "cant_pendiente";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cant_pendiente')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cant_pendiente\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_ultima_']) && $this->nmgp_cmp_hidden['fecha_ultima_'] == 'off') { $sStyleHidden_fecha_ultima_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_ultima_']) || $this->nmgp_cmp_hidden['fecha_ultima_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_ultima_'])) {
          $this->nm_new_label['fecha_ultima_'] = "Ultima compra"; } ?>

    <TD class="scFormLabelOddMult css_fecha_ultima__label" id="hidden_field_label_fecha_ultima_" style="white-space:nowrap;<?php echo $sStyleHidden_fecha_ultima_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['fecha_ultima_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "fecha_ultima")
      {
          $orderColName = "fecha_ultima";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'fecha_ultima')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-fecha_ultima\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idrequi_']) && $this->nmgp_cmp_hidden['idrequi_'] == 'off') { $sStyleHidden_idrequi_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idrequi_']) || $this->nmgp_cmp_hidden['idrequi_'] == 'on') {
      if (!isset($this->nm_new_label['idrequi_'])) {
          $this->nm_new_label['idrequi_'] = "Idrequi"; } ?>

    <TD class="scFormLabelOddMult css_idrequi__label" id="hidden_field_label_idrequi_" style="white-space:nowrap;<?php echo $sStyleHidden_idrequi_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['idrequi_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "idrequi")
      {
          $orderColName = "idrequi";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'idrequi')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-idrequi\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
 </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="white-space:nowrap;<?php echo $sStyleHidden_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_cmp'] == "id")
      {
          $orderColName = "id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['ordem_ord'] == " desc")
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
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\">";
      $link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : $link_a . "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id\" /></a>";
      $SC_Label = $link_a . $SC_Label . "</a>";
?>
<div style="display: flex; flex-direction: row; justify-content: space-between; align-items: center">
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
    <div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "left_field") { ?><?php echo $link_img; ?><?php }
?>
        <?php echo $SC_Label; ?>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_field") { ?><?php echo $link_img; ?><?php }
?>
    </div>
<?php
      if ('' != $link_img && $this->Ini->Label_sort_pos == "right_cell") { ?><div><?php echo $link_img; ?></div><?php }
?>
</div>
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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_articulo_req);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_articulo_req = $this->form_vert_form_articulo_req;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_articulo_req))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_articulo_req as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->producto_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['producto_'];
       $this->centrocosto_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['centrocosto_'];
       $this->observacion_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['observacion_'];
       $this->bandera_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['bandera_'];
       $this->contadorbandera_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['contadorbandera_'];
       $this->creal_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['creal_'];
       $this->contadortmp_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['contadortmp_'];
       $this->ordenid_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['ordenid_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['refp_'] = true;
           $this->nmgp_cmp_readonly['nombre_'] = true;
           $this->nmgp_cmp_readonly['undmedida_'] = true;
           $this->nmgp_cmp_readonly['cantidad_'] = true;
           $this->nmgp_cmp_readonly['costopromedio_'] = true;
           $this->nmgp_cmp_readonly['preciototal_'] = true;
           $this->nmgp_cmp_readonly['venta_mes_actual_'] = true;
           $this->nmgp_cmp_readonly['venta_mes_ant_'] = true;
           $this->nmgp_cmp_readonly['bodega_'] = true;
           $this->nmgp_cmp_readonly['cant_pendiente_'] = true;
           $this->nmgp_cmp_readonly['fecha_ultima_'] = true;
           $this->nmgp_cmp_readonly['idrequi_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['refp_']) || $this->nmgp_cmp_readonly['refp_'] != "on") {$this->nmgp_cmp_readonly['refp_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['nombre_']) || $this->nmgp_cmp_readonly['nombre_'] != "on") {$this->nmgp_cmp_readonly['nombre_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['undmedida_']) || $this->nmgp_cmp_readonly['undmedida_'] != "on") {$this->nmgp_cmp_readonly['undmedida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_']) || $this->nmgp_cmp_readonly['cantidad_'] != "on") {$this->nmgp_cmp_readonly['cantidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['costopromedio_']) || $this->nmgp_cmp_readonly['costopromedio_'] != "on") {$this->nmgp_cmp_readonly['costopromedio_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['preciototal_']) || $this->nmgp_cmp_readonly['preciototal_'] != "on") {$this->nmgp_cmp_readonly['preciototal_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['venta_mes_actual_']) || $this->nmgp_cmp_readonly['venta_mes_actual_'] != "on") {$this->nmgp_cmp_readonly['venta_mes_actual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['venta_mes_ant_']) || $this->nmgp_cmp_readonly['venta_mes_ant_'] != "on") {$this->nmgp_cmp_readonly['venta_mes_ant_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['bodega_']) || $this->nmgp_cmp_readonly['bodega_'] != "on") {$this->nmgp_cmp_readonly['bodega_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cant_pendiente_']) || $this->nmgp_cmp_readonly['cant_pendiente_'] != "on") {$this->nmgp_cmp_readonly['cant_pendiente_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_ultima_']) || $this->nmgp_cmp_readonly['fecha_ultima_'] != "on") {$this->nmgp_cmp_readonly['fecha_ultima_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idrequi_']) || $this->nmgp_cmp_readonly['idrequi_'] != "on") {$this->nmgp_cmp_readonly['idrequi_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->refp_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['refp_']; 
       $refp_ = $this->refp_; 
       $sStyleHidden_refp_ = '';
       if (isset($sCheckRead_refp_))
       {
           unset($sCheckRead_refp_);
       }
       if (isset($this->nmgp_cmp_readonly['refp_']))
       {
           $sCheckRead_refp_ = $this->nmgp_cmp_readonly['refp_'];
       }
       if (isset($this->nmgp_cmp_hidden['refp_']) && $this->nmgp_cmp_hidden['refp_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['refp_']);
           $sStyleHidden_refp_ = 'display: none;';
       }
       $bTestReadOnly_refp_ = true;
       $sStyleReadLab_refp_ = 'display: none;';
       $sStyleReadInp_refp_ = '';
       if (isset($this->nmgp_cmp_readonly['refp_']) && $this->nmgp_cmp_readonly['refp_'] == 'on')
       {
           $bTestReadOnly_refp_ = false;
           unset($this->nmgp_cmp_readonly['refp_']);
           $sStyleReadLab_refp_ = '';
           $sStyleReadInp_refp_ = 'display: none;';
       }
       $this->nombre_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['nombre_']; 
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
       $this->undmedida_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['undmedida_']; 
       $undmedida_ = $this->undmedida_; 
       $sStyleHidden_undmedida_ = '';
       if (isset($sCheckRead_undmedida_))
       {
           unset($sCheckRead_undmedida_);
       }
       if (isset($this->nmgp_cmp_readonly['undmedida_']))
       {
           $sCheckRead_undmedida_ = $this->nmgp_cmp_readonly['undmedida_'];
       }
       if (isset($this->nmgp_cmp_hidden['undmedida_']) && $this->nmgp_cmp_hidden['undmedida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['undmedida_']);
           $sStyleHidden_undmedida_ = 'display: none;';
       }
       $bTestReadOnly_undmedida_ = true;
       $sStyleReadLab_undmedida_ = 'display: none;';
       $sStyleReadInp_undmedida_ = '';
       if (isset($this->nmgp_cmp_readonly['undmedida_']) && $this->nmgp_cmp_readonly['undmedida_'] == 'on')
       {
           $bTestReadOnly_undmedida_ = false;
           unset($this->nmgp_cmp_readonly['undmedida_']);
           $sStyleReadLab_undmedida_ = '';
           $sStyleReadInp_undmedida_ = 'display: none;';
       }
       $this->cantidad_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['cantidad_']; 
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
       $this->costopromedio_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['costopromedio_']; 
       $costopromedio_ = $this->costopromedio_; 
       $sStyleHidden_costopromedio_ = '';
       if (isset($sCheckRead_costopromedio_))
       {
           unset($sCheckRead_costopromedio_);
       }
       if (isset($this->nmgp_cmp_readonly['costopromedio_']))
       {
           $sCheckRead_costopromedio_ = $this->nmgp_cmp_readonly['costopromedio_'];
       }
       if (isset($this->nmgp_cmp_hidden['costopromedio_']) && $this->nmgp_cmp_hidden['costopromedio_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['costopromedio_']);
           $sStyleHidden_costopromedio_ = 'display: none;';
       }
       $bTestReadOnly_costopromedio_ = true;
       $sStyleReadLab_costopromedio_ = 'display: none;';
       $sStyleReadInp_costopromedio_ = '';
       if (isset($this->nmgp_cmp_readonly['costopromedio_']) && $this->nmgp_cmp_readonly['costopromedio_'] == 'on')
       {
           $bTestReadOnly_costopromedio_ = false;
           unset($this->nmgp_cmp_readonly['costopromedio_']);
           $sStyleReadLab_costopromedio_ = '';
           $sStyleReadInp_costopromedio_ = 'display: none;';
       }
       $this->preciototal_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['preciototal_']; 
       $preciototal_ = $this->preciototal_; 
       $sStyleHidden_preciototal_ = '';
       if (isset($sCheckRead_preciototal_))
       {
           unset($sCheckRead_preciototal_);
       }
       if (isset($this->nmgp_cmp_readonly['preciototal_']))
       {
           $sCheckRead_preciototal_ = $this->nmgp_cmp_readonly['preciototal_'];
       }
       if (isset($this->nmgp_cmp_hidden['preciototal_']) && $this->nmgp_cmp_hidden['preciototal_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['preciototal_']);
           $sStyleHidden_preciototal_ = 'display: none;';
       }
       $bTestReadOnly_preciototal_ = true;
       $sStyleReadLab_preciototal_ = 'display: none;';
       $sStyleReadInp_preciototal_ = '';
       if (isset($this->nmgp_cmp_readonly['preciototal_']) && $this->nmgp_cmp_readonly['preciototal_'] == 'on')
       {
           $bTestReadOnly_preciototal_ = false;
           unset($this->nmgp_cmp_readonly['preciototal_']);
           $sStyleReadLab_preciototal_ = '';
           $sStyleReadInp_preciototal_ = 'display: none;';
       }
       $this->venta_mes_actual_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['venta_mes_actual_']; 
       $venta_mes_actual_ = $this->venta_mes_actual_; 
       $sStyleHidden_venta_mes_actual_ = '';
       if (isset($sCheckRead_venta_mes_actual_))
       {
           unset($sCheckRead_venta_mes_actual_);
       }
       if (isset($this->nmgp_cmp_readonly['venta_mes_actual_']))
       {
           $sCheckRead_venta_mes_actual_ = $this->nmgp_cmp_readonly['venta_mes_actual_'];
       }
       if (isset($this->nmgp_cmp_hidden['venta_mes_actual_']) && $this->nmgp_cmp_hidden['venta_mes_actual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['venta_mes_actual_']);
           $sStyleHidden_venta_mes_actual_ = 'display: none;';
       }
       $bTestReadOnly_venta_mes_actual_ = true;
       $sStyleReadLab_venta_mes_actual_ = 'display: none;';
       $sStyleReadInp_venta_mes_actual_ = '';
       if (isset($this->nmgp_cmp_readonly['venta_mes_actual_']) && $this->nmgp_cmp_readonly['venta_mes_actual_'] == 'on')
       {
           $bTestReadOnly_venta_mes_actual_ = false;
           unset($this->nmgp_cmp_readonly['venta_mes_actual_']);
           $sStyleReadLab_venta_mes_actual_ = '';
           $sStyleReadInp_venta_mes_actual_ = 'display: none;';
       }
       $this->venta_mes_ant_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['venta_mes_ant_']; 
       $venta_mes_ant_ = $this->venta_mes_ant_; 
       $sStyleHidden_venta_mes_ant_ = '';
       if (isset($sCheckRead_venta_mes_ant_))
       {
           unset($sCheckRead_venta_mes_ant_);
       }
       if (isset($this->nmgp_cmp_readonly['venta_mes_ant_']))
       {
           $sCheckRead_venta_mes_ant_ = $this->nmgp_cmp_readonly['venta_mes_ant_'];
       }
       if (isset($this->nmgp_cmp_hidden['venta_mes_ant_']) && $this->nmgp_cmp_hidden['venta_mes_ant_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['venta_mes_ant_']);
           $sStyleHidden_venta_mes_ant_ = 'display: none;';
       }
       $bTestReadOnly_venta_mes_ant_ = true;
       $sStyleReadLab_venta_mes_ant_ = 'display: none;';
       $sStyleReadInp_venta_mes_ant_ = '';
       if (isset($this->nmgp_cmp_readonly['venta_mes_ant_']) && $this->nmgp_cmp_readonly['venta_mes_ant_'] == 'on')
       {
           $bTestReadOnly_venta_mes_ant_ = false;
           unset($this->nmgp_cmp_readonly['venta_mes_ant_']);
           $sStyleReadLab_venta_mes_ant_ = '';
           $sStyleReadInp_venta_mes_ant_ = 'display: none;';
       }
       $this->bodega_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['bodega_']; 
       $bodega_ = $this->bodega_; 
       $sStyleHidden_bodega_ = '';
       if (isset($sCheckRead_bodega_))
       {
           unset($sCheckRead_bodega_);
       }
       if (isset($this->nmgp_cmp_readonly['bodega_']))
       {
           $sCheckRead_bodega_ = $this->nmgp_cmp_readonly['bodega_'];
       }
       if (isset($this->nmgp_cmp_hidden['bodega_']) && $this->nmgp_cmp_hidden['bodega_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['bodega_']);
           $sStyleHidden_bodega_ = 'display: none;';
       }
       $bTestReadOnly_bodega_ = true;
       $sStyleReadLab_bodega_ = 'display: none;';
       $sStyleReadInp_bodega_ = '';
       if (isset($this->nmgp_cmp_readonly['bodega_']) && $this->nmgp_cmp_readonly['bodega_'] == 'on')
       {
           $bTestReadOnly_bodega_ = false;
           unset($this->nmgp_cmp_readonly['bodega_']);
           $sStyleReadLab_bodega_ = '';
           $sStyleReadInp_bodega_ = 'display: none;';
       }
       $this->cant_pendiente_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['cant_pendiente_']; 
       $cant_pendiente_ = $this->cant_pendiente_; 
       $sStyleHidden_cant_pendiente_ = '';
       if (isset($sCheckRead_cant_pendiente_))
       {
           unset($sCheckRead_cant_pendiente_);
       }
       if (isset($this->nmgp_cmp_readonly['cant_pendiente_']))
       {
           $sCheckRead_cant_pendiente_ = $this->nmgp_cmp_readonly['cant_pendiente_'];
       }
       if (isset($this->nmgp_cmp_hidden['cant_pendiente_']) && $this->nmgp_cmp_hidden['cant_pendiente_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cant_pendiente_']);
           $sStyleHidden_cant_pendiente_ = 'display: none;';
       }
       $bTestReadOnly_cant_pendiente_ = true;
       $sStyleReadLab_cant_pendiente_ = 'display: none;';
       $sStyleReadInp_cant_pendiente_ = '';
       if (isset($this->nmgp_cmp_readonly['cant_pendiente_']) && $this->nmgp_cmp_readonly['cant_pendiente_'] == 'on')
       {
           $bTestReadOnly_cant_pendiente_ = false;
           unset($this->nmgp_cmp_readonly['cant_pendiente_']);
           $sStyleReadLab_cant_pendiente_ = '';
           $sStyleReadInp_cant_pendiente_ = 'display: none;';
       }
       $this->fecha_ultima_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['fecha_ultima_']; 
       $fecha_ultima_ = $this->fecha_ultima_; 
       $sStyleHidden_fecha_ultima_ = '';
       if (isset($sCheckRead_fecha_ultima_))
       {
           unset($sCheckRead_fecha_ultima_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_ultima_']))
       {
           $sCheckRead_fecha_ultima_ = $this->nmgp_cmp_readonly['fecha_ultima_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_ultima_']) && $this->nmgp_cmp_hidden['fecha_ultima_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_ultima_']);
           $sStyleHidden_fecha_ultima_ = 'display: none;';
       }
       $bTestReadOnly_fecha_ultima_ = true;
       $sStyleReadLab_fecha_ultima_ = 'display: none;';
       $sStyleReadInp_fecha_ultima_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_ultima_']) && $this->nmgp_cmp_readonly['fecha_ultima_'] == 'on')
       {
           $bTestReadOnly_fecha_ultima_ = false;
           unset($this->nmgp_cmp_readonly['fecha_ultima_']);
           $sStyleReadLab_fecha_ultima_ = '';
           $sStyleReadInp_fecha_ultima_ = 'display: none;';
       }
       $this->idrequi_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['idrequi_']; 
       $idrequi_ = $this->idrequi_; 
       if (!isset($this->nmgp_cmp_hidden['idrequi_']))
       {
           $this->nmgp_cmp_hidden['idrequi_'] = 'off';
       }
       $sStyleHidden_idrequi_ = '';
       if (isset($sCheckRead_idrequi_))
       {
           unset($sCheckRead_idrequi_);
       }
       if (isset($this->nmgp_cmp_readonly['idrequi_']))
       {
           $sCheckRead_idrequi_ = $this->nmgp_cmp_readonly['idrequi_'];
       }
       if (isset($this->nmgp_cmp_hidden['idrequi_']) && $this->nmgp_cmp_hidden['idrequi_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idrequi_']);
           $sStyleHidden_idrequi_ = 'display: none;';
       }
       $bTestReadOnly_idrequi_ = true;
       $sStyleReadLab_idrequi_ = 'display: none;';
       $sStyleReadInp_idrequi_ = '';
       if (isset($this->nmgp_cmp_readonly['idrequi_']) && $this->nmgp_cmp_readonly['idrequi_'] == 'on')
       {
           $bTestReadOnly_idrequi_ = false;
           unset($this->nmgp_cmp_readonly['idrequi_']);
           $sStyleReadLab_idrequi_ = '';
           $sStyleReadInp_idrequi_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_articulo_req[$sc_seq_vert]['id_']; 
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

       $this->lookup_refp_($look_rpc_refp_);
       $look_rpc_refp_ =  str_replace('<', '&lt;', $look_rpc_refp_);
       $nm_cor_fun_vert = ($nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: true}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_articulo_req_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_articulo_req_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_articulo_req_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_articulo_req_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_articulo_req_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_articulo_req_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['refp_']) && $this->nmgp_cmp_hidden['refp_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="refp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($refp_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_refp__line" id="hidden_field_data_refp_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_refp_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_refp__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="refp_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($refp_); ?>"><span id="id_ajax_label_refp_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($refp_); ?></span>
 <SPAN id="id_lookup_refp_<?php echo $sc_seq_vert ?>"><?php echo $look_rpc_refp_; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refp_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refp_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['nombre_']) && $this->nmgp_cmp_hidden['nombre_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_nombre__line" id="hidden_field_data_nombre_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_nombre_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_nombre__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="nombre_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($nombre_); ?>"><span id="id_ajax_label_nombre_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($nombre_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['undmedida_']) && $this->nmgp_cmp_hidden['undmedida_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="undmedida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($undmedida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_undmedida__line" id="hidden_field_data_undmedida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_undmedida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_undmedida__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_undmedida_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["undmedida_"]) &&  $this->nmgp_cmp_readonly["undmedida_"] == "on") { 

 ?>
<input type="hidden" name="undmedida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($undmedida_) . "\">" . $undmedida_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['undmedida_'] = $this->undmedida_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'] = array(); 
    }

   $old_value_undmedida_ = $this->undmedida_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_costopromedio_ = $this->costopromedio_;
   $old_value_preciototal_ = $this->preciototal_;
   $old_value_venta_mes_actual_ = $this->venta_mes_actual_;
   $old_value_venta_mes_ant_ = $this->venta_mes_ant_;
   $old_value_bodega_ = $this->bodega_;
   $old_value_cant_pendiente_ = $this->cant_pendiente_;
   $old_value_fecha_ultima_ = $this->fecha_ultima_;
   $old_value_idrequi_ = $this->idrequi_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->undmedida_ = $aRecData['undmedida_'];
   $this->nm_clear_val("undmedida_");
   $aRecData['undmedida_'] = $this->undmedida_;

   $unformatted_value_undmedida_ = $this->undmedida_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_costopromedio_ = $this->costopromedio_;
   $unformatted_value_preciototal_ = $this->preciototal_;
   $unformatted_value_venta_mes_actual_ = $this->venta_mes_actual_;
   $unformatted_value_venta_mes_ant_ = $this->venta_mes_ant_;
   $unformatted_value_bodega_ = $this->bodega_;
   $unformatted_value_cant_pendiente_ = $this->cant_pendiente_;
   $unformatted_value_fecha_ultima_ = $this->fecha_ultima_;
   $unformatted_value_idrequi_ = $this->idrequi_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, nemonico FROM medidas WHERE id = " . $aRecData['undmedida_'] . " ORDER BY nemonico";

   $this->undmedida_ = $old_value_undmedida_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->costopromedio_ = $old_value_costopromedio_;
   $this->preciototal_ = $old_value_preciototal_;
   $this->venta_mes_actual_ = $old_value_venta_mes_actual_;
   $this->venta_mes_ant_ = $old_value_venta_mes_ant_;
   $this->bodega_ = $old_value_bodega_;
   $this->cant_pendiente_ = $old_value_cant_pendiente_;
   $this->fecha_ultima_ = $old_value_fecha_ultima_;
   $this->idrequi_ = $old_value_idrequi_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['undmedida_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_undmedida_])) ? $aLookup[0][$unformatted_value_undmedida_] : $this->undmedida_;
$undmedida__look = (isset($aLookup[0][$unformatted_value_undmedida_])) ? $aLookup[0][$unformatted_value_undmedida_] : $this->undmedida_;
?>
<span id="id_read_on_undmedida_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-undmedida_<?php echo $sc_seq_vert ?> css_undmedida__line" style="<?php echo $sStyleReadLab_undmedida_; ?>"><?php echo $this->form_format_readonly("undmedida_", str_replace("<", "&lt;", $undmedida__look)); ?></span><span id="id_read_off_undmedida_<?php echo $sc_seq_vert ?>" class="css_read_off_undmedida_" style="white-space: nowrap;<?php echo $sStyleReadInp_undmedida_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_undmedida__obj" style="display: none;" id="id_sc_field_undmedida_<?php echo $sc_seq_vert ?>" type=text name="undmedida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($undmedida_) ?>"
 size=3 style="display: none" alt="{datatype: 'integer', maxLength: 3, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['undmedida_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['undmedida_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['undmedida_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['undmedida_'] = $this->undmedida_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'] = array(); 
    }

   $old_value_undmedida_ = $this->undmedida_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_costopromedio_ = $this->costopromedio_;
   $old_value_preciototal_ = $this->preciototal_;
   $old_value_venta_mes_actual_ = $this->venta_mes_actual_;
   $old_value_venta_mes_ant_ = $this->venta_mes_ant_;
   $old_value_bodega_ = $this->bodega_;
   $old_value_cant_pendiente_ = $this->cant_pendiente_;
   $old_value_fecha_ultima_ = $this->fecha_ultima_;
   $old_value_idrequi_ = $this->idrequi_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->undmedida_ = $aRecData['undmedida_'];
   $this->nm_clear_val("undmedida_");
   $aRecData['undmedida_'] = $this->undmedida_;

   $unformatted_value_undmedida_ = $this->undmedida_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_costopromedio_ = $this->costopromedio_;
   $unformatted_value_preciototal_ = $this->preciototal_;
   $unformatted_value_venta_mes_actual_ = $this->venta_mes_actual_;
   $unformatted_value_venta_mes_ant_ = $this->venta_mes_ant_;
   $unformatted_value_bodega_ = $this->bodega_;
   $unformatted_value_cant_pendiente_ = $this->cant_pendiente_;
   $unformatted_value_fecha_ultima_ = $this->fecha_ultima_;
   $unformatted_value_idrequi_ = $this->idrequi_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT id, nemonico FROM medidas WHERE id = " . $aRecData['undmedida_'] . " ORDER BY nemonico";

   $this->undmedida_ = $old_value_undmedida_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->costopromedio_ = $old_value_costopromedio_;
   $this->preciototal_ = $old_value_preciototal_;
   $this->venta_mes_actual_ = $old_value_venta_mes_actual_;
   $this->venta_mes_ant_ = $old_value_venta_mes_ant_;
   $this->bodega_ = $old_value_bodega_;
   $this->cant_pendiente_ = $old_value_cant_pendiente_;
   $this->fecha_ultima_ = $old_value_fecha_ultima_;
   $this->idrequi_ = $old_value_idrequi_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['undmedida_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['Lookup_undmedida_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_undmedida_])) ? $aLookup[0][$unformatted_value_undmedida_] : '';
$undmedida__look = (isset($aLookup[0][$unformatted_value_undmedida_])) ? $aLookup[0][$unformatted_value_undmedida_] : '';
?>
<input type="text" id="id_ac_undmedida_<?php echo $sc_seq_vert; ?>" name="undmedida_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-undmedida_ sc-js-input css_undmedida__obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_undmedida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_undmedida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad__line" id="hidden_field_data_cantidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_cantidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_"]) &&  $this->nmgp_cmp_readonly["cantidad_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">" . $cantidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_<?php echo $sc_seq_vert ?> css_cantidad__line" style="<?php echo $sStyleReadLab_cantidad_; ?>"><?php echo $this->form_format_readonly("cantidad_", $this->form_encode_input($this->cantidad_)); ?></span><span id="id_read_off_cantidad_<?php echo $sc_seq_vert ?>" class="css_read_off_cantidad_" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad__obj" style="" id="id_sc_field_cantidad_<?php echo $sc_seq_vert ?>" type=text name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) ?>"
 size=5 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['costopromedio_']) && $this->nmgp_cmp_hidden['costopromedio_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="costopromedio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($costopromedio_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_costopromedio__line" id="hidden_field_data_costopromedio_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_costopromedio_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_costopromedio__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="costopromedio_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($costopromedio_); ?>"><span id="id_ajax_label_costopromedio_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($costopromedio_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_costopromedio_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_costopromedio_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['preciototal_']) && $this->nmgp_cmp_hidden['preciototal_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="preciototal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciototal_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_preciototal__line" id="hidden_field_data_preciototal_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_preciototal_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_preciototal__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="preciototal_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($preciototal_); ?>"><span id="id_ajax_label_preciototal_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($preciototal_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_preciototal_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_preciototal_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['venta_mes_actual_']) && $this->nmgp_cmp_hidden['venta_mes_actual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="venta_mes_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($venta_mes_actual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_venta_mes_actual__line" id="hidden_field_data_venta_mes_actual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_venta_mes_actual_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_venta_mes_actual__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="venta_mes_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($venta_mes_actual_); ?>"><span id="id_ajax_label_venta_mes_actual_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($venta_mes_actual_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_venta_mes_actual_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_venta_mes_actual_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['venta_mes_ant_']) && $this->nmgp_cmp_hidden['venta_mes_ant_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="venta_mes_ant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($venta_mes_ant_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_venta_mes_ant__line" id="hidden_field_data_venta_mes_ant_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_venta_mes_ant_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_venta_mes_ant__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="venta_mes_ant_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($venta_mes_ant_); ?>"><span id="id_ajax_label_venta_mes_ant_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($venta_mes_ant_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_venta_mes_ant_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_venta_mes_ant_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['bodega_']) && $this->nmgp_cmp_hidden['bodega_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bodega_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($bodega_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_bodega__line" id="hidden_field_data_bodega_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_bodega_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_bodega__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="bodega_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($bodega_); ?>"><span id="id_ajax_label_bodega_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($bodega_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bodega_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bodega_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cant_pendiente_']) && $this->nmgp_cmp_hidden['cant_pendiente_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_pendiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_pendiente_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cant_pendiente__line" id="hidden_field_data_cant_pendiente_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cant_pendiente_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cant_pendiente__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="cant_pendiente_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cant_pendiente_); ?>"><span id="id_ajax_label_cant_pendiente_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($cant_pendiente_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_pendiente_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_pendiente_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_ultima_']) && $this->nmgp_cmp_hidden['fecha_ultima_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ultima_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_ultima_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_ultima__line" id="hidden_field_data_fecha_ultima_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_ultima_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_ultima__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="fecha_ultima_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_ultima_); ?>"><span id="id_ajax_label_fecha_ultima_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($fecha_ultima_); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha_ultima_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ultima_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ultima_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idrequi_']) && $this->nmgp_cmp_hidden['idrequi_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idrequi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idrequi_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idrequi__line" id="hidden_field_data_idrequi_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idrequi_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_idrequi__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idrequi_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idrequi_"]) &&  $this->nmgp_cmp_readonly["idrequi_"] == "on") { 

 ?>
<input type="hidden" name="idrequi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idrequi_) . "\">" . $idrequi_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idrequi_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idrequi_<?php echo $sc_seq_vert ?> css_idrequi__line" style="<?php echo $sStyleReadLab_idrequi_; ?>"><?php echo $this->form_format_readonly("idrequi_", $this->form_encode_input($this->idrequi_)); ?></span><span id="id_read_off_idrequi_<?php echo $sc_seq_vert ?>" class="css_read_off_idrequi_" style="white-space: nowrap;<?php echo $sStyleReadInp_idrequi_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idrequi__obj" style="" id="id_sc_field_idrequi_<?php echo $sc_seq_vert ?>" type=text name="idrequi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idrequi_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idrequi_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idrequi_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idrequi_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idrequi_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idrequi_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOddMult css_id__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_format_readonly("id_", $this->form_encode_input($this->id_)); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" class="css_read_off_id_" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_refp_))
       {
           $this->nmgp_cmp_readonly['refp_'] = $sCheckRead_refp_;
       }
       if ('display: none;' == $sStyleHidden_refp_)
       {
           $this->nmgp_cmp_hidden['refp_'] = 'off';
       }
       if (isset($sCheckRead_nombre_))
       {
           $this->nmgp_cmp_readonly['nombre_'] = $sCheckRead_nombre_;
       }
       if ('display: none;' == $sStyleHidden_nombre_)
       {
           $this->nmgp_cmp_hidden['nombre_'] = 'off';
       }
       if (isset($sCheckRead_undmedida_))
       {
           $this->nmgp_cmp_readonly['undmedida_'] = $sCheckRead_undmedida_;
       }
       if ('display: none;' == $sStyleHidden_undmedida_)
       {
           $this->nmgp_cmp_hidden['undmedida_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_))
       {
           $this->nmgp_cmp_readonly['cantidad_'] = $sCheckRead_cantidad_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_)
       {
           $this->nmgp_cmp_hidden['cantidad_'] = 'off';
       }
       if (isset($sCheckRead_costopromedio_))
       {
           $this->nmgp_cmp_readonly['costopromedio_'] = $sCheckRead_costopromedio_;
       }
       if ('display: none;' == $sStyleHidden_costopromedio_)
       {
           $this->nmgp_cmp_hidden['costopromedio_'] = 'off';
       }
       if (isset($sCheckRead_preciototal_))
       {
           $this->nmgp_cmp_readonly['preciototal_'] = $sCheckRead_preciototal_;
       }
       if ('display: none;' == $sStyleHidden_preciototal_)
       {
           $this->nmgp_cmp_hidden['preciototal_'] = 'off';
       }
       if (isset($sCheckRead_venta_mes_actual_))
       {
           $this->nmgp_cmp_readonly['venta_mes_actual_'] = $sCheckRead_venta_mes_actual_;
       }
       if ('display: none;' == $sStyleHidden_venta_mes_actual_)
       {
           $this->nmgp_cmp_hidden['venta_mes_actual_'] = 'off';
       }
       if (isset($sCheckRead_venta_mes_ant_))
       {
           $this->nmgp_cmp_readonly['venta_mes_ant_'] = $sCheckRead_venta_mes_ant_;
       }
       if ('display: none;' == $sStyleHidden_venta_mes_ant_)
       {
           $this->nmgp_cmp_hidden['venta_mes_ant_'] = 'off';
       }
       if (isset($sCheckRead_bodega_))
       {
           $this->nmgp_cmp_readonly['bodega_'] = $sCheckRead_bodega_;
       }
       if ('display: none;' == $sStyleHidden_bodega_)
       {
           $this->nmgp_cmp_hidden['bodega_'] = 'off';
       }
       if (isset($sCheckRead_cant_pendiente_))
       {
           $this->nmgp_cmp_readonly['cant_pendiente_'] = $sCheckRead_cant_pendiente_;
       }
       if ('display: none;' == $sStyleHidden_cant_pendiente_)
       {
           $this->nmgp_cmp_hidden['cant_pendiente_'] = 'off';
       }
       if (isset($sCheckRead_fecha_ultima_))
       {
           $this->nmgp_cmp_readonly['fecha_ultima_'] = $sCheckRead_fecha_ultima_;
       }
       if ('display: none;' == $sStyleHidden_fecha_ultima_)
       {
           $this->nmgp_cmp_hidden['fecha_ultima_'] = 'off';
       }
       if (isset($sCheckRead_idrequi_))
       {
           $this->nmgp_cmp_readonly['idrequi_'] = $sCheckRead_idrequi_;
       }
       if ('display: none;' == $sStyleHidden_idrequi_)
       {
           $this->nmgp_cmp_hidden['idrequi_'] = 'off';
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
       $this->form_vert_form_articulo_req = $guarda_form_vert_form_articulo_req;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluirsel", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Delete)", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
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
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_3";
        echo "<img id=\"NM_sep_3\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
        $sCondStyle = '';
?>
       <?php
if (is_file($this->Ini->root . $this->Ini->path_img_global . $this->Ini->Img_sep_form))
{
    if ($NM_btn)
    {
        $NM_btn = false;
        $NM_ult_sep = "NM_sep_4";
        echo "<img id=\"NM_sep_4\" style=\"vertical-align: middle\" src=\"" . $this->Ini->path_botoes . $this->Ini->Img_sep_form . "\" />";
    }
}
?>
 
<?php
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "Volver", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_articulo_req");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_articulo_req");
 parent.scAjaxDetailHeight("form_articulo_req", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_articulo_req", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_articulo_req", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['sc_modal'])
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
		if ($("#sc_b_del_b.sc-unique-btn-4").length && $("#sc_b_del_b.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-2").length && $("#sys_separator.sc-unique-btn-2").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-3").length && $("#sys_separator.sc-unique-btn-3").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-9").length && $("#sys_separator.sc-unique-btn-9").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-10").length && $("#sys_separator.sc-unique-btn-10").is(":visible")) {
			return false;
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
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-11").length && $("#sc_b_sai_b.sc-unique-btn-11").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_req']['buttonStatus'] = $this->nmgp_botoes;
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
