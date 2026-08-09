<?php
class form_trasladosdetalle_2_form extends form_trasladosdetalle_2_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - trasladosdetalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - trasladosdetalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_redir_atualiz'] == 'ok')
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_trasladosdetalle_2/form_trasladosdetalle_2_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_trasladosdetalle_2_sajax_js.php");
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
     if (F_name == "articulo_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "articulo_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "articulo_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "atributo_id_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "atributo_id_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "atributo_id_" + ii + "_autocomp_cap";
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
    nm_field_disabled("articulo_=enabled", "", i);
    nm_field_disabled("atributo_id_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('form_trasladosdetalle_2_jquery.php');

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
     if ('function' == typeof do_ajax_form_trasladosdetalle_2_event_articulo__onchange) { do_ajax_form_trasladosdetalle_2_event_articulo__onchange(sRow); }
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
     url: "form_trasladosdetalle_2.php",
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
  var iSeq_atributo_id_ = $(".sc-ui-autocomp-atributo_id_", elem).attr("id").substr(18);

  $(".sc-ui-autocomp-atributo_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "atributo_id_" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_trasladosdetalle_2_event_atributo_id__onchange) { do_ajax_form_trasladosdetalle_2_event_atributo_id__onchange(sRow); }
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
     url: "form_trasladosdetalle_2.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_atributo_id_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'atributo_id_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'atributo_id_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_atributo_id_", elem).on("focus", function() {
    $("#id_sc_field_atributo_id_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_atributo_id_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_trasladosdetalle_2_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_trasladosdetalle_2'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_trasladosdetalle_2'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - trasladosdetalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - trasladosdetalle"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idt_']))
   {
       $this->nmgp_cmp_hidden['idt_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_traslado_']))
   {
       $this->nmgp_cmp_hidden['id_traslado_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['autorizada_']))
   {
       $this->nmgp_cmp_hidden['autorizada_'] = 'off';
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
 ?>

    <TD class="scFormLabelOddMult" style="display: none;" <?php echo $Col_span ?>> &nbsp; </TD>
   
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] == "on") {?>
    <TD class="scFormLabelOddMult"  width="10">  </TD>
   <?php }?>
   <?php if ($this->Embutida_form && $this->nmgp_botoes['insert'] != "on") {?>
    <TD class="scFormLabelOddMult"  width="10"> &nbsp; </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sStyleHidden_articulo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['articulo_']) || $this->nmgp_cmp_hidden['articulo_'] == 'on') {
      if (!isset($this->nm_new_label['articulo_'])) {
          $this->nm_new_label['articulo_'] = "Articulo"; } ?>

    <TD class="scFormLabelOddMult css_articulo__label" id="hidden_field_label_articulo_" style="<?php echo $sStyleHidden_articulo_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['articulo_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "articulo")
      {
          $orderColName = "articulo";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['atributo_id_']) && $this->nmgp_cmp_hidden['atributo_id_'] == 'off') { $sStyleHidden_atributo_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['atributo_id_']) || $this->nmgp_cmp_hidden['atributo_id_'] == 'on') {
      if (!isset($this->nm_new_label['atributo_id_'])) {
          $this->nm_new_label['atributo_id_'] = "Atributo"; } ?>

    <TD class="scFormLabelOddMult css_atributo_id__label" id="hidden_field_label_atributo_id_" style="<?php echo $sStyleHidden_atributo_id_; ?>" > <?php echo $this->nm_new_label['atributo_id_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['un_medida_']) && $this->nmgp_cmp_hidden['un_medida_'] == 'off') { $sStyleHidden_un_medida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['un_medida_']) || $this->nmgp_cmp_hidden['un_medida_'] == 'on') {
      if (!isset($this->nm_new_label['un_medida_'])) {
          $this->nm_new_label['un_medida_'] = "Und."; } ?>

    <TD class="scFormLabelOddMult css_un_medida__label" id="hidden_field_label_un_medida_" style="<?php echo $sStyleHidden_un_medida_; ?>" > <?php echo $this->nm_new_label['un_medida_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sStyleHidden_cantidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_']) || $this->nmgp_cmp_hidden['cantidad_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_'])) {
          $this->nm_new_label['cantidad_'] = "Cant x Unid."; } ?>

    <TD class="scFormLabelOddMult css_cantidad__label" id="hidden_field_label_cantidad_" style="<?php echo $sStyleHidden_cantidad_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cantidad_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "cantidad")
      {
          $orderColName = "cantidad";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['exi_']) && $this->nmgp_cmp_hidden['exi_'] == 'off') { $sStyleHidden_exi_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['exi_']) || $this->nmgp_cmp_hidden['exi_'] == 'on') {
      if (!isset($this->nm_new_label['exi_'])) {
          $this->nm_new_label['exi_'] = "Cant. sede origen"; } ?>

    <TD class="scFormLabelOddMult css_exi__label" id="hidden_field_label_exi_" style="<?php echo $sStyleHidden_exi_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['exi_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "exi")
      {
          $orderColName = "exi";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-exi\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'exi')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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

   <?php if (isset($this->nmgp_cmp_hidden['cpa_']) && $this->nmgp_cmp_hidden['cpa_'] == 'off') { $sStyleHidden_cpa_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cpa_']) || $this->nmgp_cmp_hidden['cpa_'] == 'on') {
      if (!isset($this->nm_new_label['cpa_'])) {
          $this->nm_new_label['cpa_'] = "Costo sede origen"; } ?>

    <TD class="scFormLabelOddMult css_cpa__label" id="hidden_field_label_cpa_" style="<?php echo $sStyleHidden_cpa_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cpa_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "cpa")
      {
          $orderColName = "cpa";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cpa\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cpa')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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

   <?php if (isset($this->nmgp_cmp_hidden['codibarra_']) && $this->nmgp_cmp_hidden['codibarra_'] == 'off') { $sStyleHidden_codibarra_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['codibarra_']) || $this->nmgp_cmp_hidden['codibarra_'] == 'on') {
      if (!isset($this->nm_new_label['codibarra_'])) {
          $this->nm_new_label['codibarra_'] = "Cod. Barra"; } ?>

    <TD class="scFormLabelOddMult css_codibarra__label" id="hidden_field_label_codibarra_" style="<?php echo $sStyleHidden_codibarra_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['codibarra_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "codibarra")
      {
          $orderColName = "codibarra";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-codibarra\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'codibarra')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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

   <?php if (isset($this->nmgp_cmp_hidden['cpa_actual_']) && $this->nmgp_cmp_hidden['cpa_actual_'] == 'off') { $sStyleHidden_cpa_actual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cpa_actual_']) || $this->nmgp_cmp_hidden['cpa_actual_'] == 'on') {
      if (!isset($this->nm_new_label['cpa_actual_'])) {
          $this->nm_new_label['cpa_actual_'] = "Costo"; } ?>

    <TD class="scFormLabelOddMult css_cpa_actual__label" id="hidden_field_label_cpa_actual_" style="<?php echo $sStyleHidden_cpa_actual_; ?>" > <?php echo $this->nm_new_label['cpa_actual_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_traslado_']) && $this->nmgp_cmp_hidden['id_traslado_'] == 'off') { $sStyleHidden_id_traslado_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_traslado_']) || $this->nmgp_cmp_hidden['id_traslado_'] == 'on') {
      if (!isset($this->nm_new_label['id_traslado_'])) {
          $this->nm_new_label['id_traslado_'] = "Id Traslado"; } ?>

    <TD class="scFormLabelOddMult css_id_traslado__label" id="hidden_field_label_id_traslado_" style="<?php echo $sStyleHidden_id_traslado_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_traslado_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "id_traslado")
      {
          $orderColName = "id_traslado";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id_traslado\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id_traslado')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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

   <?php if (isset($this->nmgp_cmp_hidden['autorizada_']) && $this->nmgp_cmp_hidden['autorizada_'] == 'off') { $sStyleHidden_autorizada_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['autorizada_']) || $this->nmgp_cmp_hidden['autorizada_'] == 'on') {
      if (!isset($this->nm_new_label['autorizada_'])) {
          $this->nm_new_label['autorizada_'] = "Autorizada"; } ?>

    <TD class="scFormLabelOddMult css_autorizada__label" id="hidden_field_label_autorizada_" style="<?php echo $sStyleHidden_autorizada_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['autorizada_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "autorizada")
      {
          $orderColName = "autorizada";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-autorizada\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'autorizada')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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

   <?php if ((!isset($this->nmgp_cmp_hidden['idt_']) || $this->nmgp_cmp_hidden['idt_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['idt_'])) {
          $this->nm_new_label['idt_'] = "Idt"; } ?>

    <TD class="scFormLabelOddMult css_idt__label" id="hidden_field_label_idt_" style="<?php echo $sStyleHidden_idt_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['idt_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_cmp'] == "idt")
      {
          $orderColName = "idt";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['ordem_ord'] == " desc")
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
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-idt\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'idt')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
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
       $iStart = sizeof($this->form_vert_form_trasladosdetalle_2);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_trasladosdetalle_2 = $this->form_vert_form_trasladosdetalle_2;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_trasladosdetalle_2))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['idt_']))
           {
               $this->nmgp_cmp_readonly['idt_'] = 'on';
           }
   foreach ($this->form_vert_form_trasladosdetalle_2 as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->autorizado_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['autorizado_'];
       $this->cant_presenta_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['cant_presenta_'];
       $this->costo_sin_iva_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['costo_sin_iva_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['articulo_'] = true;
           $this->nmgp_cmp_readonly['atributo_id_'] = true;
           $this->nmgp_cmp_readonly['un_medida_'] = true;
           $this->nmgp_cmp_readonly['cantidad_'] = true;
           $this->nmgp_cmp_readonly['exi_'] = true;
           $this->nmgp_cmp_readonly['cpa_'] = true;
           $this->nmgp_cmp_readonly['codibarra_'] = true;
           $this->nmgp_cmp_readonly['cpa_actual_'] = true;
           $this->nmgp_cmp_readonly['id_traslado_'] = true;
           $this->nmgp_cmp_readonly['autorizada_'] = true;
           $this->nmgp_cmp_readonly['idt_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['articulo_']) || $this->nmgp_cmp_readonly['articulo_'] != "on") {$this->nmgp_cmp_readonly['articulo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['atributo_id_']) || $this->nmgp_cmp_readonly['atributo_id_'] != "on") {$this->nmgp_cmp_readonly['atributo_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['un_medida_']) || $this->nmgp_cmp_readonly['un_medida_'] != "on") {$this->nmgp_cmp_readonly['un_medida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_']) || $this->nmgp_cmp_readonly['cantidad_'] != "on") {$this->nmgp_cmp_readonly['cantidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['exi_']) || $this->nmgp_cmp_readonly['exi_'] != "on") {$this->nmgp_cmp_readonly['exi_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cpa_']) || $this->nmgp_cmp_readonly['cpa_'] != "on") {$this->nmgp_cmp_readonly['cpa_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['codibarra_']) || $this->nmgp_cmp_readonly['codibarra_'] != "on") {$this->nmgp_cmp_readonly['codibarra_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cpa_actual_']) || $this->nmgp_cmp_readonly['cpa_actual_'] != "on") {$this->nmgp_cmp_readonly['cpa_actual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_traslado_']) || $this->nmgp_cmp_readonly['id_traslado_'] != "on") {$this->nmgp_cmp_readonly['id_traslado_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['autorizada_']) || $this->nmgp_cmp_readonly['autorizada_'] != "on") {$this->nmgp_cmp_readonly['autorizada_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idt_']) || $this->nmgp_cmp_readonly['idt_'] != "on") {$this->nmgp_cmp_readonly['idt_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->articulo_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['articulo_']; 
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
       if (isset($this->nmgp_cmp_readonly['articulo_']) && $this->nmgp_cmp_readonly['articulo_'] == 'on')
       {
           $bTestReadOnly_articulo_ = false;
           unset($this->nmgp_cmp_readonly['articulo_']);
           $sStyleReadLab_articulo_ = '';
           $sStyleReadInp_articulo_ = 'display: none;';
       }
       $this->atributo_id_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['atributo_id_']; 
       $atributo_id_ = $this->atributo_id_; 
       $sStyleHidden_atributo_id_ = '';
       if (isset($sCheckRead_atributo_id_))
       {
           unset($sCheckRead_atributo_id_);
       }
       if (isset($this->nmgp_cmp_readonly['atributo_id_']))
       {
           $sCheckRead_atributo_id_ = $this->nmgp_cmp_readonly['atributo_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['atributo_id_']) && $this->nmgp_cmp_hidden['atributo_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['atributo_id_']);
           $sStyleHidden_atributo_id_ = 'display: none;';
       }
       $bTestReadOnly_atributo_id_ = true;
       $sStyleReadLab_atributo_id_ = 'display: none;';
       $sStyleReadInp_atributo_id_ = '';
       if (isset($this->nmgp_cmp_readonly['atributo_id_']) && $this->nmgp_cmp_readonly['atributo_id_'] == 'on')
       {
           $bTestReadOnly_atributo_id_ = false;
           unset($this->nmgp_cmp_readonly['atributo_id_']);
           $sStyleReadLab_atributo_id_ = '';
           $sStyleReadInp_atributo_id_ = 'display: none;';
       }
       $this->un_medida_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['un_medida_']; 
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
       $this->cantidad_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['cantidad_']; 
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
       $this->exi_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['exi_']; 
       $exi_ = $this->exi_; 
       $sStyleHidden_exi_ = '';
       if (isset($sCheckRead_exi_))
       {
           unset($sCheckRead_exi_);
       }
       if (isset($this->nmgp_cmp_readonly['exi_']))
       {
           $sCheckRead_exi_ = $this->nmgp_cmp_readonly['exi_'];
       }
       if (isset($this->nmgp_cmp_hidden['exi_']) && $this->nmgp_cmp_hidden['exi_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['exi_']);
           $sStyleHidden_exi_ = 'display: none;';
       }
       $bTestReadOnly_exi_ = true;
       $sStyleReadLab_exi_ = 'display: none;';
       $sStyleReadInp_exi_ = '';
       if (isset($this->nmgp_cmp_readonly['exi_']) && $this->nmgp_cmp_readonly['exi_'] == 'on')
       {
           $bTestReadOnly_exi_ = false;
           unset($this->nmgp_cmp_readonly['exi_']);
           $sStyleReadLab_exi_ = '';
           $sStyleReadInp_exi_ = 'display: none;';
       }
       $this->cpa_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['cpa_']; 
       $cpa_ = $this->cpa_; 
       $sStyleHidden_cpa_ = '';
       if (isset($sCheckRead_cpa_))
       {
           unset($sCheckRead_cpa_);
       }
       if (isset($this->nmgp_cmp_readonly['cpa_']))
       {
           $sCheckRead_cpa_ = $this->nmgp_cmp_readonly['cpa_'];
       }
       if (isset($this->nmgp_cmp_hidden['cpa_']) && $this->nmgp_cmp_hidden['cpa_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cpa_']);
           $sStyleHidden_cpa_ = 'display: none;';
       }
       $bTestReadOnly_cpa_ = true;
       $sStyleReadLab_cpa_ = 'display: none;';
       $sStyleReadInp_cpa_ = '';
       if (isset($this->nmgp_cmp_readonly['cpa_']) && $this->nmgp_cmp_readonly['cpa_'] == 'on')
       {
           $bTestReadOnly_cpa_ = false;
           unset($this->nmgp_cmp_readonly['cpa_']);
           $sStyleReadLab_cpa_ = '';
           $sStyleReadInp_cpa_ = 'display: none;';
       }
       $this->codibarra_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['codibarra_']; 
       $codibarra_ = $this->codibarra_; 
       $sStyleHidden_codibarra_ = '';
       if (isset($sCheckRead_codibarra_))
       {
           unset($sCheckRead_codibarra_);
       }
       if (isset($this->nmgp_cmp_readonly['codibarra_']))
       {
           $sCheckRead_codibarra_ = $this->nmgp_cmp_readonly['codibarra_'];
       }
       if (isset($this->nmgp_cmp_hidden['codibarra_']) && $this->nmgp_cmp_hidden['codibarra_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['codibarra_']);
           $sStyleHidden_codibarra_ = 'display: none;';
       }
       $bTestReadOnly_codibarra_ = true;
       $sStyleReadLab_codibarra_ = 'display: none;';
       $sStyleReadInp_codibarra_ = '';
       if (isset($this->nmgp_cmp_readonly['codibarra_']) && $this->nmgp_cmp_readonly['codibarra_'] == 'on')
       {
           $bTestReadOnly_codibarra_ = false;
           unset($this->nmgp_cmp_readonly['codibarra_']);
           $sStyleReadLab_codibarra_ = '';
           $sStyleReadInp_codibarra_ = 'display: none;';
       }
       $this->cpa_actual_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['cpa_actual_']; 
       $cpa_actual_ = $this->cpa_actual_; 
       $sStyleHidden_cpa_actual_ = '';
       if (isset($sCheckRead_cpa_actual_))
       {
           unset($sCheckRead_cpa_actual_);
       }
       if (isset($this->nmgp_cmp_readonly['cpa_actual_']))
       {
           $sCheckRead_cpa_actual_ = $this->nmgp_cmp_readonly['cpa_actual_'];
       }
       if (isset($this->nmgp_cmp_hidden['cpa_actual_']) && $this->nmgp_cmp_hidden['cpa_actual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cpa_actual_']);
           $sStyleHidden_cpa_actual_ = 'display: none;';
       }
       $bTestReadOnly_cpa_actual_ = true;
       $sStyleReadLab_cpa_actual_ = 'display: none;';
       $sStyleReadInp_cpa_actual_ = '';
       if (isset($this->nmgp_cmp_readonly['cpa_actual_']) && $this->nmgp_cmp_readonly['cpa_actual_'] == 'on')
       {
           $bTestReadOnly_cpa_actual_ = false;
           unset($this->nmgp_cmp_readonly['cpa_actual_']);
           $sStyleReadLab_cpa_actual_ = '';
           $sStyleReadInp_cpa_actual_ = 'display: none;';
       }
       $this->id_traslado_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['id_traslado_']; 
       $id_traslado_ = $this->id_traslado_; 
       if (!isset($this->nmgp_cmp_hidden['id_traslado_']))
       {
           $this->nmgp_cmp_hidden['id_traslado_'] = 'off';
       }
       $sStyleHidden_id_traslado_ = '';
       if (isset($sCheckRead_id_traslado_))
       {
           unset($sCheckRead_id_traslado_);
       }
       if (isset($this->nmgp_cmp_readonly['id_traslado_']))
       {
           $sCheckRead_id_traslado_ = $this->nmgp_cmp_readonly['id_traslado_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_traslado_']) && $this->nmgp_cmp_hidden['id_traslado_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_traslado_']);
           $sStyleHidden_id_traslado_ = 'display: none;';
       }
       $bTestReadOnly_id_traslado_ = true;
       $sStyleReadLab_id_traslado_ = 'display: none;';
       $sStyleReadInp_id_traslado_ = '';
       if (isset($this->nmgp_cmp_readonly['id_traslado_']) && $this->nmgp_cmp_readonly['id_traslado_'] == 'on')
       {
           $bTestReadOnly_id_traslado_ = false;
           unset($this->nmgp_cmp_readonly['id_traslado_']);
           $sStyleReadLab_id_traslado_ = '';
           $sStyleReadInp_id_traslado_ = 'display: none;';
       }
       $this->autorizada_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['autorizada_']; 
       $autorizada_ = $this->autorizada_; 
       if (!isset($this->nmgp_cmp_hidden['autorizada_']))
       {
           $this->nmgp_cmp_hidden['autorizada_'] = 'off';
       }
       $sStyleHidden_autorizada_ = '';
       if (isset($sCheckRead_autorizada_))
       {
           unset($sCheckRead_autorizada_);
       }
       if (isset($this->nmgp_cmp_readonly['autorizada_']))
       {
           $sCheckRead_autorizada_ = $this->nmgp_cmp_readonly['autorizada_'];
       }
       if (isset($this->nmgp_cmp_hidden['autorizada_']) && $this->nmgp_cmp_hidden['autorizada_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['autorizada_']);
           $sStyleHidden_autorizada_ = 'display: none;';
       }
       $bTestReadOnly_autorizada_ = true;
       $sStyleReadLab_autorizada_ = 'display: none;';
       $sStyleReadInp_autorizada_ = '';
       if (isset($this->nmgp_cmp_readonly['autorizada_']) && $this->nmgp_cmp_readonly['autorizada_'] == 'on')
       {
           $bTestReadOnly_autorizada_ = false;
           unset($this->nmgp_cmp_readonly['autorizada_']);
           $sStyleReadLab_autorizada_ = '';
           $sStyleReadInp_autorizada_ = 'display: none;';
       }
       $this->idt_ = $this->form_vert_form_trasladosdetalle_2[$sc_seq_vert]['idt_']; 
       $idt_ = $this->idt_; 
       if (!isset($this->nmgp_cmp_hidden['idt_']))
       {
           $this->nmgp_cmp_hidden['idt_'] = 'off';
       }
       $sStyleHidden_idt_ = '';
       if (isset($sCheckRead_idt_))
       {
           unset($sCheckRead_idt_);
       }
       if (isset($this->nmgp_cmp_readonly['idt_']))
       {
           $sCheckRead_idt_ = $this->nmgp_cmp_readonly['idt_'];
       }
       if (isset($this->nmgp_cmp_hidden['idt_']) && $this->nmgp_cmp_hidden['idt_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idt_']);
           $sStyleHidden_idt_ = 'display: none;';
       }
       $bTestReadOnly_idt_ = true;
       $sStyleReadLab_idt_ = 'display: none;';
       $sStyleReadInp_idt_ = '';
       if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["idt_"]) &&  $this->nmgp_cmp_readonly["idt_"] == "on"))
       {
           $bTestReadOnly_idt_ = false;
           unset($this->nmgp_cmp_readonly['idt_']);
           $sStyleReadLab_idt_ = '';
           $sStyleReadInp_idt_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_trasladosdetalle_2_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_trasladosdetalle_2_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_trasladosdetalle_2_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_trasladosdetalle_2_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_trasladosdetalle_2_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_trasladosdetalle_2_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['articulo_']) && $this->nmgp_cmp_hidden['articulo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_articulo__line" id="hidden_field_data_articulo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_articulo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_articulo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_articulo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo_"]) &&  $this->nmgp_cmp_readonly["articulo_"] == "on") { 

 ?>
<input type="hidden" name="articulo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($articulo_) . "\">" . $articulo_ . ""; ?>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_atributo_id_ = $this->atributo_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_exi_ = $this->exi_;
   $old_value_cpa_ = $this->cpa_;
   $old_value_cpa_actual_ = $this->cpa_actual_;
   $old_value_id_traslado_ = $this->id_traslado_;
   $old_value_autorizada_ = $this->autorizada_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_atributo_id_ = $this->atributo_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_exi_ = $this->exi_;
   $unformatted_value_cpa_ = $this->cpa_;
   $unformatted_value_cpa_actual_ = $this->cpa_actual_;
   $unformatted_value_id_traslado_ = $this->id_traslado_;
   $unformatted_value_autorizada_ = $this->autorizada_;
   $unformatted_value_idt_ = $this->idt_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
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

   $this->articulo_ = $old_value_articulo_;
   $this->atributo_id_ = $old_value_atributo_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->exi_ = $old_value_exi_;
   $this->cpa_ = $old_value_cpa_;
   $this->cpa_actual_ = $old_value_cpa_actual_;
   $this->id_traslado_ = $old_value_id_traslado_;
   $this->autorizada_ = $old_value_autorizada_;
   $this->idt_ = $old_value_idt_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'][] = $rs->fields[0];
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_atributo_id_ = $this->atributo_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_exi_ = $this->exi_;
   $old_value_cpa_ = $this->cpa_;
   $old_value_cpa_actual_ = $this->cpa_actual_;
   $old_value_id_traslado_ = $this->id_traslado_;
   $old_value_autorizada_ = $this->autorizada_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->articulo_ = $aRecData['articulo_'];
   $this->nm_clear_val("articulo_");
   $aRecData['articulo_'] = $this->articulo_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_atributo_id_ = $this->atributo_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_exi_ = $this->exi_;
   $unformatted_value_cpa_ = $this->cpa_;
   $unformatted_value_cpa_actual_ = $this->cpa_actual_;
   $unformatted_value_id_traslado_ = $this->id_traslado_;
   $unformatted_value_autorizada_ = $this->autorizada_;
   $unformatted_value_idt_ = $this->idt_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE idarticulo = " . $aRecData['articulo_'] . " ORDER BY referencia_anter, nombre";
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

   $this->articulo_ = $old_value_articulo_;
   $this->atributo_id_ = $old_value_atributo_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->exi_ = $old_value_exi_;
   $this->cpa_ = $old_value_cpa_;
   $this->cpa_actual_ = $old_value_cpa_actual_;
   $this->id_traslado_ = $old_value_id_traslado_;
   $this->autorizada_ = $old_value_autorizada_;
   $this->idt_ = $old_value_idt_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_articulo_'][] = $rs->fields[0];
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
<input type="text" id="id_ac_articulo_<?php echo $sc_seq_vert; ?>" name="articulo_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-articulo_ sc-js-input css_articulo__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_articulo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['atributo_id_']) && $this->nmgp_cmp_hidden['atributo_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="atributo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($atributo_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_atributo_id__line" id="hidden_field_data_atributo_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_atributo_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_atributo_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_atributo_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["atributo_id_"]) &&  $this->nmgp_cmp_readonly["atributo_id_"] == "on") { 

 ?>
<input type="hidden" name="atributo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($atributo_id_) . "\">" . $atributo_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['atributo_id_'] = $this->atributo_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_atributo_id_ = $this->atributo_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_exi_ = $this->exi_;
   $old_value_cpa_ = $this->cpa_;
   $old_value_cpa_actual_ = $this->cpa_actual_;
   $old_value_id_traslado_ = $this->id_traslado_;
   $old_value_autorizada_ = $this->autorizada_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->atributo_id_ = $aRecData['atributo_id_'];
   $this->nm_clear_val("atributo_id_");
   $aRecData['atributo_id_'] = $this->atributo_id_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_atributo_id_ = $this->atributo_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_exi_ = $this->exi_;
   $unformatted_value_cpa_ = $this->cpa_;
   $unformatted_value_cpa_actual_ = $this->cpa_actual_;
   $unformatted_value_id_traslado_ = $this->id_traslado_;
   $unformatted_value_autorizada_ = $this->autorizada_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id, nombre FROM colores WHERE id = " . $aRecData['atributo_id_'] . " ORDER BY nombre";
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

   $this->articulo_ = $old_value_articulo_;
   $this->atributo_id_ = $old_value_atributo_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->exi_ = $old_value_exi_;
   $this->cpa_ = $old_value_cpa_;
   $this->cpa_actual_ = $old_value_cpa_actual_;
   $this->id_traslado_ = $old_value_id_traslado_;
   $this->autorizada_ = $old_value_autorizada_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['atributo_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_atributo_id_])) ? $aLookup[0][$unformatted_value_atributo_id_] : $this->atributo_id_;
$atributo_id__look = (isset($aLookup[0][$unformatted_value_atributo_id_])) ? $aLookup[0][$unformatted_value_atributo_id_] : $this->atributo_id_;
?>
<span id="id_read_on_atributo_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-atributo_id_<?php echo $sc_seq_vert ?> css_atributo_id__line" style="<?php echo $sStyleReadLab_atributo_id_; ?>"><?php echo $this->form_format_readonly("atributo_id_", str_replace("<", "&lt;", $atributo_id__look)); ?></span><span id="id_read_off_atributo_id_<?php echo $sc_seq_vert ?>" class="css_read_off_atributo_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_atributo_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_atributo_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_atributo_id_<?php echo $sc_seq_vert ?>" type=text name="atributo_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($atributo_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['atributo_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['atributo_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['atributo_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['atributo_id_'] = $this->atributo_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_atributo_id_ = $this->atributo_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_exi_ = $this->exi_;
   $old_value_cpa_ = $this->cpa_;
   $old_value_cpa_actual_ = $this->cpa_actual_;
   $old_value_id_traslado_ = $this->id_traslado_;
   $old_value_autorizada_ = $this->autorizada_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();

   $this->atributo_id_ = $aRecData['atributo_id_'];
   $this->nm_clear_val("atributo_id_");
   $aRecData['atributo_id_'] = $this->atributo_id_;

   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_atributo_id_ = $this->atributo_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_exi_ = $this->exi_;
   $unformatted_value_cpa_ = $this->cpa_;
   $unformatted_value_cpa_actual_ = $this->cpa_actual_;
   $unformatted_value_id_traslado_ = $this->id_traslado_;
   $unformatted_value_autorizada_ = $this->autorizada_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "SELECT id, nombre FROM colores WHERE id = " . $aRecData['atributo_id_'] . " ORDER BY nombre";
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

   $this->articulo_ = $old_value_articulo_;
   $this->atributo_id_ = $old_value_atributo_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->exi_ = $old_value_exi_;
   $this->cpa_ = $old_value_cpa_;
   $this->cpa_actual_ = $old_value_cpa_actual_;
   $this->id_traslado_ = $old_value_id_traslado_;
   $this->autorizada_ = $old_value_autorizada_;
   $this->idt_ = $old_value_idt_;

   if ('' != $aRecData['atributo_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_atributo_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_atributo_id_])) ? $aLookup[0][$unformatted_value_atributo_id_] : '';
$atributo_id__look = (isset($aLookup[0][$unformatted_value_atributo_id_])) ? $aLookup[0][$unformatted_value_atributo_id_] : '';
?>
<input type="text" id="id_ac_atributo_id_<?php echo $sc_seq_vert; ?>" name="atributo_id_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-atributo_id_ sc-js-input css_atributo_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_atributo_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_atributo_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['un_medida_']) && $this->nmgp_cmp_hidden['un_medida_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="un_medida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->un_medida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_un_medida__line" id="hidden_field_data_un_medida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_un_medida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_un_medida__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_un_medida_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["un_medida_"]) &&  $this->nmgp_cmp_readonly["un_medida_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_'] = array(); 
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_'] = array(); 
    }

   $old_value_articulo_ = $this->articulo_;
   $old_value_atributo_id_ = $this->atributo_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_exi_ = $this->exi_;
   $old_value_cpa_ = $this->cpa_;
   $old_value_cpa_actual_ = $this->cpa_actual_;
   $old_value_id_traslado_ = $this->id_traslado_;
   $old_value_autorizada_ = $this->autorizada_;
   $old_value_idt_ = $this->idt_;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo_ = $this->articulo_;
   $unformatted_value_atributo_id_ = $this->atributo_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_exi_ = $this->exi_;
   $unformatted_value_cpa_ = $this->cpa_;
   $unformatted_value_cpa_actual_ = $this->cpa_actual_;
   $unformatted_value_id_traslado_ = $this->id_traslado_;
   $unformatted_value_autorizada_ = $this->autorizada_;
   $unformatted_value_idt_ = $this->idt_;

   $nm_comando = "(SELECT unidad, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas WHERE id = unidad) as descripcion FROM articulo where idarticulo = $this->articulo_ AND unidad != '')  UNION  (SELECT un_medida, (SELECT CONCAT(descripcion, ' (', nemonico,')') FROM medidas  WHERE id = un_medida) FROM articulo_presenta where arti_id = $this->articulo_ AND un_medida != '')";

   $this->articulo_ = $old_value_articulo_;
   $this->atributo_id_ = $old_value_atributo_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->exi_ = $old_value_exi_;
   $this->cpa_ = $old_value_cpa_;
   $this->cpa_actual_ = $old_value_cpa_actual_;
   $this->id_traslado_ = $old_value_id_traslado_;
   $this->autorizada_ = $old_value_autorizada_;
   $this->idt_ = $old_value_idt_;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['Lookup_un_medida_'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['exi_']) && $this->nmgp_cmp_hidden['exi_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($exi_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_exi__line" id="hidden_field_data_exi_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_exi_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_exi__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="exi_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($exi_); ?>"><span id="id_ajax_label_exi_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($exi_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exi_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exi_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cpa_']) && $this->nmgp_cmp_hidden['cpa_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cpa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cpa__line" id="hidden_field_data_cpa_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cpa_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cpa__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cpa_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cpa_"]) &&  $this->nmgp_cmp_readonly["cpa_"] == "on") { 

 ?>
<input type="hidden" name="cpa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_) . "\">" . $cpa_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cpa_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cpa_<?php echo $sc_seq_vert ?> css_cpa__line" style="<?php echo $sStyleReadLab_cpa_; ?>"><?php echo $this->form_format_readonly("cpa_", $this->form_encode_input($this->cpa_)); ?></span><span id="id_read_off_cpa_<?php echo $sc_seq_vert ?>" class="css_read_off_cpa_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cpa_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cpa__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cpa_<?php echo $sc_seq_vert ?>" type=text name="cpa_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cpa_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cpa_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cpa_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cpa_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cpa_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cpa_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['codibarra_']) && $this->nmgp_cmp_hidden['codibarra_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codibarra_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codibarra_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_codibarra__line" id="hidden_field_data_codibarra_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_codibarra_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_codibarra__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_codibarra_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["codibarra_"]) &&  $this->nmgp_cmp_readonly["codibarra_"] == "on") { 

 ?>
<input type="hidden" name="codibarra_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codibarra_) . "\">" . $codibarra_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_codibarra_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-codibarra_<?php echo $sc_seq_vert ?> css_codibarra__line" style="<?php echo $sStyleReadLab_codibarra_; ?>"><?php echo $this->form_format_readonly("codibarra_", $this->form_encode_input($this->codibarra_)); ?></span><span id="id_read_off_codibarra_<?php echo $sc_seq_vert ?>" class="css_read_off_codibarra_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_codibarra_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_codibarra__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_codibarra_<?php echo $sc_seq_vert ?>" type=text name="codibarra_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($codibarra_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=25"; } ?> maxlength=25 alt="{datatype: 'text', maxLength: 25, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codibarra_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codibarra_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cpa_actual_']) && $this->nmgp_cmp_hidden['cpa_actual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cpa_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_actual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cpa_actual__line" id="hidden_field_data_cpa_actual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cpa_actual_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cpa_actual__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cpa_actual_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cpa_actual_"]) &&  $this->nmgp_cmp_readonly["cpa_actual_"] == "on") { 

 ?>
<input type="hidden" name="cpa_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_actual_) . "\">" . $cpa_actual_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cpa_actual_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cpa_actual_<?php echo $sc_seq_vert ?> css_cpa_actual__line" style="<?php echo $sStyleReadLab_cpa_actual_; ?>"><?php echo $this->form_format_readonly("cpa_actual_", $this->form_encode_input($this->cpa_actual_)); ?></span><span id="id_read_off_cpa_actual_<?php echo $sc_seq_vert ?>" class="css_read_off_cpa_actual_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cpa_actual_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cpa_actual__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cpa_actual_<?php echo $sc_seq_vert ?>" type=text name="cpa_actual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cpa_actual_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cpa_actual_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cpa_actual_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cpa_actual_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cpa_actual_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cpa_actual_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cpa_actual_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_traslado_']) && $this->nmgp_cmp_hidden['id_traslado_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_traslado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_traslado_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_traslado__line" id="hidden_field_data_id_traslado_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_traslado_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_traslado__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_traslado_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_traslado_"]) &&  $this->nmgp_cmp_readonly["id_traslado_"] == "on") { 

 ?>
<input type="hidden" name="id_traslado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_traslado_) . "\">" . $id_traslado_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_traslado_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_traslado_<?php echo $sc_seq_vert ?> css_id_traslado__line" style="<?php echo $sStyleReadLab_id_traslado_; ?>"><?php echo $this->form_format_readonly("id_traslado_", $this->form_encode_input($this->id_traslado_)); ?></span><span id="id_read_off_id_traslado_<?php echo $sc_seq_vert ?>" class="css_read_off_id_traslado_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_traslado_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_traslado__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_id_traslado_<?php echo $sc_seq_vert ?>" type=text name="id_traslado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_traslado_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_traslado_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_traslado_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_traslado_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_traslado_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_traslado_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['autorizada_']) && $this->nmgp_cmp_hidden['autorizada_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="autorizada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($autorizada_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_autorizada__line" id="hidden_field_data_autorizada_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_autorizada_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_autorizada__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_autorizada_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autorizada_"]) &&  $this->nmgp_cmp_readonly["autorizada_"] == "on") { 

 ?>
<input type="hidden" name="autorizada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($autorizada_) . "\">" . $autorizada_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_autorizada_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-autorizada_<?php echo $sc_seq_vert ?> css_autorizada__line" style="<?php echo $sStyleReadLab_autorizada_; ?>"><?php echo $this->form_format_readonly("autorizada_", $this->form_encode_input($this->autorizada_)); ?></span><span id="id_read_off_autorizada_<?php echo $sc_seq_vert ?>" class="css_read_off_autorizada_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_autorizada_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_autorizada__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_autorizada_<?php echo $sc_seq_vert ?>" type=text name="autorizada_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($autorizada_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['autorizada_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['autorizada_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['autorizada_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['autorizada_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autorizada_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autorizada_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idt_']) && $this->nmgp_cmp_hidden['idt_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idt_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_idt__line" id="hidden_field_data_idt_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idt_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idt__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_idt_<?php echo $sc_seq_vert ?>" class="css_idt__line" style="<?php echo $sStyleReadLab_idt_; ?>"><?php echo $this->form_format_readonly("idt_", $this->form_encode_input($this->idt_)); ?></span><span id="id_read_off_idt_<?php echo $sc_seq_vert ?>" class="css_read_off_idt_" style="<?php echo $sStyleReadInp_idt_; ?>"><input type="hidden" id="id_sc_field_idt_<?php echo $sc_seq_vert ?>" name="idt_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_) . "\">"?>
<span id="id_ajax_label_idt_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($idt_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idt_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idt_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_articulo_))
       {
           $this->nmgp_cmp_readonly['articulo_'] = $sCheckRead_articulo_;
       }
       if ('display: none;' == $sStyleHidden_articulo_)
       {
           $this->nmgp_cmp_hidden['articulo_'] = 'off';
       }
       if (isset($sCheckRead_atributo_id_))
       {
           $this->nmgp_cmp_readonly['atributo_id_'] = $sCheckRead_atributo_id_;
       }
       if ('display: none;' == $sStyleHidden_atributo_id_)
       {
           $this->nmgp_cmp_hidden['atributo_id_'] = 'off';
       }
       if (isset($sCheckRead_un_medida_))
       {
           $this->nmgp_cmp_readonly['un_medida_'] = $sCheckRead_un_medida_;
       }
       if ('display: none;' == $sStyleHidden_un_medida_)
       {
           $this->nmgp_cmp_hidden['un_medida_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_))
       {
           $this->nmgp_cmp_readonly['cantidad_'] = $sCheckRead_cantidad_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_)
       {
           $this->nmgp_cmp_hidden['cantidad_'] = 'off';
       }
       if (isset($sCheckRead_exi_))
       {
           $this->nmgp_cmp_readonly['exi_'] = $sCheckRead_exi_;
       }
       if ('display: none;' == $sStyleHidden_exi_)
       {
           $this->nmgp_cmp_hidden['exi_'] = 'off';
       }
       if (isset($sCheckRead_cpa_))
       {
           $this->nmgp_cmp_readonly['cpa_'] = $sCheckRead_cpa_;
       }
       if ('display: none;' == $sStyleHidden_cpa_)
       {
           $this->nmgp_cmp_hidden['cpa_'] = 'off';
       }
       if (isset($sCheckRead_codibarra_))
       {
           $this->nmgp_cmp_readonly['codibarra_'] = $sCheckRead_codibarra_;
       }
       if ('display: none;' == $sStyleHidden_codibarra_)
       {
           $this->nmgp_cmp_hidden['codibarra_'] = 'off';
       }
       if (isset($sCheckRead_cpa_actual_))
       {
           $this->nmgp_cmp_readonly['cpa_actual_'] = $sCheckRead_cpa_actual_;
       }
       if ('display: none;' == $sStyleHidden_cpa_actual_)
       {
           $this->nmgp_cmp_hidden['cpa_actual_'] = 'off';
       }
       if (isset($sCheckRead_id_traslado_))
       {
           $this->nmgp_cmp_readonly['id_traslado_'] = $sCheckRead_id_traslado_;
       }
       if ('display: none;' == $sStyleHidden_id_traslado_)
       {
           $this->nmgp_cmp_hidden['id_traslado_'] = 'off';
       }
       if (isset($sCheckRead_autorizada_))
       {
           $this->nmgp_cmp_readonly['autorizada_'] = $sCheckRead_autorizada_;
       }
       if ('display: none;' == $sStyleHidden_autorizada_)
       {
           $this->nmgp_cmp_hidden['autorizada_'] = 'off';
       }
       if (isset($sCheckRead_idt_))
       {
           $this->nmgp_cmp_readonly['idt_'] = $sCheckRead_idt_;
       }
       if ('display: none;' == $sStyleHidden_idt_)
       {
           $this->nmgp_cmp_hidden['idt_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_trasladosdetalle_2 = $guarda_form_vert_form_trasladosdetalle_2;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8592;)", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8592;)", "sc-unique-btn-2", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + &#8594;)", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + Shift + &#8594;)", "sc-unique-btn-4", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_trasladosdetalle_2");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_trasladosdetalle_2");
 parent.scAjaxDetailHeight("form_trasladosdetalle_2", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_trasladosdetalle_2", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_trasladosdetalle_2", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['sc_modal'])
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
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-1").length && $("#sc_b_ini_b.sc-unique-btn-1").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-2").length && $("#sc_b_ret_b.sc-unique-btn-2").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-3").length && $("#sc_b_avc_b.sc-unique-btn-3").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-4").length && $("#sc_b_fim_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-5").length && $("#sc_b_sai_b.sc-unique-btn-5").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_trasladosdetalle_2']['buttonStatus'] = $this->nmgp_botoes;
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
