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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Empresa matriz"); } else { echo strip_tags("Empresa matriz"); } ?></TITLE>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_empresa_matriz_NEW/form_empresa_matriz_NEW_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_empresa_matriz_NEW_sajax_js.php");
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
     if (F_name == "nit")
     {
        $('input[name="nit"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="nit"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="nit"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_empresa_matriz_NEW_jquery.php');

?>
var applicationKeys = "";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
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
    return false;
}

 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

  addAutocomplete(this);

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5,#hidden_bloco_6,#hidden_bloco_7").each(function() {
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
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true,
    "hidden_bloco_6": true,
    "hidden_bloco_7": true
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
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_referencia_anter_auto", $($("#nmsc_iframe_liga_form_referencia_anter_auto")[0].contentWindow.document).innerHeight());
    }
  }
 }

 function changeImgName(imgOld, imgNew) {
   var aOld = imgOld.split("/");
   aOld.pop();
   aOld.push(imgNew);
   return aOld.join("/");
 }

 function addAutocomplete(elem) {


  $(".sc-ui-autocomp-municipio", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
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
    url: "form_empresa_matriz_NEW.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_municipio?@?departamento?#?" + scAjaxGetFieldText("departamento") + "",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "municipio" != sId ? sId.substr(9) : "";
   sc_form_empresa_matriz_NEW_municipio_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-departamento", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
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
    url: "form_empresa_matriz_NEW.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_departamento",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "departamento" != sId ? sId.substr(12) : "";
   sc_form_empresa_matriz_NEW_departamento_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_empresa_matriz_NEW_js0.php");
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
<form  name="F1" method="post" enctype="multipart/form-data" 
               action="./" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['insert_validation']; ?>">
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
<input type="hidden" name="upload_file_flag" value="">
<input type="hidden" name="upload_file_check" value="">
<input type="hidden" name="upload_file_name" value="">
<input type="hidden" name="upload_file_temp" value="">
<input type="hidden" name="upload_file_libs" value="">
<input type="hidden" name="upload_file_height" value="">
<input type="hidden" name="upload_file_width" value="">
<input type="hidden" name="upload_file_aspect" value="">
<input type="hidden" name="upload_file_type" value="">
<input type="hidden" name="logo_salva" value="<?php  echo $this->form_encode_input($this->logo) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_empresa_matriz_NEW'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_empresa_matriz_NEW'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="50%">
 <tr>
  <td>
  <div class="scFormBorder" style="<?php echo (isset($remove_border) ? $remove_border : ''); ?>">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Empresa matriz"; } else { echo "Empresa matriz"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_empresa_matriz_NEW_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_empresa_matriz_NEW_form0' => array(
            'title' => "INFORMACIÓN GENERAL",
            'class' => empty($nmgp_num_form) || $nmgp_num_form == "form_empresa_matriz_NEW_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_empresa_matriz_NEW_form1' => array(
            'title' => "PARAMETRIZACIÓN",
            'class' => $nmgp_num_form == "form_empresa_matriz_NEW_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_empresa_matriz_NEW_form2' => array(
            'title' => "CLASIFICACIÓN DE CLIENTES",
            'class' => $nmgp_num_form == "form_empresa_matriz_NEW_form2" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACIÓN GENERAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_matriz_NEW_form0']['class'] = 'scTabInactive';
                        }
                        if ('PARAMETRIZACIÓN' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_matriz_NEW_form1']['class'] = 'scTabInactive';
                        }
                        if ('CLASIFICACIÓN DE CLIENTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_empresa_matriz_NEW_form2']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_empresa_matriz_NEW_form0"]['class'];
?>
   <li id="id_form_empresa_matriz_NEW_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_matriz_NEW_form0')">
     INFORMACIÓN GENERAL
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empresa_matriz_NEW_form1"]['class'];
?>
   <li id="id_form_empresa_matriz_NEW_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_matriz_NEW_form1')">
     PARAMETRIZACIÓN
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_empresa_matriz_NEW_form2"]['class'];
?>
   <li id="id_form_empresa_matriz_NEW_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_empresa_matriz_NEW_form2')">
     CLASIFICACIÓN DE CLIENTES
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_empresa_matriz_NEW_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><input type="hidden" name="logo_ul_name" id="id_sc_field_logo_ul_name" value="<?php echo $this->form_encode_input($this->logo_ul_name);?>">
<input type="hidden" name="logo_ul_type" id="id_sc_field_logo_ul_type" value="<?php echo $this->form_encode_input($this->logo_ul_type);?>">
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['razonsocial']))
    {
        $this->nm_new_label['razonsocial'] = "Razon Social";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $razonsocial = $this->razonsocial;
   $sStyleHidden_razonsocial = '';
   if (isset($this->nmgp_cmp_hidden['razonsocial']) && $this->nmgp_cmp_hidden['razonsocial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['razonsocial']);
       $sStyleHidden_razonsocial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_razonsocial = 'display: none;';
   $sStyleReadInp_razonsocial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['razonsocial']) && $this->nmgp_cmp_readonly['razonsocial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['razonsocial']);
       $sStyleReadLab_razonsocial = '';
       $sStyleReadInp_razonsocial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['razonsocial']) && $this->nmgp_cmp_hidden['razonsocial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_razonsocial_line" id="hidden_field_data_razonsocial" style="<?php echo $sStyleHidden_razonsocial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razonsocial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_razonsocial_label" style=""><span id="id_label_razonsocial"><?php echo $this->nm_new_label['razonsocial']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['razonsocial']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['razonsocial'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razonsocial"]) &&  $this->nmgp_cmp_readonly["razonsocial"] == "on") { 

 ?>
<input type="hidden" name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) . "\">" . $razonsocial . ""; ?>
<?php } else { ?>
<span id="id_read_on_razonsocial" class="sc-ui-readonly-razonsocial css_razonsocial_line" style="<?php echo $sStyleReadLab_razonsocial; ?>"><?php echo $this->form_format_readonly("razonsocial", $this->form_encode_input($this->razonsocial)); ?></span><span id="id_read_off_razonsocial" class="css_read_off_razonsocial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_razonsocial; ?>">
 <input class="sc-js-input scFormObjectOdd css_razonsocial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_razonsocial" type=text name="razonsocial" value="<?php echo $this->form_encode_input($razonsocial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razonsocial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razonsocial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['nomcomercial']))
    {
        $this->nm_new_label['nomcomercial'] = "Nombre Comercial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nomcomercial = $this->nomcomercial;
   $sStyleHidden_nomcomercial = '';
   if (isset($this->nmgp_cmp_hidden['nomcomercial']) && $this->nmgp_cmp_hidden['nomcomercial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nomcomercial']);
       $sStyleHidden_nomcomercial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nomcomercial = 'display: none;';
   $sStyleReadInp_nomcomercial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nomcomercial']) && $this->nmgp_cmp_readonly['nomcomercial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nomcomercial']);
       $sStyleReadLab_nomcomercial = '';
       $sStyleReadInp_nomcomercial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nomcomercial']) && $this->nmgp_cmp_hidden['nomcomercial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nomcomercial_line" id="hidden_field_data_nomcomercial" style="<?php echo $sStyleHidden_nomcomercial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nomcomercial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nomcomercial_label" style=""><span id="id_label_nomcomercial"><?php echo $this->nm_new_label['nomcomercial']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nomcomercial"]) &&  $this->nmgp_cmp_readonly["nomcomercial"] == "on") { 

 ?>
<input type="hidden" name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) . "\">" . $nomcomercial . ""; ?>
<?php } else { ?>
<span id="id_read_on_nomcomercial" class="sc-ui-readonly-nomcomercial css_nomcomercial_line" style="<?php echo $sStyleReadLab_nomcomercial; ?>"><?php echo $this->form_format_readonly("nomcomercial", $this->form_encode_input($this->nomcomercial)); ?></span><span id="id_read_off_nomcomercial" class="css_read_off_nomcomercial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nomcomercial; ?>">
 <input class="sc-js-input scFormObjectOdd css_nomcomercial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nomcomercial" type=text name="nomcomercial" value="<?php echo $this->form_encode_input($nomcomercial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nomcomercial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nomcomercial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_razonsocial_dumb = ('' == $sStyleHidden_razonsocial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_razonsocial_dumb" style="<?php echo $sStyleHidden_razonsocial_dumb; ?>"></TD>
<?php $sStyleHidden_nomcomercial_dumb = ('' == $sStyleHidden_nomcomercial) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nomcomercial_dumb" style="<?php echo $sStyleHidden_nomcomercial_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nit']))
    {
        $this->nm_new_label['nit'] = "NIT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nit = $this->nit;
   $sStyleHidden_nit = '';
   if (isset($this->nmgp_cmp_hidden['nit']) && $this->nmgp_cmp_hidden['nit'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nit']);
       $sStyleHidden_nit = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nit = 'display: none;';
   $sStyleReadInp_nit = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nit']) && $this->nmgp_cmp_readonly['nit'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nit']);
       $sStyleReadLab_nit = '';
       $sStyleReadInp_nit = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nit']) && $this->nmgp_cmp_hidden['nit'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nit" value="<?php echo $this->form_encode_input($nit) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nit_line" id="hidden_field_data_nit" style="<?php echo $sStyleHidden_nit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nit_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nit_label" style=""><span id="id_label_nit"><?php echo $this->nm_new_label['nit']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['nit']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['nit'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nit"]) &&  $this->nmgp_cmp_readonly["nit"] == "on") { 

 ?>
<input type="hidden" name="nit" value="<?php echo $this->form_encode_input($nit) . "\">" . $nit . ""; ?>
<?php } else { ?>
<span id="id_read_on_nit" class="sc-ui-readonly-nit css_nit_line" style="<?php echo $sStyleReadLab_nit; ?>"><?php echo $this->form_format_readonly("nit", $this->form_encode_input($this->nit)); ?></span><span id="id_read_off_nit" class="css_read_off_nit<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nit; ?>">
 <input class="sc-js-input scFormObjectOdd css_nit_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nit" type=text name="nit" value="<?php echo $this->form_encode_input($nit) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("0123456789") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['digito_v']))
    {
        $this->nm_new_label['digito_v'] = "DV";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $digito_v = $this->digito_v;
   $sStyleHidden_digito_v = '';
   if (isset($this->nmgp_cmp_hidden['digito_v']) && $this->nmgp_cmp_hidden['digito_v'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['digito_v']);
       $sStyleHidden_digito_v = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_digito_v = 'display: none;';
   $sStyleReadInp_digito_v = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['digito_v']) && $this->nmgp_cmp_readonly['digito_v'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['digito_v']);
       $sStyleReadLab_digito_v = '';
       $sStyleReadInp_digito_v = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['digito_v']) && $this->nmgp_cmp_hidden['digito_v'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="digito_v" value="<?php echo $this->form_encode_input($digito_v) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_digito_v_line" id="hidden_field_data_digito_v" style="<?php echo $sStyleHidden_digito_v; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_digito_v_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_digito_v_label" style=""><span id="id_label_digito_v"><?php echo $this->nm_new_label['digito_v']; ?></span></span><br><input type="hidden" name="digito_v" value="<?php echo $this->form_encode_input($digito_v); ?>"><span id="id_ajax_label_digito_v"><?php echo nl2br($digito_v); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_digito_v_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_digito_v_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_nit_dumb = ('' == $sStyleHidden_nit) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nit_dumb" style="<?php echo $sStyleHidden_nit_dumb; ?>"></TD>
<?php $sStyleHidden_digito_v_dumb = ('' == $sStyleHidden_digito_v) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_digito_v_dumb" style="<?php echo $sStyleHidden_digito_v_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['regimen']))
   {
       $this->nm_new_label['regimen'] = "Regimen";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $regimen = $this->regimen;
   $sStyleHidden_regimen = '';
   if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['regimen']);
       $sStyleHidden_regimen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_regimen = 'display: none;';
   $sStyleReadInp_regimen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['regimen']) && $this->nmgp_cmp_readonly['regimen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['regimen']);
       $sStyleReadLab_regimen = '';
       $sStyleReadInp_regimen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="regimen" value="<?php echo $this->form_encode_input($this->regimen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_regimen_line" id="hidden_field_data_regimen" style="<?php echo $sStyleHidden_regimen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_regimen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_regimen_label" style=""><span id="id_label_regimen"><?php echo $this->nm_new_label['regimen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["regimen"]) &&  $this->nmgp_cmp_readonly["regimen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $cambio_sub_val_str = "";
   if (!empty($this->cambio_sub))
   {
       if (is_array($this->cambio_sub))
       {
           $Tmp_array = $this->cambio_sub;
       }
       else
       {
           $Tmp_array = explode(";", $this->cambio_sub);
       }
       $cambio_sub_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cambio_sub_val_str)
          {
             $cambio_sub_val_str .= ", ";
          }
          $cambio_sub_val_str .= $Tmp_val_cmp;
       }
   }
   $control_caja_val_str = "";
   if (!empty($this->control_caja))
   {
       if (is_array($this->control_caja))
       {
           $Tmp_array = $this->control_caja;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_caja);
       }
       $control_caja_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_caja_val_str)
          {
             $control_caja_val_str .= ", ";
          }
          $control_caja_val_str .= $Tmp_val_cmp;
       }
   }
   $par_resolucion_val_str = "";
   if (!empty($this->par_resolucion))
   {
       if (is_array($this->par_resolucion))
       {
           $Tmp_array = $this->par_resolucion;
       }
       else
       {
           $Tmp_array = explode(";", $this->par_resolucion);
       }
       $par_resolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $par_resolucion_val_str)
          {
             $par_resolucion_val_str .= ", ";
          }
          $par_resolucion_val_str .= $Tmp_val_cmp;
       }
   }
   $calcular_diferencia_precio_oc_val_str = "";
   if (!empty($this->calcular_diferencia_precio_oc))
   {
       if (is_array($this->calcular_diferencia_precio_oc))
       {
           $Tmp_array = $this->calcular_diferencia_precio_oc;
       }
       else
       {
           $Tmp_array = explode(";", $this->calcular_diferencia_precio_oc);
       }
       $calcular_diferencia_precio_oc_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $calcular_diferencia_precio_oc_val_str)
          {
             $calcular_diferencia_precio_oc_val_str .= ", ";
          }
          $calcular_diferencia_precio_oc_val_str .= $Tmp_val_cmp;
       }
   }
   $control_exi_cotizacion_val_str = "";
   if (!empty($this->control_exi_cotizacion))
   {
       if (is_array($this->control_exi_cotizacion))
       {
           $Tmp_array = $this->control_exi_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_exi_cotizacion);
       }
       $control_exi_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_exi_cotizacion_val_str)
          {
             $control_exi_cotizacion_val_str .= ", ";
          }
          $control_exi_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $egreso_dev_val_str = "";
   if (!empty($this->egreso_dev))
   {
       if (is_array($this->egreso_dev))
       {
           $Tmp_array = $this->egreso_dev;
       }
       else
       {
           $Tmp_array = explode(";", $this->egreso_dev);
       }
       $egreso_dev_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $egreso_dev_val_str)
          {
             $egreso_dev_val_str .= ", ";
          }
          $egreso_dev_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'][] = $rs->fields[0];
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
   $regimen_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="regimen" value="<?php echo $this->form_encode_input($regimen) . "\">" . $regimen_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_regimen();
   $x = 0 ; 
   $regimen_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($regimen_look))
          {
              $regimen_look = $this->regimen;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_regimen\" class=\"css_regimen_line\" style=\"" .  $sStyleReadLab_regimen . "\">" . $this->form_format_readonly("regimen", $this->form_encode_input($regimen_look)) . "</span><span id=\"id_read_off_regimen\" class=\"css_read_off_regimen" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_regimen . "\">";
   echo " <span id=\"idAjaxSelect_regimen\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_regimen_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_regimen\" name=\"regimen\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_regimen'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->regimen) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->regimen)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_regimen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_regimen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['clase_contribuyente']))
   {
       $this->nm_new_label['clase_contribuyente'] = "Clase Contribuyente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $clase_contribuyente = $this->clase_contribuyente;
   $sStyleHidden_clase_contribuyente = '';
   if (isset($this->nmgp_cmp_hidden['clase_contribuyente']) && $this->nmgp_cmp_hidden['clase_contribuyente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['clase_contribuyente']);
       $sStyleHidden_clase_contribuyente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_clase_contribuyente = 'display: none;';
   $sStyleReadInp_clase_contribuyente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['clase_contribuyente']) && $this->nmgp_cmp_readonly['clase_contribuyente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['clase_contribuyente']);
       $sStyleReadLab_clase_contribuyente = '';
       $sStyleReadInp_clase_contribuyente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['clase_contribuyente']) && $this->nmgp_cmp_hidden['clase_contribuyente'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="clase_contribuyente" value="<?php echo $this->form_encode_input($this->clase_contribuyente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_clase_contribuyente_line" id="hidden_field_data_clase_contribuyente" style="<?php echo $sStyleHidden_clase_contribuyente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_clase_contribuyente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_clase_contribuyente_label" style=""><span id="id_label_clase_contribuyente"><?php echo $this->nm_new_label['clase_contribuyente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["clase_contribuyente"]) &&  $this->nmgp_cmp_readonly["clase_contribuyente"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $cambio_sub_val_str = "";
   if (!empty($this->cambio_sub))
   {
       if (is_array($this->cambio_sub))
       {
           $Tmp_array = $this->cambio_sub;
       }
       else
       {
           $Tmp_array = explode(";", $this->cambio_sub);
       }
       $cambio_sub_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cambio_sub_val_str)
          {
             $cambio_sub_val_str .= ", ";
          }
          $cambio_sub_val_str .= $Tmp_val_cmp;
       }
   }
   $control_caja_val_str = "";
   if (!empty($this->control_caja))
   {
       if (is_array($this->control_caja))
       {
           $Tmp_array = $this->control_caja;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_caja);
       }
       $control_caja_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_caja_val_str)
          {
             $control_caja_val_str .= ", ";
          }
          $control_caja_val_str .= $Tmp_val_cmp;
       }
   }
   $par_resolucion_val_str = "";
   if (!empty($this->par_resolucion))
   {
       if (is_array($this->par_resolucion))
       {
           $Tmp_array = $this->par_resolucion;
       }
       else
       {
           $Tmp_array = explode(";", $this->par_resolucion);
       }
       $par_resolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $par_resolucion_val_str)
          {
             $par_resolucion_val_str .= ", ";
          }
          $par_resolucion_val_str .= $Tmp_val_cmp;
       }
   }
   $calcular_diferencia_precio_oc_val_str = "";
   if (!empty($this->calcular_diferencia_precio_oc))
   {
       if (is_array($this->calcular_diferencia_precio_oc))
       {
           $Tmp_array = $this->calcular_diferencia_precio_oc;
       }
       else
       {
           $Tmp_array = explode(";", $this->calcular_diferencia_precio_oc);
       }
       $calcular_diferencia_precio_oc_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $calcular_diferencia_precio_oc_val_str)
          {
             $calcular_diferencia_precio_oc_val_str .= ", ";
          }
          $calcular_diferencia_precio_oc_val_str .= $Tmp_val_cmp;
       }
   }
   $control_exi_cotizacion_val_str = "";
   if (!empty($this->control_exi_cotizacion))
   {
       if (is_array($this->control_exi_cotizacion))
       {
           $Tmp_array = $this->control_exi_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_exi_cotizacion);
       }
       $control_exi_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_exi_cotizacion_val_str)
          {
             $control_exi_cotizacion_val_str .= ", ";
          }
          $control_exi_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $egreso_dev_val_str = "";
   if (!empty($this->egreso_dev))
   {
       if (is_array($this->egreso_dev))
       {
           $Tmp_array = $this->egreso_dev;
       }
       else
       {
           $Tmp_array = explode(";", $this->egreso_dev);
       }
       $egreso_dev_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $egreso_dev_val_str)
          {
             $egreso_dev_val_str .= ", ";
          }
          $egreso_dev_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM clase_contribuyente  ORDER BY descripcion";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'][] = $rs->fields[0];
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
   $clase_contribuyente_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->clase_contribuyente_1))
          {
              foreach ($this->clase_contribuyente_1 as $tmp_clase_contribuyente)
              {
                  if (trim($tmp_clase_contribuyente) === trim($cadaselect[1])) { $clase_contribuyente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->clase_contribuyente) === trim($cadaselect[1])) { $clase_contribuyente_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="clase_contribuyente" value="<?php echo $this->form_encode_input($clase_contribuyente) . "\">" . $clase_contribuyente_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_clase_contribuyente();
   $x = 0 ; 
   $clase_contribuyente_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->clase_contribuyente_1))
          {
              foreach ($this->clase_contribuyente_1 as $tmp_clase_contribuyente)
              {
                  if (trim($tmp_clase_contribuyente) === trim($cadaselect[1])) { $clase_contribuyente_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->clase_contribuyente) === trim($cadaselect[1])) { $clase_contribuyente_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($clase_contribuyente_look))
          {
              $clase_contribuyente_look = $this->clase_contribuyente;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_clase_contribuyente\" class=\"css_clase_contribuyente_line\" style=\"" .  $sStyleReadLab_clase_contribuyente . "\">" . $this->form_format_readonly("clase_contribuyente", $this->form_encode_input($clase_contribuyente_look)) . "</span><span id=\"id_read_off_clase_contribuyente\" class=\"css_read_off_clase_contribuyente" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_clase_contribuyente . "\">";
   echo " <span id=\"idAjaxSelect_clase_contribuyente\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_clase_contribuyente_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_clase_contribuyente\" name=\"clase_contribuyente\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_clase_contribuyente'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->clase_contribuyente) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->clase_contribuyente)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_clase_contribuyente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_clase_contribuyente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_regimen_dumb = ('' == $sStyleHidden_regimen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_regimen_dumb" style="<?php echo $sStyleHidden_regimen_dumb; ?>"></TD>
<?php $sStyleHidden_clase_contribuyente_dumb = ('' == $sStyleHidden_clase_contribuyente) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_clase_contribuyente_dumb" style="<?php echo $sStyleHidden_clase_contribuyente_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nemonico']))
    {
        $this->nm_new_label['nemonico'] = "Nemonico";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nemonico = $this->nemonico;
   $sStyleHidden_nemonico = '';
   if (isset($this->nmgp_cmp_hidden['nemonico']) && $this->nmgp_cmp_hidden['nemonico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nemonico']);
       $sStyleHidden_nemonico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nemonico = 'display: none;';
   $sStyleReadInp_nemonico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nemonico']) && $this->nmgp_cmp_readonly['nemonico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nemonico']);
       $sStyleReadLab_nemonico = '';
       $sStyleReadInp_nemonico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nemonico']) && $this->nmgp_cmp_hidden['nemonico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nemonico" value="<?php echo $this->form_encode_input($nemonico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nemonico_line" id="hidden_field_data_nemonico" style="<?php echo $sStyleHidden_nemonico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nemonico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nemonico_label" style=""><span id="id_label_nemonico"><?php echo $this->nm_new_label['nemonico']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['nemonico']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['nemonico'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nemonico"]) &&  $this->nmgp_cmp_readonly["nemonico"] == "on") { 

 ?>
<input type="hidden" name="nemonico" value="<?php echo $this->form_encode_input($nemonico) . "\">" . $nemonico . ""; ?>
<?php } else { ?>
<span id="id_read_on_nemonico" class="sc-ui-readonly-nemonico css_nemonico_line" style="<?php echo $sStyleReadLab_nemonico; ?>"><?php echo $this->form_format_readonly("nemonico", $this->form_encode_input($this->nemonico)); ?></span><span id="id_read_off_nemonico" class="css_read_off_nemonico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nemonico; ?>">
 <input class="sc-js-input scFormObjectOdd css_nemonico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nemonico" type=text name="nemonico" value="<?php echo $this->form_encode_input($nemonico) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> maxlength=3 alt="{datatype: 'text', maxLength: 3, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nemonico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nemonico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['direccion']))
    {
        $this->nm_new_label['direccion'] = "Dirección";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $direccion = $this->direccion;
   $sStyleHidden_direccion = '';
   if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['direccion']);
       $sStyleHidden_direccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_direccion = 'display: none;';
   $sStyleReadInp_direccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['direccion']) && $this->nmgp_cmp_readonly['direccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['direccion']);
       $sStyleReadLab_direccion = '';
       $sStyleReadInp_direccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['direccion']) && $this->nmgp_cmp_hidden['direccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['direccion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['direccion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_nemonico_dumb = ('' == $sStyleHidden_nemonico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_nemonico_dumb" style="<?php echo $sStyleHidden_nemonico_dumb; ?>"></TD>
<?php $sStyleHidden_direccion_dumb = ('' == $sStyleHidden_direccion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_direccion_dumb" style="<?php echo $sStyleHidden_direccion_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telempresa']))
    {
        $this->nm_new_label['telempresa'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telempresa = $this->telempresa;
   $sStyleHidden_telempresa = '';
   if (isset($this->nmgp_cmp_hidden['telempresa']) && $this->nmgp_cmp_hidden['telempresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telempresa']);
       $sStyleHidden_telempresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telempresa = 'display: none;';
   $sStyleReadInp_telempresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telempresa']) && $this->nmgp_cmp_readonly['telempresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telempresa']);
       $sStyleReadLab_telempresa = '';
       $sStyleReadInp_telempresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telempresa']) && $this->nmgp_cmp_hidden['telempresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telempresa" value="<?php echo $this->form_encode_input($telempresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telempresa_line" id="hidden_field_data_telempresa" style="<?php echo $sStyleHidden_telempresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telempresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telempresa_label" style=""><span id="id_label_telempresa"><?php echo $this->nm_new_label['telempresa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['telempresa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['telempresa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telempresa"]) &&  $this->nmgp_cmp_readonly["telempresa"] == "on") { 

 ?>
<input type="hidden" name="telempresa" value="<?php echo $this->form_encode_input($telempresa) . "\">" . $telempresa . ""; ?>
<?php } else { ?>
<span id="id_read_on_telempresa" class="sc-ui-readonly-telempresa css_telempresa_line" style="<?php echo $sStyleReadLab_telempresa; ?>"><?php echo $this->form_format_readonly("telempresa", $this->form_encode_input($this->telempresa)); ?></span><span id="id_read_off_telempresa" class="css_read_off_telempresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telempresa; ?>">
 <input class="sc-js-input scFormObjectOdd css_telempresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telempresa" type=text name="telempresa" value="<?php echo $this->form_encode_input($telempresa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> alt="{datatype: 'integer', maxLength: 50, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['telempresa']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['telempresa']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telempresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telempresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['replegal']))
    {
        $this->nm_new_label['replegal'] = "Representante Legal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $replegal = $this->replegal;
   $sStyleHidden_replegal = '';
   if (isset($this->nmgp_cmp_hidden['replegal']) && $this->nmgp_cmp_hidden['replegal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['replegal']);
       $sStyleHidden_replegal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_replegal = 'display: none;';
   $sStyleReadInp_replegal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['replegal']) && $this->nmgp_cmp_readonly['replegal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['replegal']);
       $sStyleReadLab_replegal = '';
       $sStyleReadInp_replegal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['replegal']) && $this->nmgp_cmp_hidden['replegal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="replegal" value="<?php echo $this->form_encode_input($replegal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_replegal_line" id="hidden_field_data_replegal" style="<?php echo $sStyleHidden_replegal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_replegal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_replegal_label" style=""><span id="id_label_replegal"><?php echo $this->nm_new_label['replegal']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['replegal']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['replegal'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["replegal"]) &&  $this->nmgp_cmp_readonly["replegal"] == "on") { 

 ?>
<input type="hidden" name="replegal" value="<?php echo $this->form_encode_input($replegal) . "\">" . $replegal . ""; ?>
<?php } else { ?>
<span id="id_read_on_replegal" class="sc-ui-readonly-replegal css_replegal_line" style="<?php echo $sStyleReadLab_replegal; ?>"><?php echo $this->form_format_readonly("replegal", $this->form_encode_input($this->replegal)); ?></span><span id="id_read_off_replegal" class="css_read_off_replegal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_replegal; ?>">
 <input class="sc-js-input scFormObjectOdd css_replegal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_replegal" type=text name="replegal" value="<?php echo $this->form_encode_input($replegal) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=40"; } ?> maxlength=40 alt="{datatype: 'text', maxLength: 40, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_replegal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_replegal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_telempresa_dumb = ('' == $sStyleHidden_telempresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_telempresa_dumb" style="<?php echo $sStyleHidden_telempresa_dumb; ?>"></TD>
<?php $sStyleHidden_replegal_dumb = ('' == $sStyleHidden_replegal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_replegal_dumb" style="<?php echo $sStyleHidden_replegal_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['departamento']))
    {
        $this->nm_new_label['departamento'] = "Departamento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $departamento = $this->departamento;
   $sStyleHidden_departamento = '';
   if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['departamento']);
       $sStyleHidden_departamento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_departamento = 'display: none;';
   $sStyleReadInp_departamento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['departamento']) && $this->nmgp_cmp_readonly['departamento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['departamento']);
       $sStyleReadLab_departamento = '';
       $sStyleReadInp_departamento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label" style=""><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['departamento']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['departamento'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 

 ?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento . ""; ?>
<?php } else { ?>

<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $cambio_sub_val_str = "";
   if (!empty($this->cambio_sub))
   {
       if (is_array($this->cambio_sub))
       {
           $Tmp_array = $this->cambio_sub;
       }
       else
       {
           $Tmp_array = explode(";", $this->cambio_sub);
       }
       $cambio_sub_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cambio_sub_val_str)
          {
             $cambio_sub_val_str .= ", ";
          }
          $cambio_sub_val_str .= $Tmp_val_cmp;
       }
   }
   $control_caja_val_str = "";
   if (!empty($this->control_caja))
   {
       if (is_array($this->control_caja))
       {
           $Tmp_array = $this->control_caja;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_caja);
       }
       $control_caja_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_caja_val_str)
          {
             $control_caja_val_str .= ", ";
          }
          $control_caja_val_str .= $Tmp_val_cmp;
       }
   }
   $par_resolucion_val_str = "";
   if (!empty($this->par_resolucion))
   {
       if (is_array($this->par_resolucion))
       {
           $Tmp_array = $this->par_resolucion;
       }
       else
       {
           $Tmp_array = explode(";", $this->par_resolucion);
       }
       $par_resolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $par_resolucion_val_str)
          {
             $par_resolucion_val_str .= ", ";
          }
          $par_resolucion_val_str .= $Tmp_val_cmp;
       }
   }
   $calcular_diferencia_precio_oc_val_str = "";
   if (!empty($this->calcular_diferencia_precio_oc))
   {
       if (is_array($this->calcular_diferencia_precio_oc))
       {
           $Tmp_array = $this->calcular_diferencia_precio_oc;
       }
       else
       {
           $Tmp_array = explode(";", $this->calcular_diferencia_precio_oc);
       }
       $calcular_diferencia_precio_oc_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $calcular_diferencia_precio_oc_val_str)
          {
             $calcular_diferencia_precio_oc_val_str .= ", ";
          }
          $calcular_diferencia_precio_oc_val_str .= $Tmp_val_cmp;
       }
   }
   $control_exi_cotizacion_val_str = "";
   if (!empty($this->control_exi_cotizacion))
   {
       if (is_array($this->control_exi_cotizacion))
       {
           $Tmp_array = $this->control_exi_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_exi_cotizacion);
       }
       $control_exi_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_exi_cotizacion_val_str)
          {
             $control_exi_cotizacion_val_str .= ", ";
          }
          $control_exi_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $egreso_dev_val_str = "";
   if (!empty($this->egreso_dev))
   {
       if (is_array($this->egreso_dev))
       {
           $Tmp_array = $this->egreso_dev;
       }
       else
       {
           $Tmp_array = explode(";", $this->egreso_dev);
       }
       $egreso_dev_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $egreso_dev_val_str)
          {
             $egreso_dev_val_str .= ", ";
          }
          $egreso_dev_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->departamento)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : $this->departamento;
?>
<span id="id_read_on_departamento" class="sc-ui-readonly-departamento css_departamento_line" style="<?php echo $sStyleReadLab_departamento; ?>"><?php echo $this->form_format_readonly("departamento", str_replace("<", "&lt;", $departamento_look)); ?></span><span id="id_read_off_departamento" class="css_read_off_departamento<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_departamento; ?>">
 <input class="sc-js-input scFormObjectOdd css_departamento_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_departamento" type=text name="departamento" value="<?php echo $this->form_encode_input($departamento) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['departamento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['departamento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['departamento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['departamento'] = $this->departamento;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("departamento");

   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $cambio_sub_val_str = "";
   if (!empty($this->cambio_sub))
   {
       if (is_array($this->cambio_sub))
       {
           $Tmp_array = $this->cambio_sub;
       }
       else
       {
           $Tmp_array = explode(";", $this->cambio_sub);
       }
       $cambio_sub_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cambio_sub_val_str)
          {
             $cambio_sub_val_str .= ", ";
          }
          $cambio_sub_val_str .= $Tmp_val_cmp;
       }
   }
   $control_caja_val_str = "";
   if (!empty($this->control_caja))
   {
       if (is_array($this->control_caja))
       {
           $Tmp_array = $this->control_caja;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_caja);
       }
       $control_caja_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_caja_val_str)
          {
             $control_caja_val_str .= ", ";
          }
          $control_caja_val_str .= $Tmp_val_cmp;
       }
   }
   $par_resolucion_val_str = "";
   if (!empty($this->par_resolucion))
   {
       if (is_array($this->par_resolucion))
       {
           $Tmp_array = $this->par_resolucion;
       }
       else
       {
           $Tmp_array = explode(";", $this->par_resolucion);
       }
       $par_resolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $par_resolucion_val_str)
          {
             $par_resolucion_val_str .= ", ";
          }
          $par_resolucion_val_str .= $Tmp_val_cmp;
       }
   }
   $calcular_diferencia_precio_oc_val_str = "";
   if (!empty($this->calcular_diferencia_precio_oc))
   {
       if (is_array($this->calcular_diferencia_precio_oc))
       {
           $Tmp_array = $this->calcular_diferencia_precio_oc;
       }
       else
       {
           $Tmp_array = explode(";", $this->calcular_diferencia_precio_oc);
       }
       $calcular_diferencia_precio_oc_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $calcular_diferencia_precio_oc_val_str)
          {
             $calcular_diferencia_precio_oc_val_str .= ", ";
          }
          $calcular_diferencia_precio_oc_val_str .= $Tmp_val_cmp;
       }
   }
   $control_exi_cotizacion_val_str = "";
   if (!empty($this->control_exi_cotizacion))
   {
       if (is_array($this->control_exi_cotizacion))
       {
           $Tmp_array = $this->control_exi_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->control_exi_cotizacion);
       }
       $control_exi_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $control_exi_cotizacion_val_str)
          {
             $control_exi_cotizacion_val_str .= ", ";
          }
          $control_exi_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $egreso_dev_val_str = "";
   if (!empty($this->egreso_dev))
   {
       if (is_array($this->egreso_dev))
       {
           $Tmp_array = $this->egreso_dev;
       }
       else
       {
           $Tmp_array = explode(";", $this->egreso_dev);
       }
       $egreso_dev_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $egreso_dev_val_str)
          {
             $egreso_dev_val_str .= ", ";
          }
          $egreso_dev_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT iddepartamento, nombre FROM departamento WHERE iddepartamento = " . substr($this->Db->qstr($this->departamento), 1, -1) . " ORDER BY nombre";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->departamento)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_departamento'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
$departamento_look = (isset($aLookup[0][$unformatted_value_departamento])) ? $aLookup[0][$unformatted_value_departamento] : '';
?>
<select id="id_ac_departamento" class="scFormObjectOdd sc-ui-autocomp-departamento css_departamento_obj"><?php if ('' != $unformatted_value_departamento) { ?><option value="<?php echo $unformatted_value_departamento ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['municipio']))
    {
        $this->nm_new_label['municipio'] = "Municipio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $municipio = $this->municipio;
   $sStyleHidden_municipio = '';
   if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['municipio']);
       $sStyleHidden_municipio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_municipio = 'display: none;';
   $sStyleReadInp_municipio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['municipio']) && $this->nmgp_cmp_readonly['municipio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['municipio']);
       $sStyleReadLab_municipio = '';
       $sStyleReadInp_municipio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label" style=""><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['municipio']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['municipio'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio"]) &&  $this->nmgp_cmp_readonly["municipio"] == "on") { 

 ?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">" . $municipio . ""; ?>
<?php } else { ?>

<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento = '$this->departamento') AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->municipio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'][] = $rs->fields[0];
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
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : $this->municipio;
?>
<span id="id_read_on_municipio" class="sc-ui-readonly-municipio css_municipio_line" style="<?php echo $sStyleReadLab_municipio; ?>"><?php echo $this->form_format_readonly("municipio", str_replace("<", "&lt;", $municipio_look)); ?></span><span id="id_read_off_municipio" class="css_read_off_municipio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_municipio; ?>">
 <input class="sc-js-input scFormObjectOdd css_municipio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_municipio" type=text name="municipio" value="<?php echo $this->form_encode_input($municipio) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['municipio']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['municipio']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['municipio']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['municipio'] = $this->municipio;
$aLookup = array();
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'] = array(); 
    }

   $old_value_digito_v = $this->digito_v;
   $old_value_telempresa = $this->telempresa;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_uvt_venta = $this->uvt_venta;
   $old_value_cant_uvt = $this->cant_uvt;
   $old_value_factor_seguridad = $this->factor_seguridad;
   $old_value_periodo_dias = $this->periodo_dias;
   $old_value_meses_sugerido = $this->meses_sugerido;
   $old_value_inicio_a = $this->inicio_a;
   $old_value_fin_a = $this->fin_a;
   $old_value_inicio_b = $this->inicio_b;
   $old_value_fin_b = $this->fin_b;
   $old_value_inicio_c = $this->inicio_c;
   $old_value_fin_c = $this->fin_c;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("municipio");

   $unformatted_value_digito_v = $this->digito_v;
   $unformatted_value_telempresa = $this->telempresa;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_uvt_venta = $this->uvt_venta;
   $unformatted_value_cant_uvt = $this->cant_uvt;
   $unformatted_value_factor_seguridad = $this->factor_seguridad;
   $unformatted_value_periodo_dias = $this->periodo_dias;
   $unformatted_value_meses_sugerido = $this->meses_sugerido;
   $unformatted_value_inicio_a = $this->inicio_a;
   $unformatted_value_fin_a = $this->fin_a;
   $unformatted_value_inicio_b = $this->inicio_b;
   $unformatted_value_fin_b = $this->fin_b;
   $unformatted_value_inicio_c = $this->inicio_c;
   $unformatted_value_fin_c = $this->fin_c;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE (iddepartamento = '$this->departamento') AND idmunicipios = " . substr($this->Db->qstr($this->municipio), 1, -1) . " ORDER BY nombremunicipio";

   $this->digito_v = $old_value_digito_v;
   $this->telempresa = $old_value_telempresa;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->uvt_venta = $old_value_uvt_venta;
   $this->cant_uvt = $old_value_cant_uvt;
   $this->factor_seguridad = $old_value_factor_seguridad;
   $this->periodo_dias = $old_value_periodo_dias;
   $this->meses_sugerido = $old_value_meses_sugerido;
   $this->inicio_a = $old_value_inicio_a;
   $this->fin_a = $old_value_fin_a;
   $this->inicio_b = $old_value_inicio_b;
   $this->fin_b = $old_value_fin_b;
   $this->inicio_c = $old_value_inicio_c;
   $this->fin_c = $old_value_fin_c;
   $this->codigoempresa = $old_value_codigoempresa;

   if ('' != $this->municipio)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_municipio'][] = $rs->fields[0];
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
} 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
$municipio_look = (isset($aLookup[0][$unformatted_value_municipio])) ? $aLookup[0][$unformatted_value_municipio] : '';
?>
<select id="id_ac_municipio" class="scFormObjectOdd sc-ui-autocomp-municipio css_municipio_obj"><?php if ('' != $unformatted_value_municipio) { ?><option value="<?php echo $unformatted_value_municipio ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_departamento_dumb = ('' == $sStyleHidden_departamento) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_departamento_dumb" style="<?php echo $sStyleHidden_departamento_dumb; ?>"></TD>
<?php $sStyleHidden_municipio_dumb = ('' == $sStyleHidden_municipio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_municipio_dumb" style="<?php echo $sStyleHidden_municipio_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correo']))
    {
        $this->nm_new_label['correo'] = "E-mail";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correo = $this->correo;
   $sStyleHidden_correo = '';
   if (isset($this->nmgp_cmp_hidden['correo']) && $this->nmgp_cmp_hidden['correo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correo']);
       $sStyleHidden_correo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correo = 'display: none;';
   $sStyleReadInp_correo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correo']) && $this->nmgp_cmp_readonly['correo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correo']);
       $sStyleReadLab_correo = '';
       $sStyleReadInp_correo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correo']) && $this->nmgp_cmp_hidden['correo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correo" value="<?php echo $this->form_encode_input($correo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correo_line" id="hidden_field_data_correo" style="<?php echo $sStyleHidden_correo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correo_label" style=""><span id="id_label_correo"><?php echo $this->nm_new_label['correo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo"]) &&  $this->nmgp_cmp_readonly["correo"] == "on") { 

 ?>
<input type="hidden" name="correo" value="<?php echo $this->form_encode_input($correo) . "\">" . $correo . ""; ?>
<?php } else { ?>
<span id="id_read_on_correo" class="sc-ui-readonly-correo css_correo_line" style="<?php echo $sStyleReadLab_correo; ?>"><?php echo $this->form_format_readonly("correo", $this->form_encode_input($this->correo)); ?></span><span id="id_read_off_correo" class="css_read_off_correo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_correo; ?>">
 <input class="sc-js-input scFormObjectOdd css_correo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_correo" type=text name="correo" value="<?php echo $this->form_encode_input($correo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<span style="display: none"><?php echo nmButtonOutput($this->arr_buttons, "bemail", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "if (document.F1.correo.value != '') {window.open('mailto:' + document.F1.correo.value); }", "correo_mail", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['pagina']))
    {
        $this->nm_new_label['pagina'] = "Pagina Web";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pagina = $this->pagina;
   $sStyleHidden_pagina = '';
   if (isset($this->nmgp_cmp_hidden['pagina']) && $this->nmgp_cmp_hidden['pagina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pagina']);
       $sStyleHidden_pagina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pagina = 'display: none;';
   $sStyleReadInp_pagina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pagina']) && $this->nmgp_cmp_readonly['pagina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pagina']);
       $sStyleReadLab_pagina = '';
       $sStyleReadInp_pagina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pagina']) && $this->nmgp_cmp_hidden['pagina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pagina_line" id="hidden_field_data_pagina" style="<?php echo $sStyleHidden_pagina; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pagina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pagina_label" style=""><span id="id_label_pagina"><?php echo $this->nm_new_label['pagina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pagina"]) &&  $this->nmgp_cmp_readonly["pagina"] == "on") { 

 ?>
<input type="hidden" name="pagina" value="<?php echo $this->form_encode_input($pagina) . "\">" . $pagina . ""; ?>
<?php } else { ?>
<span id="id_read_on_pagina" class="sc-ui-readonly-pagina css_pagina_line" style="<?php echo $sStyleReadLab_pagina; ?>"><?php echo $this->form_format_readonly("pagina", $this->form_encode_input($this->pagina)); ?></span><span id="id_read_off_pagina" class="css_read_off_pagina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pagina; ?>">
 <input class="sc-js-input scFormObjectOdd css_pagina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pagina" type=text name="pagina" value="<?php echo $this->form_encode_input($pagina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >&nbsp;<span style="display: none"><?php echo nmButtonOutput($this->arr_buttons, "blink", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "window.open(nm_link_url(document.F1.pagina.value), '_blank')", "pagina_url", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pagina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pagina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_correo_dumb = ('' == $sStyleHidden_correo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_correo_dumb" style="<?php echo $sStyleHidden_correo_dumb; ?>"></TD>
<?php $sStyleHidden_pagina_dumb = ('' == $sStyleHidden_pagina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pagina_dumb" style="<?php echo $sStyleHidden_pagina_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['control_caja']))
   {
       $this->nm_new_label['control_caja'] = "¿Control de Caja?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_caja = $this->control_caja;
   $sStyleHidden_control_caja = '';
   if (isset($this->nmgp_cmp_hidden['control_caja']) && $this->nmgp_cmp_hidden['control_caja'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_caja']);
       $sStyleHidden_control_caja = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_caja = 'display: none;';
   $sStyleReadInp_control_caja = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_caja']) && $this->nmgp_cmp_readonly['control_caja'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_caja']);
       $sStyleReadLab_control_caja = '';
       $sStyleReadInp_control_caja = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_caja']) && $this->nmgp_cmp_hidden['control_caja'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="control_caja" value="<?php echo $this->form_encode_input($this->control_caja) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->control_caja_1 = explode(";", trim($this->control_caja));
  } 
  else
  {
      if (empty($this->control_caja))
      {
          $this->control_caja_1= array(); 
          $this->control_caja= "";
      } 
      else
      {
          $this->control_caja_1= $this->control_caja; 
          $this->control_caja= ""; 
          foreach ($this->control_caja_1 as $cada_control_caja)
          {
             if (!empty($control_caja))
             {
                 $this->control_caja.= ";"; 
             } 
             $this->control_caja.= $cada_control_caja; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_control_caja_line" id="hidden_field_data_control_caja" style="<?php echo $sStyleHidden_control_caja; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_caja_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_caja_label" style=""><span id="id_label_control_caja"><?php echo $this->nm_new_label['control_caja']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_caja"]) &&  $this->nmgp_cmp_readonly["control_caja"] == "on") { 

$control_caja_look = "";
 if ($this->control_caja == "1") { $control_caja_look .= "" ;} 
 if (empty($control_caja_look)) { $control_caja_look = $this->control_caja; }
?>
<input type="hidden" name="control_caja" value="<?php echo $this->form_encode_input($control_caja) . "\">" . $control_caja_look . ""; ?>
<?php } else { ?>

<?php

$control_caja_look = "";
 if ($this->control_caja == "1") { $control_caja_look .= "" ;} 
 if (empty($control_caja_look)) { $control_caja_look = $this->control_caja; }
?>
<span id="id_read_on_control_caja" class="css_control_caja_line" style="<?php echo $sStyleReadLab_control_caja; ?>"><?php echo $this->form_format_readonly("control_caja", $this->form_encode_input($control_caja_look)); ?></span><span id="id_read_off_control_caja" class="css_read_off_control_caja css_control_caja_line" style="<?php echo $sStyleReadInp_control_caja; ?>"><?php echo "<div id=\"idAjaxCheckbox_control_caja\" style=\"display: inline-block\" class=\"css_control_caja_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_control_caja_line"><?php $tempOptionId = "id-opt-control_caja" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-control_caja sc-ui-checkbox-control_caja" name="control_caja[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_control_caja'][] = '1'; ?>
<?php  if (in_array("1", $this->control_caja_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_caja_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_caja_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['control_exi_cotizacion']))
   {
       $this->nm_new_label['control_exi_cotizacion'] = "Descargue Completo Facturacion Masiva";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $control_exi_cotizacion = $this->control_exi_cotizacion;
   $sStyleHidden_control_exi_cotizacion = '';
   if (isset($this->nmgp_cmp_hidden['control_exi_cotizacion']) && $this->nmgp_cmp_hidden['control_exi_cotizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['control_exi_cotizacion']);
       $sStyleHidden_control_exi_cotizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_control_exi_cotizacion = 'display: none;';
   $sStyleReadInp_control_exi_cotizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['control_exi_cotizacion']) && $this->nmgp_cmp_readonly['control_exi_cotizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['control_exi_cotizacion']);
       $sStyleReadLab_control_exi_cotizacion = '';
       $sStyleReadInp_control_exi_cotizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['control_exi_cotizacion']) && $this->nmgp_cmp_hidden['control_exi_cotizacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="control_exi_cotizacion" value="<?php echo $this->form_encode_input($this->control_exi_cotizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->control_exi_cotizacion_1 = explode(";", trim($this->control_exi_cotizacion));
  } 
  else
  {
      if (empty($this->control_exi_cotizacion))
      {
          $this->control_exi_cotizacion_1= array(); 
      } 
      else
      {
          $this->control_exi_cotizacion_1= $this->control_exi_cotizacion; 
          $this->control_exi_cotizacion= ""; 
          foreach ($this->control_exi_cotizacion_1 as $cada_control_exi_cotizacion)
          {
             if (!empty($control_exi_cotizacion))
             {
                 $this->control_exi_cotizacion.= ";"; 
             } 
             $this->control_exi_cotizacion.= $cada_control_exi_cotizacion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_control_exi_cotizacion_line" id="hidden_field_data_control_exi_cotizacion" style="<?php echo $sStyleHidden_control_exi_cotizacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_control_exi_cotizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_control_exi_cotizacion_label" style=""><span id="id_label_control_exi_cotizacion"><?php echo $this->nm_new_label['control_exi_cotizacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["control_exi_cotizacion"]) &&  $this->nmgp_cmp_readonly["control_exi_cotizacion"] == "on") { 

$control_exi_cotizacion_look = "";
 if (in_array("1", $this->control_exi_cotizacion_1))  { $control_exi_cotizacion_look .= "<br />";} 
?>
<input type="hidden" name="control_exi_cotizacion" value="<?php echo $this->form_encode_input($control_exi_cotizacion) . "\">" . $control_exi_cotizacion_look . ""; ?>
<?php } else { ?>

<?php

$control_exi_cotizacion_look = "";
 if (in_array("1", $this->control_exi_cotizacion_1))  { $control_exi_cotizacion_look .= "<br />";} 
?>
<span id="id_read_on_control_exi_cotizacion" class="css_control_exi_cotizacion_line" style="<?php echo $sStyleReadLab_control_exi_cotizacion; ?>"><?php echo $this->form_format_readonly("control_exi_cotizacion", $this->form_encode_input($control_exi_cotizacion_look)); ?></span><span id="id_read_off_control_exi_cotizacion" class="css_read_off_control_exi_cotizacion css_control_exi_cotizacion_line" style="<?php echo $sStyleReadInp_control_exi_cotizacion; ?>"><?php echo "<div id=\"idAjaxCheckbox_control_exi_cotizacion\" style=\"display: inline-block\" class=\"css_control_exi_cotizacion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_control_exi_cotizacion_line"><?php $tempOptionId = "id-opt-control_exi_cotizacion" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-control_exi_cotizacion sc-ui-checkbox-control_exi_cotizacion" name="control_exi_cotizacion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_control_exi_cotizacion'][] = '1'; ?>
<?php  if (in_array("1", $this->control_exi_cotizacion_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_control_exi_cotizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_control_exi_cotizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_control_caja_dumb = ('' == $sStyleHidden_control_caja) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_control_caja_dumb" style="<?php echo $sStyleHidden_control_caja_dumb; ?>"></TD>
<?php $sStyleHidden_control_exi_cotizacion_dumb = ('' == $sStyleHidden_control_exi_cotizacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_control_exi_cotizacion_dumb" style="<?php echo $sStyleHidden_control_exi_cotizacion_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['uvt_venta']))
    {
        $this->nm_new_label['uvt_venta'] = "Valor UVT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $uvt_venta = $this->uvt_venta;
   $sStyleHidden_uvt_venta = '';
   if (isset($this->nmgp_cmp_hidden['uvt_venta']) && $this->nmgp_cmp_hidden['uvt_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['uvt_venta']);
       $sStyleHidden_uvt_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_uvt_venta = 'display: none;';
   $sStyleReadInp_uvt_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['uvt_venta']) && $this->nmgp_cmp_readonly['uvt_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['uvt_venta']);
       $sStyleReadLab_uvt_venta = '';
       $sStyleReadInp_uvt_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['uvt_venta']) && $this->nmgp_cmp_hidden['uvt_venta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="uvt_venta" value="<?php echo $this->form_encode_input($uvt_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_uvt_venta_line" id="hidden_field_data_uvt_venta" style="<?php echo $sStyleHidden_uvt_venta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_uvt_venta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_uvt_venta_label" style=""><span id="id_label_uvt_venta"><?php echo $this->nm_new_label['uvt_venta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["uvt_venta"]) &&  $this->nmgp_cmp_readonly["uvt_venta"] == "on") { 

 ?>
<input type="hidden" name="uvt_venta" value="<?php echo $this->form_encode_input($uvt_venta) . "\">" . $uvt_venta . ""; ?>
<?php } else { ?>
<span id="id_read_on_uvt_venta" class="sc-ui-readonly-uvt_venta css_uvt_venta_line" style="<?php echo $sStyleReadLab_uvt_venta; ?>"><?php echo $this->form_format_readonly("uvt_venta", $this->form_encode_input($this->uvt_venta)); ?></span><span id="id_read_off_uvt_venta" class="css_read_off_uvt_venta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_uvt_venta; ?>">
 <input class="sc-js-input scFormObjectOdd css_uvt_venta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_uvt_venta" type=text name="uvt_venta" value="<?php echo $this->form_encode_input($uvt_venta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['uvt_venta']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['uvt_venta']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['uvt_venta']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['uvt_venta']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_uvt_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_uvt_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['cant_uvt']))
    {
        $this->nm_new_label['cant_uvt'] = "Cant. UVT Ventas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_uvt = $this->cant_uvt;
   $sStyleHidden_cant_uvt = '';
   if (isset($this->nmgp_cmp_hidden['cant_uvt']) && $this->nmgp_cmp_hidden['cant_uvt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_uvt']);
       $sStyleHidden_cant_uvt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_uvt = 'display: none;';
   $sStyleReadInp_cant_uvt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_uvt']) && $this->nmgp_cmp_readonly['cant_uvt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_uvt']);
       $sStyleReadLab_cant_uvt = '';
       $sStyleReadInp_cant_uvt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_uvt']) && $this->nmgp_cmp_hidden['cant_uvt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_uvt" value="<?php echo $this->form_encode_input($cant_uvt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_uvt_line" id="hidden_field_data_cant_uvt" style="<?php echo $sStyleHidden_cant_uvt; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_uvt_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_uvt_label" style=""><span id="id_label_cant_uvt"><?php echo $this->nm_new_label['cant_uvt']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_uvt"]) &&  $this->nmgp_cmp_readonly["cant_uvt"] == "on") { 

 ?>
<input type="hidden" name="cant_uvt" value="<?php echo $this->form_encode_input($cant_uvt) . "\">" . $cant_uvt . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_uvt" class="sc-ui-readonly-cant_uvt css_cant_uvt_line" style="<?php echo $sStyleReadLab_cant_uvt; ?>"><?php echo $this->form_format_readonly("cant_uvt", $this->form_encode_input($this->cant_uvt)); ?></span><span id="id_read_off_cant_uvt" class="css_read_off_cant_uvt<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_uvt; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_uvt_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_uvt" type=text name="cant_uvt" value="<?php echo $this->form_encode_input($cant_uvt) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_uvt']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_uvt']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_uvt']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_uvt_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_uvt_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_uvt_venta_dumb = ('' == $sStyleHidden_uvt_venta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_uvt_venta_dumb" style="<?php echo $sStyleHidden_uvt_venta_dumb; ?>"></TD>
<?php $sStyleHidden_cant_uvt_dumb = ('' == $sStyleHidden_cant_uvt) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cant_uvt_dumb" style="<?php echo $sStyleHidden_cant_uvt_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['egreso_dev']))
   {
       $this->nm_new_label['egreso_dev'] = "Egreso Devolucion Venta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $egreso_dev = $this->egreso_dev;
   $sStyleHidden_egreso_dev = '';
   if (isset($this->nmgp_cmp_hidden['egreso_dev']) && $this->nmgp_cmp_hidden['egreso_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['egreso_dev']);
       $sStyleHidden_egreso_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_egreso_dev = 'display: none;';
   $sStyleReadInp_egreso_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['egreso_dev']) && $this->nmgp_cmp_readonly['egreso_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['egreso_dev']);
       $sStyleReadLab_egreso_dev = '';
       $sStyleReadInp_egreso_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['egreso_dev']) && $this->nmgp_cmp_hidden['egreso_dev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="egreso_dev" value="<?php echo $this->form_encode_input($this->egreso_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->egreso_dev_1 = explode(";", trim($this->egreso_dev));
  } 
  else
  {
      if (empty($this->egreso_dev))
      {
          $this->egreso_dev_1= array(); 
      } 
      else
      {
          $this->egreso_dev_1= $this->egreso_dev; 
          $this->egreso_dev= ""; 
          foreach ($this->egreso_dev_1 as $cada_egreso_dev)
          {
             if (!empty($egreso_dev))
             {
                 $this->egreso_dev.= ";"; 
             } 
             $this->egreso_dev.= $cada_egreso_dev; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_egreso_dev_line" id="hidden_field_data_egreso_dev" style="<?php echo $sStyleHidden_egreso_dev; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_egreso_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_egreso_dev_label" style=""><span id="id_label_egreso_dev"><?php echo $this->nm_new_label['egreso_dev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["egreso_dev"]) &&  $this->nmgp_cmp_readonly["egreso_dev"] == "on") { 

$egreso_dev_look = "";
 if (in_array("1", $this->egreso_dev_1))  { $egreso_dev_look .= "<br />";} 
?>
<input type="hidden" name="egreso_dev" value="<?php echo $this->form_encode_input($egreso_dev) . "\">" . $egreso_dev_look . ""; ?>
<?php } else { ?>

<?php

$egreso_dev_look = "";
 if (in_array("1", $this->egreso_dev_1))  { $egreso_dev_look .= "<br />";} 
?>
<span id="id_read_on_egreso_dev" class="css_egreso_dev_line" style="<?php echo $sStyleReadLab_egreso_dev; ?>"><?php echo $this->form_format_readonly("egreso_dev", $this->form_encode_input($egreso_dev_look)); ?></span><span id="id_read_off_egreso_dev" class="css_read_off_egreso_dev css_egreso_dev_line" style="<?php echo $sStyleReadInp_egreso_dev; ?>"><?php echo "<div id=\"idAjaxCheckbox_egreso_dev\" style=\"display: inline-block\" class=\"css_egreso_dev_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_egreso_dev_line"><?php $tempOptionId = "id-opt-egreso_dev" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-egreso_dev sc-ui-checkbox-egreso_dev" name="egreso_dev[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_egreso_dev'][] = '1'; ?>
<?php  if (in_array("1", $this->egreso_dev_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_egreso_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_egreso_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_egreso_dev_dumb = ('' == $sStyleHidden_egreso_dev) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_egreso_dev_dumb" style="<?php echo $sStyleHidden_egreso_dev_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lema_empresa']))
    {
        $this->nm_new_label['lema_empresa'] = "Nuestro lema";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lema_empresa = $this->lema_empresa;
   $sStyleHidden_lema_empresa = '';
   if (isset($this->nmgp_cmp_hidden['lema_empresa']) && $this->nmgp_cmp_hidden['lema_empresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lema_empresa']);
       $sStyleHidden_lema_empresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lema_empresa = 'display: none;';
   $sStyleReadInp_lema_empresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lema_empresa']) && $this->nmgp_cmp_readonly['lema_empresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lema_empresa']);
       $sStyleReadLab_lema_empresa = '';
       $sStyleReadInp_lema_empresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lema_empresa']) && $this->nmgp_cmp_hidden['lema_empresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lema_empresa" value="<?php echo $this->form_encode_input($lema_empresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lema_empresa_line" id="hidden_field_data_lema_empresa" style="<?php echo $sStyleHidden_lema_empresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lema_empresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lema_empresa_label" style=""><span id="id_label_lema_empresa"><?php echo $this->nm_new_label['lema_empresa']; ?></span></span><br>
<?php
$lema_empresa_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($lema_empresa));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lema_empresa"]) &&  $this->nmgp_cmp_readonly["lema_empresa"] == "on") { 

 ?>
<input type="hidden" name="lema_empresa" value="<?php echo $this->form_encode_input($lema_empresa) . "\">" . $lema_empresa_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_lema_empresa" class="sc-ui-readonly-lema_empresa css_lema_empresa_line" style="<?php echo $sStyleReadLab_lema_empresa; ?>"><?php echo $this->form_format_readonly("lema_empresa", $this->form_encode_input($lema_empresa_val)); ?></span><span id="id_read_off_lema_empresa" class="css_read_off_lema_empresa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_lema_empresa; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_lema_empresa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="lema_empresa" id="id_sc_field_lema_empresa" rows="3" cols="50"
 alt="{datatype: 'text', maxLength: 80, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $lema_empresa; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lema_empresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lema_empresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lema_empresa_dumb = ('' == $sStyleHidden_lema_empresa) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lema_empresa_dumb" style="<?php echo $sStyleHidden_lema_empresa_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>LOGOTIPO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['logo']))
    {
        $this->nm_new_label['logo'] = "Logo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $logo = $this->logo;
   $sStyleHidden_logo = '';
   if (isset($this->nmgp_cmp_hidden['logo']) && $this->nmgp_cmp_hidden['logo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['logo']);
       $sStyleHidden_logo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_logo = 'display: none;';
   $sStyleReadInp_logo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['logo']) && $this->nmgp_cmp_readonly['logo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['logo']);
       $sStyleReadLab_logo = '';
       $sStyleReadInp_logo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['logo']) && $this->nmgp_cmp_hidden['logo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="logo" value="<?php echo $this->form_encode_input($logo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_logo_line" id="hidden_field_data_logo" style="<?php echo $sStyleHidden_logo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_logo_line" style="vertical-align: top;padding: 0px">
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_logo" => $out_logo); ?><script>var var_ajax_img_logo = '<?php echo $out_logo; ?>';</script><?php if (!empty($out_logo)){ echo "<img id=\"id_ajax_img_logo\" border=\"0\" src=\"$out_logo\"> &nbsp;" . "<span id=\"txt_ajax_img_logo\" style=\"display: none\">" . $this->form_format_readonly("logo", $logo) . "</span>"; if (!empty($logo)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_logo\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_logo\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["logo"]) &&  $this->nmgp_cmp_readonly["logo"] == "on") { 

 ?>
<img id=\"logo_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="logo" value="<?php echo $this->form_encode_input($logo) . "\">" . $logo . ""; ?>
<?php } else { ?>
<span id="id_read_off_logo" class="css_read_off_logo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_logo; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-logo" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_logo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="logo[]" id="id_sc_field_logo" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_logo"<?php if ($this->nmgp_opcao == "novo" || empty($logo)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="logo_limpa" value="<?php echo $logo_limpa . '" '; if ($logo_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="logo_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_img_loader_logo" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_logo" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
<span class="css_logo_label scFormDataHelpOdd">&nbsp;Tamaño recomendado en pixeles (128 x 128)
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_logo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_logo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
