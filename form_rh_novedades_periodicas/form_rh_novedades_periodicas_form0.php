<?php
class form_rh_novedades_periodicas_form extends form_rh_novedades_periodicas_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " rh_novedades_periodicas"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " rh_novedades_periodicas"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_redir_atualiz'] == 'ok')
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
<?php
$miniCalendarFA = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha_final_rec_ button {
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_rh_novedades_periodicas/form_rh_novedades_periodicas_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_rh_novedades_periodicas_sajax_js.php");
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
<?php

include_once('form_rh_novedades_periodicas_jquery.php');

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


  scJQGeneralAdd();

  scJQPopupAdd('');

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

  var iSeq_novedad_ = $(".sc-ui-autocomp-novedad_", elem).attr("id").substr(14);

  $(".sc-ui-autocomp-novedad_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "novedad_" != sId ? sId.substr(8) : "";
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
    url: "form_rh_novedades_periodicas.php",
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
      nmgp_parms: "NM_ajax_opcao?#?autocomp_novedad_",
      script_case_init: document.F2.script_case_init.value
     }
     return query;
    }
   }
  }).on("change", function(e) {
   var sId = $(this).attr("id").substr(6);
   $("#id_sc_field_" + sId).trigger("change");
  }).on("select2:open", function(e) {
   var sId = $(this).attr("id").substr(6), sRow = "novedad_" != sId ? sId.substr(8) : "";
   sc_form_rh_novedades_periodicas_novedad__onfocus("id_sc_field_" + sId, sRow);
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
$str_iframe_body = 'margin-left: 0px; margin-right: 0px; margin-top: 0px; margin-bottom: 0px;';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_rh_novedades_periodicas_js0.php");
?>
<script type="text/javascript"> 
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
$_SESSION['scriptcase']['error_span_title']['form_rh_novedades_periodicas'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_rh_novedades_periodicas'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " rh_novedades_periodicas"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " rh_novedades_periodicas"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($this->Embutida_form) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-1", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bnovo", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-2", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bincluir", "scBtnFn_sys_format_inc()", "scBtnFn_sys_format_inc()", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-3", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "scBtnFn_sys_format_cnl()", "scBtnFn_sys_format_cnl()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!isset($this->Grid_editavel) || !$this->Grid_editavel) && (!$this->Embutida_form) && (!$this->Embutida_call || $this->Embutida_multi)) {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['idt_empleado_']))
   {
       $this->nmgp_cmp_hidden['idt_empleado_'] = 'off';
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
   <?php if (isset($this->nmgp_cmp_hidden['novedad_']) && $this->nmgp_cmp_hidden['novedad_'] == 'off') { $sStyleHidden_novedad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['novedad_']) || $this->nmgp_cmp_hidden['novedad_'] == 'on') {
      if (!isset($this->nm_new_label['novedad_'])) {
          $this->nm_new_label['novedad_'] = "Novedad"; } ?>

    <TD class="scFormLabelOddMult css_novedad__label" id="hidden_field_label_novedad_" style="<?php echo $sStyleHidden_novedad_; ?>" > <?php echo $this->nm_new_label['novedad_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_dia_']) && $this->nmgp_cmp_hidden['valor_dia_'] == 'off') { $sStyleHidden_valor_dia_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['valor_dia_']) || $this->nmgp_cmp_hidden['valor_dia_'] == 'on') {
      if (!isset($this->nm_new_label['valor_dia_'])) {
          $this->nm_new_label['valor_dia_'] = "Valor"; } ?>

    <TD class="scFormLabelOddMult css_valor_dia__label" id="hidden_field_label_valor_dia_" style="<?php echo $sStyleHidden_valor_dia_; ?>" > <?php echo $this->nm_new_label['valor_dia_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_valor_']) && $this->nmgp_cmp_hidden['tipo_valor_'] == 'off') { $sStyleHidden_tipo_valor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['tipo_valor_']) || $this->nmgp_cmp_hidden['tipo_valor_'] == 'on') {
      if (!isset($this->nm_new_label['tipo_valor_'])) {
          $this->nm_new_label['tipo_valor_'] = "Tipo Valor"; } ?>

    <TD class="scFormLabelOddMult css_tipo_valor__label" id="hidden_field_label_tipo_valor_" style="<?php echo $sStyleHidden_tipo_valor_; ?>" > <?php echo $this->nm_new_label['tipo_valor_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['aplicar_']) && $this->nmgp_cmp_hidden['aplicar_'] == 'off') { $sStyleHidden_aplicar_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['aplicar_']) || $this->nmgp_cmp_hidden['aplicar_'] == 'on') {
      if (!isset($this->nm_new_label['aplicar_'])) {
          $this->nm_new_label['aplicar_'] = "Aplicar"; } ?>

    <TD class="scFormLabelOddMult css_aplicar__label" id="hidden_field_label_aplicar_" style="<?php echo $sStyleHidden_aplicar_; ?>" > <?php echo $this->nm_new_label['aplicar_'] ?> <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_final_rec_']) && $this->nmgp_cmp_hidden['fecha_final_rec_'] == 'off') { $sStyleHidden_fecha_final_rec_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['fecha_final_rec_']) || $this->nmgp_cmp_hidden['fecha_final_rec_'] == 'on') {
      if (!isset($this->nm_new_label['fecha_final_rec_'])) {
          $this->nm_new_label['fecha_final_rec_'] = "Fecha Final "; } ?>
<?php
          $date_format_show = strtolower(str_replace(';', ' ', $this->field_config['fecha_final_rec_']['date_format']));
          $date_format_show = str_replace("dd", $this->Ini->Nm_lang['lang_othr_date_days'], $date_format_show);
          $date_format_show = str_replace("mm", $this->Ini->Nm_lang['lang_othr_date_mnth'], $date_format_show);
          $date_format_show = str_replace("yyyy", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("aaaa", $this->Ini->Nm_lang['lang_othr_date_year'], $date_format_show);
          $date_format_show = str_replace("hh", $this->Ini->Nm_lang['lang_othr_date_hour'], $date_format_show);
          $date_format_show = str_replace("ii", $this->Ini->Nm_lang['lang_othr_date_mint'], $date_format_show);
          $date_format_show = str_replace("ss", $this->Ini->Nm_lang['lang_othr_date_scnd'], $date_format_show);
?>

    <TD class="scFormLabelOddMult css_fecha_final_rec__label" id="hidden_field_label_fecha_final_rec_" style="<?php echo $sStyleHidden_fecha_final_rec_; ?>" > <?php echo $this->nm_new_label['fecha_final_rec_'] ?><br><span class="scFormDataHelpOddMult"><?php echo $date_format_show ?></span><span style="display: inline-block" class="sc-help-in-header-popup"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('fecha_final_rec_')", "nm_mostra_mens('fecha_final_rec_')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><style type="text/css">.sc-help-in-header-popup > a > img { opacity: 100}</style> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['aplica_dias_trabajados_']) && $this->nmgp_cmp_hidden['aplica_dias_trabajados_'] == 'off') { $sStyleHidden_aplica_dias_trabajados_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['aplica_dias_trabajados_']) || $this->nmgp_cmp_hidden['aplica_dias_trabajados_'] == 'on') {
      if (!isset($this->nm_new_label['aplica_dias_trabajados_'])) {
          $this->nm_new_label['aplica_dias_trabajados_'] = "Solo días trabajados"; } ?>

    <TD class="scFormLabelOddMult css_aplica_dias_trabajados__label" id="hidden_field_label_aplica_dias_trabajados_" style="<?php echo $sStyleHidden_aplica_dias_trabajados_; ?>" > <?php echo $this->nm_new_label['aplica_dias_trabajados_'] ?><span style="display: inline-block" class="sc-help-in-header-popup"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('aplica_dias_trabajados_')", "nm_mostra_mens('aplica_dias_trabajados_')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><style type="text/css">.sc-help-in-header-popup > a > img { opacity: 100}</style> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off') { $sStyleHidden_estado_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['estado_']) || $this->nmgp_cmp_hidden['estado_'] == 'on') {
      if (!isset($this->nm_new_label['estado_'])) {
          $this->nm_new_label['estado_'] = "Estado"; } ?>

    <TD class="scFormLabelOddMult css_estado__label" id="hidden_field_label_estado_" style="<?php echo $sStyleHidden_estado_; ?>" > <?php echo $this->nm_new_label['estado_'] ?> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['idt_empleado_']) && $this->nmgp_cmp_hidden['idt_empleado_'] == 'off') { $sStyleHidden_idt_empleado_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['idt_empleado_']) || $this->nmgp_cmp_hidden['idt_empleado_'] == 'on') {
      if (!isset($this->nm_new_label['idt_empleado_'])) {
          $this->nm_new_label['idt_empleado_'] = "Idt Empleado"; } ?>

    <TD class="scFormLabelOddMult css_idt_empleado__label" id="hidden_field_label_idt_empleado_" style="<?php echo $sStyleHidden_idt_empleado_; ?>" > <?php echo $this->nm_new_label['idt_empleado_'] ?> </TD>
   <?php } ?>

   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="<?php echo $sStyleHidden_id_; ?>" > <?php echo $this->nm_new_label['id_'] ?> </TD>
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
       $iStart = sizeof($this->form_vert_form_rh_novedades_periodicas);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_rh_novedades_periodicas = $this->form_vert_form_rh_novedades_periodicas;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_rh_novedades_periodicas))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_rh_novedades_periodicas as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['novedad_'] = true;
           $this->nmgp_cmp_readonly['valor_dia_'] = true;
           $this->nmgp_cmp_readonly['tipo_valor_'] = true;
           $this->nmgp_cmp_readonly['aplicar_'] = true;
           $this->nmgp_cmp_readonly['fecha_final_rec_'] = true;
           $this->nmgp_cmp_readonly['aplica_dias_trabajados_'] = true;
           $this->nmgp_cmp_readonly['estado_'] = true;
           $this->nmgp_cmp_readonly['idt_empleado_'] = true;
           $this->nmgp_cmp_readonly['id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['novedad_']) || $this->nmgp_cmp_readonly['novedad_'] != "on") {$this->nmgp_cmp_readonly['novedad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['valor_dia_']) || $this->nmgp_cmp_readonly['valor_dia_'] != "on") {$this->nmgp_cmp_readonly['valor_dia_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['tipo_valor_']) || $this->nmgp_cmp_readonly['tipo_valor_'] != "on") {$this->nmgp_cmp_readonly['tipo_valor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['aplicar_']) || $this->nmgp_cmp_readonly['aplicar_'] != "on") {$this->nmgp_cmp_readonly['aplicar_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['fecha_final_rec_']) || $this->nmgp_cmp_readonly['fecha_final_rec_'] != "on") {$this->nmgp_cmp_readonly['fecha_final_rec_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['aplica_dias_trabajados_']) || $this->nmgp_cmp_readonly['aplica_dias_trabajados_'] != "on") {$this->nmgp_cmp_readonly['aplica_dias_trabajados_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['estado_']) || $this->nmgp_cmp_readonly['estado_'] != "on") {$this->nmgp_cmp_readonly['estado_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['idt_empleado_']) || $this->nmgp_cmp_readonly['idt_empleado_'] != "on") {$this->nmgp_cmp_readonly['idt_empleado_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->novedad_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['novedad_']; 
       $novedad_ = $this->novedad_; 
       $sStyleHidden_novedad_ = '';
       if (isset($sCheckRead_novedad_))
       {
           unset($sCheckRead_novedad_);
       }
       if (isset($this->nmgp_cmp_readonly['novedad_']))
       {
           $sCheckRead_novedad_ = $this->nmgp_cmp_readonly['novedad_'];
       }
       if (isset($this->nmgp_cmp_hidden['novedad_']) && $this->nmgp_cmp_hidden['novedad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['novedad_']);
           $sStyleHidden_novedad_ = 'display: none;';
       }
       $bTestReadOnly_novedad_ = true;
       $sStyleReadLab_novedad_ = 'display: none;';
       $sStyleReadInp_novedad_ = '';
       if (isset($this->nmgp_cmp_readonly['novedad_']) && $this->nmgp_cmp_readonly['novedad_'] == 'on')
       {
           $bTestReadOnly_novedad_ = false;
           unset($this->nmgp_cmp_readonly['novedad_']);
           $sStyleReadLab_novedad_ = '';
           $sStyleReadInp_novedad_ = 'display: none;';
       }
       $this->valor_dia_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['valor_dia_']; 
       $valor_dia_ = $this->valor_dia_; 
       $sStyleHidden_valor_dia_ = '';
       if (isset($sCheckRead_valor_dia_))
       {
           unset($sCheckRead_valor_dia_);
       }
       if (isset($this->nmgp_cmp_readonly['valor_dia_']))
       {
           $sCheckRead_valor_dia_ = $this->nmgp_cmp_readonly['valor_dia_'];
       }
       if (isset($this->nmgp_cmp_hidden['valor_dia_']) && $this->nmgp_cmp_hidden['valor_dia_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['valor_dia_']);
           $sStyleHidden_valor_dia_ = 'display: none;';
       }
       $bTestReadOnly_valor_dia_ = true;
       $sStyleReadLab_valor_dia_ = 'display: none;';
       $sStyleReadInp_valor_dia_ = '';
       if (isset($this->nmgp_cmp_readonly['valor_dia_']) && $this->nmgp_cmp_readonly['valor_dia_'] == 'on')
       {
           $bTestReadOnly_valor_dia_ = false;
           unset($this->nmgp_cmp_readonly['valor_dia_']);
           $sStyleReadLab_valor_dia_ = '';
           $sStyleReadInp_valor_dia_ = 'display: none;';
       }
       $this->tipo_valor_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['tipo_valor_']; 
       $tipo_valor_ = $this->tipo_valor_; 
       $sStyleHidden_tipo_valor_ = '';
       if (isset($sCheckRead_tipo_valor_))
       {
           unset($sCheckRead_tipo_valor_);
       }
       if (isset($this->nmgp_cmp_readonly['tipo_valor_']))
       {
           $sCheckRead_tipo_valor_ = $this->nmgp_cmp_readonly['tipo_valor_'];
       }
       if (isset($this->nmgp_cmp_hidden['tipo_valor_']) && $this->nmgp_cmp_hidden['tipo_valor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['tipo_valor_']);
           $sStyleHidden_tipo_valor_ = 'display: none;';
       }
       $bTestReadOnly_tipo_valor_ = true;
       $sStyleReadLab_tipo_valor_ = 'display: none;';
       $sStyleReadInp_tipo_valor_ = '';
       if (isset($this->nmgp_cmp_readonly['tipo_valor_']) && $this->nmgp_cmp_readonly['tipo_valor_'] == 'on')
       {
           $bTestReadOnly_tipo_valor_ = false;
           unset($this->nmgp_cmp_readonly['tipo_valor_']);
           $sStyleReadLab_tipo_valor_ = '';
           $sStyleReadInp_tipo_valor_ = 'display: none;';
       }
       $this->aplicar_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['aplicar_']; 
       $aplicar_ = $this->aplicar_; 
       $sStyleHidden_aplicar_ = '';
       if (isset($sCheckRead_aplicar_))
       {
           unset($sCheckRead_aplicar_);
       }
       if (isset($this->nmgp_cmp_readonly['aplicar_']))
       {
           $sCheckRead_aplicar_ = $this->nmgp_cmp_readonly['aplicar_'];
       }
       if (isset($this->nmgp_cmp_hidden['aplicar_']) && $this->nmgp_cmp_hidden['aplicar_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['aplicar_']);
           $sStyleHidden_aplicar_ = 'display: none;';
       }
       $bTestReadOnly_aplicar_ = true;
       $sStyleReadLab_aplicar_ = 'display: none;';
       $sStyleReadInp_aplicar_ = '';
       if (isset($this->nmgp_cmp_readonly['aplicar_']) && $this->nmgp_cmp_readonly['aplicar_'] == 'on')
       {
           $bTestReadOnly_aplicar_ = false;
           unset($this->nmgp_cmp_readonly['aplicar_']);
           $sStyleReadLab_aplicar_ = '';
           $sStyleReadInp_aplicar_ = 'display: none;';
       }
       $this->fecha_final_rec_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['fecha_final_rec_']; 
       $fecha_final_rec_ = $this->fecha_final_rec_; 
       $sStyleHidden_fecha_final_rec_ = '';
       if (isset($sCheckRead_fecha_final_rec_))
       {
           unset($sCheckRead_fecha_final_rec_);
       }
       if (isset($this->nmgp_cmp_readonly['fecha_final_rec_']))
       {
           $sCheckRead_fecha_final_rec_ = $this->nmgp_cmp_readonly['fecha_final_rec_'];
       }
       if (isset($this->nmgp_cmp_hidden['fecha_final_rec_']) && $this->nmgp_cmp_hidden['fecha_final_rec_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['fecha_final_rec_']);
           $sStyleHidden_fecha_final_rec_ = 'display: none;';
       }
       $bTestReadOnly_fecha_final_rec_ = true;
       $sStyleReadLab_fecha_final_rec_ = 'display: none;';
       $sStyleReadInp_fecha_final_rec_ = '';
       if (isset($this->nmgp_cmp_readonly['fecha_final_rec_']) && $this->nmgp_cmp_readonly['fecha_final_rec_'] == 'on')
       {
           $bTestReadOnly_fecha_final_rec_ = false;
           unset($this->nmgp_cmp_readonly['fecha_final_rec_']);
           $sStyleReadLab_fecha_final_rec_ = '';
           $sStyleReadInp_fecha_final_rec_ = 'display: none;';
       }
       $this->aplica_dias_trabajados_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['aplica_dias_trabajados_']; 
       $aplica_dias_trabajados_ = $this->aplica_dias_trabajados_; 
       $sStyleHidden_aplica_dias_trabajados_ = '';
       if (isset($sCheckRead_aplica_dias_trabajados_))
       {
           unset($sCheckRead_aplica_dias_trabajados_);
       }
       if (isset($this->nmgp_cmp_readonly['aplica_dias_trabajados_']))
       {
           $sCheckRead_aplica_dias_trabajados_ = $this->nmgp_cmp_readonly['aplica_dias_trabajados_'];
       }
       if (isset($this->nmgp_cmp_hidden['aplica_dias_trabajados_']) && $this->nmgp_cmp_hidden['aplica_dias_trabajados_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['aplica_dias_trabajados_']);
           $sStyleHidden_aplica_dias_trabajados_ = 'display: none;';
       }
       $bTestReadOnly_aplica_dias_trabajados_ = true;
       $sStyleReadLab_aplica_dias_trabajados_ = 'display: none;';
       $sStyleReadInp_aplica_dias_trabajados_ = '';
       if (isset($this->nmgp_cmp_readonly['aplica_dias_trabajados_']) && $this->nmgp_cmp_readonly['aplica_dias_trabajados_'] == 'on')
       {
           $bTestReadOnly_aplica_dias_trabajados_ = false;
           unset($this->nmgp_cmp_readonly['aplica_dias_trabajados_']);
           $sStyleReadLab_aplica_dias_trabajados_ = '';
           $sStyleReadInp_aplica_dias_trabajados_ = 'display: none;';
       }
       $this->estado_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['estado_']; 
       $estado_ = $this->estado_; 
       $sStyleHidden_estado_ = '';
       if (isset($sCheckRead_estado_))
       {
           unset($sCheckRead_estado_);
       }
       if (isset($this->nmgp_cmp_readonly['estado_']))
       {
           $sCheckRead_estado_ = $this->nmgp_cmp_readonly['estado_'];
       }
       if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['estado_']);
           $sStyleHidden_estado_ = 'display: none;';
       }
       $bTestReadOnly_estado_ = true;
       $sStyleReadLab_estado_ = 'display: none;';
       $sStyleReadInp_estado_ = '';
       if (isset($this->nmgp_cmp_readonly['estado_']) && $this->nmgp_cmp_readonly['estado_'] == 'on')
       {
           $bTestReadOnly_estado_ = false;
           unset($this->nmgp_cmp_readonly['estado_']);
           $sStyleReadLab_estado_ = '';
           $sStyleReadInp_estado_ = 'display: none;';
       }
       $this->idt_empleado_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['idt_empleado_']; 
       $idt_empleado_ = $this->idt_empleado_; 
       if (!isset($this->nmgp_cmp_hidden['idt_empleado_']))
       {
           $this->nmgp_cmp_hidden['idt_empleado_'] = 'off';
       }
       $sStyleHidden_idt_empleado_ = '';
       if (isset($sCheckRead_idt_empleado_))
       {
           unset($sCheckRead_idt_empleado_);
       }
       if (isset($this->nmgp_cmp_readonly['idt_empleado_']))
       {
           $sCheckRead_idt_empleado_ = $this->nmgp_cmp_readonly['idt_empleado_'];
       }
       if (isset($this->nmgp_cmp_hidden['idt_empleado_']) && $this->nmgp_cmp_hidden['idt_empleado_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['idt_empleado_']);
           $sStyleHidden_idt_empleado_ = 'display: none;';
       }
       $bTestReadOnly_idt_empleado_ = true;
       $sStyleReadLab_idt_empleado_ = 'display: none;';
       $sStyleReadInp_idt_empleado_ = '';
       if (isset($this->nmgp_cmp_readonly['idt_empleado_']) && $this->nmgp_cmp_readonly['idt_empleado_'] == 'on')
       {
           $bTestReadOnly_idt_empleado_ = false;
           unset($this->nmgp_cmp_readonly['idt_empleado_']);
           $sStyleReadLab_idt_empleado_ = '';
           $sStyleReadInp_idt_empleado_ = 'display: none;';
       }
       $this->id_ = $this->form_vert_form_rh_novedades_periodicas[$sc_seq_vert]['id_']; 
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

       $nm_cor_fun_vert = (isset($nm_cor_fun_vert) && $nm_cor_fun_vert == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
       $nm_img_fun_cel  = (isset($nm_img_fun_cel)  && $nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);

       $sHideNewLine = '';
?>   
   <tr id="idVertRow<?php echo $sc_seq_vert; ?>"<?php echo $sHideNewLine; ?>>


   
    <TD class="scFormDataOddMult"  id="hidden_field_data_sc_seq<?php echo $sc_seq_vert; ?>"  style="display: none;"> <?php echo $sc_seq_vert; ?> </TD>
   
   <?php if (!$this->Embutida_form && $this->nmgp_opcao != "novo" && $this->nmgp_botoes['delete'] == "on") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\""; if (in_array($sc_seq_vert, $sc_check_excl)) { echo " checked";} ?> onclick="if (this.checked) {sc_quant_excl++; } else {sc_quant_excl--; }" class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
   <?php }?>
   <?php if (!$this->Embutida_form && $this->nmgp_opcao == "novo") {?>
    <TD class="scFormDataOddMult" > 
<input type="checkbox" name="sc_check_vert[<?php echo $sc_seq_vert ?>]" value="<?php echo $sc_seq_vert . "\"" ; if (in_array($sc_seq_vert, $sc_check_incl) || !empty($this->nm_todas_criticas)) { echo " checked ";} ?> class="sc-js-input" alt="{type: 'checkbox', enterTab: false}"> </TD>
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_rh_novedades_periodicas_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_rh_novedades_periodicas_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_rh_novedades_periodicas_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_rh_novedades_periodicas_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_rh_novedades_periodicas_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_rh_novedades_periodicas_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
   <?php }?>
   <?php if (isset($this->nmgp_cmp_hidden['novedad_']) && $this->nmgp_cmp_hidden['novedad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novedad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($novedad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_novedad__line" id="hidden_field_data_novedad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_novedad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_novedad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_novedad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["novedad_"]) &&  $this->nmgp_cmp_readonly["novedad_"] == "on") { 

 ?>
<input type="hidden" name="novedad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($novedad_) . "\">" . $novedad_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['novedad_'] = $this->novedad_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'] = array(); 
    }

   $old_value_novedad_ = $this->novedad_;
   $old_value_valor_dia_ = $this->valor_dia_;
   $old_value_fecha_final_rec_ = $this->fecha_final_rec_;
   $old_value_idt_empleado_ = $this->idt_empleado_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->novedad_ = $aRecData['novedad_'];
   $this->nm_clear_val("novedad_");
   $aRecData['novedad_'] = $this->novedad_;

   $unformatted_value_novedad_ = $this->novedad_;
   $unformatted_value_valor_dia_ = $this->valor_dia_;
   $unformatted_value_fecha_final_rec_ = $this->fecha_final_rec_;
   $unformatted_value_idt_empleado_ = $this->idt_empleado_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE (periodicidad=0) AND idnovedades = " . $aRecData['novedad_'] . " ORDER BY nombre";

   $this->novedad_ = $old_value_novedad_;
   $this->valor_dia_ = $old_value_valor_dia_;
   $this->fecha_final_rec_ = $old_value_fecha_final_rec_;
   $this->idt_empleado_ = $old_value_idt_empleado_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['novedad_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad_])) ? $aLookup[0][$unformatted_value_novedad_] : $this->novedad_;
$novedad__look = (isset($aLookup[0][$unformatted_value_novedad_])) ? $aLookup[0][$unformatted_value_novedad_] : $this->novedad_;
?>
<span id="id_read_on_novedad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-novedad_<?php echo $sc_seq_vert ?> css_novedad__line" style="<?php echo $sStyleReadLab_novedad_; ?>"><?php echo $this->form_format_readonly("novedad_", str_replace("<", "&lt;", $novedad__look)); ?></span><span id="id_read_off_novedad_<?php echo $sc_seq_vert ?>" class="css_read_off_novedad_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_novedad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_novedad__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_novedad_<?php echo $sc_seq_vert ?>" type=text name="novedad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($novedad_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['novedad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['novedad_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['novedad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['novedad_'] = $this->novedad_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'] = array(); 
    }

   $old_value_novedad_ = $this->novedad_;
   $old_value_valor_dia_ = $this->valor_dia_;
   $old_value_fecha_final_rec_ = $this->fecha_final_rec_;
   $old_value_idt_empleado_ = $this->idt_empleado_;
   $old_value_id_ = $this->id_;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->novedad_ = $aRecData['novedad_'];
   $this->nm_clear_val("novedad_");
   $aRecData['novedad_'] = $this->novedad_;

   $unformatted_value_novedad_ = $this->novedad_;
   $unformatted_value_valor_dia_ = $this->valor_dia_;
   $unformatted_value_fecha_final_rec_ = $this->fecha_final_rec_;
   $unformatted_value_idt_empleado_ = $this->idt_empleado_;
   $unformatted_value_id_ = $this->id_;

   $nm_comando = "SELECT idnovedades, nombre FROM rh_novedades WHERE (periodicidad=0) AND idnovedades = " . $aRecData['novedad_'] . " ORDER BY nombre";

   $this->novedad_ = $old_value_novedad_;
   $this->valor_dia_ = $old_value_valor_dia_;
   $this->fecha_final_rec_ = $old_value_fecha_final_rec_;
   $this->idt_empleado_ = $old_value_idt_empleado_;
   $this->id_ = $old_value_id_;

   if ('' != $aRecData['novedad_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_novedad_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_novedad_])) ? $aLookup[0][$unformatted_value_novedad_] : '';
$novedad__look = (isset($aLookup[0][$unformatted_value_novedad_])) ? $aLookup[0][$unformatted_value_novedad_] : '';
?>
<select id="id_ac_novedad_<?php echo $sc_seq_vert; ?>" class="scFormObjectOddMult sc-ui-autocomp-novedad_ css_novedad__obj"><?php if ('' != $unformatted_value_novedad_) { ?><option value="<?php echo $unformatted_value_novedad_ ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novedad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novedad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['valor_dia_']) && $this->nmgp_cmp_hidden['valor_dia_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_dia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_dia_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_valor_dia__line" id="hidden_field_data_valor_dia_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_valor_dia_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_valor_dia__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_valor_dia_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_dia_"]) &&  $this->nmgp_cmp_readonly["valor_dia_"] == "on") { 

 ?>
<input type="hidden" name="valor_dia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_dia_) . "\">" . $valor_dia_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_dia_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-valor_dia_<?php echo $sc_seq_vert ?> css_valor_dia__line" style="<?php echo $sStyleReadLab_valor_dia_; ?>"><?php echo $this->form_format_readonly("valor_dia_", $this->form_encode_input($this->valor_dia_)); ?></span><span id="id_read_off_valor_dia_<?php echo $sc_seq_vert ?>" class="css_read_off_valor_dia_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_dia_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_valor_dia__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_dia_<?php echo $sc_seq_vert ?>" type=text name="valor_dia_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($valor_dia_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 10, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_dia_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_dia_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_dia_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_dia_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_dia_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_dia_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['tipo_valor_']) && $this->nmgp_cmp_hidden['tipo_valor_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->tipo_valor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_tipo_valor__line" id="hidden_field_data_tipo_valor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_tipo_valor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_tipo_valor__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_tipo_valor_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_valor_"]) &&  $this->nmgp_cmp_readonly["tipo_valor_"] == "on") { 

$tipo_valor__look = "";
 if ($this->tipo_valor_ == "1") { $tipo_valor__look .= "VALOR DIARIO" ;} 
 if ($this->tipo_valor_ == "2") { $tipo_valor__look .= "VALOR  QUINCENAL" ;} 
 if ($this->tipo_valor_ == "3") { $tipo_valor__look .= "VALOR MENSUAL" ;} 
 if (empty($tipo_valor__look)) { $tipo_valor__look = $this->tipo_valor_; }
?>
<input type="hidden" name="tipo_valor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($tipo_valor_) . "\">" . $tipo_valor__look . ""; ?>
<?php } else { ?>
<?php

$tipo_valor__look = "";
 if ($this->tipo_valor_ == "1") { $tipo_valor__look .= "VALOR DIARIO" ;} 
 if ($this->tipo_valor_ == "2") { $tipo_valor__look .= "VALOR  QUINCENAL" ;} 
 if ($this->tipo_valor_ == "3") { $tipo_valor__look .= "VALOR MENSUAL" ;} 
 if (empty($tipo_valor__look)) { $tipo_valor__look = $this->tipo_valor_; }
?>
<span id="id_read_on_tipo_valor_<?php echo $sc_seq_vert ; ?>" class="css_tipo_valor__line"  style="<?php echo $sStyleReadLab_tipo_valor_; ?>"><?php echo $this->form_format_readonly("tipo_valor_", $this->form_encode_input($tipo_valor__look)); ?></span><span id="id_read_off_tipo_valor_<?php echo $sc_seq_vert ; ?>" class="css_read_off_tipo_valor_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_valor_; ?>">
 <span id="idAjaxSelect_tipo_valor_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_tipo_valor__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_valor_<?php echo $sc_seq_vert ?>" name="tipo_valor_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->tipo_valor_ == "1") { echo " selected" ;} ?>>VALOR DIARIO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_tipo_valor_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_valor_ == "2") { echo " selected" ;} ?>>VALOR  QUINCENAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_tipo_valor_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipo_valor_ == "3") { echo " selected" ;} ?>>VALOR MENSUAL</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_tipo_valor_'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_valor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_valor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['aplicar_']) && $this->nmgp_cmp_hidden['aplicar_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aplicar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->aplicar_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_aplicar__line" id="hidden_field_data_aplicar_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_aplicar_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_aplicar__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_aplicar_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aplicar_"]) &&  $this->nmgp_cmp_readonly["aplicar_"] == "on") { 

$aplicar__look = "";
 if ($this->aplicar_ == "1") { $aplicar__look .= "AMBAS QUINCENAS" ;} 
 if ($this->aplicar_ == "2") { $aplicar__look .= "PRIMERA QUINCENA" ;} 
 if ($this->aplicar_ == "3") { $aplicar__look .= "SEGUNDA QUINCENA" ;} 
 if (empty($aplicar__look)) { $aplicar__look = $this->aplicar_; }
?>
<input type="hidden" name="aplicar_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($aplicar_) . "\">" . $aplicar__look . ""; ?>
<?php } else { ?>
<?php

$aplicar__look = "";
 if ($this->aplicar_ == "1") { $aplicar__look .= "AMBAS QUINCENAS" ;} 
 if ($this->aplicar_ == "2") { $aplicar__look .= "PRIMERA QUINCENA" ;} 
 if ($this->aplicar_ == "3") { $aplicar__look .= "SEGUNDA QUINCENA" ;} 
 if (empty($aplicar__look)) { $aplicar__look = $this->aplicar_; }
?>
<span id="id_read_on_aplicar_<?php echo $sc_seq_vert ; ?>" class="css_aplicar__line"  style="<?php echo $sStyleReadLab_aplicar_; ?>"><?php echo $this->form_format_readonly("aplicar_", $this->form_encode_input($aplicar__look)); ?></span><span id="id_read_off_aplicar_<?php echo $sc_seq_vert ; ?>" class="css_read_off_aplicar_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_aplicar_; ?>">
 <span id="idAjaxSelect_aplicar_<?php echo $sc_seq_vert ?>" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOddMult css_aplicar__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_aplicar_<?php echo $sc_seq_vert ?>" name="aplicar_<?php echo $sc_seq_vert ?>" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="1" <?php  if ($this->aplicar_ == "1") { echo " selected" ;} ?>>AMBAS QUINCENAS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_aplicar_'][] = '1'; ?>
 <option  value="2" <?php  if ($this->aplicar_ == "2") { echo " selected" ;} ?>>PRIMERA QUINCENA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_aplicar_'][] = '2'; ?>
 <option  value="3" <?php  if ($this->aplicar_ == "3") { echo " selected" ;} ?>>SEGUNDA QUINCENA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_aplicar_'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aplicar_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aplicar_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['fecha_final_rec_']) && $this->nmgp_cmp_hidden['fecha_final_rec_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_final_rec_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_final_rec_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_fecha_final_rec__line" id="hidden_field_data_fecha_final_rec_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_fecha_final_rec_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_fecha_final_rec__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_fecha_final_rec_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_final_rec_"]) &&  $this->nmgp_cmp_readonly["fecha_final_rec_"] == "on") { 

 ?>
<input type="hidden" name="fecha_final_rec_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_final_rec_) . "\">" . $fecha_final_rec_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_final_rec_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-fecha_final_rec_<?php echo $sc_seq_vert ?> css_fecha_final_rec__line" style="<?php echo $sStyleReadLab_fecha_final_rec_; ?>"><?php echo $this->form_format_readonly("fecha_final_rec_", $this->form_encode_input($fecha_final_rec_)); ?></span><span id="id_read_off_fecha_final_rec_<?php echo $sc_seq_vert ?>" class="css_read_off_fecha_final_rec_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_final_rec_; ?>"><?php
$tmp_form_data = $this->field_config['fecha_final_rec_']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOddMult css_fecha_final_rec__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_final_rec_<?php echo $sc_seq_vert ?>" type=text name="fecha_final_rec_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($fecha_final_rec_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_final_rec_']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_final_rec_']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_final_rec_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_final_rec_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['aplica_dias_trabajados_']) && $this->nmgp_cmp_hidden['aplica_dias_trabajados_'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aplica_dias_trabajados_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($this->aplica_dias_trabajados_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aplica_dias_trabajados__1 = explode(";", trim($this->aplica_dias_trabajados_));
  } 
  else
  {
      if (empty($this->aplica_dias_trabajados_))
      {
          $this->aplica_dias_trabajados__1= array(); 
      } 
      else
      {
          $this->aplica_dias_trabajados__1= $this->aplica_dias_trabajados_; 
          $this->aplica_dias_trabajados_= ""; 
          foreach ($this->aplica_dias_trabajados__1 as $cada_aplica_dias_trabajados_)
          {
             if (!empty($aplica_dias_trabajados_))
             {
                 $this->aplica_dias_trabajados_.= ";"; 
             } 
             $this->aplica_dias_trabajados_.= $cada_aplica_dias_trabajados_; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOddMult css_aplica_dias_trabajados__line" id="hidden_field_data_aplica_dias_trabajados_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_aplica_dias_trabajados_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_aplica_dias_trabajados__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_aplica_dias_trabajados_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aplica_dias_trabajados_"]) &&  $this->nmgp_cmp_readonly["aplica_dias_trabajados_"] == "on") { 

$aplica_dias_trabajados__look = "";
 if (in_array("1", $this->aplica_dias_trabajados__1))  { $aplica_dias_trabajados__look .= "SI<br />";} 
?>
<input type="hidden" name="aplica_dias_trabajados_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($aplica_dias_trabajados_) . "\">" . $aplica_dias_trabajados__look . ""; ?>
<?php } else { ?>

<?php

$aplica_dias_trabajados__look = "";
 if (in_array("1", $this->aplica_dias_trabajados__1))  { $aplica_dias_trabajados__look .= "SI<br />";} 
?>
<span id="id_read_on_aplica_dias_trabajados_<?php echo $sc_seq_vert ; ?>" class="css_aplica_dias_trabajados__line" style="<?php echo $sStyleReadLab_aplica_dias_trabajados_; ?>"><?php echo $this->form_format_readonly("aplica_dias_trabajados_", $this->form_encode_input($aplica_dias_trabajados__look)); ?></span><span id="id_read_off_aplica_dias_trabajados_<?php echo $sc_seq_vert ; ?>" class="css_read_off_aplica_dias_trabajados_ css_aplica_dias_trabajados__line" style="<?php echo $sStyleReadInp_aplica_dias_trabajados_; ?>"><?php echo "<div id=\"idAjaxCheckbox_aplica_dias_trabajados_" . $sc_seq_vert . "\" style=\"display: inline-block\" class=\"css_aplica_dias_trabajados__line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_aplica_dias_trabajados__line"><?php $tempOptionId = "id-opt-aplica_dias_trabajados_" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aplica_dias_trabajados_ sc-ui-checkbox-aplica_dias_trabajados_<?php echo $sc_seq_vert ?>" name="aplica_dias_trabajados_<?php echo $sc_seq_vert ?>[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_aplica_dias_trabajados_'][] = '1'; ?>
<?php  if (in_array("1", $this->aplica_dias_trabajados__1))  { echo " checked" ;} ?> onClick="nm_check_insert(<?php echo $sc_seq_vert ?>);" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aplica_dias_trabajados_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aplica_dias_trabajados_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['estado_']) && $this->nmgp_cmp_hidden['estado_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estado_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_estado__line" id="hidden_field_data_estado_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_estado_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_estado__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_estado_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado_"]) &&  $this->nmgp_cmp_readonly["estado_"] == "on") { 

 if ("0" == $this->estado_) { $estado__look = "DESACTIVADO";} 
 if ("1" == $this->estado_) { $estado__look = "ACTIVO";} 
?>
<input type="hidden" name="estado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($estado_) . "\">" . $estado__look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->estado_) { $estado__look = "DESACTIVADO";} 
 if ("1" == $this->estado_) { $estado__look = "ACTIVO";} 
?>
<span id="id_read_on_estado_<?php echo $sc_seq_vert ; ?>"  class="css_estado__line" style="<?php echo $sStyleReadLab_estado_; ?>"><?php echo $this->form_format_readonly("estado_", $this->form_encode_input($estado__look)); ?></span><span id="id_read_off_estado_<?php echo $sc_seq_vert ; ?>" class="css_read_off_estado_ css_estado__line" style="<?php echo $sStyleReadInp_estado_; ?>"><div id="idAjaxRadio_estado_<?php echo $sc_seq_vert ; ?>" style="display: inline-block"  class="css_estado__line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOddMult css_estado__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-estado_" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-estado_ sc-ui-radio-estado_<?php echo $sc_seq_vert ?>" type=radio name="estado_<?php echo $sc_seq_vert ?>" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_estado_'][] = '0'; ?>
<?php  if ("0" == $this->estado_)  { echo " checked" ;} ?><?php  if (empty($this->estado_)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESACTIVADO</label> </div>
</TD>
  <TD class="scFormDataFontOddMult css_estado__line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-estado_" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-estado_ sc-ui-radio-estado_<?php echo $sc_seq_vert ?>" type=radio name="estado_<?php echo $sc_seq_vert ?>" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['Lookup_estado_'][] = '1'; ?>
<?php  if ("1" == $this->estado_)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ACTIVO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['idt_empleado_']) && $this->nmgp_cmp_hidden['idt_empleado_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="idt_empleado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_empleado_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_idt_empleado__line" id="hidden_field_data_idt_empleado_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_idt_empleado_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_idt_empleado__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_idt_empleado_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["idt_empleado_"]) &&  $this->nmgp_cmp_readonly["idt_empleado_"] == "on") { 

 ?>
<input type="hidden" name="idt_empleado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_empleado_) . "\">" . $idt_empleado_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_idt_empleado_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-idt_empleado_<?php echo $sc_seq_vert ?> css_idt_empleado__line" style="<?php echo $sStyleReadLab_idt_empleado_; ?>"><?php echo $this->form_format_readonly("idt_empleado_", $this->form_encode_input($this->idt_empleado_)); ?></span><span id="id_read_off_idt_empleado_<?php echo $sc_seq_vert ?>" class="css_read_off_idt_empleado_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_idt_empleado_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_idt_empleado__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_idt_empleado_<?php echo $sc_seq_vert ?>" type=text name="idt_empleado_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($idt_empleado_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['idt_empleado_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['idt_empleado_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['idt_empleado_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_idt_empleado_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_idt_empleado_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['id_']) && $this->nmgp_cmp_hidden['id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOddMult css_id__line" id="hidden_field_data_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_id__line" style="vertical-align: top;padding: 0px"><span id="id_read_on_id_<?php echo $sc_seq_vert ?>" class="css_id__line" style="<?php echo $sStyleReadLab_id_; ?>"><?php echo $this->form_format_readonly("id_", $this->form_encode_input($this->id_)); ?></span><span id="id_read_off_id_<?php echo $sc_seq_vert ?>" class="css_read_off_id_" style="<?php echo $sStyleReadInp_id_; ?>"><input type="hidden" id="id_sc_field_id_<?php echo $sc_seq_vert ?>" name="id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($id_) . "\">"?>
<span id="id_ajax_label_id_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($id_); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>
<?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_novedad_))
       {
           $this->nmgp_cmp_readonly['novedad_'] = $sCheckRead_novedad_;
       }
       if ('display: none;' == $sStyleHidden_novedad_)
       {
           $this->nmgp_cmp_hidden['novedad_'] = 'off';
       }
       if (isset($sCheckRead_valor_dia_))
       {
           $this->nmgp_cmp_readonly['valor_dia_'] = $sCheckRead_valor_dia_;
       }
       if ('display: none;' == $sStyleHidden_valor_dia_)
       {
           $this->nmgp_cmp_hidden['valor_dia_'] = 'off';
       }
       if (isset($sCheckRead_tipo_valor_))
       {
           $this->nmgp_cmp_readonly['tipo_valor_'] = $sCheckRead_tipo_valor_;
       }
       if ('display: none;' == $sStyleHidden_tipo_valor_)
       {
           $this->nmgp_cmp_hidden['tipo_valor_'] = 'off';
       }
       if (isset($sCheckRead_aplicar_))
       {
           $this->nmgp_cmp_readonly['aplicar_'] = $sCheckRead_aplicar_;
       }
       if ('display: none;' == $sStyleHidden_aplicar_)
       {
           $this->nmgp_cmp_hidden['aplicar_'] = 'off';
       }
       if (isset($sCheckRead_fecha_final_rec_))
       {
           $this->nmgp_cmp_readonly['fecha_final_rec_'] = $sCheckRead_fecha_final_rec_;
       }
       if ('display: none;' == $sStyleHidden_fecha_final_rec_)
       {
           $this->nmgp_cmp_hidden['fecha_final_rec_'] = 'off';
       }
       if (isset($sCheckRead_aplica_dias_trabajados_))
       {
           $this->nmgp_cmp_readonly['aplica_dias_trabajados_'] = $sCheckRead_aplica_dias_trabajados_;
       }
       if ('display: none;' == $sStyleHidden_aplica_dias_trabajados_)
       {
           $this->nmgp_cmp_hidden['aplica_dias_trabajados_'] = 'off';
       }
       if (isset($sCheckRead_estado_))
       {
           $this->nmgp_cmp_readonly['estado_'] = $sCheckRead_estado_;
       }
       if ('display: none;' == $sStyleHidden_estado_)
       {
           $this->nmgp_cmp_hidden['estado_'] = 'off';
       }
       if (isset($sCheckRead_idt_empleado_))
       {
           $this->nmgp_cmp_readonly['idt_empleado_'] = $sCheckRead_idt_empleado_;
       }
       if ('display: none;' == $sStyleHidden_idt_empleado_)
       {
           $this->nmgp_cmp_hidden['idt_empleado_'] = 'off';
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
       $this->form_vert_form_rh_novedades_periodicas = $guarda_form_vert_form_rh_novedades_periodicas;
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
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColorMult">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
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
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && ('total' != $this->form_paginacao)) {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_novedades_periodicas");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_novedades_periodicas");
 parent.scAjaxDetailHeight("form_rh_novedades_periodicas", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_novedades_periodicas", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_novedades_periodicas", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['sc_modal'])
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
			do_ajax_form_rh_novedades_periodicas_add_new_line(); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_novedades_periodicas']['buttonStatus'] = $this->nmgp_botoes;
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
