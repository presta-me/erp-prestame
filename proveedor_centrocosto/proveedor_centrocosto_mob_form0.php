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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Proveedores"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Proveedores"); } ?></TITLE>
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
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery/js/jquery-ui.js"></SCRIPT>
 <link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery/css/smoothness/jquery-ui.css" type="text/css" media="screen" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.iframe-transport.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fileupload.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/malsup-blockui/jquery.blockUI.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/jquery_plugin/thickbox/thickbox-compressed.js"></SCRIPT>
 <style type="text/css">
  #quicksearchph_t {
   position: relative;
  }
  #quicksearchph_t img {
   position: absolute;
   top: 0;
   right: 0;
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
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_pdf']))
 {
 ?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_form<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_tab<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/buttons/<?php echo $this->Ini->Str_btn_form . '/' . $this->Ini->Str_btn_form ?>.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_btngrp<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" media="screen" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>proveedor_centrocosto/proveedor_centrocosto_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("proveedor_centrocosto_mob_sajax_js.php");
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
     if (F_name == "primer_nombre")
     {
        $('input[name="primer_nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_nombre")
     {
        $('input[name="segundo_nombre"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_nombre"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_nombre"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "primer_apellido")
     {
        $('input[name="primer_apellido"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="primer_apellido"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="primer_apellido"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "segundo_apellido")
     {
        $('input[name="segundo_apellido"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="segundo_apellido"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="segundo_apellido"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('proveedor_centrocosto_mob_jquery.php');

?>

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
     $(".scBtnGrpClick").mouseup(function(){
          event.preventDefault();
          if($(this).find("a").prop('href') != '')
          {
              $(this).find("a").click();
          }
          else
          {
              eval($(this).find("a").prop('onclick'));
          }
  });
  scJQElementsAdd('');

  scJQGeneralAdd();

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  $("#hidden_bloco_2,#hidden_bloco_3,#hidden_bloco_7,#hidden_bloco_9").each(function() {
   $(this.rows[0]).bind("click", {block: this}, toggleBlock)
                  .mouseover(function() { $(this).css("cursor", "pointer"); })
                  .mouseout(function() { $(this).css("cursor", ""); });
  });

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
     scQuickSearchInit(false, '');
     if (document.getElementById('SC_fast_search_t')) {
         scQuickSearchKeyUp('t', null);
     }
     scQSInit = false;
   });
   function SC_btn_grp_text() {
      $(".scBtnGrpText").mouseover(function() { $(this).addClass("scBtnGrpTextOver"); }).mouseout(function() { $(this).removeClass("scBtnGrpTextOver"); });
   };
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchInit(bPosOnly, sPos) {
     if (!bPosOnly) {
       if (document.getElementById('SC_fast_search_t')) {
           if ('' == sPos || 't' == sPos) {
               scQuickSearchSize('SC_fast_search_t', 'SC_fast_search_close_t', 'SC_fast_search_submit_t', 'quicksearchph_t');
           }
       }
     }
   }
   function scQuickSearchSize(sIdInput, sIdClose, sIdSubmit, sPlaceHolder) {
     var oInput = $('#' + sIdInput),
         oClose = $('#' + sIdClose),
         oSubmit = $('#' + sIdSubmit),
         oPlace = $('#' + sPlaceHolder),
         iInputP = parseInt(oInput.css('padding-right')) || 0,
         iInputB = parseInt(oInput.css('border-right-width')) || 0,
         iInputW = oInput.outerWidth(),
         iPlaceW = oPlace.outerWidth(),
         oInputO = oInput.offset(),
         oPlaceO = oPlace.offset(),
         iNewRight;
     iNewRight = (iPlaceW - iInputW) - (oInputO.left - oPlaceO.left) + iInputB + 1;
     oInput.css({
       'height': Math.max(oInput.height(), 16) + 'px',
       'padding-right': iInputP + 16 + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px'
     });
     oClose.css({
       'right': iNewRight + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px',
       'cursor': 'pointer'
     });
     oSubmit.css({
       'right': iNewRight + <?php echo $this->Ini->Str_qs_image_padding ?> + 'px',
       'cursor': 'pointer'
     });
   }
   function scQuickSearchKeyUp(sPos, e) {
     if ('' != scQSInitVal && $('#SC_fast_search_' + sPos).val() == scQSInitVal && scQSInit) {
       $('#SC_fast_search_close_' + sPos).show();
       $('#SC_fast_search_submit_' + sPos).hide();
     }
     else {
       $('#SC_fast_search_close_' + sPos).hide();
       $('#SC_fast_search_submit_' + sPos).show();
     }
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
     }
   }
 if($(".sc-ui-block-control").length) {
  preloadBlock = new Image();
  preloadBlock.src = "<?php echo $this->Ini->path_icones; ?>/" + sc_blockExp;
 }

 var show_block = {
    "hidden_bloco_2": true,
    "hidden_bloco_3": true,
    "hidden_bloco_7": true,
    "hidden_bloco_9": false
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
    if ("hidden_bloco_9" == block_id) {
      scAjaxDetailHeight("form_otros_cotactos_proveedor", "300");
    }
    if ("hidden_bloco_10" == block_id) {
      scAjaxDetailHeight("form_sucursal_proveedor", "300");
    }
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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['proveedor_centrocosto']['error_buffer']) && '' != $_SESSION['scriptcase']['proveedor_centrocosto']['error_buffer'])
{
    echo $_SESSION['scriptcase']['proveedor_centrocosto']['error_buffer'];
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
 include_once("proveedor_centrocosto_mob_js0.php");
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
 </script>
<form  name="F1" method="post" 
               action="proveedor_centrocosto_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['insert_validation']; ?>">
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
<input type="hidden" name="idproveedores" value="<?php  echo $this->form_encode_input($this->idproveedores) ?>">
<input type="hidden" name="_sc_force_mobile" id="sc-id-mobile-control" value="" />
<?php
$_SESSION['scriptcase']['error_span_title']['proveedor_centrocosto_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['proveedor_centrocosto_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['maximized']))
  {
?>
<tr><td>
<TABLE width="100%" style="padding: 0px; border-spacing: 0px; border-width: 0px;" cellpadding="0" cellspacing="0">
<TR align="center">
 <TD colspan="3">
     <table  style="padding: 0px; border-spacing: 0px; border-width: 0px;" width="100%" cellpadding="0" cellspacing="0">
       <tr valign="middle">
         <td align="left" ><span class="scFormHeaderFont"> <?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - Proveedores"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - Proveedores"; } ?> </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="center" ><span class="scFormHeaderFont">  </span></td>
         <td style="font-size: 5px">&nbsp; &nbsp; </td>
         <td align="right" ><span class="scFormHeaderFont"> <span id="head_mark_razon_social_0"><?php echo $this->razon_social ?></span> &nbsp;&nbsp;</span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['fast_search'][2] : "";
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <input type="hidden" name="nmgp_cond_fast_search_t" value="qp">
          <script type="text/javascript">var scQSInitVal = "<?php echo $OPC_dat ?>";</script>
          <span id="quicksearchph_t">
           <input type="text" id="SC_fast_search_t" class="scFormToolbarInput" style="vertical-align: middle" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_close_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
           <img style="position: absolute; display: none; height: 16px; width: 16px" id="SC_fast_search_submit_t" src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
          </span>
<?php 
      }
        $sCondStyle = ($this->nmgp_botoes['new'] != 'off' || $this->nmgp_botoes['insert'] != 'off' || $this->nmgp_botoes['exit'] != 'off' || $this->nmgp_botoes['update'] != 'off' || $this->nmgp_botoes['delete'] != 'off' || $this->nmgp_botoes['copy'] != 'off') ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "group_group_2", "scBtnGrpShow('group_2_t')", "scBtnGrpShow('group_2_t')", "sc_btgp_btn_group_2_t", "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "" . $this->Ini->Nm_lang['lang_btns_options'] . "", "", "", "__sc_grp__");?>
 
<?php
        $NM_btn = true;
?>
<table style="border-collapse: collapse; border-width: 0; display: none; position: absolute; z-index: 1000" id="sc_btgp_div_group_2_t">
 <tr><td class="scBtnGrpBackground">
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['new'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_new_t">
<?php echo nmButtonOutput($this->arr_buttons, "bnovo", "nm_move ('novo');", "nm_move ('novo');", "sc_b_new_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_ins_t">
<?php echo nmButtonOutput($this->arr_buttons, "bincluir", "nm_atualiza ('incluir');", "nm_atualiza ('incluir');", "sc_b_ins_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!$this->Embutida_call || $this->sc_evento == "novo" || $this->sc_evento == "insert" || $this->sc_evento == "incluir")) {
        $sCondStyle = ($this->nmgp_botoes['insert'] == "on" && $this->nmgp_botoes['cancel'] == "on") && ($this->nm_flag_saida_novo != "S" || $this->nmgp_botoes['exit'] != "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_sai_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcancelar", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "" . $this->NM_cancel_insert_new . " document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_upd_t">
<?php echo nmButtonOutput($this->arr_buttons, "balterar", "nm_atualiza ('alterar');", "nm_atualiza ('alterar');", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-30", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['delete'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_del_t">
<?php echo nmButtonOutput($this->arr_buttons, "bexcluir", "nm_atualiza ('excluir');", "nm_atualiza ('excluir');", "sc_b_del_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-31", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
        $sCondStyle = '';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sys_separator">
 </td></tr><tr><td class="scBtnGrpBackground">
  </div>
 
<?php
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['copy'] == "on") ? '' : 'display: none;';
?>
         <div class="scBtnGrpText scBtnGrpClick"  style="<?php echo $sCondStyle; ?>" id="gbl_sc_b_clone_t">
<?php echo nmButtonOutput($this->arr_buttons, "bcopy", "nm_move ('clone');", "nm_move ('clone');", "sc_b_clone_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-33", "", "group_2_t");?>
  </div>
 
<?php
        $NM_btn = true;
    }
?>
 </td></tr>
</table>
<?php
    if ('' != $this->url_webhelp) {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "window.open('" . $this->url_webhelp. "', '', 'resizable, scrollbars'); ", "", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-34", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "document.F5.action='" . $nm_url_saida. "'; document.F5.submit();", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-35", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-36", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-37", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "document.F6.action='" . $nm_url_saida. "'; document.F6.submit(); return false;", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-38", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['empty_filter'] = true;
       }
  }
  else
  {
?>
<script type="text/javascript">
var pag_ativa = "proveedor_centrocosto_mob_form0";
</script>
<ul class="scTabLine">
<?php
    $this->tabCssClass = array(
        'proveedor_centrocosto_mob_form0' => array(
            'title' => "Datos Generales",
            'class' => $nmgp_num_form == "proveedor_centrocosto_mob_form0" ? "scTabActive" : "scTabInactive",
        ),
        'proveedor_centrocosto_mob_form1' => array(
            'title' => "Información Comercial",
            'class' => $nmgp_num_form == "proveedor_centrocosto_mob_form1" ? "scTabActive" : "scTabInactive",
        ),
        'proveedor_centrocosto_mob_form2' => array(
            'title' => "Contacto Principal",
            'class' => $nmgp_num_form == "proveedor_centrocosto_mob_form2" ? "scTabActive" : "scTabInactive",
        ),
        'proveedor_centrocosto_mob_form3' => array(
            'title' => "Sucursales / Contacto",
            'class' => $nmgp_num_form == "proveedor_centrocosto_mob_form3" ? "scTabActive" : "scTabInactive",
        ),
        'proveedor_centrocosto_mob_form4' => array(
            'title' => "Archivos Importantes",
            'class' => $nmgp_num_form == "proveedor_centrocosto_mob_form4" ? "scTabActive" : "scTabInactive",
        ),
    );
        if (!empty($this->Ini->nm_hidden_pages)) {
                foreach ($this->Ini->nm_hidden_pages as $pageName => $pageStatus) {
                        if ('Datos Generales' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['proveedor_centrocosto_mob_form0']['class'] = 'scTabInactive';
                        }
                        if ('Información Comercial' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['proveedor_centrocosto_mob_form1']['class'] = 'scTabInactive';
                        }
                        if ('Contacto Principal' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['proveedor_centrocosto_mob_form2']['class'] = 'scTabInactive';
                        }
                        if ('Sucursales / Contacto' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['proveedor_centrocosto_mob_form3']['class'] = 'scTabInactive';
                        }
                        if ('Archivos Importantes' == $pageName && 'off' == $pageStatus) {
                                $this->tabCssClass['proveedor_centrocosto_mob_form4']['class'] = 'scTabInactive';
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
    $css_celula = $this->tabCssClass["proveedor_centrocosto_mob_form0"]['class'];
?>
   <li id="id_proveedor_centrocosto_mob_form0" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('proveedor_centrocosto_mob_form0')">
     Datos Generales
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["proveedor_centrocosto_mob_form1"]['class'];
?>
   <li id="id_proveedor_centrocosto_mob_form1" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('proveedor_centrocosto_mob_form1')">
     Información Comercial
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["proveedor_centrocosto_mob_form2"]['class'];
?>
   <li id="id_proveedor_centrocosto_mob_form2" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('proveedor_centrocosto_mob_form2')">
     Contacto Principal
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["proveedor_centrocosto_mob_form3"]['class'];
?>
   <li id="id_proveedor_centrocosto_mob_form3" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('proveedor_centrocosto_mob_form3')">
     Sucursales / Contacto
    </a>
   </li>
<?php
    $css_celula = $this->tabCssClass["proveedor_centrocosto_mob_form4"]['class'];
?>
   <li id="id_proveedor_centrocosto_mob_form4" class="<?php echo $css_celula; ?> sc-form-page">
    <a href="javascript: sc_exib_ocult_pag ('proveedor_centrocosto_mob_form4')">
     Archivos Importantes
    </a>
   </li>
</ul>
<div style='clear:both'></div>
</td></tr> 
<tr><td style="padding: 0px">
<div id="proveedor_centrocosto_mob_form0" style='display: none; width: 1px; height: 0px; overflow: scroll'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['codigoproveedor']))
    {
        $this->nm_new_label['codigoproveedor'] = "Código";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codigoproveedor = $this->codigoproveedor;
   $sStyleHidden_codigoproveedor = '';
   if (isset($this->nmgp_cmp_hidden['codigoproveedor']) && $this->nmgp_cmp_hidden['codigoproveedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codigoproveedor']);
       $sStyleHidden_codigoproveedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codigoproveedor = 'display: none;';
   $sStyleReadInp_codigoproveedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['codigoproveedor']) && $this->nmgp_cmp_readonly['codigoproveedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codigoproveedor']);
       $sStyleReadLab_codigoproveedor = '';
       $sStyleReadInp_codigoproveedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codigoproveedor']) && $this->nmgp_cmp_hidden['codigoproveedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codigoproveedor" value="<?php echo $this->form_encode_input($codigoproveedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_codigoproveedor_line" id="hidden_field_data_codigoproveedor" style="<?php echo $sStyleHidden_codigoproveedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_codigoproveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_codigoproveedor_label"><span id="id_label_codigoproveedor"><?php echo $this->nm_new_label['codigoproveedor']; ?></span></span><br><input type="hidden" name="codigoproveedor" value="<?php echo $this->form_encode_input($codigoproveedor); ?>"><span id="id_ajax_label_codigoproveedor"><?php echo nl2br($codigoproveedor); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigoproveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigoproveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['estado']))
   {
       $this->nm_new_label['estado'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   $sStyleHidden_estado = '';
   if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['estado']);
       $sStyleHidden_estado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_estado = 'display: none;';
   $sStyleReadInp_estado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['estado']) && $this->nmgp_cmp_readonly['estado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['estado']);
       $sStyleReadLab_estado = '';
       $sStyleReadInp_estado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="estado" value="<?php echo $this->form_encode_input($this->estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->estado_1 = explode(";", trim($this->estado));
  } 
  else
  {
      if (empty($this->estado))
      {
          $this->estado_1= array(); 
      } 
      else
      {
          $this->estado_1= $this->estado; 
          $this->estado= ""; 
          foreach ($this->estado_1 as $cada_estado)
          {
             if (!empty($estado))
             {
                 $this->estado.= ";"; 
             } 
             $this->estado.= $cada_estado; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label"><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

$estado_look = "";
 if (in_array("1", $this->estado_1))  { $estado_look .= "Proveedor Activo<br />";} 
?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado_look . ""; ?>
<?php } else { ?>

<?php

$estado_look = "";
 if (in_array("1", $this->estado_1))  { $estado_look .= "Proveedor Activo<br />";} 
?>
<span id="id_read_on_estado" class="css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_encode_input($estado_look); ?></span><span id="id_read_off_estado" class="css_estado_line" style="<?php echo $sStyleReadInp_estado; ?>"><?php echo "<div id=\"idAjaxCheckbox_estado\" style=\"display: inline-block\" class=\"css_estado_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_estado_line"><?php $tempOptionId = "id-opt-estado" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-estado sc-ui-checkbox-estado sc-js-input" name="estado[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_estado'][] = '1'; ?>
<?php  if (in_array("1", $this->estado_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">Proveedor Activo</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_estado_dumb = ('' == $sStyleHidden_estado) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_estado_dumb" style="<?php echo $sStyleHidden_estado_dumb; ?>"></TD>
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
   if (!isset($this->nm_new_label['tipoidentificacion']))
   {
       $this->nm_new_label['tipoidentificacion'] = "Tipo Documento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipoidentificacion = $this->tipoidentificacion;
   $sStyleHidden_tipoidentificacion = '';
   if (isset($this->nmgp_cmp_hidden['tipoidentificacion']) && $this->nmgp_cmp_hidden['tipoidentificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipoidentificacion']);
       $sStyleHidden_tipoidentificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipoidentificacion = 'display: none;';
   $sStyleReadInp_tipoidentificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipoidentificacion']) && $this->nmgp_cmp_readonly['tipoidentificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipoidentificacion']);
       $sStyleReadLab_tipoidentificacion = '';
       $sStyleReadInp_tipoidentificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipoidentificacion']) && $this->nmgp_cmp_hidden['tipoidentificacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipoidentificacion" value="<?php echo $this->form_encode_input($this->tipoidentificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipoidentificacion_line" id="hidden_field_data_tipoidentificacion" style="<?php echo $sStyleHidden_tipoidentificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipoidentificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipoidentificacion_label"><span id="id_label_tipoidentificacion"><?php echo $this->nm_new_label['tipoidentificacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['tipoidentificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['tipoidentificacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipoidentificacion"]) &&  $this->nmgp_cmp_readonly["tipoidentificacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idtipo_identifica, nombre  FROM tipo_identifica  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'][] = $rs->fields[0];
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
   $tipoidentificacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipoidentificacion_1))
          {
              foreach ($this->tipoidentificacion_1 as $tmp_tipoidentificacion)
              {
                  if (trim($tmp_tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipoidentificacion" value="<?php echo $this->form_encode_input($tipoidentificacion) . "\">" . $tipoidentificacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipoidentificacion();
   $x = 0 ; 
   $tipoidentificacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipoidentificacion_1))
          {
              foreach ($this->tipoidentificacion_1 as $tmp_tipoidentificacion)
              {
                  if (trim($tmp_tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipoidentificacion) === trim($cadaselect[1])) { $tipoidentificacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipoidentificacion_look))
          {
              $tipoidentificacion_look = $this->tipoidentificacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipoidentificacion\" class=\"css_tipoidentificacion_line\" style=\"" .  $sStyleReadLab_tipoidentificacion . "\">" . $this->form_encode_input($tipoidentificacion_look) . "</span><span id=\"id_read_off_tipoidentificacion\" style=\"" . $sStyleReadInp_tipoidentificacion . "\">";
   echo " <span id=\"idAjaxSelect_tipoidentificacion\"><select class=\"sc-js-input scFormObjectOdd css_tipoidentificacion_obj\" style=\"\" id=\"id_sc_field_tipoidentificacion\" name=\"tipoidentificacion\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_tipoidentificacion'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipoidentificacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipoidentificacion)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipoidentificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipoidentificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['identificacion']))
    {
        $this->nm_new_label['identificacion'] = "Identificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificacion = $this->identificacion;
   $sStyleHidden_identificacion = '';
   if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificacion']);
       $sStyleHidden_identificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificacion = 'display: none;';
   $sStyleReadInp_identificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificacion']) && $this->nmgp_cmp_readonly['identificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificacion']);
       $sStyleReadLab_identificacion = '';
       $sStyleReadInp_identificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificacion']) && $this->nmgp_cmp_hidden['identificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificacion_line" id="hidden_field_data_identificacion" style="<?php echo $sStyleHidden_identificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificacion_label"><span id="id_label_identificacion"><?php echo $this->nm_new_label['identificacion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['identificacion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['identificacion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificacion"]) &&  $this->nmgp_cmp_readonly["identificacion"] == "on") { 

 ?>
<input type="hidden" name="identificacion" value="<?php echo $this->form_encode_input($identificacion) . "\">" . $identificacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificacion" class="sc-ui-readonly-identificacion css_identificacion_line" style="<?php echo $sStyleReadLab_identificacion; ?>"><?php echo $this->form_encode_input($this->identificacion); ?></span><span id="id_read_off_identificacion" style="white-space: nowrap;<?php echo $sStyleReadInp_identificacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificacion_obj" style="" id="id_sc_field_identificacion" type=text name="identificacion" value="<?php echo $this->form_encode_input($identificacion) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['digito_verifica']))
    {
        $this->nm_new_label['digito_verifica'] = "Dígito Verificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $digito_verifica = $this->digito_verifica;
   $sStyleHidden_digito_verifica = '';
   if (isset($this->nmgp_cmp_hidden['digito_verifica']) && $this->nmgp_cmp_hidden['digito_verifica'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['digito_verifica']);
       $sStyleHidden_digito_verifica = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_digito_verifica = 'display: none;';
   $sStyleReadInp_digito_verifica = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['digito_verifica']) && $this->nmgp_cmp_readonly['digito_verifica'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['digito_verifica']);
       $sStyleReadLab_digito_verifica = '';
       $sStyleReadInp_digito_verifica = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['digito_verifica']) && $this->nmgp_cmp_hidden['digito_verifica'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_digito_verifica_line" id="hidden_field_data_digito_verifica" style="<?php echo $sStyleHidden_digito_verifica; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_digito_verifica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_digito_verifica_label"><span id="id_label_digito_verifica"><?php echo $this->nm_new_label['digito_verifica']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['digito_verifica']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['digito_verifica'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["digito_verifica"]) &&  $this->nmgp_cmp_readonly["digito_verifica"] == "on") { 

 ?>
<input type="hidden" name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) . "\">" . $digito_verifica . ""; ?>
<?php } else { ?>
<span id="id_read_on_digito_verifica" class="sc-ui-readonly-digito_verifica css_digito_verifica_line" style="<?php echo $sStyleReadLab_digito_verifica; ?>"><?php echo $this->form_encode_input($this->digito_verifica); ?></span><span id="id_read_off_digito_verifica" style="white-space: nowrap;<?php echo $sStyleReadInp_digito_verifica; ?>">
 <input class="sc-js-input scFormObjectOdd css_digito_verifica_obj" style="" id="id_sc_field_digito_verifica" type=text name="digito_verifica" value="<?php echo $this->form_encode_input($digito_verifica) ?>"
 size=2 maxlength=5 alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_digito_verifica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_digito_verifica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_digito_verifica_dumb = ('' == $sStyleHidden_digito_verifica) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_digito_verifica_dumb" style="<?php echo $sStyleHidden_digito_verifica_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Persona Natural<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_nombre']))
    {
        $this->nm_new_label['primer_nombre'] = "Primer Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_nombre = $this->primer_nombre;
   $sStyleHidden_primer_nombre = '';
   if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_nombre']);
       $sStyleHidden_primer_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_nombre = 'display: none;';
   $sStyleReadInp_primer_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_nombre']) && $this->nmgp_cmp_readonly['primer_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_nombre']);
       $sStyleReadLab_primer_nombre = '';
       $sStyleReadInp_primer_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_nombre']) && $this->nmgp_cmp_hidden['primer_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_nombre_line" id="hidden_field_data_primer_nombre" style="<?php echo $sStyleHidden_primer_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_nombre_label"><span id="id_label_primer_nombre"><?php echo $this->nm_new_label['primer_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_nombre"]) &&  $this->nmgp_cmp_readonly["primer_nombre"] == "on") { 

 ?>
<input type="hidden" name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) . "\">" . $primer_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_nombre" class="sc-ui-readonly-primer_nombre css_primer_nombre_line" style="<?php echo $sStyleReadLab_primer_nombre; ?>"><?php echo $this->form_encode_input($this->primer_nombre); ?></span><span id="id_read_off_primer_nombre" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_nombre_obj" style="" id="id_sc_field_primer_nombre" type=text name="primer_nombre" value="<?php echo $this->form_encode_input($primer_nombre) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_nombre']))
    {
        $this->nm_new_label['segundo_nombre'] = "Segundo Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_nombre = $this->segundo_nombre;
   $sStyleHidden_segundo_nombre = '';
   if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_nombre']);
       $sStyleHidden_segundo_nombre = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_nombre = 'display: none;';
   $sStyleReadInp_segundo_nombre = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_nombre']) && $this->nmgp_cmp_readonly['segundo_nombre'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_nombre']);
       $sStyleReadLab_segundo_nombre = '';
       $sStyleReadInp_segundo_nombre = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_nombre']) && $this->nmgp_cmp_hidden['segundo_nombre'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_nombre_line" id="hidden_field_data_segundo_nombre" style="<?php echo $sStyleHidden_segundo_nombre; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_nombre_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_nombre_label"><span id="id_label_segundo_nombre"><?php echo $this->nm_new_label['segundo_nombre']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_nombre"]) &&  $this->nmgp_cmp_readonly["segundo_nombre"] == "on") { 

 ?>
<input type="hidden" name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) . "\">" . $segundo_nombre . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_nombre" class="sc-ui-readonly-segundo_nombre css_segundo_nombre_line" style="<?php echo $sStyleReadLab_segundo_nombre; ?>"><?php echo $this->form_encode_input($this->segundo_nombre); ?></span><span id="id_read_off_segundo_nombre" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_nombre; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_nombre_obj" style="" id="id_sc_field_segundo_nombre" type=text name="segundo_nombre" value="<?php echo $this->form_encode_input($segundo_nombre) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_nombre_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_nombre_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['primer_apellido']))
    {
        $this->nm_new_label['primer_apellido'] = "Primer Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $primer_apellido = $this->primer_apellido;
   $sStyleHidden_primer_apellido = '';
   if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['primer_apellido']);
       $sStyleHidden_primer_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_primer_apellido = 'display: none;';
   $sStyleReadInp_primer_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['primer_apellido']) && $this->nmgp_cmp_readonly['primer_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['primer_apellido']);
       $sStyleReadLab_primer_apellido = '';
       $sStyleReadInp_primer_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['primer_apellido']) && $this->nmgp_cmp_hidden['primer_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_primer_apellido_line" id="hidden_field_data_primer_apellido" style="<?php echo $sStyleHidden_primer_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_primer_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_primer_apellido_label"><span id="id_label_primer_apellido"><?php echo $this->nm_new_label['primer_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["primer_apellido"]) &&  $this->nmgp_cmp_readonly["primer_apellido"] == "on") { 

 ?>
<input type="hidden" name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) . "\">" . $primer_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_primer_apellido" class="sc-ui-readonly-primer_apellido css_primer_apellido_line" style="<?php echo $sStyleReadLab_primer_apellido; ?>"><?php echo $this->form_encode_input($this->primer_apellido); ?></span><span id="id_read_off_primer_apellido" style="white-space: nowrap;<?php echo $sStyleReadInp_primer_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_primer_apellido_obj" style="" id="id_sc_field_primer_apellido" type=text name="primer_apellido" value="<?php echo $this->form_encode_input($primer_apellido) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_primer_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_primer_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['segundo_apellido']))
    {
        $this->nm_new_label['segundo_apellido'] = "Segundo Apellido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $segundo_apellido = $this->segundo_apellido;
   $sStyleHidden_segundo_apellido = '';
   if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['segundo_apellido']);
       $sStyleHidden_segundo_apellido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_segundo_apellido = 'display: none;';
   $sStyleReadInp_segundo_apellido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['segundo_apellido']) && $this->nmgp_cmp_readonly['segundo_apellido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['segundo_apellido']);
       $sStyleReadLab_segundo_apellido = '';
       $sStyleReadInp_segundo_apellido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['segundo_apellido']) && $this->nmgp_cmp_hidden['segundo_apellido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_segundo_apellido_line" id="hidden_field_data_segundo_apellido" style="<?php echo $sStyleHidden_segundo_apellido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_segundo_apellido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_segundo_apellido_label"><span id="id_label_segundo_apellido"><?php echo $this->nm_new_label['segundo_apellido']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["segundo_apellido"]) &&  $this->nmgp_cmp_readonly["segundo_apellido"] == "on") { 

 ?>
<input type="hidden" name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) . "\">" . $segundo_apellido . ""; ?>
<?php } else { ?>
<span id="id_read_on_segundo_apellido" class="sc-ui-readonly-segundo_apellido css_segundo_apellido_line" style="<?php echo $sStyleReadLab_segundo_apellido; ?>"><?php echo $this->form_encode_input($this->segundo_apellido); ?></span><span id="id_read_off_segundo_apellido" style="white-space: nowrap;<?php echo $sStyleReadInp_segundo_apellido; ?>">
 <input class="sc-js-input scFormObjectOdd css_segundo_apellido_obj" style="" id="id_sc_field_segundo_apellido" type=text name="segundo_apellido" value="<?php echo $this->form_encode_input($segundo_apellido) ?>"
 size=45 maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_segundo_apellido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_segundo_apellido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_segundo_apellido_dumb = ('' == $sStyleHidden_segundo_apellido) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_segundo_apellido_dumb" style="<?php echo $sStyleHidden_segundo_apellido_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Persona Juridica<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['razon_social']))
    {
        $this->nm_new_label['razon_social'] = "Razón Social";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $razon_social = $this->razon_social;
   $sStyleHidden_razon_social = '';
   if (isset($this->nmgp_cmp_hidden['razon_social']) && $this->nmgp_cmp_hidden['razon_social'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['razon_social']);
       $sStyleHidden_razon_social = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_razon_social = 'display: none;';
   $sStyleReadInp_razon_social = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['razon_social']) && $this->nmgp_cmp_readonly['razon_social'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['razon_social']);
       $sStyleReadLab_razon_social = '';
       $sStyleReadInp_razon_social = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['razon_social']) && $this->nmgp_cmp_hidden['razon_social'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="razon_social" value="<?php echo $this->form_encode_input($razon_social) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_razon_social_line" id="hidden_field_data_razon_social" style="<?php echo $sStyleHidden_razon_social; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razon_social_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_razon_social_label"><span id="id_label_razon_social"><?php echo $this->nm_new_label['razon_social']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['razon_social']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['razon_social'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razon_social"]) &&  $this->nmgp_cmp_readonly["razon_social"] == "on") { 

 ?>
<input type="hidden" name="razon_social" value="<?php echo $this->form_encode_input($razon_social) . "\">" . $razon_social . ""; ?>
<?php } else { ?>
<span id="id_read_on_razon_social" class="sc-ui-readonly-razon_social css_razon_social_line" style="<?php echo $sStyleReadLab_razon_social; ?>"><?php echo $this->form_encode_input($this->razon_social); ?></span><span id="id_read_off_razon_social" style="white-space: nowrap;<?php echo $sStyleReadInp_razon_social; ?>">
 <input class="sc-js-input scFormObjectOdd css_razon_social_obj" style="" id="id_sc_field_razon_social" type=text name="razon_social" value="<?php echo $this->form_encode_input($razon_social) ?>"
 size=45 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razon_social_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razon_social_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nom_comercial']))
    {
        $this->nm_new_label['nom_comercial'] = "Nombre Comercial";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom_comercial = $this->nom_comercial;
   $sStyleHidden_nom_comercial = '';
   if (isset($this->nmgp_cmp_hidden['nom_comercial']) && $this->nmgp_cmp_hidden['nom_comercial'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom_comercial']);
       $sStyleHidden_nom_comercial = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom_comercial = 'display: none;';
   $sStyleReadInp_nom_comercial = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom_comercial']) && $this->nmgp_cmp_readonly['nom_comercial'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom_comercial']);
       $sStyleReadLab_nom_comercial = '';
       $sStyleReadInp_nom_comercial = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom_comercial']) && $this->nmgp_cmp_hidden['nom_comercial'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_comercial_line" id="hidden_field_data_nom_comercial" style="<?php echo $sStyleHidden_nom_comercial; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nom_comercial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nom_comercial_label"><span id="id_label_nom_comercial"><?php echo $this->nm_new_label['nom_comercial']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nom_comercial"]) &&  $this->nmgp_cmp_readonly["nom_comercial"] == "on") { 

 ?>
<input type="hidden" name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) . "\">" . $nom_comercial . ""; ?>
<?php } else { ?>
<span id="id_read_on_nom_comercial" class="sc-ui-readonly-nom_comercial css_nom_comercial_line" style="<?php echo $sStyleReadLab_nom_comercial; ?>"><?php echo $this->form_encode_input($this->nom_comercial); ?></span><span id="id_read_off_nom_comercial" style="white-space: nowrap;<?php echo $sStyleReadInp_nom_comercial; ?>">
 <input class="sc-js-input scFormObjectOdd css_nom_comercial_obj" style="" id="id_sc_field_nom_comercial" type=text name="nom_comercial" value="<?php echo $this->form_encode_input($nom_comercial) ?>"
 size=45 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nom_comercial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nom_comercial_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_direccion_line" id="hidden_field_data_direccion" style="<?php echo $sStyleHidden_direccion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_direccion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_direccion_label"><span id="id_label_direccion"><?php echo $this->nm_new_label['direccion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["direccion"]) &&  $this->nmgp_cmp_readonly["direccion"] == "on") { 

 ?>
<input type="hidden" name="direccion" value="<?php echo $this->form_encode_input($direccion) . "\">" . $direccion . ""; ?>
<?php } else { ?>
<span id="id_read_on_direccion" class="sc-ui-readonly-direccion css_direccion_line" style="<?php echo $sStyleReadLab_direccion; ?>"><?php echo $this->form_encode_input($this->direccion); ?></span><span id="id_read_off_direccion" style="white-space: nowrap;<?php echo $sStyleReadInp_direccion; ?>">
 <input class="sc-js-input scFormObjectOdd css_direccion_obj" style="" id="id_sc_field_direccion" type=text name="direccion" value="<?php echo $this->form_encode_input($direccion) ?>"
 size=45 maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_direccion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_direccion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pais']))
   {
       $this->nm_new_label['pais'] = "País";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pais = $this->pais;
   $sStyleHidden_pais = '';
   if (isset($this->nmgp_cmp_hidden['pais']) && $this->nmgp_cmp_hidden['pais'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pais']);
       $sStyleHidden_pais = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pais = 'display: none;';
   $sStyleReadInp_pais = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pais']) && $this->nmgp_cmp_readonly['pais'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pais']);
       $sStyleReadLab_pais = '';
       $sStyleReadInp_pais = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pais']) && $this->nmgp_cmp_hidden['pais'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pais" value="<?php echo $this->form_encode_input($this->pais) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pais_line" id="hidden_field_data_pais" style="<?php echo $sStyleHidden_pais; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pais_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pais_label"><span id="id_label_pais"><?php echo $this->nm_new_label['pais']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pais"]) &&  $this->nmgp_cmp_readonly["pais"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, name  FROM country  ORDER BY name";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'][] = $rs->fields[0];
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
   $pais_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->pais_1))
          {
              foreach ($this->pais_1 as $tmp_pais)
              {
                  if (trim($tmp_pais) === trim($cadaselect[1])) { $pais_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->pais) === trim($cadaselect[1])) { $pais_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="pais" value="<?php echo $this->form_encode_input($pais) . "\">" . $pais_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_pais();
   $x = 0 ; 
   $pais_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->pais_1))
          {
              foreach ($this->pais_1 as $tmp_pais)
              {
                  if (trim($tmp_pais) === trim($cadaselect[1])) { $pais_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->pais) === trim($cadaselect[1])) { $pais_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($pais_look))
          {
              $pais_look = $this->pais;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_pais\" class=\"css_pais_line\" style=\"" .  $sStyleReadLab_pais . "\">" . $this->form_encode_input($pais_look) . "</span><span id=\"id_read_off_pais\" style=\"" . $sStyleReadInp_pais . "\">";
   echo " <span id=\"idAjaxSelect_pais\"><select class=\"sc-js-input scFormObjectOdd css_pais_obj\" style=\"\" id=\"id_sc_field_pais\" name=\"pais\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_pais'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->pais) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->pais)) 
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
   if (isset($this->Ini->sc_lig_md5["pais"]) && $this->Ini->sc_lig_md5["pais"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_proveedor_centrocosto_mob_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@proveedor_centrocosto_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_proveedor_centrocosto_mob_lkpedt_refresh_pais*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_pais_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_pais_edit. "', '" . $Md5_Lig . "')", "fldedt_pais", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pais_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pais_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['departamento']))
   {
       $this->nm_new_label['departamento'] = "Departamento";
   }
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
<?php if (isset($this->nmgp_cmp_hidden['departamento']) && $this->nmgp_cmp_hidden['departamento'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="departamento" value="<?php echo $this->form_encode_input($this->departamento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_departamento_line" id="hidden_field_data_departamento" style="<?php echo $sStyleHidden_departamento; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_departamento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_departamento_label"><span id="id_label_departamento"><?php echo $this->nm_new_label['departamento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["departamento"]) &&  $this->nmgp_cmp_readonly["departamento"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array(); 
}
if ($this->pais != "")
{ 
   $this->nm_clear_val("pais");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento where idpais='$this->pais'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'][] = $rs->fields[0];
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
   $departamento_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_1))
          {
              foreach ($this->departamento_1 as $tmp_departamento)
              {
                  if (trim($tmp_departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="departamento" value="<?php echo $this->form_encode_input($departamento) . "\">" . $departamento_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_departamento();
   $x = 0 ; 
   $departamento_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->departamento_1))
          {
              foreach ($this->departamento_1 as $tmp_departamento)
              {
                  if (trim($tmp_departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->departamento) === trim($cadaselect[1])) { $departamento_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($departamento_look))
          {
              $departamento_look = $this->departamento;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_departamento\" class=\"css_departamento_line\" style=\"" .  $sStyleReadLab_departamento . "\">" . $this->form_encode_input($departamento_look) . "</span><span id=\"id_read_off_departamento\" style=\"" . $sStyleReadInp_departamento . "\">";
   echo " <span id=\"idAjaxSelect_departamento\"><select class=\"sc-js-input scFormObjectOdd css_departamento_obj\" style=\"\" id=\"id_sc_field_departamento\" name=\"departamento\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_departamento'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->departamento) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->departamento)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_departamento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_departamento_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['municipio']))
   {
       $this->nm_new_label['municipio'] = "Municipio";
   }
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
<?php if (isset($this->nmgp_cmp_hidden['municipio']) && $this->nmgp_cmp_hidden['municipio'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="municipio" value="<?php echo $this->form_encode_input($this->municipio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_municipio_line" id="hidden_field_data_municipio" style="<?php echo $sStyleHidden_municipio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_municipio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_municipio_label"><span id="id_label_municipio"><?php echo $this->nm_new_label['municipio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["municipio"]) &&  $this->nmgp_cmp_readonly["municipio"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array(); 
}
if ($this->departamento != "")
{ 
   $this->nm_clear_val("departamento");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio where iddepartamento='$this->departamento'  ORDER BY nombremunicipio";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'][] = $rs->fields[0];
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
   $municipio_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->municipio_1))
          {
              foreach ($this->municipio_1 as $tmp_municipio)
              {
                  if (trim($tmp_municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="municipio" value="<?php echo $this->form_encode_input($municipio) . "\">" . $municipio_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_municipio();
   $x = 0 ; 
   $municipio_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->municipio_1))
          {
              foreach ($this->municipio_1 as $tmp_municipio)
              {
                  if (trim($tmp_municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->municipio) === trim($cadaselect[1])) { $municipio_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($municipio_look))
          {
              $municipio_look = $this->municipio;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_municipio\" class=\"css_municipio_line\" style=\"" .  $sStyleReadLab_municipio . "\">" . $this->form_encode_input($municipio_look) . "</span><span id=\"id_read_off_municipio\" style=\"" . $sStyleReadInp_municipio . "\">";
   echo " <span id=\"idAjaxSelect_municipio\"><select class=\"sc-js-input scFormObjectOdd css_municipio_obj\" style=\"\" id=\"id_sc_field_municipio\" name=\"municipio\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_municipio'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->municipio) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->municipio)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_municipio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_municipio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['representante_legal']))
    {
        $this->nm_new_label['representante_legal'] = "Representante Legal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $representante_legal = $this->representante_legal;
   $sStyleHidden_representante_legal = '';
   if (isset($this->nmgp_cmp_hidden['representante_legal']) && $this->nmgp_cmp_hidden['representante_legal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['representante_legal']);
       $sStyleHidden_representante_legal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_representante_legal = 'display: none;';
   $sStyleReadInp_representante_legal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['representante_legal']) && $this->nmgp_cmp_readonly['representante_legal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['representante_legal']);
       $sStyleReadLab_representante_legal = '';
       $sStyleReadInp_representante_legal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['representante_legal']) && $this->nmgp_cmp_hidden['representante_legal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_representante_legal_line" id="hidden_field_data_representante_legal" style="<?php echo $sStyleHidden_representante_legal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_representante_legal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_representante_legal_label"><span id="id_label_representante_legal"><?php echo $this->nm_new_label['representante_legal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["representante_legal"]) &&  $this->nmgp_cmp_readonly["representante_legal"] == "on") { 

 ?>
<input type="hidden" name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) . "\">" . $representante_legal . ""; ?>
<?php } else { ?>
<span id="id_read_on_representante_legal" class="sc-ui-readonly-representante_legal css_representante_legal_line" style="<?php echo $sStyleReadLab_representante_legal; ?>"><?php echo $this->form_encode_input($this->representante_legal); ?></span><span id="id_read_off_representante_legal" style="white-space: nowrap;<?php echo $sStyleReadInp_representante_legal; ?>">
 <input class="sc-js-input scFormObjectOdd css_representante_legal_obj" style="" id="id_sc_field_representante_legal" type=text name="representante_legal" value="<?php echo $this->form_encode_input($representante_legal) ?>"
 size=45 maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_representante_legal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_representante_legal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['regimen']))
   {
       $this->nm_new_label['regimen'] = "Regimen Tributario";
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

    <TD class="scFormDataOdd css_regimen_line" id="hidden_field_data_regimen" style="<?php echo $sStyleHidden_regimen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_regimen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_regimen_label"><span id="id_label_regimen"><?php echo $this->nm_new_label['regimen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["regimen"]) &&  $this->nmgp_cmp_readonly["regimen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'][] = $rs->fields[0];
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
   echo "<span id=\"id_read_on_regimen\" class=\"css_regimen_line\" style=\"" .  $sStyleReadLab_regimen . "\">" . $this->form_encode_input($regimen_look) . "</span><span id=\"id_read_off_regimen\" style=\"" . $sStyleReadInp_regimen . "\">";
   echo " <span id=\"idAjaxSelect_regimen\"><select class=\"sc-js-input scFormObjectOdd css_regimen_obj\" style=\"\" id=\"id_sc_field_regimen\" name=\"regimen\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_regimen'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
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
          echo ">$cadaselect[0] </option>" ; 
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_regimen_dumb = ('' == $sStyleHidden_regimen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_regimen_dumb" style="<?php echo $sStyleHidden_regimen_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['actividad_ciiu']))
   {
       $this->nm_new_label['actividad_ciiu'] = "Actividad Económica CIIU";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actividad_ciiu = $this->actividad_ciiu;
   $sStyleHidden_actividad_ciiu = '';
   if (isset($this->nmgp_cmp_hidden['actividad_ciiu']) && $this->nmgp_cmp_hidden['actividad_ciiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actividad_ciiu']);
       $sStyleHidden_actividad_ciiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actividad_ciiu = 'display: none;';
   $sStyleReadInp_actividad_ciiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actividad_ciiu']) && $this->nmgp_cmp_readonly['actividad_ciiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actividad_ciiu']);
       $sStyleReadLab_actividad_ciiu = '';
       $sStyleReadInp_actividad_ciiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actividad_ciiu']) && $this->nmgp_cmp_hidden['actividad_ciiu'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="actividad_ciiu" value="<?php echo $this->form_encode_input($this->actividad_ciiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_actividad_ciiu_line" id="hidden_field_data_actividad_ciiu" style="<?php echo $sStyleHidden_actividad_ciiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actividad_ciiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actividad_ciiu_label"><span id="id_label_actividad_ciiu"><?php echo $this->nm_new_label['actividad_ciiu']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['actividad_ciiu']) || $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['php_cmp_required']['actividad_ciiu'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actividad_ciiu"]) &&  $this->nmgp_cmp_readonly["actividad_ciiu"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idactividad, codigo_ciiu FROM actividad_economica  ORDER BY codigo_ciiu";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'][] = $rs->fields[0];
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
   $actividad_ciiu_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->actividad_ciiu_1))
          {
              foreach ($this->actividad_ciiu_1 as $tmp_actividad_ciiu)
              {
                  if (trim($tmp_actividad_ciiu) === trim($cadaselect[1])) { $actividad_ciiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->actividad_ciiu) === trim($cadaselect[1])) { $actividad_ciiu_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="actividad_ciiu" value="<?php echo $this->form_encode_input($actividad_ciiu) . "\">" . $actividad_ciiu_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_actividad_ciiu();
   $x = 0 ; 
   $actividad_ciiu_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->actividad_ciiu_1))
          {
              foreach ($this->actividad_ciiu_1 as $tmp_actividad_ciiu)
              {
                  if (trim($tmp_actividad_ciiu) === trim($cadaselect[1])) { $actividad_ciiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->actividad_ciiu) === trim($cadaselect[1])) { $actividad_ciiu_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($actividad_ciiu_look))
          {
              $actividad_ciiu_look = $this->actividad_ciiu;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_actividad_ciiu\" class=\"css_actividad_ciiu_line\" style=\"" .  $sStyleReadLab_actividad_ciiu . "\">" . $this->form_encode_input($actividad_ciiu_look) . "</span><span id=\"id_read_off_actividad_ciiu\" style=\"" . $sStyleReadInp_actividad_ciiu . "\">";
   echo " <span id=\"idAjaxSelect_actividad_ciiu\"><select class=\"sc-js-input scFormObjectOdd css_actividad_ciiu_obj\" style=\"\" id=\"id_sc_field_actividad_ciiu\" name=\"actividad_ciiu\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto_mob']['Lookup_actividad_ciiu'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->actividad_ciiu) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->actividad_ciiu)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actividad_ciiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actividad_ciiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descrip']))
    {
        $this->nm_new_label['descrip'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descrip = $this->descrip;
   $sStyleHidden_descrip = '';
   if (isset($this->nmgp_cmp_hidden['descrip']) && $this->nmgp_cmp_hidden['descrip'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descrip']);
       $sStyleHidden_descrip = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descrip = 'display: none;';
   $sStyleReadInp_descrip = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descrip']) && $this->nmgp_cmp_readonly['descrip'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descrip']);
       $sStyleReadLab_descrip = '';
       $sStyleReadInp_descrip = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descrip']) && $this->nmgp_cmp_hidden['descrip'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descrip" value="<?php echo $this->form_encode_input($descrip) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descrip_line" id="hidden_field_data_descrip" style="<?php echo $sStyleHidden_descrip; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descrip_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descrip_label"><span id="id_label_descrip"><?php echo $this->nm_new_label['descrip']; ?></span></span><br><input type="hidden" name="descrip" value="<?php echo $this->form_encode_input($descrip); ?>"><span id="id_ajax_label_descrip"><?php echo nl2br($descrip); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descrip_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descrip_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
