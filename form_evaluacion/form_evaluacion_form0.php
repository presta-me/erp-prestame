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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags(""); } else { echo strip_tags(""); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_evaluacion/form_evaluacion_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_evaluacion_sajax_js.php");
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
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
    nm_sumario = nm_sumario.replace("?final?", reg_qtd);
    nm_sumario = nm_sumario.replace("?total?", reg_tot);
    if (reg_qtd < 1) {
        nm_sumario = "";
    }
    if (document.getElementById("sc_b_summary_b")) document.getElementById("sc_b_summary_b").innerHTML = nm_sumario;
}
<?php

include_once('form_evaluacion_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4").each(function() {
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['recarga'];
}
     if ('' != $this->id_curso)
     {
         $this->lookup_id_curso($look_rpc_id_curso);
         $look_rpc_id_curso =  str_replace('<', '&lt;', $look_rpc_id_curso);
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
 include_once("form_evaluacion_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 </script>
<form  name="F1" method="post" 
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['insert_validation']; ?>">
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
<input type="hidden" name="script_case_session" value="<?php  echo $this->form_encode_input(session_id()); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_evaluacion'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_evaluacion'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['empty_filter'] = true;
       }
  }
  else
  {
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['respuesta']))
   {
       $this->nmgp_cmp_hidden['respuesta'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prueba']))
   {
       $this->nmgp_cmp_hidden['prueba'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id_curso']))
    {
        $this->nm_new_label['id_curso'] = "Curso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_curso = $this->id_curso;
   $sStyleHidden_id_curso = '';
   if (isset($this->nmgp_cmp_hidden['id_curso']) && $this->nmgp_cmp_hidden['id_curso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_curso']);
       $sStyleHidden_id_curso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_curso = 'display: none;';
   $sStyleReadInp_id_curso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_curso']) && $this->nmgp_cmp_readonly['id_curso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_curso']);
       $sStyleReadLab_id_curso = '';
       $sStyleReadInp_id_curso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_curso']) && $this->nmgp_cmp_hidden['id_curso'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_curso" value="<?php echo $this->form_encode_input($id_curso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_id_curso_label" id="hidden_field_label_id_curso" style="<?php echo $sStyleHidden_id_curso; ?>"><span id="id_label_id_curso"><?php echo $this->nm_new_label['id_curso']; ?></span></TD>
    <TD class="scFormDataOdd css_id_curso_line" id="hidden_field_data_id_curso" style="<?php echo $sStyleHidden_id_curso; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_curso_line" style="vertical-align: top;padding: 0px"><input type="hidden" name="id_curso" value="<?php echo $this->form_encode_input($id_curso); ?>"><span id="id_ajax_label_id_curso"><?php echo nl2br($id_curso); ?></span>
 <SPAN id="id_lookup_id_curso"><?php echo $look_rpc_id_curso; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_curso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_curso_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipopregunta']))
   {
       $this->nm_new_label['tipopregunta'] = "Tipo de pregunta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipopregunta = $this->tipopregunta;
   $sStyleHidden_tipopregunta = '';
   if (isset($this->nmgp_cmp_hidden['tipopregunta']) && $this->nmgp_cmp_hidden['tipopregunta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipopregunta']);
       $sStyleHidden_tipopregunta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipopregunta = 'display: none;';
   $sStyleReadInp_tipopregunta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipopregunta']) && $this->nmgp_cmp_readonly['tipopregunta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipopregunta']);
       $sStyleReadLab_tipopregunta = '';
       $sStyleReadInp_tipopregunta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipopregunta']) && $this->nmgp_cmp_hidden['tipopregunta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipopregunta" value="<?php echo $this->form_encode_input($this->tipopregunta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_tipopregunta_label" id="hidden_field_label_tipopregunta" style="<?php echo $sStyleHidden_tipopregunta; ?>"><span id="id_label_tipopregunta"><?php echo $this->nm_new_label['tipopregunta']; ?></span></TD>
    <TD class="scFormDataOdd css_tipopregunta_line" id="hidden_field_data_tipopregunta" style="<?php echo $sStyleHidden_tipopregunta; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipopregunta_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipopregunta"]) &&  $this->nmgp_cmp_readonly["tipopregunta"] == "on") { 

$tipopregunta_look = "";
 if ($this->tipopregunta == "1") { $tipopregunta_look .= "Respuesta Unica" ;} 
 if ($this->tipopregunta == "2") { $tipopregunta_look .= "Multiple Respuesta" ;} 
 if ($this->tipopregunta == "3") { $tipopregunta_look .= "Redactar respuesta" ;} 
 if (empty($tipopregunta_look)) { $tipopregunta_look = $this->tipopregunta; }
?>
<input type="hidden" name="tipopregunta" value="<?php echo $this->form_encode_input($tipopregunta) . "\">" . $tipopregunta_look . ""; ?>
<?php } else { ?>
<?php

$tipopregunta_look = "";
 if ($this->tipopregunta == "1") { $tipopregunta_look .= "Respuesta Unica" ;} 
 if ($this->tipopregunta == "2") { $tipopregunta_look .= "Multiple Respuesta" ;} 
 if ($this->tipopregunta == "3") { $tipopregunta_look .= "Redactar respuesta" ;} 
 if (empty($tipopregunta_look)) { $tipopregunta_look = $this->tipopregunta; }
?>
<span id="id_read_on_tipopregunta" class="css_tipopregunta_line"  style="<?php echo $sStyleReadLab_tipopregunta; ?>"><?php echo $this->form_encode_input($tipopregunta_look); ?></span><span id="id_read_off_tipopregunta" style="<?php echo $sStyleReadInp_tipopregunta; ?>">
 <span id="idAjaxSelect_tipopregunta"><select class="sc-js-input scFormObjectOdd css_tipopregunta_obj" style="" id="id_sc_field_tipopregunta" name="tipopregunta" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->tipopregunta == "1") { echo " selected" ;} ?>>Respuesta Unica</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_tipopregunta'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipopregunta == "2") { echo " selected" ;} ?>>Multiple Respuesta</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_tipopregunta'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipopregunta == "3") { echo " selected" ;} ?>>Redactar respuesta</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_tipopregunta'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipopregunta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipopregunta_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pregunta_no']))
    {
        $this->nm_new_label['pregunta_no'] = "Pregunta No";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pregunta_no = $this->pregunta_no;
   $sStyleHidden_pregunta_no = '';
   if (isset($this->nmgp_cmp_hidden['pregunta_no']) && $this->nmgp_cmp_hidden['pregunta_no'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pregunta_no']);
       $sStyleHidden_pregunta_no = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pregunta_no = 'display: none;';
   $sStyleReadInp_pregunta_no = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pregunta_no']) && $this->nmgp_cmp_readonly['pregunta_no'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pregunta_no']);
       $sStyleReadLab_pregunta_no = '';
       $sStyleReadInp_pregunta_no = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pregunta_no']) && $this->nmgp_cmp_hidden['pregunta_no'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pregunta_no" value="<?php echo $this->form_encode_input($pregunta_no) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_pregunta_no_label" id="hidden_field_label_pregunta_no" style="<?php echo $sStyleHidden_pregunta_no; ?>"><span id="id_label_pregunta_no"><?php echo $this->nm_new_label['pregunta_no']; ?></span></TD>
    <TD class="scFormDataOdd css_pregunta_no_line" id="hidden_field_data_pregunta_no" style="<?php echo $sStyleHidden_pregunta_no; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pregunta_no_line" style="vertical-align: top;padding: 0px"><input type="hidden" name="pregunta_no" value="<?php echo $this->form_encode_input($pregunta_no); ?>"><span id="id_ajax_label_pregunta_no"><?php echo nl2br($pregunta_no); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pregunta_no_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pregunta_no_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Pregunta<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['texto']))
    {
        $this->nm_new_label['texto'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $texto = $this->texto;
   $sStyleHidden_texto = '';
   if (isset($this->nmgp_cmp_hidden['texto']) && $this->nmgp_cmp_hidden['texto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['texto']);
       $sStyleHidden_texto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_texto = 'display: none;';
   $sStyleReadInp_texto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['texto']) && $this->nmgp_cmp_readonly['texto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['texto']);
       $sStyleReadLab_texto = '';
       $sStyleReadInp_texto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['texto']) && $this->nmgp_cmp_hidden['texto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="texto" value="<?php echo $this->form_encode_input($texto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_texto_line" id="hidden_field_data_texto" style="<?php echo $sStyleHidden_texto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_texto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_texto_label"><span id="id_label_texto"><?php echo $this->nm_new_label['texto']; ?></span></span><br><input type="hidden" name="texto" value="<?php echo $this->form_encode_input($texto); ?>"><span id="id_ajax_label_texto"><?php echo nl2br($texto); ?></span>

<?php
$texto_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($texto));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_texto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_texto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['respuesta']))
    {
        $this->nm_new_label['respuesta'] = "Respuesta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $respuesta = $this->respuesta;
   if (!isset($this->nmgp_cmp_hidden['respuesta']))
   {
       $this->nmgp_cmp_hidden['respuesta'] = 'off';
   }
   $sStyleHidden_respuesta = '';
   if (isset($this->nmgp_cmp_hidden['respuesta']) && $this->nmgp_cmp_hidden['respuesta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['respuesta']);
       $sStyleHidden_respuesta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_respuesta = 'display: none;';
   $sStyleReadInp_respuesta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['respuesta']) && $this->nmgp_cmp_readonly['respuesta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['respuesta']);
       $sStyleReadLab_respuesta = '';
       $sStyleReadInp_respuesta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['respuesta']) && $this->nmgp_cmp_hidden['respuesta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="respuesta" value="<?php echo $this->form_encode_input($respuesta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_respuesta_line" id="hidden_field_data_respuesta" style="<?php echo $sStyleHidden_respuesta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_respuesta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_respuesta_label"><span id="id_label_respuesta"><?php echo $this->nm_new_label['respuesta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["respuesta"]) &&  $this->nmgp_cmp_readonly["respuesta"] == "on") { 

 ?>
<input type="hidden" name="respuesta" value="<?php echo $this->form_encode_input($respuesta) . "\">" . $respuesta . ""; ?>
<?php } else { ?>
<span id="id_read_on_respuesta" class="sc-ui-readonly-respuesta css_respuesta_line" style="<?php echo $sStyleReadLab_respuesta; ?>"><?php echo $this->form_encode_input($this->respuesta); ?></span><span id="id_read_off_respuesta" style="white-space: nowrap;<?php echo $sStyleReadInp_respuesta; ?>">
 <input class="sc-js-input scFormObjectOdd css_respuesta_obj" style="" id="id_sc_field_respuesta" type=text name="respuesta" value="<?php echo $this->form_encode_input($respuesta) ?>"
 size=20 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_respuesta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_respuesta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_respuesta_dumb = ('' == $sStyleHidden_respuesta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_respuesta_dumb" style="<?php echo $sStyleHidden_respuesta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Respuesta<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['opcion_1']))
    {
        $this->nm_new_label['opcion_1'] = "Opción 1";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opcion_1 = $this->opcion_1;
   $sStyleHidden_opcion_1 = '';
   if (isset($this->nmgp_cmp_hidden['opcion_1']) && $this->nmgp_cmp_hidden['opcion_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opcion_1']);
       $sStyleHidden_opcion_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opcion_1 = 'display: none;';
   $sStyleReadInp_opcion_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opcion_1']) && $this->nmgp_cmp_readonly['opcion_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opcion_1']);
       $sStyleReadLab_opcion_1 = '';
       $sStyleReadInp_opcion_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opcion_1']) && $this->nmgp_cmp_hidden['opcion_1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="opcion_1" value="<?php echo $this->form_encode_input($opcion_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_opcion_1_line" id="hidden_field_data_opcion_1" style="<?php echo $sStyleHidden_opcion_1; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opcion_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opcion_1_label"><span id="id_label_opcion_1"><?php echo $this->nm_new_label['opcion_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opcion_1"]) &&  $this->nmgp_cmp_readonly["opcion_1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_1'][] = $rs->fields[0];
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
   $opcion_1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_1_1))
          {
              foreach ($this->opcion_1_1 as $tmp_opcion_1)
              {
                  if (trim($tmp_opcion_1) === trim($cadaselect[1])) { $opcion_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_1) === trim($cadaselect[1])) { $opcion_1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="opcion_1" value="<?php echo $this->form_encode_input($opcion_1) . "\">" . $opcion_1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_opcion_1();
   $x = 0 ; 
   $opcion_1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_1_1))
          {
              foreach ($this->opcion_1_1 as $tmp_opcion_1)
              {
                  if (trim($tmp_opcion_1) === trim($cadaselect[1])) { $opcion_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_1) === trim($cadaselect[1])) { $opcion_1_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_opcion_1\" class=\"css_opcion_1_line\" style=\"" .  $sStyleReadLab_opcion_1 . "\">" . $this->form_encode_input($opcion_1_look) . "</span><span id=\"id_read_off_opcion_1\" class=\"css_opcion_1_line\" style=\"" . $sStyleReadInp_opcion_1 . "\">";
   echo "<div id=\"idAjaxRadio_opcion_1\" class=\"css_opcion_1_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_opcion_1_line\">\r\n";
          $tempOptionId = "id-opt-opcion_1-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"opcion_1\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-opcion_1 sc-ui-radio-opcion_1\"";
          if (trim($this->opcion_1) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->opcion_1)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "sc_opcion_1_onclick()\">" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opcion_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opcion_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['opcion_2']))
    {
        $this->nm_new_label['opcion_2'] = "Opción 2";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opcion_2 = $this->opcion_2;
   $sStyleHidden_opcion_2 = '';
   if (isset($this->nmgp_cmp_hidden['opcion_2']) && $this->nmgp_cmp_hidden['opcion_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opcion_2']);
       $sStyleHidden_opcion_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opcion_2 = 'display: none;';
   $sStyleReadInp_opcion_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opcion_2']) && $this->nmgp_cmp_readonly['opcion_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opcion_2']);
       $sStyleReadLab_opcion_2 = '';
       $sStyleReadInp_opcion_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opcion_2']) && $this->nmgp_cmp_hidden['opcion_2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="opcion_2" value="<?php echo $this->form_encode_input($opcion_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_opcion_2_line" id="hidden_field_data_opcion_2" style="<?php echo $sStyleHidden_opcion_2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opcion_2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opcion_2_label"><span id="id_label_opcion_2"><?php echo $this->nm_new_label['opcion_2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opcion_2"]) &&  $this->nmgp_cmp_readonly["opcion_2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_2'][] = $rs->fields[0];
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
   $opcion_2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_2_1))
          {
              foreach ($this->opcion_2_1 as $tmp_opcion_2)
              {
                  if (trim($tmp_opcion_2) === trim($cadaselect[1])) { $opcion_2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_2) === trim($cadaselect[1])) { $opcion_2_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="opcion_2" value="<?php echo $this->form_encode_input($opcion_2) . "\">" . $opcion_2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_opcion_2();
   $x = 0 ; 
   $opcion_2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_2_1))
          {
              foreach ($this->opcion_2_1 as $tmp_opcion_2)
              {
                  if (trim($tmp_opcion_2) === trim($cadaselect[1])) { $opcion_2_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_2) === trim($cadaselect[1])) { $opcion_2_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_opcion_2\" class=\"css_opcion_2_line\" style=\"" .  $sStyleReadLab_opcion_2 . "\">" . $this->form_encode_input($opcion_2_look) . "</span><span id=\"id_read_off_opcion_2\" class=\"css_opcion_2_line\" style=\"" . $sStyleReadInp_opcion_2 . "\">";
   echo "<div id=\"idAjaxRadio_opcion_2\" class=\"css_opcion_2_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_opcion_2_line\">\r\n";
          $tempOptionId = "id-opt-opcion_2-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"opcion_2\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-opcion_2 sc-ui-radio-opcion_2\"";
          if (trim($this->opcion_2) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->opcion_2)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "sc_opcion_2_onclick()\">" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opcion_2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opcion_2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['opcion_3']))
    {
        $this->nm_new_label['opcion_3'] = "Opción 3";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opcion_3 = $this->opcion_3;
   $sStyleHidden_opcion_3 = '';
   if (isset($this->nmgp_cmp_hidden['opcion_3']) && $this->nmgp_cmp_hidden['opcion_3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opcion_3']);
       $sStyleHidden_opcion_3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opcion_3 = 'display: none;';
   $sStyleReadInp_opcion_3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opcion_3']) && $this->nmgp_cmp_readonly['opcion_3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opcion_3']);
       $sStyleReadLab_opcion_3 = '';
       $sStyleReadInp_opcion_3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opcion_3']) && $this->nmgp_cmp_hidden['opcion_3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="opcion_3" value="<?php echo $this->form_encode_input($opcion_3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_opcion_3_line" id="hidden_field_data_opcion_3" style="<?php echo $sStyleHidden_opcion_3; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opcion_3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opcion_3_label"><span id="id_label_opcion_3"><?php echo $this->nm_new_label['opcion_3']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opcion_3"]) &&  $this->nmgp_cmp_readonly["opcion_3"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_3'][] = $rs->fields[0];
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
   $opcion_3_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_3_1))
          {
              foreach ($this->opcion_3_1 as $tmp_opcion_3)
              {
                  if (trim($tmp_opcion_3) === trim($cadaselect[1])) { $opcion_3_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_3) === trim($cadaselect[1])) { $opcion_3_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="opcion_3" value="<?php echo $this->form_encode_input($opcion_3) . "\">" . $opcion_3_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_opcion_3();
   $x = 0 ; 
   $opcion_3_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_3_1))
          {
              foreach ($this->opcion_3_1 as $tmp_opcion_3)
              {
                  if (trim($tmp_opcion_3) === trim($cadaselect[1])) { $opcion_3_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_3) === trim($cadaselect[1])) { $opcion_3_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_opcion_3\" class=\"css_opcion_3_line\" style=\"" .  $sStyleReadLab_opcion_3 . "\">" . $this->form_encode_input($opcion_3_look) . "</span><span id=\"id_read_off_opcion_3\" class=\"css_opcion_3_line\" style=\"" . $sStyleReadInp_opcion_3 . "\">";
   echo "<div id=\"idAjaxRadio_opcion_3\" class=\"css_opcion_3_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_opcion_3_line\">\r\n";
          $tempOptionId = "id-opt-opcion_3-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"opcion_3\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-opcion_3 sc-ui-radio-opcion_3\"";
          if (trim($this->opcion_3) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->opcion_3)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "sc_opcion_3_onclick()\">" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opcion_3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opcion_3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['opcion_4']))
    {
        $this->nm_new_label['opcion_4'] = "Opción 4";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $opcion_4 = $this->opcion_4;
   $sStyleHidden_opcion_4 = '';
   if (isset($this->nmgp_cmp_hidden['opcion_4']) && $this->nmgp_cmp_hidden['opcion_4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['opcion_4']);
       $sStyleHidden_opcion_4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_opcion_4 = 'display: none;';
   $sStyleReadInp_opcion_4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['opcion_4']) && $this->nmgp_cmp_readonly['opcion_4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['opcion_4']);
       $sStyleReadLab_opcion_4 = '';
       $sStyleReadInp_opcion_4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['opcion_4']) && $this->nmgp_cmp_hidden['opcion_4'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="opcion_4" value="<?php echo $this->form_encode_input($opcion_4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_opcion_4_line" id="hidden_field_data_opcion_4" style="<?php echo $sStyleHidden_opcion_4; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_opcion_4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_opcion_4_label"><span id="id_label_opcion_4"><?php echo $this->nm_new_label['opcion_4']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["opcion_4"]) &&  $this->nmgp_cmp_readonly["opcion_4"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso  and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_opcion_4'][] = $rs->fields[0];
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
   $opcion_4_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_4_1))
          {
              foreach ($this->opcion_4_1 as $tmp_opcion_4)
              {
                  if (trim($tmp_opcion_4) === trim($cadaselect[1])) { $opcion_4_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_4) === trim($cadaselect[1])) { $opcion_4_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="opcion_4" value="<?php echo $this->form_encode_input($opcion_4) . "\">" . $opcion_4_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_opcion_4();
   $x = 0 ; 
   $opcion_4_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->opcion_4_1))
          {
              foreach ($this->opcion_4_1 as $tmp_opcion_4)
              {
                  if (trim($tmp_opcion_4) === trim($cadaselect[1])) { $opcion_4_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->opcion_4) === trim($cadaselect[1])) { $opcion_4_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_opcion_4\" class=\"css_opcion_4_line\" style=\"" .  $sStyleReadLab_opcion_4 . "\">" . $this->form_encode_input($opcion_4_look) . "</span><span id=\"id_read_off_opcion_4\" class=\"css_opcion_4_line\" style=\"" . $sStyleReadInp_opcion_4 . "\">";
   echo "<div id=\"idAjaxRadio_opcion_4\" class=\"css_opcion_4_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_opcion_4_line\">\r\n";
          $tempOptionId = "id-opt-opcion_4-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"opcion_4\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-opcion_4 sc-ui-radio-opcion_4\"";
          if (trim($this->opcion_4) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->opcion_4)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "sc_opcion_4_onclick()\">" ; 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_opcion_4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_opcion_4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prueba']))
    {
        $this->nm_new_label['prueba'] = "prueba";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prueba = $this->prueba;
   if (!isset($this->nmgp_cmp_hidden['prueba']))
   {
       $this->nmgp_cmp_hidden['prueba'] = 'off';
   }
   $sStyleHidden_prueba = '';
   if (isset($this->nmgp_cmp_hidden['prueba']) && $this->nmgp_cmp_hidden['prueba'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prueba']);
       $sStyleHidden_prueba = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prueba = 'display: none;';
   $sStyleReadInp_prueba = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prueba']) && $this->nmgp_cmp_readonly['prueba'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prueba']);
       $sStyleReadLab_prueba = '';
       $sStyleReadInp_prueba = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prueba']) && $this->nmgp_cmp_hidden['prueba'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prueba" value="<?php echo $this->form_encode_input($prueba) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prueba_line" id="hidden_field_data_prueba" style="<?php echo $sStyleHidden_prueba; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prueba_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prueba_label"><span id="id_label_prueba"><?php echo $this->nm_new_label['prueba']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prueba"]) &&  $this->nmgp_cmp_readonly["prueba"] == "on") { 

 ?>
<input type="hidden" name="prueba" value="<?php echo $this->form_encode_input($prueba) . "\">" . $prueba . ""; ?>
<?php } else { ?>
<span id="id_read_on_prueba" class="sc-ui-readonly-prueba css_prueba_line" style="<?php echo $sStyleReadLab_prueba; ?>"><?php echo $this->form_encode_input($this->prueba); ?></span><span id="id_read_off_prueba" style="white-space: nowrap;<?php echo $sStyleReadInp_prueba; ?>">
 <input class="sc-js-input scFormObjectOdd css_prueba_obj" style="" id="id_sc_field_prueba" type=text name="prueba" value="<?php echo $this->form_encode_input($prueba) ?>"
 size=10 maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prueba_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prueba_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_prueba_dumb = ('' == $sStyleHidden_prueba) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_prueba_dumb" style="<?php echo $sStyleHidden_prueba_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Respuesta<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['check_1']))
   {
       $this->nm_new_label['check_1'] = "Opción 1";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $check_1 = $this->check_1;
   $sStyleHidden_check_1 = '';
   if (isset($this->nmgp_cmp_hidden['check_1']) && $this->nmgp_cmp_hidden['check_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['check_1']);
       $sStyleHidden_check_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_check_1 = 'display: none;';
   $sStyleReadInp_check_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['check_1']) && $this->nmgp_cmp_readonly['check_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['check_1']);
       $sStyleReadLab_check_1 = '';
       $sStyleReadInp_check_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['check_1']) && $this->nmgp_cmp_hidden['check_1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="check_1" value="<?php echo $this->form_encode_input($this->check_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->check_1_1 = explode(";", trim($this->check_1));
  } 
  else
  {
      if (empty($this->check_1))
      {
          $this->check_1_1 = array(); 
      } 
      else
      {
          $this->check_1_1 = $this->check_1; 
          $this->check_1= ""; 
          foreach ($this->check_1_1 as $cada_check_1)
          {
             if (!empty($this->check_1))
             {
                 $this->check_1.= ";"; 
             } 
             $this->check_1.= $cada_check_1; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_check_1_line" id="hidden_field_data_check_1" style="<?php echo $sStyleHidden_check_1; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_check_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_check_1_label"><span id="id_label_check_1"><?php echo $this->nm_new_label['check_1']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["check_1"]) &&  $this->nmgp_cmp_readonly["check_1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_1  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_1";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_1'][] = $rs->fields[0];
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
   $check_1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_1_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_1_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="check_1" value="<?php echo $this->form_encode_input($check_1) . "\">" . $check_1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_check_1();
   $x = 0 ; 
   $check_1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_1_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_1_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_check_1\" class=\"css_check_1_line\" style=\"" .  $sStyleReadLab_check_1 . "\">" . $this->form_encode_input($check_1_look) . "</span><span id=\"id_read_off_check_1\" class=\"css_check_1_line\" style=\"" . $sStyleReadInp_check_1 . "\">";
   echo "<div id=\"idAjaxCheckbox_check_1\" class=\"css_check_1_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd  css_check_1_line\">\r\n";
          $tempOptionId = "id-opt-check_1-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-check_1 sc-ui-checkbox-check_1\" name=\"check_1[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->check_1_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->check_1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_check_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_check_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['check_2']))
   {
       $this->nm_new_label['check_2'] = "Opción 2";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $check_2 = $this->check_2;
   $sStyleHidden_check_2 = '';
   if (isset($this->nmgp_cmp_hidden['check_2']) && $this->nmgp_cmp_hidden['check_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['check_2']);
       $sStyleHidden_check_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_check_2 = 'display: none;';
   $sStyleReadInp_check_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['check_2']) && $this->nmgp_cmp_readonly['check_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['check_2']);
       $sStyleReadLab_check_2 = '';
       $sStyleReadInp_check_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['check_2']) && $this->nmgp_cmp_hidden['check_2'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="check_2" value="<?php echo $this->form_encode_input($this->check_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->check_2_1 = explode(";", trim($this->check_2));
  } 
  else
  {
      if (empty($this->check_2))
      {
          $this->check_2_1 = array(); 
      } 
      else
      {
          $this->check_2_1 = $this->check_2; 
          $this->check_2= ""; 
          foreach ($this->check_2_1 as $cada_check_2)
          {
             if (!empty($this->check_2))
             {
                 $this->check_2.= ";"; 
             } 
             $this->check_2.= $cada_check_2; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_check_2_line" id="hidden_field_data_check_2" style="<?php echo $sStyleHidden_check_2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_check_2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_check_2_label"><span id="id_label_check_2"><?php echo $this->nm_new_label['check_2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["check_2"]) &&  $this->nmgp_cmp_readonly["check_2"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t,opcion_2  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_2";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_2'][] = $rs->fields[0];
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
   $check_2_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_2_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_2_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="check_2" value="<?php echo $this->form_encode_input($check_2) . "\">" . $check_2_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_check_2();
   $x = 0 ; 
   $check_2_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_2_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_2_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_check_2\" class=\"css_check_2_line\" style=\"" .  $sStyleReadLab_check_2 . "\">" . $this->form_encode_input($check_2_look) . "</span><span id=\"id_read_off_check_2\" class=\"css_check_2_line\" style=\"" . $sStyleReadInp_check_2 . "\">";
   echo "<div id=\"idAjaxCheckbox_check_2\" class=\"css_check_2_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd  css_check_2_line\">\r\n";
          $tempOptionId = "id-opt-check_2-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-check_2 sc-ui-checkbox-check_2\" name=\"check_2[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->check_2_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->check_2)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_check_2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_check_2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['check_3']))
   {
       $this->nm_new_label['check_3'] = "Opción 3";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $check_3 = $this->check_3;
   $sStyleHidden_check_3 = '';
   if (isset($this->nmgp_cmp_hidden['check_3']) && $this->nmgp_cmp_hidden['check_3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['check_3']);
       $sStyleHidden_check_3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_check_3 = 'display: none;';
   $sStyleReadInp_check_3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['check_3']) && $this->nmgp_cmp_readonly['check_3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['check_3']);
       $sStyleReadLab_check_3 = '';
       $sStyleReadInp_check_3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['check_3']) && $this->nmgp_cmp_hidden['check_3'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="check_3" value="<?php echo $this->form_encode_input($this->check_3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->check_3_1 = explode(";", trim($this->check_3));
  } 
  else
  {
      if (empty($this->check_3))
      {
          $this->check_3_1 = array(); 
      } 
      else
      {
          $this->check_3_1 = $this->check_3; 
          $this->check_3= ""; 
          foreach ($this->check_3_1 as $cada_check_3)
          {
             if (!empty($this->check_3))
             {
                 $this->check_3.= ";"; 
             } 
             $this->check_3.= $cada_check_3; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_check_3_line" id="hidden_field_data_check_3" style="<?php echo $sStyleHidden_check_3; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_check_3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_check_3_label"><span id="id_label_check_3"><?php echo $this->nm_new_label['check_3']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["check_3"]) &&  $this->nmgp_cmp_readonly["check_3"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_3  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_3";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_3'][] = $rs->fields[0];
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
   $check_3_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_3_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_3_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="check_3" value="<?php echo $this->form_encode_input($check_3) . "\">" . $check_3_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_check_3();
   $x = 0 ; 
   $check_3_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_3_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_3_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_check_3\" class=\"css_check_3_line\" style=\"" .  $sStyleReadLab_check_3 . "\">" . $this->form_encode_input($check_3_look) . "</span><span id=\"id_read_off_check_3\" class=\"css_check_3_line\" style=\"" . $sStyleReadInp_check_3 . "\">";
   echo "<div id=\"idAjaxCheckbox_check_3\" class=\"css_check_3_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd  css_check_3_line\">\r\n";
          $tempOptionId = "id-opt-check_3-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-check_3 sc-ui-checkbox-check_3\" name=\"check_3[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->check_3_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->check_3)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_check_3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_check_3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['check_4']))
   {
       $this->nm_new_label['check_4'] = "Opción 4";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $check_4 = $this->check_4;
   $sStyleHidden_check_4 = '';
   if (isset($this->nmgp_cmp_hidden['check_4']) && $this->nmgp_cmp_hidden['check_4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['check_4']);
       $sStyleHidden_check_4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_check_4 = 'display: none;';
   $sStyleReadInp_check_4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['check_4']) && $this->nmgp_cmp_readonly['check_4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['check_4']);
       $sStyleReadLab_check_4 = '';
       $sStyleReadInp_check_4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['check_4']) && $this->nmgp_cmp_hidden['check_4'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="check_4" value="<?php echo $this->form_encode_input($this->check_4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->check_4_1 = explode(";", trim($this->check_4));
  } 
  else
  {
      if (empty($this->check_4))
      {
          $this->check_4_1 = array(); 
      } 
      else
      {
          $this->check_4_1 = $this->check_4; 
          $this->check_4= ""; 
          foreach ($this->check_4_1 as $cada_check_4)
          {
             if (!empty($this->check_4))
             {
                 $this->check_4.= ";"; 
             } 
             $this->check_4.= $cada_check_4; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_check_4_line" id="hidden_field_data_check_4" style="<?php echo $sStyleHidden_check_4; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_check_4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_check_4_label"><span id="id_label_check_4"><?php echo $this->nm_new_label['check_4']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["check_4"]) &&  $this->nmgp_cmp_readonly["check_4"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4'] = array(); 
}
if ($this->pregunta_no != "" && $this->id_curso != "" && $this->evalnum != "")
{ 
   $this->nm_clear_val("pregunta_no");
   $this->nm_clear_val("id_curso");
   $this->nm_clear_val("evalnum");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4'] = array(); 
    }

   $old_value_id_curso = $this->id_curso;
   $old_value_pregunta_no = $this->pregunta_no;
   $this->nm_tira_formatacao();


   $unformatted_value_id_curso = $this->id_curso;
   $unformatted_value_pregunta_no = $this->pregunta_no;

   $nm_comando = "SELECT id_t, opcion_4  FROM evaluacion  where pregunta_no=$this->pregunta_no and id_curso=$this->id_curso and evalnum = $this->evalnum ORDER BY opcion_4";

   $this->id_curso = $old_value_id_curso;
   $this->pregunta_no = $old_value_pregunta_no;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['Lookup_check_4'][] = $rs->fields[0];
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
   $check_4_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_4_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_4_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="check_4" value="<?php echo $this->form_encode_input($check_4) . "\">" . $check_4_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_check_4();
   $x = 0 ; 
   $check_4_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->check_4_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $check_4_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_check_4\" class=\"css_check_4_line\" style=\"" .  $sStyleReadLab_check_4 . "\">" . $this->form_encode_input($check_4_look) . "</span><span id=\"id_read_off_check_4\" class=\"css_check_4_line\" style=\"" . $sStyleReadInp_check_4 . "\">";
   echo "<div id=\"idAjaxCheckbox_check_4\" class=\"css_check_4_line\" style=\"display: inline-block\">\r\n";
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
          echo "  <td class=\"scFormDataFontOdd  css_check_4_line\">\r\n";
          $tempOptionId = "id-opt-check_4-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-check_4 sc-ui-checkbox-check_4\" name=\"check_4[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->check_4_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->check_4)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_check_4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_check_4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_check_4_dumb = ('' == $sStyleHidden_check_4) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_check_4_dumb" style="<?php echo $sStyleHidden_check_4_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Respuesta<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['resredac']))
    {
        $this->nm_new_label['resredac'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resredac = $this->resredac;
   $sStyleHidden_resredac = '';
   if (isset($this->nmgp_cmp_hidden['resredac']) && $this->nmgp_cmp_hidden['resredac'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resredac']);
       $sStyleHidden_resredac = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resredac = 'display: none;';
   $sStyleReadInp_resredac = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resredac']) && $this->nmgp_cmp_readonly['resredac'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resredac']);
       $sStyleReadLab_resredac = '';
       $sStyleReadInp_resredac = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resredac']) && $this->nmgp_cmp_hidden['resredac'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="resredac" value="<?php echo $this->form_encode_input($resredac) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resredac_line" id="hidden_field_data_resredac" style="<?php echo $sStyleHidden_resredac; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resredac_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resredac_label"><span id="id_label_resredac"><?php echo $this->nm_new_label['resredac']; ?></span></span><br>
<?php
$resredac_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($resredac));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resredac"]) &&  $this->nmgp_cmp_readonly["resredac"] == "on") { 

 ?>
<input type="hidden" name="resredac" value="<?php echo $this->form_encode_input($resredac) . "\">" . $resredac_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_resredac" class="sc-ui-readonly-resredac css_resredac_line" style="<?php echo $sStyleReadLab_resredac; ?>"><?php echo $this->form_encode_input($resredac_val); ?></span><span id="id_read_off_resredac" style="white-space: nowrap;<?php echo $sStyleReadInp_resredac; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_resredac_obj" style="white-space: pre-wrap;" name="resredac" id="id_sc_field_resredac" rows="20" cols="60"
 alt="{datatype: 'text', maxLength: 1200, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $resredac; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resredac_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resredac_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
<?php
  }
?>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['ant'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "ant", "sc_btn_ant()", "sc_btn_ant()", "sc_ant_bot", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['sig'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "sig", "sc_btn_sig()", "sc_btn_sig()", "sc_sig_bot", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['fin'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "fin", "sc_btn_fin()", "sc_btn_fin()", "sc_fin_bot", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_evaluacion");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_evaluacion");
 parent.scAjaxDetailHeight("form_evaluacion", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_evaluacion", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_evaluacion", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_evaluacion']['sc_modal'])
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
</body> 
</html> 
