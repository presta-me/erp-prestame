<form name="F2" method=post 
               action="./" 
               target="_self"> 
<input type="hidden" name="id" value="<?php echo $this->form_encode_input($this->nmgp_dados_form['id']); ?>">
<input type="hidden" name="nm_form_submit" value="1">
<input type="hidden" name="nmgp_opcao" value="">
<input type="hidden" name="master_nav" value="off">
<input type="hidden" name="sc_ifr_height" value="">
<input type="hidden" name="nmgp_parms" value=""/>
<input type="hidden" name="nmgp_ordem" value=""/>
<input type="hidden" name="nmgp_clone" value=""/>
<input type="hidden" name="nmgp_arg_dyn_search" value=""/>
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
</form> 
<form name="F3" method="post" 
                  target="_self"> 
  <input type="hidden" name="nmgp_chave" value=""/>
  <input type="hidden" name="nmgp_opcao" value=""/>
  <input type="hidden" name="nmgp_ordem" value=""/>
  <input type="hidden" name="nmgp_chave_det" value=""/>
  <input type="hidden" name="nmgp_quant_linhas" value=""/>
  <input type="hidden" name="nmgp_url_saida" value=""/>
  <input type="hidden" name="nmgp_parms" value=""/>
  <input type="hidden" name="nmgp_outra_jan" value=""/>
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="F5" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="nmgp_opcao" value="<?php if ($this->nm_Start_new) {echo "ini";} else {echo "igual";}?>"/>
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['parms']); ?>"/>
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="F6" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="FCAP" action="" method="post" target="_blank"> 
  <input type="hidden" name="SC_lig_apl_orig" value="form_hotel_checkin"/>
  <input type="hidden" name="nmgp_parms" value=""> 
  <input type="hidden" name="nmgp_outra_jan" value="true"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
</form> 
<div id="id_div_process" style="display: none; margin: 10px; whitespace: nowrap" class="scFormProcessFixed"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_div_process_block" style="display: none; margin: 10px; whitespace: nowrap"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_fatal_error" class="scFormLabelOdd" style="display: none; position: absolute"></div>
<script type="text/javascript"> 
<?php
  $JsonVarLiga = new Services_JSON();
?> 
<?php
  if (isset($this->nm_mens_alert) && !empty($this->nm_mens_alert))
  {
      foreach ($this->nm_mens_alert as $i_alert => $mensagem)
      {
          $alertParams = isset($this->nm_params_alert[$i_alert]) ? $this->sc_ajax_alert_params($this->nm_params_alert[$i_alert]) : array();
          $jsonParams  = json_encode($alertParams);
          echo "scJs_alert('" . html_entity_decode($mensagem, ENT_COMPAT, $_SESSION['scriptcase']['charset']) . "', null, $jsonParams);";
          echo "sc_userSweetAlertDisplayed = true;";
      }
  }
?> 
function sc_btn_agregar_habit()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_agregar_habit(); }, 500);
      return;
    }
    scJs_confirm("<?php echo html_entity_decode('¿Seguro que desea realizar está operación?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_agregar_habit_ok, sc_btn_agregar_habit_cancel)
}
function sc_btn_agregar_habit_cancel()
{
}
function sc_btn_agregar_habit_ok()
{
    do_ajax_form_hotel_checkin_event_scajaxbutton_agregar_habit_onclick();
}
function sc_btn_agregar_consumo()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_agregar_consumo(); }, 500);
      return;
    }
    scJs_confirm("<?php echo html_entity_decode('¿Seguro que desea realizar está operación?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_agregar_consumo_ok, sc_btn_agregar_consumo_cancel)
}
function sc_btn_agregar_consumo_cancel()
{
}
function sc_btn_agregar_consumo_ok()
{
    do_ajax_form_hotel_checkin_event_scajaxbutton_agregar_consumo_onclick();
}
function sc_btn_agregar_anticipo()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_agregar_anticipo(); }, 500);
      return;
    }
    scJs_confirm("<?php echo html_entity_decode('¿Seguro que desea realizar está operación?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_agregar_anticipo_ok, sc_btn_agregar_anticipo_cancel)
}
function sc_btn_agregar_anticipo_cancel()
{
}
function sc_btn_agregar_anticipo_ok()
{
    do_ajax_form_hotel_checkin_event_scajaxbutton_agregar_anticipo_onclick();
}
var var_btn_documento_checkin_id = "<?php echo $this->form_encode_input($this->nmgp_dados_form['id']); ?>";
function sc_btn_documento()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_documento(); }, 500);
      return;
    }
    sc_btn_documento_ok();
}
function sc_btn_documento_cancel()
{
}
function sc_btn_documento_ok()
{
  nm_gp_submit('<?php echo $this->Ini->link_hotel_checkin_pdf; ?>', '<?php echo $this->nm_location; ?>', '<?php echo "checkin_id*scin' + var_btn_documento_checkin_id + '*scoutin_dest*scin1*scout"; ?>', '', '_blank', '0', '0', 'hotel_checkin_pdf');
}
var Crtl_btn_btn_checkout = false;
function sc_btn_btn_checkout()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_btn_checkout(); }, 500);
      return;
    }
    if (Crtl_btn_btn_checkout) {return;}
    scJs_confirm("<?php echo html_entity_decode('¿Seguro que desea realizar esta acción? Verifique todo el estado del CHECK-IN antes de continuar.', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_btn_checkout_ok, sc_btn_btn_checkout_cancel)
}
function sc_btn_btn_checkout_cancel()
{
}
function sc_btn_btn_checkout_ok()
{
    Crtl_btn_btn_checkout = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?btn_checkout?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
var Crtl_btn_btn_reactivar_chk = false;
function sc_btn_btn_reactivar_chk()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_btn_reactivar_chk(); }, 500);
      return;
    }
    if (Crtl_btn_btn_reactivar_chk) {return;}
    scJs_confirm("<?php echo html_entity_decode('¿Está seguro que desea reactivar este CHECK-IN?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_btn_reactivar_chk_ok, sc_btn_btn_reactivar_chk_cancel)
}
function sc_btn_btn_reactivar_chk_cancel()
{
}
function sc_btn_btn_reactivar_chk_ok()
{
    Crtl_btn_btn_reactivar_chk = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?btn_reactivar_chk?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
function sc_btn_dividir_habit()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_dividir_habit(); }, 500);
      return;
    }
    scJs_confirm("<?php echo html_entity_decode('¿Seguro que desea continuar?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_dividir_habit_ok, sc_btn_dividir_habit_cancel)
}
function sc_btn_dividir_habit_cancel()
{
}
function sc_btn_dividir_habit_ok()
{
    do_ajax_form_hotel_checkin_event_scajaxbutton_dividir_habit_onclick();
}
 NM_tp_critica(1);
Tab_lig_apls    = new Array();
Tab_lig_init    = new Array();
Tab_lig_Type    = new Array();
Tab_lig_lab     = new Array();
Tab_lig_hint    = new Array();
Tab_lig_img_on  = new Array();
Tab_lig_img_off = new Array();
<?php
if (!empty($this->Ini->Init_apl_lig))
{
    $ix = 0;
    foreach ($this->Ini->Init_apl_lig as $apls_name => $apls_parm)
    {
        echo "   Tab_lig_apls[" . $ix . "] = '" . $apls_name . "';\r\n";
        echo "   Tab_lig_init['" . $apls_name . "'] = '" . $apls_parm['ini'] . "';\r\n";
        echo "   Tab_lig_Type['" . $apls_name . "'] = '" . $apls_parm['type'] . "';\r\n";
        echo "   Tab_lig_lab['" . $apls_name . "'] = '" . $apls_parm['lab'] . "';\r\n";
        echo "   Tab_lig_hint['" . $apls_name . "'] = '" . $apls_parm['hint'] . "';\r\n";
        echo "   Tab_lig_img_on['" . $apls_name . "'] = '" . $apls_parm['img_on'] . "';\r\n";
        echo "   Tab_lig_img_off['" . $apls_name . "'] = '" . $apls_parm['img_off'] . "';\r\n";
        $ix++;
    }
}
?>
function nm_gp_submit(apl_lig, apl_saida, parms, opc, target, modal_h, modal_w, apl_name) 
{ 
   var sob_iframe = '';
<?php 
if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['embutida_form']) {
    echo "   sob_iframe += 'parent.';\r\n";
}
if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['run_iframe'] == "R") {
    echo "   sob_iframe += 'parent.';\r\n";
}
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['sc_modal']) {
    echo "   sob_iframe += 'parent.';\r\n";
}
?>
   eval ("var func_menu_aba = " + sob_iframe + "parent.createIframe"); 
   if (apl_name != null && apl_name != '' && typeof func_menu_aba === 'function') 
   { 
       for (i = 0; i < Tab_lig_apls.length; i++)
       {
           if (Tab_lig_apls[i] == apl_name)
           {
               parms = parms.replace(/\?#\?/g, "*scin"); 
               parms = parms.replace(/\?@\?/g, "*scout"); 
               apl_lig += '?nmgp_parms=' + parms + '&nm_run_menu=1&nmgp_opcao=' + opc + Tab_lig_init[apl_name];
               func_menu_aba(apl_name, Tab_lig_lab[apl_name], Tab_lig_hint[apl_name], Tab_lig_img_on[apl_name], Tab_lig_img_off[apl_name], apl_lig, Tab_lig_Type[apl_name]);
               return;
           }
       }
   }
   if (target == 'modal') 
   {
       par_modal = '?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page) ?>&script_case_session=<?php echo $this->form_encode_input(session_id()) ?>&nmgp_outra_jan=true&nmgp_url_saida=modal';
       if (opc != null && opc != '') 
       {
           par_modal += '&nmgp_opcao=grid';
       }
       if (parms != null && parms != '') 
       {
           par_modal += '&nmgp_parms=' + parms;
       }
<?php
  if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['where_detal']))
  {
?>  
       parent.tb_show('', apl_lig + par_modal + '&TB_iframe=true&modal=true&height=' + modal_h + '&width=' + modal_w, '');
<?php
  }
  else
  {
?>  
       tb_show('', apl_lig + par_modal + '&TB_iframe=true&modal=true&height=' + modal_h + '&width=' + modal_w, '');
<?php
  }
?>  
       return;
   }
   document.F3.target               = "_self"; 
   document.F3.action               = apl_lig  ;
   if (opc != null && opc != "") 
   {
       document.F3.nmgp_opcao.value = "grid" ;
   }
   else
   {
       document.F3.nmgp_opcao.value = "" ;
   }
   if (target != null && target == '_blank') 
   {
       document.F3.nmgp_outra_jan.value = "true" ;
       document.F3.target           = target; 
   }
   document.F3.nmgp_url_saida.value = apl_saida ;
   document.F3.nmgp_parms.value     = parms ;
   document.F3.submit() ;
} 

function sc_inline_form(seqRow, keyParams, width, height)
{
  var callParams = "", i, listParams = keyParams.split(",");
  for (i = 0; i < listParams.length; i++)
  {
    callParams += listParams[i] + "*scin" + $("#id_sc_field_" + listParams[i] + seqRow).val() + "*scout";
  }
  nm_gp_submit('<?php echo $this->Ini->link_form_hotel_checkin_inline ?>', '<?php echo $this->nm_location ?>', 'NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_atualiz*scinok*scoutsc_inline_call*scinY*scoutsc_seq_row*scin' + seqRow + '*scout' + callParams, '', 'modal', height, width);
}

function scInlineFormReceive(oResponse, iLine)
{
  var i;
  oResp = oResponse;
  if (oResp["fldList"])
  {
    for (i = 0; i < oResp["fldList"].length; i++)
    {
      oResp["fldList"][i].fldName += iLine;
    }
  }
  scAjaxSetFields(false);
  scAjaxSetVariables();
  scAjaxRedir();
}


function scInlineFormSend()
{
  return false;
}

function nm_move(x, y, z) 
{ 
    if (Nm_Proc_Atualiz)
    {
        return;
    }
    if (("inicio" == x || "retorna" == x) && "S" != Nav_permite_ret)
    {
        return;
    }
    if (("avanca" == x || "final" == x) && "S" != Nav_permite_ava)
    {
        return;
    }
    document.F2.nmgp_opcao.value = x; 
    document.F2.nmgp_ordem.value = y; 
    document.F2.nmgp_clone.value = "";
    if ("apl_detalhe" == x)
    {
        document.F2.nmgp_opcao.value = 'igual'; 
        document.F2.master_nav.value = 'on'; 
        if (z)
        {
            document.F2.sc_ifr_height.value = z;
        }
        document.F2.submit();
        return;
    }
    if ("clone" == x)
    {
        x = "novo";
        document.F2.nmgp_clone.value = "S";
        document.F2.nmgp_opcao.value = x; 
    }
    if ("novo" == x || "edit_novo" == x)
    {
<?php
       $NM_parm_ifr = (isset($NM_run_iframe) && $NM_run_iframe == 1) ? "NM_run_iframe?#?1?@?" : "";
?>
        document.F2.nmgp_parms.value = "<?php echo $NM_parm_ifr ?>";
        document.F2.submit();
    }
    else
    {
        do_ajax_form_hotel_checkin_navigate_form();
    }
} 
var sc_mupload_ok = true;
var Nm_submit_ok = true; 
function nm_atualiza(x, y) 
{ 
    if ("incluir" == x) {
        scForm_insert(x, y);
        return;
    }
    if ("alterar" == x) {
        scForm_update(x, y);
        return;
    }
    if ("excluir" == x) {
        scForm_delete(x, y);
        return;
    }
    if ("recarga_mobile" == x) {
        scForm_refreshMobile(x, y);
        return;
    }
    if ("muda_form" == x) {
        scForm_changeForm(x, y);
        return;
    }
<?php 
    if (isset($this->Refresh_aba_menu)) 
    {
?>
        parent.Tab_refresh['<?php echo $this->Refresh_aba_menu ?>'] = "S";
<?php 
    }
?>
    if (!sc_mupload_ok)
    {
        if (!confirm("<?php echo $this->Ini->Nm_lang['lang_errm_muok'] ?>"))
        {
            return;
        }
        sc_mupload_ok = true;
    }
    Nm_submit_ok = true; 
    if (Nm_Proc_Atualiz)
    {
        return;
    }
    if (!scAjaxDetailProc())
    {
        return;
    }
<?php
    $NM_parm_ifr = (isset($NM_run_iframe) && $NM_run_iframe == 1) ? "NM_run_iframe?#?1?@?" : "";
?>
    document.F1.nmgp_parms.value = "<?php echo $NM_parm_ifr ?>";
    document.F1.target = "_self";
    if (x == "muda_form") 
    { 
       document.F1.nmgp_num_form.value = y; 
    } 
    if (x == "incluir") 
    { 
       if (confirm ("¿SEGURO QUE DESEA GUARDAR ESTE REGISTRO?  VERIFIQUE TODA SU INFORMACIÓN ANTES DE GUARDARLA."))  
       { }
       else 
       { 
          return; 
       } 
    } 
    if (x == "alterar") 
    { 
       if (confirm ("¿SEGURO QUE DESEA ACTUALIZAR ESTE REGISTRO? VERIFIQUE TODA SU INFORMACIÓN ANTES DE GUARDARLA."))  
       { }
       else 
       { 
          return; 
       } 
    } 
    if (x == "excluir") 
    { 
       if (confirm ("¿SEGURO QUE DESEA ELIMINAR ESTE REGISTRO? ESTA ACCIÓN NO SE PUEDE DESHACER."))  
       { 
           scAjaxProcOn();
           document.F1.nmgp_opcao.value = x; 
           document.F1.submit(); 
       } 
       else 
       { 
          return; 
       } 
    } 
    else 
    { 
       document.F1.nmgp_opcao.value = x; 
       if ("incluir" == x || "muda_form" == x || "recarga" == x || "recarga_mobile" == x)
       {
           scAjaxProcOn();
           Nm_Proc_Atualiz = true;
           document.F1.submit();
       }
       else
       {
           Nm_Proc_Atualiz = true;
           do_ajax_form_hotel_checkin_submit_form();
       }
    } 
    if (Nm_submit_ok)
    { 
        Nm_Proc_Atualiz = true;
    } 
} 

<?php
$NM_parm_ifr = (isset($NM_run_iframe) && $NM_run_iframe == 1) ? "NM_run_iframe?#?1?@?" : "";
?>
function scForm_cancel() {
	return;
}
function scForm_insert(x, y) {
	if (!scForm_initSubmit(x, y)) { return; }
	scForm_checkMultiUpload(function() { scForm_insert_prepare(x, y); }, scForm_cancel);
} // scForm_insert

function scForm_update(x, y) {
	if (!scForm_initSubmit(x, y)) { return; }
	scForm_checkMultiUpload(function() { scForm_update_prepare(x, y); }, scForm_cancel);
} // scForm_update

function scForm_delete(x, y) {
	if (!scForm_initSubmit(x, y)) { return; }
	scForm_checkMultiUpload(function() { scForm_delete_prepare(x, y); }, scForm_cancel);
} // scForm_delete

function scForm_refreshMobile(x, y) {
	if (!scForm_initSubmit(x, y)) { return; }
	scForm_checkMultiUpload(function() { scForm_refreshMobile_prepare(x, y); }, scForm_cancel);
} // scForm_refreshMobile

function scForm_changeForm(x, y) {
	if (!scForm_initSubmit(x, y)) { return; }
	scForm_checkMultiUpload(function() { scForm_changeForm_prepare(x, y); }, scForm_cancel);
} // scForm_changeForm

function scForm_insert_prepare(x, y) {
	scForm_general_prepare(x, y);
	scForm_confirmInsert_single(function() { scForm_submit_single(x); }, scForm_cancel);
} // scForm_insert_prepare

function scForm_update_prepare(x, y) {
	scForm_general_prepare(x, y);
	scForm_confirmUpdate_single(function() { scForm_submit_single(x); }, scForm_cancel);
} // scForm_update_prepare

function scForm_delete_prepare(x, y) {
	scForm_general_prepare(x, y);
	scForm_confirmDelete(function() { scForm_delete_submit(x); }, scForm_cancel);
} // scForm_delete_prepare

function scForm_refreshMobile_prepare(x, y) {
	scForm_general_prepare(x, y);
	scForm_submit_single(x);
} // scForm_refreshMobile_prepare

function scForm_changeForm_prepare(x, y) {
	scForm_general_prepare(x, y);
	scForm_submit_single(x);
} // scForm_changeForm_prepare

function scForm_delete_submit(x) {
    scAjaxProcOn();
	document.F1.nmgp_opcao.value = x;
	document.F1.submit();
}

function scForm_general_prepare(x, y) {
	sc_mupload_ok = true;
	if (false === scForm_onSubmit(x)) {
		return;
	}
	scForm_setFormValues(x, y);
	scForm_packMultiSelect_single();
} // scForm_general_prepare

function scForm_initSubmit(x, y) {
<?php
if (isset($this->Refresh_aba_menu)) {
?>
	parent.Tab_refresh["<?php echo $this->Refresh_aba_menu ?>"] = "S";
<?php
}
?>

	Nm_submit_ok = true;
	if (Nm_Proc_Atualiz) {
		return false;
	}
	if (!scAjaxDetailProc()) {
		return false;
	}

	return true;
} // scForm_initSubmit


function scForm_checkMultiUpload(callbackOk, callbackCancel) {
	if (!sc_mupload_ok) {
		scJs_confirm("<?php echo $this->Ini->Nm_lang['lang_errm_muok'] ?>", callbackOk, callbackCancel);
	}
	else {
		callbackOk();
	}
} // scForm_checkMultiUpload

function scForm_onSubmit(x) {
	return true;
} // scForm_onSubmit

function scForm_setFormValues(x, y) {
	document.F1.nmgp_parms.value = "<?php echo $NM_parm_ifr ?>";
	document.F1.target = "_self";
	if (x == "muda_form") {
		document.F1.nmgp_num_form.value = y;
	}
} // scForm_setFormValues

function scForm_packMultiSelect_single() {
} //scForm_packMultiSelect_single

function scForm_packMultiSelect_multi() {
	NM_count_mult = document.F1.sc_contr_vert.value;
} // scForm_packMultiSelect_multi

function scForm_packSignature_single() {
} // scForm_packSignature_single

function scForm_packSignature_multi() {
	NM_count_mult = document.F1.sc_contr_vert.value;
} // scForm_packSignature_multi

function scForm_confirmDelete(callbackOk, callbackCancel) {
	scJs_confirm("¿SEGURO QUE DESEA ELIMINAR ESTE REGISTRO? ESTA ACCIÓN NO SE PUEDE DESHACER.", callbackOk, callbackCancel);
} // scForm_confirmDelete

function scForm_confirmInsert_single(callbackOk, callbackCancel) {
	scJs_confirm("¿SEGURO QUE DESEA GUARDAR ESTE REGISTRO?  VERIFIQUE TODA SU INFORMACIÓN ANTES DE GUARDARLA.", callbackOk, callbackCancel);
} // scForm_confirmInsert_single

function scForm_confirmUpdate_single(callbackOk, callbackCancel) {
	scJs_confirm("¿SEGURO QUE DESEA ACTUALIZAR ESTE REGISTRO? VERIFIQUE TODA SU INFORMACIÓN ANTES DE GUARDARLA.", callbackOk, callbackCancel);
} // scForm_confirmUpdate_single

function scForm_submit_control(x) {
	document.F1.nmgp_opcao.value = x;
	document.F1.submit();
	if (Nm_submit_ok) {
		Nm_Proc_Atualiz = true;
	}
} // scForm_submit_control

function scForm_submit_single(x) {
	if (x != "excluir")
	{
		document.F1.nmgp_opcao.value = x;
		if ("incluir" == x || "muda_form" == x || "recarga" == x || "recarga_mobile" == x) {
            scAjaxProcOn();
			Nm_Proc_Atualiz = true;
			document.F1.submit();
		}
		else {
			Nm_Proc_Atualiz = true;
			do_ajax_form_hotel_checkin_submit_form();
		}
	}
	if (Nm_submit_ok) {
		Nm_Proc_Atualiz = true;
	}
} // scForm_submit_single

function nm_mostra_img(imagem, altura, largura)
{
    tb_show('', imagem, '');
}
function nm_recarga_form(nm_ult_ancora, nm_ult_page) 
{ 
    document.F1.target = "_self";
    document.F1.nmgp_parms.value = "";
    document.F1.nmgp_ancora.value= nm_ult_page; 
    document.F1.nmgp_ancora.value= nm_ult_page; 
    document.F1.nmgp_opcao.value= "recarga"; 
    document.F1.action += "#" +  nm_ult_ancora;
    document.F1.submit(); 
} 
function nm_link_url(Sc_url)
{
    if (Sc_url.substr(0, 7) != 'http://' && Sc_url.substr(0, 8) != 'https://')
    {
        Sc_url = 'http://' + Sc_url;
    }
    return Sc_url;
}
function sc_trim(str, chars) {
        return sc_ltrim(sc_rtrim(str, chars), chars);
}
function sc_ltrim(str, chars) {
        chars = chars || "\\s";
        return str.replace(new RegExp("^[" + chars + "]+", "g"), "");
}
function sc_rtrim(str, chars) {
        chars = chars || "\\s";
        return str.replace(new RegExp("[" + chars + "]+$", "g"), "");
}
var hasJsFormOnload = true;
function sc_form_onload()
{
   nm_field_disabled("cl_nombre=disabled;cl_direccion=disabled;cl_email=disabled;cl_telefono=disabled", "");
   nm_field_disabled("serial=disabled", "I");
   nm_field_disabled("ch_seguro_hotel=disabled", "U");
   
}
function sc_exib_ocult_pag(N_pagina)
{
    document.getElementById('form_hotel_checkin_form0').style.width='1px';
    document.getElementById('form_hotel_checkin_form0').style.height='0px';
    document.getElementById('form_hotel_checkin_form0').style.display='none';
    document.getElementById('form_hotel_checkin_form0').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form1').style.width='1px';
    document.getElementById('form_hotel_checkin_form1').style.height='0px';
    document.getElementById('form_hotel_checkin_form1').style.display='none';
    document.getElementById('form_hotel_checkin_form1').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form2').style.width='1px';
    document.getElementById('form_hotel_checkin_form2').style.height='0px';
    document.getElementById('form_hotel_checkin_form2').style.display='none';
    document.getElementById('form_hotel_checkin_form2').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form3').style.width='1px';
    document.getElementById('form_hotel_checkin_form3').style.height='0px';
    document.getElementById('form_hotel_checkin_form3').style.display='none';
    document.getElementById('form_hotel_checkin_form3').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form4').style.width='1px';
    document.getElementById('form_hotel_checkin_form4').style.height='0px';
    document.getElementById('form_hotel_checkin_form4').style.display='none';
    document.getElementById('form_hotel_checkin_form4').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form5').style.width='1px';
    document.getElementById('form_hotel_checkin_form5').style.height='0px';
    document.getElementById('form_hotel_checkin_form5').style.display='none';
    document.getElementById('form_hotel_checkin_form5').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form6').style.width='1px';
    document.getElementById('form_hotel_checkin_form6').style.height='0px';
    document.getElementById('form_hotel_checkin_form6').style.display='none';
    document.getElementById('form_hotel_checkin_form6').style.overflow='scroll';
    document.getElementById('form_hotel_checkin_form7').style.width='1px';
    document.getElementById('form_hotel_checkin_form7').style.height='0px';
    document.getElementById('form_hotel_checkin_form7').style.display='none';
    document.getElementById('form_hotel_checkin_form7').style.overflow='scroll';
<?php
    if (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin']['pdf_view']) {
?>
    var emptyRecords = $("#sc-ui-empty-form");
    if (emptyRecords.length && emptyRecords.filter(":visible").length) {
      return;
    }
<?php
    }
?>
    document.getElementById(N_pagina).style.width='';
    document.getElementById(N_pagina).style.height='';
    document.getElementById(N_pagina).style.display='';
    document.getElementById(N_pagina).style.overflow='visible';
    sc_tab_pag(pag_ativa, 'scTabInactive');
    displayChange_page(pag_ativa.substr(23), 'off');
    pag_ativa = N_pagina;
    sc_tab_pag(pag_ativa, 'scTabActive');
    displayChange_page(pag_ativa.substr(23), 'on');
   if ("form_hotel_checkin_form1" == N_pagina) {
     scAjaxDetailHeight("form_hotel_chekin_habitaciones", "500");
    }
   if ("form_hotel_checkin_form2" == N_pagina) {
     scAjaxDetailHeight("form_hotel_acampannantes", "500");
    }
   if ("form_hotel_checkin_form3" == N_pagina) {
     scAjaxDetailHeight("form_hotel_objetos_valor", "500");
    }
   if ("form_hotel_checkin_form4" == N_pagina) {
     scAjaxDetailHeight("form_hotel_consumos", "500");
    }
   if ("form_hotel_checkin_form5" == N_pagina) {
     scAjaxDetailHeight("grid_hotel_chekin_restaurante", "500");
    }
   if ("form_hotel_checkin_form6" == N_pagina) {
     scAjaxDetailHeight("grid_hotel_anticipos", "500");
    }
   if ("form_hotel_checkin_form7" == N_pagina) {
     scAjaxDetailHeight("grid_hotel_checkin_totales", $($("#nmsc_iframe_liga_grid_hotel_checkin_totales")[0].contentWindow.document).innerHeight());
    }
}
function sc_tab_pag(N_pagina, C_class)
{
    if ('scTabActive' == C_class)
    {
        $("#id_" + N_pagina).removeClass("scTabInactive").addClass("scTabActive");
    }
    else
    {
        $("#id_" + N_pagina).removeClass("scTabActive").addClass("scTabInactive");
    }
}

function scCssFocus(oHtmlObj)
{
  if (navigator.userAgent && 0 < navigator.userAgent.indexOf("MSIE") && "select" == oHtmlObj.type.substr(0, 6))
    return;
  if ($(oHtmlObj).hasClass('sc-ui-pwd-toggle')) {
    $(oHtmlObj).addClass('scFormObjectFocusOddPwdInput')
               .addClass('scFormObjectFocusOddPwdText')
               .removeClass('scFormObjectOddPwdInput')
               .removeClass('scFormObjectOddPwdText');
    $(oHtmlObj).parent().addClass('scFormObjectFocusOddPwdBox')
                        .removeClass('scFormObjectOddPwdBox');
  } else {
    $(oHtmlObj).addClass('scFormObjectFocusOdd')
               .removeClass('scFormObjectOdd');
  }
}

function scCssBlur(oHtmlObj)
{
  if (navigator.userAgent && 0 < navigator.userAgent.indexOf("MSIE") && "select" == oHtmlObj.type.substr(0, 6))
    return;
  if ($(oHtmlObj).hasClass('sc-ui-pwd-toggle')) {
    $(oHtmlObj).addClass('scFormObjectOddPwdInput')
               .addClass('scFormObjectOddPwdText')
               .removeClass('scFormObjectFocusOddPwdInput')
               .removeClass('scFormObjectFocusOddPwdText');
    $(oHtmlObj).parent().addClass('scFormObjectOddPwdBox')
                        .removeClass('scFormObjectFocusOddPwdBox');
  } else {
    $(oHtmlObj).addClass('scFormObjectOdd')
               .removeClass('scFormObjectFocusOdd');
  }
}

 function nm_submit_cap(apl_dest, parms)
 {
    document.FCAP.action = apl_dest;
    document.FCAP.nmgp_parms.value = parms;
    window.open('','jan_cap','location=no,menubar=no,resizable,scrollbars,status=no,toolbar=no');
    document.FCAP.target = "jan_cap"; 
    document.FCAP.submit();
 }
</script> 
