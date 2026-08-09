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
<input type="hidden" name="nmgp_fast_search" value=""/>
<input type="hidden" name="nmgp_cond_fast_search" value=""/>
<input type="hidden" name="nmgp_arg_fast_search" value=""/>
<input type="hidden" name="nmgp_arg_dyn_search" value=""/>
<input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
<input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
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
  <input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
</form> 
<form name="F5" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="nmgp_opcao" value="<?php if ($this->nm_Start_new) {echo "ini";} elseif ($this->sc_insert_on) {echo "final";} else {echo "igual";}?>"/>
  <input type="hidden" name="nmgp_parms" value="<?php echo $this->form_encode_input($_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['parms']); ?>"/>
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
  <input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
</form> 
<form name="F6" method="post" 
                  action="./" 
                  target="_self"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"/> 
  <input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
</form> 
<form name="FCAP" action="" method="post" target="_blank"> 
  <input type="hidden" name="SC_lig_apl_orig" value="form_doc_vigentes"/>
  <input type="hidden" name="nmgp_parms" value=""> 
  <input type="hidden" name="nmgp_outra_jan" value="true"> 
  <input type="hidden" name="script_case_init" value="<?php echo $this->form_encode_input($this->Ini->sc_page); ?>"> 
  <input type="hidden" name="script_case_session" value="<?php echo $this->form_encode_input(session_id()); ?>"> 
</form> 
<div id="id_div_process" style="display: none; margin: 10px; whitespace: nowrap" class="scFormProcessFixed"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_div_process_block" style="display: none; margin: 10px; whitespace: nowrap"><span class="scFormProcess"><img border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" />&nbsp;<?php echo $this->Ini->Nm_lang['lang_othr_prcs']; ?>...</span></div>
<div id="id_fatal_error" class="scFormLabelOdd" style="display: none; position: absolute"></div>
<script type="text/javascript"> 
<?php
  $JsonVarLiga = new Services_JSON();
?> 
var var_btn_imp_entrada_vigentes = "<?php echo $this->form_encode_input($this->nmgp_dados_form['id']); ?>";
function sc_btn_imp()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_imp(); }, 500);
      return;
    }
  nm_gp_submit('<?php echo $this->Ini->link_preview_documentos; ?>', '<?php echo $this->nm_location; ?>', '<?php echo "entrada_vigentes*scin' + var_btn_imp_entrada_vigentes + '*scout"; ?>', '', '_blank', '0', '0', 'preview_documentos');
}
var Crtl_btn_sc_btn_0 = false;
function sc_btn_sc_btn_0()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_sc_btn_0(); }, 500);
      return;
    }
    if (Crtl_btn_sc_btn_0) {return;}
    Crtl_btn_sc_btn_0 = true;
    nm_pack('lista_distribucion_dest', 'lista_distribucion');
    document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?sc_btn_0?@?";
    document.F1.action = "./";
    document.F1.target = "_self";
    document.F1.submit();
}
var Crtl_btn_btn_revisar = false;
function sc_btn_btn_revisar()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_btn_revisar(); }, 500);
      return;
    }
    if (Crtl_btn_btn_revisar) {return;}
    if (confirm("<?php echo html_entity_decode('¿Está seguro de marcar como revisado este documento y remitirlo a aprobación?', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"))
    {
        Crtl_btn_btn_revisar = true;
    nm_pack('lista_distribucion_dest', 'lista_distribucion');
        document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?btn_revisar?@?";
        document.F1.action = "./";
        document.F1.target = "_self";
        document.F1.submit();
    }
    else
    {
        return;
    }
}
var Crtl_btn_btn_aprobar = false;
function sc_btn_btn_aprobar()
{
    if (scEventControl_active("")) {
      setTimeout(function() { sc_btn_btn_aprobar(); }, 500);
      return;
    }
    if (Crtl_btn_btn_aprobar) {return;}
    if (confirm("<?php echo html_entity_decode('¿Está seguro de que quiere APROBAR este documento? con esto quedará concluida la version de este documento.', ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"))
    {
        Crtl_btn_btn_aprobar = true;
    nm_pack('lista_distribucion_dest', 'lista_distribucion');
        document.F1.nmgp_parms.value = "nmgp_opcao?#?formphp?@?nm_call_php?#?btn_aprobar?@?";
        document.F1.action = "./";
        document.F1.target = "_self";
        document.F1.submit();
    }
    else
    {
        return;
    }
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
if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['embutida_form']) {
    echo "   sob_iframe += 'parent.';\r\n";
}
if ($_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['run_iframe'] == "F" || $_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['run_iframe'] == "R") {
    echo "   sob_iframe += 'parent.';\r\n";
}
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['sc_modal']) {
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
               apl_lig += '?nmgp_parms=' + parms + '&nm_run_menu=1&nmgp_opcao=' + opc + '&script_case_session=<?php echo session_id() ?>' + Tab_lig_init[apl_name];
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
  if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_doc_vigentes']['where_detal']))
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
  nm_gp_submit('<?php echo $this->Ini->link_form_doc_vigentes_inline ?>', '<?php echo $this->nm_location ?>', 'NM_btn_insert*scinN*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scoutNMSC_modal*scinok*scoutsc_redir_atualiz*scinok*scoutsc_inline_call*scinY*scoutsc_seq_row*scin' + seqRow + '*scout' + callParams, '', 'modal', height, width);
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
    if ("fast_search" == x)
    {
        document.F2.nmgp_ordem.value = ''; 
        document.F2.nmgp_fast_search.value = scAjaxGetFieldSelect("nmgp_fast_search_" + y); 
        document.F2.nmgp_arg_fast_search.value = scAjaxGetFieldText("nmgp_arg_fast_search_" + y); 
        var ver_ch = eval('change_fast_' + y);
        if (document.F2.nmgp_arg_fast_search.value == '' && ver_ch == '')
        { 
            alert("<?php echo $this->Ini->Nm_lang['lang_srch_req_field'] ?>");
            document.F1.elements["nmgp_arg_fast_search_" + y].focus();
            return false;
        } 
        if (document.F2.nmgp_arg_fast_search.value == '__Clear_Fast__')
        { 
            document.F2.nmgp_arg_fast_search.value = '';
            document.F1.elements["nmgp_arg_fast_search_" + y].value = '';
        } 
        document.F2.nmgp_cond_fast_search.value = scAjaxGetFieldText("nmgp_cond_fast_search_" + y); 
    }
    if ("novo" == x || "edit_novo" == x)
    {
<?php
       $NM_parm_ifr = ($NM_run_iframe == 1) ? "NM_run_iframe?#?1?@?" : "";
?>
        document.F2.nmgp_parms.value = "<?php echo $NM_parm_ifr ?>";
        document.F2.submit();
    }
    else
    {
        do_ajax_form_doc_vigentes_navigate_form();
    }
} 
var sc_mupload_ok = true;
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
    var Nm_submit_ok = true; 
    if (Nm_Proc_Atualiz)
    {
        return;
    }
    if (!scAjaxDetailProc())
    {
        return;
    }
<?php
    $NM_parm_ifr = ($NM_run_iframe == 1) ? "NM_run_iframe?#?1?@?" : "";
?>
    document.F1.nmgp_parms.value = "<?php echo $NM_parm_ifr ?>";
    document.F1.target = "_self";
    if (x == "muda_form") 
    { 
       document.F1.nmgp_num_form.value = y; 
    } 
    nm_pack('lista_distribucion_dest', 'lista_distribucion');
    if (x == "excluir") 
    { 
       if (confirm ("<?php echo html_entity_decode($this->Ini->Nm_lang['lang_errm_remv'], ENT_COMPAT, $_SESSION['scriptcase']['charset']); ?>"))  
       { 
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
           Nm_Proc_Atualiz = true;
           document.F1.submit();
       }
       else
       {
           Nm_Proc_Atualiz = true;
           do_ajax_form_doc_vigentes_submit_form();
       }
    } 
    if (Nm_submit_ok)
    { 
        Nm_Proc_Atualiz = true;
    } 
} 
function nm_mostra_img(imagem, altura, largura)
{
    tb_show('', imagem, '');
}
function nm_recarga_form(nm_ult_ancora, nm_ult_page) 
{ 
    nm_pack('lista_distribucion_dest', 'lista_distribucion');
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
    NovaJanela = window.open ("form_doc_vigentes_doc.php?script_case_init=<?php echo $this->form_encode_input($this->Ini->sc_page); ?>&script_case_session=<?php echo session_id() ?>&nm_cod_doc=" + campo1 + "&nm_nome_doc=" + encodeURIComponent(campo2) + "&nm_cod_apl=" + campo3, "sc_name_download_iframe", "resizable, scrollbars");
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
        _scAjaxShowMessage("", ifrContent, false, null, true, "Ok", 0, 0, 0, 0, "", "", "", false, true);
        clearTimeout(scDlTOut);
    }
}
var hasJsFormOnload = true;
function sc_form_onload()
{
   nm_field_disabled("tipo=disabled;proceso=disabled;estado=disabled;fecha=disabled", "U");
   
}
function sc_exib_ocult_pag(N_pagina)
{
    document.getElementById('form_doc_vigentes_form0').style.width='1px';
    document.getElementById('form_doc_vigentes_form0').style.height='0px';
    document.getElementById('form_doc_vigentes_form0').style.display='none';
    document.getElementById('form_doc_vigentes_form0').style.overflow='scroll';
    document.getElementById('form_doc_vigentes_form1').style.width='1px';
    document.getElementById('form_doc_vigentes_form1').style.height='0px';
    document.getElementById('form_doc_vigentes_form1').style.display='none';
    document.getElementById('form_doc_vigentes_form1').style.overflow='scroll';
    document.getElementById('form_doc_vigentes_form2').style.width='1px';
    document.getElementById('form_doc_vigentes_form2').style.height='0px';
    document.getElementById('form_doc_vigentes_form2').style.display='none';
    document.getElementById('form_doc_vigentes_form2').style.overflow='scroll';
    document.getElementById(N_pagina).style.width='';
    document.getElementById(N_pagina).style.height='';
    document.getElementById(N_pagina).style.display='';
    document.getElementById(N_pagina).style.overflow='visible';
    sc_tab_pag(pag_ativa, 'scTabInactive');
    pag_ativa = N_pagina;
    sc_tab_pag(pag_ativa, 'scTabActive');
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
  $(oHtmlObj).addClass('scFormObjectFocusOdd')
             .removeClass('scFormObjectOdd');
}

function scCssBlur(oHtmlObj)
{
  if (navigator.userAgent && 0 < navigator.userAgent.indexOf("MSIE") && "select" == oHtmlObj.type.substr(0, 6))
    return;
  $(oHtmlObj).addClass('scFormObjectOdd')
             .removeClass('scFormObjectFocusOdd');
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
