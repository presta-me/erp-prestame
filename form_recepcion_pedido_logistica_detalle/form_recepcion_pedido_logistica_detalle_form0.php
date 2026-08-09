<?php
class form_recepcion_pedido_logistica_detalle_form extends form_recepcion_pedido_logistica_detalle_apl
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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " recepcion_pedido_logistica_detalle"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " recepcion_pedido_logistica_detalle"); } ?></TITLE>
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
if ($this->Embutida_form && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_modal'] && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_redir_atualiz']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_redir_atualiz'] == 'ok')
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
<link rel="stylesheet" href="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/css/select2.min.css" type="text/css" />
<script type="text/javascript" src="<?php echo $this->Ini->path_prod ?>/third/jquery_plugin/select2/js/select2.full.min.js"></script>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form_recepcion_pedido_logistica_detalle/form_recepcion_pedido_logistica_detalle_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form_recepcion_pedido_logistica_detalle_sajax_js.php");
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

 function nm_field_disabled(Fields, Opt, Seq, Opcao) {
  if (Opcao != null) {
      opcao = Opcao;
  }
  else {
      opcao = "<?php if ($GLOBALS["erro_incl"] == 1) {echo "novo";} else {echo $this->nmgp_opcao;} ?>";
  }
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
     ini = 1;
     xx = document.F1.sc_contr_vert.value;
     if (Seq != null) 
     {
         ini = parseInt(Seq);
         xx  = ini + 1;
     }
     if (F_name == "producto_id_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "producto_id_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "producto_id_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "unidad_id_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "unidad_id_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "unidad_id_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "requisicion_id_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "requisicion_id_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "requisicion_id_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "orden_compra_id_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "orden_compra_id_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "orden_compra_id_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
     if (F_name == "subcentro_")
     {
        for (ii=ini; ii < xx; ii++)
        {
            cmp_name = "subcentro_" + ii + "_autocomp";
            $('input[name=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('input[name=' + cmp_name + ']').addClass("scFormInputDisabledMult");
            }
            else {
                $('input[name=' + cmp_name + ']').removeClass("scFormInputDisabledMult");
            }
            cmp_name = "subcentro_" + ii + "_autocomp_cap";
            $('input[id=' + cmp_name + ']').prop("disabled", F_opc);
            if (F_opc == "disabled" || F_opc == true) {
                $('#' + cmp_name).hide();
            }
            else {
                $('#' + cmp_name).show();
            }
        }
     }
  }
 } // nm_field_disabled
 function nm_field_disabled_reset() {
  for (var i = 0; i < iAjaxNewLine; i++) {
    nm_field_disabled("producto_id_=enabled", "", i);
    nm_field_disabled("unidad_id_=enabled", "", i);
    nm_field_disabled("requisicion_id_=enabled", "", i);
    nm_field_disabled("orden_compra_id_=enabled", "", i);
    nm_field_disabled("subcentro_=enabled", "", i);
  }
 } // nm_field_disabled_reset
<?php

include_once('form_recepcion_pedido_logistica_detalle_jquery.php');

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

  $('#SC_fast_search_t').keyup(function(e) {
   scQuickSearchKeyUp('t', e);
  });

  addAutocomplete(this);

  sc_form_onload();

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
     if ($('#t').length>0) {
         scQuickSearchKeyUp('t', null);
     }
   });
   function scQuickSearchSubmit_t() {
     nm_move('fast_search', 't');
   }

   function scQuickSearchKeyUp(sPos, e) {
     if (null != e) {
       var keyPressed = e.charCode || e.keyCode || e.which;
       if (13 == keyPressed) {
         if ('t' == sPos) scQuickSearchSubmit_t();
       }
       else
       {
           $('#SC_fast_search_submit_'+sPos).show();
       }
     }
   }
   function nm_gp_submit_qsearch(pos)
   {
        nm_move('fast_search', pos);
   }
   function nm_gp_open_qsearch_div(pos)
   {
        if($('#SC_fast_search_dropdown_' + pos).hasClass('fa-caret-down'))
        {
            if(($('#quicksearchph_' + pos).offset().top+$('#id_qs_div_' + pos).height()+10) >= $(document).height())
            {
                $('#id_qs_div_' + pos).offset({top:($('#quicksearchph_' + pos).offset().top-($('#quicksearchph_' + pos).height()/2)-$('#id_qs_div_' + pos).height()-4)});
            }

            nm_gp_open_qsearch_div_store_temp(pos);
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-down').addClass('fa-caret-up');
        }
        else
        {
            $('#SC_fast_search_dropdown_' + pos).removeClass('fa-caret-up').addClass('fa-caret-down');
        }
        $('#id_qs_div_' + pos).toggle();
   }

   var tmp_qs_arr_fields = [], tmp_qs_arr_cond = "";
   function nm_gp_open_qsearch_div_store_temp(pos)
   {
        tmp_qs_arr_fields = [], tmp_qs_str_cond = "";

        if($('#fast_search_f0_' + pos).prop('type') == 'select-multiple')
        {
            tmp_qs_arr_fields = $('#fast_search_f0_' + pos).val();
        }
        else
        {
            tmp_qs_arr_fields.push($('#fast_search_f0_' + pos).val());
        }

        tmp_qs_str_cond = $('#cond_fast_search_f0_' + pos).val();
   }

   function nm_gp_cancel_qsearch_div_store_temp(pos)
   {
        $('#fast_search_f0_' + pos).val('');
        $("#fast_search_f0_" + pos + " option").prop('selected', false);
        for(it=0; it<tmp_qs_arr_fields.length; it++)
        {
            $("#fast_search_f0_" + pos + " option[value='"+ tmp_qs_arr_fields[it] +"']").prop('selected', true);
        }
        $("#fast_search_f0_" + pos).change();
        tmp_qs_arr_fields = [];

        $('#cond_fast_search_f0_' + pos).val(tmp_qs_str_cond);
        $('#cond_fast_search_f0_' + pos).change();
        tmp_qs_str_cond = "";

        nm_gp_open_qsearch_div(pos);
   } if($(".sc-ui-block-control").length) {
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

  var iSeq_requisicion_id_ = $(".sc-ui-autocomp-requisicion_id_", elem).attr("id").substr(21);

  $(".sc-ui-autocomp-requisicion_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "requisicion_id_" != sId ? sId.substr(15) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_recepcion_pedido_logistica_detalle_event_requisicion_id__onchange) { do_ajax_form_recepcion_pedido_logistica_detalle_event_requisicion_id__onchange(sRow); }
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
     url: "form_recepcion_pedido_logistica_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_requisicion_id_?@?requisicion_id_?#?" + scAjaxGetFieldText("requisicion_id_" + iSeq_requisicion_id_) + "",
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
    var sId = $(this).attr("id").substr(6), sRow = 'requisicion_id_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'requisicion_id_' != sId ? sId.substr(15) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_requisicion_id_", elem).on("focus", function() {
    $("#id_sc_field_requisicion_id_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_requisicion_id_").trigger("blur");
  });
  var iSeq_orden_compra_id_ = $(".sc-ui-autocomp-orden_compra_id_", elem).attr("id").substr(22);

  $(".sc-ui-autocomp-orden_compra_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "orden_compra_id_" != sId ? sId.substr(16) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_recepcion_pedido_logistica_detalle_event_orden_compra_id__onchange) { do_ajax_form_recepcion_pedido_logistica_detalle_event_orden_compra_id__onchange(sRow); }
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
     url: "form_recepcion_pedido_logistica_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_orden_compra_id_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'orden_compra_id_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'orden_compra_id_' != sId ? sId.substr(16) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_orden_compra_id_", elem).on("focus", function() {
    $("#id_sc_field_orden_compra_id_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_orden_compra_id_").trigger("blur");
  });
  var iSeq_producto_id_ = $(".sc-ui-autocomp-producto_id_", elem).attr("id").substr(18);

  $(".sc-ui-autocomp-producto_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "producto_id_" != sId ? sId.substr(12) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_recepcion_pedido_logistica_detalle_event_producto_id__onchange) { do_ajax_form_recepcion_pedido_logistica_detalle_event_producto_id__onchange(sRow); }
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
     url: "form_recepcion_pedido_logistica_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_producto_id_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'producto_id_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'producto_id_' != sId ? sId.substr(12) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_producto_id_", elem).on("focus", function() {
    $("#id_sc_field_producto_id_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_producto_id_").trigger("blur");
  });
  var iSeq_unidad_id_ = $(".sc-ui-autocomp-unidad_id_", elem).attr("id").substr(16);

  $(".sc-ui-autocomp-unidad_id_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "unidad_id_" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_recepcion_pedido_logistica_detalle_event_unidad_id__onchange) { do_ajax_form_recepcion_pedido_logistica_detalle_event_unidad_id__onchange(sRow); }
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
     url: "form_recepcion_pedido_logistica_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_unidad_id_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'unidad_id_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'unidad_id_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_unidad_id_", elem).on("focus", function() {
    $("#id_sc_field_unidad_id_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_unidad_id_").trigger("blur");
  });
  var iSeq_subcentro_ = $(".sc-ui-autocomp-subcentro_", elem).attr("id").substr(16);

  $(".sc-ui-autocomp-subcentro_", elem).on("focus", function() {
   var sId = $(this).attr("id").substr(6);
   scEventControl_data[sId]["autocomp"] = true;
  }).on("blur", function() {
   var sId = $(this).attr("id").substr(6), sRow = "subcentro_" != sId ? sId.substr(10) : "";
   if ("" == $(this).val()) {
    var hasChanged = "" != $("#id_sc_field_" + sId).val();
    $("#id_sc_field_" + sId).val("");
    if (hasChanged) {
     if ('function' == typeof do_ajax_form_recepcion_pedido_logistica_detalle_event_subcentro__onchange) { do_ajax_form_recepcion_pedido_logistica_detalle_event_subcentro__onchange(sRow); }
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
     url: "form_recepcion_pedido_logistica_detalle.php",
     dataType: "json",
     data: {
      term: request.term,
      nmgp_opcao: "ajax_autocomp",
      nmgp_parms: "NM_ajax_opcao?#?autocomp_subcentro_",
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
    var sId = $(this).attr("id").substr(6), sRow = 'subcentro_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    event.preventDefault();
   },
   select: function (event, ui) {
    var sId = $(this).attr("id").substr(6), sRow = 'subcentro_' != sId ? sId.substr(10) : '';
    $("#id_sc_field_" + sId).val(ui.item.value);
    $(this).val(ui.item.label);
    nm_check_insert(sRow);
    event.preventDefault();
    $("#id_sc_field_" + sId).trigger("focus");
   }
  });
  $("#id_ac_subcentro_", elem).on("focus", function() {
    $("#id_sc_field_subcentro_").trigger("focus");
  }).on("blur", function() {
    $("#id_sc_field_subcentro_").trigger("blur");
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
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['recarga'];
}
if ('novo' == $opcao_botoes && $this->Embutida_form)
{
    $opcao_botoes = 'inicio';
}
    $remove_margin = isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['remove_margin']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['remove_margin'] ? 'margin: 0; ' : '';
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
 include_once("form_recepcion_pedido_logistica_detalle_js0.php");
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
$_SESSION['scriptcase']['error_span_title']['form_recepcion_pedido_logistica_detalle'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form_recepcion_pedido_logistica_detalle'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
  if (!$this->Embutida_call && (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['mostra_cab']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['mostra_cab'] != "N") && (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard'] || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['compact_mode'] || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['maximized']))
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
        	<td id="lin1_col1" class="scFormHeaderFont"><span><?php if ($this->nmgp_opcao == "novo") { echo "" . $this->Ini->Nm_lang['lang_othr_frmi_title'] . " recepcion_pedido_logistica_detalle"; } else { echo "" . $this->Ini->Nm_lang['lang_othr_frmu_title'] . " recepcion_pedido_logistica_detalle"; } ?></span></td>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($this->nmgp_botoes['qsearch'] == "on" && $opcao_botoes != "novo")
      {
          $OPC_cmp = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'][0] : "";
          $OPC_arg = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'][1] : "";
          $OPC_dat = (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'])) ? $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['fast_search'][2] : "";
          $stateSearchIconClose  = 'none';
          $stateSearchIconSearch = '';
          if(!empty($OPC_dat))
          {
              $stateSearchIconClose  = '';
              $stateSearchIconSearch = 'none';
          }
?> 
           <script type="text/javascript">var change_fast_t = "";</script>
          <input id='fast_search_f0_t' type="hidden" name="nmgp_fast_search_t" value="SC_all_Cmp">
          <select id='cond_fast_search_f0_t' class="scFormToolbarInput" style="vertical-align: middle;display:none;" name="nmgp_cond_fast_search_t" onChange="change_fast_t = 'CH';">
<?php 
          $OPC_sel = ("qp" == $OPC_arg) ? " selected" : "";
           echo "           <option value='qp'" . $OPC_sel . ">" . $this->Ini->Nm_lang['lang_srch_like'] . "</option>";
?> 
          </select>
          <span id="quicksearchph_t" class="scFormToolbarInput" style='display: inline-block; vertical-align: inherit'>
              <span>
                  <input type="text" id="SC_fast_search_t" class="scFormToolbarInputText" style="border-width: 0px;;" name="nmgp_arg_fast_search_t" value="<?php echo $this->form_encode_input($OPC_dat) ?>" size="10" onChange="change_fast_t = 'CH';" alt="{maxLength: 255}" placeholder="<?php echo $this->Ini->Nm_lang['lang_othr_qk_watermark'] ?>">&nbsp;
                  <img style="display: <?php echo $stateSearchIconSearch ?>; "  id="SC_fast_search_submit_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_search; ?>" onclick="scQuickSearchSubmit_t();">
                  <img style="display: <?php echo $stateSearchIconClose ?>; " id="SC_fast_search_close_t" class='css_toolbar_obj_qs_search_img' src="<?php echo $this->Ini->path_botoes ?>/<?php echo $this->Ini->Img_qs_clean; ?>" onclick="document.getElementById('SC_fast_search_t').value = '__Clear_Fast__'; nm_move('fast_search', 't');">
              </span>
          </span>  </div>
  <?php
      }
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
    if (($opcao_botoes == "novo") && (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && ($nm_apl_dependente != 1 || $this->nm_Start_new) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = (($this->nm_flag_saida_novo == "S" || ($this->nm_Start_new && !$this->aba_iframe)) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes == "novo") && (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "R") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']))) {
        $sCondStyle = ($this->nm_flag_saida_novo == "S" && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if (($opcao_botoes != "novo") && (!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['empty_filter'] = true;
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
   if (!isset($this->nmgp_cmp_hidden['pedido_logistica_id_']))
   {
       $this->nmgp_cmp_hidden['pedido_logistica_id_'] = 'off';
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
   <?php if ((!isset($this->nmgp_cmp_hidden['id_']) || $this->nmgp_cmp_hidden['id_'] == 'on') && ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir"))) { 
      if (!isset($this->nm_new_label['id_'])) {
          $this->nm_new_label['id_'] = "Id"; } ?>

    <TD class="scFormLabelOddMult css_id__label" id="hidden_field_label_id_" style="white-space:nowrap;<?php echo $sStyleHidden_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "id")
      {
          $orderColName = "id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['producto_id_']) && $this->nmgp_cmp_hidden['producto_id_'] == 'off') { $sStyleHidden_producto_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['producto_id_']) || $this->nmgp_cmp_hidden['producto_id_'] == 'on') {
      if (!isset($this->nm_new_label['producto_id_'])) {
          $this->nm_new_label['producto_id_'] = "Producto "; } ?>

    <TD class="scFormLabelOddMult css_producto_id__label" id="hidden_field_label_producto_id_" style="white-space:nowrap;<?php echo $sStyleHidden_producto_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['producto_id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "producto_id")
      {
          $orderColName = "producto_id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-producto_id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'producto_id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['unidad_id_']) && $this->nmgp_cmp_hidden['unidad_id_'] == 'off') { $sStyleHidden_unidad_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['unidad_id_']) || $this->nmgp_cmp_hidden['unidad_id_'] == 'on') {
      if (!isset($this->nm_new_label['unidad_id_'])) {
          $this->nm_new_label['unidad_id_'] = "Und"; } ?>

    <TD class="scFormLabelOddMult css_unidad_id__label" id="hidden_field_label_unidad_id_" style="white-space:nowrap;<?php echo $sStyleHidden_unidad_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['unidad_id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "unidad_id")
      {
          $orderColName = "unidad_id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-unidad_id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'unidad_id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sStyleHidden_cantidad_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_']) || $this->nmgp_cmp_hidden['cantidad_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_'])) {
          $this->nm_new_label['cantidad_'] = "Cant. Recibida"; } ?>

    <TD class="scFormLabelOddMult css_cantidad__label" id="hidden_field_label_cantidad_" style="white-space:nowrap;<?php echo $sStyleHidden_cantidad_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cantidad_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "cantidad")
      {
          $orderColName = "cantidad";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cantidad\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cantidad')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['recibida_proveedor_']) && $this->nmgp_cmp_hidden['recibida_proveedor_'] == 'off') { $sStyleHidden_recibida_proveedor_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['recibida_proveedor_']) || $this->nmgp_cmp_hidden['recibida_proveedor_'] == 'on') {
      if (!isset($this->nm_new_label['recibida_proveedor_'])) {
          $this->nm_new_label['recibida_proveedor_'] = "Rec. Proveedor"; } ?>

    <TD class="scFormLabelOddMult css_recibida_proveedor__label" id="hidden_field_label_recibida_proveedor_" style="white-space:nowrap;<?php echo $sStyleHidden_recibida_proveedor_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['recibida_proveedor_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "recibida_proveedor")
      {
          $orderColName = "recibida_proveedor";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-recibida_proveedor\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'recibida_proveedor')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_requerida_']) && $this->nmgp_cmp_hidden['cantidad_requerida_'] == 'off') { $sStyleHidden_cantidad_requerida_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['cantidad_requerida_']) || $this->nmgp_cmp_hidden['cantidad_requerida_'] == 'on') {
      if (!isset($this->nm_new_label['cantidad_requerida_'])) {
          $this->nm_new_label['cantidad_requerida_'] = "Cant. Requerida"; } ?>

    <TD class="scFormLabelOddMult css_cantidad_requerida__label" id="hidden_field_label_cantidad_requerida_" style="white-space:nowrap;<?php echo $sStyleHidden_cantidad_requerida_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['cantidad_requerida_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "cantidad_requerida")
      {
          $orderColName = "cantidad_requerida";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-cantidad_requerida\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'cantidad_requerida')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 <span class="scFormRequiredOddMult">*</span> </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['requisicion_id_']) && $this->nmgp_cmp_hidden['requisicion_id_'] == 'off') { $sStyleHidden_requisicion_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['requisicion_id_']) || $this->nmgp_cmp_hidden['requisicion_id_'] == 'on') {
      if (!isset($this->nm_new_label['requisicion_id_'])) {
          $this->nm_new_label['requisicion_id_'] = "Requisicion "; } ?>

    <TD class="scFormLabelOddMult css_requisicion_id__label" id="hidden_field_label_requisicion_id_" style="white-space:nowrap;<?php echo $sStyleHidden_requisicion_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['requisicion_id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "requisicion_id")
      {
          $orderColName = "requisicion_id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-requisicion_id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'requisicion_id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['orden_compra_id_']) && $this->nmgp_cmp_hidden['orden_compra_id_'] == 'off') { $sStyleHidden_orden_compra_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['orden_compra_id_']) || $this->nmgp_cmp_hidden['orden_compra_id_'] == 'on') {
      if (!isset($this->nm_new_label['orden_compra_id_'])) {
          $this->nm_new_label['orden_compra_id_'] = "Orden Compra "; } ?>

    <TD class="scFormLabelOddMult css_orden_compra_id__label" id="hidden_field_label_orden_compra_id_" style="white-space:nowrap;<?php echo $sStyleHidden_orden_compra_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['orden_compra_id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "orden_compra_id")
      {
          $orderColName = "orden_compra_id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-orden_compra_id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'orden_compra_id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sStyleHidden_subcentro_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['subcentro_']) || $this->nmgp_cmp_hidden['subcentro_'] == 'on') {
      if (!isset($this->nm_new_label['subcentro_'])) {
          $this->nm_new_label['subcentro_'] = "Subcentro"; } ?>

    <TD class="scFormLabelOddMult css_subcentro__label" id="hidden_field_label_subcentro_" style="white-space:nowrap;<?php echo $sStyleHidden_subcentro_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['subcentro_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "subcentro")
      {
          $orderColName = "subcentro";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-subcentro\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'subcentro')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
   <?php } ?>

   <?php if (isset($this->nmgp_cmp_hidden['pedido_logistica_id_']) && $this->nmgp_cmp_hidden['pedido_logistica_id_'] == 'off') { $sStyleHidden_pedido_logistica_id_ = 'display: none'; }
      if (1 || !isset($this->nmgp_cmp_hidden['pedido_logistica_id_']) || $this->nmgp_cmp_hidden['pedido_logistica_id_'] == 'on') {
      if (!isset($this->nm_new_label['pedido_logistica_id_'])) {
          $this->nm_new_label['pedido_logistica_id_'] = "Pedido Logistica Id"; } ?>

    <TD class="scFormLabelOddMult css_pedido_logistica_id__label" id="hidden_field_label_pedido_logistica_id_" style="white-space:nowrap;<?php echo $sStyleHidden_pedido_logistica_id_; ?>" >       
<?php
      $SC_Label = "" . $this->nm_new_label['pedido_logistica_id_']  . "";
      $nome_img = $this->Ini->Label_sort;
      if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_cmp'] == "pedido_logistica_id")
      {
          $orderColName = "pedido_logistica_id";
          if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['ordem_ord'] == " desc")
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_desc;
          }
          else
          {
              $orderColOrient = $nome_img = $this->Ini->Label_sort_asc;
          }
      }
      if (empty($this->Ini->Label_sort_pos))
      {
          $this->Ini->Label_sort_pos = "right_field";
      }
      $prep_link_img = (empty($nome_img) || $this->Ini->Export_img_zip) ? '' : "<IMG SRC=\"" . $this->Ini->path_img_global . "/" . $nome_img . "\" BORDER=\"0\" class=\"sc-ui-img-order-column\" id=\"sc-id-img-order-pedido_logistica_id\" />";
      $link_a = "<a href=\"javascript:nm_move('ordem', 'pedido_logistica_id')\" class=\"scFormLabelLink scFormLabelLinkOddMult\"";
      $Css_compl_sort = " style=\"display: flex; flex-direction: row; flex-wrap: nowrap; align-items: center;justify-content:inherit;\"";
      if (empty($nome_img))
      {
          $link_img = nl2br($SC_Label);
          $Css_compl_sort = "";
      }
      elseif ($this->Ini->Label_sort_pos == "right_field")
      {
          $link_img = "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_field")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      elseif ($this->Ini->Label_sort_pos == "right_cell")
      {
          $link_img = "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>" . $prep_link_img;
      }
      elseif ($this->Ini->Label_sort_pos == "left_cell")
      {
          $link_img = $prep_link_img . "<span style='display: inline-block; flex-grow: 1; white-space: normal; word-break: normal;'>" . nl2br($SC_Label) . "</span>";
      }
      echo $link_a . $Css_compl_sort . ">" . $link_img . "</a>";
?>
 </TD>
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
   $sc_hidden_no = 1; $sc_hidden_yes = 0;
   if ($Line_Add) 
   { 
       ob_start();
       $iStart = sizeof($this->form_vert_form_recepcion_pedido_logistica_detalle);
       $guarda_nmgp_opcao = $this->nmgp_opcao;
       $guarda_form_vert_form_recepcion_pedido_logistica_detalle = $this->form_vert_form_recepcion_pedido_logistica_detalle;
       $this->nmgp_opcao = 'novo';
   } 
   if ($this->Embutida_form && empty($this->form_vert_form_recepcion_pedido_logistica_detalle))
   {
       $sc_seq_vert = 0;
   }
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_']))
           {
               $this->nmgp_cmp_readonly['id_'] = 'on';
           }
   foreach ($this->form_vert_form_recepcion_pedido_logistica_detalle as $sc_seq_vert => $sc_lixo)
   {
       $this->loadRecordState($sc_seq_vert);
       $this->centro_costo_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['centro_costo_'];
       $this->recibida_bodega_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['recibida_bodega_'];
       $this->proveedor_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['proveedor_id_'];
       $this->obs_envio_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['obs_envio_'];
       $this->obs_bodega_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['obs_bodega_'];
       $this->observacion_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['observacion_'];
       if (isset($this->Embutida_ronly) && $this->Embutida_ronly && !$Line_Add)
       {
           $this->nmgp_cmp_readonly['id_'] = true;
           $this->nmgp_cmp_readonly['producto_id_'] = true;
           $this->nmgp_cmp_readonly['unidad_id_'] = true;
           $this->nmgp_cmp_readonly['cantidad_'] = true;
           $this->nmgp_cmp_readonly['recibida_proveedor_'] = true;
           $this->nmgp_cmp_readonly['cantidad_requerida_'] = true;
           $this->nmgp_cmp_readonly['requisicion_id_'] = true;
           $this->nmgp_cmp_readonly['orden_compra_id_'] = true;
           $this->nmgp_cmp_readonly['subcentro_'] = true;
           $this->nmgp_cmp_readonly['pedido_logistica_id_'] = true;
       }
       elseif ($Line_Add)
       {
           if (!isset($this->nmgp_cmp_readonly['id_']) || $this->nmgp_cmp_readonly['id_'] != "on") {$this->nmgp_cmp_readonly['id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['producto_id_']) || $this->nmgp_cmp_readonly['producto_id_'] != "on") {$this->nmgp_cmp_readonly['producto_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['unidad_id_']) || $this->nmgp_cmp_readonly['unidad_id_'] != "on") {$this->nmgp_cmp_readonly['unidad_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_']) || $this->nmgp_cmp_readonly['cantidad_'] != "on") {$this->nmgp_cmp_readonly['cantidad_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['recibida_proveedor_']) || $this->nmgp_cmp_readonly['recibida_proveedor_'] != "on") {$this->nmgp_cmp_readonly['recibida_proveedor_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['cantidad_requerida_']) || $this->nmgp_cmp_readonly['cantidad_requerida_'] != "on") {$this->nmgp_cmp_readonly['cantidad_requerida_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['requisicion_id_']) || $this->nmgp_cmp_readonly['requisicion_id_'] != "on") {$this->nmgp_cmp_readonly['requisicion_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['orden_compra_id_']) || $this->nmgp_cmp_readonly['orden_compra_id_'] != "on") {$this->nmgp_cmp_readonly['orden_compra_id_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['subcentro_']) || $this->nmgp_cmp_readonly['subcentro_'] != "on") {$this->nmgp_cmp_readonly['subcentro_'] = false;}
           if (!isset($this->nmgp_cmp_readonly['pedido_logistica_id_']) || $this->nmgp_cmp_readonly['pedido_logistica_id_'] != "on") {$this->nmgp_cmp_readonly['pedido_logistica_id_'] = false;}
       }
            if (isset($this->form_vert_form_preenchimento[$sc_seq_vert])) {
              foreach ($this->form_vert_form_preenchimento[$sc_seq_vert] as $sCmpNome => $mCmpVal)
              {
                  eval("\$this->" . $sCmpNome . " = \$mCmpVal;");
              }
            }
        $this->id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['id_']; 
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
       $this->producto_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['producto_id_']; 
       $producto_id_ = $this->producto_id_; 
       $sStyleHidden_producto_id_ = '';
       if (isset($sCheckRead_producto_id_))
       {
           unset($sCheckRead_producto_id_);
       }
       if (isset($this->nmgp_cmp_readonly['producto_id_']))
       {
           $sCheckRead_producto_id_ = $this->nmgp_cmp_readonly['producto_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['producto_id_']) && $this->nmgp_cmp_hidden['producto_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['producto_id_']);
           $sStyleHidden_producto_id_ = 'display: none;';
       }
       $bTestReadOnly_producto_id_ = true;
       $sStyleReadLab_producto_id_ = 'display: none;';
       $sStyleReadInp_producto_id_ = '';
       if (isset($this->nmgp_cmp_readonly['producto_id_']) && $this->nmgp_cmp_readonly['producto_id_'] == 'on')
       {
           $bTestReadOnly_producto_id_ = false;
           unset($this->nmgp_cmp_readonly['producto_id_']);
           $sStyleReadLab_producto_id_ = '';
           $sStyleReadInp_producto_id_ = 'display: none;';
       }
       $this->unidad_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['unidad_id_']; 
       $unidad_id_ = $this->unidad_id_; 
       $sStyleHidden_unidad_id_ = '';
       if (isset($sCheckRead_unidad_id_))
       {
           unset($sCheckRead_unidad_id_);
       }
       if (isset($this->nmgp_cmp_readonly['unidad_id_']))
       {
           $sCheckRead_unidad_id_ = $this->nmgp_cmp_readonly['unidad_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['unidad_id_']) && $this->nmgp_cmp_hidden['unidad_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['unidad_id_']);
           $sStyleHidden_unidad_id_ = 'display: none;';
       }
       $bTestReadOnly_unidad_id_ = true;
       $sStyleReadLab_unidad_id_ = 'display: none;';
       $sStyleReadInp_unidad_id_ = '';
       if (isset($this->nmgp_cmp_readonly['unidad_id_']) && $this->nmgp_cmp_readonly['unidad_id_'] == 'on')
       {
           $bTestReadOnly_unidad_id_ = false;
           unset($this->nmgp_cmp_readonly['unidad_id_']);
           $sStyleReadLab_unidad_id_ = '';
           $sStyleReadInp_unidad_id_ = 'display: none;';
       }
       $this->cantidad_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['cantidad_']; 
       $cantidad_ = $this->cantidad_; 
       $sStyleHidden_cantidad_ = '';
       if (isset($sCheckRead_cantidad_))
       {
           unset($sCheckRead_cantidad_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_']))
       {
           $sCheckRead_cantidad_ = $this->nmgp_cmp_readonly['cantidad_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_']);
           $sStyleHidden_cantidad_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_ = true;
       $sStyleReadLab_cantidad_ = 'display: none;';
       $sStyleReadInp_cantidad_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_']) && $this->nmgp_cmp_readonly['cantidad_'] == 'on')
       {
           $bTestReadOnly_cantidad_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_']);
           $sStyleReadLab_cantidad_ = '';
           $sStyleReadInp_cantidad_ = 'display: none;';
       }
       $this->recibida_proveedor_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['recibida_proveedor_']; 
       $recibida_proveedor_ = $this->recibida_proveedor_; 
       $sStyleHidden_recibida_proveedor_ = '';
       if (isset($sCheckRead_recibida_proveedor_))
       {
           unset($sCheckRead_recibida_proveedor_);
       }
       if (isset($this->nmgp_cmp_readonly['recibida_proveedor_']))
       {
           $sCheckRead_recibida_proveedor_ = $this->nmgp_cmp_readonly['recibida_proveedor_'];
       }
       if (isset($this->nmgp_cmp_hidden['recibida_proveedor_']) && $this->nmgp_cmp_hidden['recibida_proveedor_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['recibida_proveedor_']);
           $sStyleHidden_recibida_proveedor_ = 'display: none;';
       }
       $bTestReadOnly_recibida_proveedor_ = true;
       $sStyleReadLab_recibida_proveedor_ = 'display: none;';
       $sStyleReadInp_recibida_proveedor_ = '';
       if (isset($this->nmgp_cmp_readonly['recibida_proveedor_']) && $this->nmgp_cmp_readonly['recibida_proveedor_'] == 'on')
       {
           $bTestReadOnly_recibida_proveedor_ = false;
           unset($this->nmgp_cmp_readonly['recibida_proveedor_']);
           $sStyleReadLab_recibida_proveedor_ = '';
           $sStyleReadInp_recibida_proveedor_ = 'display: none;';
       }
       $this->cantidad_requerida_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['cantidad_requerida_']; 
       $cantidad_requerida_ = $this->cantidad_requerida_; 
       $sStyleHidden_cantidad_requerida_ = '';
       if (isset($sCheckRead_cantidad_requerida_))
       {
           unset($sCheckRead_cantidad_requerida_);
       }
       if (isset($this->nmgp_cmp_readonly['cantidad_requerida_']))
       {
           $sCheckRead_cantidad_requerida_ = $this->nmgp_cmp_readonly['cantidad_requerida_'];
       }
       if (isset($this->nmgp_cmp_hidden['cantidad_requerida_']) && $this->nmgp_cmp_hidden['cantidad_requerida_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['cantidad_requerida_']);
           $sStyleHidden_cantidad_requerida_ = 'display: none;';
       }
       $bTestReadOnly_cantidad_requerida_ = true;
       $sStyleReadLab_cantidad_requerida_ = 'display: none;';
       $sStyleReadInp_cantidad_requerida_ = '';
       if (isset($this->nmgp_cmp_readonly['cantidad_requerida_']) && $this->nmgp_cmp_readonly['cantidad_requerida_'] == 'on')
       {
           $bTestReadOnly_cantidad_requerida_ = false;
           unset($this->nmgp_cmp_readonly['cantidad_requerida_']);
           $sStyleReadLab_cantidad_requerida_ = '';
           $sStyleReadInp_cantidad_requerida_ = 'display: none;';
       }
       $this->requisicion_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['requisicion_id_']; 
       $requisicion_id_ = $this->requisicion_id_; 
       $sStyleHidden_requisicion_id_ = '';
       if (isset($sCheckRead_requisicion_id_))
       {
           unset($sCheckRead_requisicion_id_);
       }
       if (isset($this->nmgp_cmp_readonly['requisicion_id_']))
       {
           $sCheckRead_requisicion_id_ = $this->nmgp_cmp_readonly['requisicion_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['requisicion_id_']) && $this->nmgp_cmp_hidden['requisicion_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['requisicion_id_']);
           $sStyleHidden_requisicion_id_ = 'display: none;';
       }
       $bTestReadOnly_requisicion_id_ = true;
       $sStyleReadLab_requisicion_id_ = 'display: none;';
       $sStyleReadInp_requisicion_id_ = '';
       if (isset($this->nmgp_cmp_readonly['requisicion_id_']) && $this->nmgp_cmp_readonly['requisicion_id_'] == 'on')
       {
           $bTestReadOnly_requisicion_id_ = false;
           unset($this->nmgp_cmp_readonly['requisicion_id_']);
           $sStyleReadLab_requisicion_id_ = '';
           $sStyleReadInp_requisicion_id_ = 'display: none;';
       }
       $this->orden_compra_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['orden_compra_id_']; 
       $orden_compra_id_ = $this->orden_compra_id_; 
       $sStyleHidden_orden_compra_id_ = '';
       if (isset($sCheckRead_orden_compra_id_))
       {
           unset($sCheckRead_orden_compra_id_);
       }
       if (isset($this->nmgp_cmp_readonly['orden_compra_id_']))
       {
           $sCheckRead_orden_compra_id_ = $this->nmgp_cmp_readonly['orden_compra_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['orden_compra_id_']) && $this->nmgp_cmp_hidden['orden_compra_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['orden_compra_id_']);
           $sStyleHidden_orden_compra_id_ = 'display: none;';
       }
       $bTestReadOnly_orden_compra_id_ = true;
       $sStyleReadLab_orden_compra_id_ = 'display: none;';
       $sStyleReadInp_orden_compra_id_ = '';
       if (isset($this->nmgp_cmp_readonly['orden_compra_id_']) && $this->nmgp_cmp_readonly['orden_compra_id_'] == 'on')
       {
           $bTestReadOnly_orden_compra_id_ = false;
           unset($this->nmgp_cmp_readonly['orden_compra_id_']);
           $sStyleReadLab_orden_compra_id_ = '';
           $sStyleReadInp_orden_compra_id_ = 'display: none;';
       }
       $this->subcentro_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['subcentro_']; 
       $subcentro_ = $this->subcentro_; 
       $sStyleHidden_subcentro_ = '';
       if (isset($sCheckRead_subcentro_))
       {
           unset($sCheckRead_subcentro_);
       }
       if (isset($this->nmgp_cmp_readonly['subcentro_']))
       {
           $sCheckRead_subcentro_ = $this->nmgp_cmp_readonly['subcentro_'];
       }
       if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['subcentro_']);
           $sStyleHidden_subcentro_ = 'display: none;';
       }
       $bTestReadOnly_subcentro_ = true;
       $sStyleReadLab_subcentro_ = 'display: none;';
       $sStyleReadInp_subcentro_ = '';
       if (isset($this->nmgp_cmp_readonly['subcentro_']) && $this->nmgp_cmp_readonly['subcentro_'] == 'on')
       {
           $bTestReadOnly_subcentro_ = false;
           unset($this->nmgp_cmp_readonly['subcentro_']);
           $sStyleReadLab_subcentro_ = '';
           $sStyleReadInp_subcentro_ = 'display: none;';
       }
       $this->pedido_logistica_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['pedido_logistica_id_']; 
       $pedido_logistica_id_ = $this->pedido_logistica_id_; 
       if (!isset($this->nmgp_cmp_hidden['pedido_logistica_id_']))
       {
           $this->nmgp_cmp_hidden['pedido_logistica_id_'] = 'off';
       }
       $sStyleHidden_pedido_logistica_id_ = '';
       if (isset($sCheckRead_pedido_logistica_id_))
       {
           unset($sCheckRead_pedido_logistica_id_);
       }
       if (isset($this->nmgp_cmp_readonly['pedido_logistica_id_']))
       {
           $sCheckRead_pedido_logistica_id_ = $this->nmgp_cmp_readonly['pedido_logistica_id_'];
       }
       if (isset($this->nmgp_cmp_hidden['pedido_logistica_id_']) && $this->nmgp_cmp_hidden['pedido_logistica_id_'] == 'off')
       {
           unset($this->nmgp_cmp_hidden['pedido_logistica_id_']);
           $sStyleHidden_pedido_logistica_id_ = 'display: none;';
       }
       $bTestReadOnly_pedido_logistica_id_ = true;
       $sStyleReadLab_pedido_logistica_id_ = 'display: none;';
       $sStyleReadInp_pedido_logistica_id_ = '';
       if (isset($this->nmgp_cmp_readonly['pedido_logistica_id_']) && $this->nmgp_cmp_readonly['pedido_logistica_id_'] == 'on')
       {
           $bTestReadOnly_pedido_logistica_id_ = false;
           unset($this->nmgp_cmp_readonly['pedido_logistica_id_']);
           $sStyleReadLab_pedido_logistica_id_ = '';
           $sStyleReadInp_pedido_logistica_id_ = 'display: none;';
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
<?php echo nmButtonOutput($this->arr_buttons, "bmd_novo", "do_ajax_form_recepcion_pedido_logistica_detalle_add_new_line(" . $sc_seq_vert . ")", "do_ajax_form_recepcion_pedido_logistica_detalle_add_new_line(" . $sc_seq_vert . ")", "sc_new_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php }?>
<?php
  $Style_add_line = (!$Line_Add) ? "display: none" : "";
?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_recepcion_pedido_logistica_detalle_cancel_insert(" . $sc_seq_vert . ")", "do_ajax_form_recepcion_pedido_logistica_detalle_cancel_insert(" . $sc_seq_vert . ")", "sc_canceli_line_" . $sc_seq_vert . "", "", "", "" . $Style_add_line . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php echo nmButtonOutput($this->arr_buttons, "bmd_cancelar", "do_ajax_form_recepcion_pedido_logistica_detalle_cancel_update(" . $sc_seq_vert . ")", "do_ajax_form_recepcion_pedido_logistica_detalle_cancel_update(" . $sc_seq_vert . ")", "sc_cancelu_line_" . $sc_seq_vert . "", "", "", "display: none", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 </TD>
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

   <?php if (isset($this->nmgp_cmp_hidden['producto_id_']) && $this->nmgp_cmp_hidden['producto_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="producto_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_producto_id__line" id="hidden_field_data_producto_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_producto_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_producto_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_producto_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["producto_id_"]) &&  $this->nmgp_cmp_readonly["producto_id_"] == "on") { 

 ?>
<input type="hidden" name="producto_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_id_) . "\">" . $producto_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['producto_id_'] = $this->producto_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->producto_id_ = $aRecData['producto_id_'];
   $this->nm_clear_val("producto_id_");
   $aRecData['producto_id_'] = $this->producto_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ',nombre) FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_producto_id_])) ? $aLookup[0][$unformatted_value_producto_id_] : $this->producto_id_;
$producto_id__look = (isset($aLookup[0][$unformatted_value_producto_id_])) ? $aLookup[0][$unformatted_value_producto_id_] : $this->producto_id_;
?>
<span id="id_read_on_producto_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-producto_id_<?php echo $sc_seq_vert ?> css_producto_id__line" style="<?php echo $sStyleReadLab_producto_id_; ?>"><?php echo $this->form_format_readonly("producto_id_", str_replace("<", "&lt;", $producto_id__look)); ?></span><span id="id_read_off_producto_id_<?php echo $sc_seq_vert ?>" class="css_read_off_producto_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_producto_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_producto_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_producto_id_<?php echo $sc_seq_vert ?>" type=text name="producto_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($producto_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['producto_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['producto_id_'] = $this->producto_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->producto_id_ = $aRecData['producto_id_'];
   $this->nm_clear_val("producto_id_");
   $aRecData['producto_id_'] = $this->producto_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT idarticulo, concat(referencia_anter, ' ',nombre) FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter&' '&nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter + ' ' + nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }
   else
   {
       $nm_comando = "SELECT idarticulo, referencia_anter||' '||nombre FROM articulo WHERE idarticulo = " . $aRecData['producto_id_'] . "";
   }

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'] && '' != $aRecData['producto_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_producto_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_producto_id_])) ? $aLookup[0][$unformatted_value_producto_id_] : '';
$producto_id__look = (isset($aLookup[0][$unformatted_value_producto_id_])) ? $aLookup[0][$unformatted_value_producto_id_] : '';
?>
<input type="text" id="id_ac_producto_id_<?php echo $sc_seq_vert; ?>" name="producto_id_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-producto_id_ css_producto_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['producto_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['producto_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['producto_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_producto_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_producto_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['unidad_id_']) && $this->nmgp_cmp_hidden['unidad_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="unidad_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($unidad_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_unidad_id__line" id="hidden_field_data_unidad_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_unidad_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_unidad_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_unidad_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["unidad_id_"]) &&  $this->nmgp_cmp_readonly["unidad_id_"] == "on") { 

 ?>
<input type="hidden" name="unidad_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($unidad_id_) . "\">" . $unidad_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['unidad_id_'] = $this->unidad_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->unidad_id_ = $aRecData['unidad_id_'];
   $this->nm_clear_val("unidad_id_");
   $aRecData['unidad_id_'] = $this->unidad_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, nemonico FROM medidas WHERE id = " . $aRecData['unidad_id_'] . " ORDER BY nemonico";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['unidad_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_unidad_id_])) ? $aLookup[0][$unformatted_value_unidad_id_] : $this->unidad_id_;
$unidad_id__look = (isset($aLookup[0][$unformatted_value_unidad_id_])) ? $aLookup[0][$unformatted_value_unidad_id_] : $this->unidad_id_;
?>
<span id="id_read_on_unidad_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-unidad_id_<?php echo $sc_seq_vert ?> css_unidad_id__line" style="<?php echo $sStyleReadLab_unidad_id_; ?>"><?php echo $this->form_format_readonly("unidad_id_", str_replace("<", "&lt;", $unidad_id__look)); ?></span><span id="id_read_off_unidad_id_<?php echo $sc_seq_vert ?>" class="css_read_off_unidad_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_unidad_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_unidad_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_unidad_id_<?php echo $sc_seq_vert ?>" type=text name="unidad_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($unidad_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['unidad_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['unidad_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['unidad_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['unidad_id_'] = $this->unidad_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->unidad_id_ = $aRecData['unidad_id_'];
   $this->nm_clear_val("unidad_id_");
   $aRecData['unidad_id_'] = $this->unidad_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, nemonico FROM medidas WHERE id = " . $aRecData['unidad_id_'] . " ORDER BY nemonico";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['unidad_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_unidad_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_unidad_id_])) ? $aLookup[0][$unformatted_value_unidad_id_] : '';
$unidad_id__look = (isset($aLookup[0][$unformatted_value_unidad_id_])) ? $aLookup[0][$unformatted_value_unidad_id_] : '';
?>
<input type="text" id="id_ac_unidad_id_<?php echo $sc_seq_vert; ?>" name="unidad_id_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-unidad_id_ css_unidad_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['unidad_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['unidad_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['unidad_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_unidad_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_unidad_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_']) && $this->nmgp_cmp_hidden['cantidad_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad__line" id="hidden_field_data_cantidad_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_cantidad_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cantidad_"]) &&  $this->nmgp_cmp_readonly["cantidad_"] == "on") { 

 ?>
<input type="hidden" name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) . "\">" . $cantidad_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_cantidad_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-cantidad_<?php echo $sc_seq_vert ?> css_cantidad__line" style="<?php echo $sStyleReadLab_cantidad_; ?>"><?php echo $this->form_format_readonly("cantidad_", $this->form_encode_input($this->cantidad_)); ?></span><span id="id_read_off_cantidad_<?php echo $sc_seq_vert ?>" class="css_read_off_cantidad_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cantidad_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_cantidad__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cantidad_<?php echo $sc_seq_vert ?>" type=text name="cantidad_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cantidad_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cantidad_']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cantidad_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['recibida_proveedor_']) && $this->nmgp_cmp_hidden['recibida_proveedor_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="recibida_proveedor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($recibida_proveedor_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_recibida_proveedor__line" id="hidden_field_data_recibida_proveedor_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_recibida_proveedor_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_recibida_proveedor__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="recibida_proveedor_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($recibida_proveedor_); ?>"><span id="id_ajax_label_recibida_proveedor_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($recibida_proveedor_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_recibida_proveedor_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_recibida_proveedor_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['cantidad_requerida_']) && $this->nmgp_cmp_hidden['cantidad_requerida_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cantidad_requerida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_requerida_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_cantidad_requerida__line" id="hidden_field_data_cantidad_requerida_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_cantidad_requerida_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_cantidad_requerida__line" style="vertical-align: top;padding: 0px"><input type="hidden" name="cantidad_requerida_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($cantidad_requerida_); ?>"><span id="id_ajax_label_cantidad_requerida_<?php echo $sc_seq_vert; ?>"><?php echo nl2br($cantidad_requerida_); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cantidad_requerida_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cantidad_requerida_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['requisicion_id_']) && $this->nmgp_cmp_hidden['requisicion_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="requisicion_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($requisicion_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_requisicion_id__line" id="hidden_field_data_requisicion_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_requisicion_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_requisicion_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_requisicion_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["requisicion_id_"]) &&  $this->nmgp_cmp_readonly["requisicion_id_"] == "on") { 

 ?>
<input type="hidden" name="requisicion_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($requisicion_id_) . "\">" . $requisicion_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['requisicion_id_'] = $this->requisicion_id_;
$aLookup = array();
if ('autocomp_' != substr($this->NM_ajax_opcao, 0, 9))
{
   $this->requisicion_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['requisicion_id_'];
}
if ($this->requisicion_id_ != "")
{ 
   $this->nm_clear_val("requisicion_id_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->requisicion_id_ = $aRecData['requisicion_id_'];
   $this->nm_clear_val("requisicion_id_");
   $aRecData['requisicion_id_'] = $this->requisicion_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, cod FROM requisiciones WHERE (id = $this->requisicion_id_) AND id = " . $aRecData['requisicion_id_'] . "";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['requisicion_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_requisicion_id_])) ? $aLookup[0][$unformatted_value_requisicion_id_] : $this->requisicion_id_;
$requisicion_id__look = (isset($aLookup[0][$unformatted_value_requisicion_id_])) ? $aLookup[0][$unformatted_value_requisicion_id_] : $this->requisicion_id_;
?>
<span id="id_read_on_requisicion_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-requisicion_id_<?php echo $sc_seq_vert ?> css_requisicion_id__line" style="<?php echo $sStyleReadLab_requisicion_id_; ?>"><?php echo $this->form_format_readonly("requisicion_id_", str_replace("<", "&lt;", $requisicion_id__look)); ?></span><span id="id_read_off_requisicion_id_<?php echo $sc_seq_vert ?>" class="css_read_off_requisicion_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_requisicion_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_requisicion_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_requisicion_id_<?php echo $sc_seq_vert ?>" type=text name="requisicion_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($requisicion_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['requisicion_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['requisicion_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['requisicion_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['requisicion_id_'] = $this->requisicion_id_;
$aLookup = array();
if ('autocomp_' != substr($this->NM_ajax_opcao, 0, 9))
{
   $this->requisicion_id_ = $this->form_vert_form_recepcion_pedido_logistica_detalle[$sc_seq_vert]['requisicion_id_'];
}
if ($this->requisicion_id_ != "")
{ 
   $this->nm_clear_val("requisicion_id_");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->requisicion_id_ = $aRecData['requisicion_id_'];
   $this->nm_clear_val("requisicion_id_");
   $aRecData['requisicion_id_'] = $this->requisicion_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, cod FROM requisiciones WHERE (id = $this->requisicion_id_) AND id = " . $aRecData['requisicion_id_'] . "";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['requisicion_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_requisicion_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_requisicion_id_])) ? $aLookup[0][$unformatted_value_requisicion_id_] : '';
$requisicion_id__look = (isset($aLookup[0][$unformatted_value_requisicion_id_])) ? $aLookup[0][$unformatted_value_requisicion_id_] : '';
?>
<input type="text" id="id_ac_requisicion_id_<?php echo $sc_seq_vert; ?>" name="requisicion_id_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-requisicion_id_ css_requisicion_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['requisicion_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['requisicion_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['requisicion_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_requisicion_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_requisicion_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['orden_compra_id_']) && $this->nmgp_cmp_hidden['orden_compra_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="orden_compra_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_compra_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_orden_compra_id__line" id="hidden_field_data_orden_compra_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_orden_compra_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_orden_compra_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_orden_compra_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["orden_compra_id_"]) &&  $this->nmgp_cmp_readonly["orden_compra_id_"] == "on") { 

 ?>
<input type="hidden" name="orden_compra_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_compra_id_) . "\">" . $orden_compra_id_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['orden_compra_id_'] = $this->orden_compra_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->orden_compra_id_ = $aRecData['orden_compra_id_'];
   $this->nm_clear_val("orden_compra_id_");
   $aRecData['orden_compra_id_'] = $this->orden_compra_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, pedido FROM orden_compra WHERE id = " . $aRecData['orden_compra_id_'] . "";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['orden_compra_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_orden_compra_id_])) ? $aLookup[0][$unformatted_value_orden_compra_id_] : $this->orden_compra_id_;
$orden_compra_id__look = (isset($aLookup[0][$unformatted_value_orden_compra_id_])) ? $aLookup[0][$unformatted_value_orden_compra_id_] : $this->orden_compra_id_;
?>
<span id="id_read_on_orden_compra_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-orden_compra_id_<?php echo $sc_seq_vert ?> css_orden_compra_id__line" style="<?php echo $sStyleReadLab_orden_compra_id_; ?>"><?php echo $this->form_format_readonly("orden_compra_id_", str_replace("<", "&lt;", $orden_compra_id__look)); ?></span><span id="id_read_off_orden_compra_id_<?php echo $sc_seq_vert ?>" class="css_read_off_orden_compra_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_orden_compra_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_orden_compra_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_orden_compra_id_<?php echo $sc_seq_vert ?>" type=text name="orden_compra_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($orden_compra_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['orden_compra_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['orden_compra_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['orden_compra_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['orden_compra_id_'] = $this->orden_compra_id_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->orden_compra_id_ = $aRecData['orden_compra_id_'];
   $this->nm_clear_val("orden_compra_id_");
   $aRecData['orden_compra_id_'] = $this->orden_compra_id_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   $nm_comando = "SELECT id, pedido FROM orden_compra WHERE id = " . $aRecData['orden_compra_id_'] . "";

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['orden_compra_id_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_orden_compra_id_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_orden_compra_id_])) ? $aLookup[0][$unformatted_value_orden_compra_id_] : '';
$orden_compra_id__look = (isset($aLookup[0][$unformatted_value_orden_compra_id_])) ? $aLookup[0][$unformatted_value_orden_compra_id_] : '';
?>
<input type="text" id="id_ac_orden_compra_id_<?php echo $sc_seq_vert; ?>" name="orden_compra_id_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-orden_compra_id_ css_orden_compra_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['orden_compra_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['orden_compra_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['orden_compra_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_orden_compra_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_orden_compra_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['subcentro_']) && $this->nmgp_cmp_hidden['subcentro_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subcentro_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_subcentro__line" id="hidden_field_data_subcentro_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_subcentro_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_subcentro__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_subcentro_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentro_"]) &&  $this->nmgp_cmp_readonly["subcentro_"] == "on") { 

 ?>
<input type="hidden" name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subcentro_) . "\">" . $subcentro_ . ""; ?>
<?php } else { ?>

<?php
$aRecData['subcentro_'] = $this->subcentro_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->subcentro_ = $aRecData['subcentro_'];
   $this->nm_clear_val("subcentro_");
   $aRecData['subcentro_'] = $this->subcentro_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + ' ' + nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo,' ', nombre) FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&' '&nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + ' ' + nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_subcentro_])) ? $aLookup[0][$unformatted_value_subcentro_] : $this->subcentro_;
$subcentro__look = (isset($aLookup[0][$unformatted_value_subcentro_])) ? $aLookup[0][$unformatted_value_subcentro_] : $this->subcentro_;
?>
<span id="id_read_on_subcentro_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-subcentro_<?php echo $sc_seq_vert ?> css_subcentro__line" style="<?php echo $sStyleReadLab_subcentro_; ?>"><?php echo $this->form_format_readonly("subcentro_", str_replace("<", "&lt;", $subcentro__look)); ?></span><span id="id_read_off_subcentro_<?php echo $sc_seq_vert ?>" class="css_read_off_subcentro_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_subcentro_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_subcentro__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_subcentro_<?php echo $sc_seq_vert ?>" type=text name="subcentro_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($subcentro_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['subcentro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['subcentro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['subcentro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['subcentro_'] = $this->subcentro_;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'] = array(); 
    }

   $old_value_id_ = $this->id_;
   $old_value_producto_id_ = $this->producto_id_;
   $old_value_unidad_id_ = $this->unidad_id_;
   $old_value_cantidad_ = $this->cantidad_;
   $old_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $old_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $old_value_requisicion_id_ = $this->requisicion_id_;
   $old_value_orden_compra_id_ = $this->orden_compra_id_;
   $old_value_subcentro_ = $this->subcentro_;
   $old_value_pedido_logistica_id_ = $this->pedido_logistica_id_;
   $this->nm_tira_formatacao();

   $this->subcentro_ = $aRecData['subcentro_'];
   $this->nm_clear_val("subcentro_");
   $aRecData['subcentro_'] = $this->subcentro_;

   $unformatted_value_id_ = $this->id_;
   $unformatted_value_producto_id_ = $this->producto_id_;
   $unformatted_value_unidad_id_ = $this->unidad_id_;
   $unformatted_value_cantidad_ = $this->cantidad_;
   $unformatted_value_recibida_proveedor_ = $this->recibida_proveedor_;
   $unformatted_value_cantidad_requerida_ = $this->cantidad_requerida_;
   $unformatted_value_requisicion_id_ = $this->requisicion_id_;
   $unformatted_value_orden_compra_id_ = $this->orden_compra_id_;
   $unformatted_value_subcentro_ = $this->subcentro_;
   $unformatted_value_pedido_logistica_id_ = $this->pedido_logistica_id_;

   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, codigo + ' ' + nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(codigo,' ', nombre) FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, codigo&' '&nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, codigo + ' ' + nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }
   else
   {
       $nm_comando = "SELECT id, codigo||' '||nombre FROM empresa_subcentrocosto WHERE id = " . $aRecData['subcentro_'] . "";
   }

   $this->id_ = $old_value_id_;
   $this->producto_id_ = $old_value_producto_id_;
   $this->unidad_id_ = $old_value_unidad_id_;
   $this->cantidad_ = $old_value_cantidad_;
   $this->recibida_proveedor_ = $old_value_recibida_proveedor_;
   $this->cantidad_requerida_ = $old_value_cantidad_requerida_;
   $this->requisicion_id_ = $old_value_requisicion_id_;
   $this->orden_compra_id_ = $old_value_orden_compra_id_;
   $this->subcentro_ = $old_value_subcentro_;
   $this->pedido_logistica_id_ = $old_value_pedido_logistica_id_;

   if ('' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'] && '' != $aRecData['subcentro_'])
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['Lookup_subcentro_'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_subcentro_])) ? $aLookup[0][$unformatted_value_subcentro_] : '';
$subcentro__look = (isset($aLookup[0][$unformatted_value_subcentro_])) ? $aLookup[0][$unformatted_value_subcentro_] : '';
?>
<input type="text" id="id_ac_subcentro_<?php echo $sc_seq_vert; ?>" name="subcentro_<?php echo $sc_seq_vert; ?>_autocomp" class="scFormObjectOddMult sc-ui-autocomp-subcentro_ css_subcentro__obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['subcentro_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['subcentro_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['subcentro_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}"  /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php if (isset($this->nmgp_cmp_hidden['pedido_logistica_id_']) && $this->nmgp_cmp_hidden['pedido_logistica_id_'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pedido_logistica_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pedido_logistica_id_) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOddMult css_pedido_logistica_id__line" id="hidden_field_data_pedido_logistica_id_<?php echo $sc_seq_vert; ?>" style="<?php echo $sStyleHidden_pedido_logistica_id_; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOddMult css_pedido_logistica_id__line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly_pedido_logistica_id_ && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pedido_logistica_id_"]) &&  $this->nmgp_cmp_readonly["pedido_logistica_id_"] == "on") { 

 ?>
<input type="hidden" name="pedido_logistica_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pedido_logistica_id_) . "\">" . $pedido_logistica_id_ . ""; ?>
<?php } else { ?>
<span id="id_read_on_pedido_logistica_id_<?php echo $sc_seq_vert ?>" class="sc-ui-readonly-pedido_logistica_id_<?php echo $sc_seq_vert ?> css_pedido_logistica_id__line" style="<?php echo $sStyleReadLab_pedido_logistica_id_; ?>"><?php echo $this->form_format_readonly("pedido_logistica_id_", $this->form_encode_input($this->pedido_logistica_id_)); ?></span><span id="id_read_off_pedido_logistica_id_<?php echo $sc_seq_vert ?>" class="css_read_off_pedido_logistica_id_<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pedido_logistica_id_; ?>">
 <input class="sc-js-input scFormObjectOddMult css_pedido_logistica_id__obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pedido_logistica_id_<?php echo $sc_seq_vert ?>" type=text name="pedido_logistica_id_<?php echo $sc_seq_vert ?>" value="<?php echo $this->form_encode_input($pedido_logistica_id_) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['pedido_logistica_id_']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['pedido_logistica_id_']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['pedido_logistica_id_']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddMultWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pedido_logistica_id_<?php echo $sc_seq_vert; ?>_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pedido_logistica_id_<?php echo $sc_seq_vert; ?>_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





   </tr>
<?php   
        if (isset($sCheckRead_id_))
       {
           $this->nmgp_cmp_readonly['id_'] = $sCheckRead_id_;
       }
       if ('display: none;' == $sStyleHidden_id_)
       {
           $this->nmgp_cmp_hidden['id_'] = 'off';
       }
       if (isset($sCheckRead_producto_id_))
       {
           $this->nmgp_cmp_readonly['producto_id_'] = $sCheckRead_producto_id_;
       }
       if ('display: none;' == $sStyleHidden_producto_id_)
       {
           $this->nmgp_cmp_hidden['producto_id_'] = 'off';
       }
       if (isset($sCheckRead_unidad_id_))
       {
           $this->nmgp_cmp_readonly['unidad_id_'] = $sCheckRead_unidad_id_;
       }
       if ('display: none;' == $sStyleHidden_unidad_id_)
       {
           $this->nmgp_cmp_hidden['unidad_id_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_))
       {
           $this->nmgp_cmp_readonly['cantidad_'] = $sCheckRead_cantidad_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_)
       {
           $this->nmgp_cmp_hidden['cantidad_'] = 'off';
       }
       if (isset($sCheckRead_recibida_proveedor_))
       {
           $this->nmgp_cmp_readonly['recibida_proveedor_'] = $sCheckRead_recibida_proveedor_;
       }
       if ('display: none;' == $sStyleHidden_recibida_proveedor_)
       {
           $this->nmgp_cmp_hidden['recibida_proveedor_'] = 'off';
       }
       if (isset($sCheckRead_cantidad_requerida_))
       {
           $this->nmgp_cmp_readonly['cantidad_requerida_'] = $sCheckRead_cantidad_requerida_;
       }
       if ('display: none;' == $sStyleHidden_cantidad_requerida_)
       {
           $this->nmgp_cmp_hidden['cantidad_requerida_'] = 'off';
       }
       if (isset($sCheckRead_requisicion_id_))
       {
           $this->nmgp_cmp_readonly['requisicion_id_'] = $sCheckRead_requisicion_id_;
       }
       if ('display: none;' == $sStyleHidden_requisicion_id_)
       {
           $this->nmgp_cmp_hidden['requisicion_id_'] = 'off';
       }
       if (isset($sCheckRead_orden_compra_id_))
       {
           $this->nmgp_cmp_readonly['orden_compra_id_'] = $sCheckRead_orden_compra_id_;
       }
       if ('display: none;' == $sStyleHidden_orden_compra_id_)
       {
           $this->nmgp_cmp_hidden['orden_compra_id_'] = 'off';
       }
       if (isset($sCheckRead_subcentro_))
       {
           $this->nmgp_cmp_readonly['subcentro_'] = $sCheckRead_subcentro_;
       }
       if ('display: none;' == $sStyleHidden_subcentro_)
       {
           $this->nmgp_cmp_hidden['subcentro_'] = 'off';
       }
       if (isset($sCheckRead_pedido_logistica_id_))
       {
           $this->nmgp_cmp_readonly['pedido_logistica_id_'] = $sCheckRead_pedido_logistica_id_;
       }
       if ('display: none;' == $sStyleHidden_pedido_logistica_id_)
       {
           $this->nmgp_cmp_hidden['pedido_logistica_id_'] = 'off';
       }

   }
   if ($Line_Add) 
   { 
       $this->New_Line = ob_get_contents();
       ob_end_clean();
       $this->nmgp_opcao = $guarda_nmgp_opcao;
       $this->form_vert_form_recepcion_pedido_logistica_detalle = $guarda_form_vert_form_recepcion_pedido_logistica_detalle;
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_modal']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['run_modal'])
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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_recepcion_pedido_logistica_detalle");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_recepcion_pedido_logistica_detalle");
 parent.scAjaxDetailHeight("form_recepcion_pedido_logistica_detalle", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_recepcion_pedido_logistica_detalle", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_recepcion_pedido_logistica_detalle", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['sc_modal'])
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
			do_ajax_form_recepcion_pedido_logistica_detalle_add_new_line(); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_recepcion_pedido_logistica_detalle']['buttonStatus'] = $this->nmgp_botoes;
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
