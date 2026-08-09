<div id="form_antecedentes_form6" style='<?php echo ($this->tabCssClass["form_antecedentes_form6"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OBSTETRICOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_gine_obsevaciones_dumb = ('' == $sStyleHidden_gine_obsevaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gine_obsevaciones_dumb" style="<?php echo $sStyleHidden_gine_obsevaciones_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_gestaciones']))
    {
        $this->nm_new_label['obs_gestaciones'] = "Gestaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_gestaciones = $this->obs_gestaciones;
   $sStyleHidden_obs_gestaciones = '';
   if (isset($this->nmgp_cmp_hidden['obs_gestaciones']) && $this->nmgp_cmp_hidden['obs_gestaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_gestaciones']);
       $sStyleHidden_obs_gestaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_gestaciones = 'display: none;';
   $sStyleReadInp_obs_gestaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_gestaciones']) && $this->nmgp_cmp_readonly['obs_gestaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_gestaciones']);
       $sStyleReadLab_obs_gestaciones = '';
       $sStyleReadInp_obs_gestaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_gestaciones']) && $this->nmgp_cmp_hidden['obs_gestaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_gestaciones_line" id="hidden_field_data_obs_gestaciones" style="<?php echo $sStyleHidden_obs_gestaciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_gestaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_gestaciones_label" style=""><span id="id_label_obs_gestaciones"><?php echo $this->nm_new_label['obs_gestaciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_gestaciones"]) &&  $this->nmgp_cmp_readonly["obs_gestaciones"] == "on") { 

 ?>
<input type="hidden" name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) . "\">" . $obs_gestaciones . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_gestaciones" class="sc-ui-readonly-obs_gestaciones css_obs_gestaciones_line" style="<?php echo $sStyleReadLab_obs_gestaciones; ?>"><?php echo $this->form_format_readonly("obs_gestaciones", $this->form_encode_input($this->obs_gestaciones)); ?></span><span id="id_read_off_obs_gestaciones" class="css_read_off_obs_gestaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_gestaciones; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_gestaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_gestaciones" type=text name="obs_gestaciones" value="<?php echo $this->form_encode_input($obs_gestaciones) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_gestaciones']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_gestaciones']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_gestaciones']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_gestaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_gestaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['obs_partos']))
    {
        $this->nm_new_label['obs_partos'] = "Partos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_partos = $this->obs_partos;
   $sStyleHidden_obs_partos = '';
   if (isset($this->nmgp_cmp_hidden['obs_partos']) && $this->nmgp_cmp_hidden['obs_partos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_partos']);
       $sStyleHidden_obs_partos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_partos = 'display: none;';
   $sStyleReadInp_obs_partos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_partos']) && $this->nmgp_cmp_readonly['obs_partos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_partos']);
       $sStyleReadLab_obs_partos = '';
       $sStyleReadInp_obs_partos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_partos']) && $this->nmgp_cmp_hidden['obs_partos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_partos_line" id="hidden_field_data_obs_partos" style="<?php echo $sStyleHidden_obs_partos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_partos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_partos_label" style=""><span id="id_label_obs_partos"><?php echo $this->nm_new_label['obs_partos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_partos"]) &&  $this->nmgp_cmp_readonly["obs_partos"] == "on") { 

 ?>
<input type="hidden" name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) . "\">" . $obs_partos . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_partos" class="sc-ui-readonly-obs_partos css_obs_partos_line" style="<?php echo $sStyleReadLab_obs_partos; ?>"><?php echo $this->form_format_readonly("obs_partos", $this->form_encode_input($this->obs_partos)); ?></span><span id="id_read_off_obs_partos" class="css_read_off_obs_partos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_partos; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_partos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_partos" type=text name="obs_partos" value="<?php echo $this->form_encode_input($obs_partos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_partos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_partos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_partos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_partos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_partos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_obs_gestaciones_dumb = ('' == $sStyleHidden_obs_gestaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_gestaciones_dumb" style="<?php echo $sStyleHidden_obs_gestaciones_dumb; ?>"></TD>
<?php $sStyleHidden_obs_partos_dumb = ('' == $sStyleHidden_obs_partos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_partos_dumb" style="<?php echo $sStyleHidden_obs_partos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_cesareas']))
    {
        $this->nm_new_label['obs_cesareas'] = "Cesareas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_cesareas = $this->obs_cesareas;
   $sStyleHidden_obs_cesareas = '';
   if (isset($this->nmgp_cmp_hidden['obs_cesareas']) && $this->nmgp_cmp_hidden['obs_cesareas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_cesareas']);
       $sStyleHidden_obs_cesareas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_cesareas = 'display: none;';
   $sStyleReadInp_obs_cesareas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_cesareas']) && $this->nmgp_cmp_readonly['obs_cesareas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_cesareas']);
       $sStyleReadLab_obs_cesareas = '';
       $sStyleReadInp_obs_cesareas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_cesareas']) && $this->nmgp_cmp_hidden['obs_cesareas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_cesareas_line" id="hidden_field_data_obs_cesareas" style="<?php echo $sStyleHidden_obs_cesareas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_cesareas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_cesareas_label" style=""><span id="id_label_obs_cesareas"><?php echo $this->nm_new_label['obs_cesareas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_cesareas"]) &&  $this->nmgp_cmp_readonly["obs_cesareas"] == "on") { 

 ?>
<input type="hidden" name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) . "\">" . $obs_cesareas . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_cesareas" class="sc-ui-readonly-obs_cesareas css_obs_cesareas_line" style="<?php echo $sStyleReadLab_obs_cesareas; ?>"><?php echo $this->form_format_readonly("obs_cesareas", $this->form_encode_input($this->obs_cesareas)); ?></span><span id="id_read_off_obs_cesareas" class="css_read_off_obs_cesareas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_cesareas; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_cesareas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_cesareas" type=text name="obs_cesareas" value="<?php echo $this->form_encode_input($obs_cesareas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_cesareas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_cesareas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_cesareas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_cesareas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_cesareas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['obs_upn']))
    {
        $this->nm_new_label['obs_upn'] = "UPN";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_upn = $this->obs_upn;
   $sStyleHidden_obs_upn = '';
   if (isset($this->nmgp_cmp_hidden['obs_upn']) && $this->nmgp_cmp_hidden['obs_upn'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_upn']);
       $sStyleHidden_obs_upn = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_upn = 'display: none;';
   $sStyleReadInp_obs_upn = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_upn']) && $this->nmgp_cmp_readonly['obs_upn'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_upn']);
       $sStyleReadLab_obs_upn = '';
       $sStyleReadInp_obs_upn = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_upn']) && $this->nmgp_cmp_hidden['obs_upn'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_upn_line" id="hidden_field_data_obs_upn" style="<?php echo $sStyleHidden_obs_upn; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_upn_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_upn_label" style=""><span id="id_label_obs_upn"><?php echo $this->nm_new_label['obs_upn']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_upn"]) &&  $this->nmgp_cmp_readonly["obs_upn"] == "on") { 

 ?>
<input type="hidden" name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) . "\">" . $obs_upn . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_upn" class="sc-ui-readonly-obs_upn css_obs_upn_line" style="<?php echo $sStyleReadLab_obs_upn; ?>"><?php echo $this->form_format_readonly("obs_upn", $this->form_encode_input($obs_upn)); ?></span><span id="id_read_off_obs_upn" class="css_read_off_obs_upn<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_upn; ?>"><?php
$tmp_form_data = $this->field_config['obs_upn']['date_format'];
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

 <input class="sc-js-input scFormObjectOdd css_obs_upn_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_upn" type=text name="obs_upn" value="<?php echo $this->form_encode_input($obs_upn) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['obs_upn']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['obs_upn']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_upn_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_upn_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_obs_cesareas_dumb = ('' == $sStyleHidden_obs_cesareas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_cesareas_dumb" style="<?php echo $sStyleHidden_obs_cesareas_dumb; ?>"></TD>
<?php $sStyleHidden_obs_upn_dumb = ('' == $sStyleHidden_obs_upn) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_upn_dumb" style="<?php echo $sStyleHidden_obs_upn_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs_hijosvivos']))
    {
        $this->nm_new_label['obs_hijosvivos'] = "Hijos Vivos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs_hijosvivos = $this->obs_hijosvivos;
   $sStyleHidden_obs_hijosvivos = '';
   if (isset($this->nmgp_cmp_hidden['obs_hijosvivos']) && $this->nmgp_cmp_hidden['obs_hijosvivos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs_hijosvivos']);
       $sStyleHidden_obs_hijosvivos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs_hijosvivos = 'display: none;';
   $sStyleReadInp_obs_hijosvivos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs_hijosvivos']) && $this->nmgp_cmp_readonly['obs_hijosvivos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs_hijosvivos']);
       $sStyleReadLab_obs_hijosvivos = '';
       $sStyleReadInp_obs_hijosvivos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs_hijosvivos']) && $this->nmgp_cmp_hidden['obs_hijosvivos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_hijosvivos_line" id="hidden_field_data_obs_hijosvivos" style="<?php echo $sStyleHidden_obs_hijosvivos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_hijosvivos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_hijosvivos_label" style=""><span id="id_label_obs_hijosvivos"><?php echo $this->nm_new_label['obs_hijosvivos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs_hijosvivos"]) &&  $this->nmgp_cmp_readonly["obs_hijosvivos"] == "on") { 

 ?>
<input type="hidden" name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) . "\">" . $obs_hijosvivos . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs_hijosvivos" class="sc-ui-readonly-obs_hijosvivos css_obs_hijosvivos_line" style="<?php echo $sStyleReadLab_obs_hijosvivos; ?>"><?php echo $this->form_format_readonly("obs_hijosvivos", $this->form_encode_input($this->obs_hijosvivos)); ?></span><span id="id_read_off_obs_hijosvivos" class="css_read_off_obs_hijosvivos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs_hijosvivos; ?>">
 <input class="sc-js-input scFormObjectOdd css_obs_hijosvivos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_obs_hijosvivos" type=text name="obs_hijosvivos" value="<?php echo $this->form_encode_input($obs_hijosvivos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['obs_hijosvivos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['obs_hijosvivos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['obs_hijosvivos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_hijosvivos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_hijosvivos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
