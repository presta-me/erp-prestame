<?php
class form_etiquetas_form extends form_etiquetas_apl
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

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN"
            "http://www.w3.org/TR/1999/REC-html401-19991224/loose.dtd">

<html<?php echo $_SESSION['scriptcase']['reg_conf']['html_dir'] ?>>
<HEAD>
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - etiquetas"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - etiquetas"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
header("X-XSS-Protection: 0");
?>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/thickbox.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript">
  var sc_pathToTB = '<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/thickbox/';
  var sc_tbLangClose = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_close"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
  var sc_tbLangEsc = "<?php echo html_entity_decode($this->Ini->Nm_lang["lang_tb_esc"], ENT_COMPAT, $_SESSION["scriptcase"]["charset"]) ?>";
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
<?php
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_redir_atualiz'] == 'ok')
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_etiquetas/form_etiquetas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_etiquetas_sajax_js.php");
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
var Nav_binicio_off = "<?php echo $this->arr_buttons['binicio_off']['type']; ?>";
var Nav_bavanca     = "<?php echo $this->arr_buttons['bavanca']['type']; ?>";
var Nav_bavanca_off = "<?php echo $this->arr_buttons['bavanca_off']['type']; ?>";
var Nav_bretorna    = "<?php echo $this->arr_buttons['bretorna']['type']; ?>";
var Nav_bretorna_off = "<?php echo $this->arr_buttons['bretorna_off']['type']; ?>";
var Nav_bfinal      = "<?php echo $this->arr_buttons['bfinal']['type']; ?>";
var Nav_bfinal_off  = "<?php echo $this->arr_buttons['bfinal_off']['type']; ?>";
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
       $("#sc_b_ini_" + str_pos).show();
       $("#sc_b_ini_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_ini_" + str_pos).show();
       $("#gbl_sc_b_ini_off_" + str_pos).hide();
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).show();
       $("#sc_b_ret_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_ret_" + str_pos).show();
       $("#gbl_sc_b_ret_off_" + str_pos).hide();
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
       $("#sc_b_ini_" + str_pos).hide();
       $("#sc_b_ini_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_ini_" + str_pos).hide();
       $("#gbl_sc_b_ini_off_" + str_pos).show();
<?php
    }
    if ($this->nmgp_botoes['back'] == "on")
    {
?>
       $("#sc_b_ret_" + str_pos).hide();
       $("#sc_b_ret_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_ret_" + str_pos).hide();
       $("#gbl_sc_b_ret_off_" + str_pos).show();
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
       $("#sc_b_fim_" + str_pos).show();
       $("#sc_b_fim_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_fim_" + str_pos).show();
       $("#gbl_sc_b_fim_off_" + str_pos).hide();
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).show();
       $("#sc_b_avc_off_" + str_pos).hide().prop("disabled", false);
       $("#gbl_sc_b_avc_" + str_pos).show();
       $("#gbl_sc_b_avc_off_" + str_pos).hide();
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
       $("#sc_b_fim_" + str_pos).hide();
       $("#sc_b_fim_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_fim_" + str_pos).hide();
       $("#gbl_sc_b_fim_off_" + str_pos).show();
<?php
    }
    if ($this->nmgp_botoes['forward'] == "on")
    {
?>
       $("#sc_b_avc_" + str_pos).hide();
       $("#sc_b_avc_off_" + str_pos).prop("disabled", true).show();
       $("#gbl_sc_b_avc_" + str_pos).hide();
       $("#gbl_sc_b_avc_off_" + str_pos).show();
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

include_once('form_etiquetas_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {


  scJQGeneralAdd();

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

</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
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
 include_once("form_etiquetas_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
<script type="text/javascript"> 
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_etiquetas'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_etiquetas'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable">
<tr><?php if ($this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><td style="padding: 0px" rowspan="2"><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top"></td><?php } ?><td class="scFormErrorTitle"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorTitleFont" style="padding: 0px; vertical-align: top; width: 100%"><?php if (!$this->Ini->Error_icon_span && '' != $this->Ini->Err_ico_title) { ?><img src="<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Err_ico_title; ?>" style="border-width: 0px" align="top">&nbsp;<?php } ?><?php echo $this->Ini->Nm_lang['lang_errm_errt'] ?></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
<tr><td class="scFormErrorMessage"><span id="id_error_display_table_text"></span></td></tr>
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
<script type="text/javascript">
var scMsgDefTitle = "<?php echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl']; ?>";
var scMsgDefButton = "Ok";
var scMsgDefClick = "close";
var scMsgDefScInit = "<?php echo $this->Ini->page; ?>";
</script>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - etiquetas"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - etiquetas"; } ?> </span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "nm_atualiza ('alterar');", "nm_atualiza ('alterar');", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['id_arti_']))
   {
       $this->nmgp_cmp_hidden['id_arti_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['subgrupo_']))
   {
       $this->nmgp_cmp_hidden['subgrupo_'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['orden_']))
   {
       $this->nmgp_cmp_hidden['orden_'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>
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
   <?php if (isset($this->nmgp_cmp_hidden['etiquetaf_']) && $this->nmgp_cmp_hidden['etiquetaf_'] == 'off') { $sStyleHidden_etiquetaf_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['etiquetaf_']) || $this->nmgp_cmp_hidden['etiquetaf_'] == 'on') {
      if (!isset($this->nm_new_label['etiquetaf_'])) {
          $this->nm_new_label['etiquetaf_'] = "ID - Etiqueta"; } ?>

    <TD class="scFormLabelOddMult css_etiquetaf__label" id="hidden_field_label_etiquetaf_" style="<?php echo $sStyleHidden_etiquetaf_; ?>" > <?php echo $this->nm_new_label['etiquetaf_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['atributo_']) && $this->nmgp_cmp_hidden['atributo_'] == 'off') { $sStyleHidden_atributo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['atributo_']) || $this->nmgp_cmp_hidden['atributo_'] == 'on') {
      if (!isset($this->nm_new_label['atributo_'])) {
          $this->nm_new_label['atributo_'] = "Atributo"; } ?>

    <TD class="scFormLabelOddMult css_atributo__label" id="hidden_field_label_atributo_" style="<?php echo $sStyleHidden_atributo_; ?>" > <?php echo $this->nm_new_label['atributo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['id_arti_']) && $this->nmgp_cmp_hidden['id_arti_'] == 'off') { $sStyleHidden_id_arti_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['id_arti_']) || $this->nmgp_cmp_hidden['id_arti_'] == 'on') {
      if (!isset($this->nm_new_label['id_arti_'])) {
          $this->nm_new_label['id_arti_'] = "Id Arti"; } ?>

    <TD class="scFormLabelOddMult css_id_arti__label" id="hidden_field_label_id_arti_" style="<?php echo $sStyleHidden_id_arti_; ?>" > <?php echo $this->nm_new_label['id_arti_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['manual_']) && $this->nmgp_cmp_hidden['manual_'] == 'off') { $sStyleHidden_manual_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['manual_']) || $this->nmgp_cmp_hidden['manual_'] == 'on') {
      if (!isset($this->nm_new_label['manual_'])) {
          $this->nm_new_label['manual_'] = "Atributo adicional"; } ?>

    <TD class="scFormLabelOddMult css_manual__label" id="hidden_field_label_manual_" style="<?php echo $sStyleHidden_manual_; ?>" > <?php echo $this->nm_new_label['manual_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['afecta_']) && $this->nmgp_cmp_hidden['afecta_'] == 'off') { $sStyleHidden_afecta_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['afecta_']) || $this->nmgp_cmp_hidden['afecta_'] == 'on') {
      if (!isset($this->nm_new_label['afecta_'])) {
          $this->nm_new_label['afecta_'] = "Incluir nombre"; } ?>

    <TD class="scFormLabelOddMult css_afecta__label" id="hidden_field_label_afecta_" style="<?php echo $sStyleHidden_afecta_; ?>" > <?php echo $this->nm_new_label['afecta_'] ?><br /><input type="checkbox" id="sc-ui-checkbox-afecta_-control" /> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['subgrupo_']) && $this->nmgp_cmp_hidden['subgrupo_'] == 'off') { $sStyleHidden_subgrupo_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['subgrupo_']) || $this->nmgp_cmp_hidden['subgrupo_'] == 'on') {
      if (!isset($this->nm_new_label['subgrupo_'])) {
          $this->nm_new_label['subgrupo_'] = "Subgrupo"; } ?>

    <TD class="scFormLabelOddMult css_subgrupo__label" id="hidden_field_label_subgrupo_" style="<?php echo $sStyleHidden_subgrupo_; ?>" > <?php echo $this->nm_new_label['subgrupo_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['orden_']) && $this->nmgp_cmp_hidden['orden_'] == 'off') { $sStyleHidden_orden_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['orden_']) || $this->nmgp_cmp_hidden['orden_'] == 'on') {
      if (!isset($this->nm_new_label['orden_'])) {
          $this->nm_new_label['orden_'] = "Orden"; } ?>

    <TD class="scFormLabelOddMult css_orden__label" id="hidden_field_label_orden_" style="<?php echo $sStyleHidden_orden_; ?>" > <?php echo $this->nm_new_label['orden_'] ?> </TD>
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
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_etiquetas);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_etiquetas = $this->form_vert_form_etiquetas;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_etiquetas))
   {
       $sc_seq_vert = 0;
   }
   foreach ($this->form_vert_form_etiquetas as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->id_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['id_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['etiquetaf_'] = true;
           $this->nmgp_cmp_readonly['atributo_'] = true;
           $this->nmgp_cmp_readonly['id_arti_'] = true;
           $this->nmgp_cmp_readonly['manual_'] = true;
           $this->nmgp_cmp_readonly['afecta_'] = true;
           $this->nmgp_cmp_readonly['subgrupo_'] = true;
           $this->nmgp_cmp_readonly['orden_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['etiquetaf_']) || $this->nmgp_cmp_readonly['etiquetaf_'] != "on") {$this->nmgp_cmp_readonly['etiquetaf_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['atributo_']) || $this->nmgp_cmp_readonly['atributo_'] != "on") {$this->nmgp_cmp_readonly['atributo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_arti_']) || $this->nmgp_cmp_readonly['id_arti_'] != "on") {$this->nmgp_cmp_readonly['id_arti_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['manual_']) || $this->nmgp_cmp_readonly['manual_'] != "on") {$this->nmgp_cmp_readonly['manual_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['afecta_']) || $this->nmgp_cmp_readonly['afecta_'] != "on") {$this->nmgp_cmp_readonly['afecta_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['subgrupo_']) || $this->nmgp_cmp_readonly['subgrupo_'] != "on") {$this->nmgp_cmp_readonly['subgrupo_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['orden_']) || $this->nmgp_cmp_readonly['orden_'] != "on") {$this->nmgp_cmp_readonly['orden_'] = false;}
       }
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
        $this->etiquetaf_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['etiquetaf_']; 
       $etiquetaf_ = $this->etiquetaf_; 
       $sStyleHidden_etiquetaf_ = '';
       if (isset($sCheckRead_etiquetaf_))
       {
           unset($sCheckRead_etiquetaf_);
       }
       if (isset($this->nmgp_cmp_readonly['etiquetaf_']))
       {
           $sCheckRead_etiquetaf_ = $this->nmgp_cmp_readonly['etiquetaf_'];
       }
       if (isset($this->nmgp_cmp_hidden['etiquetaf_']) && $this->nmgp_cmp_hidden['etiquetaf_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['etiquetaf_']);
           $sStyleHidden_etiquetaf_ = 'display: none;';
       }
       $bTestReadOnly_etiquetaf_ = true;
       $sStyleReadLab_etiquetaf_ = 'display: none;';
       $sStyleReadInp_etiquetaf_ = '';
       if (isset($this->nmgp_cmp_readonly['etiquetaf_']) && $this->nmgp_cmp_readonly['etiquetaf_'] == 'on')
       {
           $bTestReadOnly_etiquetaf_ = false;
           unset($this->nmgp_cmp_readonly['etiquetaf_']);
           $sStyleReadLab_etiquetaf_ = '';
           $sStyleReadInp_etiquetaf_ = 'display: none;';
       }
       $this->atributo_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['atributo_']; 
       $atributo_ = $this->atributo_; 
       $sStyleHidden_atributo_ = '';
       if (isset($sCheckRead_atributo_))
       {
           unset($sCheckRead_atributo_);
       }
       if (isset($this->nmgp_cmp_readonly['atributo_']))
       {
           $sCheckRead_atributo_ = $this->nmgp_cmp_readonly['atributo_'];
       }
       if (isset($this->nmgp_cmp_hidden['atributo_']) && $this->nmgp_cmp_hidden['atributo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['atributo_']);
           $sStyleHidden_atributo_ = 'display: none;';
       }
       $bTestReadOnly_atributo_ = true;
       $sStyleReadLab_atributo_ = 'display: none;';
       $sStyleReadInp_atributo_ = '';
       if (isset($this->nmgp_cmp_readonly['atributo_']) && $this->nmgp_cmp_readonly['atributo_'] == 'on')
       {
           $bTestReadOnly_atributo_ = false;
           unset($this->nmgp_cmp_readonly['atributo_']);
           $sStyleReadLab_atributo_ = '';
           $sStyleReadInp_atributo_ = 'display: none;';
       }
       $this->id_arti_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['id_arti_']; 
       $id_arti_ = $this->id_arti_; 
       if (!isset($this->nmgp_cmp_hidden['id_arti_']))
       {
           $this->nmgp_cmp_hidden['id_arti_'] = 'off';
       }
       $sStyleHidden_id_arti_ = '';
       if (isset($sCheckRead_id_arti_))
       {
           unset($sCheckRead_id_arti_);
       }
       if (isset($this->nmgp_cmp_readonly['id_arti_']))
       {
           $sCheckRead_id_arti_ = $this->nmgp_cmp_readonly['id_arti_'];
       }
       if (isset($this->nmgp_cmp_hidden['id_arti_']) && $this->nmgp_cmp_hidden['id_arti_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['id_arti_']);
           $sStyleHidden_id_arti_ = 'display: none;';
       }
       $bTestReadOnly_id_arti_ = true;
       $sStyleReadLab_id_arti_ = 'display: none;';
       $sStyleReadInp_id_arti_ = '';
       if (isset($this->nmgp_cmp_readonly['id_arti_']) && $this->nmgp_cmp_readonly['id_arti_'] == 'on')
       {
           $bTestReadOnly_id_arti_ = false;
           unset($this->nmgp_cmp_readonly['id_arti_']);
           $sStyleReadLab_id_arti_ = '';
           $sStyleReadInp_id_arti_ = 'display: none;';
       }
       $this->manual_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['manual_']; 
       $manual_ = $this->manual_; 
       $sStyleHidden_manual_ = '';
       if (isset($sCheckRead_manual_))
       {
           unset($sCheckRead_manual_);
       }
       if (isset($this->nmgp_cmp_readonly['manual_']))
       {
           $sCheckRead_manual_ = $this->nmgp_cmp_readonly['manual_'];
       }
       if (isset($this->nmgp_cmp_hidden['manual_']) && $this->nmgp_cmp_hidden['manual_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['manual_']);
           $sStyleHidden_manual_ = 'display: none;';
       }
       $bTestReadOnly_manual_ = true;
       $sStyleReadLab_manual_ = 'display: none;';
       $sStyleReadInp_manual_ = '';
       if (isset($this->nmgp_cmp_readonly['manual_']) && $this->nmgp_cmp_readonly['manual_'] == 'on')
       {
           $bTestReadOnly_manual_ = false;
           unset($this->nmgp_cmp_readonly['manual_']);
           $sStyleReadLab_manual_ = '';
           $sStyleReadInp_manual_ = 'display: none;';
       }
       $this->afecta_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['afecta_']; 
       $afecta_ = $this->afecta_; 
       $sStyleHidden_afecta_ = '';
       if (isset($sCheckRead_afecta_))
       {
           unset($sCheckRead_afecta_);
       }
       if (isset($this->nmgp_cmp_readonly['afecta_']))
       {
           $sCheckRead_afecta_ = $this->nmgp_cmp_readonly['afecta_'];
       }
       if (isset($this->nmgp_cmp_hidden['afecta_']) && $this->nmgp_cmp_hidden['afecta_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['afecta_']);
           $sStyleHidden_afecta_ = 'display: none;';
       }
       $bTestReadOnly_afecta_ = true;
       $sStyleReadLab_afecta_ = 'display: none;';
       $sStyleReadInp_afecta_ = '';
       if (isset($this->nmgp_cmp_readonly['afecta_']) && $this->nmgp_cmp_readonly['afecta_'] == 'on')
       {
           $bTestReadOnly_afecta_ = false;
           unset($this->nmgp_cmp_readonly['afecta_']);
           $sStyleReadLab_afecta_ = '';
           $sStyleReadInp_afecta_ = 'display: none;';
       }
       $this->subgrupo_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['subgrupo_']; 
       $subgrupo_ = $this->subgrupo_; 
       if (!isset($this->nmgp_cmp_hidden['subgrupo_']))
       {
           $this->nmgp_cmp_hidden['subgrupo_'] = 'off';
       }
       $sStyleHidden_subgrupo_ = '';
       if (isset($sCheckRead_subgrupo_))
       {
           unset($sCheckRead_subgrupo_);
       }
       if (isset($this->nmgp_cmp_readonly['subgrupo_']))
       {
           $sCheckRead_subgrupo_ = $this->nmgp_cmp_readonly['subgrupo_'];
       }
       if (isset($this->nmgp_cmp_hidden['subgrupo_']) && $this->nmgp_cmp_hidden['subgrupo_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['subgrupo_']);
           $sStyleHidden_subgrupo_ = 'display: none;';
       }
       $bTestReadOnly_subgrupo_ = true;
       $sStyleReadLab_subgrupo_ = 'display: none;';
       $sStyleReadInp_subgrupo_ = '';
       if (isset($this->nmgp_cmp_readonly['subgrupo_']) && $this->nmgp_cmp_readonly['subgrupo_'] == 'on')
       {
           $bTestReadOnly_subgrupo_ = false;
           unset($this->nmgp_cmp_readonly['subgrupo_']);
           $sStyleReadLab_subgrupo_ = '';
           $sStyleReadInp_subgrupo_ = 'display: none;';
       }
       $this->orden_ = $this->form_vert_form_etiquetas[$sc_seq_vert]['orden_']; 
       $orden_ = $this->orden_; 
       if (!isset($this->nmgp_cmp_hidden['orden_']))
       {
           $this->nmgp_cmp_hidden['orden_'] = 'off';
       }
       $sStyleHidden_orden_ = '';
       if (isset($sCheckRead_orden_))
       {
           unset($sCheckRead_orden_);
       }
       if (isset($this->nmgp_cmp_readonly['orden_']))
       {
           $sCheckRead_orden_ = $this->nmgp_cmp_readonly['orden_'];
       }
       if (isset($this->nmgp_cmp_hidden['orden_']) && $this->nmgp_cmp_hidden['orden_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['orden_']);
           $sStyleHidden_orden_ = 'display: none;';
       }
       $bTestReadOnly_orden_ = true;
       $sStyleReadLab_orden_ = 'display: none;';
       $sStyleReadInp_orden_ = '';
       if (isset($this->nmgp_cmp_readonly['orden_']) && $this->nmgp_cmp_readonly['orden_'] == 'on')
       {
           $bTestReadOnly_orden_ = false;
           unset($this->nmgp_cmp_readonly['orden_']);
           $sStyleReadLab_orden_ = '';
           $sStyleReadInp_orden_ = 'display: none;';
       }

       $this->lookup_etiquetaf_($look_rpc_etiquetaf_);
       $look_rpc_etiquetaf_ =  str_replace('<', '&lt;', $look_rpc_etiquetaf_);
       $nm_cor_fun_vert = ($nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>" > <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && ($this->nmgp_botoes['delete'] == "on" || $this->nmgp_botoes['update'] == "on")) {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_etiquetas_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_etiquetas_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_etiquetas_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_etiquetas_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_etiquetas_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_etiquetas_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['etiquetaf_']) && $this->nmgp_cmp_hidden['etiquetaf_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="etiquetaf_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($etiquetaf_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_etiquetaf__line" id="hidden_field_data_etiquetaf_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_etiquetaf_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_etiquetaf__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="etiquetaf_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($etiquetaf_); ?>"><span id="id_ajax_label_etiquetaf_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($etiquetaf_); ?></span>
 <SPAN id="id_lookup_etiquetaf_<?php echo $sc_seq_vert ?>"><?php echo $look_rpc_etiquetaf_; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_etiquetaf_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_etiquetaf_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['atributo_']) && $this->nmgp_cmp_hidden['atributo_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="atributo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->atributo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_atributo__line" id="hidden_field_data_atributo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_atributo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_atributo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_atributo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["atributo_"]) &&  $this->nmgp_cmp_readonly["atributo_"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'] = array(); 
}
if ($this->etiquetaf_ != "")
{ 
   $this->nm_clear_val("etiquetaf_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'] = array(); 
    }

   $old_value_id_arti_ = $this->id_arti_;
   $old_value_subgrupo_ = $this->subgrupo_;
   $old_value_orden_ = $this->orden_;
   $this->nm_tira_formatacao();


   $unformatted_value_id_arti_ = $this->id_arti_;
   $unformatted_value_subgrupo_ = $this->subgrupo_;
   $unformatted_value_orden_ = $this->orden_;

   $nm_comando = "SELECT id_atributo, descripcion  FROM atributos_etiquetas where id_etiqueta='$this->etiquetaf_' ORDER BY descripcion";

   $this->id_arti_ = $old_value_id_arti_;
   $this->subgrupo_ = $old_value_subgrupo_;
   $this->orden_ = $old_value_orden_;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'][] = $rs->fields[0];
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
   $atributo__look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->atributo__1))
          {
              foreach ($this->atributo__1 as $tmp_atributo_)
              {
                  if (trim($tmp_atributo_) === trim($cadaselect[1])) { $atributo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->atributo_) === trim($cadaselect[1])) { $atributo__look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="atributo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($atributo_) . "\">" . $atributo__look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_atributo_();
   $x = 0 ; 
   $atributo__look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->atributo__1))
          {
              foreach ($this->atributo__1 as $tmp_atributo_)
              {
                  if (trim($tmp_atributo_) === trim($cadaselect[1])) { $atributo__look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->atributo_) === trim($cadaselect[1])) { $atributo__look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($atributo__look))
          {
              $atributo__look = $this->atributo_;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_atributo_" . $sc_seq_vert . "\" class=\"css_atributo__line\" style=\"" .  $sStyleReadLab_atributo_ . "\">" . $this->form_encode_input($atributo__look) . "</span><span id=\"id_read_off_atributo_" . $sc_seq_vert . "\" style=\"" . $sStyleReadInp_atributo_ . "\">";
   echo " <span id=\"idAjaxSelect_atributo_" .  $sc_seq_vert . "\"><select class=\"sc-js-input scFormObjectOddMult css_atributo__obj\" style=\"\" id=\"id_sc_field_atributo_" . $sc_seq_vert . "\" name=\"atributo_" . $sc_seq_vert . "\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_atributo_'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->atributo_) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->atributo_)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">$cadaselect[0] </option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_atributo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_atributo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_arti_']) && $this->nmgp_cmp_hidden['id_arti_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_arti_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_arti_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_id_arti__line" id="hidden_field_data_id_arti_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_arti_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id_arti__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_id_arti_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_arti_"]) &&  $this->nmgp_cmp_readonly["id_arti_"] == "on") { 

 ?>
<input type="hidden" name="id_arti_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_arti_) . "\">" . $id_arti_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_id_arti_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-id_arti_<?php echo $sc_seq_vert ?> css_id_arti__line" style="<?php echo $sStyleReadLab_id_arti_; ?>"><?php echo $this->form_encode_input($this->id_arti_); ?></span><span id="id_read_off_id_arti_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_arti_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_id_arti__obj" style="" id="id_sc_field_id_arti_<?php echo $sc_seq_vert ?>" type=text name="id_arti_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_arti_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_arti_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_arti_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_arti_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_arti_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['manual_']) && $this->nmgp_cmp_hidden['manual_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="manual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($manual_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_manual__line" id="hidden_field_data_manual_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_manual_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_manual__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_manual_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["manual_"]) &&  $this->nmgp_cmp_readonly["manual_"] == "on") { 

 ?>
<input type="hidden" name="manual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($manual_) . "\">" . $manual_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_manual_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-manual_<?php echo $sc_seq_vert ?> css_manual__line" style="<?php echo $sStyleReadLab_manual_; ?>"><?php echo $this->form_encode_input($this->manual_); ?></span><span id="id_read_off_manual_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_manual_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_manual__obj" style="" id="id_sc_field_manual_<?php echo $sc_seq_vert ?>" type=text name="manual_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($manual_) ?>"
 size=50 maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_manual_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_manual_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['afecta_']) && $this->nmgp_cmp_hidden['afecta_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="afecta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->afecta_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->afecta__1 = explode(";", trim($this->afecta_));
  } 
  else
  {
      if (empty($this->afecta_))
      {
          $this->afecta__1= array(); 
          $this->afecta_= "";
      } 
      else
      {
          $this->afecta__1= $this->afecta_; 
          $this->afecta_= ""; 
          foreach ($this->afecta__1 as $cada_afecta_)
          {
             if (!empty($afecta_))
             {
                 $this->afecta_.= ";"; 
             } 
             $this->afecta_.= $cada_afecta_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_afecta__line" id="hidden_field_data_afecta_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_afecta_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_afecta__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_afecta_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["afecta_"]) &&  $this->nmgp_cmp_readonly["afecta_"] == "on") { 

$afecta__look = "";
 if ($this->afecta_ == "1") { $afecta__look .= "SI" ;} 
 if (empty($afecta__look)) { $afecta__look = $this->afecta_; }
?>
<input type="hidden" name="afecta_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($afecta_) . "\">" . $afecta__look . ""; ?>
<?php } else { ?>

<?php

$afecta__look = "";
 if ($this->afecta_ == "1") { $afecta__look .= "SI" ;} 
 if (empty($afecta__look)) { $afecta__look = $this->afecta_; }
?>
<span id="id_read_on_afecta_<?php echo $sc_seq_vert ; ?>" class="css_afecta__line" style="<?php echo $sStyleReadLab_afecta_; ?>"><?php echo $this->form_encode_input($afecta__look); ?></span><span id="id_read_off_afecta_<?php echo $sc_seq_vert ; ?>" class="css_afecta__line" style="<?php echo $sStyleReadInp_afecta_; ?>"><?php echo "<div id=\"idAjaxCheckbox_afecta_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_afecta__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_afecta__line"><?php $tempOptionId = "id-opt-afecta_" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-afecta_ sc-ui-checkbox-afecta_<?php echo $sc_seq_vert ?>" name="afecta_<?php echo $sc_seq_vert ?>[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['Lookup_afecta_'][] = '1'; ?>
<?php  if (in_array("1", $this->afecta__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_afecta_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_afecta_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['subgrupo_']) && $this->nmgp_cmp_hidden['subgrupo_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subgrupo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subgrupo_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_subgrupo__line" id="hidden_field_data_subgrupo_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_subgrupo_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_subgrupo__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_subgrupo_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subgrupo_"]) &&  $this->nmgp_cmp_readonly["subgrupo_"] == "on") { 

 ?>
<input type="hidden" name="subgrupo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subgrupo_) . "\">" . $subgrupo_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_subgrupo_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-subgrupo_<?php echo $sc_seq_vert ?> css_subgrupo__line" style="<?php echo $sStyleReadLab_subgrupo_; ?>"><?php echo $this->form_encode_input($this->subgrupo_); ?></span><span id="id_read_off_subgrupo_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_subgrupo_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_subgrupo__obj" style="" id="id_sc_field_subgrupo_<?php echo $sc_seq_vert ?>" type=text name="subgrupo_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subgrupo_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['subgrupo_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['subgrupo_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subgrupo_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subgrupo_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['orden_']) && $this->nmgp_cmp_hidden['orden_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="orden_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_orden__line" id="hidden_field_data_orden_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_orden_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_orden__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_orden_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["orden_"]) &&  $this->nmgp_cmp_readonly["orden_"] == "on") { 

 ?>
<input type="hidden" name="orden_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_) . "\">" . $orden_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_orden_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-orden_<?php echo $sc_seq_vert ?> css_orden__line" style="<?php echo $sStyleReadLab_orden_; ?>"><?php echo $this->form_encode_input($this->orden_); ?></span><span id="id_read_off_orden_<?php echo $sc_seq_vert ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_orden_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_orden__obj" style="" id="id_sc_field_orden_<?php echo $sc_seq_vert ?>" type=text name="orden_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_) ?>"
 size=11 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['orden_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['orden_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_orden_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_orden_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_etiquetaf_))
       {
           $this->nmgp_cmp_readonly['etiquetaf_'] = $sCheckRead_etiquetaf_;
       }
       if ('display: none;' == $sStyleHidden_etiquetaf_)
       {
           $this->nmgp_cmp_hidden['etiquetaf_'] = 'off';
       }
       if (isset($sCheckRead_atributo_))
       {
           $this->nmgp_cmp_readonly['atributo_'] = $sCheckRead_atributo_;
       }
       if ('display: none;' == $sStyleHidden_atributo_)
       {
           $this->nmgp_cmp_hidden['atributo_'] = 'off';
       }
       if (isset($sCheckRead_id_arti_))
       {
           $this->nmgp_cmp_readonly['id_arti_'] = $sCheckRead_id_arti_;
       }
       if ('display: none;' == $sStyleHidden_id_arti_)
       {
           $this->nmgp_cmp_hidden['id_arti_'] = 'off';
       }
       if (isset($sCheckRead_manual_))
       {
           $this->nmgp_cmp_readonly['manual_'] = $sCheckRead_manual_;
       }
       if ('display: none;' == $sStyleHidden_manual_)
       {
           $this->nmgp_cmp_hidden['manual_'] = 'off';
       }
       if (isset($sCheckRead_afecta_))
       {
           $this->nmgp_cmp_readonly['afecta_'] = $sCheckRead_afecta_;
       }
       if ('display: none;' == $sStyleHidden_afecta_)
       {
           $this->nmgp_cmp_hidden['afecta_'] = 'off';
       }
       if (isset($sCheckRead_subgrupo_))
       {
           $this->nmgp_cmp_readonly['subgrupo_'] = $sCheckRead_subgrupo_;
       }
       if ('display: none;' == $sStyleHidden_subgrupo_)
       {
           $this->nmgp_cmp_hidden['subgrupo_'] = 'off';
       }
       if (isset($sCheckRead_orden_))
       {
           $this->nmgp_cmp_readonly['orden_'] = $sCheckRead_orden_;
       }
       if ('display: none;' == $sStyleHidden_orden_)
       {
           $this->nmgp_cmp_hidden['orden_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_etiquetas = $guarda_form_vert_form_etiquetas;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio_off", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna_off", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca_off", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal_off", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_etiquetas");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_etiquetas");
 parent.scAjaxDetailHeight("form_etiquetas", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_etiquetas", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_etiquetas", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
?>
<script type="text/javascript">
_scAjaxShowMessage(scMsgDefTitle, "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", false, sc_ajaxMsgTime, false, "Ok", 0, 0, 0, 0, "", "", "", false, true);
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
<script>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_etiquetas']['sc_modal'])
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
</body> 
</html> 
<?php 
 } 
} 
?> 
