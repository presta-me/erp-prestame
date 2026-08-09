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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " reservas"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " reservas"); } ?></TITLE>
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
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_ant_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_creacion button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_hotel_reservas/form_hotel_reservas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_hotel_reservas_mob_sajax_js.php");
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
    nm_sumario = "[<?php echo substr($this->Ini->Nm_lang['lang_othr_smry_info'], strpos($this->Ini->Nm_lang['lang_othr_smry_info'], "?final?")) ?>]";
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

 function refresh_detail(frame) {
  document.getElementById(frame).contentDocument.location.reload(true);
 } // refresh_detail

 function reset_fields() {
  $('#id_sc_field_ant_tipo_ingreso').val('1');
  $('#id_sc_field_ant_valor').val('');
  $('#id_sc_field_ant_medio_pago_efect').val('');
  $('#id_sc_field_ant_medio_pago_banco').val('');
  $('#id_sc_field_ant_operador').val(0);
  $('#id_sc_field_ant_recibo').val('');
  $('#id_ac_ant_cuenta_banco').val('');
 } // reset_fields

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
     if (F_name == "nombre")
     {
        $('input[name="nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "direccion")
     {
        $('input[name="direccion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="direccion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="direccion"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "email")
     {
        $('input[name="email"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="email"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="email"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "telefono")
     {
        $('input[name="telefono"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="telefono"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="telefono"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_hotel_reservas_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_8").each(function() {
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
    if ("hidden_bloco_5" == block_id) {
      scAjaxDetailHeight("form_hotel_reserva_habitaciones", "500");
    }
    if ("hidden_bloco_6" == block_id) {
      scAjaxDetailHeight("form_hotel_acampannantes", "500");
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


  $(".sc-ui-autocomp-cliente_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cliente_id" != sId ? sId.substr(10) : "";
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
   width: "265px",
   ajax: {
    url: "form_hotel_reservas_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cliente_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "cliente_id" != sId ? sId.substr(10) : "";
   sc_form_hotel_reservas_mob_cliente_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-ant_cuenta_banco", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ant_cuenta_banco" != sId ? sId.substr(16) : "";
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
   width: "300px",
   ajax: {
    url: "form_hotel_reservas_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ant_cuenta_banco",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "ant_cuenta_banco" != sId ? sId.substr(16) : "";
   sc_form_hotel_reservas_mob_ant_cuenta_banco_onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_hotel_reservas']['error_buffer']) && '' != $_SESSION['scriptcase']['form_hotel_reservas']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_hotel_reservas']['error_buffer'];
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
 include_once("form_hotel_reservas_mob_js0.php");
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
               action="form_hotel_reservas_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['insert_validation']; ?>">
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
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_hotel_reservas_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_hotel_reservas_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['anular_reserva'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "anular_reserva", "scBtnFn_anular_reserva()", "scBtnFn_anular_reserva()", "sc_anular_reserva_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_hotel_reservas_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_hotel_reservas_mob_form0' => array(
            'title' => "DATOS BÁSICOS",
            'class' => $nmgp_num_form == "form_hotel_reservas_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_reservas_mob_form1' => array(
            'title' => "HABITACIONES / AMBIENTES",
            'class' => $nmgp_num_form == "form_hotel_reservas_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_reservas_mob_form2' => array(
            'title' => "ACOMPAÑANTES",
            'class' => $nmgp_num_form == "form_hotel_reservas_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_reservas_mob_form3' => array(
            'title' => "ANTICIPOS",
            'class' => $nmgp_num_form == "form_hotel_reservas_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('DATOS BÁSICOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_reservas_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('HABITACIONES / AMBIENTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_reservas_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('ACOMPAÑANTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_reservas_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('ANTICIPOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_reservas_mob_form3']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_hotel_reservas_mob_form0"]['class'];
?>
   <li id="id_form_hotel_reservas_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_reservas_mob_form0')">
     DATOS BÁSICOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_reservas_mob_form1"]['class'];
?>
   <li id="id_form_hotel_reservas_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_reservas_mob_form1')">
     HABITACIONES / AMBIENTES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_reservas_mob_form2"]['class'];
?>
   <li id="id_form_hotel_reservas_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_reservas_mob_form2')">
     ACOMPAÑANTES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_reservas_mob_form3"]['class'];
?>
   <li id="id_form_hotel_reservas_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_reservas_mob_form3')">
     ANTICIPOS
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_hotel_reservas_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "RESERVA No. ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   $sStyleHidden_id = '';
   if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id']);
       $sStyleHidden_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id = 'display: none;';
   $sStyleReadInp_id = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["id"]) &&  $this->nmgp_cmp_readonly["id"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id']);
       $sStyleReadLab_id = '';
       $sStyleReadInp_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id']) && $this->nmgp_cmp_hidden['id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_label" style=""><span id="id_label_id"><?php echo $this->nm_new_label['id']; ?></span></span><br><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_format_readonly("id", $this->form_encode_input($this->id)); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
<?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_id_dumb = ('' == $sStyleHidden_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_dumb" style="<?php echo $sStyleHidden_id_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información del cliente<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente_id']))
    {
        $this->nm_new_label['cliente_id'] = "Identificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cliente_id = $this->cliente_id;
   $sStyleHidden_cliente_id = '';
   if (isset($this->nmgp_cmp_hidden['cliente_id']) && $this->nmgp_cmp_hidden['cliente_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cliente_id']);
       $sStyleHidden_cliente_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cliente_id = 'display: none;';
   $sStyleReadInp_cliente_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cliente_id']) && $this->nmgp_cmp_readonly['cliente_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cliente_id']);
       $sStyleReadLab_cliente_id = '';
       $sStyleReadInp_cliente_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cliente_id']) && $this->nmgp_cmp_hidden['cliente_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cliente_id_line" id="hidden_field_data_cliente_id" style="<?php echo $sStyleHidden_cliente_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cliente_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cliente_id_label" style=""><span id="id_label_cliente_id"><?php echo $this->nm_new_label['cliente_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['cliente_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['cliente_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cliente_id"]) &&  $this->nmgp_cmp_readonly["cliente_id"] == "on") { 

 ?>
<input type="hidden" name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) . "\">" . $cliente_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['cliente_id'] = $this->cliente_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   if ('' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : $this->cliente_id;
$cliente_id_look = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : $this->cliente_id;
?>
<span id="id_read_on_cliente_id" class="sc-ui-readonly-cliente_id css_cliente_id_line" style="<?php echo $sStyleReadLab_cliente_id; ?>"><?php echo $this->form_format_readonly("cliente_id", str_replace("<", "&lt;", $cliente_id_look)); ?></span><span id="id_read_off_cliente_id" class="css_read_off_cliente_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cliente_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_cliente_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cliente_id" type=text name="cliente_id" value="<?php echo $this->form_encode_input($cliente_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cliente_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cliente_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cliente_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente_id'] = $this->cliente_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->cliente_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   if ('' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id && '' != $this->cliente_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : '';
$cliente_id_look = (isset($aLookup[0][$unformatted_value_cliente_id])) ? $aLookup[0][$unformatted_value_cliente_id] : '';
?>
<select id="id_ac_cliente_id" class="scFormObjectOdd sc-ui-autocomp-cliente_id css_cliente_id_obj"><?php if ('' != $unformatted_value_cliente_id) { ?><option value="<?php echo $unformatted_value_cliente_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select>
<?php
   if (isset($this->Ini->sc_lig_md5["form_clientes"]) && $this->Ini->sc_lig_md5["form_clientes"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_hotel_reservas_mob_lkpedt_refresh_cliente_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_reservas_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_hotel_reservas_mob_lkpedt_refresh_cliente_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_cliente_id", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_clientes_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_hotel_reservas_mob&KeepThis=true&TB_iframe=true&height=550&width=1200&modal=true", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cliente_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cliente_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre']))
    {
        $this->nm_new_label['nombre'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre = $this->nombre;
   $sStyleHidden_nombre = '';
   if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre']);
       $sStyleHidden_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre = 'display: none;';
   $sStyleReadInp_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre']) && $this->nmgp_cmp_readonly['nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre']);
       $sStyleReadLab_nombre = '';
       $sStyleReadInp_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre']) && $this->nmgp_cmp_hidden['nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_line" id="hidden_field_data_nombre" style="<?php echo $sStyleHidden_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_label" style=""><span id="id_label_nombre"><?php echo $this->nm_new_label['nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre"]) &&  $this->nmgp_cmp_readonly["nombre"] == "on") { 

 ?>
<input type="hidden" name="nombre" value="<?php echo $this->form_encode_input($nombre) . "\">" . $nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre" class="sc-ui-readonly-nombre css_nombre_line" style="<?php echo $sStyleReadLab_nombre; ?>"><?php echo $this->form_format_readonly("nombre", $this->form_encode_input($this->nombre)); ?></span><span id="id_read_off_nombre" class="css_read_off_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre" type=text name="nombre" value="<?php echo $this->form_encode_input($nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label" style=""><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_format_readonly("direccion", $this->form_encode_input($this->direccion)); ?></span><span id="id_read_off_direccion" class="css_read_off_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['email']))
    {
        $this->nm_new_label['email'] = "Email";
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

    <TD class="scFormDataOdd css_email_line" id="hidden_field_data_email" style="<?php echo $sStyleHidden_email; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_email_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_email_label" style=""><span id="id_label_email"><?php echo $this->nm_new_label['email']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["email"]) &&  $this->nmgp_cmp_readonly["email"] == "on") { 

 ?>
<input type="hidden" name="email" value="<?php echo $this->form_encode_input($email) . "\">" . $email . ""; ?>
<?php } else { ?>
<span id="id_read_on_email" class="sc-ui-readonly-email css_email_line" style="<?php echo $sStyleReadLab_email; ?>"><?php echo $this->form_format_readonly("email", $this->form_encode_input($this->email)); ?></span><span id="id_read_off_email" class="css_read_off_email<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_email_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_email" type=text name="email" value="<?php echo $this->form_encode_input($email) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_email_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_email_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono']))
    {
        $this->nm_new_label['telefono'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono = $this->telefono;
   $sStyleHidden_telefono = '';
   if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono']);
       $sStyleHidden_telefono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono = 'display: none;';
   $sStyleReadInp_telefono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono']) && $this->nmgp_cmp_readonly['telefono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono']);
       $sStyleReadLab_telefono = '';
       $sStyleReadInp_telefono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono']) && $this->nmgp_cmp_hidden['telefono'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_line" id="hidden_field_data_telefono" style="<?php echo $sStyleHidden_telefono; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_label" style=""><span id="id_label_telefono"><?php echo $this->nm_new_label['telefono']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono"]) &&  $this->nmgp_cmp_readonly["telefono"] == "on") { 

 ?>
<input type="hidden" name="telefono" value="<?php echo $this->form_encode_input($telefono) . "\">" . $telefono . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono" class="sc-ui-readonly-telefono css_telefono_line" style="<?php echo $sStyleReadLab_telefono; ?>"><?php echo $this->form_format_readonly("telefono", $this->form_encode_input($this->telefono)); ?></span><span id="id_read_off_telefono" class="css_read_off_telefono<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telefono" type=text name="telefono" value="<?php echo $this->form_encode_input($telefono) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=32 alt="{datatype: 'mask', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', maskList: '999 999 9999', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['en_grupos']))
   {
       $this->nm_new_label['en_grupos'] = "¿Grupos?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $en_grupos = $this->en_grupos;
   $sStyleHidden_en_grupos = '';
   if (isset($this->nmgp_cmp_hidden['en_grupos']) && $this->nmgp_cmp_hidden['en_grupos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['en_grupos']);
       $sStyleHidden_en_grupos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_en_grupos = 'display: none;';
   $sStyleReadInp_en_grupos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['en_grupos']) && $this->nmgp_cmp_readonly['en_grupos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['en_grupos']);
       $sStyleReadLab_en_grupos = '';
       $sStyleReadInp_en_grupos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['en_grupos']) && $this->nmgp_cmp_hidden['en_grupos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="en_grupos" value="<?php echo $this->form_encode_input($this->en_grupos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->en_grupos_1 = explode(";", trim($this->en_grupos));
  } 
  else
  {
      if (empty($this->en_grupos))
      {
          $this->en_grupos_1= array(); 
      } 
      else
      {
          $this->en_grupos_1= $this->en_grupos; 
          $this->en_grupos= ""; 
          foreach ($this->en_grupos_1 as $cada_en_grupos)
          {
             if (!empty($en_grupos))
             {
                 $this->en_grupos.= ";"; 
             } 
             $this->en_grupos.= $cada_en_grupos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_en_grupos_line" id="hidden_field_data_en_grupos" style="<?php echo $sStyleHidden_en_grupos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_en_grupos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_en_grupos_label" style=""><span id="id_label_en_grupos"><?php echo $this->nm_new_label['en_grupos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["en_grupos"]) &&  $this->nmgp_cmp_readonly["en_grupos"] == "on") { 

$en_grupos_look = "";
 if (in_array("1", $this->en_grupos_1))  { $en_grupos_look .= "<br />";} 
?>
<input type="hidden" name="en_grupos" value="<?php echo $this->form_encode_input($en_grupos) . "\">" . $en_grupos_look . ""; ?>
<?php } else { ?>

<?php

$en_grupos_look = "";
 if (in_array("1", $this->en_grupos_1))  { $en_grupos_look .= "<br />";} 
?>
<span id="id_read_on_en_grupos" class="css_en_grupos_line" style="<?php echo $sStyleReadLab_en_grupos; ?>"><?php echo $this->form_format_readonly("en_grupos", $this->form_encode_input($en_grupos_look)); ?></span><span id="id_read_off_en_grupos" class="css_read_off_en_grupos css_en_grupos_line" style="<?php echo $sStyleReadInp_en_grupos; ?>"><?php echo "<div id=\"idAjaxCheckbox_en_grupos\" style=\"display: inline-block\" class=\"css_en_grupos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_en_grupos_line"><?php $tempOptionId = "id-opt-en_grupos" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-en_grupos sc-ui-checkbox-en_grupos" name="en_grupos[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_en_grupos'][] = '1'; ?>
<?php  if (in_array("1", $this->en_grupos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_en_grupos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_en_grupos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_en_grupos_dumb = ('' == $sStyleHidden_en_grupos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_en_grupos_dumb" style="<?php echo $sStyleHidden_en_grupos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información de la reserva<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_hora']))
    {
        $this->nm_new_label['fecha_hora'] = "Fecha de ingreso y salida";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_hora = $this->fecha_hora;
   $sStyleHidden_fecha_hora = '';
   if (isset($this->nmgp_cmp_hidden['fecha_hora']) && $this->nmgp_cmp_hidden['fecha_hora'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_hora']);
       $sStyleHidden_fecha_hora = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_hora = 'display: none;';
   $sStyleReadInp_fecha_hora = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_hora']) && $this->nmgp_cmp_readonly['fecha_hora'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_hora']);
       $sStyleReadLab_fecha_hora = '';
       $sStyleReadInp_fecha_hora = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_hora']) && $this->nmgp_cmp_hidden['fecha_hora'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_hora" value="<?php echo $this->form_encode_input($fecha_hora) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_hora_line" id="hidden_field_data_fecha_hora" style="<?php echo $sStyleHidden_fecha_hora; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_hora_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_hora_label" style=""><span id="id_label_fecha_hora"><?php echo $this->nm_new_label['fecha_hora']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_hora"]) &&  $this->nmgp_cmp_readonly["fecha_hora"] == "on") { 

 ?>
<input type="hidden" name="fecha_hora" value="<?php echo $this->form_encode_input($fecha_hora) . "\">" . $fecha_hora . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_hora" class="sc-ui-readonly-fecha_hora css_fecha_hora_line" style="<?php echo $sStyleReadLab_fecha_hora; ?>"><?php echo $this->form_format_readonly("fecha_hora", $this->form_encode_input($this->fecha_hora)); ?></span><span id="id_read_off_fecha_hora" class="css_read_off_fecha_hora<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_hora; ?>">
 <input class="sc-js-input scFormObjectOdd css_fecha_hora_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_hora" type=text name="fecha_hora" value="<?php echo $this->form_encode_input($fecha_hora) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_hora_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_hora_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cantidad_noches']))
    {
        $this->nm_new_label['cantidad_noches'] = "Cantidad Noches";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cantidad_noches = $this->cantidad_noches;
   $sStyleHidden_cantidad_noches = '';
   if (isset($this->nmgp_cmp_hidden['cantidad_noches']) && $this->nmgp_cmp_hidden['cantidad_noches'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cantidad_noches']);
       $sStyleHidden_cantidad_noches = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cantidad_noches = 'display: none;';
   $sStyleReadInp_cantidad_noches = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cantidad_noches']) && $this->nmgp_cmp_readonly['cantidad_noches'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cantidad_noches']);
       $sStyleReadLab_cantidad_noches = '';
       $sStyleReadInp_cantidad_noches = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cantidad_noches']) && $this->nmgp_cmp_hidden['cantidad_noches'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_noches" value="<?php echo $this->form_encode_input($cantidad_noches) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cantidad_noches_line" id="hidden_field_data_cantidad_noches" style="<?php echo $sStyleHidden_cantidad_noches; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cantidad_noches_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cantidad_noches_label" style=""><span id="id_label_cantidad_noches"><?php echo $this->nm_new_label['cantidad_noches']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_noches"]) &&  $this->nmgp_cmp_readonly["cantidad_noches"] == "on") { 

 ?>
<input type="hidden" name="cantidad_noches" value="<?php echo $this->form_encode_input($cantidad_noches) . "\">" . $cantidad_noches . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_noches" class="sc-ui-readonly-cantidad_noches css_cantidad_noches_line" style="<?php echo $sStyleReadLab_cantidad_noches; ?>"><?php echo $this->form_format_readonly("cantidad_noches", $this->form_encode_input($this->cantidad_noches)); ?></span><span id="id_read_off_cantidad_noches" class="css_read_off_cantidad_noches<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_noches; ?>">
 <input class="sc-js-input scFormObjectOdd css_cantidad_noches_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidad_noches" type=text name="cantidad_noches" value="<?php echo $this->form_encode_input($cantidad_noches) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_noches']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_noches']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_noches']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_noches_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_noches_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tarifa_habitacion']))
   {
       $this->nm_new_label['tarifa_habitacion'] = "Tarifa / Sevicio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tarifa_habitacion = $this->tarifa_habitacion;
   $sStyleHidden_tarifa_habitacion = '';
   if (isset($this->nmgp_cmp_hidden['tarifa_habitacion']) && $this->nmgp_cmp_hidden['tarifa_habitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tarifa_habitacion']);
       $sStyleHidden_tarifa_habitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tarifa_habitacion = 'display: none;';
   $sStyleReadInp_tarifa_habitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tarifa_habitacion']) && $this->nmgp_cmp_readonly['tarifa_habitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tarifa_habitacion']);
       $sStyleReadLab_tarifa_habitacion = '';
       $sStyleReadInp_tarifa_habitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tarifa_habitacion']) && $this->nmgp_cmp_hidden['tarifa_habitacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tarifa_habitacion" value="<?php echo $this->form_encode_input($this->tarifa_habitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tarifa_habitacion_line" id="hidden_field_data_tarifa_habitacion" style="<?php echo $sStyleHidden_tarifa_habitacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tarifa_habitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tarifa_habitacion_label" style=""><span id="id_label_tarifa_habitacion"><?php echo $this->nm_new_label['tarifa_habitacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['tarifa_habitacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['tarifa_habitacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tarifa_habitacion"]) &&  $this->nmgp_cmp_readonly["tarifa_habitacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

      $en_grupos_val_str = str_replace("'", "", $en_grupos_val_str);
      $hb_es_principal_val_str = str_replace("'", "", $hb_es_principal_val_str);
   $en_grupos_val_str = "";
   if (!empty($this->en_grupos))
   {
       if (is_array($this->en_grupos))
       {
           $Tmp_array = $this->en_grupos;
       }
       else
       {
           $Tmp_array = explode(";", $this->en_grupos);
       }
       $en_grupos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $en_grupos_val_str)
          {
             $en_grupos_val_str .= ", ";
          }
          $en_grupos_val_str .= $Tmp_val_cmp;
       }
   }
   $hb_es_principal_val_str = "''";
   if (!empty($this->hb_es_principal))
   {
       if (is_array($this->hb_es_principal))
       {
           $Tmp_array = $this->hb_es_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->hb_es_principal);
       }
       $hb_es_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hb_es_principal_val_str)
          {
             $hb_es_principal_val_str .= ", ";
          }
          $hb_es_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idarticulo, CONCAT(referencia_anter, ' - ', nombre) FROM articulo where FIND_IN_SET(idarticulo, (select tarifas_habitaciones from hotel_config))";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_tarifa_habitacion'][] = $rs->fields[0];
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
   $tarifa_habitacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_habitacion_1))
          {
              foreach ($this->tarifa_habitacion_1 as $tmp_tarifa_habitacion)
              {
                  if (trim($tmp_tarifa_habitacion) === trim($cadaselect[1])) { $tarifa_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_habitacion) === trim($cadaselect[1])) { $tarifa_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tarifa_habitacion" value="<?php echo $this->form_encode_input($tarifa_habitacion) . "\">" . $tarifa_habitacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tarifa_habitacion();
   $x = 0 ; 
   $tarifa_habitacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tarifa_habitacion_1))
          {
              foreach ($this->tarifa_habitacion_1 as $tmp_tarifa_habitacion)
              {
                  if (trim($tmp_tarifa_habitacion) === trim($cadaselect[1])) { $tarifa_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tarifa_habitacion) === trim($cadaselect[1])) { $tarifa_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tarifa_habitacion_look))
          {
              $tarifa_habitacion_look = $this->tarifa_habitacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tarifa_habitacion\" class=\"css_tarifa_habitacion_line\" style=\"" .  $sStyleReadLab_tarifa_habitacion . "\">" . $this->form_format_readonly("tarifa_habitacion", $this->form_encode_input($tarifa_habitacion_look)) . "</span><span id=\"id_read_off_tarifa_habitacion\" class=\"css_read_off_tarifa_habitacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tarifa_habitacion . "\">";
   echo " <span id=\"idAjaxSelect_tarifa_habitacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tarifa_habitacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tarifa_habitacion\" name=\"tarifa_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tarifa_habitacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tarifa_habitacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tarifa_habitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tarifa_habitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['hb_habitacion']))
   {
       $this->nm_new_label['hb_habitacion'] = "Habitación principal";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hb_habitacion = $this->hb_habitacion;
   $sStyleHidden_hb_habitacion = '';
   if (isset($this->nmgp_cmp_hidden['hb_habitacion']) && $this->nmgp_cmp_hidden['hb_habitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hb_habitacion']);
       $sStyleHidden_hb_habitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hb_habitacion = 'display: none;';
   $sStyleReadInp_hb_habitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hb_habitacion']) && $this->nmgp_cmp_readonly['hb_habitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hb_habitacion']);
       $sStyleReadLab_hb_habitacion = '';
       $sStyleReadInp_hb_habitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hb_habitacion']) && $this->nmgp_cmp_hidden['hb_habitacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="hb_habitacion" value="<?php echo $this->form_encode_input($this->hb_habitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hb_habitacion_line" id="hidden_field_data_hb_habitacion" style="<?php echo $sStyleHidden_hb_habitacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hb_habitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hb_habitacion_label" style=""><span id="id_label_hb_habitacion"><?php echo $this->nm_new_label['hb_habitacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['hb_habitacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['hb_habitacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hb_habitacion"]) &&  $this->nmgp_cmp_readonly["hb_habitacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $nm_comando = "SELECT id, titulo FROM      (SELECT  	hh.id as id, 	CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo, 	CONCAT(             (COALESCE((SELECT hr.estado as est  	    FROM hotel_reservas hr  	    WHERE                  hr.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_reserva_habitaciones WHERE reserva_id = hr.id) AND 		((hr.fecha_ingreso BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 		(hr.fecha_salida BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso'] . " 15:00:00' >= hr.fecha_ingreso) AND  		('" . $_SESSION['f_salida'] . " 14:59:59' <= hr.fecha_salida))) LIMIT 1), 0)), 	    (COALESCE((SELECT hc.estado as estado_checkin  	    FROM hotel_checkin hc  	    WHERE  	        hc.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = hc.id) AND  		((hc.fecha_entrada BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 		(hc.fecha_salida BETWEEN '" . $_SESSION['f_ingreso'] . " 15:00:00' AND '" . $_SESSION['f_salida'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso'] . " 15:00:00' >= hc.fecha_entrada) AND  		('" . $_SESSION['f_salida'] . " 14:59:59' <= hc.fecha_salida))) LIMIT 1), 0))) AS estado     FROM  	hotel_habitaciones hh     WHERE         hh.desactivada = 0 AND hh.centro_costo = '" . $_SESSION['usr_centrocostos'] . "' AND hh.es_opcional != 1 AND hh.estado = 0 ORDER BY hh.es_ambiente ASC, hh.codigo) AS habitaciones WHERE estado in (30, 22, 00, 02, 20)";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'][] = $rs->fields[0];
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
   $hb_habitacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hb_habitacion_1))
          {
              foreach ($this->hb_habitacion_1 as $tmp_hb_habitacion)
              {
                  if (trim($tmp_hb_habitacion) === trim($cadaselect[1])) { $hb_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hb_habitacion) === trim($cadaselect[1])) { $hb_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="hb_habitacion" value="<?php echo $this->form_encode_input($hb_habitacion) . "\">" . $hb_habitacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_hb_habitacion();
   $x = 0 ; 
   $hb_habitacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->hb_habitacion_1))
          {
              foreach ($this->hb_habitacion_1 as $tmp_hb_habitacion)
              {
                  if (trim($tmp_hb_habitacion) === trim($cadaselect[1])) { $hb_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->hb_habitacion) === trim($cadaselect[1])) { $hb_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($hb_habitacion_look))
          {
              $hb_habitacion_look = $this->hb_habitacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_hb_habitacion\" class=\"css_hb_habitacion_line\" style=\"" .  $sStyleReadLab_hb_habitacion . "\">" . $this->form_format_readonly("hb_habitacion", $this->form_encode_input($hb_habitacion_look)) . "</span><span id=\"id_read_off_hb_habitacion\" class=\"css_read_off_hb_habitacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_hb_habitacion . "\">";
   echo " <span id=\"idAjaxSelect_hb_habitacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_hb_habitacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_hb_habitacion\" name=\"hb_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_hb_habitacion'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->hb_habitacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->hb_habitacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hb_habitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hb_habitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_adultos']))
    {
        $this->nm_new_label['cant_adultos'] = "Cantidad de adultos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_adultos = $this->cant_adultos;
   $sStyleHidden_cant_adultos = '';
   if (isset($this->nmgp_cmp_hidden['cant_adultos']) && $this->nmgp_cmp_hidden['cant_adultos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_adultos']);
       $sStyleHidden_cant_adultos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_adultos = 'display: none;';
   $sStyleReadInp_cant_adultos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_adultos']) && $this->nmgp_cmp_readonly['cant_adultos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_adultos']);
       $sStyleReadLab_cant_adultos = '';
       $sStyleReadInp_cant_adultos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_adultos']) && $this->nmgp_cmp_hidden['cant_adultos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_adultos" value="<?php echo $this->form_encode_input($cant_adultos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_adultos_line" id="hidden_field_data_cant_adultos" style="<?php echo $sStyleHidden_cant_adultos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_adultos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_adultos_label" style=""><span id="id_label_cant_adultos"><?php echo $this->nm_new_label['cant_adultos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['cant_adultos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['php_cmp_required']['cant_adultos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_adultos"]) &&  $this->nmgp_cmp_readonly["cant_adultos"] == "on") { 

 ?>
<input type="hidden" name="cant_adultos" value="<?php echo $this->form_encode_input($cant_adultos) . "\">" . $cant_adultos . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_adultos" class="sc-ui-readonly-cant_adultos css_cant_adultos_line" style="<?php echo $sStyleReadLab_cant_adultos; ?>"><?php echo $this->form_format_readonly("cant_adultos", $this->form_encode_input($this->cant_adultos)); ?></span><span id="id_read_off_cant_adultos" class="css_read_off_cant_adultos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_adultos; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_adultos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_adultos" type=text name="cant_adultos" value="<?php echo $this->form_encode_input($cant_adultos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cant_adultos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_adultos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_adultos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_adultos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_ninnos']))
    {
        $this->nm_new_label['cant_ninnos'] = "Cantidad de niños";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_ninnos = $this->cant_ninnos;
   $sStyleHidden_cant_ninnos = '';
   if (isset($this->nmgp_cmp_hidden['cant_ninnos']) && $this->nmgp_cmp_hidden['cant_ninnos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_ninnos']);
       $sStyleHidden_cant_ninnos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_ninnos = 'display: none;';
   $sStyleReadInp_cant_ninnos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_ninnos']) && $this->nmgp_cmp_readonly['cant_ninnos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_ninnos']);
       $sStyleReadLab_cant_ninnos = '';
       $sStyleReadInp_cant_ninnos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_ninnos']) && $this->nmgp_cmp_hidden['cant_ninnos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_ninnos" value="<?php echo $this->form_encode_input($cant_ninnos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_ninnos_line" id="hidden_field_data_cant_ninnos" style="<?php echo $sStyleHidden_cant_ninnos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_ninnos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_ninnos_label" style=""><span id="id_label_cant_ninnos"><?php echo $this->nm_new_label['cant_ninnos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_ninnos"]) &&  $this->nmgp_cmp_readonly["cant_ninnos"] == "on") { 

 ?>
<input type="hidden" name="cant_ninnos" value="<?php echo $this->form_encode_input($cant_ninnos) . "\">" . $cant_ninnos . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_ninnos" class="sc-ui-readonly-cant_ninnos css_cant_ninnos_line" style="<?php echo $sStyleReadLab_cant_ninnos; ?>"><?php echo $this->form_format_readonly("cant_ninnos", $this->form_encode_input($this->cant_ninnos)); ?></span><span id="id_read_off_cant_ninnos" class="css_read_off_cant_ninnos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_ninnos; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_ninnos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_ninnos" type=text name="cant_ninnos" value="<?php echo $this->form_encode_input($cant_ninnos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['cant_ninnos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_ninnos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_ninnos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_ninnos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cant_ninnos_dumb = ('' == $sStyleHidden_cant_ninnos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cant_ninnos_dumb" style="<?php echo $sStyleHidden_cant_ninnos_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observaciones']))
    {
        $this->nm_new_label['observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observaciones = $this->observaciones;
   $sStyleHidden_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observaciones']);
       $sStyleHidden_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observaciones = 'display: none;';
   $sStyleReadInp_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observaciones']) && $this->nmgp_cmp_readonly['observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observaciones']);
       $sStyleReadLab_observaciones = '';
       $sStyleReadInp_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observaciones']) && $this->nmgp_cmp_hidden['observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observaciones_line" id="hidden_field_data_observaciones" style="<?php echo $sStyleHidden_observaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observaciones_label" style=""><span id="id_label_observaciones"><?php echo $this->nm_new_label['observaciones']; ?></span></span><br>
<?php
$observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observaciones"]) &&  $this->nmgp_cmp_readonly["observaciones"] == "on") { 

 ?>
<input type="hidden" name="observaciones" value="<?php echo $this->form_encode_input($observaciones) . "\">" . $observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observaciones" class="sc-ui-readonly-observaciones css_observaciones_line" style="<?php echo $sStyleReadLab_observaciones; ?>"><?php echo $this->form_format_readonly("observaciones", $this->form_encode_input($observaciones_val)); ?></span><span id="id_read_off_observaciones" class="css_read_off_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observaciones" id="id_sc_field_observaciones" rows="5" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
