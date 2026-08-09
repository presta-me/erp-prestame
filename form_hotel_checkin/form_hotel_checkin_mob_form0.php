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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("Registro de huésped"); } else { echo strip_tags("Registro de huésped"); } ?></TITLE>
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
.css_read_off_consu_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fec_ing button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_hotel_checkin/form_hotel_checkin_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_hotel_checkin_mob_sajax_js.php");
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

 function refresh_detail(frame) {
  document.getElementById(frame).contentDocument.location.reload(true);
 } // refresh_detail

 function reset_fields() {
  $('#id_sc_field_valor_anti').val('');
  $('#id_sc_field_recibo').val('');
  $('#id_sc_field_medio_ope').val(0);
  $('#id_sc_field_mix_efec').val('');
  $('#id_sc_field_tipo_ingreso').val('1');
  $('#id_sc_field_medio_bco').val('');
  $('#id_ac_cta_banco').val('');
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
     if (F_name == "tiene_grupo")
     {
        $('input[name="tiene_grupo[]"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="tiene_grupo[]"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="tiene_grupo[]"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "serial")
     {
        $('input[name="serial"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="serial"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="serial"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cl_nombre")
     {
        $('input[name="cl_nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cl_nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cl_nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cl_direccion")
     {
        $('input[name="cl_direccion"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cl_direccion"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cl_direccion"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cl_email")
     {
        $('input[name="cl_email"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cl_email"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cl_email"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cl_telefono")
     {
        $('input[name="cl_telefono"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cl_telefono"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cl_telefono"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "ch_seguro_hotel")
     {
        $('input[name="ch_seguro_hotel[]"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="ch_seguro_hotel[]"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="ch_seguro_hotel[]"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form_hotel_checkin_mob_jquery.php');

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

  $("#hidden_bloco_1,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_10,#hidden_bloco_11,#hidden_bloco_13,#hidden_bloco_15").each(function() {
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
    "hidden_bloco_4": true,
    "hidden_bloco_10": true,
    "hidden_bloco_11": true,
    "hidden_bloco_13": true,
    "hidden_bloco_15": true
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
      scAjaxDetailHeight("form_hotel_chekin_habitaciones", "500");
    }
    if ("hidden_bloco_7" == block_id) {
      scAjaxDetailHeight("form_hotel_acampannantes", "500");
    }
    if ("hidden_bloco_8" == block_id) {
      scAjaxDetailHeight("form_hotel_objetos_valor", "500");
    }
    if ("hidden_bloco_10" == block_id) {
      scAjaxDetailHeight("form_hotel_consumos", "500");
    }
    if ("hidden_bloco_11" == block_id) {
      scAjaxDetailHeight("grid_hotel_chekin_restaurante", "500");
    }
    if ("hidden_bloco_13" == block_id) {
      scAjaxDetailHeight("grid_hotel_anticipos", "500");
    }
    if ("hidden_bloco_15" == block_id) {
      scAjaxDetailHeight("grid_hotel_checkin_totales", $($("#nmsc_iframe_liga_grid_hotel_checkin_totales")[0].contentWindow.document).innerHeight());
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
   width: "320px",
   ajax: {
    url: "form_hotel_checkin_mob.php",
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
   sc_form_hotel_checkin_mob_cliente_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-client_factura_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "client_factura_id" != sId ? sId.substr(17) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_client_factura_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "client_factura_id" != sId ? sId.substr(17) : "";
   sc_form_hotel_checkin_mob_client_factura_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-ciudad_origen_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ciudad_origen_id" != sId ? sId.substr(16) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ciudad_origen_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "ciudad_origen_id" != sId ? sId.substr(16) : "";
   sc_form_hotel_checkin_mob_ciudad_origen_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-ciudad_destino_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ciudad_destino_id" != sId ? sId.substr(17) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ciudad_destino_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "ciudad_destino_id" != sId ? sId.substr(17) : "";
   sc_form_hotel_checkin_mob_ciudad_destino_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-pais_origen_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais_origen_id" != sId ? sId.substr(14) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais_origen_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "pais_origen_id" != sId ? sId.substr(14) : "";
   sc_form_hotel_checkin_mob_pais_origen_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-pais_destino_id", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "pais_destino_id" != sId ? sId.substr(15) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_pais_destino_id",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "pais_destino_id" != sId ? sId.substr(15) : "";
   sc_form_hotel_checkin_mob_pais_destino_id_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-cons_articulo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cons_articulo" != sId ? sId.substr(13) : "";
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
    url: "form_hotel_checkin_mob.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cons_articulo",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "cons_articulo" != sId ? sId.substr(13) : "";
   sc_form_hotel_checkin_mob_cons_articulo_onfocus("id_sc_field_" + sId, sRow);
  }).on("select2:close", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("blur");
  }).on("select2:select", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).val(e.params.data.id);
  });

  $(".sc-ui-autocomp-cta_banco", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "cta_banco" != sId ? sId.substr(9) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_hotel_checkin_mob_event_cta_banco_onchange) { do_ajax_form_hotel_checkin_mob_event_cta_banco_onchange(sRow); }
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
     url: "form_hotel_checkin_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_cta_banco",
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
    var sId = $(this).attr("id").substr(6), sRow = 'cta_banco' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'cta_banco' != sId ? sId.substr(9) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_cta_banco", elem).on("focus", function() {
    $("#id_sc_field_cta_banco").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_cta_banco").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['recarga'];
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
    $remove_border = '';
    $vertical_center = '';
?>
<body class="scFormPage" style="<?php echo $remove_margin . $str_iframe_body . $vertical_center; ?>">
<?php

if (isset($_SESSION['scriptcase']['form_hotel_checkin']['error_buffer']) && '' != $_SESSION['scriptcase']['form_hotel_checkin']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form_hotel_checkin']['error_buffer'];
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
 include_once("form_hotel_checkin_mob_js0.php");
?>
<script type="text/javascript"> 
nmdg_enter_tab = true;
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
               action="form_hotel_checkin_mob.php" 
               onsubmit="return false;" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['form_hotel_checkin_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_hotel_checkin_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "Registro de huésped"; } else { echo "Registro de huésped"; } ?></span></td>
            <td id="lin1_col2" class="scFormHeaderFont"><span><?php echo "<h3>" . $_SESSION['encabezado'] . "</h3>" ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "scBtnFn_sys_format_exc()", "scBtnFn_sys_format_exc()", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['agregar_habit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "agregar_habit", "scBtnFn_agregar_habit()", "scBtnFn_agregar_habit()", "sc_agregar_habit_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['dividir_habit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "dividir_habit", "scBtnFn_dividir_habit()", "scBtnFn_dividir_habit()", "sc_dividir_habit_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['agregar_consumo'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "agregar_consumo", "scBtnFn_agregar_consumo()", "scBtnFn_agregar_consumo()", "sc_agregar_consumo_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['agregar_anticipo'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "agregar_anticipo", "scBtnFn_agregar_anticipo()", "scBtnFn_agregar_anticipo()", "sc_agregar_anticipo_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['documento'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "documento", "scBtnFn_documento()", "scBtnFn_documento()", "sc_documento_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['btn_reactivar_chk'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_reactivar_chk", "scBtnFn_btn_reactivar_chk()", "scBtnFn_btn_reactivar_chk()", "sc_btn_reactivar_chk_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['btn_checkout'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "btn_checkout", "scBtnFn_btn_checkout()", "scBtnFn_btn_checkout()", "sc_btn_checkout_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "form_hotel_checkin_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        'form_hotel_checkin_mob_form0' => array(
            'title' => "INFORMACIÓN GENERAL",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form1' => array(
            'title' => "HABITACIONES / AMBIENTES",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form2' => array(
            'title' => "ACOMPAÑANTES",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form3' => array(
            'title' => "OBJETOS DE VALOR",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form4' => array(
            'title' => "CONSUMOS",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form5' => array(
            'title' => "RESTAURANTES",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form5" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form6' => array(
            'title' => "ANTICIPOS",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form6" ? "scTabActive" : "scTabInactive",
        ),
        'form_hotel_checkin_mob_form7' => array(
            'title' => "CONSOLIDADO TOTAL",
            'class' => $nmgp_num_form == "form_hotel_checkin_mob_form7" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('INFORMACIÓN GENERAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('HABITACIONES / AMBIENTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('ACOMPAÑANTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('OBJETOS DE VALOR' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('CONSUMOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form4']['class'] = 'scTabInactive';
                        }
                        if ('RESTAURANTES' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form5']['class'] = 'scTabInactive';
                        }
                        if ('ANTICIPOS' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form6']['class'] = 'scTabInactive';
                        }
                        if ('CONSOLIDADO TOTAL' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['form_hotel_checkin_mob_form7']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form0"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form0')">
     INFORMACIÓN GENERAL
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form1"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form1')">
     HABITACIONES / AMBIENTES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form2"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form2')">
     ACOMPAÑANTES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form3"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form3')">
     OBJETOS DE VALOR
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form4"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form4')">
     CONSUMOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form5"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form5" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form5')">
     RESTAURANTES
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form6"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form6" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form6')">
     ANTICIPOS
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["form_hotel_checkin_mob_form7"]['class'];
?>
   <li id="id_form_hotel_checkin_mob_form7" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('form_hotel_checkin_mob_form7')">
     CONSOLIDADO TOTAL
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="form_hotel_checkin_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-width: 50px;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serial']))
    {
        $this->nm_new_label['serial'] = "REGISTRO No. ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $serial = $this->serial;
   $sStyleHidden_serial = '';
   if (isset($this->nmgp_cmp_hidden['serial']) && $this->nmgp_cmp_hidden['serial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['serial']);
       $sStyleHidden_serial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_serial = 'display: none;';
   $sStyleReadInp_serial = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["serial"]) &&  $this->nmgp_cmp_readonly["serial"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['serial']);
       $sStyleReadLab_serial = '';
       $sStyleReadInp_serial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['serial']) && $this->nmgp_cmp_hidden['serial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label" style=""><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br>
<?php if ($bTestReadOnly && ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || (isset($this->nmgp_cmp_readonly["serial"]) &&  $this->nmgp_cmp_readonly["serial"] == "on")) { 

 ?>
<input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial) . "\"><span id=\"id_ajax_label_serial\">" . $serial . "</span>"; ?>
<?php } else { ?>
<span id="id_read_on_serial" class="sc-ui-readonly-serial css_serial_line" style="<?php echo $sStyleReadLab_serial; ?>"><?php echo $this->form_format_readonly("serial", $this->form_encode_input($this->serial)); ?></span><span id="id_read_off_serial" class="css_read_off_serial<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_serial; ?>">
 <input class="sc-js-input scFormObjectOdd css_serial_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_serial" type=text name="serial" value="<?php echo $this->form_encode_input($serial) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['reserva_id']))
   {
       $this->nm_new_label['reserva_id'] = "CARGAR DESDE RESERVA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reserva_id = $this->reserva_id;
   $sStyleHidden_reserva_id = '';
   if (isset($this->nmgp_cmp_hidden['reserva_id']) && $this->nmgp_cmp_hidden['reserva_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reserva_id']);
       $sStyleHidden_reserva_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reserva_id = 'display: none;';
   $sStyleReadInp_reserva_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reserva_id']) && $this->nmgp_cmp_readonly['reserva_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reserva_id']);
       $sStyleReadLab_reserva_id = '';
       $sStyleReadInp_reserva_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reserva_id']) && $this->nmgp_cmp_hidden['reserva_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="reserva_id" value="<?php echo $this->form_encode_input($this->reserva_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reserva_id_line" id="hidden_field_data_reserva_id" style="<?php echo $sStyleHidden_reserva_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reserva_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reserva_id_label" style=""><span id="id_label_reserva_id"><?php echo $this->nm_new_label['reserva_id']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reserva_id"]) &&  $this->nmgp_cmp_readonly["reserva_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT hr.id, 'R. No.' + hr.id + ' - ' + c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT hr.id, concat('R. No.', hr.id, ' - ', c.razon_social)  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT hr.id, 'R. No.'&hr.id&' - '&c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT hr.id, 'R. No.'||hr.id||' - '||c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT hr.id, 'R. No.' + hr.id + ' - ' + c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT hr.id, 'R. No.'||hr.id||' - '||c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }
   else
   {
       $nm_comando = "SELECT hr.id, 'R. No.'||hr.id||' - '||c.razon_social  FROM      hotel_reservas hr     JOIN clientes c ON c.id_cliente = hr.cliente_id WHERE estado = 1";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'][] = $rs->fields[0];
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
   $reserva_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reserva_id_1))
          {
              foreach ($this->reserva_id_1 as $tmp_reserva_id)
              {
                  if (trim($tmp_reserva_id) === trim($cadaselect[1])) { $reserva_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reserva_id) === trim($cadaselect[1])) { $reserva_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="reserva_id" value="<?php echo $this->form_encode_input($reserva_id) . "\">" . $reserva_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_reserva_id();
   $x = 0 ; 
   $reserva_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reserva_id_1))
          {
              foreach ($this->reserva_id_1 as $tmp_reserva_id)
              {
                  if (trim($tmp_reserva_id) === trim($cadaselect[1])) { $reserva_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reserva_id) === trim($cadaselect[1])) { $reserva_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($reserva_id_look))
          {
              $reserva_id_look = $this->reserva_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_reserva_id\" class=\"css_reserva_id_line\" style=\"" .  $sStyleReadLab_reserva_id . "\">" . $this->form_format_readonly("reserva_id", $this->form_encode_input($reserva_id_look)) . "</span><span id=\"id_read_off_reserva_id\" class=\"css_read_off_reserva_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_reserva_id . "\">";
   echo " <span id=\"idAjaxSelect_reserva_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_reserva_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_reserva_id\" name=\"reserva_id\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_reserva_id'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->reserva_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->reserva_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reserva_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reserva_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_reserva_id_dumb = ('' == $sStyleHidden_reserva_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_reserva_id_dumb" style="<?php echo $sStyleHidden_reserva_id_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf1\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>INFORMACIÓN DEL CLIENTE<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente_id']))
    {
        $this->nm_new_label['cliente_id'] = "IDENTIFICACIÓN DEL CLIENTE";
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

    <TD class="scFormDataOdd css_cliente_id_line" id="hidden_field_data_cliente_id" style="<?php echo $sStyleHidden_cliente_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cliente_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cliente_id_label" style=""><span id="id_label_cliente_id"><?php echo $this->nm_new_label['cliente_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cliente_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cliente_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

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

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cliente_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cliente_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cliente_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente_id'] = $this->cliente_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cliente_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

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

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cliente_id'][] = $rs->fields[0];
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
<select id="id_ac_cliente_id" class="scFormObjectOdd sc-ui-autocomp-cliente_id css_cliente_id_obj sc-js-input"><?php if ('' != $unformatted_value_cliente_id) { ?><option value="<?php echo $unformatted_value_cliente_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select>
<?php
   if (isset($this->Ini->sc_lig_md5["form_clientes"]) && $this->Ini->sc_lig_md5["form_clientes"] == "S") {
       $Parms_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_cliente_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_checkin_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_cliente_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_cliente_id", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_clientes_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_hotel_checkin_mob&KeepThis=true&TB_iframe=true&height=650&width=1200&modal=true", "");?>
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
    if (!isset($this->nm_new_label['cl_nombre']))
    {
        $this->nm_new_label['cl_nombre'] = "NOMBRES Y APELLIDOS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cl_nombre = $this->cl_nombre;
   $sStyleHidden_cl_nombre = '';
   if (isset($this->nmgp_cmp_hidden['cl_nombre']) && $this->nmgp_cmp_hidden['cl_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cl_nombre']);
       $sStyleHidden_cl_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cl_nombre = 'display: none;';
   $sStyleReadInp_cl_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cl_nombre']) && $this->nmgp_cmp_readonly['cl_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cl_nombre']);
       $sStyleReadLab_cl_nombre = '';
       $sStyleReadInp_cl_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cl_nombre']) && $this->nmgp_cmp_hidden['cl_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cl_nombre" value="<?php echo $this->form_encode_input($cl_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cl_nombre_line" id="hidden_field_data_cl_nombre" style="<?php echo $sStyleHidden_cl_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cl_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cl_nombre_label" style=""><span id="id_label_cl_nombre"><?php echo $this->nm_new_label['cl_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cl_nombre"]) &&  $this->nmgp_cmp_readonly["cl_nombre"] == "on") { 

 ?>
<input type="hidden" name="cl_nombre" value="<?php echo $this->form_encode_input($cl_nombre) . "\">" . $cl_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_cl_nombre" class="sc-ui-readonly-cl_nombre css_cl_nombre_line" style="<?php echo $sStyleReadLab_cl_nombre; ?>"><?php echo $this->form_format_readonly("cl_nombre", $this->form_encode_input($this->cl_nombre)); ?></span><span id="id_read_off_cl_nombre" class="css_read_off_cl_nombre<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cl_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_cl_nombre_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cl_nombre" type=text name="cl_nombre" value="<?php echo $this->form_encode_input($cl_nombre) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cl_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cl_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cl_direccion']))
    {
        $this->nm_new_label['cl_direccion'] = "DIRECCIÓN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cl_direccion = $this->cl_direccion;
   $sStyleHidden_cl_direccion = '';
   if (isset($this->nmgp_cmp_hidden['cl_direccion']) && $this->nmgp_cmp_hidden['cl_direccion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cl_direccion']);
       $sStyleHidden_cl_direccion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cl_direccion = 'display: none;';
   $sStyleReadInp_cl_direccion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cl_direccion']) && $this->nmgp_cmp_readonly['cl_direccion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cl_direccion']);
       $sStyleReadLab_cl_direccion = '';
       $sStyleReadInp_cl_direccion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cl_direccion']) && $this->nmgp_cmp_hidden['cl_direccion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cl_direccion" value="<?php echo $this->form_encode_input($cl_direccion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cl_direccion_line" id="hidden_field_data_cl_direccion" style="<?php echo $sStyleHidden_cl_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cl_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cl_direccion_label" style=""><span id="id_label_cl_direccion"><?php echo $this->nm_new_label['cl_direccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cl_direccion"]) &&  $this->nmgp_cmp_readonly["cl_direccion"] == "on") { 

 ?>
<input type="hidden" name="cl_direccion" value="<?php echo $this->form_encode_input($cl_direccion) . "\">" . $cl_direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_cl_direccion" class="sc-ui-readonly-cl_direccion css_cl_direccion_line" style="<?php echo $sStyleReadLab_cl_direccion; ?>"><?php echo $this->form_format_readonly("cl_direccion", $this->form_encode_input($this->cl_direccion)); ?></span><span id="id_read_off_cl_direccion" class="css_read_off_cl_direccion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cl_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_cl_direccion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cl_direccion" type=text name="cl_direccion" value="<?php echo $this->form_encode_input($cl_direccion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cl_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cl_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cl_email']))
    {
        $this->nm_new_label['cl_email'] = "CORREO ELECTRÓNICO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cl_email = $this->cl_email;
   $sStyleHidden_cl_email = '';
   if (isset($this->nmgp_cmp_hidden['cl_email']) && $this->nmgp_cmp_hidden['cl_email'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cl_email']);
       $sStyleHidden_cl_email = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cl_email = 'display: none;';
   $sStyleReadInp_cl_email = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cl_email']) && $this->nmgp_cmp_readonly['cl_email'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cl_email']);
       $sStyleReadLab_cl_email = '';
       $sStyleReadInp_cl_email = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cl_email']) && $this->nmgp_cmp_hidden['cl_email'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cl_email" value="<?php echo $this->form_encode_input($cl_email) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cl_email_line" id="hidden_field_data_cl_email" style="<?php echo $sStyleHidden_cl_email; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cl_email_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cl_email_label" style=""><span id="id_label_cl_email"><?php echo $this->nm_new_label['cl_email']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cl_email"]) &&  $this->nmgp_cmp_readonly["cl_email"] == "on") { 

 ?>
<input type="hidden" name="cl_email" value="<?php echo $this->form_encode_input($cl_email) . "\">" . $cl_email . ""; ?>
<?php } else { ?>
<span id="id_read_on_cl_email" class="sc-ui-readonly-cl_email css_cl_email_line" style="<?php echo $sStyleReadLab_cl_email; ?>"><?php echo $this->form_format_readonly("cl_email", $this->form_encode_input($this->cl_email)); ?></span><span id="id_read_off_cl_email" class="css_read_off_cl_email<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cl_email; ?>">
 <input class="sc-js-input scFormObjectOdd css_cl_email_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cl_email" type=text name="cl_email" value="<?php echo $this->form_encode_input($cl_email) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cl_email_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cl_email_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cl_telefono']))
    {
        $this->nm_new_label['cl_telefono'] = "TELÉFONO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cl_telefono = $this->cl_telefono;
   $sStyleHidden_cl_telefono = '';
   if (isset($this->nmgp_cmp_hidden['cl_telefono']) && $this->nmgp_cmp_hidden['cl_telefono'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cl_telefono']);
       $sStyleHidden_cl_telefono = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cl_telefono = 'display: none;';
   $sStyleReadInp_cl_telefono = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cl_telefono']) && $this->nmgp_cmp_readonly['cl_telefono'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cl_telefono']);
       $sStyleReadLab_cl_telefono = '';
       $sStyleReadInp_cl_telefono = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cl_telefono']) && $this->nmgp_cmp_hidden['cl_telefono'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cl_telefono" value="<?php echo $this->form_encode_input($cl_telefono) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cl_telefono_line" id="hidden_field_data_cl_telefono" style="<?php echo $sStyleHidden_cl_telefono; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cl_telefono_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cl_telefono_label" style=""><span id="id_label_cl_telefono"><?php echo $this->nm_new_label['cl_telefono']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cl_telefono"]) &&  $this->nmgp_cmp_readonly["cl_telefono"] == "on") { 

 ?>
<input type="hidden" name="cl_telefono" value="<?php echo $this->form_encode_input($cl_telefono) . "\">" . $cl_telefono . ""; ?>
<?php } else { ?>
<span id="id_read_on_cl_telefono" class="sc-ui-readonly-cl_telefono css_cl_telefono_line" style="<?php echo $sStyleReadLab_cl_telefono; ?>"><?php echo $this->form_format_readonly("cl_telefono", $this->form_encode_input($this->cl_telefono)); ?></span><span id="id_read_off_cl_telefono" class="css_read_off_cl_telefono<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cl_telefono; ?>">
 <input class="sc-js-input scFormObjectOdd css_cl_telefono_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cl_telefono" type=text name="cl_telefono" value="<?php echo $this->form_encode_input($cl_telefono) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cl_telefono_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cl_telefono_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['client_factura_id']))
    {
        $this->nm_new_label['client_factura_id'] = "CLIENTE PARA FACTURACIÓN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $client_factura_id = $this->client_factura_id;
   $sStyleHidden_client_factura_id = '';
   if (isset($this->nmgp_cmp_hidden['client_factura_id']) && $this->nmgp_cmp_hidden['client_factura_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['client_factura_id']);
       $sStyleHidden_client_factura_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_client_factura_id = 'display: none;';
   $sStyleReadInp_client_factura_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['client_factura_id']) && $this->nmgp_cmp_readonly['client_factura_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['client_factura_id']);
       $sStyleReadLab_client_factura_id = '';
       $sStyleReadInp_client_factura_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['client_factura_id']) && $this->nmgp_cmp_hidden['client_factura_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="client_factura_id" value="<?php echo $this->form_encode_input($client_factura_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_client_factura_id_line" id="hidden_field_data_client_factura_id" style="<?php echo $sStyleHidden_client_factura_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_client_factura_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_client_factura_id_label" style=""><span id="id_label_client_factura_id"><?php echo $this->nm_new_label['client_factura_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['client_factura_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['client_factura_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["client_factura_id"]) &&  $this->nmgp_cmp_readonly["client_factura_id"] == "on") { 

 ?>
<input type="hidden" name="client_factura_id" value="<?php echo $this->form_encode_input($client_factura_id) . "\">" . $client_factura_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['client_factura_id'] = $this->client_factura_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->client_factura_id])) ? $aLookup[0][$this->client_factura_id] : $this->client_factura_id;
$client_factura_id_look = (isset($aLookup[0][$this->client_factura_id])) ? $aLookup[0][$this->client_factura_id] : $this->client_factura_id;
?>
<span id="id_read_on_client_factura_id" class="sc-ui-readonly-client_factura_id css_client_factura_id_line" style="<?php echo $sStyleReadLab_client_factura_id; ?>"><?php echo $this->form_format_readonly("client_factura_id", str_replace("<", "&lt;", $client_factura_id_look)); ?></span><span id="id_read_off_client_factura_id" class="css_read_off_client_factura_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_client_factura_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_client_factura_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_client_factura_id" type=text name="client_factura_id" value="<?php echo $this->form_encode_input($client_factura_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> maxlength=11 style="display: none" alt="{datatype: 'text', maxLength: 11, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['client_factura_id'] = $this->client_factura_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cliente, concat(identificacion, ' - ', razon_social) FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cliente, identificacion&' - '&razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cliente, identificacion + ' - ' + razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }
   else
   {
       $nm_comando = "SELECT id_cliente, identificacion||' - '||razon_social FROM clientes WHERE (act_inac = 0) AND id_cliente = " . substr($this->Db->qstr($this->client_factura_id), 1, -1) . " ORDER BY identificacion, ' - ', razon_social";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id && '' != $this->client_factura_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_client_factura_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->client_factura_id])) ? $aLookup[0][$this->client_factura_id] : '';
$client_factura_id_look = (isset($aLookup[0][$this->client_factura_id])) ? $aLookup[0][$this->client_factura_id] : '';
?>
<select id="id_ac_client_factura_id" class="scFormObjectOdd sc-ui-autocomp-client_factura_id css_client_factura_id_obj sc-js-input"><?php if ('' != $this->client_factura_id) { ?><option value="<?php echo $this->client_factura_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select>
<?php
   if (isset($this->Ini->sc_lig_md5["form_clientes"]) && $this->Ini->sc_lig_md5["form_clientes"] == "S") {
       $Parms_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_client_factura_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_checkin_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "type_conf*scin1*scoutnm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_client_factura_id*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
?>
<?php if (!$this->Ini->Export_img_zip) { ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_client_factura_id", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_clientes_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_hotel_checkin_mob&KeepThis=true&TB_iframe=true&height=650&width=1200&modal=true", "");?>
<?php } ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_client_factura_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_client_factura_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_client_factura_id_dumb = ('' == $sStyleHidden_client_factura_id) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_client_factura_id_dumb" style="<?php echo $sStyleHidden_client_factura_id_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>INFORMACIÓN DE INGRESO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechas_horas']))
    {
        $this->nm_new_label['fechas_horas'] = "CHECKIN - CHECKOUT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechas_horas = $this->fechas_horas;
   $sStyleHidden_fechas_horas = '';
   if (isset($this->nmgp_cmp_hidden['fechas_horas']) && $this->nmgp_cmp_hidden['fechas_horas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechas_horas']);
       $sStyleHidden_fechas_horas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechas_horas = 'display: none;';
   $sStyleReadInp_fechas_horas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechas_horas']) && $this->nmgp_cmp_readonly['fechas_horas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechas_horas']);
       $sStyleReadLab_fechas_horas = '';
       $sStyleReadInp_fechas_horas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechas_horas']) && $this->nmgp_cmp_hidden['fechas_horas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechas_horas" value="<?php echo $this->form_encode_input($fechas_horas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechas_horas_line" id="hidden_field_data_fechas_horas" style="<?php echo $sStyleHidden_fechas_horas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechas_horas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechas_horas_label" style=""><span id="id_label_fechas_horas"><?php echo $this->nm_new_label['fechas_horas']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['fechas_horas']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['fechas_horas'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechas_horas"]) &&  $this->nmgp_cmp_readonly["fechas_horas"] == "on") { 

 ?>
<input type="hidden" name="fechas_horas" value="<?php echo $this->form_encode_input($fechas_horas) . "\">" . $fechas_horas . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechas_horas" class="sc-ui-readonly-fechas_horas css_fechas_horas_line" style="<?php echo $sStyleReadLab_fechas_horas; ?>"><?php echo $this->form_format_readonly("fechas_horas", $this->form_encode_input($this->fechas_horas)); ?></span><span id="id_read_off_fechas_horas" class="css_read_off_fechas_horas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechas_horas; ?>">
 <input class="sc-js-input scFormObjectOdd css_fechas_horas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechas_horas" type=text name="fechas_horas" value="<?php echo $this->form_encode_input($fechas_horas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechas_horas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechas_horas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_noches']))
    {
        $this->nm_new_label['cant_noches'] = "CANTIDAD DE NOCHES / HORAS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_noches = $this->cant_noches;
   $sStyleHidden_cant_noches = '';
   if (isset($this->nmgp_cmp_hidden['cant_noches']) && $this->nmgp_cmp_hidden['cant_noches'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_noches']);
       $sStyleHidden_cant_noches = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_noches = 'display: none;';
   $sStyleReadInp_cant_noches = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_noches']) && $this->nmgp_cmp_readonly['cant_noches'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_noches']);
       $sStyleReadLab_cant_noches = '';
       $sStyleReadInp_cant_noches = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_noches']) && $this->nmgp_cmp_hidden['cant_noches'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_noches" value="<?php echo $this->form_encode_input($cant_noches) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_noches_line" id="hidden_field_data_cant_noches" style="<?php echo $sStyleHidden_cant_noches; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_noches_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_noches_label" style=""><span id="id_label_cant_noches"><?php echo $this->nm_new_label['cant_noches']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_noches"]) &&  $this->nmgp_cmp_readonly["cant_noches"] == "on") { 

 ?>
<input type="hidden" name="cant_noches" value="<?php echo $this->form_encode_input($cant_noches) . "\">" . $cant_noches . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_noches" class="sc-ui-readonly-cant_noches css_cant_noches_line" style="<?php echo $sStyleReadLab_cant_noches; ?>"><?php echo $this->form_format_readonly("cant_noches", $this->form_encode_input($this->cant_noches)); ?></span><span id="id_read_off_cant_noches" class="css_read_off_cant_noches<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_noches; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_noches_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_noches" type=text name="cant_noches" value="<?php echo $this->form_encode_input($cant_noches) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_noches']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_noches']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_noches']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_noches_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_noches_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ch_seguro_hotel']))
   {
       $this->nm_new_label['ch_seguro_hotel'] = "¿ADICIONAR SEGURO HOTELERO?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ch_seguro_hotel = $this->ch_seguro_hotel;
   $sStyleHidden_ch_seguro_hotel = '';
   if (isset($this->nmgp_cmp_hidden['ch_seguro_hotel']) && $this->nmgp_cmp_hidden['ch_seguro_hotel'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ch_seguro_hotel']);
       $sStyleHidden_ch_seguro_hotel = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ch_seguro_hotel = 'display: none;';
   $sStyleReadInp_ch_seguro_hotel = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ch_seguro_hotel']) && $this->nmgp_cmp_readonly['ch_seguro_hotel'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ch_seguro_hotel']);
       $sStyleReadLab_ch_seguro_hotel = '';
       $sStyleReadInp_ch_seguro_hotel = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ch_seguro_hotel']) && $this->nmgp_cmp_hidden['ch_seguro_hotel'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ch_seguro_hotel" value="<?php echo $this->form_encode_input($this->ch_seguro_hotel) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->ch_seguro_hotel_1 = explode(";", trim($this->ch_seguro_hotel));
  } 
  else
  {
      if (empty($this->ch_seguro_hotel))
      {
          $this->ch_seguro_hotel_1= array(); 
      } 
      else
      {
          $this->ch_seguro_hotel_1= $this->ch_seguro_hotel; 
          $this->ch_seguro_hotel= ""; 
          foreach ($this->ch_seguro_hotel_1 as $cada_ch_seguro_hotel)
          {
             if (!empty($ch_seguro_hotel))
             {
                 $this->ch_seguro_hotel.= ";"; 
             } 
             $this->ch_seguro_hotel.= $cada_ch_seguro_hotel; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_ch_seguro_hotel_line" id="hidden_field_data_ch_seguro_hotel" style="<?php echo $sStyleHidden_ch_seguro_hotel; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ch_seguro_hotel_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ch_seguro_hotel_label" style=""><span id="id_label_ch_seguro_hotel"><?php echo $this->nm_new_label['ch_seguro_hotel']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ch_seguro_hotel"]) &&  $this->nmgp_cmp_readonly["ch_seguro_hotel"] == "on") { 

$ch_seguro_hotel_look = "";
 if (in_array("1", $this->ch_seguro_hotel_1))  { $ch_seguro_hotel_look .= "SI<br />";} 
?>
<input type="hidden" name="ch_seguro_hotel" value="<?php echo $this->form_encode_input($ch_seguro_hotel) . "\">" . $ch_seguro_hotel_look . ""; ?>
<?php } else { ?>

<?php

$ch_seguro_hotel_look = "";
 if (in_array("1", $this->ch_seguro_hotel_1))  { $ch_seguro_hotel_look .= "SI<br />";} 
?>
<span id="id_read_on_ch_seguro_hotel" class="css_ch_seguro_hotel_line" style="<?php echo $sStyleReadLab_ch_seguro_hotel; ?>"><?php echo $this->form_format_readonly("ch_seguro_hotel", $this->form_encode_input($ch_seguro_hotel_look)); ?></span><span id="id_read_off_ch_seguro_hotel" class="css_read_off_ch_seguro_hotel css_ch_seguro_hotel_line" style="<?php echo $sStyleReadInp_ch_seguro_hotel; ?>"><?php echo "<div id=\"idAjaxCheckbox_ch_seguro_hotel\" style=\"display: inline-block\" class=\"css_ch_seguro_hotel_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_ch_seguro_hotel_line"><?php $tempOptionId = "id-opt-ch_seguro_hotel" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-ch_seguro_hotel sc-ui-checkbox-ch_seguro_hotel sc-js-input" name="ch_seguro_hotel[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_seguro_hotel'][] = '1'; ?>
<?php  if (in_array("1", $this->ch_seguro_hotel_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ch_seguro_hotel_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ch_seguro_hotel_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['cant_adultos'] = "CANTIDAD DE ADULTOS";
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

    <TD class="scFormDataOdd css_cant_adultos_line" id="hidden_field_data_cant_adultos" style="<?php echo $sStyleHidden_cant_adultos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_adultos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_adultos_label" style=""><span id="id_label_cant_adultos"><?php echo $this->nm_new_label['cant_adultos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cant_adultos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cant_adultos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_adultos"]) &&  $this->nmgp_cmp_readonly["cant_adultos"] == "on") { 

 ?>
<input type="hidden" name="cant_adultos" value="<?php echo $this->form_encode_input($cant_adultos) . "\">" . $cant_adultos . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_adultos" class="sc-ui-readonly-cant_adultos css_cant_adultos_line" style="<?php echo $sStyleReadLab_cant_adultos; ?>"><?php echo $this->form_format_readonly("cant_adultos", $this->form_encode_input($this->cant_adultos)); ?></span><span id="id_read_off_cant_adultos" class="css_read_off_cant_adultos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_adultos; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_adultos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_adultos" type=text name="cant_adultos" value="<?php echo $this->form_encode_input($cant_adultos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_adultos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_adultos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_adultos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
        $this->nm_new_label['cant_ninnos'] = "CANTIDAD DE MENORES";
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

    <TD class="scFormDataOdd css_cant_ninnos_line" id="hidden_field_data_cant_ninnos" style="<?php echo $sStyleHidden_cant_ninnos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_ninnos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_ninnos_label" style=""><span id="id_label_cant_ninnos"><?php echo $this->nm_new_label['cant_ninnos']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cant_ninnos']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['cant_ninnos'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_ninnos"]) &&  $this->nmgp_cmp_readonly["cant_ninnos"] == "on") { 

 ?>
<input type="hidden" name="cant_ninnos" value="<?php echo $this->form_encode_input($cant_ninnos) . "\">" . $cant_ninnos . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_ninnos" class="sc-ui-readonly-cant_ninnos css_cant_ninnos_line" style="<?php echo $sStyleReadLab_cant_ninnos; ?>"><?php echo $this->form_format_readonly("cant_ninnos", $this->form_encode_input($this->cant_ninnos)); ?></span><span id="id_read_off_cant_ninnos" class="css_read_off_cant_ninnos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_ninnos; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_ninnos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_ninnos" type=text name="cant_ninnos" value="<?php echo $this->form_encode_input($cant_ninnos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_ninnos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_ninnos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_ninnos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_ninnos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_ninnos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tiene_grupo']))
   {
       $this->nm_new_label['tiene_grupo'] = "¿CHECK-IN EN GRUPO?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiene_grupo = $this->tiene_grupo;
   $sStyleHidden_tiene_grupo = '';
   if (isset($this->nmgp_cmp_hidden['tiene_grupo']) && $this->nmgp_cmp_hidden['tiene_grupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiene_grupo']);
       $sStyleHidden_tiene_grupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiene_grupo = 'display: none;';
   $sStyleReadInp_tiene_grupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiene_grupo']) && $this->nmgp_cmp_readonly['tiene_grupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiene_grupo']);
       $sStyleReadLab_tiene_grupo = '';
       $sStyleReadInp_tiene_grupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiene_grupo']) && $this->nmgp_cmp_hidden['tiene_grupo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tiene_grupo" value="<?php echo $this->form_encode_input($this->tiene_grupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->tiene_grupo_1 = explode(";", trim($this->tiene_grupo));
  } 
  else
  {
      if (empty($this->tiene_grupo))
      {
          $this->tiene_grupo_1= array(); 
      } 
      else
      {
          $this->tiene_grupo_1= $this->tiene_grupo; 
          $this->tiene_grupo= ""; 
          foreach ($this->tiene_grupo_1 as $cada_tiene_grupo)
          {
             if (!empty($tiene_grupo))
             {
                 $this->tiene_grupo.= ";"; 
             } 
             $this->tiene_grupo.= $cada_tiene_grupo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_tiene_grupo_line" id="hidden_field_data_tiene_grupo" style="<?php echo $sStyleHidden_tiene_grupo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiene_grupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiene_grupo_label" style=""><span id="id_label_tiene_grupo"><?php echo $this->nm_new_label['tiene_grupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiene_grupo"]) &&  $this->nmgp_cmp_readonly["tiene_grupo"] == "on") { 

$tiene_grupo_look = "";
 if (in_array("1", $this->tiene_grupo_1))  { $tiene_grupo_look .= "Si<br />";} 
?>
<input type="hidden" name="tiene_grupo" value="<?php echo $this->form_encode_input($tiene_grupo) . "\">" . $tiene_grupo_look . ""; ?>
<?php } else { ?>

<?php

$tiene_grupo_look = "";
 if (in_array("1", $this->tiene_grupo_1))  { $tiene_grupo_look .= "Si<br />";} 
?>
<span id="id_read_on_tiene_grupo" class="css_tiene_grupo_line" style="<?php echo $sStyleReadLab_tiene_grupo; ?>"><?php echo $this->form_format_readonly("tiene_grupo", $this->form_encode_input($tiene_grupo_look)); ?></span><span id="id_read_off_tiene_grupo" class="css_read_off_tiene_grupo css_tiene_grupo_line" style="<?php echo $sStyleReadInp_tiene_grupo; ?>"><?php echo "<div id=\"idAjaxCheckbox_tiene_grupo\" style=\"display: inline-block\" class=\"css_tiene_grupo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tiene_grupo_line"><?php $tempOptionId = "id-opt-tiene_grupo" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-tiene_grupo sc-ui-checkbox-tiene_grupo sc-js-input" name="tiene_grupo[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tiene_grupo'][] = '1'; ?>
<?php  if (in_array("1", $this->tiene_grupo_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Si</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiene_grupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiene_grupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ch_tarifa_habitacion']))
   {
       $this->nm_new_label['ch_tarifa_habitacion'] = "TARIFA DE HABITACIÓN";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ch_tarifa_habitacion = $this->ch_tarifa_habitacion;
   $sStyleHidden_ch_tarifa_habitacion = '';
   if (isset($this->nmgp_cmp_hidden['ch_tarifa_habitacion']) && $this->nmgp_cmp_hidden['ch_tarifa_habitacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ch_tarifa_habitacion']);
       $sStyleHidden_ch_tarifa_habitacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ch_tarifa_habitacion = 'display: none;';
   $sStyleReadInp_ch_tarifa_habitacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ch_tarifa_habitacion']) && $this->nmgp_cmp_readonly['ch_tarifa_habitacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ch_tarifa_habitacion']);
       $sStyleReadLab_ch_tarifa_habitacion = '';
       $sStyleReadInp_ch_tarifa_habitacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ch_tarifa_habitacion']) && $this->nmgp_cmp_hidden['ch_tarifa_habitacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ch_tarifa_habitacion" value="<?php echo $this->form_encode_input($this->ch_tarifa_habitacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ch_tarifa_habitacion_line" id="hidden_field_data_ch_tarifa_habitacion" style="<?php echo $sStyleHidden_ch_tarifa_habitacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ch_tarifa_habitacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ch_tarifa_habitacion_label" style=""><span id="id_label_ch_tarifa_habitacion"><?php echo $this->nm_new_label['ch_tarifa_habitacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ch_tarifa_habitacion"]) &&  $this->nmgp_cmp_readonly["ch_tarifa_habitacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

      $ch_seguro_hotel_val_str = str_replace("'", "", $ch_seguro_hotel_val_str);
      $tiene_grupo_val_str = str_replace("'", "", $tiene_grupo_val_str);
      $salida_mismo_dia_val_str = str_replace("'", "", $salida_mismo_dia_val_str);
      $ch_persona_adicional_val_str = str_replace("'", "", $ch_persona_adicional_val_str);
      $habit_principal_val_str = str_replace("'", "", $habit_principal_val_str);
   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT     idarticulo,     CONCAT(referencia_anter, ' - ', nombre)  FROM      articulo  WHERE FIND_IN_SET(idarticulo, (select tarifas_habitaciones from hotel_config))";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_tarifa_habitacion'][] = $rs->fields[0];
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
   $ch_tarifa_habitacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ch_tarifa_habitacion_1))
          {
              foreach ($this->ch_tarifa_habitacion_1 as $tmp_ch_tarifa_habitacion)
              {
                  if (trim($tmp_ch_tarifa_habitacion) === trim($cadaselect[1])) { $ch_tarifa_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ch_tarifa_habitacion) === trim($cadaselect[1])) { $ch_tarifa_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ch_tarifa_habitacion" value="<?php echo $this->form_encode_input($ch_tarifa_habitacion) . "\">" . $ch_tarifa_habitacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ch_tarifa_habitacion();
   $x = 0 ; 
   $ch_tarifa_habitacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ch_tarifa_habitacion_1))
          {
              foreach ($this->ch_tarifa_habitacion_1 as $tmp_ch_tarifa_habitacion)
              {
                  if (trim($tmp_ch_tarifa_habitacion) === trim($cadaselect[1])) { $ch_tarifa_habitacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ch_tarifa_habitacion) === trim($cadaselect[1])) { $ch_tarifa_habitacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ch_tarifa_habitacion_look))
          {
              $ch_tarifa_habitacion_look = $this->ch_tarifa_habitacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ch_tarifa_habitacion\" class=\"css_ch_tarifa_habitacion_line\" style=\"" .  $sStyleReadLab_ch_tarifa_habitacion . "\">" . $this->form_format_readonly("ch_tarifa_habitacion", $this->form_encode_input($ch_tarifa_habitacion_look)) . "</span><span id=\"id_read_off_ch_tarifa_habitacion\" class=\"css_read_off_ch_tarifa_habitacion" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ch_tarifa_habitacion . "\">";
   echo " <span id=\"idAjaxSelect_ch_tarifa_habitacion\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ch_tarifa_habitacion_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ch_tarifa_habitacion\" name=\"ch_tarifa_habitacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ch_tarifa_habitacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ch_tarifa_habitacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ch_tarifa_habitacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ch_tarifa_habitacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ch_habitacion_id']))
   {
       $this->nm_new_label['ch_habitacion_id'] = "HABITACIÓN / AMBIENTE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ch_habitacion_id = $this->ch_habitacion_id;
   $sStyleHidden_ch_habitacion_id = '';
   if (isset($this->nmgp_cmp_hidden['ch_habitacion_id']) && $this->nmgp_cmp_hidden['ch_habitacion_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ch_habitacion_id']);
       $sStyleHidden_ch_habitacion_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ch_habitacion_id = 'display: none;';
   $sStyleReadInp_ch_habitacion_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ch_habitacion_id']) && $this->nmgp_cmp_readonly['ch_habitacion_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ch_habitacion_id']);
       $sStyleReadLab_ch_habitacion_id = '';
       $sStyleReadInp_ch_habitacion_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ch_habitacion_id']) && $this->nmgp_cmp_hidden['ch_habitacion_id'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ch_habitacion_id" value="<?php echo $this->form_encode_input($this->ch_habitacion_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ch_habitacion_id_line" id="hidden_field_data_ch_habitacion_id" style="<?php echo $sStyleHidden_ch_habitacion_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ch_habitacion_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ch_habitacion_id_label" style=""><span id="id_label_ch_habitacion_id"><?php echo $this->nm_new_label['ch_habitacion_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ch_habitacion_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ch_habitacion_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ch_habitacion_id"]) &&  $this->nmgp_cmp_readonly["ch_habitacion_id"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $nm_comando = "SELECT id, titulo FROM      (SELECT  	hh.id as id, 	CONCAT(hh.codigo, ' - ', hh.descripcion) as titulo, 	CONCAT(             (COALESCE((SELECT hr.estado as est  	    FROM hotel_reservas hr  	    WHERE                  hr.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_reserva_habitaciones WHERE reserva_id = hr.id) AND 		((hr.fecha_ingreso BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(hr.fecha_salida BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso_ch'] . " 15:00:00' >= hr.fecha_ingreso) AND  		('" . $_SESSION['f_salida_ch'] . " 14:59:59' <= hr.fecha_salida))) LIMIT 1), 0)), 	    (COALESCE((SELECT hc.estado as estado_checkin  	    FROM hotel_checkin hc  	    WHERE  	        hc.estado = 1 AND hh.id IN (SELECT habitacion_id FROM hotel_chekin_habitaciones WHERE chekin_id = hc.id) AND  		((hc.fecha_entrada BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(hc.fecha_salida BETWEEN '" . $_SESSION['f_ingreso_ch'] . " 15:00:00' AND '" . $_SESSION['f_salida_ch'] . " 14:59:59') OR 		(('" . $_SESSION['f_ingreso_ch'] . " 15:00:00' >= hc.fecha_entrada) AND  		('" . $_SESSION['f_salida_ch'] . " 14:59:59' <= hc.fecha_salida))) LIMIT 1), 0))) AS estado     FROM  	hotel_habitaciones hh     WHERE         hh.desactivada = 0 AND hh.centro_costo = '" . $_SESSION['usr_centrocostos'] . "' AND hh.es_opcional != 1 AND hh.estado = 0 " . $_SESSION['hab_id'] . " ORDER BY hh.es_ambiente ASC, hh.codigo) AS habitaciones WHERE estado in (30, 22, 00, 02)";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'][] = $rs->fields[0];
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
   $ch_habitacion_id_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ch_habitacion_id_1))
          {
              foreach ($this->ch_habitacion_id_1 as $tmp_ch_habitacion_id)
              {
                  if (trim($tmp_ch_habitacion_id) === trim($cadaselect[1])) { $ch_habitacion_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ch_habitacion_id) === trim($cadaselect[1])) { $ch_habitacion_id_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ch_habitacion_id" value="<?php echo $this->form_encode_input($ch_habitacion_id) . "\">" . $ch_habitacion_id_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ch_habitacion_id();
   $x = 0 ; 
   $ch_habitacion_id_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ch_habitacion_id_1))
          {
              foreach ($this->ch_habitacion_id_1 as $tmp_ch_habitacion_id)
              {
                  if (trim($tmp_ch_habitacion_id) === trim($cadaselect[1])) { $ch_habitacion_id_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ch_habitacion_id) === trim($cadaselect[1])) { $ch_habitacion_id_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ch_habitacion_id_look))
          {
              $ch_habitacion_id_look = $this->ch_habitacion_id;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ch_habitacion_id\" class=\"css_ch_habitacion_id_line\" style=\"" .  $sStyleReadLab_ch_habitacion_id . "\">" . $this->form_format_readonly("ch_habitacion_id", $this->form_encode_input($ch_habitacion_id_look)) . "</span><span id=\"id_read_off_ch_habitacion_id\" class=\"css_read_off_ch_habitacion_id" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ch_habitacion_id . "\">";
   echo " <span id=\"idAjaxSelect_ch_habitacion_id\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ch_habitacion_id_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ch_habitacion_id\" name=\"ch_habitacion_id\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ch_habitacion_id'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ch_habitacion_id) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ch_habitacion_id)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ch_habitacion_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ch_habitacion_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['salida_mismo_dia']))
   {
       $this->nm_new_label['salida_mismo_dia'] = "¿SALIDA EL MISMO DÍA?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salida_mismo_dia = $this->salida_mismo_dia;
   $sStyleHidden_salida_mismo_dia = '';
   if (isset($this->nmgp_cmp_hidden['salida_mismo_dia']) && $this->nmgp_cmp_hidden['salida_mismo_dia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salida_mismo_dia']);
       $sStyleHidden_salida_mismo_dia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salida_mismo_dia = 'display: none;';
   $sStyleReadInp_salida_mismo_dia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salida_mismo_dia']) && $this->nmgp_cmp_readonly['salida_mismo_dia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salida_mismo_dia']);
       $sStyleReadLab_salida_mismo_dia = '';
       $sStyleReadInp_salida_mismo_dia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salida_mismo_dia']) && $this->nmgp_cmp_hidden['salida_mismo_dia'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="salida_mismo_dia" value="<?php echo $this->form_encode_input($this->salida_mismo_dia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->salida_mismo_dia_1 = explode(";", trim($this->salida_mismo_dia));
  } 
  else
  {
      if (empty($this->salida_mismo_dia))
      {
          $this->salida_mismo_dia_1= array(); 
      } 
      else
      {
          $this->salida_mismo_dia_1= $this->salida_mismo_dia; 
          $this->salida_mismo_dia= ""; 
          foreach ($this->salida_mismo_dia_1 as $cada_salida_mismo_dia)
          {
             if (!empty($salida_mismo_dia))
             {
                 $this->salida_mismo_dia.= ";"; 
             } 
             $this->salida_mismo_dia.= $cada_salida_mismo_dia; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_salida_mismo_dia_line" id="hidden_field_data_salida_mismo_dia" style="<?php echo $sStyleHidden_salida_mismo_dia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salida_mismo_dia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_salida_mismo_dia_label" style=""><span id="id_label_salida_mismo_dia"><?php echo $this->nm_new_label['salida_mismo_dia']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Indica que el husped se quedará una sola noche<br> y sale el mismo día que ingresa. <br/>(Esto se verá reflejado en <br>la factura y tarjeta de registro)</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Indica que el husped se quedará una sola noche<br> y sale el mismo día que ingresa. <br/>(Esto se verá reflejado en <br>la factura y tarjeta de registro)</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salida_mismo_dia"]) &&  $this->nmgp_cmp_readonly["salida_mismo_dia"] == "on") { 

$salida_mismo_dia_look = "";
 if (in_array("1", $this->salida_mismo_dia_1))  { $salida_mismo_dia_look .= "<br />";} 
?>
<input type="hidden" name="salida_mismo_dia" value="<?php echo $this->form_encode_input($salida_mismo_dia) . "\">" . $salida_mismo_dia_look . ""; ?>
<?php } else { ?>

<?php

$salida_mismo_dia_look = "";
 if (in_array("1", $this->salida_mismo_dia_1))  { $salida_mismo_dia_look .= "<br />";} 
?>
<span id="id_read_on_salida_mismo_dia" class="css_salida_mismo_dia_line" style="<?php echo $sStyleReadLab_salida_mismo_dia; ?>"><?php echo $this->form_format_readonly("salida_mismo_dia", $this->form_encode_input($salida_mismo_dia_look)); ?></span><span id="id_read_off_salida_mismo_dia" class="css_read_off_salida_mismo_dia css_salida_mismo_dia_line" style="<?php echo $sStyleReadInp_salida_mismo_dia; ?>"><?php echo "<div id=\"idAjaxCheckbox_salida_mismo_dia\" style=\"display: inline-block\" class=\"css_salida_mismo_dia_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_salida_mismo_dia_line"><?php $tempOptionId = "id-opt-salida_mismo_dia" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-salida_mismo_dia sc-ui-checkbox-salida_mismo_dia sc-js-input" name="salida_mismo_dia[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_salida_mismo_dia'][] = '1'; ?>
<?php  if (in_array("1", $this->salida_mismo_dia_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salida_mismo_dia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salida_mismo_dia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_salida_mismo_dia_dumb = ('' == $sStyleHidden_salida_mismo_dia) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_salida_mismo_dia_dumb" style="<?php echo $sStyleHidden_salida_mismo_dia_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>INFORMACIÓN DEL REGISTRO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ciudad_origen_id']))
    {
        $this->nm_new_label['ciudad_origen_id'] = "CIUDAD DE ORIGEN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciudad_origen_id = $this->ciudad_origen_id;
   $sStyleHidden_ciudad_origen_id = '';
   if (isset($this->nmgp_cmp_hidden['ciudad_origen_id']) && $this->nmgp_cmp_hidden['ciudad_origen_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciudad_origen_id']);
       $sStyleHidden_ciudad_origen_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciudad_origen_id = 'display: none;';
   $sStyleReadInp_ciudad_origen_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciudad_origen_id']) && $this->nmgp_cmp_readonly['ciudad_origen_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciudad_origen_id']);
       $sStyleReadLab_ciudad_origen_id = '';
       $sStyleReadInp_ciudad_origen_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciudad_origen_id']) && $this->nmgp_cmp_hidden['ciudad_origen_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ciudad_origen_id" value="<?php echo $this->form_encode_input($ciudad_origen_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciudad_origen_id_line" id="hidden_field_data_ciudad_origen_id" style="<?php echo $sStyleHidden_ciudad_origen_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciudad_origen_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciudad_origen_id_label" style=""><span id="id_label_ciudad_origen_id"><?php echo $this->nm_new_label['ciudad_origen_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ciudad_origen_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ciudad_origen_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ciudad_origen_id"]) &&  $this->nmgp_cmp_readonly["ciudad_origen_id"] == "on") { 

 ?>
<input type="hidden" name="ciudad_origen_id" value="<?php echo $this->form_encode_input($ciudad_origen_id) . "\">" . $ciudad_origen_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['ciudad_origen_id'] = $this->ciudad_origen_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ciudad_origen_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ciudad_origen_id), 1, -1) . " ORDER BY nombremunicipio";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->ciudad_origen_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad_origen_id])) ? $aLookup[0][$unformatted_value_ciudad_origen_id] : $this->ciudad_origen_id;
$ciudad_origen_id_look = (isset($aLookup[0][$unformatted_value_ciudad_origen_id])) ? $aLookup[0][$unformatted_value_ciudad_origen_id] : $this->ciudad_origen_id;
?>
<span id="id_read_on_ciudad_origen_id" class="sc-ui-readonly-ciudad_origen_id css_ciudad_origen_id_line" style="<?php echo $sStyleReadLab_ciudad_origen_id; ?>"><?php echo $this->form_format_readonly("ciudad_origen_id", str_replace("<", "&lt;", $ciudad_origen_id_look)); ?></span><span id="id_read_off_ciudad_origen_id" class="css_read_off_ciudad_origen_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ciudad_origen_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_ciudad_origen_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_ciudad_origen_id" type=text name="ciudad_origen_id" value="<?php echo $this->form_encode_input($ciudad_origen_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ciudad_origen_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ciudad_origen_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ciudad_origen_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ciudad_origen_id'] = $this->ciudad_origen_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ciudad_origen_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ciudad_origen_id), 1, -1) . " ORDER BY nombremunicipio";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->ciudad_origen_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_origen_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad_origen_id])) ? $aLookup[0][$unformatted_value_ciudad_origen_id] : '';
$ciudad_origen_id_look = (isset($aLookup[0][$unformatted_value_ciudad_origen_id])) ? $aLookup[0][$unformatted_value_ciudad_origen_id] : '';
?>
<select id="id_ac_ciudad_origen_id" class="scFormObjectOdd sc-ui-autocomp-ciudad_origen_id css_ciudad_origen_id_obj sc-js-input"><?php if ('' != $unformatted_value_ciudad_origen_id) { ?><option value="<?php echo $unformatted_value_ciudad_origen_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciudad_origen_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciudad_origen_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais_origen_id']))
    {
        $this->nm_new_label['pais_origen_id'] = "PAÍS DE ORIGEN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais_origen_id = $this->pais_origen_id;
   $sStyleHidden_pais_origen_id = '';
   if (isset($this->nmgp_cmp_hidden['pais_origen_id']) && $this->nmgp_cmp_hidden['pais_origen_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais_origen_id']);
       $sStyleHidden_pais_origen_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais_origen_id = 'display: none;';
   $sStyleReadInp_pais_origen_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais_origen_id']) && $this->nmgp_cmp_readonly['pais_origen_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais_origen_id']);
       $sStyleReadLab_pais_origen_id = '';
       $sStyleReadInp_pais_origen_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais_origen_id']) && $this->nmgp_cmp_hidden['pais_origen_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais_origen_id" value="<?php echo $this->form_encode_input($pais_origen_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_origen_id_line" id="hidden_field_data_pais_origen_id" style="<?php echo $sStyleHidden_pais_origen_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_origen_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_origen_id_label" style=""><span id="id_label_pais_origen_id"><?php echo $this->nm_new_label['pais_origen_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['pais_origen_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['pais_origen_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais_origen_id"]) &&  $this->nmgp_cmp_readonly["pais_origen_id"] == "on") { 

 ?>
<input type="hidden" name="pais_origen_id" value="<?php echo $this->form_encode_input($pais_origen_id) . "\">" . $pais_origen_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais_origen_id'] = $this->pais_origen_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_origen_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_origen_id), 1, -1) . " ORDER BY name";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->pais_origen_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_origen_id])) ? $aLookup[0][$unformatted_value_pais_origen_id] : $this->pais_origen_id;
$pais_origen_id_look = (isset($aLookup[0][$unformatted_value_pais_origen_id])) ? $aLookup[0][$unformatted_value_pais_origen_id] : $this->pais_origen_id;
?>
<span id="id_read_on_pais_origen_id" class="sc-ui-readonly-pais_origen_id css_pais_origen_id_line" style="<?php echo $sStyleReadLab_pais_origen_id; ?>"><?php echo $this->form_format_readonly("pais_origen_id", str_replace("<", "&lt;", $pais_origen_id_look)); ?></span><span id="id_read_off_pais_origen_id" class="css_read_off_pais_origen_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pais_origen_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_origen_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_pais_origen_id" type=text name="pais_origen_id" value="<?php echo $this->form_encode_input($pais_origen_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_origen_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_origen_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pais_origen_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais_origen_id'] = $this->pais_origen_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_origen_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_origen_id), 1, -1) . " ORDER BY name";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->pais_origen_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_origen_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_origen_id])) ? $aLookup[0][$unformatted_value_pais_origen_id] : '';
$pais_origen_id_look = (isset($aLookup[0][$unformatted_value_pais_origen_id])) ? $aLookup[0][$unformatted_value_pais_origen_id] : '';
?>
<select id="id_ac_pais_origen_id" class="scFormObjectOdd sc-ui-autocomp-pais_origen_id css_pais_origen_id_obj sc-js-input"><?php if ('' != $unformatted_value_pais_origen_id) { ?><option value="<?php echo $unformatted_value_pais_origen_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_origen_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_origen_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['proposito_viaje']))
   {
       $this->nm_new_label['proposito_viaje'] = "PROPOSITO DEL VIAJE";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proposito_viaje = $this->proposito_viaje;
   $sStyleHidden_proposito_viaje = '';
   if (isset($this->nmgp_cmp_hidden['proposito_viaje']) && $this->nmgp_cmp_hidden['proposito_viaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proposito_viaje']);
       $sStyleHidden_proposito_viaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proposito_viaje = 'display: none;';
   $sStyleReadInp_proposito_viaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proposito_viaje']) && $this->nmgp_cmp_readonly['proposito_viaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proposito_viaje']);
       $sStyleReadLab_proposito_viaje = '';
       $sStyleReadInp_proposito_viaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proposito_viaje']) && $this->nmgp_cmp_hidden['proposito_viaje'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="proposito_viaje" value="<?php echo $this->form_encode_input($this->proposito_viaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proposito_viaje_line" id="hidden_field_data_proposito_viaje" style="<?php echo $sStyleHidden_proposito_viaje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proposito_viaje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proposito_viaje_label" style=""><span id="id_label_proposito_viaje"><?php echo $this->nm_new_label['proposito_viaje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['proposito_viaje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['proposito_viaje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proposito_viaje"]) &&  $this->nmgp_cmp_readonly["proposito_viaje"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, titulo  FROM hotel_proposito_viaje  ORDER BY titulo";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'][] = $rs->fields[0];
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
   $proposito_viaje_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->proposito_viaje_1))
          {
              foreach ($this->proposito_viaje_1 as $tmp_proposito_viaje)
              {
                  if (trim($tmp_proposito_viaje) === trim($cadaselect[1])) { $proposito_viaje_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->proposito_viaje) === trim($cadaselect[1])) { $proposito_viaje_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="proposito_viaje" value="<?php echo $this->form_encode_input($proposito_viaje) . "\">" . $proposito_viaje_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_proposito_viaje();
   $x = 0 ; 
   $proposito_viaje_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->proposito_viaje_1))
          {
              foreach ($this->proposito_viaje_1 as $tmp_proposito_viaje)
              {
                  if (trim($tmp_proposito_viaje) === trim($cadaselect[1])) { $proposito_viaje_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->proposito_viaje) === trim($cadaselect[1])) { $proposito_viaje_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($proposito_viaje_look))
          {
              $proposito_viaje_look = $this->proposito_viaje;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_proposito_viaje\" class=\"css_proposito_viaje_line\" style=\"" .  $sStyleReadLab_proposito_viaje . "\">" . $this->form_format_readonly("proposito_viaje", $this->form_encode_input($proposito_viaje_look)) . "</span><span id=\"id_read_off_proposito_viaje\" class=\"css_read_off_proposito_viaje" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_proposito_viaje . "\">";
   echo " <span id=\"idAjaxSelect_proposito_viaje\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_proposito_viaje_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_proposito_viaje\" name=\"proposito_viaje\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_proposito_viaje'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;","Elija una opción") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->proposito_viaje) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->proposito_viaje)) 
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
   if (isset($this->Ini->sc_lig_md5["form_hotel_proposito_viaje"]) && $this->Ini->sc_lig_md5["form_hotel_proposito_viaje"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_proposito_viaje*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_checkin_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_hotel_checkin_mob_lkpedt_refresh_proposito_viaje*scoutnmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "", "", "fldedt_proposito_viaje", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "thickbox", "" . $this->Ini->link_form_hotel_proposito_viaje_edit . "?script_case_init=" . $this->Ini->sc_page . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=form_hotel_checkin_mob&KeepThis=true&TB_iframe=true&height=440&width=630&modal=true", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proposito_viaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proposito_viaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ciudad_destino_id']))
    {
        $this->nm_new_label['ciudad_destino_id'] = "CIUDAD DE DESTINO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciudad_destino_id = $this->ciudad_destino_id;
   $sStyleHidden_ciudad_destino_id = '';
   if (isset($this->nmgp_cmp_hidden['ciudad_destino_id']) && $this->nmgp_cmp_hidden['ciudad_destino_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciudad_destino_id']);
       $sStyleHidden_ciudad_destino_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciudad_destino_id = 'display: none;';
   $sStyleReadInp_ciudad_destino_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciudad_destino_id']) && $this->nmgp_cmp_readonly['ciudad_destino_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciudad_destino_id']);
       $sStyleReadLab_ciudad_destino_id = '';
       $sStyleReadInp_ciudad_destino_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciudad_destino_id']) && $this->nmgp_cmp_hidden['ciudad_destino_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ciudad_destino_id" value="<?php echo $this->form_encode_input($ciudad_destino_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciudad_destino_id_line" id="hidden_field_data_ciudad_destino_id" style="<?php echo $sStyleHidden_ciudad_destino_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciudad_destino_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciudad_destino_id_label" style=""><span id="id_label_ciudad_destino_id"><?php echo $this->nm_new_label['ciudad_destino_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ciudad_destino_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['ciudad_destino_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ciudad_destino_id"]) &&  $this->nmgp_cmp_readonly["ciudad_destino_id"] == "on") { 

 ?>
<input type="hidden" name="ciudad_destino_id" value="<?php echo $this->form_encode_input($ciudad_destino_id) . "\">" . $ciudad_destino_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['ciudad_destino_id'] = $this->ciudad_destino_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ciudad_destino_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ciudad_destino_id), 1, -1) . " ORDER BY nombremunicipio";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->ciudad_destino_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad_destino_id])) ? $aLookup[0][$unformatted_value_ciudad_destino_id] : $this->ciudad_destino_id;
$ciudad_destino_id_look = (isset($aLookup[0][$unformatted_value_ciudad_destino_id])) ? $aLookup[0][$unformatted_value_ciudad_destino_id] : $this->ciudad_destino_id;
?>
<span id="id_read_on_ciudad_destino_id" class="sc-ui-readonly-ciudad_destino_id css_ciudad_destino_id_line" style="<?php echo $sStyleReadLab_ciudad_destino_id; ?>"><?php echo $this->form_format_readonly("ciudad_destino_id", str_replace("<", "&lt;", $ciudad_destino_id_look)); ?></span><span id="id_read_off_ciudad_destino_id" class="css_read_off_ciudad_destino_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ciudad_destino_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_ciudad_destino_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_ciudad_destino_id" type=text name="ciudad_destino_id" value="<?php echo $this->form_encode_input($ciudad_destino_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ciudad_destino_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ciudad_destino_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ciudad_destino_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ciudad_destino_id'] = $this->ciudad_destino_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ciudad_destino_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idmunicipios, nombremunicipio FROM municipio WHERE idmunicipios = " . substr($this->Db->qstr($this->ciudad_destino_id), 1, -1) . " ORDER BY nombremunicipio";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->ciudad_destino_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_ciudad_destino_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ciudad_destino_id])) ? $aLookup[0][$unformatted_value_ciudad_destino_id] : '';
$ciudad_destino_id_look = (isset($aLookup[0][$unformatted_value_ciudad_destino_id])) ? $aLookup[0][$unformatted_value_ciudad_destino_id] : '';
?>
<select id="id_ac_ciudad_destino_id" class="scFormObjectOdd sc-ui-autocomp-ciudad_destino_id css_ciudad_destino_id_obj sc-js-input"><?php if ('' != $unformatted_value_ciudad_destino_id) { ?><option value="<?php echo $unformatted_value_ciudad_destino_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciudad_destino_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciudad_destino_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pais_destino_id']))
    {
        $this->nm_new_label['pais_destino_id'] = "PAÍS DE DESTINO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais_destino_id = $this->pais_destino_id;
   $sStyleHidden_pais_destino_id = '';
   if (isset($this->nmgp_cmp_hidden['pais_destino_id']) && $this->nmgp_cmp_hidden['pais_destino_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais_destino_id']);
       $sStyleHidden_pais_destino_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais_destino_id = 'display: none;';
   $sStyleReadInp_pais_destino_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais_destino_id']) && $this->nmgp_cmp_readonly['pais_destino_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais_destino_id']);
       $sStyleReadLab_pais_destino_id = '';
       $sStyleReadInp_pais_destino_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais_destino_id']) && $this->nmgp_cmp_hidden['pais_destino_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pais_destino_id" value="<?php echo $this->form_encode_input($pais_destino_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_destino_id_line" id="hidden_field_data_pais_destino_id" style="<?php echo $sStyleHidden_pais_destino_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_destino_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_destino_id_label" style=""><span id="id_label_pais_destino_id"><?php echo $this->nm_new_label['pais_destino_id']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['pais_destino_id']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['php_cmp_required']['pais_destino_id'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais_destino_id"]) &&  $this->nmgp_cmp_readonly["pais_destino_id"] == "on") { 

 ?>
<input type="hidden" name="pais_destino_id" value="<?php echo $this->form_encode_input($pais_destino_id) . "\">" . $pais_destino_id . ""; ?>
<?php } else { ?>

<?php
$aRecData['pais_destino_id'] = $this->pais_destino_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_destino_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_destino_id), 1, -1) . " ORDER BY name";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->pais_destino_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_destino_id])) ? $aLookup[0][$unformatted_value_pais_destino_id] : $this->pais_destino_id;
$pais_destino_id_look = (isset($aLookup[0][$unformatted_value_pais_destino_id])) ? $aLookup[0][$unformatted_value_pais_destino_id] : $this->pais_destino_id;
?>
<span id="id_read_on_pais_destino_id" class="sc-ui-readonly-pais_destino_id css_pais_destino_id_line" style="<?php echo $sStyleReadLab_pais_destino_id; ?>"><?php echo $this->form_format_readonly("pais_destino_id", str_replace("<", "&lt;", $pais_destino_id_look)); ?></span><span id="id_read_off_pais_destino_id" class="css_read_off_pais_destino_id<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pais_destino_id; ?>">
 <input class="sc-js-input scFormObjectOdd css_pais_destino_id_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_pais_destino_id" type=text name="pais_destino_id" value="<?php echo $this->form_encode_input($pais_destino_id) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pais_destino_id']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pais_destino_id']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pais_destino_id']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['pais_destino_id'] = $this->pais_destino_id;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("pais_destino_id");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name FROM country WHERE id = " . substr($this->Db->qstr($this->pais_destino_id), 1, -1) . " ORDER BY name";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->pais_destino_id)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_pais_destino_id'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_pais_destino_id])) ? $aLookup[0][$unformatted_value_pais_destino_id] : '';
$pais_destino_id_look = (isset($aLookup[0][$unformatted_value_pais_destino_id])) ? $aLookup[0][$unformatted_value_pais_destino_id] : '';
?>
<select id="id_ac_pais_destino_id" class="scFormObjectOdd sc-ui-autocomp-pais_destino_id css_pais_destino_id_obj sc-js-input"><?php if ('' != $unformatted_value_pais_destino_id) { ?><option value="<?php echo $unformatted_value_pais_destino_id ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_destino_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_destino_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_maletas']))
    {
        $this->nm_new_label['cant_maletas'] = "CANTIDAD DE MALETAS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_maletas = $this->cant_maletas;
   $sStyleHidden_cant_maletas = '';
   if (isset($this->nmgp_cmp_hidden['cant_maletas']) && $this->nmgp_cmp_hidden['cant_maletas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_maletas']);
       $sStyleHidden_cant_maletas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_maletas = 'display: none;';
   $sStyleReadInp_cant_maletas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_maletas']) && $this->nmgp_cmp_readonly['cant_maletas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_maletas']);
       $sStyleReadLab_cant_maletas = '';
       $sStyleReadInp_cant_maletas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_maletas']) && $this->nmgp_cmp_hidden['cant_maletas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_maletas" value="<?php echo $this->form_encode_input($cant_maletas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_maletas_line" id="hidden_field_data_cant_maletas" style="<?php echo $sStyleHidden_cant_maletas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_maletas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_maletas_label" style=""><span id="id_label_cant_maletas"><?php echo $this->nm_new_label['cant_maletas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_maletas"]) &&  $this->nmgp_cmp_readonly["cant_maletas"] == "on") { 

 ?>
<input type="hidden" name="cant_maletas" value="<?php echo $this->form_encode_input($cant_maletas) . "\">" . $cant_maletas . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_maletas" class="sc-ui-readonly-cant_maletas css_cant_maletas_line" style="<?php echo $sStyleReadLab_cant_maletas; ?>"><?php echo $this->form_format_readonly("cant_maletas", $this->form_encode_input($this->cant_maletas)); ?></span><span id="id_read_off_cant_maletas" class="css_read_off_cant_maletas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_maletas; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_maletas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cant_maletas" type=text name="cant_maletas" value="<?php echo $this->form_encode_input($cant_maletas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_maletas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_maletas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_maletas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_maletas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_maletas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['placa_veh']))
    {
        $this->nm_new_label['placa_veh'] = "PLACA DEL VEHÍCULO";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $placa_veh = $this->placa_veh;
   $sStyleHidden_placa_veh = '';
   if (isset($this->nmgp_cmp_hidden['placa_veh']) && $this->nmgp_cmp_hidden['placa_veh'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['placa_veh']);
       $sStyleHidden_placa_veh = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_placa_veh = 'display: none;';
   $sStyleReadInp_placa_veh = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['placa_veh']) && $this->nmgp_cmp_readonly['placa_veh'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['placa_veh']);
       $sStyleReadLab_placa_veh = '';
       $sStyleReadInp_placa_veh = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['placa_veh']) && $this->nmgp_cmp_hidden['placa_veh'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="placa_veh" value="<?php echo $this->form_encode_input($placa_veh) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_placa_veh_line" id="hidden_field_data_placa_veh" style="<?php echo $sStyleHidden_placa_veh; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_placa_veh_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_placa_veh_label" style=""><span id="id_label_placa_veh"><?php echo $this->nm_new_label['placa_veh']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["placa_veh"]) &&  $this->nmgp_cmp_readonly["placa_veh"] == "on") { 

 ?>
<input type="hidden" name="placa_veh" value="<?php echo $this->form_encode_input($placa_veh) . "\">" . $placa_veh . ""; ?>
<?php } else { ?>
<span id="id_read_on_placa_veh" class="sc-ui-readonly-placa_veh css_placa_veh_line" style="<?php echo $sStyleReadLab_placa_veh; ?>"><?php echo $this->form_format_readonly("placa_veh", $this->form_encode_input($this->placa_veh)); ?></span><span id="id_read_off_placa_veh" class="css_read_off_placa_veh<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_placa_veh; ?>">
 <input class="sc-js-input scFormObjectOdd css_placa_veh_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_placa_veh" type=text name="placa_veh" value="<?php echo $this->form_encode_input($placa_veh) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("abcdefghijklmnopqrstuvwxyz0123456789") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_placa_veh_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_placa_veh_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_placa_veh_dumb = ('' == $sStyleHidden_placa_veh) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_placa_veh_dumb" style="<?php echo $sStyleHidden_placa_veh_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>OBSERVACIONES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observacion']))
    {
        $this->nm_new_label['observacion'] = "OBSERVACIONES";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observacion = $this->observacion;
   $sStyleHidden_observacion = '';
   if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observacion']);
       $sStyleHidden_observacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observacion = 'display: none;';
   $sStyleReadInp_observacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observacion']) && $this->nmgp_cmp_readonly['observacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observacion']);
       $sStyleReadLab_observacion = '';
       $sStyleReadInp_observacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observacion_line" id="hidden_field_data_observacion" style="<?php echo $sStyleHidden_observacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observacion_label" style=""><span id="id_label_observacion"><?php echo $this->nm_new_label['observacion']; ?></span></span><br>
<?php
$observacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($observacion_val)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="3" cols="100"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
