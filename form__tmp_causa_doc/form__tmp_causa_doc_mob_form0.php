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
 <TITLE><?php if ('novo' == $this->nmgp_opcao) { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmi_titl'] . " - _tmp_orden_compra"); } else { echo strip_tags("" . $this->Ini->Nm_lang['lang_othr_frmu_titl'] . " - _tmp_orden_compra"); } ?></TITLE>
 <META http-equiv="Content-Type" content="text/html; charset=<?php echo $_SESSION['scriptcase']['charset_html'] ?>" />
 <META http-equiv="Expires" content="Fri, Jan 01 1900 00:00:00 GMT"/>
 <META http-equiv="Last-Modified" content="<?php echo gmdate("D, d M Y H:i:s"); ?> GMT"/>
 <META http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate"/>
 <META http-equiv="Cache-Control" content="post-check=0, pre-check=0"/>
 <META http-equiv="Pragma" content="no-cache"/>
 <link rel="shortcut icon" href="../_lib/img/scriptcase__NM__ico__NM__favicon.ico">
<?php
header("X-XSS-Protection: 1; mode=block");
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_sweetalert.css" />
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/sweetalert2.all.min.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->path_prod; ?>/third/sweetalert/polyfill.min.js"></SCRIPT>
 <script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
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
$miniCalendarFA  = $this->jqueryFAFile('calendar');
if ('' != $miniCalendarFA) {
?>
<style type="text/css">
.css_read_off_fecha button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_limite button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fechacausacion button {
	background-color: transparent;
	border: 0;
	padding: 0
}
.css_read_off_fecha_facturap button {
	background-color: transparent;
	border: 0;
	padding: 0
}
</style>
<?php
}
?>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.scInput2.js"></SCRIPT>
 <SCRIPT type="text/javascript" src="<?php echo $this->Ini->url_lib_js; ?>jquery.fieldSelection.js"></SCRIPT>
 <?php
 if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_pdf']))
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
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar.css" />
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>_lib/css/<?php echo $this->Ini->str_schema_all ?>_progressbar<?php echo $_SESSION['scriptcase']['reg_conf']['css_dir'] ?>.css" />
<?php
   include_once("../_lib/css/" . $this->Ini->str_schema_all . "_tab.php");
 }
?>
 <link rel="stylesheet" type="text/css" href="<?php echo $this->Ini->path_link ?>form__tmp_causa_doc/form__tmp_causa_doc_<?php echo strtolower($_SESSION['scriptcase']['reg_conf']['css_dir']) ?>.css" />

<script>
var scFocusFirstErrorField = false;
var scFocusFirstErrorName  = "<?php echo $this->scFormFocusErrorName; ?>";
</script>

<?php
include_once("form__tmp_causa_doc_mob_sajax_js.php");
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
     if (F_name == "base")
     {
        $('input[name="base"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="base"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="base"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "subtotal")
     {
        $('input[name="subtotal"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="subtotal"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="subtotal"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "valorbruto")
     {
        $('input[name="valorbruto"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="valorbruto"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="valorbruto"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "base_calculo")
     {
        $('input[name="base_calculo"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="base_calculo"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="base_calculo"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "con_ivamas_flete")
     {
        $('input[name="con_ivamas_flete"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="con_ivamas_flete"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="con_ivamas_flete"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "cant_items")
     {
        $('input[name="cant_items"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="cant_items"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="cant_items"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "saldo_credito")
     {
        $('input[name="saldo_credito"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="saldo_credito"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="saldo_credito"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "base_con_iva")
     {
        $('input[name="base_con_iva"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="base_con_iva"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="base_con_iva"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "descuento")
     {
        $('input[name="descuento"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="descuento"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="descuento"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "iva")
     {
        $('input[name="iva"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="iva"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="iva"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "retefuente")
     {
        $('input[name="retefuente"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="retefuente"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="retefuente"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "reteiva")
     {
        $('input[name="reteiva"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="reteiva"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="reteiva"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "reteica")
     {
        $('input[name="reteica"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="reteica"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="reteica"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "total_debito")
     {
        $('input[name="total_debito"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="total_debito"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="total_debito"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "total_credito")
     {
        $('input[name="total_credito"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="total_credito"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="total_credito"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "flete")
     {
        $('input[name="flete"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="flete"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="flete"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "seguro")
     {
        $('input[name="seguro"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="seguro"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="seguro"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "flete_contra")
     {
        $('input[name="flete_contra"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="flete_contra"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="flete_contra"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "acarreos")
     {
        $('input[name="acarreos"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="acarreos"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="acarreos"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "total")
     {
        $('input[name="total"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="total"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="total"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "base_sin_iva")
     {
        $('input[name="base_sin_iva"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="base_sin_iva"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="base_sin_iva"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "bruto_sin_iva")
     {
        $('input[name="bruto_sin_iva"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="bruto_sin_iva"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="bruto_sin_iva"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "excento_masflete")
     {
        $('input[name="excento_masflete"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="excento_masflete"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="excento_masflete"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "dpp")
     {
        $('input[name="dpp"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="dpp"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="dpp"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "anticipo")
     {
        $('input[name="anticipo"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="anticipo"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="anticipo"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "otros_dscto_gravado")
     {
        $('input[name="otros_dscto_gravado"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="otros_dscto_gravado"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="otros_dscto_gravado"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "anticipos_pendientes")
     {
        $('input[name="anticipos_pendientes"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="anticipos_pendientes"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="anticipos_pendientes"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "otros_dscto_excento")
     {
        $('input[name="otros_dscto_excento"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="otros_dscto_excento"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="otros_dscto_excento"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "dscto_condicionado")
     {
        $('input[name="dscto_condicionado"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="dscto_condicionado"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="dscto_condicionado"]').removeClass("scFormInputDisabled");
        }
     }
     if (F_name == "dpp_porcentaje")
     {
        $('input[name="dpp_porcentaje"]').prop("disabled", F_opc);
        if (F_opc == "disabled" || F_opc == true) {
            $('input[name="dpp_porcentaje"]').addClass("scFormInputDisabled");
        }
        else {
            $('input[name="dpp_porcentaje"]').removeClass("scFormInputDisabled");
        }
     }
  }
 } // nm_field_disabled
<?php

include_once('form__tmp_causa_doc_mob_jquery.php');

?>
var applicationKeys = "";
applicationKeys += "ctrl+shift+right";
applicationKeys += ",";
applicationKeys += "ctrl+shift+left";
applicationKeys += ",";
applicationKeys += "ctrl+right";
applicationKeys += ",";
applicationKeys += "ctrl+left";
applicationKeys += ",";
applicationKeys += "alt+q";
applicationKeys += ",";
applicationKeys += "escape";
applicationKeys += ",";
applicationKeys += "ctrl+enter";
applicationKeys += ",";
applicationKeys += "ctrl+s";
applicationKeys += ",";
applicationKeys += "ctrl+delete";
applicationKeys += ",";
applicationKeys += "f1";
applicationKeys += ",";
applicationKeys += "ctrl+shift+c";

var hotkeyList = "";

function execHotKey(e, h) {
    var hotkey_fired = false;
  switch (true) {
    case (["ctrl+shift+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_fim");
      break;
    case (["ctrl+shift+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ini");
      break;
    case (["ctrl+right"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ava");
      break;
    case (["ctrl+left"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_ret");
      break;
    case (["alt+q"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_sai");
      break;
    case (["escape"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_cnl");
      break;
    case (["ctrl+enter"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_inc");
      break;
    case (["ctrl+s"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_alt");
      break;
    case (["ctrl+delete"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_exc");
      break;
    case (["f1"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_webh");
      break;
    case (["ctrl+shift+c"].indexOf(h.key) > -1):
      hotkey_fired = process_hotkeys("sys_format_copy");
      break;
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
<script type="text/javascript" src="../_lib/lib/js/hotkeys.inc.js"></script>
<script type="text/javascript" src="../_lib/lib/js/hotkeys_setup.js"></script>
<script type="text/javascript" src="../_lib/lib/js/frameControl.js"></script>
<script type="text/javascript">
function process_hotkeys(hotkey)
{
  if (hotkey == "sys_format_fim") {
    if (typeof scBtnFn_sys_format_fim !== "undefined" && typeof scBtnFn_sys_format_fim === "function") {
      scBtnFn_sys_format_fim();
        return true;
    }
  }
  if (hotkey == "sys_format_ini") {
    if (typeof scBtnFn_sys_format_ini !== "undefined" && typeof scBtnFn_sys_format_ini === "function") {
      scBtnFn_sys_format_ini();
        return true;
    }
  }
  if (hotkey == "sys_format_ava") {
    if (typeof scBtnFn_sys_format_ava !== "undefined" && typeof scBtnFn_sys_format_ava === "function") {
      scBtnFn_sys_format_ava();
        return true;
    }
  }
  if (hotkey == "sys_format_ret") {
    if (typeof scBtnFn_sys_format_ret !== "undefined" && typeof scBtnFn_sys_format_ret === "function") {
      scBtnFn_sys_format_ret();
        return true;
    }
  }
  if (hotkey == "sys_format_sai") {
    if (typeof scBtnFn_sys_format_sai !== "undefined" && typeof scBtnFn_sys_format_sai === "function") {
      scBtnFn_sys_format_sai();
        return true;
    }
  }
  if (hotkey == "sys_format_cnl") {
    if (typeof scBtnFn_sys_format_cnl !== "undefined" && typeof scBtnFn_sys_format_cnl === "function") {
      scBtnFn_sys_format_cnl();
        return true;
    }
  }
  if (hotkey == "sys_format_inc") {
    if (typeof scBtnFn_sys_format_inc !== "undefined" && typeof scBtnFn_sys_format_inc === "function") {
      scBtnFn_sys_format_inc();
        return true;
    }
  }
  if (hotkey == "sys_format_alt") {
    if (typeof scBtnFn_sys_format_alt !== "undefined" && typeof scBtnFn_sys_format_alt === "function") {
      scBtnFn_sys_format_alt();
        return true;
    }
  }
  if (hotkey == "sys_format_exc") {
    if (typeof scBtnFn_sys_format_exc !== "undefined" && typeof scBtnFn_sys_format_exc === "function") {
      scBtnFn_sys_format_exc();
        return true;
    }
  }
  if (hotkey == "sys_format_webh") {
    if (typeof scBtnFn_sys_format_webh !== "undefined" && typeof scBtnFn_sys_format_webh === "function") {
      scBtnFn_sys_format_webh();
        return true;
    }
  }
  if (hotkey == "sys_format_copy") {
    if (typeof scBtnFn_sys_format_copy !== "undefined" && typeof scBtnFn_sys_format_copy === "function") {
      scBtnFn_sys_format_copy();
        return true;
    }
  }
    return false;
}

 var scQSInit = true;
 var scQSPos  = {};
 var Dyn_Ini  = true;
 $(function() {

  scJQElementsAdd('');

  scJQGeneralAdd();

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
$str_iframe_body = ('F' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] || 'R' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe']) ? 'margin: 2px;' : '';
 if (isset($_SESSION['nm_aba_bg_color']))
 {
     $this->Ini->cor_bg_grid = $_SESSION['nm_aba_bg_color'];
     $this->Ini->img_fun_pag = $_SESSION['nm_aba_bg_img'];
 }
if ($GLOBALS["erro_incl"] == 1)
{
    $this->nmgp_opcao = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['opc_ant'] = "novo";
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['recarga'] = "novo";
}
if (empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['recarga']))
{
    $opcao_botoes = $this->nmgp_opcao;
}
else
{
    $opcao_botoes = $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['recarga'];
}
?>
<body class="scFormPage" style="<?php echo $str_iframe_body; ?>">
<?php

if (isset($_SESSION['scriptcase']['form__tmp_causa_doc']['error_buffer']) && '' != $_SESSION['scriptcase']['form__tmp_causa_doc']['error_buffer'])
{
    echo $_SESSION['scriptcase']['form__tmp_causa_doc']['error_buffer'];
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
 include_once("form__tmp_causa_doc_mob_js0.php");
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
               action="form__tmp_causa_doc_mob.php" 
               target="_self">
<input type="hidden" name="nmgp_url_saida" value="">
<?php
if ('novo' == $this->nmgp_opcao || 'incluir' == $this->nmgp_opcao)
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['insert_validation'] = md5(time() . rand(1, 99999));
?>
<input type="hidden" name="nmgp_ins_valid" value="<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['insert_validation']; ?>">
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
$_SESSION['scriptcase']['error_span_title']['form__tmp_causa_doc_mob'] = $this->Ini->Error_icon_span;
$_SESSION['scriptcase']['error_icon_title']['form__tmp_causa_doc_mob'] = '' != $this->Ini->Err_ico_title ? $this->Ini->path_icones . '/' . $this->Ini->Err_ico_title : '';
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
var scMsgDefTitle = "<?php echo $this->Ini->Nm_lang['lang_usr_lang_othr_msgs_titl']; ?>";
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
_scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmi']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
</script>
<?php
}
if ($this->record_delete_ok)
{
?>
<script type="text/javascript">
_scAjaxShowMessage({message: "<?php echo $this->form_encode_input($this->Ini->Nm_lang['lang_othr_ajax_frmd']) ?>", title: "", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: true, type: "success"});
</script>
<?php
}
?>
<table id="main_table_form"  align="center" cellpadding=0 cellspacing=0 >
 <tr>
  <td>
  <div class="scFormBorder">
   <table width='100%' cellspacing=0 cellpadding=0>
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Ctrl + S)", "sc-unique-btn-5", "", "");?>
 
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
       <?php echo nmButtonOutput($this->arr_buttons, "bhelp", "scBtnFn_sys_format_hlp()", "scBtnFn_sys_format_hlp()", "sc_b_hlp_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (F1)", "", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (isset($_SESSION['scriptcase']['nm_sc_retorno']) && !empty($_SESSION['scriptcase']['nm_sc_retorno']) && $nm_apl_dependente != 1 && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R" && !$this->aba_iframe && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente == 1 && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bvoltar", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ((!$this->Embutida_call) && ((!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) || !$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard'] || (isset($this->is_calendar_app) && $this->is_calendar_app)))) {
        $sCondStyle = (!isset($_SESSION['scriptcase']['nm_sc_retorno']) || empty($_SESSION['scriptcase']['nm_sc_retorno']) || $nm_apl_dependente == 1 || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] == "R" || $this->aba_iframe || $this->nmgp_botoes['exit'] != "on") && ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $this->nmgp_botoes['exit'] == "on") && ($nm_apl_dependente != 1 || $this->nmgp_botoes['exit'] != "on") && ((!$this->aba_iframe || $this->is_calendar_app) && $this->nmgp_botoes['exit'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai()", "scBtnFn_sys_format_sai()", "sc_b_sai_t", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "__NM_HINT__ (Alt + Q)", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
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
       if (!empty($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['where_filter']))
       {
           $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['empty_filter'] = true;
       }
  }
?>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_0"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['total']))
   {
       $this->nmgp_cmp_hidden['total'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['base']))
   {
       $this->nmgp_cmp_hidden['base'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['subtotal']))
   {
       $this->nmgp_cmp_hidden['subtotal'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['descuento']))
   {
       $this->nmgp_cmp_hidden['descuento'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['iva']))
   {
       $this->nmgp_cmp_hidden['iva'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['flete']))
   {
       $this->nmgp_cmp_hidden['flete'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['seguro']))
   {
       $this->nmgp_cmp_hidden['seguro'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['reteiva']))
   {
       $this->nmgp_cmp_hidden['reteiva'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['reteica']))
   {
       $this->nmgp_cmp_hidden['reteica'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['retefuente']))
   {
       $this->nmgp_cmp_hidden['retefuente'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dpp']))
   {
       $this->nmgp_cmp_hidden['dpp'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dscto_condicionado']))
   {
       $this->nmgp_cmp_hidden['dscto_condicionado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['base_sin_iva']))
   {
       $this->nmgp_cmp_hidden['base_sin_iva'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['con_ivamas_flete']))
   {
       $this->nmgp_cmp_hidden['con_ivamas_flete'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['valorbruto']))
   {
       $this->nmgp_cmp_hidden['valorbruto'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['base_calculo']))
   {
       $this->nmgp_cmp_hidden['base_calculo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['acarreos']))
   {
       $this->nmgp_cmp_hidden['acarreos'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['anticipo']))
   {
       $this->nmgp_cmp_hidden['anticipo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['excento_masflete']))
   {
       $this->nmgp_cmp_hidden['excento_masflete'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['base_con_iva']))
   {
       $this->nmgp_cmp_hidden['base_con_iva'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['bruto_sin_iva']))
   {
       $this->nmgp_cmp_hidden['bruto_sin_iva'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['otros_dscto_excento']))
   {
       $this->nmgp_cmp_hidden['otros_dscto_excento'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['otros_dscto_gravado']))
   {
       $this->nmgp_cmp_hidden['otros_dscto_gravado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['saldo_credito']))
   {
       $this->nmgp_cmp_hidden['saldo_credito'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['cant_items']))
   {
       $this->nmgp_cmp_hidden['cant_items'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['flete_contra']))
   {
       $this->nmgp_cmp_hidden['flete_contra'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dpp_porcentaje']))
   {
       $this->nmgp_cmp_hidden['dpp_porcentaje'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['anticipos_pendientes']))
   {
       $this->nmgp_cmp_hidden['anticipos_pendientes'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['total_debito']))
   {
       $this->nmgp_cmp_hidden['total_debito'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['total_credito']))
   {
       $this->nmgp_cmp_hidden['total_credito'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_0" class="scFormTable" width="100%" style="height: 100%;"><?php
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
        $this->nm_new_label['id'] = "Id";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id = $this->id;
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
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

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_label"><span id="id_label_id"><?php echo $this->nm_new_label['id']; ?></span></span><br><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_encode_input($this->id); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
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
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['serial']))
    {
        $this->nm_new_label['serial'] = "Causación :";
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

    <TD class="scFormDataOdd css_serial_line" id="hidden_field_data_serial" style="<?php echo $sStyleHidden_serial; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_serial_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_serial_label"><span id="id_label_serial"><?php echo $this->nm_new_label['serial']; ?></span></span><br><input type="hidden" name="serial" value="<?php echo $this->form_encode_input($serial); ?>"><span id="id_ajax_label_serial"><?php echo nl2br($serial); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_serial_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_serial_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['factura_proveedor'] = "Factura Proveedor";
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

    <TD class="scFormDataOdd css_factura_proveedor_line" id="hidden_field_data_factura_proveedor" style="<?php echo $sStyleHidden_factura_proveedor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factura_proveedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factura_proveedor_label"><span id="id_label_factura_proveedor"><?php echo $this->nm_new_label['factura_proveedor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factura_proveedor"]) &&  $this->nmgp_cmp_readonly["factura_proveedor"] == "on") { 

 ?>
<input type="hidden" name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) . "\">" . $factura_proveedor . ""; ?>
<?php } else { ?>
<span id="id_read_on_factura_proveedor" class="sc-ui-readonly-factura_proveedor css_factura_proveedor_line" style="<?php echo $sStyleReadLab_factura_proveedor; ?>"><?php echo $this->form_encode_input($this->factura_proveedor); ?></span><span id="id_read_off_factura_proveedor" class="css_read_off_factura_proveedor" style="white-space: nowrap;<?php echo $sStyleReadInp_factura_proveedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_factura_proveedor_obj" style="" id="id_sc_field_factura_proveedor" type=text name="factura_proveedor" value="<?php echo $this->form_encode_input($factura_proveedor) ?>"
 size=21 maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factura_proveedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factura_proveedor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['base']))
    {
        $this->nm_new_label['base'] = "Base";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base = $this->base;
   if (!isset($this->nmgp_cmp_hidden['base']))
   {
       $this->nmgp_cmp_hidden['base'] = 'off';
   }
   $sStyleHidden_base = '';
   if (isset($this->nmgp_cmp_hidden['base']) && $this->nmgp_cmp_hidden['base'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base']);
       $sStyleHidden_base = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base = 'display: none;';
   $sStyleReadInp_base = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base']) && $this->nmgp_cmp_readonly['base'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base']);
       $sStyleReadLab_base = '';
       $sStyleReadInp_base = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base']) && $this->nmgp_cmp_hidden['base'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base" value="<?php echo $this->form_encode_input($base) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_line" id="hidden_field_data_base" style="<?php echo $sStyleHidden_base; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_label"><span id="id_label_base"><?php echo $this->nm_new_label['base']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base"]) &&  $this->nmgp_cmp_readonly["base"] == "on") { 

 ?>
<input type="hidden" name="base" value="<?php echo $this->form_encode_input($base) . "\">" . $base . ""; ?>
<?php } else { ?>
<span id="id_read_on_base" class="sc-ui-readonly-base css_base_line" style="<?php echo $sStyleReadLab_base; ?>"><?php echo $this->form_encode_input($this->base); ?></span><span id="id_read_off_base" class="css_read_off_base" style="white-space: nowrap;<?php echo $sStyleReadInp_base; ?>">
 <input class="sc-js-input scFormObjectOdd css_base_obj" style="" id="id_sc_field_base" type=text name="base" value="<?php echo $this->form_encode_input($base) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['base']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['base']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['base']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['base']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['subtotal']))
    {
        $this->nm_new_label['subtotal'] = "Subtotal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subtotal = $this->subtotal;
   if (!isset($this->nmgp_cmp_hidden['subtotal']))
   {
       $this->nmgp_cmp_hidden['subtotal'] = 'off';
   }
   $sStyleHidden_subtotal = '';
   if (isset($this->nmgp_cmp_hidden['subtotal']) && $this->nmgp_cmp_hidden['subtotal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subtotal']);
       $sStyleHidden_subtotal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subtotal = 'display: none;';
   $sStyleReadInp_subtotal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subtotal']) && $this->nmgp_cmp_readonly['subtotal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subtotal']);
       $sStyleReadLab_subtotal = '';
       $sStyleReadInp_subtotal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subtotal']) && $this->nmgp_cmp_hidden['subtotal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subtotal" value="<?php echo $this->form_encode_input($subtotal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subtotal_line" id="hidden_field_data_subtotal" style="<?php echo $sStyleHidden_subtotal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subtotal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subtotal_label"><span id="id_label_subtotal"><?php echo $this->nm_new_label['subtotal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subtotal"]) &&  $this->nmgp_cmp_readonly["subtotal"] == "on") { 

 ?>
<input type="hidden" name="subtotal" value="<?php echo $this->form_encode_input($subtotal) . "\">" . $subtotal . ""; ?>
<?php } else { ?>
<span id="id_read_on_subtotal" class="sc-ui-readonly-subtotal css_subtotal_line" style="<?php echo $sStyleReadLab_subtotal; ?>"><?php echo $this->form_encode_input($this->subtotal); ?></span><span id="id_read_off_subtotal" class="css_read_off_subtotal" style="white-space: nowrap;<?php echo $sStyleReadInp_subtotal; ?>">
 <input class="sc-js-input scFormObjectOdd css_subtotal_obj" style="" id="id_sc_field_subtotal" type=text name="subtotal" value="<?php echo $this->form_encode_input($subtotal) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['subtotal']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['subtotal']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['subtotal']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['subtotal']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subtotal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subtotal_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['valorbruto'] = "Valorbruto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valorbruto = $this->valorbruto;
   if (!isset($this->nmgp_cmp_hidden['valorbruto']))
   {
       $this->nmgp_cmp_hidden['valorbruto'] = 'off';
   }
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

    <TD class="scFormDataOdd css_valorbruto_line" id="hidden_field_data_valorbruto" style="<?php echo $sStyleHidden_valorbruto; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valorbruto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valorbruto_label"><span id="id_label_valorbruto"><?php echo $this->nm_new_label['valorbruto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valorbruto"]) &&  $this->nmgp_cmp_readonly["valorbruto"] == "on") { 

 ?>
<input type="hidden" name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto) . "\">" . $valorbruto . ""; ?>
<?php } else { ?>
<span id="id_read_on_valorbruto" class="sc-ui-readonly-valorbruto css_valorbruto_line" style="<?php echo $sStyleReadLab_valorbruto; ?>"><?php echo $this->form_encode_input($this->valorbruto); ?></span><span id="id_read_off_valorbruto" class="css_read_off_valorbruto" style="white-space: nowrap;<?php echo $sStyleReadInp_valorbruto; ?>">
 <input class="sc-js-input scFormObjectOdd css_valorbruto_obj" style="" id="id_sc_field_valorbruto" type=text name="valorbruto" value="<?php echo $this->form_encode_input($valorbruto) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valorbruto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valorbruto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valorbruto']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valorbruto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valorbruto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valorbruto_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['base_calculo']))
   {
       $this->nmgp_cmp_hidden['base_calculo'] = 'off';
   }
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

    <TD class="scFormDataOdd css_base_calculo_line" id="hidden_field_data_base_calculo" style="<?php echo $sStyleHidden_base_calculo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_calculo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_calculo_label"><span id="id_label_base_calculo"><?php echo $this->nm_new_label['base_calculo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_calculo"]) &&  $this->nmgp_cmp_readonly["base_calculo"] == "on") { 

 ?>
<input type="hidden" name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo) . "\">" . $base_calculo . ""; ?>
<?php } else { ?>
<span id="id_read_on_base_calculo" class="sc-ui-readonly-base_calculo css_base_calculo_line" style="<?php echo $sStyleReadLab_base_calculo; ?>"><?php echo $this->form_encode_input($this->base_calculo); ?></span><span id="id_read_off_base_calculo" class="css_read_off_base_calculo" style="white-space: nowrap;<?php echo $sStyleReadInp_base_calculo; ?>">
 <input class="sc-js-input scFormObjectOdd css_base_calculo_obj" style="" id="id_sc_field_base_calculo" type=text name="base_calculo" value="<?php echo $this->form_encode_input($base_calculo) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['base_calculo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['base_calculo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['base_calculo']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['base_calculo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_calculo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_calculo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['con_ivamas_flete']))
    {
        $this->nm_new_label['con_ivamas_flete'] = "Con Ivamas Flete";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $con_ivamas_flete = $this->con_ivamas_flete;
   if (!isset($this->nmgp_cmp_hidden['con_ivamas_flete']))
   {
       $this->nmgp_cmp_hidden['con_ivamas_flete'] = 'off';
   }
   $sStyleHidden_con_ivamas_flete = '';
   if (isset($this->nmgp_cmp_hidden['con_ivamas_flete']) && $this->nmgp_cmp_hidden['con_ivamas_flete'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['con_ivamas_flete']);
       $sStyleHidden_con_ivamas_flete = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_con_ivamas_flete = 'display: none;';
   $sStyleReadInp_con_ivamas_flete = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['con_ivamas_flete']) && $this->nmgp_cmp_readonly['con_ivamas_flete'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['con_ivamas_flete']);
       $sStyleReadLab_con_ivamas_flete = '';
       $sStyleReadInp_con_ivamas_flete = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['con_ivamas_flete']) && $this->nmgp_cmp_hidden['con_ivamas_flete'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="con_ivamas_flete" value="<?php echo $this->form_encode_input($con_ivamas_flete) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_con_ivamas_flete_line" id="hidden_field_data_con_ivamas_flete" style="<?php echo $sStyleHidden_con_ivamas_flete; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_con_ivamas_flete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_con_ivamas_flete_label"><span id="id_label_con_ivamas_flete"><?php echo $this->nm_new_label['con_ivamas_flete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["con_ivamas_flete"]) &&  $this->nmgp_cmp_readonly["con_ivamas_flete"] == "on") { 

 ?>
<input type="hidden" name="con_ivamas_flete" value="<?php echo $this->form_encode_input($con_ivamas_flete) . "\">" . $con_ivamas_flete . ""; ?>
<?php } else { ?>
<span id="id_read_on_con_ivamas_flete" class="sc-ui-readonly-con_ivamas_flete css_con_ivamas_flete_line" style="<?php echo $sStyleReadLab_con_ivamas_flete; ?>"><?php echo $this->form_encode_input($this->con_ivamas_flete); ?></span><span id="id_read_off_con_ivamas_flete" class="css_read_off_con_ivamas_flete" style="white-space: nowrap;<?php echo $sStyleReadInp_con_ivamas_flete; ?>">
 <input class="sc-js-input scFormObjectOdd css_con_ivamas_flete_obj" style="" id="id_sc_field_con_ivamas_flete" type=text name="con_ivamas_flete" value="<?php echo $this->form_encode_input($con_ivamas_flete) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['con_ivamas_flete']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['con_ivamas_flete']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['con_ivamas_flete']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['con_ivamas_flete']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_con_ivamas_flete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_con_ivamas_flete_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['cant_items']))
   {
       $this->nmgp_cmp_hidden['cant_items'] = 'off';
   }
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

    <TD class="scFormDataOdd css_cant_items_line" id="hidden_field_data_cant_items" style="<?php echo $sStyleHidden_cant_items; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cant_items_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cant_items_label"><span id="id_label_cant_items"><?php echo $this->nm_new_label['cant_items']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cant_items"]) &&  $this->nmgp_cmp_readonly["cant_items"] == "on") { 

 ?>
<input type="hidden" name="cant_items" value="<?php echo $this->form_encode_input($cant_items) . "\">" . $cant_items . ""; ?>
<?php } else { ?>
<span id="id_read_on_cant_items" class="sc-ui-readonly-cant_items css_cant_items_line" style="<?php echo $sStyleReadLab_cant_items; ?>"><?php echo $this->form_encode_input($this->cant_items); ?></span><span id="id_read_off_cant_items" class="css_read_off_cant_items" style="white-space: nowrap;<?php echo $sStyleReadInp_cant_items; ?>">
 <input class="sc-js-input scFormObjectOdd css_cant_items_obj" style="" id="id_sc_field_cant_items" type=text name="cant_items" value="<?php echo $this->form_encode_input($cant_items) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_items']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cant_items']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cant_items']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cant_items']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cant_items_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cant_items_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['saldo_credito']))
    {
        $this->nm_new_label['saldo_credito'] = "Saldo Credito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $saldo_credito = $this->saldo_credito;
   if (!isset($this->nmgp_cmp_hidden['saldo_credito']))
   {
       $this->nmgp_cmp_hidden['saldo_credito'] = 'off';
   }
   $sStyleHidden_saldo_credito = '';
   if (isset($this->nmgp_cmp_hidden['saldo_credito']) && $this->nmgp_cmp_hidden['saldo_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['saldo_credito']);
       $sStyleHidden_saldo_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_saldo_credito = 'display: none;';
   $sStyleReadInp_saldo_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['saldo_credito']) && $this->nmgp_cmp_readonly['saldo_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['saldo_credito']);
       $sStyleReadLab_saldo_credito = '';
       $sStyleReadInp_saldo_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['saldo_credito']) && $this->nmgp_cmp_hidden['saldo_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="saldo_credito" value="<?php echo $this->form_encode_input($saldo_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_saldo_credito_line" id="hidden_field_data_saldo_credito" style="<?php echo $sStyleHidden_saldo_credito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldo_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldo_credito_label"><span id="id_label_saldo_credito"><?php echo $this->nm_new_label['saldo_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["saldo_credito"]) &&  $this->nmgp_cmp_readonly["saldo_credito"] == "on") { 

 ?>
<input type="hidden" name="saldo_credito" value="<?php echo $this->form_encode_input($saldo_credito) . "\">" . $saldo_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_saldo_credito" class="sc-ui-readonly-saldo_credito css_saldo_credito_line" style="<?php echo $sStyleReadLab_saldo_credito; ?>"><?php echo $this->form_encode_input($this->saldo_credito); ?></span><span id="id_read_off_saldo_credito" class="css_read_off_saldo_credito" style="white-space: nowrap;<?php echo $sStyleReadInp_saldo_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_saldo_credito_obj" style="" id="id_sc_field_saldo_credito" type=text name="saldo_credito" value="<?php echo $this->form_encode_input($saldo_credito) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_credito']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['saldo_credito']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['saldo_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['base_con_iva']))
    {
        $this->nm_new_label['base_con_iva'] = "Base Con Iva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_con_iva = $this->base_con_iva;
   if (!isset($this->nmgp_cmp_hidden['base_con_iva']))
   {
       $this->nmgp_cmp_hidden['base_con_iva'] = 'off';
   }
   $sStyleHidden_base_con_iva = '';
   if (isset($this->nmgp_cmp_hidden['base_con_iva']) && $this->nmgp_cmp_hidden['base_con_iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_con_iva']);
       $sStyleHidden_base_con_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_con_iva = 'display: none;';
   $sStyleReadInp_base_con_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_con_iva']) && $this->nmgp_cmp_readonly['base_con_iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_con_iva']);
       $sStyleReadLab_base_con_iva = '';
       $sStyleReadInp_base_con_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_con_iva']) && $this->nmgp_cmp_hidden['base_con_iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base_con_iva" value="<?php echo $this->form_encode_input($base_con_iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_con_iva_line" id="hidden_field_data_base_con_iva" style="<?php echo $sStyleHidden_base_con_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_con_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_con_iva_label"><span id="id_label_base_con_iva"><?php echo $this->nm_new_label['base_con_iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_con_iva"]) &&  $this->nmgp_cmp_readonly["base_con_iva"] == "on") { 

 ?>
<input type="hidden" name="base_con_iva" value="<?php echo $this->form_encode_input($base_con_iva) . "\">" . $base_con_iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_base_con_iva" class="sc-ui-readonly-base_con_iva css_base_con_iva_line" style="<?php echo $sStyleReadLab_base_con_iva; ?>"><?php echo $this->form_encode_input($this->base_con_iva); ?></span><span id="id_read_off_base_con_iva" class="css_read_off_base_con_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_base_con_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_base_con_iva_obj" style="" id="id_sc_field_base_con_iva" type=text name="base_con_iva" value="<?php echo $this->form_encode_input($base_con_iva) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['base_con_iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['base_con_iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['base_con_iva']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['base_con_iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_con_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_con_iva_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['descuento']))
   {
       $this->nmgp_cmp_hidden['descuento'] = 'off';
   }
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

    <TD class="scFormDataOdd css_descuento_line" id="hidden_field_data_descuento" style="<?php echo $sStyleHidden_descuento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descuento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descuento_label"><span id="id_label_descuento"><?php echo $this->nm_new_label['descuento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["descuento"]) &&  $this->nmgp_cmp_readonly["descuento"] == "on") { 

 ?>
<input type="hidden" name="descuento" value="<?php echo $this->form_encode_input($descuento) . "\">" . $descuento . ""; ?>
<?php } else { ?>
<span id="id_read_on_descuento" class="sc-ui-readonly-descuento css_descuento_line" style="<?php echo $sStyleReadLab_descuento; ?>"><?php echo $this->form_encode_input($this->descuento); ?></span><span id="id_read_off_descuento" class="css_read_off_descuento" style="white-space: nowrap;<?php echo $sStyleReadInp_descuento; ?>">
 <input class="sc-js-input scFormObjectOdd css_descuento_obj" style="" id="id_sc_field_descuento" type=text name="descuento" value="<?php echo $this->form_encode_input($descuento) ?>"
 size=12 alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['descuento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['descuento']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['descuento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descuento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descuento_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['iva']))
   {
       $this->nmgp_cmp_hidden['iva'] = 'off';
   }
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

    <TD class="scFormDataOdd css_iva_line" id="hidden_field_data_iva" style="<?php echo $sStyleHidden_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_label"><span id="id_label_iva"><?php echo $this->nm_new_label['iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva"]) &&  $this->nmgp_cmp_readonly["iva"] == "on") { 

 ?>
<input type="hidden" name="iva" value="<?php echo $this->form_encode_input($iva) . "\">" . $iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_iva" class="sc-ui-readonly-iva css_iva_line" style="<?php echo $sStyleReadLab_iva; ?>"><?php echo $this->form_encode_input($this->iva); ?></span><span id="id_read_off_iva" class="css_read_off_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_iva_obj" style="" id="id_sc_field_iva" type=text name="iva" value="<?php echo $this->form_encode_input($iva) ?>"
 size=12 alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['iva']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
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
   if (!isset($this->nmgp_cmp_hidden['retefuente']))
   {
       $this->nmgp_cmp_hidden['retefuente'] = 'off';
   }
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

    <TD class="scFormDataOdd css_retefuente_line" id="hidden_field_data_retefuente" style="<?php echo $sStyleHidden_retefuente; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_label"><span id="id_label_retefuente"><?php echo $this->nm_new_label['retefuente']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente"]) &&  $this->nmgp_cmp_readonly["retefuente"] == "on") { 

 ?>
<input type="hidden" name="retefuente" value="<?php echo $this->form_encode_input($retefuente) . "\">" . $retefuente . ""; ?>
<?php } else { ?>
<span id="id_read_on_retefuente" class="sc-ui-readonly-retefuente css_retefuente_line" style="<?php echo $sStyleReadLab_retefuente; ?>"><?php echo $this->form_encode_input($this->retefuente); ?></span><span id="id_read_off_retefuente" class="css_read_off_retefuente" style="white-space: nowrap;<?php echo $sStyleReadInp_retefuente; ?>">
 <input class="sc-js-input scFormObjectOdd css_retefuente_obj" style="" id="id_sc_field_retefuente" type=text name="retefuente" value="<?php echo $this->form_encode_input($retefuente) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['retefuente']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['retefuente']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['retefuente']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['retefuente']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['reteiva']))
   {
       $this->nmgp_cmp_hidden['reteiva'] = 'off';
   }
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

    <TD class="scFormDataOdd css_reteiva_line" id="hidden_field_data_reteiva" style="<?php echo $sStyleHidden_reteiva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteiva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteiva_label"><span id="id_label_reteiva"><?php echo $this->nm_new_label['reteiva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reteiva"]) &&  $this->nmgp_cmp_readonly["reteiva"] == "on") { 

 ?>
<input type="hidden" name="reteiva" value="<?php echo $this->form_encode_input($reteiva) . "\">" . $reteiva . ""; ?>
<?php } else { ?>
<span id="id_read_on_reteiva" class="sc-ui-readonly-reteiva css_reteiva_line" style="<?php echo $sStyleReadLab_reteiva; ?>"><?php echo $this->form_encode_input($this->reteiva); ?></span><span id="id_read_off_reteiva" class="css_read_off_reteiva" style="white-space: nowrap;<?php echo $sStyleReadInp_reteiva; ?>">
 <input class="sc-js-input scFormObjectOdd css_reteiva_obj" style="" id="id_sc_field_reteiva" type=text name="reteiva" value="<?php echo $this->form_encode_input($reteiva) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['reteiva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['reteiva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['reteiva']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['reteiva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteiva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteiva_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['reteica']))
   {
       $this->nmgp_cmp_hidden['reteica'] = 'off';
   }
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

    <TD class="scFormDataOdd css_reteica_line" id="hidden_field_data_reteica" style="<?php echo $sStyleHidden_reteica; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteica_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteica_label"><span id="id_label_reteica"><?php echo $this->nm_new_label['reteica']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reteica"]) &&  $this->nmgp_cmp_readonly["reteica"] == "on") { 

 ?>
<input type="hidden" name="reteica" value="<?php echo $this->form_encode_input($reteica) . "\">" . $reteica . ""; ?>
<?php } else { ?>
<span id="id_read_on_reteica" class="sc-ui-readonly-reteica css_reteica_line" style="<?php echo $sStyleReadLab_reteica; ?>"><?php echo $this->form_encode_input($this->reteica); ?></span><span id="id_read_off_reteica" class="css_read_off_reteica" style="white-space: nowrap;<?php echo $sStyleReadInp_reteica; ?>">
 <input class="sc-js-input scFormObjectOdd css_reteica_obj" style="" id="id_sc_field_reteica" type=text name="reteica" value="<?php echo $this->form_encode_input($reteica) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['reteica']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['reteica']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['reteica']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['reteica']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteica_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteica_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_debito']))
    {
        $this->nm_new_label['total_debito'] = "Total Debito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_debito = $this->total_debito;
   if (!isset($this->nmgp_cmp_hidden['total_debito']))
   {
       $this->nmgp_cmp_hidden['total_debito'] = 'off';
   }
   $sStyleHidden_total_debito = '';
   if (isset($this->nmgp_cmp_hidden['total_debito']) && $this->nmgp_cmp_hidden['total_debito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_debito']);
       $sStyleHidden_total_debito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_debito = 'display: none;';
   $sStyleReadInp_total_debito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_debito']) && $this->nmgp_cmp_readonly['total_debito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_debito']);
       $sStyleReadLab_total_debito = '';
       $sStyleReadInp_total_debito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_debito']) && $this->nmgp_cmp_hidden['total_debito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_debito_line" id="hidden_field_data_total_debito" style="<?php echo $sStyleHidden_total_debito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_debito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_debito_label"><span id="id_label_total_debito"><?php echo $this->nm_new_label['total_debito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["total_debito"]) &&  $this->nmgp_cmp_readonly["total_debito"] == "on") { 

 ?>
<input type="hidden" name="total_debito" value="<?php echo $this->form_encode_input($total_debito) . "\">" . $total_debito . ""; ?>
<?php } else { ?>
<span id="id_read_on_total_debito" class="sc-ui-readonly-total_debito css_total_debito_line" style="<?php echo $sStyleReadLab_total_debito; ?>"><?php echo $this->form_encode_input($this->total_debito); ?></span><span id="id_read_off_total_debito" class="css_read_off_total_debito" style="white-space: nowrap;<?php echo $sStyleReadInp_total_debito; ?>">
 <input class="sc-js-input scFormObjectOdd css_total_debito_obj" style="" id="id_sc_field_total_debito" type=text name="total_debito" value="<?php echo $this->form_encode_input($total_debito) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['total_debito']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['total_debito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['total_debito']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['total_debito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_debito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_debito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_credito']))
    {
        $this->nm_new_label['total_credito'] = "Total Credito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_credito = $this->total_credito;
   if (!isset($this->nmgp_cmp_hidden['total_credito']))
   {
       $this->nmgp_cmp_hidden['total_credito'] = 'off';
   }
   $sStyleHidden_total_credito = '';
   if (isset($this->nmgp_cmp_hidden['total_credito']) && $this->nmgp_cmp_hidden['total_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_credito']);
       $sStyleHidden_total_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_credito = 'display: none;';
   $sStyleReadInp_total_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_credito']) && $this->nmgp_cmp_readonly['total_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_credito']);
       $sStyleReadLab_total_credito = '';
       $sStyleReadInp_total_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_credito']) && $this->nmgp_cmp_hidden['total_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_credito_line" id="hidden_field_data_total_credito" style="<?php echo $sStyleHidden_total_credito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_credito_label"><span id="id_label_total_credito"><?php echo $this->nm_new_label['total_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["total_credito"]) &&  $this->nmgp_cmp_readonly["total_credito"] == "on") { 

 ?>
<input type="hidden" name="total_credito" value="<?php echo $this->form_encode_input($total_credito) . "\">" . $total_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_total_credito" class="sc-ui-readonly-total_credito css_total_credito_line" style="<?php echo $sStyleReadLab_total_credito; ?>"><?php echo $this->form_encode_input($this->total_credito); ?></span><span id="id_read_off_total_credito" class="css_read_off_total_credito" style="white-space: nowrap;<?php echo $sStyleReadInp_total_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_total_credito_obj" style="" id="id_sc_field_total_credito" type=text name="total_credito" value="<?php echo $this->form_encode_input($total_credito) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['total_credito']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['total_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['total_credito']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['total_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_credito_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['flete'] = "Flete";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flete = $this->flete;
   if (!isset($this->nmgp_cmp_hidden['flete']))
   {
       $this->nmgp_cmp_hidden['flete'] = 'off';
   }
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

    <TD class="scFormDataOdd css_flete_line" id="hidden_field_data_flete" style="<?php echo $sStyleHidden_flete; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_label"><span id="id_label_flete"><?php echo $this->nm_new_label['flete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete"]) &&  $this->nmgp_cmp_readonly["flete"] == "on") { 

 ?>
<input type="hidden" name="flete" value="<?php echo $this->form_encode_input($flete) . "\">" . $flete . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete" class="sc-ui-readonly-flete css_flete_line" style="<?php echo $sStyleReadLab_flete; ?>"><?php echo $this->form_encode_input($this->flete); ?></span><span id="id_read_off_flete" class="css_read_off_flete" style="white-space: nowrap;<?php echo $sStyleReadInp_flete; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_obj" style="" id="id_sc_field_flete" type=text name="flete" value="<?php echo $this->form_encode_input($flete) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['seguro'] = "Seguro";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $seguro = $this->seguro;
   if (!isset($this->nmgp_cmp_hidden['seguro']))
   {
       $this->nmgp_cmp_hidden['seguro'] = 'off';
   }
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

    <TD class="scFormDataOdd css_seguro_line" id="hidden_field_data_seguro" style="<?php echo $sStyleHidden_seguro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguro_label"><span id="id_label_seguro"><?php echo $this->nm_new_label['seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguro"]) &&  $this->nmgp_cmp_readonly["seguro"] == "on") { 

 ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">" . $seguro . ""; ?>
<?php } else { ?>
<span id="id_read_on_seguro" class="sc-ui-readonly-seguro css_seguro_line" style="<?php echo $sStyleReadLab_seguro; ?>"><?php echo $this->form_encode_input($this->seguro); ?></span><span id="id_read_off_seguro" class="css_read_off_seguro" style="white-space: nowrap;<?php echo $sStyleReadInp_seguro; ?>">
 <input class="sc-js-input scFormObjectOdd css_seguro_obj" style="" id="id_sc_field_seguro" type=text name="seguro" value="<?php echo $this->form_encode_input($seguro) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['seguro']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['seguro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_seguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['flete_contra']))
    {
        $this->nm_new_label['flete_contra'] = "Flete Contra";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flete_contra = $this->flete_contra;
   if (!isset($this->nmgp_cmp_hidden['flete_contra']))
   {
       $this->nmgp_cmp_hidden['flete_contra'] = 'off';
   }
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

    <TD class="scFormDataOdd css_flete_contra_line" id="hidden_field_data_flete_contra" style="<?php echo $sStyleHidden_flete_contra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_contra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_contra_label"><span id="id_label_flete_contra"><?php echo $this->nm_new_label['flete_contra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete_contra"]) &&  $this->nmgp_cmp_readonly["flete_contra"] == "on") { 

 ?>
<input type="hidden" name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) . "\">" . $flete_contra . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete_contra" class="sc-ui-readonly-flete_contra css_flete_contra_line" style="<?php echo $sStyleReadLab_flete_contra; ?>"><?php echo $this->form_encode_input($this->flete_contra); ?></span><span id="id_read_off_flete_contra" class="css_read_off_flete_contra" style="white-space: nowrap;<?php echo $sStyleReadInp_flete_contra; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_contra_obj" style="" id="id_sc_field_flete_contra" type=text name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete_contra']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete_contra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_contra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_contra_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['acarreos'] = "Acarreos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $acarreos = $this->acarreos;
   if (!isset($this->nmgp_cmp_hidden['acarreos']))
   {
       $this->nmgp_cmp_hidden['acarreos'] = 'off';
   }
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

    <TD class="scFormDataOdd css_acarreos_line" id="hidden_field_data_acarreos" style="<?php echo $sStyleHidden_acarreos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acarreos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acarreos_label"><span id="id_label_acarreos"><?php echo $this->nm_new_label['acarreos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acarreos"]) &&  $this->nmgp_cmp_readonly["acarreos"] == "on") { 

 ?>
<input type="hidden" name="acarreos" value="<?php echo $this->form_encode_input($acarreos) . "\">" . $acarreos . ""; ?>
<?php } else { ?>
<span id="id_read_on_acarreos" class="sc-ui-readonly-acarreos css_acarreos_line" style="<?php echo $sStyleReadLab_acarreos; ?>"><?php echo $this->form_encode_input($this->acarreos); ?></span><span id="id_read_off_acarreos" class="css_read_off_acarreos" style="white-space: nowrap;<?php echo $sStyleReadInp_acarreos; ?>">
 <input class="sc-js-input scFormObjectOdd css_acarreos_obj" style="" id="id_sc_field_acarreos" type=text name="acarreos" value="<?php echo $this->form_encode_input($acarreos) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['acarreos']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['acarreos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_acarreos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_acarreos_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['total']))
   {
       $this->nmgp_cmp_hidden['total'] = 'off';
   }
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

    <TD class="scFormDataOdd css_total_line" id="hidden_field_data_total" style="<?php echo $sStyleHidden_total; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_total_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_total_label"><span id="id_label_total"><?php echo $this->nm_new_label['total']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["total"]) &&  $this->nmgp_cmp_readonly["total"] == "on") { 

 ?>
<input type="hidden" name="total" value="<?php echo $this->form_encode_input($total) . "\">" . $total . ""; ?>
<?php } else { ?>
<span id="id_read_on_total" class="sc-ui-readonly-total css_total_line" style="<?php echo $sStyleReadLab_total; ?>"><?php echo $this->form_encode_input($this->total); ?></span><span id="id_read_off_total" class="css_read_off_total" style="white-space: nowrap;<?php echo $sStyleReadInp_total; ?>">
 <input class="sc-js-input scFormObjectOdd css_total_obj" style="" id="id_sc_field_total" type=text name="total" value="<?php echo $this->form_encode_input($total) ?>"
 size=12 alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['total']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['total']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['total']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['base_sin_iva']))
    {
        $this->nm_new_label['base_sin_iva'] = "Base Sin Iva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_sin_iva = $this->base_sin_iva;
   if (!isset($this->nmgp_cmp_hidden['base_sin_iva']))
   {
       $this->nmgp_cmp_hidden['base_sin_iva'] = 'off';
   }
   $sStyleHidden_base_sin_iva = '';
   if (isset($this->nmgp_cmp_hidden['base_sin_iva']) && $this->nmgp_cmp_hidden['base_sin_iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_sin_iva']);
       $sStyleHidden_base_sin_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_sin_iva = 'display: none;';
   $sStyleReadInp_base_sin_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_sin_iva']) && $this->nmgp_cmp_readonly['base_sin_iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_sin_iva']);
       $sStyleReadLab_base_sin_iva = '';
       $sStyleReadInp_base_sin_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_sin_iva']) && $this->nmgp_cmp_hidden['base_sin_iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="base_sin_iva" value="<?php echo $this->form_encode_input($base_sin_iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_sin_iva_line" id="hidden_field_data_base_sin_iva" style="<?php echo $sStyleHidden_base_sin_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_sin_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_sin_iva_label"><span id="id_label_base_sin_iva"><?php echo $this->nm_new_label['base_sin_iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_sin_iva"]) &&  $this->nmgp_cmp_readonly["base_sin_iva"] == "on") { 

 ?>
<input type="hidden" name="base_sin_iva" value="<?php echo $this->form_encode_input($base_sin_iva) . "\">" . $base_sin_iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_base_sin_iva" class="sc-ui-readonly-base_sin_iva css_base_sin_iva_line" style="<?php echo $sStyleReadLab_base_sin_iva; ?>"><?php echo $this->form_encode_input($this->base_sin_iva); ?></span><span id="id_read_off_base_sin_iva" class="css_read_off_base_sin_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_base_sin_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_base_sin_iva_obj" style="" id="id_sc_field_base_sin_iva" type=text name="base_sin_iva" value="<?php echo $this->form_encode_input($base_sin_iva) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['base_sin_iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['base_sin_iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['base_sin_iva']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['base_sin_iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_sin_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_sin_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bruto_sin_iva']))
    {
        $this->nm_new_label['bruto_sin_iva'] = "Bruto Sin Iva";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bruto_sin_iva = $this->bruto_sin_iva;
   if (!isset($this->nmgp_cmp_hidden['bruto_sin_iva']))
   {
       $this->nmgp_cmp_hidden['bruto_sin_iva'] = 'off';
   }
   $sStyleHidden_bruto_sin_iva = '';
   if (isset($this->nmgp_cmp_hidden['bruto_sin_iva']) && $this->nmgp_cmp_hidden['bruto_sin_iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bruto_sin_iva']);
       $sStyleHidden_bruto_sin_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bruto_sin_iva = 'display: none;';
   $sStyleReadInp_bruto_sin_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bruto_sin_iva']) && $this->nmgp_cmp_readonly['bruto_sin_iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bruto_sin_iva']);
       $sStyleReadLab_bruto_sin_iva = '';
       $sStyleReadInp_bruto_sin_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bruto_sin_iva']) && $this->nmgp_cmp_hidden['bruto_sin_iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bruto_sin_iva" value="<?php echo $this->form_encode_input($bruto_sin_iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bruto_sin_iva_line" id="hidden_field_data_bruto_sin_iva" style="<?php echo $sStyleHidden_bruto_sin_iva; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bruto_sin_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bruto_sin_iva_label"><span id="id_label_bruto_sin_iva"><?php echo $this->nm_new_label['bruto_sin_iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bruto_sin_iva"]) &&  $this->nmgp_cmp_readonly["bruto_sin_iva"] == "on") { 

 ?>
<input type="hidden" name="bruto_sin_iva" value="<?php echo $this->form_encode_input($bruto_sin_iva) . "\">" . $bruto_sin_iva . ""; ?>
<?php } else { ?>
<span id="id_read_on_bruto_sin_iva" class="sc-ui-readonly-bruto_sin_iva css_bruto_sin_iva_line" style="<?php echo $sStyleReadLab_bruto_sin_iva; ?>"><?php echo $this->form_encode_input($this->bruto_sin_iva); ?></span><span id="id_read_off_bruto_sin_iva" class="css_read_off_bruto_sin_iva" style="white-space: nowrap;<?php echo $sStyleReadInp_bruto_sin_iva; ?>">
 <input class="sc-js-input scFormObjectOdd css_bruto_sin_iva_obj" style="" id="id_sc_field_bruto_sin_iva" type=text name="bruto_sin_iva" value="<?php echo $this->form_encode_input($bruto_sin_iva) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['bruto_sin_iva']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['bruto_sin_iva']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['bruto_sin_iva']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['bruto_sin_iva']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bruto_sin_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bruto_sin_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['excento_masflete']))
    {
        $this->nm_new_label['excento_masflete'] = "Excento Masflete";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $excento_masflete = $this->excento_masflete;
   if (!isset($this->nmgp_cmp_hidden['excento_masflete']))
   {
       $this->nmgp_cmp_hidden['excento_masflete'] = 'off';
   }
   $sStyleHidden_excento_masflete = '';
   if (isset($this->nmgp_cmp_hidden['excento_masflete']) && $this->nmgp_cmp_hidden['excento_masflete'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['excento_masflete']);
       $sStyleHidden_excento_masflete = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_excento_masflete = 'display: none;';
   $sStyleReadInp_excento_masflete = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['excento_masflete']) && $this->nmgp_cmp_readonly['excento_masflete'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['excento_masflete']);
       $sStyleReadLab_excento_masflete = '';
       $sStyleReadInp_excento_masflete = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['excento_masflete']) && $this->nmgp_cmp_hidden['excento_masflete'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="excento_masflete" value="<?php echo $this->form_encode_input($excento_masflete) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_excento_masflete_line" id="hidden_field_data_excento_masflete" style="<?php echo $sStyleHidden_excento_masflete; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_excento_masflete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_excento_masflete_label"><span id="id_label_excento_masflete"><?php echo $this->nm_new_label['excento_masflete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["excento_masflete"]) &&  $this->nmgp_cmp_readonly["excento_masflete"] == "on") { 

 ?>
<input type="hidden" name="excento_masflete" value="<?php echo $this->form_encode_input($excento_masflete) . "\">" . $excento_masflete . ""; ?>
<?php } else { ?>
<span id="id_read_on_excento_masflete" class="sc-ui-readonly-excento_masflete css_excento_masflete_line" style="<?php echo $sStyleReadLab_excento_masflete; ?>"><?php echo $this->form_encode_input($this->excento_masflete); ?></span><span id="id_read_off_excento_masflete" class="css_read_off_excento_masflete" style="white-space: nowrap;<?php echo $sStyleReadInp_excento_masflete; ?>">
 <input class="sc-js-input scFormObjectOdd css_excento_masflete_obj" style="" id="id_sc_field_excento_masflete" type=text name="excento_masflete" value="<?php echo $this->form_encode_input($excento_masflete) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['excento_masflete']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['excento_masflete']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['excento_masflete']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['excento_masflete']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_excento_masflete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_excento_masflete_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['dpp'] = "Dpp";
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

    <TD class="scFormDataOdd css_dpp_line" id="hidden_field_data_dpp" style="<?php echo $sStyleHidden_dpp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_label"><span id="id_label_dpp"><?php echo $this->nm_new_label['dpp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp"]) &&  $this->nmgp_cmp_readonly["dpp"] == "on") { 

 ?>
<input type="hidden" name="dpp" value="<?php echo $this->form_encode_input($dpp) . "\">" . $dpp . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp" class="sc-ui-readonly-dpp css_dpp_line" style="<?php echo $sStyleReadLab_dpp; ?>"><?php echo $this->form_encode_input($this->dpp); ?></span><span id="id_read_off_dpp" class="css_read_off_dpp" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_obj" style="" id="id_sc_field_dpp" type=text name="dpp" value="<?php echo $this->form_encode_input($dpp) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['anticipo'] = "Anticipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipo = $this->anticipo;
   if (!isset($this->nmgp_cmp_hidden['anticipo']))
   {
       $this->nmgp_cmp_hidden['anticipo'] = 'off';
   }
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

    <TD class="scFormDataOdd css_anticipo_line" id="hidden_field_data_anticipo" style="<?php echo $sStyleHidden_anticipo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipo_label"><span id="id_label_anticipo"><?php echo $this->nm_new_label['anticipo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anticipo"]) &&  $this->nmgp_cmp_readonly["anticipo"] == "on") { 

 ?>
<input type="hidden" name="anticipo" value="<?php echo $this->form_encode_input($anticipo) . "\">" . $anticipo . ""; ?>
<?php } else { ?>
<span id="id_read_on_anticipo" class="sc-ui-readonly-anticipo css_anticipo_line" style="<?php echo $sStyleReadLab_anticipo; ?>"><?php echo $this->form_encode_input($this->anticipo); ?></span><span id="id_read_off_anticipo" class="css_read_off_anticipo" style="white-space: nowrap;<?php echo $sStyleReadInp_anticipo; ?>">
 <input class="sc-js-input scFormObjectOdd css_anticipo_obj" style="" id="id_sc_field_anticipo" type=text name="anticipo" value="<?php echo $this->form_encode_input($anticipo) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['anticipo']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['anticipo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_dscto_gravado']))
    {
        $this->nm_new_label['otros_dscto_gravado'] = "Otros Dscto Gravado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_dscto_gravado = $this->otros_dscto_gravado;
   if (!isset($this->nmgp_cmp_hidden['otros_dscto_gravado']))
   {
       $this->nmgp_cmp_hidden['otros_dscto_gravado'] = 'off';
   }
   $sStyleHidden_otros_dscto_gravado = '';
   if (isset($this->nmgp_cmp_hidden['otros_dscto_gravado']) && $this->nmgp_cmp_hidden['otros_dscto_gravado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_dscto_gravado']);
       $sStyleHidden_otros_dscto_gravado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_dscto_gravado = 'display: none;';
   $sStyleReadInp_otros_dscto_gravado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_dscto_gravado']) && $this->nmgp_cmp_readonly['otros_dscto_gravado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_dscto_gravado']);
       $sStyleReadLab_otros_dscto_gravado = '';
       $sStyleReadInp_otros_dscto_gravado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_dscto_gravado']) && $this->nmgp_cmp_hidden['otros_dscto_gravado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_dscto_gravado" value="<?php echo $this->form_encode_input($otros_dscto_gravado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_dscto_gravado_line" id="hidden_field_data_otros_dscto_gravado" style="<?php echo $sStyleHidden_otros_dscto_gravado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_dscto_gravado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_dscto_gravado_label"><span id="id_label_otros_dscto_gravado"><?php echo $this->nm_new_label['otros_dscto_gravado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_dscto_gravado"]) &&  $this->nmgp_cmp_readonly["otros_dscto_gravado"] == "on") { 

 ?>
<input type="hidden" name="otros_dscto_gravado" value="<?php echo $this->form_encode_input($otros_dscto_gravado) . "\">" . $otros_dscto_gravado . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_dscto_gravado" class="sc-ui-readonly-otros_dscto_gravado css_otros_dscto_gravado_line" style="<?php echo $sStyleReadLab_otros_dscto_gravado; ?>"><?php echo $this->form_encode_input($this->otros_dscto_gravado); ?></span><span id="id_read_off_otros_dscto_gravado" class="css_read_off_otros_dscto_gravado" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_dscto_gravado; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_dscto_gravado_obj" style="" id="id_sc_field_otros_dscto_gravado" type=text name="otros_dscto_gravado" value="<?php echo $this->form_encode_input($otros_dscto_gravado) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_dscto_gravado']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_dscto_gravado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_dscto_gravado']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_dscto_gravado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_dscto_gravado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_dscto_gravado_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['anticipos_pendientes']))
   {
       $this->nmgp_cmp_hidden['anticipos_pendientes'] = 'off';
   }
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

    <TD class="scFormDataOdd css_anticipos_pendientes_line" id="hidden_field_data_anticipos_pendientes" style="<?php echo $sStyleHidden_anticipos_pendientes; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anticipos_pendientes_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anticipos_pendientes_label"><span id="id_label_anticipos_pendientes"><?php echo $this->nm_new_label['anticipos_pendientes']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anticipos_pendientes"]) &&  $this->nmgp_cmp_readonly["anticipos_pendientes"] == "on") { 

 ?>
<input type="hidden" name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) . "\">" . $anticipos_pendientes . ""; ?>
<?php } else { ?>
<span id="id_read_on_anticipos_pendientes" class="sc-ui-readonly-anticipos_pendientes css_anticipos_pendientes_line" style="<?php echo $sStyleReadLab_anticipos_pendientes; ?>"><?php echo $this->form_encode_input($this->anticipos_pendientes); ?></span><span id="id_read_off_anticipos_pendientes" class="css_read_off_anticipos_pendientes" style="white-space: nowrap;<?php echo $sStyleReadInp_anticipos_pendientes; ?>">
 <input class="sc-js-input scFormObjectOdd css_anticipos_pendientes_obj" style="" id="id_sc_field_anticipos_pendientes" type=text name="anticipos_pendientes" value="<?php echo $this->form_encode_input($anticipos_pendientes) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipos_pendientes']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['anticipos_pendientes']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['anticipos_pendientes']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['anticipos_pendientes']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipos_pendientes_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipos_pendientes_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_dscto_excento']))
    {
        $this->nm_new_label['otros_dscto_excento'] = "Otros Dscto Excento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_dscto_excento = $this->otros_dscto_excento;
   if (!isset($this->nmgp_cmp_hidden['otros_dscto_excento']))
   {
       $this->nmgp_cmp_hidden['otros_dscto_excento'] = 'off';
   }
   $sStyleHidden_otros_dscto_excento = '';
   if (isset($this->nmgp_cmp_hidden['otros_dscto_excento']) && $this->nmgp_cmp_hidden['otros_dscto_excento'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_dscto_excento']);
       $sStyleHidden_otros_dscto_excento = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_dscto_excento = 'display: none;';
   $sStyleReadInp_otros_dscto_excento = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_dscto_excento']) && $this->nmgp_cmp_readonly['otros_dscto_excento'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_dscto_excento']);
       $sStyleReadLab_otros_dscto_excento = '';
       $sStyleReadInp_otros_dscto_excento = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_dscto_excento']) && $this->nmgp_cmp_hidden['otros_dscto_excento'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_dscto_excento" value="<?php echo $this->form_encode_input($otros_dscto_excento) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_dscto_excento_line" id="hidden_field_data_otros_dscto_excento" style="<?php echo $sStyleHidden_otros_dscto_excento; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_dscto_excento_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_dscto_excento_label"><span id="id_label_otros_dscto_excento"><?php echo $this->nm_new_label['otros_dscto_excento']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_dscto_excento"]) &&  $this->nmgp_cmp_readonly["otros_dscto_excento"] == "on") { 

 ?>
<input type="hidden" name="otros_dscto_excento" value="<?php echo $this->form_encode_input($otros_dscto_excento) . "\">" . $otros_dscto_excento . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_dscto_excento" class="sc-ui-readonly-otros_dscto_excento css_otros_dscto_excento_line" style="<?php echo $sStyleReadLab_otros_dscto_excento; ?>"><?php echo $this->form_encode_input($this->otros_dscto_excento); ?></span><span id="id_read_off_otros_dscto_excento" class="css_read_off_otros_dscto_excento" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_dscto_excento; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_dscto_excento_obj" style="" id="id_sc_field_otros_dscto_excento" type=text name="otros_dscto_excento" value="<?php echo $this->form_encode_input($otros_dscto_excento) ?>"
 size=20 alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_dscto_excento']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_dscto_excento']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_dscto_excento']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_dscto_excento']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_dscto_excento_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_dscto_excento_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['dscto_condicionado'] = "Dscto Condicionado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_condicionado = $this->dscto_condicionado;
   if (!isset($this->nmgp_cmp_hidden['dscto_condicionado']))
   {
       $this->nmgp_cmp_hidden['dscto_condicionado'] = 'off';
   }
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

    <TD class="scFormDataOdd css_dscto_condicionado_line" id="hidden_field_data_dscto_condicionado" style="<?php echo $sStyleHidden_dscto_condicionado; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_condicionado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_condicionado_label"><span id="id_label_dscto_condicionado"><?php echo $this->nm_new_label['dscto_condicionado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_condicionado"]) &&  $this->nmgp_cmp_readonly["dscto_condicionado"] == "on") { 

 ?>
<input type="hidden" name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado) . "\">" . $dscto_condicionado . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_condicionado" class="sc-ui-readonly-dscto_condicionado css_dscto_condicionado_line" style="<?php echo $sStyleReadLab_dscto_condicionado; ?>"><?php echo $this->form_encode_input($this->dscto_condicionado); ?></span><span id="id_read_off_dscto_condicionado" class="css_read_off_dscto_condicionado" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_condicionado; ?>">
 <input class="sc-js-input scFormObjectOdd css_dscto_condicionado_obj" style="" id="id_sc_field_dscto_condicionado" type=text name="dscto_condicionado" value="<?php echo $this->form_encode_input($dscto_condicionado) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_condicionado']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_condicionado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_condicionado']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_condicionado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_condicionado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_condicionado_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['dpp_porcentaje'] = "Dpp Porcentaje";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dpp_porcentaje = $this->dpp_porcentaje;
   if (!isset($this->nmgp_cmp_hidden['dpp_porcentaje']))
   {
       $this->nmgp_cmp_hidden['dpp_porcentaje'] = 'off';
   }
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

    <TD class="scFormDataOdd css_dpp_porcentaje_line" id="hidden_field_data_dpp_porcentaje" style="<?php echo $sStyleHidden_dpp_porcentaje; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_porcentaje_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_porcentaje_label"><span id="id_label_dpp_porcentaje"><?php echo $this->nm_new_label['dpp_porcentaje']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp_porcentaje"]) &&  $this->nmgp_cmp_readonly["dpp_porcentaje"] == "on") { 

 ?>
<input type="hidden" name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) . "\">" . $dpp_porcentaje . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp_porcentaje" class="sc-ui-readonly-dpp_porcentaje css_dpp_porcentaje_line" style="<?php echo $sStyleReadLab_dpp_porcentaje; ?>"><?php echo $this->form_encode_input($this->dpp_porcentaje); ?></span><span id="id_read_off_dpp_porcentaje" class="css_read_off_dpp_porcentaje" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp_porcentaje; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_porcentaje_obj" style="" id="id_sc_field_dpp_porcentaje" type=text name="dpp_porcentaje" value="<?php echo $this->form_encode_input($dpp_porcentaje) ?>"
 size=11 alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp_porcentaje']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp_porcentaje']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp_porcentaje']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_porcentaje_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_porcentaje_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_dpp_porcentaje_dumb = ('' == $sStyleHidden_dpp_porcentaje) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dpp_porcentaje_dumb" style="<?php echo $sStyleHidden_dpp_porcentaje_dumb; ?>"></TD>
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
    if (!isset($this->nm_new_label['doc']))
    {
        $this->nm_new_label['doc'] = "Archivo (Tamaño máx. 2M)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $doc = $this->doc;
   $sStyleHidden_doc = '';
   if (isset($this->nmgp_cmp_hidden['doc']) && $this->nmgp_cmp_hidden['doc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['doc']);
       $sStyleHidden_doc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_doc = 'display: none;';
   $sStyleReadInp_doc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['doc']) && $this->nmgp_cmp_readonly['doc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['doc']);
       $sStyleReadLab_doc = '';
       $sStyleReadInp_doc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['doc']) && $this->nmgp_cmp_hidden['doc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="doc" value="<?php echo $this->form_encode_input($doc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_doc_line" id="hidden_field_data_doc" style="<?php echo $sStyleHidden_doc; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_doc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_doc_label"><span id="id_label_doc"><?php echo $this->nm_new_label['doc']; ?></span></span><br><span id="id_sc_mucontrol_doc">
<span class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_add_files'] ?></span>
 <input type="file" title="<?php echo $this->Ini->Nm_lang['lang_add_files'] ?>" name="doc[]" id="id_sc_field_doc" multiple  />
</span>
<span title="<?php echo $this->Ini->Nm_lang['lang_start_upload'] ?>" class="btn btn-primary start fileinput-button-padding scButton_default scButtonMultiUploadSend" id="id_sc_submit_doc">
 <span><?php echo $this->Ini->Nm_lang['lang_start_upload'] ?></span>
</span>
</span>
<br style="clear: both" />
<div id="id_sc_upload_done_doc">
<?php
if (isset($GLOBALS['erro_incl']) && 1 == $GLOBALS['erro_incl'] && isset($this->ul_info_doc) && '' != $this->ul_info_doc)
{
    $aTmpUploads = explode('@scl@', $this->ul_info_doc);
    foreach ($aTmpUploads as $i => $aTmpUploadInfo)
    {
        $aTmpUploadParts = explode('@sci@', $aTmpUploadInfo);
?>
<table id='id_sc_fileok_doc_<?php echo $i + 1; ?>' style='border-collapse: collapse; border-width: 0'><tr><td style='padding: 0'><img src='<?php echo $this->Ini->path_icones; ?>/<?php echo $this->Ini->Img_mupload_finished; ?>' style='border-width: 0' title='<?php echo $this->Ini->Nm_lang['lang_upload_completed'] ?>' /></td><td class='sc_ui_mu_status_doc' style='padding: 1px 5px 1px 2px; white-space: nowrap'><?php echo $aTmpUploadParts[1]; ?>&nbsp;<a href='javascript:scJQMultiUploadCancel_doc("<?php echo $i + 1; ?>")'><img src='<?php echo $this->Ini->path_icones ?>/scriptcase__NM__trash.gif' style='border-width: 0; vertical-align: middle'></a></td><td style='padding: 1px 5px'><?php echo $this->Ini->Nm_lang['lang_errm_mu_complete'] ?></td></tr></table></div>
<?php
    }
}
?>
</div>
<div id="id_sc_upload_todo_doc"></div>
<div id="id_sc_dragdrop_doc" class="scFormDataDragNDrop"><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragfile'] ?></div>
<input type="hidden" name="ul_info_doc" />
<div id="id_img_loader_doc" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_doc" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /><div id="id_sc_loaded_doc"><?php if (isset($this->NM_ajax_info['fldList']['doc']['mulHtml'])) { echo $this->NM_ajax_info['fldList']['doc']['mulHtml']; } ?></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </td></tr></table>
   </tr>
</TABLE></div><!-- bloco_f -->
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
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
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form__tmp_causa_doc_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form__tmp_causa_doc_mob");
 parent.scAjaxDetailHeight("form__tmp_causa_doc_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form__tmp_causa_doc_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form__tmp_causa_doc_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['sc_modal'])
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
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-1").length && $("#sc_b_upd_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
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
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			document.F6.action='<?php echo $nm_url_saida; ?>'; document.F6.submit(); return false;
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
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form__tmp_causa_doc_mob']['buttonStatus'] = $this->nmgp_botoes;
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
