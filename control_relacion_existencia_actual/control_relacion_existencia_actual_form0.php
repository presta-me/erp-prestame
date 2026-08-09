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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""); } else { echo strip_tags("RELACION EXISTENCIA ACTUAL"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>control_relacion_existencia_actual/control_relacion_existencia_actual_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("control_relacion_existencia_actual_sajax_js.php");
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
<?php

include_once('control_relacion_existencia_actual_jquery.php');

?>

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  $("#hidden_bloco_1,#hidden_bloco_2").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
    "hidden_bloco_1": false,
    "hidden_bloco_2": false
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


  $(".sc-ui-autocomp-articulo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "articulo" != sId ? sId.substr(8) : "";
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
   width: "250px",
   ajax: {
    url: "control_relacion_existencia_actual.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_articulo",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "articulo" != sId ? sId.substr(8) : "";
   sc_control_relacion_existencia_actual_articulo_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("control_relacion_existencia_actual_js0.php");
?>
<script type="text/javascript"> 
 // Adiciona um elemento
 //----------------------
 function nm_add_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem selecionado e valido
   if (oOrig.options[i].selected && !oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Adiciona todos os elementos
 //-----------------------------
 function nm_add_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens da origem
  for (i = 0; i < oOrig.length; i++)
  {
   // Item na origem valido
   if (!oOrig.options[i].disabled)
   {
    // Recupera valores da origem
    sText  = oOrig.options[i].text;
    sValue = oOrig.options[i].value;
    // Cria item no destino
    oDest.options[oDest.length] = new Option(sText, sValue);
    // Desabilita item na origem
    oOrig.options[i].style.color = "#A0A0A0";
    oOrig.options[i].disabled    = true;
    oOrig.options[i].selected    = false;
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove um elemento
 //--------------------
 function nm_del_sel(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove itens selecionados na origem
  for (i = oOrig.length - 1; i >= 0; i--)
  {
   // Item na origem selecionado
   if (oOrig.options[i].selected)
   {
    aSel[j] = oOrig.options[i].value;
    atxt[j] = oOrig.options[i].text;
    j++;
    oOrig.options[i] = null;
   }
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 // Remove todos os elementos
 //---------------------------
 function nm_del_all(sOrig, sDest, fCBack, sRow)
 {
  scMarkFormAsChanged();
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  aSel  = new Array();
  atxt  = new Array();
  solt  = new Array();
  j     = 0;
  z     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   atxt[j] = oOrig.options[i].text;
   j++;
   oOrig.options[i] = null;
  }
  // Habilita itens no destino
  for (i = 0; i < oDest.length; i++)
  {
   if (oDest.options[i].disabled && in_array(aSel, oDest.options[i].value))
   {
    oDest.options[i].disabled    = false;
    oDest.options[i].style.color = "";
    solt[z] = oDest.options[i].value;
    z++;
   }
  }
  for (i = 0; i < aSel.length; i++)
  {
   if (!in_array(solt, aSel[i]))
   {
    oDest.options[oDest.length] = new Option(atxt[i], aSel[i]);
   }
  }
  // Reset combos
  oOrig.selectedIndex = -1;
  oDest.selectedIndex = -1;
  if (fCBack)
  {
   fCBack(sRow);
  }
 }
 function nm_sincroniza(sOrig, sDest)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOrig];
  oDest = document.F1.elements[sDest];
  // Varre itens do destino
  for (i = 0; i < oDest.length; i++)
  {
     dValue = oDest.options[i].value;
     bFound = false;
     for (x = 0; x < oOrig.length && !bFound; x++)
     {
         oValue = oOrig.options[x].value;
         if (dValue == oValue)
         {
             // Desabilita item na origem
             oOrig.options[x].style.color = "#A0A0A0";
             oOrig.options[x].disabled    = true;
             oOrig.options[x].selected    = false;
             bFound = true;
         }
     }
  }
 }
 var nm_quant_pack;
 function nm_pack(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if ("" != str_val)
         {
             str_val += "@?@";
             nm_quant_pack++;
         }
         str_val += obj_sel.options[i].value;
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_pack_sel(sOrig, sDest)
 {
    if (!document.F1.elements[sOrig] || !document.F1.elements[sDest]) return;
    obj_sel = document.F1.elements[sOrig];
    str_val = "";
    nm_quant_pack = 0;
    for (i = 0; i < obj_sel.length; i++)
    {
         if (obj_sel.options[i].selected)
         {
             if ("" != str_val)
             {
                 str_val += "@?@";
                 nm_quant_pack++;
             }
             str_val += obj_sel.options[i].value;
         }
    }
    document.F1.elements[sDest].value = str_val;
 }
 function nm_del_combo(sOcombo)
 {
  // Recupera objetos
  oOrig = document.F1.elements[sOcombo];
  aSel  = new Array();
  j     = 0;
  // Remove todos os itens na origem
  while (0 < oOrig.length)
  {
   i       = oOrig.length - 1;
   aSel[j] = oOrig.options[i].value;
   j++;
   oOrig.options[i] = null;
  }
 }
 function nm_add_item(sDest, sText, sValue, sSelected)
 {
  oDest = document.F1.elements[sDest];
  oDest.options[oDest.length] = new Option(sText, sValue);
  if (sSelected == 'selected')
  {
      oDest.options[oDest.length -1].selected = true;
  }
 }
 function in_array(aArray, sElem)
 {
  for (iCount = 0; iCount < aArray.length; iCount++)
  {
   if (sElem == aArray[iCount])
   {
    return true;
   }
  }
  return false;
 }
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
$_SESSION['scriptcase']['error_span_title']['control_relacion_existencia_actual'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['control_relacion_existencia_actual'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . ""; } else { echo "RELACION EXISTENCIA ACTUAL"; } ?></span></td>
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
       echo "<div id=\"sc-ui-empty-form\" class=\"scFormPageText\" style=\"padding: 10px; text-align: center; font-weight: bold" . ($this->nmgp_form_empty ? '' : '; display: none') . "\">";
       echo $this->Ini->Nm_lang['lang_errm_empt'];
       echo "</div>";
  if ($this->nmgp_form_empty)
  {
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sede']))
   {
       $this->nm_new_label['sede'] = "Sede";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sede = $this->sede;
   $sStyleHidden_sede = '';
   if (isset($this->nmgp_cmp_hidden['sede']) && $this->nmgp_cmp_hidden['sede'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sede']);
       $sStyleHidden_sede = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sede = 'display: none;';
   $sStyleReadInp_sede = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sede']) && $this->nmgp_cmp_readonly['sede'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sede']);
       $sStyleReadLab_sede = '';
       $sStyleReadInp_sede = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sede']) && $this->nmgp_cmp_hidden['sede'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sede" value="<?php echo $this->form_encode_input($this->sede) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_sede_label" id="hidden_field_label_sede" style="<?php echo $sStyleHidden_sede; ?>"><span id="id_label_sede"><?php echo $this->nm_new_label['sede']; ?></span></TD>
    <TD class="scFormDataOdd css_sede_line" id="hidden_field_data_sede" style="<?php echo $sStyleHidden_sede; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sede"]) &&  $this->nmgp_cmp_readonly["sede"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->articulo = $old_value_articulo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'][] = $rs->fields[0];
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
   $sede_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sede_1))
          {
              foreach ($this->sede_1 as $tmp_sede)
              {
                  if (trim($tmp_sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="sede" value="<?php echo $this->form_encode_input($sede) . "\">" . $sede_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sede();
   $x = 0 ; 
   $sede_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sede_1))
          {
              foreach ($this->sede_1 as $tmp_sede)
              {
                  if (trim($tmp_sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sede) === trim($cadaselect[1])) { $sede_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($sede_look))
          {
              $sede_look = $this->sede;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_sede\" class=\"css_sede_line\" style=\"" .  $sStyleReadLab_sede . "\">" . $this->form_format_readonly("sede", $this->form_encode_input($sede_look)) . "</span><span id=\"id_read_off_sede\" class=\"css_read_off_sede" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_sede . "\">";
   echo " <span id=\"idAjaxSelect_sede\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_sede_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_sede\" name=\"sede\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_sede'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","TODOS") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->sede) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->sede)) 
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
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['articulo']))
    {
        $this->nm_new_label['articulo'] = "Articulo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $articulo = $this->articulo;
   $sStyleHidden_articulo = '';
   if (isset($this->nmgp_cmp_hidden['articulo']) && $this->nmgp_cmp_hidden['articulo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['articulo']);
       $sStyleHidden_articulo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_articulo = 'display: none;';
   $sStyleReadInp_articulo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['articulo']) && $this->nmgp_cmp_readonly['articulo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['articulo']);
       $sStyleReadLab_articulo = '';
       $sStyleReadInp_articulo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['articulo']) && $this->nmgp_cmp_hidden['articulo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="articulo" value="<?php echo $this->form_encode_input($articulo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_articulo_label" id="hidden_field_label_articulo" style="<?php echo $sStyleHidden_articulo; ?>"><span id="id_label_articulo"><?php echo $this->nm_new_label['articulo']; ?></span></TD>
    <TD class="scFormDataOdd css_articulo_line" id="hidden_field_data_articulo" style="<?php echo $sStyleHidden_articulo; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["articulo"]) &&  $this->nmgp_cmp_readonly["articulo"] == "on") { 

 ?>
<input type="hidden" name="articulo" value="<?php echo $this->form_encode_input($articulo) . "\">" . $articulo . ""; ?>
<?php } else { ?>

<?php
$aRecData['articulo'] = $this->articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("articulo");

   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->articulo = $old_value_articulo;

   if ('' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : $this->articulo;
$articulo_look = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : $this->articulo;
?>
<span id="id_read_on_articulo" class="sc-ui-readonly-articulo css_articulo_line" style="<?php echo $sStyleReadLab_articulo; ?>"><?php echo $this->form_format_readonly("articulo", str_replace("<", "&lt;", $articulo_look)); ?></span><span id="id_read_off_articulo" class="css_read_off_articulo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_articulo; ?>">
 <input class="sc-js-input scFormObjectOdd css_articulo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_articulo" type=text name="articulo" value="<?php echo $this->form_encode_input($articulo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['articulo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['articulo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['articulo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['articulo'] = $this->articulo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("articulo");

   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ', nombre) FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . substr($this->Db->qstr($this->articulo), 1, -1) . " ORDER BY referencia_anter, nombre";
   }

   $this->articulo = $old_value_articulo;

   if ('' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo && '' != $this->articulo)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_articulo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : '';
$articulo_look = (isset($aLookup[0][$unformatted_value_articulo])) ? $aLookup[0][$unformatted_value_articulo] : '';
?>
<select id="id_ac_articulo" class="scFormObjectOdd sc-ui-autocomp-articulo css_articulo_obj"><?php if ('' != $unformatted_value_articulo) { ?><option value="<?php echo $unformatted_value_articulo ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['existencias_negativas']))
   {
       $this->nm_new_label['existencias_negativas'] = "Incluir exist. negativas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $existencias_negativas = $this->existencias_negativas;
   $sStyleHidden_existencias_negativas = '';
   if (isset($this->nmgp_cmp_hidden['existencias_negativas']) && $this->nmgp_cmp_hidden['existencias_negativas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['existencias_negativas']);
       $sStyleHidden_existencias_negativas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_existencias_negativas = 'display: none;';
   $sStyleReadInp_existencias_negativas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['existencias_negativas']) && $this->nmgp_cmp_readonly['existencias_negativas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['existencias_negativas']);
       $sStyleReadLab_existencias_negativas = '';
       $sStyleReadInp_existencias_negativas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['existencias_negativas']) && $this->nmgp_cmp_hidden['existencias_negativas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="existencias_negativas" value="<?php echo $this->form_encode_input($this->existencias_negativas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->existencias_negativas_1 = explode(";", trim($this->existencias_negativas));
  } 
  else
  {
      if (empty($this->existencias_negativas))
      {
          $this->existencias_negativas_1= array(); 
      } 
      else
      {
          $this->existencias_negativas_1= $this->existencias_negativas; 
          $this->existencias_negativas= ""; 
          foreach ($this->existencias_negativas_1 as $cada_existencias_negativas)
          {
             if (!empty($existencias_negativas))
             {
                 $this->existencias_negativas.= ";"; 
             } 
             $this->existencias_negativas.= $cada_existencias_negativas; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_existencias_negativas_label" id="hidden_field_label_existencias_negativas" style="<?php echo $sStyleHidden_existencias_negativas; ?>"><span id="id_label_existencias_negativas"><?php echo $this->nm_new_label['existencias_negativas']; ?></span></TD>
    <TD class="scFormDataOdd css_existencias_negativas_line" id="hidden_field_data_existencias_negativas" style="<?php echo $sStyleHidden_existencias_negativas; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["existencias_negativas"]) &&  $this->nmgp_cmp_readonly["existencias_negativas"] == "on") { 

$existencias_negativas_look = "";
 if (in_array("1", $this->existencias_negativas_1))  { $existencias_negativas_look .= "<br />";} 
?>
<input type="hidden" name="existencias_negativas" value="<?php echo $this->form_encode_input($existencias_negativas) . "\">" . $existencias_negativas_look . ""; ?>
<?php } else { ?>

<?php

$existencias_negativas_look = "";
 if (in_array("1", $this->existencias_negativas_1))  { $existencias_negativas_look .= "<br />";} 
?>
<span id="id_read_on_existencias_negativas" class="css_existencias_negativas_line" style="<?php echo $sStyleReadLab_existencias_negativas; ?>"><?php echo $this->form_format_readonly("existencias_negativas", $this->form_encode_input($existencias_negativas_look)); ?></span><span id="id_read_off_existencias_negativas" class="css_read_off_existencias_negativas css_existencias_negativas_line" style="<?php echo $sStyleReadInp_existencias_negativas; ?>"><?php echo "<div id=\"idAjaxCheckbox_existencias_negativas\" style=\"display: inline-block\" class=\"css_existencias_negativas_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_existencias_negativas_line"><?php $tempOptionId = "id-opt-existencias_negativas" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-existencias_negativas sc-ui-checkbox-existencias_negativas" name="existencias_negativas[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_existencias_negativas'][] = '1'; ?>
<?php  if (in_array("1", $this->existencias_negativas_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['existencias_cero']))
   {
       $this->nm_new_label['existencias_cero'] = "Incluir exist. en cero";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $existencias_cero = $this->existencias_cero;
   $sStyleHidden_existencias_cero = '';
   if (isset($this->nmgp_cmp_hidden['existencias_cero']) && $this->nmgp_cmp_hidden['existencias_cero'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['existencias_cero']);
       $sStyleHidden_existencias_cero = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_existencias_cero = 'display: none;';
   $sStyleReadInp_existencias_cero = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['existencias_cero']) && $this->nmgp_cmp_readonly['existencias_cero'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['existencias_cero']);
       $sStyleReadLab_existencias_cero = '';
       $sStyleReadInp_existencias_cero = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['existencias_cero']) && $this->nmgp_cmp_hidden['existencias_cero'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="existencias_cero" value="<?php echo $this->form_encode_input($this->existencias_cero) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->existencias_cero_1 = explode(";", trim($this->existencias_cero));
  } 
  else
  {
      if (empty($this->existencias_cero))
      {
          $this->existencias_cero_1= array(); 
      } 
      else
      {
          $this->existencias_cero_1= $this->existencias_cero; 
          $this->existencias_cero= ""; 
          foreach ($this->existencias_cero_1 as $cada_existencias_cero)
          {
             if (!empty($existencias_cero))
             {
                 $this->existencias_cero.= ";"; 
             } 
             $this->existencias_cero.= $cada_existencias_cero; 
          } 
      } 
  } 
?> 

    <TD class="scFormLabelOdd scUiLabelWidthFix css_existencias_cero_label" id="hidden_field_label_existencias_cero" style="<?php echo $sStyleHidden_existencias_cero; ?>"><span id="id_label_existencias_cero"><?php echo $this->nm_new_label['existencias_cero']; ?></span></TD>
    <TD class="scFormDataOdd css_existencias_cero_line" id="hidden_field_data_existencias_cero" style="<?php echo $sStyleHidden_existencias_cero; ?>">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["existencias_cero"]) &&  $this->nmgp_cmp_readonly["existencias_cero"] == "on") { 

$existencias_cero_look = "";
 if (in_array("1", $this->existencias_cero_1))  { $existencias_cero_look .= "<br />";} 
?>
<input type="hidden" name="existencias_cero" value="<?php echo $this->form_encode_input($existencias_cero) . "\">" . $existencias_cero_look . ""; ?>
<?php } else { ?>

<?php

$existencias_cero_look = "";
 if (in_array("1", $this->existencias_cero_1))  { $existencias_cero_look .= "<br />";} 
?>
<span id="id_read_on_existencias_cero" class="css_existencias_cero_line" style="<?php echo $sStyleReadLab_existencias_cero; ?>"><?php echo $this->form_format_readonly("existencias_cero", $this->form_encode_input($existencias_cero_look)); ?></span><span id="id_read_off_existencias_cero" class="css_read_off_existencias_cero css_existencias_cero_line" style="<?php echo $sStyleReadInp_existencias_cero; ?>"><?php echo "<div id=\"idAjaxCheckbox_existencias_cero\" style=\"display: inline-block\" class=\"css_existencias_cero_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_existencias_cero_line"><?php $tempOptionId = "id-opt-existencias_cero" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-existencias_cero sc-ui-checkbox-existencias_cero" name="existencias_cero[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_existencias_cero'][] = '1'; ?>
<?php  if (in_array("1", $this->existencias_cero_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</TD>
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
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>GRUPO CONTABLE<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['grupo_contable']))
   {
       $this->nm_new_label['grupo_contable'] = "Grupo contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $grupo_contable = $this->grupo_contable;
   $sStyleHidden_grupo_contable = '';
   if (isset($this->nmgp_cmp_hidden['grupo_contable']) && $this->nmgp_cmp_hidden['grupo_contable'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['grupo_contable']);
       $sStyleHidden_grupo_contable = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_grupo_contable = 'display: none;';
   $sStyleReadInp_grupo_contable = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['grupo_contable']) && $this->nmgp_cmp_readonly['grupo_contable'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['grupo_contable']);
       $sStyleReadLab_grupo_contable = '';
       $sStyleReadInp_grupo_contable = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['grupo_contable']) && $this->nmgp_cmp_hidden['grupo_contable'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="grupo_contable" value="<?php echo $this->form_encode_input($this->grupo_contable) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->grupo_contable_1 = explode(",", trim($this->grupo_contable)) ; ?>
    <TD class="scFormDataOdd css_grupo_contable_line" id="hidden_field_data_grupo_contable" style="<?php echo $sStyleHidden_grupo_contable; ?>"> <span class="scFormLabelOddFormat css_grupo_contable_label" style=""><span id="id_label_grupo_contable"><?php echo $this->nm_new_label['grupo_contable']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["grupo_contable"]) &&  $this->nmgp_cmp_readonly["grupo_contable"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupo, nombre  FROM grupo  ORDER BY nombre";

   $this->articulo = $old_value_articulo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_grupo_contable'][] = $rs->fields[0];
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
   $grupo_contable_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_contable_1))
          {
              foreach ($this->grupo_contable_1 as $tmp_grupo_contable)
              {
                  if (trim($tmp_grupo_contable) === trim($cadaselect[1])) { $grupo_contable_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_contable) === trim($cadaselect[1])) { $grupo_contable_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="grupo_contable" value="<?php echo $this->form_encode_input($grupo_contable) . "\">" . $grupo_contable_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_grupo_contable();
   $x = 0 ; 
   $grupo_contable_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->grupo_contable_1))
          {
              foreach ($this->grupo_contable_1 as $tmp_grupo_contable)
              {
                  if (trim($tmp_grupo_contable) === trim($cadaselect[1])) { $grupo_contable_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->grupo_contable) === trim($cadaselect[1])) { $grupo_contable_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($grupo_contable_look))
          {
              $grupo_contable_look = $this->grupo_contable;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_grupo_contable\" class=\"css_grupo_contable_line\" style=\"" .  $sStyleReadLab_grupo_contable . "\">" . $this->form_format_readonly("grupo_contable", $this->form_encode_input($grupo_contable_look)) . "</span><span id=\"id_read_off_grupo_contable\" class=\"css_read_off_grupo_contable" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_grupo_contable . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_grupo_contable\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_grupo_contable_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_grupo_contable\" name=\"grupo_contable_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('grupo_contable_orig', 'grupo_contable_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->grupo_contable_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='grupo_contable_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('grupo_contable_orig', 'grupo_contable_dest', null);    return false;", "nm_add_all('grupo_contable_orig', 'grupo_contable_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('grupo_contable_orig', 'grupo_contable_dest', null);    return false;", "nm_add_sel('grupo_contable_orig', 'grupo_contable_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('grupo_contable_dest', 'grupo_contable_orig', null);    return false;", "nm_del_sel('grupo_contable_dest', 'grupo_contable_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='grupo_contable_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('grupo_contable_dest', 'grupo_contable_orig', null);    return false;", "nm_del_all('grupo_contable_dest', 'grupo_contable_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_grupo_contable_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"grupo_contable_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('grupo_contable_dest', 'grupo_contable_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->grupo_contable_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"grupo_contable\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.grupo_contable_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_grupo_contable_dumb = ('' == $sStyleHidden_grupo_contable) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_grupo_contable_dumb" style="<?php echo $sStyleHidden_grupo_contable_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_2"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_exp . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CATEGORIAS, SUBCATEGORIAS,MARCAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['categoria']))
   {
       $this->nm_new_label['categoria'] = "Categoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $categoria = $this->categoria;
   $sStyleHidden_categoria = '';
   if (isset($this->nmgp_cmp_hidden['categoria']) && $this->nmgp_cmp_hidden['categoria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['categoria']);
       $sStyleHidden_categoria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_categoria = 'display: none;';
   $sStyleReadInp_categoria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['categoria']) && $this->nmgp_cmp_readonly['categoria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['categoria']);
       $sStyleReadLab_categoria = '';
       $sStyleReadInp_categoria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['categoria']) && $this->nmgp_cmp_hidden['categoria'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="categoria" value="<?php echo $this->form_encode_input($this->categoria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->categoria_1 = explode(",", trim($this->categoria)) ; ?>
    <TD class="scFormDataOdd css_categoria_line" id="hidden_field_data_categoria" style="<?php echo $sStyleHidden_categoria; ?>"> <span class="scFormLabelOddFormat css_categoria_label" style=""><span id="id_label_categoria"><?php echo $this->nm_new_label['categoria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["categoria"]) &&  $this->nmgp_cmp_readonly["categoria"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->articulo = $old_value_articulo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_categoria'][] = $rs->fields[0];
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
   $categoria_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_1))
          {
              foreach ($this->categoria_1 as $tmp_categoria)
              {
                  if (trim($tmp_categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="categoria" value="<?php echo $this->form_encode_input($categoria) . "\">" . $categoria_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_categoria();
   $x = 0 ; 
   $categoria_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_1))
          {
              foreach ($this->categoria_1 as $tmp_categoria)
              {
                  if (trim($tmp_categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria) === trim($cadaselect[1])) { $categoria_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($categoria_look))
          {
              $categoria_look = $this->categoria;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_categoria\" class=\"css_categoria_line\" style=\"" .  $sStyleReadLab_categoria . "\">" . $this->form_format_readonly("categoria", $this->form_encode_input($categoria_look)) . "</span><span id=\"id_read_off_categoria\" class=\"css_read_off_categoria" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_categoria . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_categoria\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_categoria_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_categoria\" name=\"categoria_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('categoria_orig', 'categoria_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->categoria_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='categoria_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('categoria_orig', 'categoria_dest', null);    return false;", "nm_add_all('categoria_orig', 'categoria_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('categoria_orig', 'categoria_dest', null);    return false;", "nm_add_sel('categoria_orig', 'categoria_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('categoria_dest', 'categoria_orig', null);    return false;", "nm_del_sel('categoria_dest', 'categoria_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='categoria_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('categoria_dest', 'categoria_orig', null);    return false;", "nm_del_all('categoria_dest', 'categoria_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_categoria_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"categoria_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('categoria_dest', 'categoria_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->categoria_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"categoria\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.categoria_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['subcategoria']))
   {
       $this->nm_new_label['subcategoria'] = "Subcategoria";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcategoria = $this->subcategoria;
   $sStyleHidden_subcategoria = '';
   if (isset($this->nmgp_cmp_hidden['subcategoria']) && $this->nmgp_cmp_hidden['subcategoria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcategoria']);
       $sStyleHidden_subcategoria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcategoria = 'display: none;';
   $sStyleReadInp_subcategoria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcategoria']) && $this->nmgp_cmp_readonly['subcategoria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcategoria']);
       $sStyleReadLab_subcategoria = '';
       $sStyleReadInp_subcategoria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcategoria']) && $this->nmgp_cmp_hidden['subcategoria'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcategoria" value="<?php echo $this->form_encode_input($this->subcategoria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->subcategoria_1 = explode(",", trim($this->subcategoria)) ; ?>
    <TD class="scFormDataOdd css_subcategoria_line" id="hidden_field_data_subcategoria" style="<?php echo $sStyleHidden_subcategoria; ?>"> <span class="scFormLabelOddFormat css_subcategoria_label" style=""><span id="id_label_subcategoria"><?php echo $this->nm_new_label['subcategoria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcategoria"]) &&  $this->nmgp_cmp_readonly["subcategoria"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idsubgrupo, nombre  FROM subgrupo  ORDER BY nombre";

   $this->articulo = $old_value_articulo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_subcategoria'][] = $rs->fields[0];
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
   $subcategoria_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcategoria_1))
          {
              foreach ($this->subcategoria_1 as $tmp_subcategoria)
              {
                  if (trim($tmp_subcategoria) === trim($cadaselect[1])) { $subcategoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcategoria) === trim($cadaselect[1])) { $subcategoria_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcategoria" value="<?php echo $this->form_encode_input($subcategoria) . "\">" . $subcategoria_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcategoria();
   $x = 0 ; 
   $subcategoria_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcategoria_1))
          {
              foreach ($this->subcategoria_1 as $tmp_subcategoria)
              {
                  if (trim($tmp_subcategoria) === trim($cadaselect[1])) { $subcategoria_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcategoria) === trim($cadaselect[1])) { $subcategoria_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcategoria_look))
          {
              $subcategoria_look = $this->subcategoria;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcategoria\" class=\"css_subcategoria_line\" style=\"" .  $sStyleReadLab_subcategoria . "\">" . $this->form_format_readonly("subcategoria", $this->form_encode_input($subcategoria_look)) . "</span><span id=\"id_read_off_subcategoria\" class=\"css_read_off_subcategoria" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subcategoria . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_subcategoria\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subcategoria_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subcategoria\" name=\"subcategoria_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('subcategoria_orig', 'subcategoria_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->subcategoria_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='subcategoria_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('subcategoria_orig', 'subcategoria_dest', null);    return false;", "nm_add_all('subcategoria_orig', 'subcategoria_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('subcategoria_orig', 'subcategoria_dest', null);    return false;", "nm_add_sel('subcategoria_orig', 'subcategoria_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('subcategoria_dest', 'subcategoria_orig', null);    return false;", "nm_del_sel('subcategoria_dest', 'subcategoria_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='subcategoria_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('subcategoria_dest', 'subcategoria_orig', null);    return false;", "nm_del_all('subcategoria_dest', 'subcategoria_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_subcategoria_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"subcategoria_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('subcategoria_dest', 'subcategoria_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->subcategoria_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"subcategoria\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.subcategoria_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_categoria_dumb = ('' == $sStyleHidden_categoria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_categoria_dumb" style="<?php echo $sStyleHidden_categoria_dumb; ?>"></TD>
<?php $sStyleHidden_subcategoria_dumb = ('' == $sStyleHidden_subcategoria) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subcategoria_dumb" style="<?php echo $sStyleHidden_subcategoria_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr style=\"display: none;\">"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['marca']))
   {
       $this->nm_new_label['marca'] = "Marcas";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $marca = $this->marca;
   $sStyleHidden_marca = '';
   if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['marca']);
       $sStyleHidden_marca = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_marca = 'display: none;';
   $sStyleReadInp_marca = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['marca']) && $this->nmgp_cmp_readonly['marca'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['marca']);
       $sStyleReadLab_marca = '';
       $sStyleReadInp_marca = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['marca']) && $this->nmgp_cmp_hidden['marca'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="marca" value="<?php echo $this->form_encode_input($this->marca) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->marca_1 = explode(",", trim($this->marca)) ; ?>
    <TD class="scFormDataOdd css_marca_line" id="hidden_field_data_marca" style="<?php echo $sStyleHidden_marca; ?>"> <span class="scFormLabelOddFormat css_marca_label" style=""><span id="id_label_marca"><?php echo $this->nm_new_label['marca']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["marca"]) &&  $this->nmgp_cmp_readonly["marca"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca'] = array(); 
    }

   $old_value_articulo = $this->articulo;
   $this->nm_tira_formatacao();


   $unformatted_value_articulo = $this->articulo;

   $existencias_negativas_val_str = "''";
   if (!empty($this->existencias_negativas))
   {
       if (is_array($this->existencias_negativas))
       {
           $Tmp_array = $this->existencias_negativas;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_negativas);
       }
       $existencias_negativas_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_negativas_val_str)
          {
             $existencias_negativas_val_str .= ", ";
          }
          $existencias_negativas_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $existencias_cero_val_str = "''";
   if (!empty($this->existencias_cero))
   {
       if (is_array($this->existencias_cero))
       {
           $Tmp_array = $this->existencias_cero;
       }
       else
       {
           $Tmp_array = explode(";", $this->existencias_cero);
       }
       $existencias_cero_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $existencias_cero_val_str)
          {
             $existencias_cero_val_str .= ", ";
          }
          $existencias_cero_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $grupo_contable_val_str = "''";
   if (!empty($this->grupo_contable))
   {
       if (is_array($this->grupo_contable))
       {
           $Tmp_array = $this->grupo_contable;
       }
       else
       {
           $Tmp_array = explode(",", $this->grupo_contable);
       }
       $grupo_contable_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $grupo_contable_val_str)
          {
             $grupo_contable_val_str .= ", ";
          }
          $grupo_contable_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $categoria_val_str = "''";
   if (!empty($this->categoria))
   {
       if (is_array($this->categoria))
       {
           $Tmp_array = $this->categoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->categoria);
       }
       $categoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $categoria_val_str)
          {
             $categoria_val_str .= ", ";
          }
          $categoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $subcategoria_val_str = "''";
   if (!empty($this->subcategoria))
   {
       if (is_array($this->subcategoria))
       {
           $Tmp_array = $this->subcategoria;
       }
       else
       {
           $Tmp_array = explode(",", $this->subcategoria);
       }
       $subcategoria_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $subcategoria_val_str)
          {
             $subcategoria_val_str .= ", ";
          }
          $subcategoria_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $marca_val_str = "''";
   if (!empty($this->marca))
   {
       if (is_array($this->marca))
       {
           $Tmp_array = $this->marca;
       }
       else
       {
           $Tmp_array = explode(",", $this->marca);
       }
       $marca_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $marca_val_str)
          {
             $marca_val_str .= ", ";
          }
          $marca_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_marcas, marca  FROM marcas  ORDER BY marca";

   $this->articulo = $old_value_articulo;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['Lookup_marca'][] = $rs->fields[0];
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
   $marca_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="marca" value="<?php echo $this->form_encode_input($marca) . "\">" . $marca_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_marca();
   $x = 0 ; 
   $marca_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->marca_1))
          {
              foreach ($this->marca_1 as $tmp_marca)
              {
                  if (trim($tmp_marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->marca) === trim($cadaselect[1])) { $marca_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($marca_look))
          {
              $marca_look = $this->marca;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_marca\" class=\"css_marca_line\" style=\"" .  $sStyleReadLab_marca . "\">" . $this->form_format_readonly("marca", $this->form_encode_input($marca_look)) . "</span><span id=\"id_read_off_marca\" class=\"css_read_off_marca" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_marca . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_marca\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_marca\" name=\"marca_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('marca_orig', 'marca_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->marca_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='marca_all_right'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('marca_orig', 'marca_dest', null);    return false;", "nm_add_all('marca_orig', 'marca_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('marca_orig', 'marca_dest', null);    return false;", "nm_add_sel('marca_orig', 'marca_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('marca_dest', 'marca_orig', null);    return false;", "nm_del_sel('marca_dest', 'marca_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='marca_all_left'>";
   echo 
        $sCondStyle = '';

        echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('marca_dest', 'marca_orig', null);    return false;", "nm_del_all('marca_dest', 'marca_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_marca_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"marca_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('marca_dest', 'marca_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->marca_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"marca\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.marca_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
 </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr> 
<tr><td>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
    $NM_btn = false;
?>
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
        $sCondStyle = ($this->nmgp_botoes['ok'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bok", "scBtnFn_sys_format_ok()", "scBtnFn_sys_format_ok()", "sub_form_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
?>
            </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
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
  $nm_sc_blocos_da_pag = array(0,1,2);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("control_relacion_existencia_actual");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("control_relacion_existencia_actual");
 parent.scAjaxDetailHeight("control_relacion_existencia_actual", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("control_relacion_existencia_actual", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("control_relacion_existencia_actual", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['sc_modal'])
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
	function scBtnFn_sys_format_ok() {
		if ($("#sub_form_b.sc-unique-btn-1").length && $("#sub_form_b.sc-unique-btn-1").is(":visible")) {
			nm_atualiza('alterar');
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
$_SESSION['sc_session'][$this->Ini->sc_page]['control_relacion_existencia_actual']['buttonStatus'] = $this->nmgp_botoes;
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
