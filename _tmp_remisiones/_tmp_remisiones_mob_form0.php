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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("REMISIONES"); } else { echo strip_tags("REMISIONES"); } ?></TITLE>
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
  var sc_img_mupload_pending = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_pending; ?>';
  var sc_img_mupload_finished = '<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>';
 </SCRIPT>
        <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery.js"></SCRIPT>
<input type="hidden" id="sc-mobile-lock" value='true' />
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_calendar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_tmp_remisiones/_tmp_remisiones_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("_tmp_remisiones_mob_sajax_js.php");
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
function navpage_atualiza(str_navpage)
{
    if (document.getElementById("sc_b_navpage_b")) document.getElementById("sc_b_navpage_b").innerHTML = str_navpage;
}

 function guardar_js() {
  nm_atualiza('alterar');
  return false;
 } // guardar_js

 function print_ticket(codigo_doc) {
  // function para imprimir
  function PrintElem(elem){
  	var mywindow = window.open("", "_blank");
  	mywindow.document.write(`<html><head><title>` + document.title  + `</title>`);
  	mywindow.document.write(`<style> @media print{ *{font-size: 12px !important;line-height: 15px; margin:0 !important; padding:0 !important; font-family: "MS Courier New", monospace } h2.big{font-size: 40px; } h1,h2,h3,h4,h5,h6{text-align: center;} .hfont{font-size: 15px !important;} body{margin:0 !important; padding: 0 !important} html{ padding: 1em 0.5em !important;} .item-detail{display:flex;justify-content: space-between;  } }</style></head><body>`);
  	mywindow.document.write(elem.html());
  	mywindow.document.write(`</body></html>`);
  	mywindow.document.close(); // necessary for IE >= 10
  	mywindow.focus(); // necessary for IE >= 10
  	mywindow.print();
  	mywindow.close();
  	return true;
  }
  
  // ajax para buscar el documento
  $.ajax({
  	type: 'POST',
  	dataType: 'json',
  	url: '../blank_service_POS/index.php',
  	data: {funcion: "getCausacion", causacion: codigo_doc },
  		success: function(res){
  			if(res.state == "OK"){
  				var html_obj = $(""+res.data+"");
  				PrintElem(html_obj);
  			}else{
  				alert("Ocurrió un error al ingresar la factura");
  			}
  		},
  		error: function( jqXHR, textStatus, errorThrown ) {
  			if (jqXHR.status === 0) {
  				alert("Error!","No Hay Conexion, Verifique su conexion a internet e intentelo de nuevo.");
  			} else if (jqXHR.status == 404) {
  				alert({title:"Error!",content:"Pagina no encontrada"});
  			} else if (jqXHR.status == 500) {
  				alert("Error!","Error interno del servidor");
  			} else if (textStatus === 'timeout') {
  				alert("Error!","Error tiempo de espera");
  			} else if (textStatus === 'abort') {
  				alert("Error!","Error peticion abortada.");
  			} else {
  				alert("Error!","Error no detectado: " + jqXHR.responseText);
  			}   
  		}
  });
 } // print_ticket

 function saludar(saludo) {
  alert(saludo);
 } // saludar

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
     if (F_name == "ccostos")
     {
        $('input[name="ccostos_autocomp"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="ccostos_autocomp"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="ccostos_autocomp"]').removeClass("scFormInputDisabled");
        }
        $('input[id="ccostos_autocomp_cap"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('#ccostos_autocomp_cap').hide();
        }
        else {
            $('#ccostos_autocomp_cap').show();
        }
     }
     if (F_name == "inconsistencia")
     {
        $('input[name="inconsistencia"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="inconsistencia"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="inconsistencia"]').removeClass("scFormInputDisabled");
        }
        $('input[id="cap_inconsistencia"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('#cap_inconsistencia').hide();
        }
        else {
            $('#cap_inconsistencia').show();
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('_tmp_remisiones_mob_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

<?php
if ('' == $this->scFormFocusErrorName)
{
?>
  scFocusField('pedido');

<?php
}
?>
  addAutocomplete(this);

  $("#hidden_bloco_0,#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_4,#hidden_bloco_5").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

  sc_form_onload();

  $(document).bind('drop dragover', function (e) {
      e.preventDefault();
  });

  $(".scUiLabelWidthFix").css("width", "120px");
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
    "hidden_bloco_0": true,
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_4": true,
    "hidden_bloco_5": true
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
      scAjaxDetailHeight("detalle_remisiones", $($("#nmsc_iframe_liga_detalle_remisiones")[0].contentWindow.document).innerHeight());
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


  $(".sc-ui-autocomp-ccostos", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ccostos" != sId ? sId.substr(7) : "";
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
  }).autocomplete({
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "_tmp_remisiones_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ccostos",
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
    var sId = $(this).attr("id").substr(6), sRow = 'ccostos' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'ccostos' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_ccostos", elem).on("focus", function() {
    $("#id_sc_field_ccostos").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_ccostos").trigger("blur");
  });

  $(".sc-ui-autocomp-proveedorid", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "proveedorid" != sId ? sId.substr(11) : "";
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
  }).autocomplete({
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "_tmp_remisiones_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_proveedorid",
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
    var sId = $(this).attr("id").substr(6), sRow = 'proveedorid' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'proveedorid' != sId ? sId.substr(11) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_proveedorid", elem).on("focus", function() {
    $("#id_sc_field_proveedorid").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_proveedorid").trigger("blur");
  });

  $(".sc-ui-autocomp-ofsolicita", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "ofsolicita" != sId ? sId.substr(10) : "";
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
  }).autocomplete({
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "_tmp_remisiones_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_ofsolicita",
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
    var sId = $(this).attr("id").substr(6), sRow = 'ofsolicita' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'ofsolicita' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_ofsolicita", elem).on("focus", function() {
    $("#id_sc_field_ofsolicita").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_ofsolicita").trigger("blur");
  });

  $(".sc-ui-autocomp-prefijo", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "prefijo" != sId ? sId.substr(7) : "";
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
  }).autocomplete({
   minLength: 1,
   source: function (request, response) {
    $.ajax({
     url: "_tmp_remisiones_mob.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_prefijo",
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
    var sId = $(this).attr("id").substr(6), sRow = 'prefijo' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'prefijo' != sId ? sId.substr(7) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_prefijo", elem).on("focus", function() {
    $("#id_sc_field_prefijo").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_prefijo").trigger("blur");
  });
}
</script>
</HEAD>
<?php
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['recarga'];
}
     if ('' != $this->ciup)
     {
         $this->lookup_ciup($look_rpc_ciup);
         $look_rpc_ciup =  str_replace('<', '&lt;', $look_rpc_ciup);
     }
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['_tmp_remisiones']['error_buffer']) && '' != $_SESSION['scriptcase']['_tmp_remisiones']['error_buffer'])
{
    echo $_SESSION['scriptcase']['_tmp_remisiones']['error_buffer'];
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
 include_once("_tmp_remisiones_mob_js0.php");
?>
<script type="text/javascript" src="<?php  echo $this->Ini->path_js . "/nm_rpc.js" ?>"> 
</script> 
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
 </script>
<form  name="F1" method="post" 
               action="_tmp_remisiones_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['insert_validation']; ?>">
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
<input type="hidden" name="id" value="<?php  echo $this->form_encode_input($this->id) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['_tmp_remisiones_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['_tmp_remisiones_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0  width="85%">
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<?php
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "REMISIONES"; } else { echo "REMISIONES"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <?php echo "" . $_SESSION['encabezado'] . "" ?> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "R")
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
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
        $sCondStyle = ($this->nmgp_botoes['Finalizar'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "finalizar", "scBtnFn_Finalizar()", "scBtnFn_Finalizar()", "sc_Finalizar_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
        $sCondStyle = ($this->nmgp_botoes['salir'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "salir", "scBtnFn_salir()", "scBtnFn_salir()", "sc_salir_top", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['empty_filter'] = true;
       }
  }
?>
<script type="text/javascript">
var pag_ativa = "_tmp_remisiones_mob_form0";
</script>
<ul class="scTabLine sc-ui-page-tab-line">
<?php
    $this->tabCssClass = array(
        '_tmp_remisiones_mob_form0' => array(
            'title' => "Información OC",
            'class' => $nmgp_num_form == "_tmp_remisiones_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        '_tmp_remisiones_mob_form1' => array(
            'title' => "Imagenes Escaneadas",
            'class' => $nmgp_num_form == "_tmp_remisiones_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Información OC' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['_tmp_remisiones_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Imagenes Escaneadas' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['_tmp_remisiones_mob_form1']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["_tmp_remisiones_mob_form0"]['class'];
?>
   <li id="id__tmp_remisiones_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('_tmp_remisiones_mob_form0')">
     Información OC
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["_tmp_remisiones_mob_form1"]['class'];
?>
   <li id="id__tmp_remisiones_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('_tmp_remisiones_mob_form1')">
     Imagenes Escaneadas
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="_tmp_remisiones_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['identificaoc']))
   {
       $this->nmgp_cmp_hidden['identificaoc'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dpp']))
   {
       $this->nmgp_cmp_hidden['dpp'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf0\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Datos de factura<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serial']))
    {
        $this->nm_new_label['serial'] = "Documento N°";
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
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['serial']) && $this->nmgp_cmp_readonly['serial'] == 'on')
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

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label"><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br><input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial); ?>"><span id="id_ajax_label_serial"><?php echo nl2br($serial); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuariocausacion']))
    {
        $this->nm_new_label['usuariocausacion'] = "Usuario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuariocausacion = $this->usuariocausacion;
   $sStyleHidden_usuariocausacion = '';
   if (isset($this->nmgp_cmp_hidden['usuariocausacion']) && $this->nmgp_cmp_hidden['usuariocausacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuariocausacion']);
       $sStyleHidden_usuariocausacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuariocausacion = 'display: none;';
   $sStyleReadInp_usuariocausacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuariocausacion']) && $this->nmgp_cmp_readonly['usuariocausacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuariocausacion']);
       $sStyleReadLab_usuariocausacion = '';
       $sStyleReadInp_usuariocausacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuariocausacion']) && $this->nmgp_cmp_hidden['usuariocausacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuariocausacion" value="<?php echo $this->form_encode_input($usuariocausacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuariocausacion_line" id="hidden_field_data_usuariocausacion" style="<?php echo $sStyleHidden_usuariocausacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuariocausacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuariocausacion_label"><span id="id_label_usuariocausacion"><?php echo $this->nm_new_label['usuariocausacion']; ?></span></span><br><input type="hidden" name="usuariocausacion" value="<?php echo $this->form_encode_input($usuariocausacion); ?>"><span id="id_ajax_label_usuariocausacion"><?php echo nl2br($usuariocausacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuariocausacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuariocausacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechacausacion']))
    {
        $this->nm_new_label['fechacausacion'] = "Fecha ingreso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechacausacion = $this->fechacausacion;
   $fechacausacion_hora = $this->fechacausacion_hora;
   $guarda_datahora = $this->field_config['fechacausacion']['date_format'];
   $this->field_config['fechacausacion']['date_format'] = substr($guarda_datahora, 0, strpos($guarda_datahora, ';'));
   $sStyleHidden_fechacausacion = '';
   if (isset($this->nmgp_cmp_hidden['fechacausacion']) && $this->nmgp_cmp_hidden['fechacausacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechacausacion']);
       $sStyleHidden_fechacausacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechacausacion = 'display: none;';
   $sStyleReadInp_fechacausacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechacausacion']) && $this->nmgp_cmp_readonly['fechacausacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechacausacion']);
       $sStyleReadLab_fechacausacion = '';
       $sStyleReadInp_fechacausacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechacausacion']) && $this->nmgp_cmp_hidden['fechacausacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechacausacion" value="<?php echo $this->form_encode_input($fechacausacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechacausacion_hora_line" id="hidden_field_data_fechacausacion" style="<?php echo $sStyleHidden_fechacausacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechacausacion_hora_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechacausacion_label"><span id="id_label_fechacausacion"><?php echo $this->nm_new_label['fechacausacion']; ?></span></span><br><input type="hidden" name="fechacausacion" value="<?php echo $this->form_encode_input($fechacausacion); ?>"><span id="id_ajax_label_fechacausacion"><?php echo nl2br($fechacausacion); ?></span>
<?php
$tmp_form_data = $this->field_config['fechacausacion']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>

<input type="hidden" name="fechacausacion_hora" value="<?php echo $this->form_encode_input($fechacausacion_hora); ?>"><span id="id_ajax_label_fechacausacion_hora"><?php echo nl2br($fechacausacion_hora); ?></span>
<?php
$tmp_form_data = $this->field_config['fechacausacion_hora']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechacausacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechacausacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subcentro']))
   {
       $this->nm_new_label['subcentro'] = "Subcentro de costos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentro = $this->subcentro;
   $sStyleHidden_subcentro = '';
   if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentro']);
       $sStyleHidden_subcentro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentro = 'display: none;';
   $sStyleReadInp_subcentro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentro']) && $this->nmgp_cmp_readonly['subcentro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentro']);
       $sStyleReadLab_subcentro = '';
       $sStyleReadInp_subcentro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subcentro" value="<?php echo $this->form_encode_input($this->subcentro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentro_label"><span id="id_label_subcentro"><?php echo $this->nm_new_label['subcentro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro"]) &&  $this->nmgp_cmp_readonly["subcentro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "select SCC.id, concat(SCC.nombre,' - ',COALESCE((SELECT CC.razonsocial FROM centrocostos as CC WHERE CC.codigoempresa=SCC.id_sede),'CC')) FROM empresa_subcentrocosto as SCC";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'][] = $rs->fields[0];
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
   $subcentro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_1))
          {
              foreach ($this->subcentro_1 as $tmp_subcentro)
              {
                  if (trim($tmp_subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subcentro" value="<?php echo $this->form_encode_input($subcentro) . "\">" . $subcentro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subcentro();
   $x = 0 ; 
   $subcentro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subcentro_1))
          {
              foreach ($this->subcentro_1 as $tmp_subcentro)
              {
                  if (trim($tmp_subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subcentro) === trim($cadaselect[1])) { $subcentro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subcentro_look))
          {
              $subcentro_look = $this->subcentro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subcentro\" class=\"css_subcentro_line\" style=\"" .  $sStyleReadLab_subcentro . "\">" . $this->form_encode_input($subcentro_look) . "</span><span id=\"id_read_off_subcentro\" style=\"" . $sStyleReadInp_subcentro . "\">";
   echo " <span id=\"idAjaxSelect_subcentro\"><select class=\"sc-js-input scFormObjectOdd css_subcentro_obj\" style=\"\" id=\"id_sc_field_subcentro\" name=\"subcentro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_subcentro'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subcentro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subcentro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['mov_dinamico']))
   {
       $this->nm_new_label['mov_dinamico'] = "Tipo de movimiento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mov_dinamico = $this->mov_dinamico;
   $sStyleHidden_mov_dinamico = '';
   if (isset($this->nmgp_cmp_hidden['mov_dinamico']) && $this->nmgp_cmp_hidden['mov_dinamico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mov_dinamico']);
       $sStyleHidden_mov_dinamico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mov_dinamico = 'display: none;';
   $sStyleReadInp_mov_dinamico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mov_dinamico']) && $this->nmgp_cmp_readonly['mov_dinamico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mov_dinamico']);
       $sStyleReadLab_mov_dinamico = '';
       $sStyleReadInp_mov_dinamico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mov_dinamico']) && $this->nmgp_cmp_hidden['mov_dinamico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="mov_dinamico" value="<?php echo $this->form_encode_input($this->mov_dinamico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mov_dinamico_line" id="hidden_field_data_mov_dinamico" style="<?php echo $sStyleHidden_mov_dinamico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mov_dinamico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mov_dinamico_label"><span id="id_label_mov_dinamico"><?php echo $this->nm_new_label['mov_dinamico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mov_dinamico"]) &&  $this->nmgp_cmp_readonly["mov_dinamico"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico'] = array(); 
}
if ($this->subcentro != "")
{ 
   $this->nm_clear_val("subcentro");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT id, descripcion  FROM movimientos_form where (formulario=1 and (subcentrocosto=$this->subcentro or subcentrocosto='')) ORDER BY descripcion";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_mov_dinamico'][] = $rs->fields[0];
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
   $mov_dinamico_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mov_dinamico_1))
          {
              foreach ($this->mov_dinamico_1 as $tmp_mov_dinamico)
              {
                  if (trim($tmp_mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="mov_dinamico" value="<?php echo $this->form_encode_input($mov_dinamico) . "\">" . $mov_dinamico_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_mov_dinamico();
   $x = 0 ; 
   $mov_dinamico_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mov_dinamico_1))
          {
              foreach ($this->mov_dinamico_1 as $tmp_mov_dinamico)
              {
                  if (trim($tmp_mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mov_dinamico) === trim($cadaselect[1])) { $mov_dinamico_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($mov_dinamico_look))
          {
              $mov_dinamico_look = $this->mov_dinamico;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_mov_dinamico\" class=\"css_mov_dinamico_line\" style=\"" .  $sStyleReadLab_mov_dinamico . "\">" . $this->form_encode_input($mov_dinamico_look) . "</span><span id=\"id_read_off_mov_dinamico\" style=\"" . $sStyleReadInp_mov_dinamico . "\">";
   echo " <span id=\"idAjaxSelect_mov_dinamico\"><select class=\"sc-js-input scFormObjectOdd css_mov_dinamico_obj\" style=\"\" id=\"id_sc_field_mov_dinamico\" name=\"mov_dinamico\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->mov_dinamico) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->mov_dinamico)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mov_dinamico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mov_dinamico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_mov_dinamico_dumb = ('' == $sStyleHidden_mov_dinamico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_mov_dinamico_dumb" style="<?php echo $sStyleHidden_mov_dinamico_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_1"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_1"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_1" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pedido']))
   {
       $this->nm_new_label['pedido'] = "Pedido";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pedido = $this->pedido;
   $sStyleHidden_pedido = '';
   if (isset($this->nmgp_cmp_hidden['pedido']) && $this->nmgp_cmp_hidden['pedido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pedido']);
       $sStyleHidden_pedido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pedido = 'display: none;';
   $sStyleReadInp_pedido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pedido']) && $this->nmgp_cmp_readonly['pedido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pedido']);
       $sStyleReadLab_pedido = '';
       $sStyleReadInp_pedido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pedido']) && $this->nmgp_cmp_hidden['pedido'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pedido" value="<?php echo $this->form_encode_input($this->pedido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pedido_line" id="hidden_field_data_pedido" style="<?php echo $sStyleHidden_pedido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pedido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pedido_label"><span id="id_label_pedido"><?php echo $this->nm_new_label['pedido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pedido"]) &&  $this->nmgp_cmp_readonly["pedido"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT id, pedido  FROM orden_compra  ORDER BY pedido";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_pedido'][] = $rs->fields[0];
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
   $pedido_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->pedido_1))
          {
              foreach ($this->pedido_1 as $tmp_pedido)
              {
                  if (trim($tmp_pedido) === trim($cadaselect[1])) { $pedido_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->pedido) === trim($cadaselect[1])) { $pedido_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="pedido" value="<?php echo $this->form_encode_input($pedido) . "\">" . $pedido_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_pedido();
   $x = 0 ; 
   $pedido_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->pedido_1))
          {
              foreach ($this->pedido_1 as $tmp_pedido)
              {
                  if (trim($tmp_pedido) === trim($cadaselect[1])) { $pedido_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->pedido) === trim($cadaselect[1])) { $pedido_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($pedido_look))
          {
              $pedido_look = $this->pedido;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_pedido\" class=\"css_pedido_line\" style=\"" .  $sStyleReadLab_pedido . "\">" . $this->form_encode_input($pedido_look) . "</span><span id=\"id_read_off_pedido\" style=\"" . $sStyleReadInp_pedido . "\">";
   echo " <span id=\"idAjaxSelect_pedido\"><select class=\"sc-js-input scFormObjectOdd css_pedido_obj\" style=\"\" id=\"id_sc_field_pedido\" name=\"pedido\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->pedido) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->pedido)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pedido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pedido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['factura_proveedor']))
    {
        $this->nm_new_label['factura_proveedor'] = "Remision Proveedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factura_proveedor = $this->factura_proveedor;
   $sStyleHidden_factura_proveedor = '';
   if (isset($this->nmgp_cmp_hidden['factura_proveedor']) && $this->nmgp_cmp_hidden['factura_proveedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factura_proveedor']);
       $sStyleHidden_factura_proveedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factura_proveedor = 'display: none;';
   $sStyleReadInp_factura_proveedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factura_proveedor']) && $this->nmgp_cmp_readonly['factura_proveedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factura_proveedor']);
       $sStyleReadLab_factura_proveedor = '';
       $sStyleReadInp_factura_proveedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factura_proveedor']) && $this->nmgp_cmp_hidden['factura_proveedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factura_proveedor_line" id="hidden_field_data_factura_proveedor" style="<?php echo $sStyleHidden_factura_proveedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factura_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factura_proveedor_label"><span id="id_label_factura_proveedor"><?php echo $this->nm_new_label['factura_proveedor']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['factura_proveedor']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['factura_proveedor'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factura_proveedor"]) &&  $this->nmgp_cmp_readonly["factura_proveedor"] == "on") { 

 ?>
<input type="hidden" name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) . "\">" . $factura_proveedor . ""; ?>
<?php } else { ?>
<span id="id_read_on_factura_proveedor" class="sc-ui-readonly-factura_proveedor css_factura_proveedor_line" style="<?php echo $sStyleReadLab_factura_proveedor; ?>"><?php echo $this->form_encode_input($this->factura_proveedor); ?></span><span id="id_read_off_factura_proveedor" style="white-space: nowrap;<?php echo $sStyleReadInp_factura_proveedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_factura_proveedor_obj" style="" id="id_sc_field_factura_proveedor" type=text name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) ?>"
 size=20 maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factura_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factura_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_facturap']))
    {
        $this->nm_new_label['fecha_facturap'] = "Fecha Remision";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_facturap = $this->fecha_facturap;
   $sStyleHidden_fecha_facturap = '';
   if (isset($this->nmgp_cmp_hidden['fecha_facturap']) && $this->nmgp_cmp_hidden['fecha_facturap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_facturap']);
       $sStyleHidden_fecha_facturap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_facturap = 'display: none;';
   $sStyleReadInp_fecha_facturap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_facturap']) && $this->nmgp_cmp_readonly['fecha_facturap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_facturap']);
       $sStyleReadLab_fecha_facturap = '';
       $sStyleReadInp_fecha_facturap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_facturap']) && $this->nmgp_cmp_hidden['fecha_facturap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_facturap_line" id="hidden_field_data_fecha_facturap" style="<?php echo $sStyleHidden_fecha_facturap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_facturap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_facturap_label"><span id="id_label_fecha_facturap"><?php echo $this->nm_new_label['fecha_facturap']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['fecha_facturap']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['fecha_facturap'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_facturap"]) &&  $this->nmgp_cmp_readonly["fecha_facturap"] == "on") { 

 ?>
<input type="hidden" name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) . "\">" . $fecha_facturap . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_facturap" class="sc-ui-readonly-fecha_facturap css_fecha_facturap_line" style="<?php echo $sStyleReadLab_fecha_facturap; ?>"><?php echo $this->form_encode_input($fecha_facturap); ?></span><span id="id_read_off_fecha_facturap" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_facturap; ?>">
 <input class="sc-js-input scFormObjectOdd css_fecha_facturap_obj" style="" id="id_sc_field_fecha_facturap" type=text name="fecha_facturap" value="<?php echo $this->form_encode_input($fecha_facturap) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_facturap']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_facturap']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_facturap']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_facturap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_facturap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ofsolicita']))
    {
        $this->nm_new_label['ofsolicita'] = "Centro de Costo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ofsolicita = $this->ofsolicita;
   $sStyleHidden_ofsolicita = '';
   if (isset($this->nmgp_cmp_hidden['ofsolicita']) && $this->nmgp_cmp_hidden['ofsolicita'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ofsolicita']);
       $sStyleHidden_ofsolicita = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ofsolicita = 'display: none;';
   $sStyleReadInp_ofsolicita = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ofsolicita']) && $this->nmgp_cmp_readonly['ofsolicita'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ofsolicita']);
       $sStyleReadLab_ofsolicita = '';
       $sStyleReadInp_ofsolicita = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ofsolicita']) && $this->nmgp_cmp_hidden['ofsolicita'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ofsolicita" value="<?php echo $this->form_encode_input($ofsolicita) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ofsolicita_line" id="hidden_field_data_ofsolicita" style="<?php echo $sStyleHidden_ofsolicita; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ofsolicita_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ofsolicita_label"><span id="id_label_ofsolicita"><?php echo $this->nm_new_label['ofsolicita']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ofsolicita"]) &&  $this->nmgp_cmp_readonly["ofsolicita"] == "on") { 

 ?>
<input type="hidden" name="ofsolicita" value="<?php echo $this->form_encode_input($ofsolicita) . "\">" . $ofsolicita . ""; ?>
<?php } else { ?>

<?php
$aRecData['ofsolicita'] = $this->ofsolicita;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ofsolicita");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->ofsolicita), 1, -1) . " ORDER BY razonsocial";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->ofsolicita)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ofsolicita])) ? $aLookup[0][$unformatted_value_ofsolicita] : $this->ofsolicita;
$ofsolicita_look = (isset($aLookup[0][$unformatted_value_ofsolicita])) ? $aLookup[0][$unformatted_value_ofsolicita] : $this->ofsolicita;
?>
<span id="id_read_on_ofsolicita" class="sc-ui-readonly-ofsolicita css_ofsolicita_line" style="<?php echo $sStyleReadLab_ofsolicita; ?>"><?php echo str_replace("<", "&lt;", $ofsolicita_look); ?></span><span id="id_read_off_ofsolicita" style="white-space: nowrap;<?php echo $sStyleReadInp_ofsolicita; ?>">
 <input class="sc-js-input scFormObjectOdd css_ofsolicita_obj" style="display: none;" id="id_sc_field_ofsolicita" type=text name="ofsolicita" value="<?php echo $this->form_encode_input($ofsolicita) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ofsolicita']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ofsolicita']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ofsolicita']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ofsolicita'] = $this->ofsolicita;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ofsolicita");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT codigoempresa, razonsocial FROM centrocostos WHERE codigoempresa = " . substr($this->Db->qstr($this->ofsolicita), 1, -1) . " ORDER BY razonsocial";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->ofsolicita)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ofsolicita'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ofsolicita])) ? $aLookup[0][$unformatted_value_ofsolicita] : '';
$ofsolicita_look = (isset($aLookup[0][$unformatted_value_ofsolicita])) ? $aLookup[0][$unformatted_value_ofsolicita] : '';
?>
<input type="text" id="id_ac_ofsolicita" name="ofsolicita_autocomp" class="scFormObjectOdd sc-ui-autocomp-ofsolicita sc-js-input css_ofsolicita_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ofsolicita_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ofsolicita_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ccostos']))
    {
        $this->nm_new_label['ccostos'] = "Linea de Negocio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ccostos = $this->ccostos;
   $sStyleHidden_ccostos = '';
   if (isset($this->nmgp_cmp_hidden['ccostos']) && $this->nmgp_cmp_hidden['ccostos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ccostos']);
       $sStyleHidden_ccostos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ccostos = 'display: none;';
   $sStyleReadInp_ccostos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ccostos']) && $this->nmgp_cmp_readonly['ccostos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ccostos']);
       $sStyleReadLab_ccostos = '';
       $sStyleReadInp_ccostos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ccostos']) && $this->nmgp_cmp_hidden['ccostos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ccostos" value="<?php echo $this->form_encode_input($ccostos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ccostos_line" id="hidden_field_data_ccostos" style="<?php echo $sStyleHidden_ccostos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ccostos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ccostos_label"><span id="id_label_ccostos"><?php echo $this->nm_new_label['ccostos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ccostos"]) &&  $this->nmgp_cmp_readonly["ccostos"] == "on") { 

 ?>
<input type="hidden" name="ccostos" value="<?php echo $this->form_encode_input($ccostos) . "\">" . $ccostos . ""; ?>
<?php } else { ?>

<?php
$aRecData['ccostos'] = $this->ccostos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ccostos");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT codigoempresa, nomcomercial FROM empresa WHERE codigoempresa = " . substr($this->Db->qstr($this->ccostos), 1, -1) . " ORDER BY nomcomercial";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->ccostos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ccostos])) ? $aLookup[0][$unformatted_value_ccostos] : $this->ccostos;
$ccostos_look = (isset($aLookup[0][$unformatted_value_ccostos])) ? $aLookup[0][$unformatted_value_ccostos] : $this->ccostos;
?>
<span id="id_read_on_ccostos" class="sc-ui-readonly-ccostos css_ccostos_line" style="<?php echo $sStyleReadLab_ccostos; ?>"><?php echo str_replace("<", "&lt;", $ccostos_look); ?></span><span id="id_read_off_ccostos" style="white-space: nowrap;<?php echo $sStyleReadInp_ccostos; ?>">
 <input class="sc-js-input scFormObjectOdd css_ccostos_obj" style="display: none;" id="id_sc_field_ccostos" type=text name="ccostos" value="<?php echo $this->form_encode_input($ccostos) ?>"
 size=11 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ccostos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ccostos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ccostos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ccostos'] = $this->ccostos;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ccostos");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT codigoempresa, nomcomercial FROM empresa WHERE codigoempresa = " . substr($this->Db->qstr($this->ccostos), 1, -1) . " ORDER BY nomcomercial";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->ccostos)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ccostos'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ccostos])) ? $aLookup[0][$unformatted_value_ccostos] : '';
$ccostos_look = (isset($aLookup[0][$unformatted_value_ccostos])) ? $aLookup[0][$unformatted_value_ccostos] : '';
?>
<input type="text" id="id_ac_ccostos" name="ccostos_autocomp" class="scFormObjectOdd sc-ui-autocomp-ccostos sc-js-input css_ccostos_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ccostos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ccostos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha']))
    {
        $this->nm_new_label['fecha'] = "Fecha Emisión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha = $this->fecha;
   $sStyleHidden_fecha = '';
   if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha']);
       $sStyleHidden_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha = 'display: none;';
   $sStyleReadInp_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha']) && $this->nmgp_cmp_readonly['fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha']);
       $sStyleReadLab_fecha = '';
       $sStyleReadInp_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha']) && $this->nmgp_cmp_hidden['fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_line" id="hidden_field_data_fecha" style="<?php echo $sStyleHidden_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_label"><span id="id_label_fecha"><?php echo $this->nm_new_label['fecha']; ?></span></span><br><input type="hidden" name="fecha" value="<?php echo $this->form_encode_input($fecha); ?>"><span id="id_ajax_label_fecha"><?php echo nl2br($fecha); ?></span>
<?php
$tmp_form_data = $this->field_config['fecha']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['prefijo']))
    {
        $this->nm_new_label['prefijo'] = "Tipo de movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prefijo = $this->prefijo;
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
   $sStyleHidden_prefijo = '';
   if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prefijo']);
       $sStyleHidden_prefijo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prefijo = 'display: none;';
   $sStyleReadInp_prefijo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prefijo']) && $this->nmgp_cmp_readonly['prefijo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prefijo']);
       $sStyleReadLab_prefijo = '';
       $sStyleReadInp_prefijo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prefijo']) && $this->nmgp_cmp_hidden['prefijo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label"><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prefijo"]) &&  $this->nmgp_cmp_readonly["prefijo"] == "on") { 

 ?>
<input type="hidden" name="prefijo" value="<?php echo $this->form_encode_input($prefijo) . "\">" . $prefijo . ""; ?>
<?php } else { ?>

<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : $this->prefijo;
?>
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo str_replace("<", "&lt;", $prefijo_look); ?></span><span id="id_read_off_prefijo" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj" style="display: none;" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 size=5 maxlength=5 style="display: none" alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT prefijo, concat(prefijo,' - ',descripcion) FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT prefijo, prefijo&' - '&descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT prefijo, prefijo + ' - ' + descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   else
   {
       $nm_comando = "SELECT prefijo, prefijo||' - '||descripcion FROM tipo_formulario_prefijo WHERE (id_formulario = 1) AND prefijo = '" . substr($this->Db->qstr($this->prefijo), 1, -1) . "' ORDER BY prefijo, descripcion";
   }
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
$prefijo_look = (isset($aLookup[0][$this->prefijo])) ? $aLookup[0][$this->prefijo] : '';
?>
<input type="text" id="id_ac_prefijo" name="prefijo_autocomp" class="scFormObjectOdd sc-ui-autocomp-prefijo sc-js-input css_prefijo_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "Orden de compra realizada por:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label"><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_encode_input($this->usuario); ?></span><span id="id_read_off_usuario" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 size=30 maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_usuario_dumb = ('' == $sStyleHidden_usuario) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_usuario_dumb" style="<?php echo $sStyleHidden_usuario_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Proveedor<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proveedorid']))
    {
        $this->nm_new_label['proveedorid'] = "Proveedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proveedorid = $this->proveedorid;
   $sStyleHidden_proveedorid = '';
   if (isset($this->nmgp_cmp_hidden['proveedorid']) && $this->nmgp_cmp_hidden['proveedorid'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proveedorid']);
       $sStyleHidden_proveedorid = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proveedorid = 'display: none;';
   $sStyleReadInp_proveedorid = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proveedorid']) && $this->nmgp_cmp_readonly['proveedorid'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proveedorid']);
       $sStyleReadLab_proveedorid = '';
       $sStyleReadInp_proveedorid = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proveedorid']) && $this->nmgp_cmp_hidden['proveedorid'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proveedorid_line" id="hidden_field_data_proveedorid" style="<?php echo $sStyleHidden_proveedorid; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedorid_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedorid_label"><span id="id_label_proveedorid"><?php echo $this->nm_new_label['proveedorid']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proveedorid"]) &&  $this->nmgp_cmp_readonly["proveedorid"] == "on") { 

 ?>
<input type="hidden" name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) . "\">" . $proveedorid . ""; ?>
<?php } else { ?>

<?php
$aRecData['proveedorid'] = $this->proveedorid;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedorid");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedorid), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->proveedorid)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : $this->proveedorid;
$proveedorid_look = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : $this->proveedorid;
?>
<span id="id_read_on_proveedorid" class="sc-ui-readonly-proveedorid css_proveedorid_line" style="<?php echo $sStyleReadLab_proveedorid; ?>"><?php echo str_replace("<", "&lt;", $proveedorid_look); ?></span><span id="id_read_off_proveedorid" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedorid; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedorid_obj" style="display: none;" id="id_sc_field_proveedorid" type=text name="proveedorid" value="<?php echo $this->form_encode_input($proveedorid) ?>"
 size=4 style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedorid']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedorid']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedorid']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['proveedorid'] = $this->proveedorid;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("proveedorid");

   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT idproveedores, razon_social FROM proveedores WHERE idproveedores = " . substr($this->Db->qstr($this->proveedorid), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   if ('' != $this->proveedorid)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_proveedorid'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : '';
$proveedorid_look = (isset($aLookup[0][$unformatted_value_proveedorid])) ? $aLookup[0][$unformatted_value_proveedorid] : '';
?>
<input type="text" id="id_ac_proveedorid" name="proveedorid_autocomp" class="scFormObjectOdd sc-ui-autocomp-proveedorid sc-js-input css_proveedorid_obj" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedorid_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedorid_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nit']))
    {
        $this->nm_new_label['nit'] = "NIT/CC";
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

    <TD class="scFormDataOdd css_nit_line" id="hidden_field_data_nit" style="<?php echo $sStyleHidden_nit; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nit_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nit_label"><span id="id_label_nit"><?php echo $this->nm_new_label['nit']; ?></span></span><br><input type="hidden" name="nit" value="<?php echo $this->form_encode_input($nit); ?>"><span id="id_ajax_label_nit"><?php echo nl2br($nit); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nit_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nit_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ciup']))
    {
        $this->nm_new_label['ciup'] = "Ciudad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ciup = $this->ciup;
   $sStyleHidden_ciup = '';
   if (isset($this->nmgp_cmp_hidden['ciup']) && $this->nmgp_cmp_hidden['ciup'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ciup']);
       $sStyleHidden_ciup = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ciup = 'display: none;';
   $sStyleReadInp_ciup = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ciup']) && $this->nmgp_cmp_readonly['ciup'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ciup']);
       $sStyleReadLab_ciup = '';
       $sStyleReadInp_ciup = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ciup']) && $this->nmgp_cmp_hidden['ciup'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ciup" value="<?php echo $this->form_encode_input($ciup) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ciup_line" id="hidden_field_data_ciup" style="<?php echo $sStyleHidden_ciup; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ciup_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ciup_label"><span id="id_label_ciup"><?php echo $this->nm_new_label['ciup']; ?></span></span><br><input type="hidden" name="ciup" value="<?php echo $this->form_encode_input($ciup); ?>"><span id="id_ajax_label_ciup"><?php echo nl2br($ciup); ?></span>
 <SPAN id="id_lookup_ciup"><?php echo $look_rpc_ciup; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ciup_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ciup_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cond_pago']))
    {
        $this->nm_new_label['cond_pago'] = "Plazo max. pago (Dias)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cond_pago = $this->cond_pago;
   $sStyleHidden_cond_pago = '';
   if (isset($this->nmgp_cmp_hidden['cond_pago']) && $this->nmgp_cmp_hidden['cond_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cond_pago']);
       $sStyleHidden_cond_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cond_pago = 'display: none;';
   $sStyleReadInp_cond_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cond_pago']) && $this->nmgp_cmp_readonly['cond_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cond_pago']);
       $sStyleReadLab_cond_pago = '';
       $sStyleReadInp_cond_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cond_pago']) && $this->nmgp_cmp_hidden['cond_pago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cond_pago_line" id="hidden_field_data_cond_pago" style="<?php echo $sStyleHidden_cond_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cond_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cond_pago_label"><span id="id_label_cond_pago"><?php echo $this->nm_new_label['cond_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cond_pago"]) &&  $this->nmgp_cmp_readonly["cond_pago"] == "on") { 

 ?>
<input type="hidden" name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) . "\">" . $cond_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_cond_pago" class="sc-ui-readonly-cond_pago css_cond_pago_line" style="<?php echo $sStyleReadLab_cond_pago; ?>"><?php echo $this->form_encode_input($this->cond_pago); ?></span><span id="id_read_off_cond_pago" style="white-space: nowrap;<?php echo $sStyleReadInp_cond_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_cond_pago_obj" style="" id="id_sc_field_cond_pago" type=text name="cond_pago" value="<?php echo $this->form_encode_input($cond_pago) ?>"
 size=6 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cond_pago']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cond_pago']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cond_pago']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cond_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cond_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cuenta']))
   {
       $this->nm_new_label['cuenta'] = "Parámetro Contable";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuenta = $this->cuenta;
   $sStyleHidden_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['cuenta']) && $this->nmgp_cmp_hidden['cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuenta']);
       $sStyleHidden_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuenta = 'display: none;';
   $sStyleReadInp_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuenta']) && $this->nmgp_cmp_readonly['cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuenta']);
       $sStyleReadLab_cuenta = '';
       $sStyleReadInp_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuenta']) && $this->nmgp_cmp_hidden['cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cuenta" value="<?php echo $this->form_encode_input($this->cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuenta_line" id="hidden_field_data_cuenta" style="<?php echo $sStyleHidden_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuenta_label"><span id="id_label_cuenta"><?php echo $this->nm_new_label['cuenta']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['cuenta']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['cuenta'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cuenta"]) &&  $this->nmgp_cmp_readonly["cuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_ofsolicita = $this->ofsolicita;
   $old_value_ccostos = $this->ccostos;
   $old_value_fecha = $this->fecha;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_dpp = $this->dpp;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_flete = $this->flete;
   $old_value_seguro = $this->seguro;
   $old_value_acarreos = $this->acarreos;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_inconsistencia = $this->inconsistencia;
   $old_value_retefuente = $this->retefuente;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_reteiva = $this->reteiva;
   $old_value_descuento = $this->descuento;
   $old_value_reteica = $this->reteica;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_cant_items = $this->cant_items;
   $old_value_iva = $this->iva;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_identificaoc = $this->identificaoc;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_ofsolicita = $this->ofsolicita;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_inconsistencia = $this->inconsistencia;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_identificaoc = $this->identificaoc;

   $nm_comando = "SELECT DISTINCT(tipo_cuenta), (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento WHERE movimiento=1 ORDER BY tipo_cuenta";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->ofsolicita = $old_value_ofsolicita;
   $this->ccostos = $old_value_ccostos;
   $this->fecha = $old_value_fecha;
   $this->proveedorid = $old_value_proveedorid;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->dpp = $old_value_dpp;
   $this->flete_contra = $old_value_flete_contra;
   $this->flete = $old_value_flete;
   $this->seguro = $old_value_seguro;
   $this->acarreos = $old_value_acarreos;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->inconsistencia = $old_value_inconsistencia;
   $this->retefuente = $old_value_retefuente;
   $this->valorbruto = $old_value_valorbruto;
   $this->reteiva = $old_value_reteiva;
   $this->descuento = $old_value_descuento;
   $this->reteica = $old_value_reteica;
   $this->base_calculo = $old_value_base_calculo;
   $this->cant_items = $old_value_cant_items;
   $this->iva = $old_value_iva;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->identificaoc = $old_value_identificaoc;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'][] = $rs->fields[0];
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
   $cuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_1))
          {
              foreach ($this->cuenta_1 as $tmp_cuenta)
              {
                  if (trim($tmp_cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cuenta" value="<?php echo $this->form_encode_input($cuenta) . "\">" . $cuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cuenta();
   $x = 0 ; 
   $cuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cuenta_1))
          {
              foreach ($this->cuenta_1 as $tmp_cuenta)
              {
                  if (trim($tmp_cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cuenta) === trim($cadaselect[1])) { $cuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cuenta_look))
          {
              $cuenta_look = $this->cuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cuenta\" class=\"css_cuenta_line\" style=\"" .  $sStyleReadLab_cuenta . "\">" . $this->form_encode_input($cuenta_look) . "</span><span id=\"id_read_off_cuenta\" style=\"" . $sStyleReadInp_cuenta . "\">";
   echo " <span id=\"idAjaxSelect_cuenta\"><select class=\"sc-js-input scFormObjectOdd css_cuenta_obj\" style=\"\" id=\"id_sc_field_cuenta\" name=\"cuenta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_cuenta'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cuenta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dpp_porcentaje']))
    {
        $this->nm_new_label['dpp_porcentaje'] = "Dscto. por Pronto Pago (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpp_porcentaje = $this->dpp_porcentaje;
   $sStyleHidden_dpp_porcentaje = '';
   if (isset($this->nmgp_cmp_hidden['dpp_porcentaje']) && $this->nmgp_cmp_hidden['dpp_porcentaje'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dpp_porcentaje']);
       $sStyleHidden_dpp_porcentaje = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dpp_porcentaje = 'display: none;';
   $sStyleReadInp_dpp_porcentaje = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dpp_porcentaje']) && $this->nmgp_cmp_readonly['dpp_porcentaje'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dpp_porcentaje']);
       $sStyleReadLab_dpp_porcentaje = '';
       $sStyleReadInp_dpp_porcentaje = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dpp_porcentaje']) && $this->nmgp_cmp_hidden['dpp_porcentaje'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dpp_porcentaje_line" id="hidden_field_data_dpp_porcentaje" style="<?php echo $sStyleHidden_dpp_porcentaje; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_porcentaje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_porcentaje_label"><span id="id_label_dpp_porcentaje"><?php echo $this->nm_new_label['dpp_porcentaje']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['dpp_porcentaje']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['dpp_porcentaje'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp_porcentaje"]) &&  $this->nmgp_cmp_readonly["dpp_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) . "\">" . $dpp_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp_porcentaje" class="sc-ui-readonly-dpp_porcentaje css_dpp_porcentaje_line" style="<?php echo $sStyleReadLab_dpp_porcentaje; ?>"><?php echo $this->form_encode_input($this->dpp_porcentaje); ?></span><span id="id_read_off_dpp_porcentaje" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_porcentaje_obj" style="" id="id_sc_field_dpp_porcentaje" type=text name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp_porcentaje']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_porcentaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_porcentaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dpp']))
    {
        $this->nm_new_label['dpp'] = "Dscto. por Pronto Pago";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpp = $this->dpp;
   if (!isset($this->nmgp_cmp_hidden['dpp']))
   {
       $this->nmgp_cmp_hidden['dpp'] = 'off';
   }
   $sStyleHidden_dpp = '';
   if (isset($this->nmgp_cmp_hidden['dpp']) && $this->nmgp_cmp_hidden['dpp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dpp']);
       $sStyleHidden_dpp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dpp = 'display: none;';
   $sStyleReadInp_dpp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dpp']) && $this->nmgp_cmp_readonly['dpp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dpp']);
       $sStyleReadLab_dpp = '';
       $sStyleReadInp_dpp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dpp']) && $this->nmgp_cmp_hidden['dpp'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dpp" value="<?php echo $this->form_encode_input($dpp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dpp_line" id="hidden_field_data_dpp" style="<?php echo $sStyleHidden_dpp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_label"><span id="id_label_dpp"><?php echo $this->nm_new_label['dpp']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['dpp']) || $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['php_cmp_required']['dpp'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp"]) &&  $this->nmgp_cmp_readonly["dpp"] == "on") { 

 ?>
<input type="hidden" name="dpp" value="<?php echo $this->form_encode_input($dpp) . "\">" . $dpp . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp" class="sc-ui-readonly-dpp css_dpp_line" style="<?php echo $sStyleReadLab_dpp; ?>"><?php echo $this->form_encode_input($this->dpp); ?></span><span id="id_read_off_dpp" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_obj" style="" id="id_sc_field_dpp" type=text name="dpp" value="<?php echo $this->form_encode_input($dpp) ?>"
 size=10 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_dpp_dumb = ('' == $sStyleHidden_dpp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dpp_dumb" style="<?php echo $sStyleHidden_dpp_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Otros conceptos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['flete_contra']))
    {
        $this->nm_new_label['flete_contra'] = "Flete Contra entrega";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flete_contra = $this->flete_contra;
   $sStyleHidden_flete_contra = '';
   if (isset($this->nmgp_cmp_hidden['flete_contra']) && $this->nmgp_cmp_hidden['flete_contra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['flete_contra']);
       $sStyleHidden_flete_contra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_flete_contra = 'display: none;';
   $sStyleReadInp_flete_contra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['flete_contra']) && $this->nmgp_cmp_readonly['flete_contra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['flete_contra']);
       $sStyleReadLab_flete_contra = '';
       $sStyleReadInp_flete_contra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['flete_contra']) && $this->nmgp_cmp_hidden['flete_contra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_flete_contra_line" id="hidden_field_data_flete_contra" style="<?php echo $sStyleHidden_flete_contra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_contra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_contra_label"><span id="id_label_flete_contra"><?php echo $this->nm_new_label['flete_contra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete_contra"]) &&  $this->nmgp_cmp_readonly["flete_contra"] == "on") { 

 ?>
<input type="hidden" name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) . "\">" . $flete_contra . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete_contra" class="sc-ui-readonly-flete_contra css_flete_contra_line" style="<?php echo $sStyleReadLab_flete_contra; ?>"><?php echo $this->form_encode_input($this->flete_contra); ?></span><span id="id_read_off_flete_contra" style="white-space: nowrap;<?php echo $sStyleReadInp_flete_contra; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_contra_obj" style="" id="id_sc_field_flete_contra" type=text name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete_contra']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete_contra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_contra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_contra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['flete']))
    {
        $this->nm_new_label['flete'] = "Flete Factura";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flete = $this->flete;
   $sStyleHidden_flete = '';
   if (isset($this->nmgp_cmp_hidden['flete']) && $this->nmgp_cmp_hidden['flete'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['flete']);
       $sStyleHidden_flete = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_flete = 'display: none;';
   $sStyleReadInp_flete = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['flete']) && $this->nmgp_cmp_readonly['flete'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['flete']);
       $sStyleReadLab_flete = '';
       $sStyleReadInp_flete = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['flete']) && $this->nmgp_cmp_hidden['flete'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="flete" value="<?php echo $this->form_encode_input($flete) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_flete_line" id="hidden_field_data_flete" style="<?php echo $sStyleHidden_flete; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_label"><span id="id_label_flete"><?php echo $this->nm_new_label['flete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete"]) &&  $this->nmgp_cmp_readonly["flete"] == "on") { 

 ?>
<input type="hidden" name="flete" value="<?php echo $this->form_encode_input($flete) . "\">" . $flete . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete" class="sc-ui-readonly-flete css_flete_line" style="<?php echo $sStyleReadLab_flete; ?>"><?php echo $this->form_encode_input($this->flete); ?></span><span id="id_read_off_flete" style="white-space: nowrap;<?php echo $sStyleReadInp_flete; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_obj" style="" id="id_sc_field_flete" type=text name="flete" value="<?php echo $this->form_encode_input($flete) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['flete']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['flete']['format_pos'] || 3 == $this->field_config['flete']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ivaflete']))
   {
       $this->nm_new_label['ivaflete'] = "¿Incluir IVA al flete?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ivaflete = $this->ivaflete;
   $sStyleHidden_ivaflete = '';
   if (isset($this->nmgp_cmp_hidden['ivaflete']) && $this->nmgp_cmp_hidden['ivaflete'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ivaflete']);
       $sStyleHidden_ivaflete = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ivaflete = 'display: none;';
   $sStyleReadInp_ivaflete = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ivaflete']) && $this->nmgp_cmp_readonly['ivaflete'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ivaflete']);
       $sStyleReadLab_ivaflete = '';
       $sStyleReadInp_ivaflete = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ivaflete']) && $this->nmgp_cmp_hidden['ivaflete'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ivaflete" value="<?php echo $this->form_encode_input($this->ivaflete) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ivaflete_line" id="hidden_field_data_ivaflete" style="<?php echo $sStyleHidden_ivaflete; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ivaflete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ivaflete_label"><span id="id_label_ivaflete"><?php echo $this->nm_new_label['ivaflete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ivaflete"]) &&  $this->nmgp_cmp_readonly["ivaflete"] == "on") { 

$ivaflete_look = "";
 if ($this->ivaflete == "1") { $ivaflete_look .= "SI" ;} 
 if ($this->ivaflete == "0") { $ivaflete_look .= "NO" ;} 
 if (empty($ivaflete_look)) { $ivaflete_look = $this->ivaflete; }
?>
<input type="hidden" name="ivaflete" value="<?php echo $this->form_encode_input($ivaflete) . "\">" . $ivaflete_look . ""; ?>
<?php } else { ?>
<?php

$ivaflete_look = "";
 if ($this->ivaflete == "1") { $ivaflete_look .= "SI" ;} 
 if ($this->ivaflete == "0") { $ivaflete_look .= "NO" ;} 
 if (empty($ivaflete_look)) { $ivaflete_look = $this->ivaflete; }
?>
<span id="id_read_on_ivaflete" class="css_ivaflete_line"  style="<?php echo $sStyleReadLab_ivaflete; ?>"><?php echo $this->form_encode_input($ivaflete_look); ?></span><span id="id_read_off_ivaflete" style="<?php echo $sStyleReadInp_ivaflete; ?>">
 <span id="idAjaxSelect_ivaflete"><select class="sc-js-input scFormObjectOdd css_ivaflete_obj" style="" id="id_sc_field_ivaflete" name="ivaflete" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->ivaflete == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ivaflete'][] = '1'; ?>
 <option  value="0" <?php  if ($this->ivaflete == "0") { echo " selected" ;} ?><?php  if (empty($this->ivaflete)) { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ivaflete'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ivaflete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ivaflete_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['seguro']))
    {
        $this->nm_new_label['seguro'] = "Seguro Factura";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $seguro = $this->seguro;
   $sStyleHidden_seguro = '';
   if (isset($this->nmgp_cmp_hidden['seguro']) && $this->nmgp_cmp_hidden['seguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['seguro']);
       $sStyleHidden_seguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_seguro = 'display: none;';
   $sStyleReadInp_seguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['seguro']) && $this->nmgp_cmp_readonly['seguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['seguro']);
       $sStyleReadLab_seguro = '';
       $sStyleReadInp_seguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['seguro']) && $this->nmgp_cmp_hidden['seguro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_seguro_line" id="hidden_field_data_seguro" style="<?php echo $sStyleHidden_seguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguro_label"><span id="id_label_seguro"><?php echo $this->nm_new_label['seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguro"]) &&  $this->nmgp_cmp_readonly["seguro"] == "on") { 

 ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">" . $seguro . ""; ?>
<?php } else { ?>
<span id="id_read_on_seguro" class="sc-ui-readonly-seguro css_seguro_line" style="<?php echo $sStyleReadLab_seguro; ?>"><?php echo $this->form_encode_input($this->seguro); ?></span><span id="id_read_off_seguro" style="white-space: nowrap;<?php echo $sStyleReadInp_seguro; ?>">
 <input class="sc-js-input scFormObjectOdd css_seguro_obj" style="" id="id_sc_field_seguro" type=text name="seguro" value="<?php echo $this->form_encode_input($seguro) ?>"
 size=11 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['seguro']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['seguro']['format_pos'] || 3 == $this->field_config['seguro']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['seguro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['seguro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_seguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ivaseguro']))
   {
       $this->nm_new_label['ivaseguro'] = "¿Incluir iva al  Seguro?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ivaseguro = $this->ivaseguro;
   $sStyleHidden_ivaseguro = '';
   if (isset($this->nmgp_cmp_hidden['ivaseguro']) && $this->nmgp_cmp_hidden['ivaseguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ivaseguro']);
       $sStyleHidden_ivaseguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ivaseguro = 'display: none;';
   $sStyleReadInp_ivaseguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ivaseguro']) && $this->nmgp_cmp_readonly['ivaseguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ivaseguro']);
       $sStyleReadLab_ivaseguro = '';
       $sStyleReadInp_ivaseguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ivaseguro']) && $this->nmgp_cmp_hidden['ivaseguro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ivaseguro" value="<?php echo $this->form_encode_input($this->ivaseguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ivaseguro_line" id="hidden_field_data_ivaseguro" style="<?php echo $sStyleHidden_ivaseguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ivaseguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ivaseguro_label"><span id="id_label_ivaseguro"><?php echo $this->nm_new_label['ivaseguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ivaseguro"]) &&  $this->nmgp_cmp_readonly["ivaseguro"] == "on") { 

$ivaseguro_look = "";
 if ($this->ivaseguro == "1") { $ivaseguro_look .= "SI" ;} 
 if ($this->ivaseguro == "0") { $ivaseguro_look .= "NO" ;} 
 if (empty($ivaseguro_look)) { $ivaseguro_look = $this->ivaseguro; }
?>
<input type="hidden" name="ivaseguro" value="<?php echo $this->form_encode_input($ivaseguro) . "\">" . $ivaseguro_look . ""; ?>
<?php } else { ?>
<?php

$ivaseguro_look = "";
 if ($this->ivaseguro == "1") { $ivaseguro_look .= "SI" ;} 
 if ($this->ivaseguro == "0") { $ivaseguro_look .= "NO" ;} 
 if (empty($ivaseguro_look)) { $ivaseguro_look = $this->ivaseguro; }
?>
<span id="id_read_on_ivaseguro" class="css_ivaseguro_line"  style="<?php echo $sStyleReadLab_ivaseguro; ?>"><?php echo $this->form_encode_input($ivaseguro_look); ?></span><span id="id_read_off_ivaseguro" style="<?php echo $sStyleReadInp_ivaseguro; ?>">
 <span id="idAjaxSelect_ivaseguro"><select class="sc-js-input scFormObjectOdd css_ivaseguro_obj" style="" id="id_sc_field_ivaseguro" name="ivaseguro" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="1" <?php  if ($this->ivaseguro == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ivaseguro'][] = '1'; ?>
 <option  value="0" <?php  if ($this->ivaseguro == "0") { echo " selected" ;} ?><?php  if (empty($this->ivaseguro)) { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_ivaseguro'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ivaseguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ivaseguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['acarreos']))
    {
        $this->nm_new_label['acarreos'] = "Aranceles y Acarreos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acarreos = $this->acarreos;
   $sStyleHidden_acarreos = '';
   if (isset($this->nmgp_cmp_hidden['acarreos']) && $this->nmgp_cmp_hidden['acarreos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['acarreos']);
       $sStyleHidden_acarreos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_acarreos = 'display: none;';
   $sStyleReadInp_acarreos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['acarreos']) && $this->nmgp_cmp_readonly['acarreos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['acarreos']);
       $sStyleReadLab_acarreos = '';
       $sStyleReadInp_acarreos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['acarreos']) && $this->nmgp_cmp_hidden['acarreos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="acarreos" value="<?php echo $this->form_encode_input($acarreos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_acarreos_line" id="hidden_field_data_acarreos" style="<?php echo $sStyleHidden_acarreos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acarreos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acarreos_label"><span id="id_label_acarreos"><?php echo $this->nm_new_label['acarreos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acarreos"]) &&  $this->nmgp_cmp_readonly["acarreos"] == "on") { 

 ?>
<input type="hidden" name="acarreos" value="<?php echo $this->form_encode_input($acarreos) . "\">" . $acarreos . ""; ?>
<?php } else { ?>
<span id="id_read_on_acarreos" class="sc-ui-readonly-acarreos css_acarreos_line" style="<?php echo $sStyleReadLab_acarreos; ?>"><?php echo $this->form_encode_input($this->acarreos); ?></span><span id="id_read_off_acarreos" style="white-space: nowrap;<?php echo $sStyleReadInp_acarreos; ?>">
 <input class="sc-js-input scFormObjectOdd css_acarreos_obj" style="" id="id_sc_field_acarreos" type=text name="acarreos" value="<?php echo $this->form_encode_input($acarreos) ?>"
 size=20 alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['acarreos']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['acarreos']['format_pos'] || 3 == $this->field_config['acarreos']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['acarreos']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['acarreos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acarreos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acarreos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_acarreo']))
   {
       $this->nm_new_label['iva_acarreo'] = "¿Incluir IVA al Acarreo?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_acarreo = $this->iva_acarreo;
   $sStyleHidden_iva_acarreo = '';
   if (isset($this->nmgp_cmp_hidden['iva_acarreo']) && $this->nmgp_cmp_hidden['iva_acarreo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_acarreo']);
       $sStyleHidden_iva_acarreo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_acarreo = 'display: none;';
   $sStyleReadInp_iva_acarreo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_acarreo']) && $this->nmgp_cmp_readonly['iva_acarreo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_acarreo']);
       $sStyleReadLab_iva_acarreo = '';
       $sStyleReadInp_iva_acarreo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_acarreo']) && $this->nmgp_cmp_hidden['iva_acarreo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_acarreo" value="<?php echo $this->form_encode_input($this->iva_acarreo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_acarreo_line" id="hidden_field_data_iva_acarreo" style="<?php echo $sStyleHidden_iva_acarreo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_acarreo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_acarreo_label"><span id="id_label_iva_acarreo"><?php echo $this->nm_new_label['iva_acarreo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_acarreo"]) &&  $this->nmgp_cmp_readonly["iva_acarreo"] == "on") { 

$iva_acarreo_look = "";
 if ($this->iva_acarreo == "1") { $iva_acarreo_look .= "SI" ;} 
 if ($this->iva_acarreo == "0") { $iva_acarreo_look .= "NO" ;} 
 if (empty($iva_acarreo_look)) { $iva_acarreo_look = $this->iva_acarreo; }
?>
<input type="hidden" name="iva_acarreo" value="<?php echo $this->form_encode_input($iva_acarreo) . "\">" . $iva_acarreo_look . ""; ?>
<?php } else { ?>
<?php

$iva_acarreo_look = "";
 if ($this->iva_acarreo == "1") { $iva_acarreo_look .= "SI" ;} 
 if ($this->iva_acarreo == "0") { $iva_acarreo_look .= "NO" ;} 
 if (empty($iva_acarreo_look)) { $iva_acarreo_look = $this->iva_acarreo; }
?>
<span id="id_read_on_iva_acarreo" class="css_iva_acarreo_line"  style="<?php echo $sStyleReadLab_iva_acarreo; ?>"><?php echo $this->form_encode_input($iva_acarreo_look); ?></span><span id="id_read_off_iva_acarreo" style="<?php echo $sStyleReadInp_iva_acarreo; ?>">
 <span id="idAjaxSelect_iva_acarreo"><select class="sc-js-input scFormObjectOdd css_iva_acarreo_obj" style="" id="id_sc_field_iva_acarreo" name="iva_acarreo" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_iva_acarreo'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->iva_acarreo == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_iva_acarreo'][] = '1'; ?>
 <option  value="0" <?php  if ($this->iva_acarreo == "0") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_iva_acarreo'][] = '0'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_acarreo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_acarreo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipos_pendientes']))
    {
        $this->nm_new_label['anticipos_pendientes'] = "Anticipos Pendientes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipos_pendientes = $this->anticipos_pendientes;
   $sStyleHidden_anticipos_pendientes = '';
   if (isset($this->nmgp_cmp_hidden['anticipos_pendientes']) && $this->nmgp_cmp_hidden['anticipos_pendientes'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipos_pendientes']);
       $sStyleHidden_anticipos_pendientes = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipos_pendientes = 'display: none;';
   $sStyleReadInp_anticipos_pendientes = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipos_pendientes']) && $this->nmgp_cmp_readonly['anticipos_pendientes'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipos_pendientes']);
       $sStyleReadLab_anticipos_pendientes = '';
       $sStyleReadInp_anticipos_pendientes = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipos_pendientes']) && $this->nmgp_cmp_hidden['anticipos_pendientes'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipos_pendientes_line" id="hidden_field_data_anticipos_pendientes" style="<?php echo $sStyleHidden_anticipos_pendientes; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipos_pendientes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipos_pendientes_label"><span id="id_label_anticipos_pendientes"><?php echo $this->nm_new_label['anticipos_pendientes']; ?></span></span><br><input type="hidden" name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes); ?>"><span id="id_ajax_label_anticipos_pendientes"><?php echo nl2br($anticipos_pendientes); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipos_pendientes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipos_pendientes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipo']))
    {
        $this->nm_new_label['anticipo'] = "Anticipos Autorizados para cruzar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo = $this->anticipo;
   $sStyleHidden_anticipo = '';
   if (isset($this->nmgp_cmp_hidden['anticipo']) && $this->nmgp_cmp_hidden['anticipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipo']);
       $sStyleHidden_anticipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipo = 'display: none;';
   $sStyleReadInp_anticipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipo']) && $this->nmgp_cmp_readonly['anticipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipo']);
       $sStyleReadLab_anticipo = '';
       $sStyleReadInp_anticipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipo']) && $this->nmgp_cmp_hidden['anticipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipo" value="<?php echo $this->form_encode_input($anticipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipo_line" id="hidden_field_data_anticipo" style="<?php echo $sStyleHidden_anticipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_label"><span id="id_label_anticipo"><?php echo $this->nm_new_label['anticipo']; ?></span></span><br><input type="hidden" name="anticipo" value="<?php echo $this->form_encode_input($anticipo); ?>"><span id="id_ajax_label_anticipo"><?php echo nl2br($anticipo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['faltante']))
    {
        $this->nm_new_label['faltante'] = "¿Por Faltantes?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $faltante = $this->faltante;
   $sStyleHidden_faltante = '';
   if (isset($this->nmgp_cmp_hidden['faltante']) && $this->nmgp_cmp_hidden['faltante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['faltante']);
       $sStyleHidden_faltante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_faltante = 'display: none;';
   $sStyleReadInp_faltante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['faltante']) && $this->nmgp_cmp_readonly['faltante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['faltante']);
       $sStyleReadLab_faltante = '';
       $sStyleReadInp_faltante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['faltante']) && $this->nmgp_cmp_hidden['faltante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="faltante" value="<?php echo $this->form_encode_input($faltante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_faltante_line" id="hidden_field_data_faltante" style="<?php echo $sStyleHidden_faltante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_faltante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_faltante_label"><span id="id_label_faltante"><?php echo $this->nm_new_label['faltante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["faltante"]) &&  $this->nmgp_cmp_readonly["faltante"] == "on") { 

 if ("1" == $this->faltante) { $faltante_look = "SI";} 
 if ("0" == $this->faltante) { $faltante_look = "NO";} 
?>
<input type="hidden" name="faltante" value="<?php echo $this->form_encode_input($faltante) . "\">" . $faltante_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->faltante) { $faltante_look = "SI";} 
 if ("0" == $this->faltante) { $faltante_look = "NO";} 
?>
<span id="id_read_on_faltante"  class="css_faltante_line" style="<?php echo $sStyleReadLab_faltante; ?>"><?php echo $this->form_encode_input($faltante_look); ?></span><span id="id_read_off_faltante" class="css_faltante_line" style="<?php echo $sStyleReadInp_faltante; ?>"><div id="idAjaxRadio_faltante" style="display: inline-block"  class="css_faltante_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_faltante_line"><?php $tempOptionId = "id-opt-faltante" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-faltante sc-ui-radio-faltante sc-js-input" type=radio name="faltante" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_faltante'][] = '1'; ?>
<?php  if ("1" == $this->faltante)  { echo " checked" ;} ?>  onClick="do_ajax__tmp_remisiones_mob_event_faltante_onclick();" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_faltante_line"><?php $tempOptionId = "id-opt-faltante" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-faltante sc-ui-radio-faltante sc-js-input" type=radio name="faltante" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lookup_faltante'][] = '0'; ?>
<?php  if ("0" == $this->faltante)  { echo " checked" ;} ?>  onClick="do_ajax__tmp_remisiones_mob_event_faltante_onclick();" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_faltante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_faltante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inconsistencia']))
    {
        $this->nm_new_label['inconsistencia'] = "Inconsistencia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inconsistencia = $this->inconsistencia;
   $sStyleHidden_inconsistencia = '';
   if (isset($this->nmgp_cmp_hidden['inconsistencia']) && $this->nmgp_cmp_hidden['inconsistencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inconsistencia']);
       $sStyleHidden_inconsistencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inconsistencia = 'display: none;';
   $sStyleReadInp_inconsistencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inconsistencia']) && $this->nmgp_cmp_readonly['inconsistencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inconsistencia']);
       $sStyleReadLab_inconsistencia = '';
       $sStyleReadInp_inconsistencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inconsistencia']) && $this->nmgp_cmp_hidden['inconsistencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inconsistencia" value="<?php echo $this->form_encode_input($inconsistencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inconsistencia_line" id="hidden_field_data_inconsistencia" style="<?php echo $sStyleHidden_inconsistencia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inconsistencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inconsistencia_label"><span id="id_label_inconsistencia"><?php echo $this->nm_new_label['inconsistencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inconsistencia"]) &&  $this->nmgp_cmp_readonly["inconsistencia"] == "on") { 

 ?>
<input type="hidden" name="inconsistencia" value="<?php echo $this->form_encode_input($inconsistencia) . "\">" . $inconsistencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_inconsistencia" class="sc-ui-readonly-inconsistencia css_inconsistencia_line" style="<?php echo $sStyleReadLab_inconsistencia; ?>"><?php echo $this->form_encode_input($this->inconsistencia); ?></span><span id="id_read_off_inconsistencia" style="white-space: nowrap;<?php echo $sStyleReadInp_inconsistencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_inconsistencia_obj" style="" id="id_sc_field_inconsistencia" type=text name="inconsistencia" value="<?php echo $this->form_encode_input($inconsistencia) ?>"
 size=1 alt="{datatype: 'integer', maxLength: 1, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inconsistencia']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inconsistencia']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inconsistencia']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga__tmp_remisiones_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["grid_inconsistencias_remision"]) && $this->Ini->sc_lig_md5["grid_inconsistencias_remision"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutnmgp_parms_ret*scinF1,inconsistencia,id_incons*scoutnm_evt_ret_busca*scin*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@_tmp_remisiones_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scinmodal*scoutnmgp_outra_jan*scintrue*scoutnmgp_parms_ret*scinF1,inconsistencia,id_incons*scoutnm_evt_ret_busca*scin*scout" . $Sc_iframe_master;
   }
?>

<?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "scModalCapture('" . $this->Ini->link_grid_inconsistencias_remision_cons_psq . "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=_tmp_remisiones_mob&KeepThis=true&TB_iframe=true&height=600&width=1250&modal=true')", "scModalCapture('" . $this->Ini->link_grid_inconsistencias_remision_cons_psq . "?script_case_init=" . $this->Ini->sc_page . "&script_case_session=" . session_id() . "&nmgp_parms=" . $Md5_Lig . "&SC_lig_apl_orig=_tmp_remisiones_mob&KeepThis=true&TB_iframe=true&height=600&width=1250&modal=true')", "cap_inconsistencia", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inconsistencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inconsistencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_inconsistencia_dumb = ('' == $sStyleHidden_inconsistencia) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_inconsistencia_dumb" style="<?php echo $sStyleHidden_inconsistencia_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Valores finales <?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['retefuente']))
    {
        $this->nm_new_label['retefuente'] = "Retefuente";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente = $this->retefuente;
   $sStyleHidden_retefuente = '';
   if (isset($this->nmgp_cmp_hidden['retefuente']) && $this->nmgp_cmp_hidden['retefuente'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente']);
       $sStyleHidden_retefuente = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente = 'display: none;';
   $sStyleReadInp_retefuente = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente']) && $this->nmgp_cmp_readonly['retefuente'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente']);
       $sStyleReadLab_retefuente = '';
       $sStyleReadInp_retefuente = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente']) && $this->nmgp_cmp_hidden['retefuente'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_line" id="hidden_field_data_retefuente" style="<?php echo $sStyleHidden_retefuente; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_label"><span id="id_label_retefuente"><?php echo $this->nm_new_label['retefuente']; ?></span></span><br><input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente); ?>"><span id="id_ajax_label_retefuente"><?php echo nl2br($retefuente); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valorbruto']))
    {
        $this->nm_new_label['valorbruto'] = "Valor Bruto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valorbruto = $this->valorbruto;
   $sStyleHidden_valorbruto = '';
   if (isset($this->nmgp_cmp_hidden['valorbruto']) && $this->nmgp_cmp_hidden['valorbruto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valorbruto']);
       $sStyleHidden_valorbruto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valorbruto = 'display: none;';
   $sStyleReadInp_valorbruto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valorbruto']) && $this->nmgp_cmp_readonly['valorbruto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valorbruto']);
       $sStyleReadLab_valorbruto = '';
       $sStyleReadInp_valorbruto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valorbruto']) && $this->nmgp_cmp_hidden['valorbruto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valorbruto_line" id="hidden_field_data_valorbruto" style="<?php echo $sStyleHidden_valorbruto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valorbruto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valorbruto_label"><span id="id_label_valorbruto"><?php echo $this->nm_new_label['valorbruto']; ?></span></span><br><input type="hidden" name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto); ?>"><span id="id_ajax_label_valorbruto"><?php echo nl2br($valorbruto); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valorbruto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valorbruto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reteiva']))
    {
        $this->nm_new_label['reteiva'] = "Reteiva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteiva = $this->reteiva;
   $sStyleHidden_reteiva = '';
   if (isset($this->nmgp_cmp_hidden['reteiva']) && $this->nmgp_cmp_hidden['reteiva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteiva']);
       $sStyleHidden_reteiva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteiva = 'display: none;';
   $sStyleReadInp_reteiva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteiva']) && $this->nmgp_cmp_readonly['reteiva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteiva']);
       $sStyleReadLab_reteiva = '';
       $sStyleReadInp_reteiva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteiva']) && $this->nmgp_cmp_hidden['reteiva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteiva" value="<?php echo $this->form_encode_input($reteiva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteiva_line" id="hidden_field_data_reteiva" style="<?php echo $sStyleHidden_reteiva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteiva_label"><span id="id_label_reteiva"><?php echo $this->nm_new_label['reteiva']; ?></span></span><br><input type="hidden" name="reteiva" value="<?php echo $this->form_encode_input($reteiva); ?>"><span id="id_ajax_label_reteiva"><?php echo nl2br($reteiva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteiva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descuento']))
    {
        $this->nm_new_label['descuento'] = "Descuento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descuento = $this->descuento;
   $sStyleHidden_descuento = '';
   if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descuento']);
       $sStyleHidden_descuento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descuento = 'display: none;';
   $sStyleReadInp_descuento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descuento']) && $this->nmgp_cmp_readonly['descuento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descuento']);
       $sStyleReadLab_descuento = '';
       $sStyleReadInp_descuento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descuento']) && $this->nmgp_cmp_hidden['descuento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descuento_line" id="hidden_field_data_descuento" style="<?php echo $sStyleHidden_descuento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descuento_label"><span id="id_label_descuento"><?php echo $this->nm_new_label['descuento']; ?></span></span><br><input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento); ?>"><span id="id_ajax_label_descuento"><?php echo nl2br($descuento); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['reteica']))
    {
        $this->nm_new_label['reteica'] = "Reteica";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteica = $this->reteica;
   $sStyleHidden_reteica = '';
   if (isset($this->nmgp_cmp_hidden['reteica']) && $this->nmgp_cmp_hidden['reteica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteica']);
       $sStyleHidden_reteica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteica = 'display: none;';
   $sStyleReadInp_reteica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteica']) && $this->nmgp_cmp_readonly['reteica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteica']);
       $sStyleReadLab_reteica = '';
       $sStyleReadInp_reteica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteica']) && $this->nmgp_cmp_hidden['reteica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="reteica" value="<?php echo $this->form_encode_input($reteica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteica_line" id="hidden_field_data_reteica" style="<?php echo $sStyleHidden_reteica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteica_label"><span id="id_label_reteica"><?php echo $this->nm_new_label['reteica']; ?></span></span><br><input type="hidden" name="reteica" value="<?php echo $this->form_encode_input($reteica); ?>"><span id="id_ajax_label_reteica"><?php echo nl2br($reteica); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['base_calculo']))
    {
        $this->nm_new_label['base_calculo'] = "Base Calculo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_calculo = $this->base_calculo;
   $sStyleHidden_base_calculo = '';
   if (isset($this->nmgp_cmp_hidden['base_calculo']) && $this->nmgp_cmp_hidden['base_calculo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_calculo']);
       $sStyleHidden_base_calculo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_calculo = 'display: none;';
   $sStyleReadInp_base_calculo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_calculo']) && $this->nmgp_cmp_readonly['base_calculo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_calculo']);
       $sStyleReadLab_base_calculo = '';
       $sStyleReadInp_base_calculo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_calculo']) && $this->nmgp_cmp_hidden['base_calculo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_calculo_line" id="hidden_field_data_base_calculo" style="<?php echo $sStyleHidden_base_calculo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_calculo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_calculo_label"><span id="id_label_base_calculo"><?php echo $this->nm_new_label['base_calculo']; ?></span></span><br><input type="hidden" name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo); ?>"><span id="id_ajax_label_base_calculo"><?php echo nl2br($base_calculo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_calculo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_calculo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cant_items']))
    {
        $this->nm_new_label['cant_items'] = "Cant Items";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cant_items = $this->cant_items;
   $sStyleHidden_cant_items = '';
   if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cant_items']);
       $sStyleHidden_cant_items = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cant_items = 'display: none;';
   $sStyleReadInp_cant_items = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cant_items']) && $this->nmgp_cmp_readonly['cant_items'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cant_items']);
       $sStyleReadLab_cant_items = '';
       $sStyleReadInp_cant_items = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cant_items']) && $this->nmgp_cmp_hidden['cant_items'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cant_items_line" id="hidden_field_data_cant_items" style="<?php echo $sStyleHidden_cant_items; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_items_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_items_label"><span id="id_label_cant_items"><?php echo $this->nm_new_label['cant_items']; ?></span></span><br><input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items); ?>"><span id="id_ajax_label_cant_items"><?php echo nl2br($cant_items); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_items_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_items_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iva']))
    {
        $this->nm_new_label['iva'] = "Iva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva = $this->iva;
   $sStyleHidden_iva = '';
   if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva']);
       $sStyleHidden_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva = 'display: none;';
   $sStyleReadInp_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva']) && $this->nmgp_cmp_readonly['iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva']);
       $sStyleReadLab_iva = '';
       $sStyleReadInp_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva']) && $this->nmgp_cmp_hidden['iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label"><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br><input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva); ?>"><span id="id_ajax_label_iva"><?php echo nl2br($iva); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['relleno1']))
    {
        $this->nm_new_label['relleno1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $relleno1 = $this->relleno1;
   $sStyleHidden_relleno1 = '';
   if (isset($this->nmgp_cmp_hidden['relleno1']) && $this->nmgp_cmp_hidden['relleno1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['relleno1']);
       $sStyleHidden_relleno1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_relleno1 = 'display: none;';
   $sStyleReadInp_relleno1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['relleno1']) && $this->nmgp_cmp_readonly['relleno1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['relleno1']);
       $sStyleReadLab_relleno1 = '';
       $sStyleReadInp_relleno1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['relleno1']) && $this->nmgp_cmp_hidden['relleno1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="relleno1" value="<?php echo $this->form_encode_input($relleno1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_relleno1_line" id="hidden_field_data_relleno1" style="<?php echo $sStyleHidden_relleno1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_relleno1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_relleno1_label"><span id="id_label_relleno1"><?php echo $this->nm_new_label['relleno1']; ?></span></span><br><input type="hidden" name="relleno1" value="<?php echo $this->form_encode_input($relleno1); ?>"><span id="id_ajax_label_relleno1"><?php echo nl2br($relleno1); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_relleno1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_relleno1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dscto_condicionado']))
    {
        $this->nm_new_label['dscto_condicionado'] = "Otros Descuentos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_condicionado = $this->dscto_condicionado;
   $sStyleHidden_dscto_condicionado = '';
   if (isset($this->nmgp_cmp_hidden['dscto_condicionado']) && $this->nmgp_cmp_hidden['dscto_condicionado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto_condicionado']);
       $sStyleHidden_dscto_condicionado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto_condicionado = 'display: none;';
   $sStyleReadInp_dscto_condicionado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto_condicionado']) && $this->nmgp_cmp_readonly['dscto_condicionado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto_condicionado']);
       $sStyleReadLab_dscto_condicionado = '';
       $sStyleReadInp_dscto_condicionado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto_condicionado']) && $this->nmgp_cmp_hidden['dscto_condicionado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_condicionado_line" id="hidden_field_data_dscto_condicionado" style="<?php echo $sStyleHidden_dscto_condicionado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_condicionado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_condicionado_label"><span id="id_label_dscto_condicionado"><?php echo $this->nm_new_label['dscto_condicionado']; ?></span></span><br><input type="hidden" name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado); ?>"><span id="id_ajax_label_dscto_condicionado"><?php echo nl2br($dscto_condicionado); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_condicionado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_condicionado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['letras']))
    {
        $this->nm_new_label['letras'] = "Son:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $letras = $this->letras;
   $sStyleHidden_letras = '';
   if (isset($this->nmgp_cmp_hidden['letras']) && $this->nmgp_cmp_hidden['letras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['letras']);
       $sStyleHidden_letras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_letras = 'display: none;';
   $sStyleReadInp_letras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['letras']) && $this->nmgp_cmp_readonly['letras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['letras']);
       $sStyleReadLab_letras = '';
       $sStyleReadInp_letras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['letras']) && $this->nmgp_cmp_hidden['letras'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="letras" value="<?php echo $this->form_encode_input($letras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_letras_line" id="hidden_field_data_letras" style="<?php echo $sStyleHidden_letras; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_letras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_letras_label"><span id="id_label_letras"><?php echo $this->nm_new_label['letras']; ?></span></span><br><input type="hidden" name="letras" value="<?php echo $this->form_encode_input($letras); ?>"><span id="id_ajax_label_letras"><?php echo nl2br($letras); ?></span>

<?php
$letras_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($letras));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_letras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_letras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total']))
    {
        $this->nm_new_label['total'] = "Total";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total = $this->total;
   $sStyleHidden_total = '';
   if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total']);
       $sStyleHidden_total = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total = 'display: none;';
   $sStyleReadInp_total = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total']) && $this->nmgp_cmp_readonly['total'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total']);
       $sStyleReadLab_total = '';
       $sStyleReadInp_total = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total']) && $this->nmgp_cmp_hidden['total'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_line" id="hidden_field_data_total" style="<?php echo $sStyleHidden_total; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_label"><span id="id_label_total"><?php echo $this->nm_new_label['total']; ?></span></span><br><input type="hidden" name="total" value="<?php echo $this->form_encode_input($total); ?>"><span id="id_ajax_label_total"><?php echo nl2br($total); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_total_dumb = ('' == $sStyleHidden_total) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_total_dumb" style="<?php echo $sStyleHidden_total_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Productos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalleoc']))
    {
        $this->nm_new_label['detalleoc'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalleoc = $this->detalleoc;
   $sStyleHidden_detalleoc = '';
   if (isset($this->nmgp_cmp_hidden['detalleoc']) && $this->nmgp_cmp_hidden['detalleoc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalleoc']);
       $sStyleHidden_detalleoc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalleoc = 'display: none;';
   $sStyleReadInp_detalleoc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalleoc']) && $this->nmgp_cmp_readonly['detalleoc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalleoc']);
       $sStyleReadLab_detalleoc = '';
       $sStyleReadInp_detalleoc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalleoc']) && $this->nmgp_cmp_hidden['detalleoc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalleoc" value="<?php echo $this->form_encode_input($detalleoc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalleoc_line" id="hidden_field_data_detalleoc" style="<?php echo $sStyleHidden_detalleoc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalleoc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalleoc_label"><span id="id_label_detalleoc"><?php echo $this->nm_new_label['detalleoc']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalleoc'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalleoc'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalleoc'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_form_btn_nav'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_qtd_reg'] = '100';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinS*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['foreign_key']['idcausacion'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['where_filter'] = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['where_detal']  = "idcausacion = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['_tmp_remisiones_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? '_tmp_remisiones_mob_empty.htm' : $this->Ini->link_detalle_remisiones_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init'] ]['detalle_remisiones'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalleoc']) && 'nmsc_iframe_liga_detalle_remisiones_mob' != $this->Ini->sc_lig_target['C_@scinf_detalleoc'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalleoc'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['_tmp_remisiones_mob']['detalle_remisiones_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalleoc'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_detalle_remisiones_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_detalle_remisiones_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalleoc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalleoc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
