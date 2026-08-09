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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . ""); } ?></TITLE>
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>gs_control_consulta/gs_control_consulta_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("gs_control_consulta_sajax_js.php");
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

 function BORRA_CONSULTA(ruta_borrar) {
  {	
  	Swal.fire({
  		title: 'Está seguro de borrar la consulta?',
  		text: 'Todos los datos seran borrados permanentemente',
  		icon: 'warning',
  		showCancelButton: true,
  		confirmButtonColor: '#3085d6',
  		cancelButtonColor: '#d33',
  		confirmButtonText: 'Borrar'
  	}).then((result) => {
  		if (result.value){
  			window.self.location.href = ruta_borrar;				
  		}
  	}
  		   )
  }
  
 } // BORRA_CONSULTA

 function CERRAR_RETORNAR(msj) {
  {
  	Swal.fire({
  		icon: 'error',
  		title: 'No puede cerrar la consulta!',
  		html: msj,
  		footer: 'Por favor complete la información'
  	})
  }
 } // CERRAR_RETORNAR

 function CERRAR_SALIR(ruta_salida) {
  {
  console.log(ruta_salida);
  Swal.fire({
    title: 'Está seguro de cerrar la consulta?',
    html: 'Por favor verifique:<br><ul style="text-align: left"><li>Diagnósticos</li><li>Órdenes</li><li>Lateralidad</li><li>Fechas</li></ul>Una vez cerrada no podrá hacer modificaciones',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#3085d6',
    cancelButtonColor: '#d33',
    confirmButtonText: 'Cerrar Consulta',
    cancelButtonText: 'Cancelar'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href= ruta_salida;
    }
  })	
  }
  
 } // CERRAR_SALIR

 function DESHABILITA_BTN(nombre_btn) {
  var button = document.getElementById('nombre_btn');
  button.disabled = true;
 } // DESHABILITA_BTN

 function MUESTRA_HISTORIA(enlace) {
  {
  var iframe = document.getElementById('frame_historia');
  iframe.src = enlace;
  $('#modal_historia').modal('show');
  }
  
 } // MUESTRA_HISTORIA

 function MUESTRA_INFO(enlace) {
  {
  var iframe = document.getElementById('frame_gs_form_consulta_info');
  iframe.src = enlace;
  $('#modal_gs_form_consulta_info').modal('show');
  }
  
 } // MUESTRA_INFO

 function MUESTRA_MOD(enlace, app_name) {
  {
  var iframe = document.getElementById('frame_' + app_name);
  iframe.src = enlace;
  $('#modal_' + app_name).modal('show');
  }
  
 } // MUESTRA_MOD

 function MUESTRA_MODAL(frame, enlace) {
  {
  var iframe = document.getElementById(frame);
  iframe.src = enlace;
  $('#modal_paciente').modal('show');
  }
  
 } // MUESTRA_MODAL

 function MUESTRA_ORDENES(enlace) {
  {
  var iframe = document.getElementById('frame_ordenes');
  iframe.src = enlace;
  $('#modal_ordenes').modal('show');
  }
  
 } // MUESTRA_ORDENES

 function REFRESH_FRAME(nombre_frame) {
  document.getElementById(nombre_frame).contentDocument.location.reload(true);
 } // REFRESH_FRAME
<?php

include_once('gs_control_consulta_jquery.php');

?>

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("gs_control_consulta_js0.php");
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
               action="./" 
               target="_self">
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_idioma_novo" value="">
<input type="hidden" name="nmgp_schema_f" value="">
<input type="hidden" name="nmgp_url_saida" value="<?php echo $this->form_encode_input($nmgp_url_saida); ?>">
<input type="hidden" name="bok" value="OK">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="nmgp_ancora" value="">
<input type="hidden" name="nmgp_num_form" value="<?php  echo $this->form_encode_input($nmgp_num_form); ?>">
<input type="hidden" name="nmgp_parms" value="">
<input type="hidden" name="script_case_init" value="<?php  echo $this->form_encode_input($this->Ini->sc_page); ?>">
<input type="hidden" name="NM_cancel_return_new" value="<?php echo $this->NM_cancel_return_new ?>">
<input type="hidden" name="csrf_token" value="<?php echo $this->scCsrfGetToken() ?>" />
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['gs_control_consulta'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['gs_control_consulta'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
?>
<div style="display: none; position: absolute; z-index: 1000" id="id_error_display_table_frame">
<table class="scFormErrorTable scFormToastTable">
<tr><td class="scFormErrorMessage scFormToastMessage"><table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormErrorMessageFont" style="padding: 0px; vertical-align: top; width: 100%"><span id="id_error_display_table_text"></span></td><td style="padding: 0px; vertical-align: top"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideErrorDisplay('table')", "scAjaxHideErrorDisplay('table')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</td></tr></table></td></tr>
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
<tr><td>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
    $NM_btn = false;
?>

<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['paciente_name'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "paciente_name", "scBtnFn_paciente_name()", "scBtnFn_paciente_name()", "sc_paciente_name_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
            </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 

<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['Informacion'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "informacion", "scBtnFn_Informacion()", "scBtnFn_Informacion()", "sc_Informacion_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['notas'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "notas", "scBtnFn_notas()", "scBtnFn_notas()", "sc_notas_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['archivos'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "archivos", "scBtnFn_archivos()", "scBtnFn_archivos()", "sc_archivos_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['abre_consulta'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "abre_consulta", "scBtnFn_abre_consulta()", "scBtnFn_abre_consulta()", "sc_abre_consulta_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['paciente'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "paciente", "scBtnFn_paciente()", "scBtnFn_paciente()", "sc_paciente_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['examenes'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "examenes", "scBtnFn_examenes()", "scBtnFn_examenes()", "sc_examenes_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['resumen'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "resumen", "scBtnFn_resumen()", "scBtnFn_resumen()", "sc_resumen_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['ver_historia'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "ver_historia", "scBtnFn_ver_historia()", "scBtnFn_ver_historia()", "sc_ver_historia_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['audio'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "audio", "scBtnFn_audio()", "scBtnFn_audio()", "sc_audio_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['opto'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "opto", "scBtnFn_opto()", "scBtnFn_opto()", "sc_opto_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['espiro'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "espiro", "scBtnFn_espiro()", "scBtnFn_espiro()", "sc_espiro_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
            </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 

<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['ordenes'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "ordenes", "scBtnFn_ordenes()", "scBtnFn_ordenes()", "sc_ordenes_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['historia'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "historia", "scBtnFn_historia()", "scBtnFn_historia()", "sc_historia_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
       
<?php
           if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['certificados'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "certificados", "scBtnFn_certificados()", "scBtnFn_certificados()", "sc_certificados_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?>
          </td></tr> 
   </table> 
   </td></tr></table> 
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
</td></tr> 
<tr><td>
<?php
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="40%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tabla_info']))
    {
        $this->nm_new_label['tabla_info'] = "tabla_info";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tabla_info = $this->tabla_info;
   $sStyleHidden_tabla_info = '';
   if (isset($this->nmgp_cmp_hidden['tabla_info']) && $this->nmgp_cmp_hidden['tabla_info'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tabla_info']);
       $sStyleHidden_tabla_info = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tabla_info = 'display: none;';
   $sStyleReadInp_tabla_info = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tabla_info']) && $this->nmgp_cmp_readonly['tabla_info'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tabla_info']);
       $sStyleReadLab_tabla_info = '';
       $sStyleReadInp_tabla_info = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tabla_info']) && $this->nmgp_cmp_hidden['tabla_info'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tabla_info" value="<?php echo $this->form_encode_input($tabla_info) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tabla_info_line" id="hidden_field_data_tabla_info" style="<?php echo $sStyleHidden_tabla_info; ?>"> <span id="id_ajax_label_tabla_info"><?php echo $tabla_info?></span>
<input type="hidden" name="tabla_info" value="<?php echo $this->form_encode_input($tabla_info); ?>">
 </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="20%" height="">
   <a name="bloco_1"></a>
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['btn_paciente']))
    {
        $this->nm_new_label['btn_paciente'] = "btn_paciente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_paciente = $this->btn_paciente;
   $sStyleHidden_btn_paciente = '';
   if (isset($this->nmgp_cmp_hidden['btn_paciente']) && $this->nmgp_cmp_hidden['btn_paciente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_paciente']);
       $sStyleHidden_btn_paciente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_paciente = 'display: none;';
   $sStyleReadInp_btn_paciente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_paciente']) && $this->nmgp_cmp_readonly['btn_paciente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_paciente']);
       $sStyleReadLab_btn_paciente = '';
       $sStyleReadInp_btn_paciente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_paciente']) && $this->nmgp_cmp_hidden['btn_paciente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_paciente" value="<?php echo $this->form_encode_input($btn_paciente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_paciente_line" id="hidden_field_data_btn_paciente" style="<?php echo $sStyleHidden_btn_paciente; ?>"> <span id="id_ajax_label_btn_paciente"><?php echo $btn_paciente?></span>
<input type="hidden" name="btn_paciente" value="<?php echo $this->form_encode_input($btn_paciente); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_ver_historia']))
    {
        $this->nm_new_label['btn_ver_historia'] = "btn_ver_historia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_ver_historia = $this->btn_ver_historia;
   $sStyleHidden_btn_ver_historia = '';
   if (isset($this->nmgp_cmp_hidden['btn_ver_historia']) && $this->nmgp_cmp_hidden['btn_ver_historia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_ver_historia']);
       $sStyleHidden_btn_ver_historia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_ver_historia = 'display: none;';
   $sStyleReadInp_btn_ver_historia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_ver_historia']) && $this->nmgp_cmp_readonly['btn_ver_historia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_ver_historia']);
       $sStyleReadLab_btn_ver_historia = '';
       $sStyleReadInp_btn_ver_historia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_ver_historia']) && $this->nmgp_cmp_hidden['btn_ver_historia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_ver_historia" value="<?php echo $this->form_encode_input($btn_ver_historia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_ver_historia_line" id="hidden_field_data_btn_ver_historia" style="<?php echo $sStyleHidden_btn_ver_historia; ?>"> <span id="id_ajax_label_btn_ver_historia"><?php echo $btn_ver_historia?></span>
<input type="hidden" name="btn_ver_historia" value="<?php echo $this->form_encode_input($btn_ver_historia); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_resumen']))
    {
        $this->nm_new_label['btn_resumen'] = "btn_resumen";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_resumen = $this->btn_resumen;
   $sStyleHidden_btn_resumen = '';
   if (isset($this->nmgp_cmp_hidden['btn_resumen']) && $this->nmgp_cmp_hidden['btn_resumen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_resumen']);
       $sStyleHidden_btn_resumen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_resumen = 'display: none;';
   $sStyleReadInp_btn_resumen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_resumen']) && $this->nmgp_cmp_readonly['btn_resumen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_resumen']);
       $sStyleReadLab_btn_resumen = '';
       $sStyleReadInp_btn_resumen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_resumen']) && $this->nmgp_cmp_hidden['btn_resumen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_resumen" value="<?php echo $this->form_encode_input($btn_resumen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_resumen_line" id="hidden_field_data_btn_resumen" style="<?php echo $sStyleHidden_btn_resumen; ?>"> <span id="id_ajax_label_btn_resumen"><?php echo $btn_resumen?></span>
<input type="hidden" name="btn_resumen" value="<?php echo $this->form_encode_input($btn_resumen); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_examenes']))
    {
        $this->nm_new_label['btn_examenes'] = "btn_examenes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_examenes = $this->btn_examenes;
   $sStyleHidden_btn_examenes = '';
   if (isset($this->nmgp_cmp_hidden['btn_examenes']) && $this->nmgp_cmp_hidden['btn_examenes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_examenes']);
       $sStyleHidden_btn_examenes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_examenes = 'display: none;';
   $sStyleReadInp_btn_examenes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_examenes']) && $this->nmgp_cmp_readonly['btn_examenes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_examenes']);
       $sStyleReadLab_btn_examenes = '';
       $sStyleReadInp_btn_examenes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_examenes']) && $this->nmgp_cmp_hidden['btn_examenes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_examenes" value="<?php echo $this->form_encode_input($btn_examenes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_examenes_line" id="hidden_field_data_btn_examenes" style="<?php echo $sStyleHidden_btn_examenes; ?>"> <span id="id_ajax_label_btn_examenes"><?php echo $btn_examenes?></span>
<input type="hidden" name="btn_examenes" value="<?php echo $this->form_encode_input($btn_examenes); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_telemedicina']))
    {
        $this->nm_new_label['btn_telemedicina'] = "btn_telemedicina";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_telemedicina = $this->btn_telemedicina;
   $sStyleHidden_btn_telemedicina = '';
   if (isset($this->nmgp_cmp_hidden['btn_telemedicina']) && $this->nmgp_cmp_hidden['btn_telemedicina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_telemedicina']);
       $sStyleHidden_btn_telemedicina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_telemedicina = 'display: none;';
   $sStyleReadInp_btn_telemedicina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_telemedicina']) && $this->nmgp_cmp_readonly['btn_telemedicina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_telemedicina']);
       $sStyleReadLab_btn_telemedicina = '';
       $sStyleReadInp_btn_telemedicina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_telemedicina']) && $this->nmgp_cmp_hidden['btn_telemedicina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_telemedicina" value="<?php echo $this->form_encode_input($btn_telemedicina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_telemedicina_line" id="hidden_field_data_btn_telemedicina" style="<?php echo $sStyleHidden_btn_telemedicina; ?>"> <span id="id_ajax_label_btn_telemedicina"><?php echo $btn_telemedicina?></span>
<input type="hidden" name="btn_telemedicina" value="<?php echo $this->form_encode_input($btn_telemedicina); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="25%" height="">
   <a name="bloco_2"></a>
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['filling']))
    {
        $this->nm_new_label['filling'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $filling = $this->filling;
   $sStyleHidden_filling = '';
   if (isset($this->nmgp_cmp_hidden['filling']) && $this->nmgp_cmp_hidden['filling'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['filling']);
       $sStyleHidden_filling = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_filling = 'display: none;';
   $sStyleReadInp_filling = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['filling']) && $this->nmgp_cmp_readonly['filling'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['filling']);
       $sStyleReadLab_filling = '';
       $sStyleReadInp_filling = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['filling']) && $this->nmgp_cmp_hidden['filling'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="filling" value="<?php echo $this->form_encode_input($filling) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_filling_line" id="hidden_field_data_filling" style="<?php echo $sStyleHidden_filling; ?>"> <span id="id_ajax_label_filling"><?php echo $filling?></span>
<input type="hidden" name="filling" value="<?php echo $this->form_encode_input($filling); ?>">
 </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="2" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   <td width="15%" height="">
   <a name="bloco_3"></a>
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['btn_audio']))
    {
        $this->nm_new_label['btn_audio'] = "btn_audio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_audio = $this->btn_audio;
   $sStyleHidden_btn_audio = '';
   if (isset($this->nmgp_cmp_hidden['btn_audio']) && $this->nmgp_cmp_hidden['btn_audio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_audio']);
       $sStyleHidden_btn_audio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_audio = 'display: none;';
   $sStyleReadInp_btn_audio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_audio']) && $this->nmgp_cmp_readonly['btn_audio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_audio']);
       $sStyleReadLab_btn_audio = '';
       $sStyleReadInp_btn_audio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_audio']) && $this->nmgp_cmp_hidden['btn_audio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_audio" value="<?php echo $this->form_encode_input($btn_audio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_audio_line" id="hidden_field_data_btn_audio" style="<?php echo $sStyleHidden_btn_audio; ?>"> <span id="id_ajax_label_btn_audio"><?php echo $btn_audio?></span>
<input type="hidden" name="btn_audio" value="<?php echo $this->form_encode_input($btn_audio); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_opto']))
    {
        $this->nm_new_label['btn_opto'] = "btn_opto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_opto = $this->btn_opto;
   $sStyleHidden_btn_opto = '';
   if (isset($this->nmgp_cmp_hidden['btn_opto']) && $this->nmgp_cmp_hidden['btn_opto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_opto']);
       $sStyleHidden_btn_opto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_opto = 'display: none;';
   $sStyleReadInp_btn_opto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_opto']) && $this->nmgp_cmp_readonly['btn_opto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_opto']);
       $sStyleReadLab_btn_opto = '';
       $sStyleReadInp_btn_opto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_opto']) && $this->nmgp_cmp_hidden['btn_opto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_opto" value="<?php echo $this->form_encode_input($btn_opto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_opto_line" id="hidden_field_data_btn_opto" style="<?php echo $sStyleHidden_btn_opto; ?>"> <span id="id_ajax_label_btn_opto"><?php echo $btn_opto?></span>
<input type="hidden" name="btn_opto" value="<?php echo $this->form_encode_input($btn_opto); ?>">
 </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['btn_espiro']))
    {
        $this->nm_new_label['btn_espiro'] = "btn_espiro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_espiro = $this->btn_espiro;
   $sStyleHidden_btn_espiro = '';
   if (isset($this->nmgp_cmp_hidden['btn_espiro']) && $this->nmgp_cmp_hidden['btn_espiro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_espiro']);
       $sStyleHidden_btn_espiro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_espiro = 'display: none;';
   $sStyleReadInp_btn_espiro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_espiro']) && $this->nmgp_cmp_readonly['btn_espiro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_espiro']);
       $sStyleReadLab_btn_espiro = '';
       $sStyleReadInp_btn_espiro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_espiro']) && $this->nmgp_cmp_hidden['btn_espiro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_espiro" value="<?php echo $this->form_encode_input($btn_espiro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_espiro_line" id="hidden_field_data_btn_espiro" style="<?php echo $sStyleHidden_btn_espiro; ?>"> <span id="id_ajax_label_btn_espiro"><?php echo $btn_espiro?></span>
<input type="hidden" name="btn_espiro" value="<?php echo $this->form_encode_input($btn_espiro); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iframe_general']))
    {
        $this->nm_new_label['iframe_general'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iframe_general = $this->iframe_general;
   $sStyleHidden_iframe_general = '';
   if (isset($this->nmgp_cmp_hidden['iframe_general']) && $this->nmgp_cmp_hidden['iframe_general'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iframe_general']);
       $sStyleHidden_iframe_general = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iframe_general = 'display: none;';
   $sStyleReadInp_iframe_general = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iframe_general']) && $this->nmgp_cmp_readonly['iframe_general'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iframe_general']);
       $sStyleReadLab_iframe_general = '';
       $sStyleReadInp_iframe_general = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iframe_general']) && $this->nmgp_cmp_hidden['iframe_general'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iframe_general" value="<?php echo $this->form_encode_input($iframe_general) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iframe_general_line" id="hidden_field_data_iframe_general" style="<?php echo $sStyleHidden_iframe_general; ?>"> <span id="id_ajax_label_iframe_general"><?php echo $iframe_general?></span>
<input type="hidden" name="iframe_general" value="<?php echo $this->form_encode_input($iframe_general); ?>">
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_control_consulta");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_control_consulta");
 parent.scAjaxDetailHeight("gs_control_consulta", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_control_consulta", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_control_consulta", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['sc_modal'])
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
	function scBtnFn_paciente_name() {
		if ($("#sc_paciente_name_top").length && $("#sc_paciente_name_top").is(":visible")) {
			
			 return;
		}
	}
	function scBtnFn_Informacion() {
		if ($("#sc_Informacion_top").length && $("#sc_Informacion_top").is(":visible")) {
			sc_btn_Informacion()
			 return;
		}
	}
	function scBtnFn_notas() {
		if ($("#sc_notas_top").length && $("#sc_notas_top").is(":visible")) {
			sc_btn_notas()
			 return;
		}
	}
	function scBtnFn_archivos() {
		if ($("#sc_archivos_top").length && $("#sc_archivos_top").is(":visible")) {
			
			 return;
		}
	}
	function scBtnFn_abre_consulta() {
		if ($("#sc_abre_consulta_top").length && $("#sc_abre_consulta_top").is(":visible")) {
			sc_btn_abre_consulta()
			 return;
		}
	}
	function scBtnFn_paciente() {
		if ($("#sc_paciente_top").length && $("#sc_paciente_top").is(":visible")) {
			sc_btn_paciente()
			 return;
		}
	}
	function scBtnFn_examenes() {
		if ($("#sc_examenes_top").length && $("#sc_examenes_top").is(":visible")) {
			sc_btn_examenes()
			 return;
		}
	}
	function scBtnFn_resumen() {
		if ($("#sc_resumen_top").length && $("#sc_resumen_top").is(":visible")) {
			sc_btn_resumen()
			 return;
		}
	}
	function scBtnFn_ver_historia() {
		if ($("#sc_ver_historia_top").length && $("#sc_ver_historia_top").is(":visible")) {
			sc_btn_ver_historia()
			 return;
		}
	}
	function scBtnFn_audio() {
		if ($("#sc_audio_top").length && $("#sc_audio_top").is(":visible")) {
			sc_btn_audio()
			 return;
		}
	}
	function scBtnFn_opto() {
		if ($("#sc_opto_top").length && $("#sc_opto_top").is(":visible")) {
			sc_btn_opto()
			 return;
		}
	}
	function scBtnFn_espiro() {
		if ($("#sc_espiro_top").length && $("#sc_espiro_top").is(":visible")) {
			sc_btn_espiro()
			 return;
		}
	}
	function scBtnFn_ordenes() {
		if ($("#sc_ordenes_top").length && $("#sc_ordenes_top").is(":visible")) {
			sc_btn_ordenes()
			 return;
		}
	}
	function scBtnFn_historia() {
		if ($("#sc_historia_top").length && $("#sc_historia_top").is(":visible")) {
			sc_btn_historia()
			 return;
		}
	}
	function scBtnFn_certificados() {
		if ($("#sc_certificados_top").length && $("#sc_certificados_top").is(":visible")) {
			sc_btn_certificados()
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_control_consulta']['buttonStatus'] = $this->nmgp_botoes;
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
