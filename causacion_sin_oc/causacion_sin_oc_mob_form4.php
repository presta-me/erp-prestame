<div id="causacion_sin_oc_mob_form4" style='<?php echo ($this->tabCssClass["causacion_sin_oc_mob_form4"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ccostos']))
   {
       $this->nmgp_cmp_hidden['ccostos'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['pedido']))
   {
       $this->nmgp_cmp_hidden['pedido'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['identificaoc']))
   {
       $this->nmgp_cmp_hidden['identificaoc'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuariocausacion']))
   {
       $this->nmgp_cmp_hidden['usuariocausacion'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['ofsolicita']))
   {
       $this->nmgp_cmp_hidden['ofsolicita'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['state']))
   {
       $this->nmgp_cmp_hidden['state'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dpp']))
   {
       $this->nmgp_cmp_hidden['dpp'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['saldo_credito']))
   {
       $this->nmgp_cmp_hidden['saldo_credito'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['prefijo']))
   {
       $this->nmgp_cmp_hidden['prefijo'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['virtual_color']))
   {
       $this->nmgp_cmp_hidden['virtual_color'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['doc']))
    {
        $this->nm_new_label['doc'] = "PDF - Tamaño máx. 2M";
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

    <TD class="scFormDataOdd css_doc_line" id="hidden_field_data_doc" style="<?php echo $sStyleHidden_doc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_doc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_doc_label" style=""><span id="id_label_doc"><?php echo $this->nm_new_label['doc']; ?></span></span><br><span id="id_sc_mucontrol_doc">
<span class="fileinput-button fileinput-button-padding scButton_default" >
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
<div id="id_sc_dragdrop_doc" class="scFormDataDragNDrop" ><?php echo $this->Ini->Nm_lang['lang_errm_mu_dragimg'] ?></div>
<input type="hidden" name="ul_info_doc" />
<div id="id_img_loader_doc" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_doc" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /><div id="id_sc_loaded_doc"><?php if (isset($this->NM_ajax_info['fldList']['doc']['mulHtml'])) { echo $this->NM_ajax_info['fldList']['doc']['mulHtml']; } ?></div>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_doc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_doc_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['usuariocausacion']))
   {
       $this->nmgp_cmp_hidden['usuariocausacion'] = 'off';
   }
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

    <TD class="scFormDataOdd css_usuariocausacion_line" id="hidden_field_data_usuariocausacion" style="<?php echo $sStyleHidden_usuariocausacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuariocausacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuariocausacion_label" style=""><span id="id_label_usuariocausacion"><?php echo $this->nm_new_label['usuariocausacion']; ?></span></span><br><input type="hidden" name="usuariocausacion" value="<?php echo $this->form_encode_input($usuariocausacion); ?>"><span id="id_ajax_label_usuariocausacion"><?php echo nl2br($usuariocausacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuariocausacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuariocausacion_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br><input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario); ?>"><span id="id_ajax_label_usuario"><?php echo nl2br($usuario); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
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
   if (!isset($this->nmgp_cmp_hidden['ccostos']))
   {
       $this->nmgp_cmp_hidden['ccostos'] = 'off';
   }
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

    <TD class="scFormDataOdd css_ccostos_line" id="hidden_field_data_ccostos" style="<?php echo $sStyleHidden_ccostos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ccostos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ccostos_label" style=""><span id="id_label_ccostos"><?php echo $this->nm_new_label['ccostos']; ?></span></span><br><input type="hidden" name="ccostos" value="<?php echo $this->form_encode_input($ccostos); ?>"><span id="id_ajax_label_ccostos"><?php echo nl2br($ccostos); ?></span>
 <SPAN id="id_lookup_ccostos"><?php echo $look_rpc_ccostos; ?></SPAN></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ccostos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ccostos_text"></span></td></tr></table></td></tr></table> </TD>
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
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ofsolicita = $this->ofsolicita;
   if (!isset($this->nmgp_cmp_hidden['ofsolicita']))
   {
       $this->nmgp_cmp_hidden['ofsolicita'] = 'off';
   }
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
<?php if (isset($this->nmgp_cmp_hidden['ofsolicita']) && $this->nmgp_cmp_hidden['ofsolicita'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ofsolicita" value="<?php echo $this->form_encode_input($this->ofsolicita) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ofsolicita_line" id="hidden_field_data_ofsolicita" style="<?php echo $sStyleHidden_ofsolicita; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ofsolicita_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ofsolicita_label" style=""><span id="id_label_ofsolicita"><?php echo $this->nm_new_label['ofsolicita']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ofsolicita"]) &&  $this->nmgp_cmp_readonly["ofsolicita"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

   $redondear_total_val_str = "";
   if (!empty($this->redondear_total))
   {
       if (is_array($this->redondear_total))
       {
           $Tmp_array = $this->redondear_total;
       }
       else
       {
           $Tmp_array = explode(";", $this->redondear_total);
       }
       $redondear_total_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $redondear_total_val_str)
          {
             $redondear_total_val_str .= ", ";
          }
          $redondear_total_val_str .= $Tmp_val_cmp;
       }
   }
   $compras_multisede_val_str = "";
   if (!empty($this->compras_multisede))
   {
       if (is_array($this->compras_multisede))
       {
           $Tmp_array = $this->compras_multisede;
       }
       else
       {
           $Tmp_array = explode(";", $this->compras_multisede);
       }
       $compras_multisede_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $compras_multisede_val_str)
          {
             $compras_multisede_val_str .= ", ";
          }
          $compras_multisede_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, razonsocial  FROM centrocostos  ORDER BY razonsocial";

   $this->fechacausacion = $old_value_fechacausacion;
   $this->fechacausacion_hora = $old_value_fechacausacion_hora;
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ofsolicita'][] = $rs->fields[0];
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
   $ofsolicita_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ofsolicita_1))
          {
              foreach ($this->ofsolicita_1 as $tmp_ofsolicita)
              {
                  if (trim($tmp_ofsolicita) === trim($cadaselect[1])) { $ofsolicita_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ofsolicita) === trim($cadaselect[1])) { $ofsolicita_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ofsolicita" value="<?php echo $this->form_encode_input($ofsolicita) . "\">" . $ofsolicita_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ofsolicita();
   $x = 0 ; 
   $ofsolicita_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ofsolicita_1))
          {
              foreach ($this->ofsolicita_1 as $tmp_ofsolicita)
              {
                  if (trim($tmp_ofsolicita) === trim($cadaselect[1])) { $ofsolicita_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ofsolicita) === trim($cadaselect[1])) { $ofsolicita_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ofsolicita_look))
          {
              $ofsolicita_look = $this->ofsolicita;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ofsolicita\" class=\"css_ofsolicita_line\" style=\"" .  $sStyleReadLab_ofsolicita . "\">" . $this->form_format_readonly("ofsolicita", $this->form_encode_input($ofsolicita_look)) . "</span><span id=\"id_read_off_ofsolicita\" class=\"css_read_off_ofsolicita" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ofsolicita . "\">";
   echo " <span id=\"idAjaxSelect_ofsolicita\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ofsolicita_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ofsolicita\" name=\"ofsolicita\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ofsolicita) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ofsolicita)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ofsolicita_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ofsolicita_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pedido']))
    {
        $this->nm_new_label['pedido'] = "Pedido";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pedido = $this->pedido;
   if (!isset($this->nmgp_cmp_hidden['pedido']))
   {
       $this->nmgp_cmp_hidden['pedido'] = 'off';
   }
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
<?php if (isset($this->nmgp_cmp_hidden['pedido']) && $this->nmgp_cmp_hidden['pedido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pedido" value="<?php echo $this->form_encode_input($pedido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pedido_line" id="hidden_field_data_pedido" style="<?php echo $sStyleHidden_pedido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pedido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pedido_label" style=""><span id="id_label_pedido"><?php echo $this->nm_new_label['pedido']; ?></span></span><br><input type="hidden" name="pedido" value="<?php echo $this->form_encode_input($pedido); ?>"><span id="id_ajax_label_pedido"><?php echo nl2br($pedido); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pedido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pedido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['descripcion_mov']))
    {
        $this->nm_new_label['descripcion_mov'] = "Tipo de movimiento";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $descripcion_mov = $this->descripcion_mov;
   $sStyleHidden_descripcion_mov = '';
   if (isset($this->nmgp_cmp_hidden['descripcion_mov']) && $this->nmgp_cmp_hidden['descripcion_mov'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['descripcion_mov']);
       $sStyleHidden_descripcion_mov = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_descripcion_mov = 'display: none;';
   $sStyleReadInp_descripcion_mov = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['descripcion_mov']) && $this->nmgp_cmp_readonly['descripcion_mov'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['descripcion_mov']);
       $sStyleReadLab_descripcion_mov = '';
       $sStyleReadInp_descripcion_mov = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['descripcion_mov']) && $this->nmgp_cmp_hidden['descripcion_mov'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="descripcion_mov" value="<?php echo $this->form_encode_input($descripcion_mov) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_descripcion_mov_line" id="hidden_field_data_descripcion_mov" style="<?php echo $sStyleHidden_descripcion_mov; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_descripcion_mov_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_descripcion_mov_label" style=""><span id="id_label_descripcion_mov"><?php echo $this->nm_new_label['descripcion_mov']; ?></span></span><br><input type="hidden" name="descripcion_mov" value="<?php echo $this->form_encode_input($descripcion_mov); ?>"><span id="id_ajax_label_descripcion_mov"><?php echo nl2br($descripcion_mov); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_descripcion_mov_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_descripcion_mov_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['prefijo'] = "prefijo";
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

    <TD class="scFormDataOdd css_prefijo_line" id="hidden_field_data_prefijo" style="<?php echo $sStyleHidden_prefijo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prefijo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prefijo_label" style=""><span id="id_label_prefijo"><?php echo $this->nm_new_label['prefijo']; ?></span></span><br>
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
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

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
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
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
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
<span id="id_read_on_prefijo" class="sc-ui-readonly-prefijo css_prefijo_line" style="<?php echo $sStyleReadLab_prefijo; ?>"><?php echo $this->form_format_readonly("prefijo", str_replace("<", "&lt;", $prefijo_look)); ?></span><span id="id_read_off_prefijo" class="css_read_off_prefijo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_prefijo; ?>">
 <input class="sc-js-input scFormObjectOdd css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_prefijo" type=text name="prefijo" value="<?php echo $this->form_encode_input($prefijo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> maxlength=5 style="display: none" alt="{datatype: 'text', maxLength: 5, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['prefijo'] = $this->prefijo;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'] = array(); 
    }

   $old_value_fechacausacion = $this->fechacausacion;
   $old_value_fechacausacion_hora = $this->fechacausacion_hora;
   $old_value_fecha_limite = $this->fecha_limite;
   $old_value_proveedorid = $this->proveedorid;
   $old_value_fecha_facturap = $this->fecha_facturap;
   $old_value_cond_pago = $this->cond_pago;
   $old_value_dpp_porcentaje = $this->dpp_porcentaje;
   $old_value_por_dsctogeneral = $this->por_dsctogeneral;
   $old_value_prov_mandante = $this->prov_mandante;
   $old_value_anticipos_pendientes = $this->anticipos_pendientes;
   $old_value_anticipo = $this->anticipo;
   $old_value_rete_laboral = $this->rete_laboral;
   $old_value_cant_items = $this->cant_items;
   $old_value_retefuente = $this->retefuente;
   $old_value_reteiva = $this->reteiva;
   $old_value_reteica = $this->reteica;
   $old_value_valorbruto = $this->valorbruto;
   $old_value_descuento = $this->descuento;
   $old_value_base_calculo = $this->base_calculo;
   $old_value_iva = $this->iva;
   $old_value_imp_consumo = $this->imp_consumo;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_dscto_condicionado = $this->dscto_condicionado;
   $old_value_total = $this->total;
   $old_value_total_debito = $this->total_debito;
   $old_value_total_credito = $this->total_credito;
   $old_value_ajuste_pos = $this->ajuste_pos;
   $old_value_ajuste_neg = $this->ajuste_neg;
   $old_value_virtual_art = $this->virtual_art;
   $old_value_exs = $this->exs;
   $old_value_virtual_valor = $this->virtual_valor;
   $old_value_virtual_dscto = $this->virtual_dscto;
   $old_value_virtual_fechav = $this->virtual_fechav;
   $old_value_flete = $this->flete;
   $old_value_flete_contra = $this->flete_contra;
   $old_value_identificaoc = $this->identificaoc;
   $old_value_seguro = $this->seguro;
   $old_value_dpp = $this->dpp;
   $old_value_state = $this->state;
   $old_value_acarreos = $this->acarreos;
   $old_value_id = $this->id;
   $old_value_estado = $this->estado;
   $old_value_saldo_credito = $this->saldo_credito;
   $old_value_ccostos = $this->ccostos;
   $old_value_pedido = $this->pedido;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fechacausacion = $this->fechacausacion;
   $unformatted_value_fechacausacion_hora = $this->fechacausacion_hora;
   $unformatted_value_fecha_limite = $this->fecha_limite;
   $unformatted_value_proveedorid = $this->proveedorid;
   $unformatted_value_fecha_facturap = $this->fecha_facturap;
   $unformatted_value_cond_pago = $this->cond_pago;
   $unformatted_value_dpp_porcentaje = $this->dpp_porcentaje;
   $unformatted_value_por_dsctogeneral = $this->por_dsctogeneral;
   $unformatted_value_prov_mandante = $this->prov_mandante;
   $unformatted_value_anticipos_pendientes = $this->anticipos_pendientes;
   $unformatted_value_anticipo = $this->anticipo;
   $unformatted_value_rete_laboral = $this->rete_laboral;
   $unformatted_value_cant_items = $this->cant_items;
   $unformatted_value_retefuente = $this->retefuente;
   $unformatted_value_reteiva = $this->reteiva;
   $unformatted_value_reteica = $this->reteica;
   $unformatted_value_valorbruto = $this->valorbruto;
   $unformatted_value_descuento = $this->descuento;
   $unformatted_value_base_calculo = $this->base_calculo;
   $unformatted_value_iva = $this->iva;
   $unformatted_value_imp_consumo = $this->imp_consumo;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_dscto_condicionado = $this->dscto_condicionado;
   $unformatted_value_total = $this->total;
   $unformatted_value_total_debito = $this->total_debito;
   $unformatted_value_total_credito = $this->total_credito;
   $unformatted_value_ajuste_pos = $this->ajuste_pos;
   $unformatted_value_ajuste_neg = $this->ajuste_neg;
   $unformatted_value_virtual_art = $this->virtual_art;
   $unformatted_value_exs = $this->exs;
   $unformatted_value_virtual_valor = $this->virtual_valor;
   $unformatted_value_virtual_dscto = $this->virtual_dscto;
   $unformatted_value_virtual_fechav = $this->virtual_fechav;
   $unformatted_value_flete = $this->flete;
   $unformatted_value_flete_contra = $this->flete_contra;
   $unformatted_value_identificaoc = $this->identificaoc;
   $unformatted_value_seguro = $this->seguro;
   $unformatted_value_dpp = $this->dpp;
   $unformatted_value_state = $this->state;
   $unformatted_value_acarreos = $this->acarreos;
   $unformatted_value_id = $this->id;
   $unformatted_value_estado = $this->estado;
   $unformatted_value_saldo_credito = $this->saldo_credito;
   $unformatted_value_ccostos = $this->ccostos;
   $unformatted_value_pedido = $this->pedido;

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
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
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
   $this->fecha_limite = $old_value_fecha_limite;
   $this->proveedorid = $old_value_proveedorid;
   $this->fecha_facturap = $old_value_fecha_facturap;
   $this->cond_pago = $old_value_cond_pago;
   $this->dpp_porcentaje = $old_value_dpp_porcentaje;
   $this->por_dsctogeneral = $old_value_por_dsctogeneral;
   $this->prov_mandante = $old_value_prov_mandante;
   $this->anticipos_pendientes = $old_value_anticipos_pendientes;
   $this->anticipo = $old_value_anticipo;
   $this->rete_laboral = $old_value_rete_laboral;
   $this->cant_items = $old_value_cant_items;
   $this->retefuente = $old_value_retefuente;
   $this->reteiva = $old_value_reteiva;
   $this->reteica = $old_value_reteica;
   $this->valorbruto = $old_value_valorbruto;
   $this->descuento = $old_value_descuento;
   $this->base_calculo = $old_value_base_calculo;
   $this->iva = $old_value_iva;
   $this->imp_consumo = $old_value_imp_consumo;
   $this->sobretasa = $old_value_sobretasa;
   $this->dscto_condicionado = $old_value_dscto_condicionado;
   $this->total = $old_value_total;
   $this->total_debito = $old_value_total_debito;
   $this->total_credito = $old_value_total_credito;
   $this->ajuste_pos = $old_value_ajuste_pos;
   $this->ajuste_neg = $old_value_ajuste_neg;
   $this->virtual_art = $old_value_virtual_art;
   $this->exs = $old_value_exs;
   $this->virtual_valor = $old_value_virtual_valor;
   $this->virtual_dscto = $old_value_virtual_dscto;
   $this->virtual_fechav = $old_value_virtual_fechav;
   $this->flete = $old_value_flete;
   $this->flete_contra = $old_value_flete_contra;
   $this->identificaoc = $old_value_identificaoc;
   $this->seguro = $old_value_seguro;
   $this->dpp = $old_value_dpp;
   $this->state = $old_value_state;
   $this->acarreos = $old_value_acarreos;
   $this->id = $old_value_id;
   $this->estado = $old_value_estado;
   $this->saldo_credito = $old_value_saldo_credito;
   $this->ccostos = $old_value_ccostos;
   $this->pedido = $old_value_pedido;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_prefijo'][] = $rs->fields[0];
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
<input type="text" id="id_ac_prefijo" name="prefijo_autocomp" class="scFormObjectOdd sc-ui-autocomp-prefijo sc-js-input css_prefijo_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prefijo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prefijo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
