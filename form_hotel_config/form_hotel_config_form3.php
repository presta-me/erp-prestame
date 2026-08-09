<div id="form_hotel_config_form3" style='<?php echo ($this->tabCssClass["form_hotel_config_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rnt_codigo']))
    {
        $this->nm_new_label['rnt_codigo'] = "Código RNT";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rnt_codigo = $this->rnt_codigo;
   $sStyleHidden_rnt_codigo = '';
   if (isset($this->nmgp_cmp_hidden['rnt_codigo']) && $this->nmgp_cmp_hidden['rnt_codigo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rnt_codigo']);
       $sStyleHidden_rnt_codigo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rnt_codigo = 'display: none;';
   $sStyleReadInp_rnt_codigo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rnt_codigo']) && $this->nmgp_cmp_readonly['rnt_codigo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rnt_codigo']);
       $sStyleReadLab_rnt_codigo = '';
       $sStyleReadInp_rnt_codigo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rnt_codigo']) && $this->nmgp_cmp_hidden['rnt_codigo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rnt_codigo" value="<?php echo $this->form_encode_input($rnt_codigo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_rnt_codigo_label" id="hidden_field_label_rnt_codigo" style="<?php echo $sStyleHidden_rnt_codigo; ?>"><span id="id_label_rnt_codigo"><?php echo $this->nm_new_label['rnt_codigo']; ?></span></TD>
    <TD class="scFormDataOdd css_rnt_codigo_line" id="hidden_field_data_rnt_codigo" style="<?php echo $sStyleHidden_rnt_codigo; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rnt_codigo_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rnt_codigo"]) &&  $this->nmgp_cmp_readonly["rnt_codigo"] == "on") { 

 ?>
<input type="hidden" name="rnt_codigo" value="<?php echo $this->form_encode_input($rnt_codigo) . "\">" . $rnt_codigo . ""; ?>
<?php } else { ?>
<span id="id_read_on_rnt_codigo" class="sc-ui-readonly-rnt_codigo css_rnt_codigo_line" style="<?php echo $sStyleReadLab_rnt_codigo; ?>"><?php echo $this->form_format_readonly("rnt_codigo", $this->form_encode_input($this->rnt_codigo)); ?></span><span id="id_read_off_rnt_codigo" class="css_read_off_rnt_codigo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rnt_codigo; ?>">
 <input class="sc-js-input scFormObjectOdd css_rnt_codigo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rnt_codigo" type=text name="rnt_codigo" value="<?php echo $this->form_encode_input($rnt_codigo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '', thousandsFormat: <?php echo $this->field_config['rnt_codigo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['rnt_codigo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Corresponde a la Tarjeta de Registro de Alojamiento - TRA”<br/> del Ministerio de<br />
Comercio, Industria y Turismo.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Corresponde a la Tarjeta de Registro de Alojamiento - TRA”<br/> del Ministerio de<br />
Comercio, Industria y Turismo.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rnt_codigo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rnt_codigo_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rnt_fecha_expiracion']))
    {
        $this->nm_new_label['rnt_fecha_expiracion'] = "Fecha de renovación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rnt_fecha_expiracion = $this->rnt_fecha_expiracion;
   $sStyleHidden_rnt_fecha_expiracion = '';
   if (isset($this->nmgp_cmp_hidden['rnt_fecha_expiracion']) && $this->nmgp_cmp_hidden['rnt_fecha_expiracion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rnt_fecha_expiracion']);
       $sStyleHidden_rnt_fecha_expiracion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rnt_fecha_expiracion = 'display: none;';
   $sStyleReadInp_rnt_fecha_expiracion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rnt_fecha_expiracion']) && $this->nmgp_cmp_readonly['rnt_fecha_expiracion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rnt_fecha_expiracion']);
       $sStyleReadLab_rnt_fecha_expiracion = '';
       $sStyleReadInp_rnt_fecha_expiracion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rnt_fecha_expiracion']) && $this->nmgp_cmp_hidden['rnt_fecha_expiracion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rnt_fecha_expiracion" value="<?php echo $this->form_encode_input($rnt_fecha_expiracion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_rnt_fecha_expiracion_label" id="hidden_field_label_rnt_fecha_expiracion" style="<?php echo $sStyleHidden_rnt_fecha_expiracion; ?>"><span id="id_label_rnt_fecha_expiracion"><?php echo $this->nm_new_label['rnt_fecha_expiracion']; ?></span></TD>
    <TD class="scFormDataOdd css_rnt_fecha_expiracion_line" id="hidden_field_data_rnt_fecha_expiracion" style="<?php echo $sStyleHidden_rnt_fecha_expiracion; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rnt_fecha_expiracion_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rnt_fecha_expiracion"]) &&  $this->nmgp_cmp_readonly["rnt_fecha_expiracion"] == "on") { 

 ?>
<input type="hidden" name="rnt_fecha_expiracion" value="<?php echo $this->form_encode_input($rnt_fecha_expiracion) . "\">" . $rnt_fecha_expiracion . ""; ?>
<?php } else { ?>
<span id="id_read_on_rnt_fecha_expiracion" class="sc-ui-readonly-rnt_fecha_expiracion css_rnt_fecha_expiracion_line" style="<?php echo $sStyleReadLab_rnt_fecha_expiracion; ?>"><?php echo $this->form_format_readonly("rnt_fecha_expiracion", $this->form_encode_input($rnt_fecha_expiracion)); ?></span><span id="id_read_off_rnt_fecha_expiracion" class="css_read_off_rnt_fecha_expiracion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_rnt_fecha_expiracion; ?>"><?php
$tmp_form_data = $this->field_config['rnt_fecha_expiracion']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_rnt_fecha_expiracion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_rnt_fecha_expiracion" type=text name="rnt_fecha_expiracion" value="<?php echo $this->form_encode_input($rnt_fecha_expiracion) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['rnt_fecha_expiracion']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['rnt_fecha_expiracion']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rnt_fecha_expiracion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rnt_fecha_expiracion_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['token_pms']))
    {
        $this->nm_new_label['token_pms'] = "TOKEN PMS";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $token_pms = $this->token_pms;
   $sStyleHidden_token_pms = '';
   if (isset($this->nmgp_cmp_hidden['token_pms']) && $this->nmgp_cmp_hidden['token_pms'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['token_pms']);
       $sStyleHidden_token_pms = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_token_pms = 'display: none;';
   $sStyleReadInp_token_pms = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['token_pms']) && $this->nmgp_cmp_readonly['token_pms'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['token_pms']);
       $sStyleReadLab_token_pms = '';
       $sStyleReadInp_token_pms = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['token_pms']) && $this->nmgp_cmp_hidden['token_pms'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="token_pms" value="<?php echo $this->form_encode_input($token_pms) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_token_pms_label" id="hidden_field_label_token_pms" style="<?php echo $sStyleHidden_token_pms; ?>"><span id="id_label_token_pms"><?php echo $this->nm_new_label['token_pms']; ?></span></TD>
    <TD class="scFormDataOdd css_token_pms_line" id="hidden_field_data_token_pms" style="<?php echo $sStyleHidden_token_pms; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_token_pms_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["token_pms"]) &&  $this->nmgp_cmp_readonly["token_pms"] == "on") { 

 ?>
<input type="hidden" name="token_pms" value="<?php echo $this->form_encode_input($token_pms) . "\">" . $token_pms . ""; ?>
<?php } else { ?>
<span id="id_read_on_token_pms" class="sc-ui-readonly-token_pms css_token_pms_line" style="<?php echo $sStyleReadLab_token_pms; ?>"><?php echo $this->form_format_readonly("token_pms", $this->form_encode_input($this->token_pms)); ?></span><span id="id_read_off_token_pms" class="css_read_off_token_pms<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_token_pms; ?>">
 <input class="sc-js-input scFormObjectOdd css_token_pms_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_token_pms" type=text name="token_pms" value="<?php echo $this->form_encode_input($token_pms) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=255"; } ?> maxlength=255 alt="{datatype: 'text', maxLength: 255, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_token_pms_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_token_pms_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['activar_tra_en_checkin_activos']))
    {
        $this->nm_new_label['activar_tra_en_checkin_activos'] = "¿Mostrar T.R.A. en CHECK-INs activos?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $activar_tra_en_checkin_activos = $this->activar_tra_en_checkin_activos;
   $sStyleHidden_activar_tra_en_checkin_activos = '';
   if (isset($this->nmgp_cmp_hidden['activar_tra_en_checkin_activos']) && $this->nmgp_cmp_hidden['activar_tra_en_checkin_activos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['activar_tra_en_checkin_activos']);
       $sStyleHidden_activar_tra_en_checkin_activos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_activar_tra_en_checkin_activos = 'display: none;';
   $sStyleReadInp_activar_tra_en_checkin_activos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['activar_tra_en_checkin_activos']) && $this->nmgp_cmp_readonly['activar_tra_en_checkin_activos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['activar_tra_en_checkin_activos']);
       $sStyleReadLab_activar_tra_en_checkin_activos = '';
       $sStyleReadInp_activar_tra_en_checkin_activos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['activar_tra_en_checkin_activos']) && $this->nmgp_cmp_hidden['activar_tra_en_checkin_activos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="activar_tra_en_checkin_activos" value="<?php echo $this->form_encode_input($activar_tra_en_checkin_activos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_activar_tra_en_checkin_activos_label" id="hidden_field_label_activar_tra_en_checkin_activos" style="<?php echo $sStyleHidden_activar_tra_en_checkin_activos; ?>"><span id="id_label_activar_tra_en_checkin_activos"><?php echo $this->nm_new_label['activar_tra_en_checkin_activos']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Active está opción bajo su propio riesgo, <br />es recomendable enviar la información de la T.R.A<br/> en los CHECK-IN finalizados.<br />
</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Active está opción bajo su propio riesgo, <br />es recomendable enviar la información de la T.R.A<br/> en los CHECK-IN finalizados.<br />
</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></TD>
    <TD class="scFormDataOdd css_activar_tra_en_checkin_activos_line" id="hidden_field_data_activar_tra_en_checkin_activos" style="<?php echo $sStyleHidden_activar_tra_en_checkin_activos; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_activar_tra_en_checkin_activos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["activar_tra_en_checkin_activos"]) &&  $this->nmgp_cmp_readonly["activar_tra_en_checkin_activos"] == "on") { 

 if ("1" == $this->activar_tra_en_checkin_activos) { $activar_tra_en_checkin_activos_look = "SI";} 
 if ("0" == $this->activar_tra_en_checkin_activos) { $activar_tra_en_checkin_activos_look = "NO";} 
?>
<input type="hidden" name="activar_tra_en_checkin_activos" value="<?php echo $this->form_encode_input($activar_tra_en_checkin_activos) . "\">" . $activar_tra_en_checkin_activos_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->activar_tra_en_checkin_activos) { $activar_tra_en_checkin_activos_look = "SI";} 
 if ("0" == $this->activar_tra_en_checkin_activos) { $activar_tra_en_checkin_activos_look = "NO";} 
?>
<span id="id_read_on_activar_tra_en_checkin_activos"  class="css_activar_tra_en_checkin_activos_line" style="<?php echo $sStyleReadLab_activar_tra_en_checkin_activos; ?>"><?php echo $this->form_format_readonly("activar_tra_en_checkin_activos", $this->form_encode_input($activar_tra_en_checkin_activos_look)); ?></span><span id="id_read_off_activar_tra_en_checkin_activos" class="css_read_off_activar_tra_en_checkin_activos css_activar_tra_en_checkin_activos_line" style="<?php echo $sStyleReadInp_activar_tra_en_checkin_activos; ?>"><div id="idAjaxRadio_activar_tra_en_checkin_activos" style="display: inline-block"  class="css_activar_tra_en_checkin_activos_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_activar_tra_en_checkin_activos_line"><?php $tempOptionId = "id-opt-activar_tra_en_checkin_activos" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-activar_tra_en_checkin_activos sc-ui-radio-activar_tra_en_checkin_activos" type=radio name="activar_tra_en_checkin_activos" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config']['Lookup_activar_tra_en_checkin_activos'][] = '1'; ?>
<?php  if ("1" == $this->activar_tra_en_checkin_activos)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_activar_tra_en_checkin_activos_line"><?php $tempOptionId = "id-opt-activar_tra_en_checkin_activos" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-activar_tra_en_checkin_activos sc-ui-radio-activar_tra_en_checkin_activos" type=radio name="activar_tra_en_checkin_activos" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_config']['Lookup_activar_tra_en_checkin_activos'][] = '0'; ?>
<?php  if ("0" == $this->activar_tra_en_checkin_activos)  { echo " checked" ;} ?><?php  if (empty($this->activar_tra_en_checkin_activos)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_activar_tra_en_checkin_activos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_activar_tra_en_checkin_activos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otras_configuraciones']))
    {
        $this->nm_new_label['otras_configuraciones'] = "Otras Configuraciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otras_configuraciones = $this->otras_configuraciones;
   $sStyleHidden_otras_configuraciones = '';
   if (isset($this->nmgp_cmp_hidden['otras_configuraciones']) && $this->nmgp_cmp_hidden['otras_configuraciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otras_configuraciones']);
       $sStyleHidden_otras_configuraciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otras_configuraciones = 'display: none;';
   $sStyleReadInp_otras_configuraciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otras_configuraciones']) && $this->nmgp_cmp_readonly['otras_configuraciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otras_configuraciones']);
       $sStyleReadLab_otras_configuraciones = '';
       $sStyleReadInp_otras_configuraciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otras_configuraciones']) && $this->nmgp_cmp_hidden['otras_configuraciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otras_configuraciones" value="<?php echo $this->form_encode_input($otras_configuraciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_otras_configuraciones_label" id="hidden_field_label_otras_configuraciones" style="<?php echo $sStyleHidden_otras_configuraciones; ?>"><span id="id_label_otras_configuraciones"><?php echo $this->nm_new_label['otras_configuraciones']; ?></span></TD>
    <TD class="scFormDataOdd css_otras_configuraciones_line" id="hidden_field_data_otras_configuraciones" style="<?php echo $sStyleHidden_otras_configuraciones; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otras_configuraciones_line" style="vertical-align: top;padding: 0px">
<?php
$otras_configuraciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($otras_configuraciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otras_configuraciones"]) &&  $this->nmgp_cmp_readonly["otras_configuraciones"] == "on") { 

 ?>
<input type="hidden" name="otras_configuraciones" value="<?php echo $this->form_encode_input($otras_configuraciones) . "\">" . $otras_configuraciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_otras_configuraciones" class="sc-ui-readonly-otras_configuraciones css_otras_configuraciones_line" style="<?php echo $sStyleReadLab_otras_configuraciones; ?>"><?php echo $this->form_format_readonly("otras_configuraciones", $this->form_encode_input($otras_configuraciones_val)); ?></span><span id="id_read_off_otras_configuraciones" class="css_read_off_otras_configuraciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otras_configuraciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_otras_configuraciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="otras_configuraciones" id="id_sc_field_otras_configuraciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $otras_configuraciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otras_configuraciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otras_configuraciones_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
