<form name="F2" method=post 
               action="./" 
               target="_self"> 
<input type="hidden" name="idarticulo" value="<?php echo $this->form_encode_input($this->nmgp_dados_form['idarticulo']); ?>">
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
  <input type="hidden" name="nmgp_opcao" value="<?php if ($this->nm_Start_new) {echo "ini";} elseif ($this->sc_insert_on) {echo "final";} else {echo "igual";}?>"/>
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['parms']); ?>"/>
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="F6" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
</form> 
<form name="FCAP" action="" method="post" target="_blank"> 
  <input type="hidden" name="SC_lig_apl_orig" value="form_articulo"/>
  <input type="hidden" name="nmgp_parms" value=""> 
  <input type="hidden" name="nmgp_outra_jan" value="true"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
</form> 
<div id="id_div_process" style="display: none; margin: 10px; whitespace: nowrap" class="scFormProcessFixed"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_div_process_block" style="display: none; margin: 10px; whitespace: nowrap"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_fatal_error" class="scFormLabelOdd" style="display: none; position: absolute"></div>
<script type="text/javascript"> 
var Crtl_btn_volver2 = false;
function sc_btn_volver2()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_volver2(); }, 500);
      return;
    }
    if (Crtl_btn_volver2) {return;}
    sc_btn_volver2_ok();
}
function sc_btn_volver2_cancel()
{
}
function sc_btn_volver2_ok()
{
    Crtl_btn_volver2 = true;
    nm_pack('modelos_dest', 'modelos');
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?volver2?@?";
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
  if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['where_detal']))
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
  nm_gp_submit('<?php echo $this->Ini->link_form_articulo_inline ?>', '<?php echo $this->nm_location ?>', 'NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_atualiz*scinok*scoutsc_inline_call*scinY*scoutsc_seq_row*scin' + seqRow + '*scout' + callParams, '', 'modal', height, width);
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

function nm_navpage(x, op) 
{ 
    nm_move('navpage', x);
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
        do_ajax_form_articulo_navigate_form();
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
    nm_pack('modelos_dest', 'modelos');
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
           document.F1.ul_info_foto1.value = scJQMultiUploadPrepare_foto1();
           scAjaxProcOn();
           Nm_Proc_Atualiz = true;
           document.F1.submit();
       }
       else
       {
           Nm_Proc_Atualiz = true;
           do_ajax_form_articulo_submit_form();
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
	nm_pack('modelos_dest', 'modelos');
} //scForm_packMultiSelect_single

function scForm_packMultiSelect_multi() {
	NM_count_mult = document.F1.sc_contr_vert.value;
	for (var Nm_x = 1; Nm_x < NM_count_mult; Nm_x++) {
		nm_pack('modelos' + Nm_x + '_dest', 'modelos' + Nm_x);
	}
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
			document.F1.ul_info_foto1.value = scJQMultiUploadPrepare_foto1();
            scAjaxProcOn();
			Nm_Proc_Atualiz = true;
			document.F1.submit();
		}
		else {
			Nm_Proc_Atualiz = true;
			do_ajax_form_articulo_submit_form();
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
function nm_mostra_mens(campo)
{
    NovaJanela = window.open ("form_articulo_help.php?nm_cod_campo=" + campo + "&language=<?php echo $this->Ini->path_lang . $this->Ini->str_lang?>&help_css=<?php echo '../_lib/css/' . $this->Ini->str_schema_all . '_form.css'; ?>", "ScriptCase", "height=100, width=300, resizable, scrollbars");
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
function nm_display_youtube(Sc_url, Sc_mode, Sc_width, Sc_height)
{
    Sc_url = sc_trim(Sc_url);
    if ('' == Sc_url)
    {
        return;
    }
    else if ('http://www.youtube.com' == Sc_url.substr(0, 22))
    {
        Sc_url = Sc_url.substr(22);
    }
    else if ('www.youtube.com' == Sc_url.substr(0, 15))
    {
        Sc_url = Sc_url.substr(15);
    }
    if ('/v/' == Sc_url.substr(0, 3))
    {
        Sc_url = Sc_url.substr(3);
    }
    else if ('/watch?v=' == Sc_url.substr(0, 9))
    {
        Sc_url = Sc_url.substr(9);
    }
    if (null != Sc_mode && 'modal' == Sc_mode)
    {
        if (null == Sc_width || 0 >= Sc_width)
        {
            Sc_width = 480;
        }
        if (null == Sc_height || 0 >= Sc_height)
        {
            Sc_height = 385;
        }
        $('#id_youtube_window').html("<object width=\"" + Sc_width + "\" height=\"" + Sc_height + "\"><param name=\"movie\" value=\"http://www.youtube.com/v/" + Sc_url + "\"></param><param name=\"allowFullScreen\" value=\"true\"></param><param name=\"allowscriptaccess\" value=\"always\"></param><embed src=\"http://www.youtube.com/v/" + Sc_url + "\" type=\"application/x-shockwave-flash\" allowscriptaccess=\"always\" allowfullscreen=\"true\" width=\""  + Sc_width +  "\" height=\""  + Sc_height +  "\"></embed></object>");
        tb_show('', '#TB_inline?height=' + (Sc_height + 10) + '&width=' + (Sc_width + 10) + '&inlineId=id_youtube_window', '');
        return;
    }
    window.open('http://www.youtube.com/watch?v=' + Sc_url);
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
    NovaJanela = window.open ("form_articulo_doc.php?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page); ?>&nm_cod_doc=" + campo1 + "&nm_nome_doc=" + encodeURIComponent(campo2) + "&nm_cod_apl=" + campo3, "sc_name_download_iframe", "resizable, scrollbars");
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
function lookup_modelos(campo)
{
   dados = "";
   nm_pack('modelos_dest', 'modelos_1')
   if (campo == 0)
   {
       dados  = document.F1.id_modelos_modelos.value;
   }
   if (campo == 1)
   {
       dados += "," + document.F1.nombre_modelos.value;
   }
   else
   {
       dados += ",";
   }
   dados += "," + document.F1.modelos_1.value;
   jsrsExecute("<?php  echo $this->Ini->path_link . SC_dir_app_name('form_articulo')?>/form_articulo.php?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page); ?>&nmgp_opcao=lookup", recebe_modelos, "modelos", dados, false);
}
function recebe_modelos(string)
{
   nm_quant_pack += 300;
   nm_quant_volta = 0;
   nm_del_combo('modelos_orig');
   if (string != " ")
   {
       nm_arr_item = string.split('@?@');
       for (var i=0; i < nm_arr_item.length; i++)
       {
            nm_campos = nm_arr_item[i].split('#?#');
            nm_add_item('modelos_orig', nm_campos[1], nm_campos[0]);
            nm_quant_volta++;
       }
   }
   nm_sincroniza('modelos_orig', 'modelos_dest');
   if (nm_quant_volta > nm_quant_pack)
   {
       alert ("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_errm_tmeo'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>");
   }
}
<?php 
   if ($this->nmgp_opcao == "novo")
   {
   }
?>
var hasJsFormOnload = true;
function sc_form_onload()
{
   nm_field_disabled("referencia_anter=disabled;codigo_bar=disabled", "U");
   
}
function sc_exib_ocult_pag(N_pagina)
{
    document.getElementById('form_articulo_form0').style.width='1px';
    document.getElementById('form_articulo_form0').style.height='0px';
    document.getElementById('form_articulo_form0').style.display='none';
    document.getElementById('form_articulo_form0').style.overflow='scroll';
    document.getElementById('form_articulo_form1').style.width='1px';
    document.getElementById('form_articulo_form1').style.height='0px';
    document.getElementById('form_articulo_form1').style.display='none';
    document.getElementById('form_articulo_form1').style.overflow='scroll';
    document.getElementById('form_articulo_form2').style.width='1px';
    document.getElementById('form_articulo_form2').style.height='0px';
    document.getElementById('form_articulo_form2').style.display='none';
    document.getElementById('form_articulo_form2').style.overflow='scroll';
    document.getElementById('form_articulo_form3').style.width='1px';
    document.getElementById('form_articulo_form3').style.height='0px';
    document.getElementById('form_articulo_form3').style.display='none';
    document.getElementById('form_articulo_form3').style.overflow='scroll';
    document.getElementById('form_articulo_form4').style.width='1px';
    document.getElementById('form_articulo_form4').style.height='0px';
    document.getElementById('form_articulo_form4').style.display='none';
    document.getElementById('form_articulo_form4').style.overflow='scroll';
    document.getElementById('form_articulo_form5').style.width='1px';
    document.getElementById('form_articulo_form5').style.height='0px';
    document.getElementById('form_articulo_form5').style.display='none';
    document.getElementById('form_articulo_form5').style.overflow='scroll';
    document.getElementById('form_articulo_form6').style.width='1px';
    document.getElementById('form_articulo_form6').style.height='0px';
    document.getElementById('form_articulo_form6').style.display='none';
    document.getElementById('form_articulo_form6').style.overflow='scroll';
    document.getElementById('form_articulo_form7').style.width='1px';
    document.getElementById('form_articulo_form7').style.height='0px';
    document.getElementById('form_articulo_form7').style.display='none';
    document.getElementById('form_articulo_form7').style.overflow='scroll';
    document.getElementById('form_articulo_form8').style.width='1px';
    document.getElementById('form_articulo_form8').style.height='0px';
    document.getElementById('form_articulo_form8').style.display='none';
    document.getElementById('form_articulo_form8').style.overflow='scroll';
    document.getElementById('form_articulo_form9').style.width='1px';
    document.getElementById('form_articulo_form9').style.height='0px';
    document.getElementById('form_articulo_form9').style.display='none';
    document.getElementById('form_articulo_form9').style.overflow='scroll';
    document.getElementById('form_articulo_form10').style.width='1px';
    document.getElementById('form_articulo_form10').style.height='0px';
    document.getElementById('form_articulo_form10').style.display='none';
    document.getElementById('form_articulo_form10').style.overflow='scroll';
    document.getElementById('form_articulo_form11').style.width='1px';
    document.getElementById('form_articulo_form11').style.height='0px';
    document.getElementById('form_articulo_form11').style.display='none';
    document.getElementById('form_articulo_form11').style.overflow='scroll';
    document.getElementById('form_articulo_form12').style.width='1px';
    document.getElementById('form_articulo_form12').style.height='0px';
    document.getElementById('form_articulo_form12').style.display='none';
    document.getElementById('form_articulo_form12').style.overflow='scroll';
    document.getElementById('form_articulo_form13').style.width='1px';
    document.getElementById('form_articulo_form13').style.height='0px';
    document.getElementById('form_articulo_form13').style.display='none';
    document.getElementById('form_articulo_form13').style.overflow='scroll';
<?php
    if (!$_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['pdf_view']) {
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
    displayChange_page(pag_ativa.substr(18), 'off');
    pag_ativa = N_pagina;
    sc_tab_pag(pag_ativa, 'scTabActive');
    displayChange_page(pag_ativa.substr(18), 'on');
   if ("form_articulo_form1" == N_pagina) {
     scAjaxDetailHeight("form_kit_det_articulo", $($("#nmsc_iframe_liga_form_kit_det_articulo")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form2" == N_pagina) {
     scAjaxDetailHeight("form_lista_precios_venta", "600");
     scAjaxDetailHeight("form_lista_precios_venta_2", "600");
     scAjaxDetailHeight("form_lista_precios_venta_3", "600");
     scAjaxDetailHeight("form_lista_precios_venta_4", "600");
     scAjaxDetailHeight("form_lista_precios_venta_5", "600");
    }
   if ("form_articulo_form3" == N_pagina) {
     scAjaxDetailHeight("form_lista_precios_x_art", $($("#nmsc_iframe_liga_form_lista_precios_x_art")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form4" == N_pagina) {
     scAjaxDetailHeight("form_articuloprov", $($("#nmsc_iframe_liga_form_articuloprov")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form5" == N_pagina) {
     scAjaxDetailHeight("form_articulo_equivalente", $($("#nmsc_iframe_liga_form_articulo_equivalente")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form6" == N_pagina) {
     scAjaxDetailHeight("form_articulo_presenta", "500");
    }
   if ("form_articulo_form8" == N_pagina) {
     scAjaxDetailHeight("form_rangos_dscto_articulo", "600");
    }
   if ("form_articulo_form9" == N_pagina) {
     scAjaxDetailHeight("form_articulo_stock", $($("#nmsc_iframe_liga_form_articulo_stock")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form10" == N_pagina) {
     scAjaxDetailHeight("form_exist_lote_consolidado", $($("#nmsc_iframe_liga_form_exist_lote_consolidado")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form12" == N_pagina) {
     scAjaxDetailHeight("form_etiquetas", $($("#nmsc_iframe_liga_form_etiquetas")[0].contentWindow.document).innerHeight());
    }
   if ("form_articulo_form13" == N_pagina) {
     scAjaxDetailHeight("form_articulo_vehiculo", $($("#nmsc_iframe_liga_form_articulo_vehiculo")[0].contentWindow.document).innerHeight());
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
