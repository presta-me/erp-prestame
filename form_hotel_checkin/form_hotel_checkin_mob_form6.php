<div id="form_hotel_checkin_mob_form6" style='<?php echo ($this->tabCssClass["form_hotel_checkin_mob_form6"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fec_ing']))
    {
        $this->nm_new_label['fec_ing'] = "Fecha ingreso";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fec_ing = $this->fec_ing;
   $sStyleHidden_fec_ing = '';
   if (isset($this->nmgp_cmp_hidden['fec_ing']) && $this->nmgp_cmp_hidden['fec_ing'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fec_ing']);
       $sStyleHidden_fec_ing = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fec_ing = 'display: none;';
   $sStyleReadInp_fec_ing = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fec_ing']) && $this->nmgp_cmp_readonly['fec_ing'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fec_ing']);
       $sStyleReadLab_fec_ing = '';
       $sStyleReadInp_fec_ing = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fec_ing']) && $this->nmgp_cmp_hidden['fec_ing'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fec_ing" value="<?php echo $this->form_encode_input($fec_ing) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fec_ing_line" id="hidden_field_data_fec_ing" style="<?php echo $sStyleHidden_fec_ing; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fec_ing_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fec_ing_label" style=""><span id="id_label_fec_ing"><?php echo $this->nm_new_label['fec_ing']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Sí el usuario maneja turnos en su caja,<br />
la fecha no podrá ser modificada.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Sí el usuario maneja turnos en su caja,<br />
la fecha no podrá ser modificada.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fec_ing"]) &&  $this->nmgp_cmp_readonly["fec_ing"] == "on") { 

 ?>
<input type="hidden" name="fec_ing" value="<?php echo $this->form_encode_input($fec_ing) . "\">" . $fec_ing . ""; ?>
<?php } else { ?>
<span id="id_read_on_fec_ing" class="sc-ui-readonly-fec_ing css_fec_ing_line" style="<?php echo $sStyleReadLab_fec_ing; ?>"><?php echo $this->form_format_readonly("fec_ing", $this->form_encode_input($fec_ing)); ?></span><span id="id_read_off_fec_ing" class="css_read_off_fec_ing<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fec_ing; ?>"><?php
$tmp_form_data = $this->field_config['fec_ing']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_fec_ing_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fec_ing" type=text name="fec_ing" value="<?php echo $this->form_encode_input($fec_ing) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fec_ing']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fec_ing']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fec_ing_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fec_ing_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_ingreso']))
   {
       $this->nm_new_label['tipo_ingreso'] = "Tipo Ingreso";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_ingreso = $this->tipo_ingreso;
   $sStyleHidden_tipo_ingreso = '';
   if (isset($this->nmgp_cmp_hidden['tipo_ingreso']) && $this->nmgp_cmp_hidden['tipo_ingreso'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_ingreso']);
       $sStyleHidden_tipo_ingreso = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_ingreso = 'display: none;';
   $sStyleReadInp_tipo_ingreso = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_ingreso']) && $this->nmgp_cmp_readonly['tipo_ingreso'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_ingreso']);
       $sStyleReadLab_tipo_ingreso = '';
       $sStyleReadInp_tipo_ingreso = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_ingreso']) && $this->nmgp_cmp_hidden['tipo_ingreso'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_ingreso" value="<?php echo $this->form_encode_input($this->tipo_ingreso) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_ingreso_line" id="hidden_field_data_tipo_ingreso" style="<?php echo $sStyleHidden_tipo_ingreso; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_ingreso_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_ingreso_label" style=""><span id="id_label_tipo_ingreso"><?php echo $this->nm_new_label['tipo_ingreso']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_ingreso"]) &&  $this->nmgp_cmp_readonly["tipo_ingreso"] == "on") { 

$tipo_ingreso_look = "";
 if ($this->tipo_ingreso == "9") { $tipo_ingreso_look .= "CAJA" ;} 
 if ($this->tipo_ingreso == "6") { $tipo_ingreso_look .= "BANCO" ;} 
 if (empty($tipo_ingreso_look)) { $tipo_ingreso_look = $this->tipo_ingreso; }
?>
<input type="hidden" name="tipo_ingreso" value="<?php echo $this->form_encode_input($tipo_ingreso) . "\">" . $tipo_ingreso_look . ""; ?>
<?php } else { ?>
<?php

$tipo_ingreso_look = "";
 if ($this->tipo_ingreso == "9") { $tipo_ingreso_look .= "CAJA" ;} 
 if ($this->tipo_ingreso == "6") { $tipo_ingreso_look .= "BANCO" ;} 
 if (empty($tipo_ingreso_look)) { $tipo_ingreso_look = $this->tipo_ingreso; }
?>
<span id="id_read_on_tipo_ingreso" class="css_tipo_ingreso_line"  style="<?php echo $sStyleReadLab_tipo_ingreso; ?>"><?php echo $this->form_format_readonly("tipo_ingreso", $this->form_encode_input($tipo_ingreso_look)); ?></span><span id="id_read_off_tipo_ingreso" class="css_read_off_tipo_ingreso<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipo_ingreso; ?>">
 <span id="idAjaxSelect_tipo_ingreso" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipo_ingreso_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipo_ingreso" name="tipo_ingreso" size="1" alt="{type: 'select', enterTab: true}">
 <option  value="9" <?php  if ($this->tipo_ingreso == "9") { echo " selected" ;} ?>>CAJA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tipo_ingreso'][] = '9'; ?>
 <option  value="6" <?php  if ($this->tipo_ingreso == "6") { echo " selected" ;} ?>>BANCO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_tipo_ingreso'][] = '6'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_ingreso_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_ingreso_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['valor_anti']))
    {
        $this->nm_new_label['valor_anti'] = "Valor Anticipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $valor_anti = $this->valor_anti;
   $sStyleHidden_valor_anti = '';
   if (isset($this->nmgp_cmp_hidden['valor_anti']) && $this->nmgp_cmp_hidden['valor_anti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['valor_anti']);
       $sStyleHidden_valor_anti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_valor_anti = 'display: none;';
   $sStyleReadInp_valor_anti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['valor_anti']) && $this->nmgp_cmp_readonly['valor_anti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['valor_anti']);
       $sStyleReadLab_valor_anti = '';
       $sStyleReadInp_valor_anti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['valor_anti']) && $this->nmgp_cmp_hidden['valor_anti'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="valor_anti" value="<?php echo $this->form_encode_input($valor_anti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_valor_anti_line" id="hidden_field_data_valor_anti" style="<?php echo $sStyleHidden_valor_anti; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_valor_anti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_valor_anti_label" style=""><span id="id_label_valor_anti"><?php echo $this->nm_new_label['valor_anti']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["valor_anti"]) &&  $this->nmgp_cmp_readonly["valor_anti"] == "on") { 

 ?>
<input type="hidden" name="valor_anti" value="<?php echo $this->form_encode_input($valor_anti) . "\">" . $valor_anti . ""; ?>
<?php } else { ?>
<span id="id_read_on_valor_anti" class="sc-ui-readonly-valor_anti css_valor_anti_line" style="<?php echo $sStyleReadLab_valor_anti; ?>"><?php echo $this->form_format_readonly("valor_anti", $this->form_encode_input($this->valor_anti)); ?></span><span id="id_read_off_valor_anti" class="css_read_off_valor_anti<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_valor_anti; ?>">
 <input class="sc-js-input scFormObjectOdd css_valor_anti_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_valor_anti" type=text name="valor_anti" value="<?php echo $this->form_encode_input($valor_anti) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'decimal', maxLength: 20, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_anti']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['valor_anti']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['valor_anti']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['valor_anti']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_valor_anti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_valor_anti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['mix_efec']))
   {
       $this->nm_new_label['mix_efec'] = "Medio de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mix_efec = $this->mix_efec;
   $sStyleHidden_mix_efec = '';
   if (isset($this->nmgp_cmp_hidden['mix_efec']) && $this->nmgp_cmp_hidden['mix_efec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mix_efec']);
       $sStyleHidden_mix_efec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mix_efec = 'display: none;';
   $sStyleReadInp_mix_efec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mix_efec']) && $this->nmgp_cmp_readonly['mix_efec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mix_efec']);
       $sStyleReadLab_mix_efec = '';
       $sStyleReadInp_mix_efec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mix_efec']) && $this->nmgp_cmp_hidden['mix_efec'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="mix_efec" value="<?php echo $this->form_encode_input($this->mix_efec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mix_efec_line" id="hidden_field_data_mix_efec" style="<?php echo $sStyleHidden_mix_efec; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mix_efec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mix_efec_label" style=""><span id="id_label_mix_efec"><?php echo $this->nm_new_label['mix_efec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mix_efec"]) &&  $this->nmgp_cmp_readonly["mix_efec"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT tipo_medio, nombre  FROM medios_pago WHERE tipo_medio NOT IN (7, 8, 3, 5)  ORDER BY tipo_medio";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'][] = $rs->fields[0];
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
   $mix_efec_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mix_efec_1))
          {
              foreach ($this->mix_efec_1 as $tmp_mix_efec)
              {
                  if (trim($tmp_mix_efec) === trim($cadaselect[1])) { $mix_efec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mix_efec) === trim($cadaselect[1])) { $mix_efec_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="mix_efec" value="<?php echo $this->form_encode_input($mix_efec) . "\">" . $mix_efec_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_mix_efec();
   $x = 0 ; 
   $mix_efec_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->mix_efec_1))
          {
              foreach ($this->mix_efec_1 as $tmp_mix_efec)
              {
                  if (trim($tmp_mix_efec) === trim($cadaselect[1])) { $mix_efec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->mix_efec) === trim($cadaselect[1])) { $mix_efec_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($mix_efec_look))
          {
              $mix_efec_look = $this->mix_efec;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_mix_efec\" class=\"css_mix_efec_line\" style=\"" .  $sStyleReadLab_mix_efec . "\">" . $this->form_format_readonly("mix_efec", $this->form_encode_input($mix_efec_look)) . "</span><span id=\"id_read_off_mix_efec\" class=\"css_read_off_mix_efec" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_mix_efec . "\">";
   echo " <span id=\"idAjaxSelect_mix_efec\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_mix_efec_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_mix_efec\" name=\"mix_efec\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_mix_efec'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->mix_efec) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->mix_efec)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mix_efec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mix_efec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medio_bco']))
   {
       $this->nm_new_label['medio_bco'] = "Medio de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medio_bco = $this->medio_bco;
   $sStyleHidden_medio_bco = '';
   if (isset($this->nmgp_cmp_hidden['medio_bco']) && $this->nmgp_cmp_hidden['medio_bco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medio_bco']);
       $sStyleHidden_medio_bco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medio_bco = 'display: none;';
   $sStyleReadInp_medio_bco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medio_bco']) && $this->nmgp_cmp_readonly['medio_bco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medio_bco']);
       $sStyleReadLab_medio_bco = '';
       $sStyleReadInp_medio_bco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medio_bco']) && $this->nmgp_cmp_hidden['medio_bco'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medio_bco" value="<?php echo $this->form_encode_input($this->medio_bco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medio_bco_line" id="hidden_field_data_medio_bco" style="<?php echo $sStyleHidden_medio_bco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medio_bco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medio_bco_label" style=""><span id="id_label_medio_bco"><?php echo $this->nm_new_label['medio_bco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medio_bco"]) &&  $this->nmgp_cmp_readonly["medio_bco"] == "on") { 

$medio_bco_look = "";
 if ($this->medio_bco == "1") { $medio_bco_look .= "TRANS. ELECTRONICA" ;} 
 if ($this->medio_bco == "2") { $medio_bco_look .= "CHEQUE" ;} 
 if ($this->medio_bco == "3") { $medio_bco_look .= "OTRO" ;} 
 if (empty($medio_bco_look)) { $medio_bco_look = $this->medio_bco; }
?>
<input type="hidden" name="medio_bco" value="<?php echo $this->form_encode_input($medio_bco) . "\">" . $medio_bco_look . ""; ?>
<?php } else { ?>
<?php

$medio_bco_look = "";
 if ($this->medio_bco == "1") { $medio_bco_look .= "TRANS. ELECTRONICA" ;} 
 if ($this->medio_bco == "2") { $medio_bco_look .= "CHEQUE" ;} 
 if ($this->medio_bco == "3") { $medio_bco_look .= "OTRO" ;} 
 if (empty($medio_bco_look)) { $medio_bco_look = $this->medio_bco; }
?>
<span id="id_read_on_medio_bco" class="css_medio_bco_line"  style="<?php echo $sStyleReadLab_medio_bco; ?>"><?php echo $this->form_format_readonly("medio_bco", $this->form_encode_input($medio_bco_look)); ?></span><span id="id_read_off_medio_bco" class="css_read_off_medio_bco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_medio_bco; ?>">
 <span id="idAjaxSelect_medio_bco" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_medio_bco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_medio_bco" name="medio_bco" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_bco'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->medio_bco == "1") { echo " selected" ;} ?>>TRANS. ELECTRONICA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_bco'][] = '1'; ?>
 <option  value="2" <?php  if ($this->medio_bco == "2") { echo " selected" ;} ?>>CHEQUE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_bco'][] = '2'; ?>
 <option  value="3" <?php  if ($this->medio_bco == "3") { echo " selected" ;} ?>>OTRO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_bco'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medio_bco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medio_bco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['medio_ope']))
   {
       $this->nm_new_label['medio_ope'] = "Operador";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medio_ope = $this->medio_ope;
   $sStyleHidden_medio_ope = '';
   if (isset($this->nmgp_cmp_hidden['medio_ope']) && $this->nmgp_cmp_hidden['medio_ope'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medio_ope']);
       $sStyleHidden_medio_ope = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medio_ope = 'display: none;';
   $sStyleReadInp_medio_ope = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medio_ope']) && $this->nmgp_cmp_readonly['medio_ope'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medio_ope']);
       $sStyleReadLab_medio_ope = '';
       $sStyleReadInp_medio_ope = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medio_ope']) && $this->nmgp_cmp_hidden['medio_ope'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="medio_ope" value="<?php echo $this->form_encode_input($this->medio_ope) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medio_ope_line" id="hidden_field_data_medio_ope" style="<?php echo $sStyleHidden_medio_ope; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medio_ope_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medio_ope_label" style=""><span id="id_label_medio_ope"><?php echo $this->nm_new_label['medio_ope']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medio_ope"]) &&  $this->nmgp_cmp_readonly["medio_ope"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $nm_comando = "SELECT id_comi, tarjeta  FROM comision_bancos  WHERE tipo='$this->mix_efec' ORDER BY tarjeta";

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'][] = $rs->fields[0];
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
   $medio_ope_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_ope_1))
          {
              foreach ($this->medio_ope_1 as $tmp_medio_ope)
              {
                  if (trim($tmp_medio_ope) === trim($cadaselect[1])) { $medio_ope_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_ope) === trim($cadaselect[1])) { $medio_ope_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="medio_ope" value="<?php echo $this->form_encode_input($medio_ope) . "\">" . $medio_ope_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_medio_ope();
   $x = 0 ; 
   $medio_ope_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->medio_ope_1))
          {
              foreach ($this->medio_ope_1 as $tmp_medio_ope)
              {
                  if (trim($tmp_medio_ope) === trim($cadaselect[1])) { $medio_ope_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->medio_ope) === trim($cadaselect[1])) { $medio_ope_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($medio_ope_look))
          {
              $medio_ope_look = $this->medio_ope;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_medio_ope\" class=\"css_medio_ope_line\" style=\"" .  $sStyleReadLab_medio_ope . "\">" . $this->form_format_readonly("medio_ope", $this->form_encode_input($medio_ope_look)) . "</span><span id=\"id_read_off_medio_ope\" class=\"css_read_off_medio_ope" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_medio_ope . "\">";
   echo " <span id=\"idAjaxSelect_medio_ope\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_medio_ope_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_medio_ope\" name=\"medio_ope\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_medio_ope'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->medio_ope) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->medio_ope)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medio_ope_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medio_ope_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['recibo']))
    {
        $this->nm_new_label['recibo'] = "No. Recibo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $recibo = $this->recibo;
   $sStyleHidden_recibo = '';
   if (isset($this->nmgp_cmp_hidden['recibo']) && $this->nmgp_cmp_hidden['recibo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['recibo']);
       $sStyleHidden_recibo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_recibo = 'display: none;';
   $sStyleReadInp_recibo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['recibo']) && $this->nmgp_cmp_readonly['recibo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['recibo']);
       $sStyleReadLab_recibo = '';
       $sStyleReadInp_recibo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['recibo']) && $this->nmgp_cmp_hidden['recibo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="recibo" value="<?php echo $this->form_encode_input($recibo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_recibo_line" id="hidden_field_data_recibo" style="<?php echo $sStyleHidden_recibo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_recibo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_recibo_label" style=""><span id="id_label_recibo"><?php echo $this->nm_new_label['recibo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["recibo"]) &&  $this->nmgp_cmp_readonly["recibo"] == "on") { 

 ?>
<input type="hidden" name="recibo" value="<?php echo $this->form_encode_input($recibo) . "\">" . $recibo . ""; ?>
<?php } else { ?>
<span id="id_read_on_recibo" class="sc-ui-readonly-recibo css_recibo_line" style="<?php echo $sStyleReadLab_recibo; ?>"><?php echo $this->form_format_readonly("recibo", $this->form_encode_input($this->recibo)); ?></span><span id="id_read_off_recibo" class="css_read_off_recibo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_recibo; ?>">
 <input class="sc-js-input scFormObjectOdd css_recibo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_recibo" type=text name="recibo" value="<?php echo $this->form_encode_input($recibo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_recibo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_recibo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cta_banco']))
    {
        $this->nm_new_label['cta_banco'] = "Cuenta bancaria destino";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cta_banco = $this->cta_banco;
   $sStyleHidden_cta_banco = '';
   if (isset($this->nmgp_cmp_hidden['cta_banco']) && $this->nmgp_cmp_hidden['cta_banco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cta_banco']);
       $sStyleHidden_cta_banco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cta_banco = 'display: none;';
   $sStyleReadInp_cta_banco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cta_banco']) && $this->nmgp_cmp_readonly['cta_banco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cta_banco']);
       $sStyleReadLab_cta_banco = '';
       $sStyleReadInp_cta_banco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cta_banco']) && $this->nmgp_cmp_hidden['cta_banco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cta_banco" value="<?php echo $this->form_encode_input($cta_banco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cta_banco_line" id="hidden_field_data_cta_banco" style="<?php echo $sStyleHidden_cta_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cta_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cta_banco_label" style=""><span id="id_label_cta_banco"><?php echo $this->nm_new_label['cta_banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cta_banco"]) &&  $this->nmgp_cmp_readonly["cta_banco"] == "on") { 

 ?>
<input type="hidden" name="cta_banco" value="<?php echo $this->form_encode_input($cta_banco) . "\">" . $cta_banco . ""; ?>
<?php } else { ?>

<?php
$aRecData['cta_banco'] = $this->cta_banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_banco");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' - ',nombre) FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&' - '&nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_banco])) ? $aLookup[0][$unformatted_value_cta_banco] : $this->cta_banco;
$cta_banco_look = (isset($aLookup[0][$unformatted_value_cta_banco])) ? $aLookup[0][$unformatted_value_cta_banco] : $this->cta_banco;
?>
<span id="id_read_on_cta_banco" class="sc-ui-readonly-cta_banco css_cta_banco_line" style="<?php echo $sStyleReadLab_cta_banco; ?>"><?php echo $this->form_format_readonly("cta_banco", str_replace("<", "&lt;", $cta_banco_look)); ?></span><span id="id_read_off_cta_banco" class="css_read_off_cta_banco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cta_banco; ?>">
 <input class="sc-js-input scFormObjectOdd css_cta_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cta_banco" type=text name="cta_banco" value="<?php echo $this->form_encode_input($cta_banco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cta_banco']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cta_banco']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cta_banco']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cta_banco'] = $this->cta_banco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'] = array(); 
    }

   $old_value_cliente_id = $this->cliente_id;
   $old_value_cant_noches = $this->cant_noches;
   $old_value_cant_adultos = $this->cant_adultos;
   $old_value_cant_ninnos = $this->cant_ninnos;
   $old_value_ciudad_origen_id = $this->ciudad_origen_id;
   $old_value_pais_origen_id = $this->pais_origen_id;
   $old_value_ciudad_destino_id = $this->ciudad_destino_id;
   $old_value_pais_destino_id = $this->pais_destino_id;
   $old_value_cant_maletas = $this->cant_maletas;
   $old_value_noche_cantidad = $this->noche_cantidad;
   $old_value_consu_fecha = $this->consu_fecha;
   $old_value_cons_articulo = $this->cons_articulo;
   $old_value_cons_cantidad = $this->cons_cantidad;
   $old_value_fec_ing = $this->fec_ing;
   $old_value_valor_anti = $this->valor_anti;
   $old_value_cta_banco = $this->cta_banco;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("cta_banco");

   $unformatted_value_cliente_id = $this->cliente_id;
   $unformatted_value_cant_noches = $this->cant_noches;
   $unformatted_value_cant_adultos = $this->cant_adultos;
   $unformatted_value_cant_ninnos = $this->cant_ninnos;
   $unformatted_value_ciudad_origen_id = $this->ciudad_origen_id;
   $unformatted_value_pais_origen_id = $this->pais_origen_id;
   $unformatted_value_ciudad_destino_id = $this->ciudad_destino_id;
   $unformatted_value_pais_destino_id = $this->pais_destino_id;
   $unformatted_value_cant_maletas = $this->cant_maletas;
   $unformatted_value_noche_cantidad = $this->noche_cantidad;
   $unformatted_value_consu_fecha = $this->consu_fecha;
   $unformatted_value_cons_articulo = $this->cons_articulo;
   $unformatted_value_cons_cantidad = $this->cons_cantidad;
   $unformatted_value_fec_ing = $this->fec_ing;
   $unformatted_value_valor_anti = $this->valor_anti;
   $unformatted_value_cta_banco = $this->cta_banco;

   $ch_seguro_hotel_val_str = "";
   if (!empty($this->ch_seguro_hotel))
   {
       if (is_array($this->ch_seguro_hotel))
       {
           $Tmp_array = $this->ch_seguro_hotel;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_seguro_hotel);
       }
       $ch_seguro_hotel_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_seguro_hotel_val_str)
          {
             $ch_seguro_hotel_val_str .= ", ";
          }
          $ch_seguro_hotel_val_str .= $Tmp_val_cmp;
       }
   }
   $tiene_grupo_val_str = "";
   if (!empty($this->tiene_grupo))
   {
       if (is_array($this->tiene_grupo))
       {
           $Tmp_array = $this->tiene_grupo;
       }
       else
       {
           $Tmp_array = explode(";", $this->tiene_grupo);
       }
       $tiene_grupo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $tiene_grupo_val_str)
          {
             $tiene_grupo_val_str .= ", ";
          }
          $tiene_grupo_val_str .= $Tmp_val_cmp;
       }
   }
   $salida_mismo_dia_val_str = "";
   if (!empty($this->salida_mismo_dia))
   {
       if (is_array($this->salida_mismo_dia))
       {
           $Tmp_array = $this->salida_mismo_dia;
       }
       else
       {
           $Tmp_array = explode(";", $this->salida_mismo_dia);
       }
       $salida_mismo_dia_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $salida_mismo_dia_val_str)
          {
             $salida_mismo_dia_val_str .= ", ";
          }
          $salida_mismo_dia_val_str .= $Tmp_val_cmp;
       }
   }
   $ch_persona_adicional_val_str = "''";
   if (!empty($this->ch_persona_adicional))
   {
       if (is_array($this->ch_persona_adicional))
       {
           $Tmp_array = $this->ch_persona_adicional;
       }
       else
       {
           $Tmp_array = explode(";", $this->ch_persona_adicional);
       }
       $ch_persona_adicional_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ch_persona_adicional_val_str)
          {
             $ch_persona_adicional_val_str .= ", ";
          }
          $ch_persona_adicional_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $habit_principal_val_str = "''";
   if (!empty($this->habit_principal))
   {
       if (is_array($this->habit_principal))
       {
           $Tmp_array = $this->habit_principal;
       }
       else
       {
           $Tmp_array = explode(";", $this->habit_principal);
       }
       $habit_principal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $habit_principal_val_str)
          {
             $habit_principal_val_str .= ", ";
          }
          $habit_principal_val_str .= "'$Tmp_val_cmp'";
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_cuenta, concat(numero_cuenta,' - ',nombre) FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta&' - '&nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta + ' - ' + nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }
   else
   {
       $nm_comando = "SELECT id_cuenta, numero_cuenta||' - '||nombre FROM cuentas_bancarias WHERE id_cuenta = " . substr($this->Db->qstr($this->cta_banco), 1, -1) . " ORDER BY numero_cuenta, nombre";
   }

   $this->cliente_id = $old_value_cliente_id;
   $this->cant_noches = $old_value_cant_noches;
   $this->cant_adultos = $old_value_cant_adultos;
   $this->cant_ninnos = $old_value_cant_ninnos;
   $this->ciudad_origen_id = $old_value_ciudad_origen_id;
   $this->pais_origen_id = $old_value_pais_origen_id;
   $this->ciudad_destino_id = $old_value_ciudad_destino_id;
   $this->pais_destino_id = $old_value_pais_destino_id;
   $this->cant_maletas = $old_value_cant_maletas;
   $this->noche_cantidad = $old_value_noche_cantidad;
   $this->consu_fecha = $old_value_consu_fecha;
   $this->cons_articulo = $old_value_cons_articulo;
   $this->cons_cantidad = $old_value_cons_cantidad;
   $this->fec_ing = $old_value_fec_ing;
   $this->valor_anti = $old_value_valor_anti;
   $this->cta_banco = $old_value_cta_banco;

   if ('' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco && '' != $this->cta_banco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lookup_cta_banco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_cta_banco])) ? $aLookup[0][$unformatted_value_cta_banco] : '';
$cta_banco_look = (isset($aLookup[0][$unformatted_value_cta_banco])) ? $aLookup[0][$unformatted_value_cta_banco] : '';
?>
<input type="text" id="id_ac_cta_banco" name="cta_banco_autocomp" class="scFormObjectOdd sc-ui-autocomp-cta_banco sc-js-input css_cta_banco_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cta_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cta_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar_anticipo']))
    {
        $this->nm_new_label['boton_insertar_anticipo'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar_anticipo = $this->boton_insertar_anticipo;
   $sStyleHidden_boton_insertar_anticipo = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar_anticipo']) && $this->nmgp_cmp_hidden['boton_insertar_anticipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar_anticipo']);
       $sStyleHidden_boton_insertar_anticipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar_anticipo = 'display: none;';
   $sStyleReadInp_boton_insertar_anticipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar_anticipo']) && $this->nmgp_cmp_readonly['boton_insertar_anticipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar_anticipo']);
       $sStyleReadLab_boton_insertar_anticipo = '';
       $sStyleReadInp_boton_insertar_anticipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar_anticipo']) && $this->nmgp_cmp_hidden['boton_insertar_anticipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar_anticipo" value="<?php echo $this->form_encode_input($boton_insertar_anticipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_anticipo_line" id="hidden_field_data_boton_insertar_anticipo" style="<?php echo $sStyleHidden_boton_insertar_anticipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_anticipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_anticipo_label" style=""><span id="id_label_boton_insertar_anticipo"><?php echo $this->nm_new_label['boton_insertar_anticipo']; ?></span></span><br><span id="id_ajax_label_boton_insertar_anticipo"><?php echo $boton_insertar_anticipo?></span>
<input type="hidden" name="boton_insertar_anticipo" value="<?php echo $this->form_encode_input($boton_insertar_anticipo); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_anticipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_anticipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_insertar_anticipo_dumb = ('' == $sStyleHidden_boton_insertar_anticipo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_insertar_anticipo_dumb" style="<?php echo $sStyleHidden_boton_insertar_anticipo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_13"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf13\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>ANTICIPOS DETALLADOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_anticipos']))
    {
        $this->nm_new_label['total_anticipos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_anticipos = $this->total_anticipos;
   $sStyleHidden_total_anticipos = '';
   if (isset($this->nmgp_cmp_hidden['total_anticipos']) && $this->nmgp_cmp_hidden['total_anticipos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_anticipos']);
       $sStyleHidden_total_anticipos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_anticipos = 'display: none;';
   $sStyleReadInp_total_anticipos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_anticipos']) && $this->nmgp_cmp_readonly['total_anticipos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_anticipos']);
       $sStyleReadLab_total_anticipos = '';
       $sStyleReadInp_total_anticipos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_anticipos']) && $this->nmgp_cmp_hidden['total_anticipos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_anticipos" value="<?php echo $this->form_encode_input($total_anticipos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_anticipos_line" id="hidden_field_data_total_anticipos" style="<?php echo $sStyleHidden_total_anticipos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_total_anticipos_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_total_anticipos"><?php echo $total_anticipos?></span>
<input type="hidden" name="total_anticipos" value="<?php echo $this->form_encode_input($total_anticipos); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_anticipos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_anticipos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anticipos_dt']))
    {
        $this->nm_new_label['anticipos_dt'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anticipos_dt = $this->anticipos_dt;
   $sStyleHidden_anticipos_dt = '';
   if (isset($this->nmgp_cmp_hidden['anticipos_dt']) && $this->nmgp_cmp_hidden['anticipos_dt'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anticipos_dt']);
       $sStyleHidden_anticipos_dt = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anticipos_dt = 'display: none;';
   $sStyleReadInp_anticipos_dt = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anticipos_dt']) && $this->nmgp_cmp_readonly['anticipos_dt'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anticipos_dt']);
       $sStyleReadLab_anticipos_dt = '';
       $sStyleReadInp_anticipos_dt = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anticipos_dt']) && $this->nmgp_cmp_hidden['anticipos_dt'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anticipos_dt" value="<?php echo $this->form_encode_input($anticipos_dt) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anticipos_dt_line" id="hidden_field_data_anticipos_dt" style="<?php echo $sStyleHidden_anticipos_dt; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_anticipos_dt_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos']['embutida_form_full']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos']['embutida_form']       = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos']['embutida_pai']        = "form_hotel_checkin_mob";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos']['embutida_form_parms'] = "fuente*scin2*scoutid_maestro*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 if (isset($this->Ini->sc_lig_md5["grid_hotel_anticipos"]) && $this->Ini->sc_lig_md5["grid_hotel_anticipos"] == "S") {
     $Parms_Lig  = "fuente*scin2*scoutid_maestro*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
     $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_checkin_mob@SC_par@" . md5($Parms_Lig);
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
 } else {
     $Md5_Lig  = "fuente*scin2*scoutid_maestro*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 }
 $parms_lig_cons = "&nmgp_parms=" . $Md5_Lig;
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_checkin_mob_empty.htm' : $this->Ini->link_grid_hotel_anticipos_cons . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px' . $parms_lig_cons;
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init'] ]['grid_hotel_anticipos'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_anticipos_dt']) && 'nmsc_iframe_liga_grid_hotel_anticipos' != $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_anticipos_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_anticipos_dt'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_grid_hotel_anticipos"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_grid_hotel_anticipos"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anticipos_dt_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anticipos_dt_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
