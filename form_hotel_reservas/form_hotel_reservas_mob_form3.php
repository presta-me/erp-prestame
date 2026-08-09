<div id="form_hotel_reservas_mob_form3" style='<?php echo ($this->tabCssClass["form_hotel_reservas_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_fecha']))
    {
        $this->nm_new_label['ant_fecha'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_fecha = $this->ant_fecha;
   $sStyleHidden_ant_fecha = '';
   if (isset($this->nmgp_cmp_hidden['ant_fecha']) && $this->nmgp_cmp_hidden['ant_fecha'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_fecha']);
       $sStyleHidden_ant_fecha = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_fecha = 'display: none;';
   $sStyleReadInp_ant_fecha = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_fecha']) && $this->nmgp_cmp_readonly['ant_fecha'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_fecha']);
       $sStyleReadLab_ant_fecha = '';
       $sStyleReadInp_ant_fecha = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_fecha']) && $this->nmgp_cmp_hidden['ant_fecha'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_fecha" value="<?php echo $this->form_encode_input($ant_fecha) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_fecha_line" id="hidden_field_data_ant_fecha" style="<?php echo $sStyleHidden_ant_fecha; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_fecha_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_fecha_label" style=""><span id="id_label_ant_fecha"><?php echo $this->nm_new_label['ant_fecha']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_fecha"]) &&  $this->nmgp_cmp_readonly["ant_fecha"] == "on") { 

 ?>
<input type="hidden" name="ant_fecha" value="<?php echo $this->form_encode_input($ant_fecha) . "\">" . $ant_fecha . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_fecha" class="sc-ui-readonly-ant_fecha css_ant_fecha_line" style="<?php echo $sStyleReadLab_ant_fecha; ?>"><?php echo $this->form_format_readonly("ant_fecha", $this->form_encode_input($ant_fecha)); ?></span><span id="id_read_off_ant_fecha" class="css_read_off_ant_fecha<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_fecha; ?>"><?php
$tmp_form_data = $this->field_config['ant_fecha']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_ant_fecha_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ant_fecha" type=text name="ant_fecha" value="<?php echo $this->form_encode_input($ant_fecha) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['ant_fecha']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['ant_fecha']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_fecha_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_fecha_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ant_tipo_ingreso']))
   {
       $this->nm_new_label['ant_tipo_ingreso'] = "Tipo ingreso";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_tipo_ingreso = $this->ant_tipo_ingreso;
   $sStyleHidden_ant_tipo_ingreso = '';
   if (isset($this->nmgp_cmp_hidden['ant_tipo_ingreso']) && $this->nmgp_cmp_hidden['ant_tipo_ingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_tipo_ingreso']);
       $sStyleHidden_ant_tipo_ingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_tipo_ingreso = 'display: none;';
   $sStyleReadInp_ant_tipo_ingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_tipo_ingreso']) && $this->nmgp_cmp_readonly['ant_tipo_ingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_tipo_ingreso']);
       $sStyleReadLab_ant_tipo_ingreso = '';
       $sStyleReadInp_ant_tipo_ingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_tipo_ingreso']) && $this->nmgp_cmp_hidden['ant_tipo_ingreso'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ant_tipo_ingreso" value="<?php echo $this->form_encode_input($this->ant_tipo_ingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_tipo_ingreso_line" id="hidden_field_data_ant_tipo_ingreso" style="<?php echo $sStyleHidden_ant_tipo_ingreso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_tipo_ingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_tipo_ingreso_label" style=""><span id="id_label_ant_tipo_ingreso"><?php echo $this->nm_new_label['ant_tipo_ingreso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_tipo_ingreso"]) &&  $this->nmgp_cmp_readonly["ant_tipo_ingreso"] == "on") { 

$ant_tipo_ingreso_look = "";
 if ($this->ant_tipo_ingreso == "9") { $ant_tipo_ingreso_look .= "CAJA" ;} 
 if ($this->ant_tipo_ingreso == "6") { $ant_tipo_ingreso_look .= "BANCO" ;} 
 if (empty($ant_tipo_ingreso_look)) { $ant_tipo_ingreso_look = $this->ant_tipo_ingreso; }
?>
<input type="hidden" name="ant_tipo_ingreso" value="<?php echo $this->form_encode_input($ant_tipo_ingreso) . "\">" . $ant_tipo_ingreso_look . ""; ?>
<?php } else { ?>
<?php

$ant_tipo_ingreso_look = "";
 if ($this->ant_tipo_ingreso == "9") { $ant_tipo_ingreso_look .= "CAJA" ;} 
 if ($this->ant_tipo_ingreso == "6") { $ant_tipo_ingreso_look .= "BANCO" ;} 
 if (empty($ant_tipo_ingreso_look)) { $ant_tipo_ingreso_look = $this->ant_tipo_ingreso; }
?>
<span id="id_read_on_ant_tipo_ingreso" class="css_ant_tipo_ingreso_line"  style="<?php echo $sStyleReadLab_ant_tipo_ingreso; ?>"><?php echo $this->form_format_readonly("ant_tipo_ingreso", $this->form_encode_input($ant_tipo_ingreso_look)); ?></span><span id="id_read_off_ant_tipo_ingreso" class="css_read_off_ant_tipo_ingreso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_ant_tipo_ingreso; ?>">
 <span id="idAjaxSelect_ant_tipo_ingreso" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_ant_tipo_ingreso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ant_tipo_ingreso" name="ant_tipo_ingreso" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="9" <?php  if ($this->ant_tipo_ingreso == "9") { echo " selected" ;} ?>>CAJA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_tipo_ingreso'][] = '9'; ?>
 <option  value="6" <?php  if ($this->ant_tipo_ingreso == "6") { echo " selected" ;} ?>>BANCO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_tipo_ingreso'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_tipo_ingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_tipo_ingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_valor']))
    {
        $this->nm_new_label['ant_valor'] = "Valor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_valor = $this->ant_valor;
   $sStyleHidden_ant_valor = '';
   if (isset($this->nmgp_cmp_hidden['ant_valor']) && $this->nmgp_cmp_hidden['ant_valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_valor']);
       $sStyleHidden_ant_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_valor = 'display: none;';
   $sStyleReadInp_ant_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_valor']) && $this->nmgp_cmp_readonly['ant_valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_valor']);
       $sStyleReadLab_ant_valor = '';
       $sStyleReadInp_ant_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_valor']) && $this->nmgp_cmp_hidden['ant_valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_valor" value="<?php echo $this->form_encode_input($ant_valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_valor_line" id="hidden_field_data_ant_valor" style="<?php echo $sStyleHidden_ant_valor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_valor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_valor_label" style=""><span id="id_label_ant_valor"><?php echo $this->nm_new_label['ant_valor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_valor"]) &&  $this->nmgp_cmp_readonly["ant_valor"] == "on") { 

 ?>
<input type="hidden" name="ant_valor" value="<?php echo $this->form_encode_input($ant_valor) . "\">" . $ant_valor . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_valor" class="sc-ui-readonly-ant_valor css_ant_valor_line" style="<?php echo $sStyleReadLab_ant_valor; ?>"><?php echo $this->form_format_readonly("ant_valor", $this->form_encode_input($this->ant_valor)); ?></span><span id="id_read_off_ant_valor" class="css_read_off_ant_valor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_valor; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_valor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ant_valor" type=text name="ant_valor" value="<?php echo $this->form_encode_input($ant_valor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_valor']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_valor']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_valor']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_valor']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ant_medio_pago_efect']))
   {
       $this->nm_new_label['ant_medio_pago_efect'] = "Medio de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_medio_pago_efect = $this->ant_medio_pago_efect;
   $sStyleHidden_ant_medio_pago_efect = '';
   if (isset($this->nmgp_cmp_hidden['ant_medio_pago_efect']) && $this->nmgp_cmp_hidden['ant_medio_pago_efect'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_medio_pago_efect']);
       $sStyleHidden_ant_medio_pago_efect = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_medio_pago_efect = 'display: none;';
   $sStyleReadInp_ant_medio_pago_efect = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_medio_pago_efect']) && $this->nmgp_cmp_readonly['ant_medio_pago_efect'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_medio_pago_efect']);
       $sStyleReadLab_ant_medio_pago_efect = '';
       $sStyleReadInp_ant_medio_pago_efect = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_medio_pago_efect']) && $this->nmgp_cmp_hidden['ant_medio_pago_efect'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ant_medio_pago_efect" value="<?php echo $this->form_encode_input($this->ant_medio_pago_efect) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_medio_pago_efect_line" id="hidden_field_data_ant_medio_pago_efect" style="<?php echo $sStyleHidden_ant_medio_pago_efect; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_medio_pago_efect_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_medio_pago_efect_label" style=""><span id="id_label_ant_medio_pago_efect"><?php echo $this->nm_new_label['ant_medio_pago_efect']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_medio_pago_efect"]) &&  $this->nmgp_cmp_readonly["ant_medio_pago_efect"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $en_grupos_val_str = "";
   if (!empty($this->en_grupos))
   {
       if (is_array($this->en_grupos))
       {
           $Tmp_array = $this->en_grupos;
       }
       else
       {
           $Tmp_array = explode(";", $this->en_grupos);
       }
       $en_grupos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $en_grupos_val_str)
          {
             $en_grupos_val_str .= ", ";
          }
          $en_grupos_val_str .= $Tmp_val_cmp;
       }
   }
   $hb_es_principal_val_str = "''";
   if (!empty($this->hb_es_principal))
   {
       if (is_array($this->hb_es_principal))
       {
           $Tmp_array = $this->hb_es_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->hb_es_principal);
       }
       $hb_es_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hb_es_principal_val_str)
          {
             $hb_es_principal_val_str .= ", ";
          }
          $hb_es_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT tipo_medio, nombre  FROM medios_pago WHERE tipo_medio NOT IN (7, 8, 3, 5)   ORDER BY tipo_medio";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'][] = $rs->fields[0];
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
   $ant_medio_pago_efect_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ant_medio_pago_efect_1))
          {
              foreach ($this->ant_medio_pago_efect_1 as $tmp_ant_medio_pago_efect)
              {
                  if (trim($tmp_ant_medio_pago_efect) === trim($cadaselect[1])) { $ant_medio_pago_efect_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ant_medio_pago_efect) === trim($cadaselect[1])) { $ant_medio_pago_efect_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ant_medio_pago_efect" value="<?php echo $this->form_encode_input($ant_medio_pago_efect) . "\">" . $ant_medio_pago_efect_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ant_medio_pago_efect();
   $x = 0 ; 
   $ant_medio_pago_efect_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ant_medio_pago_efect_1))
          {
              foreach ($this->ant_medio_pago_efect_1 as $tmp_ant_medio_pago_efect)
              {
                  if (trim($tmp_ant_medio_pago_efect) === trim($cadaselect[1])) { $ant_medio_pago_efect_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ant_medio_pago_efect) === trim($cadaselect[1])) { $ant_medio_pago_efect_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ant_medio_pago_efect_look))
          {
              $ant_medio_pago_efect_look = $this->ant_medio_pago_efect;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ant_medio_pago_efect\" class=\"css_ant_medio_pago_efect_line\" style=\"" .  $sStyleReadLab_ant_medio_pago_efect . "\">" . $this->form_format_readonly("ant_medio_pago_efect", $this->form_encode_input($ant_medio_pago_efect_look)) . "</span><span id=\"id_read_off_ant_medio_pago_efect\" class=\"css_read_off_ant_medio_pago_efect" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ant_medio_pago_efect . "\">";
   echo " <span id=\"idAjaxSelect_ant_medio_pago_efect\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ant_medio_pago_efect_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ant_medio_pago_efect\" name=\"ant_medio_pago_efect\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_efect'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ant_medio_pago_efect) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ant_medio_pago_efect)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_medio_pago_efect_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_medio_pago_efect_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ant_medio_pago_banco']))
   {
       $this->nm_new_label['ant_medio_pago_banco'] = "Medio de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_medio_pago_banco = $this->ant_medio_pago_banco;
   $sStyleHidden_ant_medio_pago_banco = '';
   if (isset($this->nmgp_cmp_hidden['ant_medio_pago_banco']) && $this->nmgp_cmp_hidden['ant_medio_pago_banco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_medio_pago_banco']);
       $sStyleHidden_ant_medio_pago_banco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_medio_pago_banco = 'display: none;';
   $sStyleReadInp_ant_medio_pago_banco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_medio_pago_banco']) && $this->nmgp_cmp_readonly['ant_medio_pago_banco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_medio_pago_banco']);
       $sStyleReadLab_ant_medio_pago_banco = '';
       $sStyleReadInp_ant_medio_pago_banco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_medio_pago_banco']) && $this->nmgp_cmp_hidden['ant_medio_pago_banco'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ant_medio_pago_banco" value="<?php echo $this->form_encode_input($this->ant_medio_pago_banco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_medio_pago_banco_line" id="hidden_field_data_ant_medio_pago_banco" style="<?php echo $sStyleHidden_ant_medio_pago_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_medio_pago_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_medio_pago_banco_label" style=""><span id="id_label_ant_medio_pago_banco"><?php echo $this->nm_new_label['ant_medio_pago_banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_medio_pago_banco"]) &&  $this->nmgp_cmp_readonly["ant_medio_pago_banco"] == "on") { 

$ant_medio_pago_banco_look = "";
 if ($this->ant_medio_pago_banco == "1") { $ant_medio_pago_banco_look .= "TRANS. ELECTRONICA" ;} 
 if ($this->ant_medio_pago_banco == "2") { $ant_medio_pago_banco_look .= "CHEQUE" ;} 
 if ($this->ant_medio_pago_banco == "3") { $ant_medio_pago_banco_look .= "OTRO" ;} 
 if (empty($ant_medio_pago_banco_look)) { $ant_medio_pago_banco_look = $this->ant_medio_pago_banco; }
?>
<input type="hidden" name="ant_medio_pago_banco" value="<?php echo $this->form_encode_input($ant_medio_pago_banco) . "\">" . $ant_medio_pago_banco_look . ""; ?>
<?php } else { ?>
<?php

$ant_medio_pago_banco_look = "";
 if ($this->ant_medio_pago_banco == "1") { $ant_medio_pago_banco_look .= "TRANS. ELECTRONICA" ;} 
 if ($this->ant_medio_pago_banco == "2") { $ant_medio_pago_banco_look .= "CHEQUE" ;} 
 if ($this->ant_medio_pago_banco == "3") { $ant_medio_pago_banco_look .= "OTRO" ;} 
 if (empty($ant_medio_pago_banco_look)) { $ant_medio_pago_banco_look = $this->ant_medio_pago_banco; }
?>
<span id="id_read_on_ant_medio_pago_banco" class="css_ant_medio_pago_banco_line"  style="<?php echo $sStyleReadLab_ant_medio_pago_banco; ?>"><?php echo $this->form_format_readonly("ant_medio_pago_banco", $this->form_encode_input($ant_medio_pago_banco_look)); ?></span><span id="id_read_off_ant_medio_pago_banco" class="css_read_off_ant_medio_pago_banco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_ant_medio_pago_banco; ?>">
 <span id="idAjaxSelect_ant_medio_pago_banco" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_ant_medio_pago_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ant_medio_pago_banco" name="ant_medio_pago_banco" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_banco'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->ant_medio_pago_banco == "1") { echo " selected" ;} ?>>TRANS. ELECTRONICA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_banco'][] = '1'; ?>
 <option  value="2" <?php  if ($this->ant_medio_pago_banco == "2") { echo " selected" ;} ?>>CHEQUE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_banco'][] = '2'; ?>
 <option  value="3" <?php  if ($this->ant_medio_pago_banco == "3") { echo " selected" ;} ?>>OTRO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_medio_pago_banco'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_medio_pago_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_medio_pago_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ant_operador']))
   {
       $this->nm_new_label['ant_operador'] = "Operador";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_operador = $this->ant_operador;
   $sStyleHidden_ant_operador = '';
   if (isset($this->nmgp_cmp_hidden['ant_operador']) && $this->nmgp_cmp_hidden['ant_operador'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_operador']);
       $sStyleHidden_ant_operador = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_operador = 'display: none;';
   $sStyleReadInp_ant_operador = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_operador']) && $this->nmgp_cmp_readonly['ant_operador'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_operador']);
       $sStyleReadLab_ant_operador = '';
       $sStyleReadInp_ant_operador = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_operador']) && $this->nmgp_cmp_hidden['ant_operador'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ant_operador" value="<?php echo $this->form_encode_input($this->ant_operador) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_operador_line" id="hidden_field_data_ant_operador" style="<?php echo $sStyleHidden_ant_operador; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_operador_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_operador_label" style=""><span id="id_label_ant_operador"><?php echo $this->nm_new_label['ant_operador']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_operador"]) &&  $this->nmgp_cmp_readonly["ant_operador"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $nm_comando = "SELECT id_comi, tarjeta  FROM comision_bancos  WHERE tipo='$this->ant_medio_pago_efect' ORDER BY tarjeta";

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'][] = $rs->fields[0];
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
   $ant_operador_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ant_operador_1))
          {
              foreach ($this->ant_operador_1 as $tmp_ant_operador)
              {
                  if (trim($tmp_ant_operador) === trim($cadaselect[1])) { $ant_operador_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ant_operador) === trim($cadaselect[1])) { $ant_operador_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ant_operador" value="<?php echo $this->form_encode_input($ant_operador) . "\">" . $ant_operador_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ant_operador();
   $x = 0 ; 
   $ant_operador_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ant_operador_1))
          {
              foreach ($this->ant_operador_1 as $tmp_ant_operador)
              {
                  if (trim($tmp_ant_operador) === trim($cadaselect[1])) { $ant_operador_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ant_operador) === trim($cadaselect[1])) { $ant_operador_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ant_operador_look))
          {
              $ant_operador_look = $this->ant_operador;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ant_operador\" class=\"css_ant_operador_line\" style=\"" .  $sStyleReadLab_ant_operador . "\">" . $this->form_format_readonly("ant_operador", $this->form_encode_input($ant_operador_look)) . "</span><span id=\"id_read_off_ant_operador\" class=\"css_read_off_ant_operador" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ant_operador . "\">";
   echo " <span id=\"idAjaxSelect_ant_operador\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ant_operador_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ant_operador\" name=\"ant_operador\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_operador'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ant_operador) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ant_operador)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_operador_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_operador_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_recibo']))
    {
        $this->nm_new_label['ant_recibo'] = "No. recibo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_recibo = $this->ant_recibo;
   $sStyleHidden_ant_recibo = '';
   if (isset($this->nmgp_cmp_hidden['ant_recibo']) && $this->nmgp_cmp_hidden['ant_recibo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_recibo']);
       $sStyleHidden_ant_recibo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_recibo = 'display: none;';
   $sStyleReadInp_ant_recibo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_recibo']) && $this->nmgp_cmp_readonly['ant_recibo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_recibo']);
       $sStyleReadLab_ant_recibo = '';
       $sStyleReadInp_ant_recibo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_recibo']) && $this->nmgp_cmp_hidden['ant_recibo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_recibo" value="<?php echo $this->form_encode_input($ant_recibo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_recibo_line" id="hidden_field_data_ant_recibo" style="<?php echo $sStyleHidden_ant_recibo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_recibo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_recibo_label" style=""><span id="id_label_ant_recibo"><?php echo $this->nm_new_label['ant_recibo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_recibo"]) &&  $this->nmgp_cmp_readonly["ant_recibo"] == "on") { 

 ?>
<input type="hidden" name="ant_recibo" value="<?php echo $this->form_encode_input($ant_recibo) . "\">" . $ant_recibo . ""; ?>
<?php } else { ?>
<span id="id_read_on_ant_recibo" class="sc-ui-readonly-ant_recibo css_ant_recibo_line" style="<?php echo $sStyleReadLab_ant_recibo; ?>"><?php echo $this->form_format_readonly("ant_recibo", $this->form_encode_input($this->ant_recibo)); ?></span><span id="id_read_off_ant_recibo" class="css_read_off_ant_recibo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_recibo; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_recibo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ant_recibo" type=text name="ant_recibo" value="<?php echo $this->form_encode_input($ant_recibo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_recibo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_recibo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_cuenta_banco']))
    {
        $this->nm_new_label['ant_cuenta_banco'] = "Cuenta bancaría destino";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_cuenta_banco = $this->ant_cuenta_banco;
   $sStyleHidden_ant_cuenta_banco = '';
   if (isset($this->nmgp_cmp_hidden['ant_cuenta_banco']) && $this->nmgp_cmp_hidden['ant_cuenta_banco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_cuenta_banco']);
       $sStyleHidden_ant_cuenta_banco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_cuenta_banco = 'display: none;';
   $sStyleReadInp_ant_cuenta_banco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_cuenta_banco']) && $this->nmgp_cmp_readonly['ant_cuenta_banco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_cuenta_banco']);
       $sStyleReadLab_ant_cuenta_banco = '';
       $sStyleReadInp_ant_cuenta_banco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_cuenta_banco']) && $this->nmgp_cmp_hidden['ant_cuenta_banco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_cuenta_banco" value="<?php echo $this->form_encode_input($ant_cuenta_banco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_cuenta_banco_line" id="hidden_field_data_ant_cuenta_banco" style="<?php echo $sStyleHidden_ant_cuenta_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_cuenta_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_cuenta_banco_label" style=""><span id="id_label_ant_cuenta_banco"><?php echo $this->nm_new_label['ant_cuenta_banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ant_cuenta_banco"]) &&  $this->nmgp_cmp_readonly["ant_cuenta_banco"] == "on") { 

 ?>
<input type="hidden" name="ant_cuenta_banco" value="<?php echo $this->form_encode_input($ant_cuenta_banco) . "\">" . $ant_cuenta_banco . ""; ?>
<?php } else { ?>

<?php
$aRecData['ant_cuenta_banco'] = $this->ant_cuenta_banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ant_cuenta_banco");

   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $en_grupos_val_str = "";
   if (!empty($this->en_grupos))
   {
       if (is_array($this->en_grupos))
       {
           $Tmp_array = $this->en_grupos;
       }
       else
       {
           $Tmp_array = explode(";", $this->en_grupos);
       }
       $en_grupos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $en_grupos_val_str)
          {
             $en_grupos_val_str .= ", ";
          }
          $en_grupos_val_str .= $Tmp_val_cmp;
       }
   }
   $hb_es_principal_val_str = "''";
   if (!empty($this->hb_es_principal))
   {
       if (is_array($this->hb_es_principal))
       {
           $Tmp_array = $this->hb_es_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->hb_es_principal);
       }
       $hb_es_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hb_es_principal_val_str)
          {
             $hb_es_principal_val_str .= ", ";
          }
          $hb_es_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' - ',nombre) FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&' - '&nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   if ('' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ant_cuenta_banco])) ? $aLookup[0][$unformatted_value_ant_cuenta_banco] : $this->ant_cuenta_banco;
$ant_cuenta_banco_look = (isset($aLookup[0][$unformatted_value_ant_cuenta_banco])) ? $aLookup[0][$unformatted_value_ant_cuenta_banco] : $this->ant_cuenta_banco;
?>
<span id="id_read_on_ant_cuenta_banco" class="sc-ui-readonly-ant_cuenta_banco css_ant_cuenta_banco_line" style="<?php echo $sStyleReadLab_ant_cuenta_banco; ?>"><?php echo $this->form_format_readonly("ant_cuenta_banco", str_replace("<", "&lt;", $ant_cuenta_banco_look)); ?></span><span id="id_read_off_ant_cuenta_banco" class="css_read_off_ant_cuenta_banco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ant_cuenta_banco; ?>">
 <input class="sc-js-input scFormObjectOdd css_ant_cuenta_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_ant_cuenta_banco" type=text name="ant_cuenta_banco" value="<?php echo $this->form_encode_input($ant_cuenta_banco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['ant_cuenta_banco']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['ant_cuenta_banco']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['ant_cuenta_banco']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['ant_cuenta_banco'] = $this->ant_cuenta_banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'] = array(); 
    }

   $old_value_id = $this->id;
   $old_value_cliente_id = $this->cliente_id;
   $old_value_telefono = $this->telefono;
   $old_value_cantidad_noches = $this->cantidad_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ant_fecha = $this->ant_fecha;
   $old_value_ant_valor = $this->ant_valor;
   $old_value_ant_cuenta_banco = $this->ant_cuenta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("ant_cuenta_banco");

   $unformatted_value_id = $this->id;
   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_telefono = $this->telefono;
   $unformatted_value_cantidad_noches = $this->cantidad_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ant_fecha = $this->ant_fecha;
   $unformatted_value_ant_valor = $this->ant_valor;
   $unformatted_value_ant_cuenta_banco = $this->ant_cuenta_banco;

   $en_grupos_val_str = "";
   if (!empty($this->en_grupos))
   {
       if (is_array($this->en_grupos))
       {
           $Tmp_array = $this->en_grupos;
       }
       else
       {
           $Tmp_array = explode(";", $this->en_grupos);
       }
       $en_grupos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $en_grupos_val_str)
          {
             $en_grupos_val_str .= ", ";
          }
          $en_grupos_val_str .= $Tmp_val_cmp;
       }
   }
   $hb_es_principal_val_str = "''";
   if (!empty($this->hb_es_principal))
   {
       if (is_array($this->hb_es_principal))
       {
           $Tmp_array = $this->hb_es_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->hb_es_principal);
       }
       $hb_es_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $hb_es_principal_val_str)
          {
             $hb_es_principal_val_str .= ", ";
          }
          $hb_es_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' - ',nombre) FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&' - '&nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->ant_cuenta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->id = $old_value_id;
   $this->cliente_id = $old_value_cliente_id;
   $this->telefono = $old_value_telefono;
   $this->cantidad_noches = $old_value_cantidad_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ant_fecha = $old_value_ant_fecha;
   $this->ant_valor = $old_value_ant_valor;
   $this->ant_cuenta_banco = $old_value_ant_cuenta_banco;

   if ('' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco && '' != $this->ant_cuenta_banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['Lookup_ant_cuenta_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_ant_cuenta_banco])) ? $aLookup[0][$unformatted_value_ant_cuenta_banco] : '';
$ant_cuenta_banco_look = (isset($aLookup[0][$unformatted_value_ant_cuenta_banco])) ? $aLookup[0][$unformatted_value_ant_cuenta_banco] : '';
?>
<select id="id_ac_ant_cuenta_banco" class="scFormObjectOdd sc-ui-autocomp-ant_cuenta_banco css_ant_cuenta_banco_obj"><?php if ('' != $unformatted_value_ant_cuenta_banco) { ?><option value="<?php echo $unformatted_value_ant_cuenta_banco ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_cuenta_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_cuenta_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['btn_insertar_anticipo']))
    {
        $this->nm_new_label['btn_insertar_anticipo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $btn_insertar_anticipo = $this->btn_insertar_anticipo;
   $sStyleHidden_btn_insertar_anticipo = '';
   if (isset($this->nmgp_cmp_hidden['btn_insertar_anticipo']) && $this->nmgp_cmp_hidden['btn_insertar_anticipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['btn_insertar_anticipo']);
       $sStyleHidden_btn_insertar_anticipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_btn_insertar_anticipo = 'display: none;';
   $sStyleReadInp_btn_insertar_anticipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['btn_insertar_anticipo']) && $this->nmgp_cmp_readonly['btn_insertar_anticipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['btn_insertar_anticipo']);
       $sStyleReadLab_btn_insertar_anticipo = '';
       $sStyleReadInp_btn_insertar_anticipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['btn_insertar_anticipo']) && $this->nmgp_cmp_hidden['btn_insertar_anticipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="btn_insertar_anticipo" value="<?php echo $this->form_encode_input($btn_insertar_anticipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_btn_insertar_anticipo_line" id="hidden_field_data_btn_insertar_anticipo" style="<?php echo $sStyleHidden_btn_insertar_anticipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_btn_insertar_anticipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_btn_insertar_anticipo_label" style=""><span id="id_label_btn_insertar_anticipo"><?php echo $this->nm_new_label['btn_insertar_anticipo']; ?></span></span><br><span id="id_ajax_label_btn_insertar_anticipo"><?php echo $btn_insertar_anticipo?></span>
<input type="hidden" name="btn_insertar_anticipo" value="<?php echo $this->form_encode_input($btn_insertar_anticipo); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_btn_insertar_anticipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_btn_insertar_anticipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_btn_insertar_anticipo_dumb = ('' == $sStyleHidden_btn_insertar_anticipo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_btn_insertar_anticipo_dumb" style="<?php echo $sStyleHidden_btn_insertar_anticipo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>DETALLES ANTICIPOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ant_detalle']))
    {
        $this->nm_new_label['ant_detalle'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ant_detalle = $this->ant_detalle;
   $sStyleHidden_ant_detalle = '';
   if (isset($this->nmgp_cmp_hidden['ant_detalle']) && $this->nmgp_cmp_hidden['ant_detalle'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ant_detalle']);
       $sStyleHidden_ant_detalle = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ant_detalle = 'display: none;';
   $sStyleReadInp_ant_detalle = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ant_detalle']) && $this->nmgp_cmp_readonly['ant_detalle'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ant_detalle']);
       $sStyleReadLab_ant_detalle = '';
       $sStyleReadInp_ant_detalle = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ant_detalle']) && $this->nmgp_cmp_hidden['ant_detalle'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ant_detalle" value="<?php echo $this->form_encode_input($ant_detalle) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ant_detalle_line" id="hidden_field_data_ant_detalle" style="<?php echo $sStyleHidden_ant_detalle; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ant_detalle_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ant_detalle_label" style=""><span id="id_label_ant_detalle"><?php echo $this->nm_new_label['ant_detalle']; ?></span></span><br><span id="id_ajax_label_ant_detalle"><?php echo $ant_detalle?></span>
<input type="hidden" name="ant_detalle" value="<?php echo $this->form_encode_input($ant_detalle); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ant_detalle_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ant_detalle_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
</td></tr>
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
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
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-9", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-10", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-11", "", "");?>
 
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
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
<script> 
<?php
 $NM_pag_atual = "form_hotel_reservas_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_hotel_reservas_mob_form" . $this->nmgp_ancora;
 }
?>
<?php
if (!$this->nmgp_form_empty) {
?>
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.width='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.height='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.display='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.overflow='visible';
<?php
}
else {
?>
  $(".sc-ui-page-tab-line").hide();
  $("#sc-id-required-row").hide();
<?php
}
?>
</script> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_hotel_reservas_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_hotel_reservas_mob");
 parent.scAjaxDetailHeight("form_hotel_reservas_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_hotel_reservas_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_hotel_reservas_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['sc_modal'])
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
	function scBtnFn_anular_reserva() {
		if ($("#sc_anular_reserva_top").length && $("#sc_anular_reserva_top").is(":visible")) {
			sc_btn_anular_reserva()
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-5").length && $("#sc_b_new_t.sc-unique-btn-5").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-6").length && $("#sc_b_ins_t.sc-unique-btn-6").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-3").length && $("#sc_b_upd_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-7").length && $("#sc_b_upd_t.sc-unique-btn-7").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_agregar_anticipo() {
		if ($("#sc_agregar_anticipo_top").length && $("#sc_agregar_anticipo_top").is(":visible")) {
			sc_btn_agregar_anticipo()
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-12").length && $("#sc_b_sai_b.sc-unique-btn-12").is(":visible")) {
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
		if ($("#sc_b_ini_b.sc-unique-btn-8").length && $("#sc_b_ini_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-9").length && $("#sc_b_ret_b.sc-unique-btn-9").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-10").length && $("#sc_b_avc_b.sc-unique-btn-10").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-11").length && $("#sc_b_fim_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('final');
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
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_reservas_mob']['buttonStatus'] = $this->nmgp_botoes;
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
