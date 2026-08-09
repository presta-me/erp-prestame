<div id="causacion_sin_oc_mob_form1" style='<?php echo ($this->tabCssClass["causacion_sin_oc_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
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
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%; border-style: none;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>FLETES - SEGUROS - ACARREOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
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

    <TD class="scFormDataOdd css_flete_line" id="hidden_field_data_flete" style="<?php echo $sStyleHidden_flete; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_label" style=""><span id="id_label_flete"><?php echo $this->nm_new_label['flete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete"]) &&  $this->nmgp_cmp_readonly["flete"] == "on") { 

 ?>
<input type="hidden" name="flete" value="<?php echo $this->form_encode_input($flete) . "\">" . $flete . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete" class="sc-ui-readonly-flete css_flete_line" style="<?php echo $sStyleReadLab_flete; ?>"><?php echo $this->form_format_readonly("flete", $this->form_encode_input($this->flete)); ?></span><span id="id_read_off_flete" class="css_read_off_flete<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_flete; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_flete" type=text name="flete" value="<?php echo $this->form_encode_input($flete) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['flete']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['flete']['format_pos'] || 3 == $this->field_config['flete']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
       $this->nm_new_label['ivaflete'] = "¿Incluir IVA al flete factura?";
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

    <TD class="scFormDataOdd css_ivaflete_line" id="hidden_field_data_ivaflete" style="<?php echo $sStyleHidden_ivaflete; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ivaflete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ivaflete_label" style=""><span id="id_label_ivaflete"><?php echo $this->nm_new_label['ivaflete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ivaflete"]) &&  $this->nmgp_cmp_readonly["ivaflete"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'][] = $rs->fields[0];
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
   $ivaflete_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ivaflete_1))
          {
              foreach ($this->ivaflete_1 as $tmp_ivaflete)
              {
                  if (trim($tmp_ivaflete) === trim($cadaselect[1])) { $ivaflete_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ivaflete) === trim($cadaselect[1])) { $ivaflete_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ivaflete" value="<?php echo $this->form_encode_input($ivaflete) . "\">" . $ivaflete_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ivaflete();
   $x = 0 ; 
   $ivaflete_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ivaflete_1))
          {
              foreach ($this->ivaflete_1 as $tmp_ivaflete)
              {
                  if (trim($tmp_ivaflete) === trim($cadaselect[1])) { $ivaflete_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ivaflete) === trim($cadaselect[1])) { $ivaflete_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ivaflete_look))
          {
              $ivaflete_look = $this->ivaflete;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ivaflete\" class=\"css_ivaflete_line\" style=\"" .  $sStyleReadLab_ivaflete . "\">" . $this->form_format_readonly("ivaflete", $this->form_encode_input($ivaflete_look)) . "</span><span id=\"id_read_off_ivaflete\" class=\"css_read_off_ivaflete" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ivaflete . "\">";
   echo " <span id=\"idAjaxSelect_ivaflete\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ivaflete_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ivaflete\" name=\"ivaflete\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaflete'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ivaflete) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ivaflete)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ivaflete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ivaflete_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rete_flete']))
   {
       $this->nm_new_label['rete_flete'] = "Rete Flete";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rete_flete = $this->rete_flete;
   $sStyleHidden_rete_flete = '';
   if (isset($this->nmgp_cmp_hidden['rete_flete']) && $this->nmgp_cmp_hidden['rete_flete'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rete_flete']);
       $sStyleHidden_rete_flete = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rete_flete = 'display: none;';
   $sStyleReadInp_rete_flete = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rete_flete']) && $this->nmgp_cmp_readonly['rete_flete'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rete_flete']);
       $sStyleReadLab_rete_flete = '';
       $sStyleReadInp_rete_flete = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rete_flete']) && $this->nmgp_cmp_hidden['rete_flete'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rete_flete" value="<?php echo $this->form_encode_input($this->rete_flete) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rete_flete_line" id="hidden_field_data_rete_flete" style="<?php echo $sStyleHidden_rete_flete; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rete_flete_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rete_flete_label" style=""><span id="id_label_rete_flete"><?php echo $this->nm_new_label['rete_flete']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rete_flete"]) &&  $this->nmgp_cmp_readonly["rete_flete"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'][] = $rs->fields[0];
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
   $rete_flete_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_flete_1))
          {
              foreach ($this->rete_flete_1 as $tmp_rete_flete)
              {
                  if (trim($tmp_rete_flete) === trim($cadaselect[1])) { $rete_flete_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_flete) === trim($cadaselect[1])) { $rete_flete_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rete_flete" value="<?php echo $this->form_encode_input($rete_flete) . "\">" . $rete_flete_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rete_flete();
   $x = 0 ; 
   $rete_flete_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_flete_1))
          {
              foreach ($this->rete_flete_1 as $tmp_rete_flete)
              {
                  if (trim($tmp_rete_flete) === trim($cadaselect[1])) { $rete_flete_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_flete) === trim($cadaselect[1])) { $rete_flete_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rete_flete_look))
          {
              $rete_flete_look = $this->rete_flete;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rete_flete\" class=\"css_rete_flete_line\" style=\"" .  $sStyleReadLab_rete_flete . "\">" . $this->form_format_readonly("rete_flete", $this->form_encode_input($rete_flete_look)) . "</span><span id=\"id_read_off_rete_flete\" class=\"css_read_off_rete_flete" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rete_flete . "\">";
   echo " <span id=\"idAjaxSelect_rete_flete\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rete_flete_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rete_flete\" name=\"rete_flete\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_flete'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rete_flete) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rete_flete)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rete_flete_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rete_flete_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['flete_contra'] = "Flete contra entrega";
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

    <TD class="scFormDataOdd css_flete_contra_line" id="hidden_field_data_flete_contra" style="<?php echo $sStyleHidden_flete_contra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_contra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_contra_label" style=""><span id="id_label_flete_contra"><?php echo $this->nm_new_label['flete_contra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete_contra"]) &&  $this->nmgp_cmp_readonly["flete_contra"] == "on") { 

 ?>
<input type="hidden" name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) . "\">" . $flete_contra . ""; ?>
<?php } else { ?>
<span id="id_read_on_flete_contra" class="sc-ui-readonly-flete_contra css_flete_contra_line" style="<?php echo $sStyleReadLab_flete_contra; ?>"><?php echo $this->form_format_readonly("flete_contra", $this->form_encode_input($this->flete_contra)); ?></span><span id="id_read_off_flete_contra" class="css_read_off_flete_contra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_flete_contra; ?>">
 <input class="sc-js-input scFormObjectOdd css_flete_contra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_flete_contra" type=text name="flete_contra" value="<?php echo $this->form_encode_input($flete_contra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['flete_contra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['flete_contra']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['flete_contra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_contra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_contra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['identificaoc']))
    {
        $this->nm_new_label['identificaoc'] = "Identificaoc";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $identificaoc = $this->identificaoc;
   if (!isset($this->nmgp_cmp_hidden['identificaoc']))
   {
       $this->nmgp_cmp_hidden['identificaoc'] = 'off';
   }
   $sStyleHidden_identificaoc = '';
   if (isset($this->nmgp_cmp_hidden['identificaoc']) && $this->nmgp_cmp_hidden['identificaoc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['identificaoc']);
       $sStyleHidden_identificaoc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_identificaoc = 'display: none;';
   $sStyleReadInp_identificaoc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['identificaoc']) && $this->nmgp_cmp_readonly['identificaoc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['identificaoc']);
       $sStyleReadLab_identificaoc = '';
       $sStyleReadInp_identificaoc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['identificaoc']) && $this->nmgp_cmp_hidden['identificaoc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="identificaoc" value="<?php echo $this->form_encode_input($identificaoc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_identificaoc_line" id="hidden_field_data_identificaoc" style="<?php echo $sStyleHidden_identificaoc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_identificaoc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_identificaoc_label" style=""><span id="id_label_identificaoc"><?php echo $this->nm_new_label['identificaoc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["identificaoc"]) &&  $this->nmgp_cmp_readonly["identificaoc"] == "on") { 

 ?>
<input type="hidden" name="identificaoc" value="<?php echo $this->form_encode_input($identificaoc) . "\">" . $identificaoc . ""; ?>
<?php } else { ?>
<span id="id_read_on_identificaoc" class="sc-ui-readonly-identificaoc css_identificaoc_line" style="<?php echo $sStyleReadLab_identificaoc; ?>"><?php echo $this->form_format_readonly("identificaoc", $this->form_encode_input($this->identificaoc)); ?></span><span id="id_read_off_identificaoc" class="css_read_off_identificaoc<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_identificaoc; ?>">
 <input class="sc-js-input scFormObjectOdd css_identificaoc_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_identificaoc" type=text name="identificaoc" value="<?php echo $this->form_encode_input($identificaoc) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['identificaoc']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['identificaoc']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['identificaoc']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_identificaoc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_identificaoc_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_seguro_line" id="hidden_field_data_seguro" style="<?php echo $sStyleHidden_seguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_seguro_label" style=""><span id="id_label_seguro"><?php echo $this->nm_new_label['seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["seguro"]) &&  $this->nmgp_cmp_readonly["seguro"] == "on") { 

 ?>
<input type="hidden" name="seguro" value="<?php echo $this->form_encode_input($seguro) . "\">" . $seguro . ""; ?>
<?php } else { ?>
<span id="id_read_on_seguro" class="sc-ui-readonly-seguro css_seguro_line" style="<?php echo $sStyleReadLab_seguro; ?>"><?php echo $this->form_format_readonly("seguro", $this->form_encode_input($this->seguro)); ?></span><span id="id_read_off_seguro" class="css_read_off_seguro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_seguro; ?>">
 <input class="sc-js-input scFormObjectOdd css_seguro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_seguro" type=text name="seguro" value="<?php echo $this->form_encode_input($seguro) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['seguro']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['seguro']['format_pos'] || 3 == $this->field_config['seguro']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['seguro']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['seguro']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['seguro']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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
       $this->nm_new_label['ivaseguro'] = "¿Incluir IVA al Seguro?";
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

    <TD class="scFormDataOdd css_ivaseguro_line" id="hidden_field_data_ivaseguro" style="<?php echo $sStyleHidden_ivaseguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ivaseguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ivaseguro_label" style=""><span id="id_label_ivaseguro"><?php echo $this->nm_new_label['ivaseguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ivaseguro"]) &&  $this->nmgp_cmp_readonly["ivaseguro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'][] = $rs->fields[0];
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
   $ivaseguro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ivaseguro_1))
          {
              foreach ($this->ivaseguro_1 as $tmp_ivaseguro)
              {
                  if (trim($tmp_ivaseguro) === trim($cadaselect[1])) { $ivaseguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ivaseguro) === trim($cadaselect[1])) { $ivaseguro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ivaseguro" value="<?php echo $this->form_encode_input($ivaseguro) . "\">" . $ivaseguro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ivaseguro();
   $x = 0 ; 
   $ivaseguro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ivaseguro_1))
          {
              foreach ($this->ivaseguro_1 as $tmp_ivaseguro)
              {
                  if (trim($tmp_ivaseguro) === trim($cadaselect[1])) { $ivaseguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ivaseguro) === trim($cadaselect[1])) { $ivaseguro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ivaseguro_look))
          {
              $ivaseguro_look = $this->ivaseguro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ivaseguro\" class=\"css_ivaseguro_line\" style=\"" .  $sStyleReadLab_ivaseguro . "\">" . $this->form_format_readonly("ivaseguro", $this->form_encode_input($ivaseguro_look)) . "</span><span id=\"id_read_off_ivaseguro\" class=\"css_read_off_ivaseguro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ivaseguro . "\">";
   echo " <span id=\"idAjaxSelect_ivaseguro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ivaseguro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ivaseguro\" name=\"ivaseguro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_ivaseguro'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ivaseguro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ivaseguro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ivaseguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ivaseguro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rete_seguro']))
   {
       $this->nm_new_label['rete_seguro'] = "Rete Seguro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rete_seguro = $this->rete_seguro;
   $sStyleHidden_rete_seguro = '';
   if (isset($this->nmgp_cmp_hidden['rete_seguro']) && $this->nmgp_cmp_hidden['rete_seguro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rete_seguro']);
       $sStyleHidden_rete_seguro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rete_seguro = 'display: none;';
   $sStyleReadInp_rete_seguro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rete_seguro']) && $this->nmgp_cmp_readonly['rete_seguro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rete_seguro']);
       $sStyleReadLab_rete_seguro = '';
       $sStyleReadInp_rete_seguro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rete_seguro']) && $this->nmgp_cmp_hidden['rete_seguro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rete_seguro" value="<?php echo $this->form_encode_input($this->rete_seguro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rete_seguro_line" id="hidden_field_data_rete_seguro" style="<?php echo $sStyleHidden_rete_seguro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rete_seguro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rete_seguro_label" style=""><span id="id_label_rete_seguro"><?php echo $this->nm_new_label['rete_seguro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rete_seguro"]) &&  $this->nmgp_cmp_readonly["rete_seguro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'][] = $rs->fields[0];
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
   $rete_seguro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_seguro_1))
          {
              foreach ($this->rete_seguro_1 as $tmp_rete_seguro)
              {
                  if (trim($tmp_rete_seguro) === trim($cadaselect[1])) { $rete_seguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_seguro) === trim($cadaselect[1])) { $rete_seguro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rete_seguro" value="<?php echo $this->form_encode_input($rete_seguro) . "\">" . $rete_seguro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rete_seguro();
   $x = 0 ; 
   $rete_seguro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_seguro_1))
          {
              foreach ($this->rete_seguro_1 as $tmp_rete_seguro)
              {
                  if (trim($tmp_rete_seguro) === trim($cadaselect[1])) { $rete_seguro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_seguro) === trim($cadaselect[1])) { $rete_seguro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rete_seguro_look))
          {
              $rete_seguro_look = $this->rete_seguro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rete_seguro\" class=\"css_rete_seguro_line\" style=\"" .  $sStyleReadLab_rete_seguro . "\">" . $this->form_format_readonly("rete_seguro", $this->form_encode_input($rete_seguro_look)) . "</span><span id=\"id_read_off_rete_seguro\" class=\"css_read_off_rete_seguro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rete_seguro . "\">";
   echo " <span id=\"idAjaxSelect_rete_seguro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rete_seguro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rete_seguro\" name=\"rete_seguro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_seguro'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rete_seguro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rete_seguro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rete_seguro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rete_seguro_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['dpp'] = "dpp-valor Dscto. por Pronto Pago (%)";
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

    <TD class="scFormDataOdd css_dpp_line" id="hidden_field_data_dpp" style="<?php echo $sStyleHidden_dpp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dpp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dpp_label" style=""><span id="id_label_dpp"><?php echo $this->nm_new_label['dpp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dpp"]) &&  $this->nmgp_cmp_readonly["dpp"] == "on") { 

 ?>
<input type="hidden" name="dpp" value="<?php echo $this->form_encode_input($dpp) . "\">" . $dpp . ""; ?>
<?php } else { ?>
<span id="id_read_on_dpp" class="sc-ui-readonly-dpp css_dpp_line" style="<?php echo $sStyleReadLab_dpp; ?>"><?php echo $this->form_format_readonly("dpp", $this->form_encode_input($this->dpp)); ?></span><span id="id_read_off_dpp" class="css_read_off_dpp<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dpp; ?>">
 <input class="sc-js-input scFormObjectOdd css_dpp_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dpp" type=text name="dpp" value="<?php echo $this->form_encode_input($dpp) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dpp']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dpp']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dpp']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dpp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dpp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['state']))
    {
        $this->nm_new_label['state'] = "State";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $state = $this->state;
   if (!isset($this->nmgp_cmp_hidden['state']))
   {
       $this->nmgp_cmp_hidden['state'] = 'off';
   }
   $sStyleHidden_state = '';
   if (isset($this->nmgp_cmp_hidden['state']) && $this->nmgp_cmp_hidden['state'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['state']);
       $sStyleHidden_state = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_state = 'display: none;';
   $sStyleReadInp_state = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['state']) && $this->nmgp_cmp_readonly['state'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['state']);
       $sStyleReadLab_state = '';
       $sStyleReadInp_state = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['state']) && $this->nmgp_cmp_hidden['state'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="state" value="<?php echo $this->form_encode_input($state) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_state_line" id="hidden_field_data_state" style="<?php echo $sStyleHidden_state; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_state_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_state_label" style=""><span id="id_label_state"><?php echo $this->nm_new_label['state']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["state"]) &&  $this->nmgp_cmp_readonly["state"] == "on") { 

 ?>
<input type="hidden" name="state" value="<?php echo $this->form_encode_input($state) . "\">" . $state . ""; ?>
<?php } else { ?>
<span id="id_read_on_state" class="sc-ui-readonly-state css_state_line" style="<?php echo $sStyleReadLab_state; ?>"><?php echo $this->form_format_readonly("state", $this->form_encode_input($this->state)); ?></span><span id="id_read_off_state" class="css_read_off_state<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_state; ?>">
 <input class="sc-js-input scFormObjectOdd css_state_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_state" type=text name="state" value="<?php echo $this->form_encode_input($state) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=1"; } ?> alt="{datatype: 'integer', maxLength: 1, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['state']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['state']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['state']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_state_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_state_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_acarreos_line" id="hidden_field_data_acarreos" style="<?php echo $sStyleHidden_acarreos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_acarreos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_acarreos_label" style=""><span id="id_label_acarreos"><?php echo $this->nm_new_label['acarreos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["acarreos"]) &&  $this->nmgp_cmp_readonly["acarreos"] == "on") { 

 ?>
<input type="hidden" name="acarreos" value="<?php echo $this->form_encode_input($acarreos) . "\">" . $acarreos . ""; ?>
<?php } else { ?>
<span id="id_read_on_acarreos" class="sc-ui-readonly-acarreos css_acarreos_line" style="<?php echo $sStyleReadLab_acarreos; ?>"><?php echo $this->form_format_readonly("acarreos", $this->form_encode_input($this->acarreos)); ?></span><span id="id_read_off_acarreos" class="css_read_off_acarreos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_acarreos; ?>">
 <input class="sc-js-input scFormObjectOdd css_acarreos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_acarreos" type=text name="acarreos" value="<?php echo $this->form_encode_input($acarreos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['acarreos']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['acarreos']['format_pos'] || 3 == $this->field_config['acarreos']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['acarreos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['acarreos']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['acarreos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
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

    <TD class="scFormDataOdd css_iva_acarreo_line" id="hidden_field_data_iva_acarreo" style="<?php echo $sStyleHidden_iva_acarreo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_acarreo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_acarreo_label" style=""><span id="id_label_iva_acarreo"><?php echo $this->nm_new_label['iva_acarreo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_acarreo"]) &&  $this->nmgp_cmp_readonly["iva_acarreo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'][] = $rs->fields[0];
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
   $iva_acarreo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_acarreo_1))
          {
              foreach ($this->iva_acarreo_1 as $tmp_iva_acarreo)
              {
                  if (trim($tmp_iva_acarreo) === trim($cadaselect[1])) { $iva_acarreo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_acarreo) === trim($cadaselect[1])) { $iva_acarreo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_acarreo" value="<?php echo $this->form_encode_input($iva_acarreo) . "\">" . $iva_acarreo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_acarreo();
   $x = 0 ; 
   $iva_acarreo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_acarreo_1))
          {
              foreach ($this->iva_acarreo_1 as $tmp_iva_acarreo)
              {
                  if (trim($tmp_iva_acarreo) === trim($cadaselect[1])) { $iva_acarreo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_acarreo) === trim($cadaselect[1])) { $iva_acarreo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_acarreo_look))
          {
              $iva_acarreo_look = $this->iva_acarreo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_acarreo\" class=\"css_iva_acarreo_line\" style=\"" .  $sStyleReadLab_iva_acarreo . "\">" . $this->form_format_readonly("iva_acarreo", $this->form_encode_input($iva_acarreo_look)) . "</span><span id=\"id_read_off_iva_acarreo\" class=\"css_read_off_iva_acarreo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_acarreo . "\">";
   echo " <span id=\"idAjaxSelect_iva_acarreo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_acarreo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_acarreo\" name=\"iva_acarreo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_iva_acarreo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_acarreo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_acarreo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_acarreo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_acarreo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>


   <?php
   if (!isset($this->nm_new_label['rete_acarreo']))
   {
       $this->nm_new_label['rete_acarreo'] = "Rete Acarreo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rete_acarreo = $this->rete_acarreo;
   $sStyleHidden_rete_acarreo = '';
   if (isset($this->nmgp_cmp_hidden['rete_acarreo']) && $this->nmgp_cmp_hidden['rete_acarreo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rete_acarreo']);
       $sStyleHidden_rete_acarreo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rete_acarreo = 'display: none;';
   $sStyleReadInp_rete_acarreo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rete_acarreo']) && $this->nmgp_cmp_readonly['rete_acarreo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rete_acarreo']);
       $sStyleReadLab_rete_acarreo = '';
       $sStyleReadInp_rete_acarreo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rete_acarreo']) && $this->nmgp_cmp_hidden['rete_acarreo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rete_acarreo" value="<?php echo $this->form_encode_input($this->rete_acarreo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rete_acarreo_line" id="hidden_field_data_rete_acarreo" style="<?php echo $sStyleHidden_rete_acarreo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rete_acarreo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rete_acarreo_label" style=""><span id="id_label_rete_acarreo"><?php echo $this->nm_new_label['rete_acarreo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rete_acarreo"]) &&  $this->nmgp_cmp_readonly["rete_acarreo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'] = array(); 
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
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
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
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'][] = $rs->fields[0];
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
   $rete_acarreo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_acarreo_1))
          {
              foreach ($this->rete_acarreo_1 as $tmp_rete_acarreo)
              {
                  if (trim($tmp_rete_acarreo) === trim($cadaselect[1])) { $rete_acarreo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_acarreo) === trim($cadaselect[1])) { $rete_acarreo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rete_acarreo" value="<?php echo $this->form_encode_input($rete_acarreo) . "\">" . $rete_acarreo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rete_acarreo();
   $x = 0 ; 
   $rete_acarreo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_acarreo_1))
          {
              foreach ($this->rete_acarreo_1 as $tmp_rete_acarreo)
              {
                  if (trim($tmp_rete_acarreo) === trim($cadaselect[1])) { $rete_acarreo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_acarreo) === trim($cadaselect[1])) { $rete_acarreo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rete_acarreo_look))
          {
              $rete_acarreo_look = $this->rete_acarreo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rete_acarreo\" class=\"css_rete_acarreo_line\" style=\"" .  $sStyleReadLab_rete_acarreo . "\">" . $this->form_format_readonly("rete_acarreo", $this->form_encode_input($rete_acarreo_look)) . "</span><span id=\"id_read_off_rete_acarreo\" class=\"css_read_off_rete_acarreo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rete_acarreo . "\">";
   echo " <span id=\"idAjaxSelect_rete_acarreo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rete_acarreo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rete_acarreo\" name=\"rete_acarreo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_rete_acarreo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rete_acarreo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rete_acarreo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rete_acarreo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rete_acarreo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['id']))
    {
        $this->nm_new_label['id'] = "Causación";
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

    <TD class="scFormDataOdd css_id_line" id="hidden_field_data_id" style="<?php echo $sStyleHidden_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_label" style=""><span id="id_label_id"><?php echo $this->nm_new_label['id']; ?></span></span><br><span id="id_read_on_id" class="css_id_line" style="<?php echo $sStyleReadLab_id; ?>"><?php echo $this->form_format_readonly("id", $this->form_encode_input($this->id)); ?></span><span id="id_read_off_id" class="css_read_off_id" style="<?php echo $sStyleReadInp_id; ?>"><input type="hidden" name="id" value="<?php echo $this->form_encode_input($id) . "\">"?><span id="id_ajax_label_id"><?php echo nl2br($id); ?></span>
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
    if (!isset($this->nm_new_label['estado']))
    {
        $this->nm_new_label['estado'] = "Estado";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $estado = $this->estado;
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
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
<?php if (isset($this->nmgp_cmp_hidden['estado']) && $this->nmgp_cmp_hidden['estado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_estado_line" id="hidden_field_data_estado" style="<?php echo $sStyleHidden_estado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_estado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_estado_label" style=""><span id="id_label_estado"><?php echo $this->nm_new_label['estado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["estado"]) &&  $this->nmgp_cmp_readonly["estado"] == "on") { 

 ?>
<input type="hidden" name="estado" value="<?php echo $this->form_encode_input($estado) . "\">" . $estado . ""; ?>
<?php } else { ?>
<span id="id_read_on_estado" class="sc-ui-readonly-estado css_estado_line" style="<?php echo $sStyleReadLab_estado; ?>"><?php echo $this->form_format_readonly("estado", $this->form_encode_input($this->estado)); ?></span><span id="id_read_off_estado" class="css_read_off_estado<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_estado; ?>">
 <input class="sc-js-input scFormObjectOdd css_estado_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_estado" type=text name="estado" value="<?php echo $this->form_encode_input($estado) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=2"; } ?> alt="{datatype: 'integer', maxLength: 2, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['estado']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['estado']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['estado']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_estado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['flete_en_costo']))
    {
        $this->nm_new_label['flete_en_costo'] = "¿Incluir flete en costo del producto?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $flete_en_costo = $this->flete_en_costo;
   $sStyleHidden_flete_en_costo = '';
   if (isset($this->nmgp_cmp_hidden['flete_en_costo']) && $this->nmgp_cmp_hidden['flete_en_costo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['flete_en_costo']);
       $sStyleHidden_flete_en_costo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_flete_en_costo = 'display: none;';
   $sStyleReadInp_flete_en_costo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['flete_en_costo']) && $this->nmgp_cmp_readonly['flete_en_costo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['flete_en_costo']);
       $sStyleReadLab_flete_en_costo = '';
       $sStyleReadInp_flete_en_costo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['flete_en_costo']) && $this->nmgp_cmp_hidden['flete_en_costo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="flete_en_costo" value="<?php echo $this->form_encode_input($flete_en_costo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_flete_en_costo_line" id="hidden_field_data_flete_en_costo" style="<?php echo $sStyleHidden_flete_en_costo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_flete_en_costo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_flete_en_costo_label" style=""><span id="id_label_flete_en_costo"><?php echo $this->nm_new_label['flete_en_costo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["flete_en_costo"]) &&  $this->nmgp_cmp_readonly["flete_en_costo"] == "on") { 

 if ("1" == $this->flete_en_costo) { $flete_en_costo_look = "SI";} 
 if ("2" == $this->flete_en_costo) { $flete_en_costo_look = "NO";} 
?>
<input type="hidden" name="flete_en_costo" value="<?php echo $this->form_encode_input($flete_en_costo) . "\">" . $flete_en_costo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->flete_en_costo) { $flete_en_costo_look = "SI";} 
 if ("2" == $this->flete_en_costo) { $flete_en_costo_look = "NO";} 
?>
<span id="id_read_on_flete_en_costo"  class="css_flete_en_costo_line" style="<?php echo $sStyleReadLab_flete_en_costo; ?>"><?php echo $this->form_format_readonly("flete_en_costo", $this->form_encode_input($flete_en_costo_look)); ?></span><span id="id_read_off_flete_en_costo" class="css_read_off_flete_en_costo css_flete_en_costo_line" style="<?php echo $sStyleReadInp_flete_en_costo; ?>"><div id="idAjaxRadio_flete_en_costo" style="display: inline-block"  class="css_flete_en_costo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_flete_en_costo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-flete_en_costo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-flete_en_costo sc-ui-radio-flete_en_costo sc-js-input" type=radio name="flete_en_costo" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_flete_en_costo'][] = '1'; ?>
<?php  if ("1" == $this->flete_en_costo)  { echo " checked" ;} ?><?php  if (empty($this->flete_en_costo)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_flete_en_costo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-flete_en_costo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-flete_en_costo sc-ui-radio-flete_en_costo sc-js-input" type=radio name="flete_en_costo" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['causacion_sin_oc_mob']['Lookup_flete_en_costo'][] = '2'; ?>
<?php  if ("2" == $this->flete_en_costo)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_flete_en_costo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_flete_en_costo_text"></span></td></tr></table></td></tr></table> </TD>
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

    <TD class="scFormDataOdd css_saldo_credito_line" id="hidden_field_data_saldo_credito" style="<?php echo $sStyleHidden_saldo_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_saldo_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_saldo_credito_label" style=""><span id="id_label_saldo_credito"><?php echo $this->nm_new_label['saldo_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["saldo_credito"]) &&  $this->nmgp_cmp_readonly["saldo_credito"] == "on") { 

 ?>
<input type="hidden" name="saldo_credito" value="<?php echo $this->form_encode_input($saldo_credito) . "\">" . $saldo_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_saldo_credito" class="sc-ui-readonly-saldo_credito css_saldo_credito_line" style="<?php echo $sStyleReadLab_saldo_credito; ?>"><?php echo $this->form_format_readonly("saldo_credito", $this->form_encode_input($this->saldo_credito)); ?></span><span id="id_read_off_saldo_credito" class="css_read_off_saldo_credito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_saldo_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_saldo_credito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_saldo_credito" type=text name="saldo_credito" value="<?php echo $this->form_encode_input($saldo_credito) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=20"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_credito']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['saldo_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['saldo_credito']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['saldo_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_saldo_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_saldo_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
