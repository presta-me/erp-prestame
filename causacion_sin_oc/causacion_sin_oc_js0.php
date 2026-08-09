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
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc']['parms']); ?>"/>
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="F6" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="FCAP" action="" method="post" target="_blank"> 
  <input type="hidden" name="SC_lig_apl_orig" value="causacion_sin_oc"/>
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
      }
  }
?> 
var Crtl_btn_Finalizar = false;
function sc_btn_Finalizar()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_Finalizar(); }, 500);
      return;
    }
    if (Crtl_btn_Finalizar) {return;}
    scJs_confirm("<?php echo html_entity_decode('Seguro de Finalizar la Operación ? al Aceptar no se podra Modificar.', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_Finalizar_ok, sc_btn_Finalizar_cancel)
}
function sc_btn_Finalizar_cancel()
{
}
function sc_btn_Finalizar_ok()
{
    Crtl_btn_Finalizar = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?Finalizar?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
var Crtl_btn_salir = false;
function sc_btn_salir()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_salir(); }, 500);
      return;
    }
    if (Crtl_btn_salir) {return;}
    sc_btn_salir_ok();
}
function sc_btn_salir_cancel()
{
}
function sc_btn_salir_ok()
{
    Crtl_btn_salir = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?salir?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
var var_btn_imprimir_input_causacion = "<?php echo $this->form_encode_input($this->nmgp_dados_form['id']); ?>";
function sc_btn_imprimir()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_imprimir(); }, 500);
      return;
    }
    sc_btn_imprimir_ok();
}
function sc_btn_imprimir_cancel()
{
}
function sc_btn_imprimir_ok()
{
  nm_gp_submit('<?php echo $this->Ini->link_causacion_pdf; ?>', '<?php echo $this->nm_location; ?>', '<?php echo "input_causacion*scin' + var_btn_imprimir_input_causacion + '*scoutin_dest*scin1*scout"; ?>', '', '_blank', '0', '0', 'causacion_pdf');
}
function sc_btn_boton_prod()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_boton_prod(); }, 500);
      return;
    }
    sc_btn_boton_prod_ok();
}
function sc_btn_boton_prod_cancel()
{
}
function sc_btn_boton_prod_ok()
{
    do_ajax_causacion_sin_oc_event_scajaxbutton_boton_prod_onclick();
}
var Crtl_btn_doc_soporte = false;
function sc_btn_doc_soporte()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_doc_soporte(); }, 500);
      return;
    }
    if (Crtl_btn_doc_soporte) {return;}
    scJs_confirm("<?php echo html_entity_decode('Seguro de convertir en documento soporte ? al Aceptar no se podra Modificar.', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_doc_soporte_ok, sc_btn_doc_soporte_cancel)
}
function sc_btn_doc_soporte_cancel()
{
}
function sc_btn_doc_soporte_ok()
{
    Crtl_btn_doc_soporte = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?doc_soporte?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
function sc_btn_up_file()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_up_file(); }, 500);
      return;
    }
    sc_btn_up_file_ok();
}
function sc_btn_up_file_cancel()
{
}
function sc_btn_up_file_ok()
{
  tb_show('', '<?php echo $this->Ini->link_pruebamod_edit; ?>?script_case_init=<?php echo $this->Ini->sc_page; ?>&nmgp_url_saida=modal&nmgp_parms=<?php echo "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scoutsc_redir_insert*scinok*scout"; ?>&nmgp_outra_jan=true&TB_iframe=true&height=440&width=630&modal=true', '');
}
var Crtl_btn_envio_causa = false;
function sc_btn_envio_causa()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_envio_causa(); }, 500);
      return;
    }
    if (Crtl_btn_envio_causa) {return;}
    scJs_confirm("<?php echo html_entity_decode('Esta de enviar para finalizar ?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", sc_btn_envio_causa_ok, sc_btn_envio_causa_cancel)
}
function sc_btn_envio_causa_cancel()
{
}
function sc_btn_envio_causa_ok()
{
    Crtl_btn_envio_causa = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?envio_causa?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
var Crtl_btn_movimientos = false;
function sc_btn_movimientos()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_movimientos(); }, 500);
      return;
    }
    if (Crtl_btn_movimientos) {return;}
    sc_btn_movimientos_ok();
}
function sc_btn_movimientos_cancel()
{
}
function sc_btn_movimientos_ok()
{
    Crtl_btn_movimientos = true;
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?movimientos?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
 NM_tp_critica(1);
function nm_gp_submit(apl_lig, apl_saida, parms, opc, target, modal_h, modal_w, apl_name) 
{ 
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
  if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc']['where_detal']))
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
  nm_gp_submit('<?php echo $this->Ini->link_causacion_sin_oc_inline ?>', '<?php echo $this->nm_location ?>', 'NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_atualiz*scinok*scoutsc_inline_call*scinY*scoutsc_seq_row*scin' + seqRow + '*scout' + callParams, '', 'modal', height, width);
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
        do_ajax_causacion_sin_oc_navigate_form();
    }
} 
var sc_mupload_ok = true;
var Nm_submit_ok = true; 
function nm_atualiza(x, y) 
{ 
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
    if (x == "excluir") 
    { 
       if (confirm ("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_errm_remv'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"))  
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
           document.F1.ul_info_doc.value = scJQMultiUploadPrepare_doc();
           scAjaxProcOn();
           Nm_Proc_Atualiz = true;
           document.F1.submit();
       }
       else
       {
           Nm_Proc_Atualiz = true;
           do_ajax_causacion_sin_oc_submit_form();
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
	scJs_confirm("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_errm_remv'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>", callbackOk, callbackCancel);
} // scForm_confirmDelete

function scForm_confirmInsert_single(callbackOk, callbackCancel) {
	callbackOk();
} // scForm_confirmInsert_single

function scForm_confirmUpdate_single(callbackOk, callbackCancel) {
	callbackOk();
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
			document.F1.ul_info_doc.value = scJQMultiUploadPrepare_doc();
            scAjaxProcOn();
			Nm_Proc_Atualiz = true;
			document.F1.submit();
		}
		else {
			Nm_Proc_Atualiz = true;
			do_ajax_causacion_sin_oc_submit_form();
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
var scDlChk;
var scDlTOut;
function nm_mostra_doc(campo1, campo2, campo3)
{
    while (campo2.lastIndexOf("&") != -1)
    {
       campo2 = campo2.replace("&" , "**Ecom**");
    }
    while (campo2.lastIndexOf("#") != -1)
    {
       campo2 = campo2.replace("#" , "**Jvel**");
    }
    while (campo2.lastIndexOf("+") != -1)
    {
       campo2 = campo2.replace("+" , "**Plus**");
    }
    while (campo2.lastIndexOf("+") != -1)
    {
       campo2 = campo2.replace("%" , "**Perc**");
    }
    scDlChk = setTimeout(function() { sc_check_for_download(); }, 1000);
    scDlTOut = setTimeout(function() { clearTimeout(scDlChk); }, 10000);
    NovaJanela = window.open ("causacion_sin_oc_doc.php?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page); ?>&nm_cod_doc=" + campo1 + "&nm_nome_doc=" + encodeURIComponent(campo2) + "&nm_cod_apl=" + campo3, "sc_name_download_iframe", "resizable, scrollbars");
}
function sc_check_for_download()
{
    if (scDlChk) {
        clearTimeout(scDlChk);
    }
    var ifrContent = $("#sc-id-download-iframe").contents().find("body").html();
    if ("" == ifrContent) {
        scDlChk = setTimeout(function() { sc_check_for_download() }, 1000);
    }
    else {
        _scAjaxShowMessage({title: "", message: ifrContent, isModal: false, timeout: null, showButton: true, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: false, toastPos: ""});
        clearTimeout(scDlTOut);
    }
}
function lookup_ccostos(campo)
{
   dados  = document.F1.ccostos.value;
   jsrsExecute("<?php  echo $this->Ini->path_link . SC_dir_app_name('causacion_sin_oc')?>/causacion_sin_oc.php?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page); ?>&nmgp_opcao=lookup", recebe_ccostos, "ccostos", dados, false);
}
function recebe_ccostos(string)
{
   document.getElementById('id_lookup_ccostos').innerHTML = string;
}
<?php 
   if ($this->nmgp_opcao == "novo")
   {
   }
?>
var hasJsFormOnload = true;
function sc_form_onload()
{
   nm_field_disabled("compras_multisede=disabled;estado=disabled", "U");
   
}
function sc_exib_ocult_pag(N_pagina)
{
    document.getElementById('causacion_sin_oc_form0').style.width='1px';
    document.getElementById('causacion_sin_oc_form0').style.height='0px';
    document.getElementById('causacion_sin_oc_form0').style.display='none';
    document.getElementById('causacion_sin_oc_form0').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form1').style.width='1px';
    document.getElementById('causacion_sin_oc_form1').style.height='0px';
    document.getElementById('causacion_sin_oc_form1').style.display='none';
    document.getElementById('causacion_sin_oc_form1').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form2').style.width='1px';
    document.getElementById('causacion_sin_oc_form2').style.height='0px';
    document.getElementById('causacion_sin_oc_form2').style.display='none';
    document.getElementById('causacion_sin_oc_form2').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form3').style.width='1px';
    document.getElementById('causacion_sin_oc_form3').style.height='0px';
    document.getElementById('causacion_sin_oc_form3').style.display='none';
    document.getElementById('causacion_sin_oc_form3').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form4').style.width='1px';
    document.getElementById('causacion_sin_oc_form4').style.height='0px';
    document.getElementById('causacion_sin_oc_form4').style.display='none';
    document.getElementById('causacion_sin_oc_form4').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form5').style.width='1px';
    document.getElementById('causacion_sin_oc_form5').style.height='0px';
    document.getElementById('causacion_sin_oc_form5').style.display='none';
    document.getElementById('causacion_sin_oc_form5').style.overflow='scroll';
    document.getElementById('causacion_sin_oc_form6').style.width='1px';
    document.getElementById('causacion_sin_oc_form6').style.height='0px';
    document.getElementById('causacion_sin_oc_form6').style.display='none';
    document.getElementById('causacion_sin_oc_form6').style.overflow='scroll';
<?php
    if (!$_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc']['pdf_view']) {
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
    displayChange_page(pag_ativa.substr(21), 'off');
    pag_ativa = N_pagina;
    sc_tab_pag(pag_ativa, 'scTabActive');
    displayChange_page(pag_ativa.substr(21), 'on');
   if ("causacion_sin_oc_form0" == N_pagina) {
     scAjaxDetailHeight("detalle_causacion_sin_oc_rename", "500");
     scAjaxDetailHeight("form__tmp_detalle_orden_compra", $($("#nmsc_iframe_liga_form__tmp_detalle_orden_compra")[0].contentWindow.document).innerHeight());
    }
   if ("causacion_sin_oc_form2" == N_pagina) {
     scAjaxDetailHeight("form_cruce_anticipos_prov", $($("#nmsc_iframe_liga_form_cruce_anticipos_prov")[0].contentWindow.document).innerHeight());
    }
   if ("causacion_sin_oc_form3" == N_pagina) {
     scAjaxDetailHeight("form__tmp_prorratear", "600");
    }
   if ("causacion_sin_oc_form5" == N_pagina) {
     scAjaxDetailHeight("form_af_causacion", "600");
    }
   if ("causacion_sin_oc_form6" == N_pagina) {
     scAjaxDetailHeight("form_asientos_detalle_causacion", "800");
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
