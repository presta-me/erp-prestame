<div id="gs_form_examen_fisico_form2" style='<?php echo ($this->tabCssClass["gs_form_examen_fisico_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_18"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_examenfisico']))
   {
       $this->nmgp_cmp_hidden['id_examenfisico'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['consulta']))
   {
       $this->nmgp_cmp_hidden['consulta'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['control']))
   {
       $this->nmgp_cmp_hidden['control'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_18" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_examenfisico']))
           {
               $this->nmgp_cmp_readonly['id_examenfisico'] = 'on';
           }
?>
   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">POSTURA Y SIMETRIA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['postura_simetria_homb']))
    {
        $this->nm_new_label['postura_simetria_homb'] = "Simetría de hombros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_simetria_homb = $this->postura_simetria_homb;
   $sStyleHidden_postura_simetria_homb = '';
   if (isset($this->nmgp_cmp_hidden['postura_simetria_homb']) && $this->nmgp_cmp_hidden['postura_simetria_homb'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_simetria_homb']);
       $sStyleHidden_postura_simetria_homb = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_simetria_homb = 'display: none;';
   $sStyleReadInp_postura_simetria_homb = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_simetria_homb']) && $this->nmgp_cmp_readonly['postura_simetria_homb'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_simetria_homb']);
       $sStyleReadLab_postura_simetria_homb = '';
       $sStyleReadInp_postura_simetria_homb = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_simetria_homb']) && $this->nmgp_cmp_hidden['postura_simetria_homb'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_simetria_homb" value="<?php echo $this->form_encode_input($postura_simetria_homb) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_simetria_homb_line" id="hidden_field_data_postura_simetria_homb" style="<?php echo $sStyleHidden_postura_simetria_homb; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_simetria_homb_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_simetria_homb_label" style=""><span id="id_label_postura_simetria_homb"><?php echo $this->nm_new_label['postura_simetria_homb']; ?></span></span><br>
<?php
$postura_simetria_homb_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_simetria_homb));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_simetria_homb"]) &&  $this->nmgp_cmp_readonly["postura_simetria_homb"] == "on") { 

 ?>
<input type="hidden" name="postura_simetria_homb" value="<?php echo $this->form_encode_input($postura_simetria_homb) . "\">" . $postura_simetria_homb_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_simetria_homb" class="sc-ui-readonly-postura_simetria_homb css_postura_simetria_homb_line" style="<?php echo $sStyleReadLab_postura_simetria_homb; ?>"><?php echo $this->form_format_readonly("postura_simetria_homb", $this->form_encode_input($postura_simetria_homb_val)); ?></span><span id="id_read_off_postura_simetria_homb" class="css_read_off_postura_simetria_homb<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_simetria_homb; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_simetria_homb_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_simetria_homb" id="id_sc_field_postura_simetria_homb" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_simetria_homb; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_simetria_homb_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_simetria_homb_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['postura_simetria_cadera']))
    {
        $this->nm_new_label['postura_simetria_cadera'] = "Simetría de cadera";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_simetria_cadera = $this->postura_simetria_cadera;
   $sStyleHidden_postura_simetria_cadera = '';
   if (isset($this->nmgp_cmp_hidden['postura_simetria_cadera']) && $this->nmgp_cmp_hidden['postura_simetria_cadera'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_simetria_cadera']);
       $sStyleHidden_postura_simetria_cadera = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_simetria_cadera = 'display: none;';
   $sStyleReadInp_postura_simetria_cadera = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_simetria_cadera']) && $this->nmgp_cmp_readonly['postura_simetria_cadera'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_simetria_cadera']);
       $sStyleReadLab_postura_simetria_cadera = '';
       $sStyleReadInp_postura_simetria_cadera = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_simetria_cadera']) && $this->nmgp_cmp_hidden['postura_simetria_cadera'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_simetria_cadera" value="<?php echo $this->form_encode_input($postura_simetria_cadera) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_simetria_cadera_line" id="hidden_field_data_postura_simetria_cadera" style="<?php echo $sStyleHidden_postura_simetria_cadera; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_simetria_cadera_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_simetria_cadera_label" style=""><span id="id_label_postura_simetria_cadera"><?php echo $this->nm_new_label['postura_simetria_cadera']; ?></span></span><br>
<?php
$postura_simetria_cadera_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_simetria_cadera));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_simetria_cadera"]) &&  $this->nmgp_cmp_readonly["postura_simetria_cadera"] == "on") { 

 ?>
<input type="hidden" name="postura_simetria_cadera" value="<?php echo $this->form_encode_input($postura_simetria_cadera) . "\">" . $postura_simetria_cadera_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_simetria_cadera" class="sc-ui-readonly-postura_simetria_cadera css_postura_simetria_cadera_line" style="<?php echo $sStyleReadLab_postura_simetria_cadera; ?>"><?php echo $this->form_format_readonly("postura_simetria_cadera", $this->form_encode_input($postura_simetria_cadera_val)); ?></span><span id="id_read_off_postura_simetria_cadera" class="css_read_off_postura_simetria_cadera<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_simetria_cadera; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_simetria_cadera_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_simetria_cadera" id="id_sc_field_postura_simetria_cadera" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_simetria_cadera; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_simetria_cadera_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_simetria_cadera_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_postura_simetria_homb_dumb = ('' == $sStyleHidden_postura_simetria_homb) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_simetria_homb_dumb" style="<?php echo $sStyleHidden_postura_simetria_homb_dumb; ?>"></TD>
<?php $sStyleHidden_postura_simetria_cadera_dumb = ('' == $sStyleHidden_postura_simetria_cadera) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_simetria_cadera_dumb" style="<?php echo $sStyleHidden_postura_simetria_cadera_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['postura_abdomen']))
    {
        $this->nm_new_label['postura_abdomen'] = "Abdomen";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_abdomen = $this->postura_abdomen;
   $sStyleHidden_postura_abdomen = '';
   if (isset($this->nmgp_cmp_hidden['postura_abdomen']) && $this->nmgp_cmp_hidden['postura_abdomen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_abdomen']);
       $sStyleHidden_postura_abdomen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_abdomen = 'display: none;';
   $sStyleReadInp_postura_abdomen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_abdomen']) && $this->nmgp_cmp_readonly['postura_abdomen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_abdomen']);
       $sStyleReadLab_postura_abdomen = '';
       $sStyleReadInp_postura_abdomen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_abdomen']) && $this->nmgp_cmp_hidden['postura_abdomen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_abdomen" value="<?php echo $this->form_encode_input($postura_abdomen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_abdomen_line" id="hidden_field_data_postura_abdomen" style="<?php echo $sStyleHidden_postura_abdomen; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_abdomen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_abdomen_label" style=""><span id="id_label_postura_abdomen"><?php echo $this->nm_new_label['postura_abdomen']; ?></span></span><br>
<?php
$postura_abdomen_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_abdomen));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_abdomen"]) &&  $this->nmgp_cmp_readonly["postura_abdomen"] == "on") { 

 ?>
<input type="hidden" name="postura_abdomen" value="<?php echo $this->form_encode_input($postura_abdomen) . "\">" . $postura_abdomen_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_abdomen" class="sc-ui-readonly-postura_abdomen css_postura_abdomen_line" style="<?php echo $sStyleReadLab_postura_abdomen; ?>"><?php echo $this->form_format_readonly("postura_abdomen", $this->form_encode_input($postura_abdomen_val)); ?></span><span id="id_read_off_postura_abdomen" class="css_read_off_postura_abdomen<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_abdomen; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_abdomen_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_abdomen" id="id_sc_field_postura_abdomen" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_abdomen; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_abdomen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_abdomen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['postura_cabeza']))
    {
        $this->nm_new_label['postura_cabeza'] = "Cabeza";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_cabeza = $this->postura_cabeza;
   $sStyleHidden_postura_cabeza = '';
   if (isset($this->nmgp_cmp_hidden['postura_cabeza']) && $this->nmgp_cmp_hidden['postura_cabeza'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_cabeza']);
       $sStyleHidden_postura_cabeza = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_cabeza = 'display: none;';
   $sStyleReadInp_postura_cabeza = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_cabeza']) && $this->nmgp_cmp_readonly['postura_cabeza'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_cabeza']);
       $sStyleReadLab_postura_cabeza = '';
       $sStyleReadInp_postura_cabeza = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_cabeza']) && $this->nmgp_cmp_hidden['postura_cabeza'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_cabeza" value="<?php echo $this->form_encode_input($postura_cabeza) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_cabeza_line" id="hidden_field_data_postura_cabeza" style="<?php echo $sStyleHidden_postura_cabeza; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_cabeza_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_cabeza_label" style=""><span id="id_label_postura_cabeza"><?php echo $this->nm_new_label['postura_cabeza']; ?></span></span><br>
<?php
$postura_cabeza_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_cabeza));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_cabeza"]) &&  $this->nmgp_cmp_readonly["postura_cabeza"] == "on") { 

 ?>
<input type="hidden" name="postura_cabeza" value="<?php echo $this->form_encode_input($postura_cabeza) . "\">" . $postura_cabeza_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_cabeza" class="sc-ui-readonly-postura_cabeza css_postura_cabeza_line" style="<?php echo $sStyleReadLab_postura_cabeza; ?>"><?php echo $this->form_format_readonly("postura_cabeza", $this->form_encode_input($postura_cabeza_val)); ?></span><span id="id_read_off_postura_cabeza" class="css_read_off_postura_cabeza<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_cabeza; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_cabeza_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_cabeza" id="id_sc_field_postura_cabeza" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_cabeza; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_cabeza_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_cabeza_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_postura_abdomen_dumb = ('' == $sStyleHidden_postura_abdomen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_abdomen_dumb" style="<?php echo $sStyleHidden_postura_abdomen_dumb; ?>"></TD>
<?php $sStyleHidden_postura_cabeza_dumb = ('' == $sStyleHidden_postura_cabeza) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_cabeza_dumb" style="<?php echo $sStyleHidden_postura_cabeza_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['postura_hombros']))
    {
        $this->nm_new_label['postura_hombros'] = "Hombros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_hombros = $this->postura_hombros;
   $sStyleHidden_postura_hombros = '';
   if (isset($this->nmgp_cmp_hidden['postura_hombros']) && $this->nmgp_cmp_hidden['postura_hombros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_hombros']);
       $sStyleHidden_postura_hombros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_hombros = 'display: none;';
   $sStyleReadInp_postura_hombros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_hombros']) && $this->nmgp_cmp_readonly['postura_hombros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_hombros']);
       $sStyleReadLab_postura_hombros = '';
       $sStyleReadInp_postura_hombros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_hombros']) && $this->nmgp_cmp_hidden['postura_hombros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_hombros" value="<?php echo $this->form_encode_input($postura_hombros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_hombros_line" id="hidden_field_data_postura_hombros" style="<?php echo $sStyleHidden_postura_hombros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_hombros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_hombros_label" style=""><span id="id_label_postura_hombros"><?php echo $this->nm_new_label['postura_hombros']; ?></span></span><br>
<?php
$postura_hombros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_hombros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_hombros"]) &&  $this->nmgp_cmp_readonly["postura_hombros"] == "on") { 

 ?>
<input type="hidden" name="postura_hombros" value="<?php echo $this->form_encode_input($postura_hombros) . "\">" . $postura_hombros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_hombros" class="sc-ui-readonly-postura_hombros css_postura_hombros_line" style="<?php echo $sStyleReadLab_postura_hombros; ?>"><?php echo $this->form_format_readonly("postura_hombros", $this->form_encode_input($postura_hombros_val)); ?></span><span id="id_read_off_postura_hombros" class="css_read_off_postura_hombros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_hombros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_hombros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_hombros" id="id_sc_field_postura_hombros" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_hombros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_hombros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_hombros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['postura_miembrosinf']))
    {
        $this->nm_new_label['postura_miembrosinf'] = "Miembros Inferiores";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_miembrosinf = $this->postura_miembrosinf;
   $sStyleHidden_postura_miembrosinf = '';
   if (isset($this->nmgp_cmp_hidden['postura_miembrosinf']) && $this->nmgp_cmp_hidden['postura_miembrosinf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_miembrosinf']);
       $sStyleHidden_postura_miembrosinf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_miembrosinf = 'display: none;';
   $sStyleReadInp_postura_miembrosinf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_miembrosinf']) && $this->nmgp_cmp_readonly['postura_miembrosinf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_miembrosinf']);
       $sStyleReadLab_postura_miembrosinf = '';
       $sStyleReadInp_postura_miembrosinf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_miembrosinf']) && $this->nmgp_cmp_hidden['postura_miembrosinf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_miembrosinf" value="<?php echo $this->form_encode_input($postura_miembrosinf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_miembrosinf_line" id="hidden_field_data_postura_miembrosinf" style="<?php echo $sStyleHidden_postura_miembrosinf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_miembrosinf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_miembrosinf_label" style=""><span id="id_label_postura_miembrosinf"><?php echo $this->nm_new_label['postura_miembrosinf']; ?></span></span><br>
<?php
$postura_miembrosinf_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_miembrosinf));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_miembrosinf"]) &&  $this->nmgp_cmp_readonly["postura_miembrosinf"] == "on") { 

 ?>
<input type="hidden" name="postura_miembrosinf" value="<?php echo $this->form_encode_input($postura_miembrosinf) . "\">" . $postura_miembrosinf_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_miembrosinf" class="sc-ui-readonly-postura_miembrosinf css_postura_miembrosinf_line" style="<?php echo $sStyleReadLab_postura_miembrosinf; ?>"><?php echo $this->form_format_readonly("postura_miembrosinf", $this->form_encode_input($postura_miembrosinf_val)); ?></span><span id="id_read_off_postura_miembrosinf" class="css_read_off_postura_miembrosinf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_miembrosinf; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_miembrosinf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_miembrosinf" id="id_sc_field_postura_miembrosinf" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_miembrosinf; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_miembrosinf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_miembrosinf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_postura_hombros_dumb = ('' == $sStyleHidden_postura_hombros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_hombros_dumb" style="<?php echo $sStyleHidden_postura_hombros_dumb; ?>"></TD>
<?php $sStyleHidden_postura_miembrosinf_dumb = ('' == $sStyleHidden_postura_miembrosinf) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_miembrosinf_dumb" style="<?php echo $sStyleHidden_postura_miembrosinf_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['postura_miembrossup']))
    {
        $this->nm_new_label['postura_miembrossup'] = "Miembros Superiores";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_miembrossup = $this->postura_miembrossup;
   $sStyleHidden_postura_miembrossup = '';
   if (isset($this->nmgp_cmp_hidden['postura_miembrossup']) && $this->nmgp_cmp_hidden['postura_miembrossup'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_miembrossup']);
       $sStyleHidden_postura_miembrossup = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_miembrossup = 'display: none;';
   $sStyleReadInp_postura_miembrossup = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_miembrossup']) && $this->nmgp_cmp_readonly['postura_miembrossup'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_miembrossup']);
       $sStyleReadLab_postura_miembrossup = '';
       $sStyleReadInp_postura_miembrossup = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_miembrossup']) && $this->nmgp_cmp_hidden['postura_miembrossup'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_miembrossup" value="<?php echo $this->form_encode_input($postura_miembrossup) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_miembrossup_line" id="hidden_field_data_postura_miembrossup" style="<?php echo $sStyleHidden_postura_miembrossup; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_miembrossup_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_miembrossup_label" style=""><span id="id_label_postura_miembrossup"><?php echo $this->nm_new_label['postura_miembrossup']; ?></span></span><br>
<?php
$postura_miembrossup_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_miembrossup));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_miembrossup"]) &&  $this->nmgp_cmp_readonly["postura_miembrossup"] == "on") { 

 ?>
<input type="hidden" name="postura_miembrossup" value="<?php echo $this->form_encode_input($postura_miembrossup) . "\">" . $postura_miembrossup_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_miembrossup" class="sc-ui-readonly-postura_miembrossup css_postura_miembrossup_line" style="<?php echo $sStyleReadLab_postura_miembrossup; ?>"><?php echo $this->form_format_readonly("postura_miembrossup", $this->form_encode_input($postura_miembrossup_val)); ?></span><span id="id_read_off_postura_miembrossup" class="css_read_off_postura_miembrossup<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_miembrossup; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_miembrossup_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_miembrossup" id="id_sc_field_postura_miembrossup" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_miembrossup; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_miembrossup_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_miembrossup_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['postura_pelvis']))
    {
        $this->nm_new_label['postura_pelvis'] = "Pelvis";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_pelvis = $this->postura_pelvis;
   $sStyleHidden_postura_pelvis = '';
   if (isset($this->nmgp_cmp_hidden['postura_pelvis']) && $this->nmgp_cmp_hidden['postura_pelvis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_pelvis']);
       $sStyleHidden_postura_pelvis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_pelvis = 'display: none;';
   $sStyleReadInp_postura_pelvis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_pelvis']) && $this->nmgp_cmp_readonly['postura_pelvis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_pelvis']);
       $sStyleReadLab_postura_pelvis = '';
       $sStyleReadInp_postura_pelvis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_pelvis']) && $this->nmgp_cmp_hidden['postura_pelvis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_pelvis" value="<?php echo $this->form_encode_input($postura_pelvis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_pelvis_line" id="hidden_field_data_postura_pelvis" style="<?php echo $sStyleHidden_postura_pelvis; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_pelvis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_pelvis_label" style=""><span id="id_label_postura_pelvis"><?php echo $this->nm_new_label['postura_pelvis']; ?></span></span><br>
<?php
$postura_pelvis_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_pelvis));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_pelvis"]) &&  $this->nmgp_cmp_readonly["postura_pelvis"] == "on") { 

 ?>
<input type="hidden" name="postura_pelvis" value="<?php echo $this->form_encode_input($postura_pelvis) . "\">" . $postura_pelvis_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_pelvis" class="sc-ui-readonly-postura_pelvis css_postura_pelvis_line" style="<?php echo $sStyleReadLab_postura_pelvis; ?>"><?php echo $this->form_format_readonly("postura_pelvis", $this->form_encode_input($postura_pelvis_val)); ?></span><span id="id_read_off_postura_pelvis" class="css_read_off_postura_pelvis<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_pelvis; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_pelvis_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_pelvis" id="id_sc_field_postura_pelvis" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_pelvis; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_pelvis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_pelvis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_postura_miembrossup_dumb = ('' == $sStyleHidden_postura_miembrossup) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_miembrossup_dumb" style="<?php echo $sStyleHidden_postura_miembrossup_dumb; ?>"></TD>
<?php $sStyleHidden_postura_pelvis_dumb = ('' == $sStyleHidden_postura_pelvis) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_pelvis_dumb" style="<?php echo $sStyleHidden_postura_pelvis_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['postura_tronco']))
    {
        $this->nm_new_label['postura_tronco'] = "Tronco";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_tronco = $this->postura_tronco;
   $sStyleHidden_postura_tronco = '';
   if (isset($this->nmgp_cmp_hidden['postura_tronco']) && $this->nmgp_cmp_hidden['postura_tronco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_tronco']);
       $sStyleHidden_postura_tronco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_tronco = 'display: none;';
   $sStyleReadInp_postura_tronco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_tronco']) && $this->nmgp_cmp_readonly['postura_tronco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_tronco']);
       $sStyleReadLab_postura_tronco = '';
       $sStyleReadInp_postura_tronco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_tronco']) && $this->nmgp_cmp_hidden['postura_tronco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_tronco" value="<?php echo $this->form_encode_input($postura_tronco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_tronco_line" id="hidden_field_data_postura_tronco" style="<?php echo $sStyleHidden_postura_tronco; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_tronco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_tronco_label" style=""><span id="id_label_postura_tronco"><?php echo $this->nm_new_label['postura_tronco']; ?></span></span><br>
<?php
$postura_tronco_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_tronco));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_tronco"]) &&  $this->nmgp_cmp_readonly["postura_tronco"] == "on") { 

 ?>
<input type="hidden" name="postura_tronco" value="<?php echo $this->form_encode_input($postura_tronco) . "\">" . $postura_tronco_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_tronco" class="sc-ui-readonly-postura_tronco css_postura_tronco_line" style="<?php echo $sStyleReadLab_postura_tronco; ?>"><?php echo $this->form_format_readonly("postura_tronco", $this->form_encode_input($postura_tronco_val)); ?></span><span id="id_read_off_postura_tronco" class="css_read_off_postura_tronco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_tronco; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_tronco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_tronco" id="id_sc_field_postura_tronco" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_tronco; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_tronco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_tronco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['postura_otros']))
    {
        $this->nm_new_label['postura_otros'] = "Otros Hallazgos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $postura_otros = $this->postura_otros;
   $sStyleHidden_postura_otros = '';
   if (isset($this->nmgp_cmp_hidden['postura_otros']) && $this->nmgp_cmp_hidden['postura_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['postura_otros']);
       $sStyleHidden_postura_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_postura_otros = 'display: none;';
   $sStyleReadInp_postura_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['postura_otros']) && $this->nmgp_cmp_readonly['postura_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['postura_otros']);
       $sStyleReadLab_postura_otros = '';
       $sStyleReadInp_postura_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['postura_otros']) && $this->nmgp_cmp_hidden['postura_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="postura_otros" value="<?php echo $this->form_encode_input($postura_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_postura_otros_line" id="hidden_field_data_postura_otros" style="<?php echo $sStyleHidden_postura_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_postura_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_postura_otros_label" style=""><span id="id_label_postura_otros"><?php echo $this->nm_new_label['postura_otros']; ?></span></span><br>
<?php
$postura_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($postura_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["postura_otros"]) &&  $this->nmgp_cmp_readonly["postura_otros"] == "on") { 

 ?>
<input type="hidden" name="postura_otros" value="<?php echo $this->form_encode_input($postura_otros) . "\">" . $postura_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_postura_otros" class="sc-ui-readonly-postura_otros css_postura_otros_line" style="<?php echo $sStyleReadLab_postura_otros; ?>"><?php echo $this->form_format_readonly("postura_otros", $this->form_encode_input($postura_otros_val)); ?></span><span id="id_read_off_postura_otros" class="css_read_off_postura_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_postura_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_postura_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="postura_otros" id="id_sc_field_postura_otros" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $postura_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_postura_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_postura_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_postura_tronco_dumb = ('' == $sStyleHidden_postura_tronco) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_tronco_dumb" style="<?php echo $sStyleHidden_postura_tronco_dumb; ?>"></TD>
<?php $sStyleHidden_postura_otros_dumb = ('' == $sStyleHidden_postura_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_postura_otros_dumb" style="<?php echo $sStyleHidden_postura_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_19"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_19"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_19" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ARCOS DE MOVILIDAD</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_codo_ext_180']))
    {
        $this->nm_new_label['arcos_codo_ext_180'] = " Codo Extensión 180°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_codo_ext_180 = $this->arcos_codo_ext_180;
   $sStyleHidden_arcos_codo_ext_180 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_codo_ext_180']) && $this->nmgp_cmp_hidden['arcos_codo_ext_180'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_codo_ext_180']);
       $sStyleHidden_arcos_codo_ext_180 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_codo_ext_180 = 'display: none;';
   $sStyleReadInp_arcos_codo_ext_180 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_codo_ext_180']) && $this->nmgp_cmp_readonly['arcos_codo_ext_180'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_codo_ext_180']);
       $sStyleReadLab_arcos_codo_ext_180 = '';
       $sStyleReadInp_arcos_codo_ext_180 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_codo_ext_180']) && $this->nmgp_cmp_hidden['arcos_codo_ext_180'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_codo_ext_180" value="<?php echo $this->form_encode_input($arcos_codo_ext_180) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_codo_ext_180_line" id="hidden_field_data_arcos_codo_ext_180" style="<?php echo $sStyleHidden_arcos_codo_ext_180; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_codo_ext_180_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_codo_ext_180_label" style=""><span id="id_label_arcos_codo_ext_180"><?php echo $this->nm_new_label['arcos_codo_ext_180']; ?></span></span><br>
<?php
$arcos_codo_ext_180_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_codo_ext_180));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_codo_ext_180"]) &&  $this->nmgp_cmp_readonly["arcos_codo_ext_180"] == "on") { 

 ?>
<input type="hidden" name="arcos_codo_ext_180" value="<?php echo $this->form_encode_input($arcos_codo_ext_180) . "\">" . $arcos_codo_ext_180_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_codo_ext_180" class="sc-ui-readonly-arcos_codo_ext_180 css_arcos_codo_ext_180_line" style="<?php echo $sStyleReadLab_arcos_codo_ext_180; ?>"><?php echo $this->form_format_readonly("arcos_codo_ext_180", $this->form_encode_input($arcos_codo_ext_180_val)); ?></span><span id="id_read_off_arcos_codo_ext_180" class="css_read_off_arcos_codo_ext_180<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_codo_ext_180; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_codo_ext_180_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_codo_ext_180" id="id_sc_field_arcos_codo_ext_180" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_codo_ext_180; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_codo_ext_180_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_codo_ext_180_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_codo_flex_145']))
    {
        $this->nm_new_label['arcos_codo_flex_145'] = " Codo Flexión 145°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_codo_flex_145 = $this->arcos_codo_flex_145;
   $sStyleHidden_arcos_codo_flex_145 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_codo_flex_145']) && $this->nmgp_cmp_hidden['arcos_codo_flex_145'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_codo_flex_145']);
       $sStyleHidden_arcos_codo_flex_145 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_codo_flex_145 = 'display: none;';
   $sStyleReadInp_arcos_codo_flex_145 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_codo_flex_145']) && $this->nmgp_cmp_readonly['arcos_codo_flex_145'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_codo_flex_145']);
       $sStyleReadLab_arcos_codo_flex_145 = '';
       $sStyleReadInp_arcos_codo_flex_145 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_codo_flex_145']) && $this->nmgp_cmp_hidden['arcos_codo_flex_145'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_codo_flex_145" value="<?php echo $this->form_encode_input($arcos_codo_flex_145) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_codo_flex_145_line" id="hidden_field_data_arcos_codo_flex_145" style="<?php echo $sStyleHidden_arcos_codo_flex_145; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_codo_flex_145_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_codo_flex_145_label" style=""><span id="id_label_arcos_codo_flex_145"><?php echo $this->nm_new_label['arcos_codo_flex_145']; ?></span></span><br>
<?php
$arcos_codo_flex_145_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_codo_flex_145));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_codo_flex_145"]) &&  $this->nmgp_cmp_readonly["arcos_codo_flex_145"] == "on") { 

 ?>
<input type="hidden" name="arcos_codo_flex_145" value="<?php echo $this->form_encode_input($arcos_codo_flex_145) . "\">" . $arcos_codo_flex_145_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_codo_flex_145" class="sc-ui-readonly-arcos_codo_flex_145 css_arcos_codo_flex_145_line" style="<?php echo $sStyleReadLab_arcos_codo_flex_145; ?>"><?php echo $this->form_format_readonly("arcos_codo_flex_145", $this->form_encode_input($arcos_codo_flex_145_val)); ?></span><span id="id_read_off_arcos_codo_flex_145" class="css_read_off_arcos_codo_flex_145<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_codo_flex_145; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_codo_flex_145_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_codo_flex_145" id="id_sc_field_arcos_codo_flex_145" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_codo_flex_145; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_codo_flex_145_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_codo_flex_145_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_codo_ext_180_dumb = ('' == $sStyleHidden_arcos_codo_ext_180) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_codo_ext_180_dumb" style="<?php echo $sStyleHidden_arcos_codo_ext_180_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_codo_flex_145_dumb = ('' == $sStyleHidden_arcos_codo_flex_145) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_codo_flex_145_dumb" style="<?php echo $sStyleHidden_arcos_codo_flex_145_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_codo_prona_90']))
    {
        $this->nm_new_label['arcos_codo_prona_90'] = " Codo Pronación 90°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_codo_prona_90 = $this->arcos_codo_prona_90;
   $sStyleHidden_arcos_codo_prona_90 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_codo_prona_90']) && $this->nmgp_cmp_hidden['arcos_codo_prona_90'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_codo_prona_90']);
       $sStyleHidden_arcos_codo_prona_90 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_codo_prona_90 = 'display: none;';
   $sStyleReadInp_arcos_codo_prona_90 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_codo_prona_90']) && $this->nmgp_cmp_readonly['arcos_codo_prona_90'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_codo_prona_90']);
       $sStyleReadLab_arcos_codo_prona_90 = '';
       $sStyleReadInp_arcos_codo_prona_90 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_codo_prona_90']) && $this->nmgp_cmp_hidden['arcos_codo_prona_90'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_codo_prona_90" value="<?php echo $this->form_encode_input($arcos_codo_prona_90) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_codo_prona_90_line" id="hidden_field_data_arcos_codo_prona_90" style="<?php echo $sStyleHidden_arcos_codo_prona_90; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_codo_prona_90_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_codo_prona_90_label" style=""><span id="id_label_arcos_codo_prona_90"><?php echo $this->nm_new_label['arcos_codo_prona_90']; ?></span></span><br>
<?php
$arcos_codo_prona_90_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_codo_prona_90));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_codo_prona_90"]) &&  $this->nmgp_cmp_readonly["arcos_codo_prona_90"] == "on") { 

 ?>
<input type="hidden" name="arcos_codo_prona_90" value="<?php echo $this->form_encode_input($arcos_codo_prona_90) . "\">" . $arcos_codo_prona_90_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_codo_prona_90" class="sc-ui-readonly-arcos_codo_prona_90 css_arcos_codo_prona_90_line" style="<?php echo $sStyleReadLab_arcos_codo_prona_90; ?>"><?php echo $this->form_format_readonly("arcos_codo_prona_90", $this->form_encode_input($arcos_codo_prona_90_val)); ?></span><span id="id_read_off_arcos_codo_prona_90" class="css_read_off_arcos_codo_prona_90<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_codo_prona_90; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_codo_prona_90_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_codo_prona_90" id="id_sc_field_arcos_codo_prona_90" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_codo_prona_90; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_codo_prona_90_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_codo_prona_90_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_codo_supina_90']))
    {
        $this->nm_new_label['arcos_codo_supina_90'] = "Codo Supina 90°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_codo_supina_90 = $this->arcos_codo_supina_90;
   $sStyleHidden_arcos_codo_supina_90 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_codo_supina_90']) && $this->nmgp_cmp_hidden['arcos_codo_supina_90'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_codo_supina_90']);
       $sStyleHidden_arcos_codo_supina_90 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_codo_supina_90 = 'display: none;';
   $sStyleReadInp_arcos_codo_supina_90 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_codo_supina_90']) && $this->nmgp_cmp_readonly['arcos_codo_supina_90'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_codo_supina_90']);
       $sStyleReadLab_arcos_codo_supina_90 = '';
       $sStyleReadInp_arcos_codo_supina_90 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_codo_supina_90']) && $this->nmgp_cmp_hidden['arcos_codo_supina_90'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_codo_supina_90" value="<?php echo $this->form_encode_input($arcos_codo_supina_90) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_codo_supina_90_line" id="hidden_field_data_arcos_codo_supina_90" style="<?php echo $sStyleHidden_arcos_codo_supina_90; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_codo_supina_90_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_codo_supina_90_label" style=""><span id="id_label_arcos_codo_supina_90"><?php echo $this->nm_new_label['arcos_codo_supina_90']; ?></span></span><br>
<?php
$arcos_codo_supina_90_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_codo_supina_90));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_codo_supina_90"]) &&  $this->nmgp_cmp_readonly["arcos_codo_supina_90"] == "on") { 

 ?>
<input type="hidden" name="arcos_codo_supina_90" value="<?php echo $this->form_encode_input($arcos_codo_supina_90) . "\">" . $arcos_codo_supina_90_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_codo_supina_90" class="sc-ui-readonly-arcos_codo_supina_90 css_arcos_codo_supina_90_line" style="<?php echo $sStyleReadLab_arcos_codo_supina_90; ?>"><?php echo $this->form_format_readonly("arcos_codo_supina_90", $this->form_encode_input($arcos_codo_supina_90_val)); ?></span><span id="id_read_off_arcos_codo_supina_90" class="css_read_off_arcos_codo_supina_90<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_codo_supina_90; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_codo_supina_90_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_codo_supina_90" id="id_sc_field_arcos_codo_supina_90" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_codo_supina_90; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_codo_supina_90_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_codo_supina_90_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_codo_prona_90_dumb = ('' == $sStyleHidden_arcos_codo_prona_90) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_codo_prona_90_dumb" style="<?php echo $sStyleHidden_arcos_codo_prona_90_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_codo_supina_90_dumb = ('' == $sStyleHidden_arcos_codo_supina_90) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_codo_supina_90_dumb" style="<?php echo $sStyleHidden_arcos_codo_supina_90_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_cuello_cervical_ext30']))
    {
        $this->nm_new_label['arcos_cuello_cervical_ext30'] = "Cuello Región Cervical Extensión 30°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_cuello_cervical_ext30 = $this->arcos_cuello_cervical_ext30;
   $sStyleHidden_arcos_cuello_cervical_ext30 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_ext30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_ext30'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_cuello_cervical_ext30']);
       $sStyleHidden_arcos_cuello_cervical_ext30 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_cuello_cervical_ext30 = 'display: none;';
   $sStyleReadInp_arcos_cuello_cervical_ext30 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_cuello_cervical_ext30']) && $this->nmgp_cmp_readonly['arcos_cuello_cervical_ext30'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_cuello_cervical_ext30']);
       $sStyleReadLab_arcos_cuello_cervical_ext30 = '';
       $sStyleReadInp_arcos_cuello_cervical_ext30 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_ext30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_ext30'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_cuello_cervical_ext30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_ext30) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_cuello_cervical_ext30_line" id="hidden_field_data_arcos_cuello_cervical_ext30" style="<?php echo $sStyleHidden_arcos_cuello_cervical_ext30; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_cuello_cervical_ext30_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_cuello_cervical_ext30_label" style=""><span id="id_label_arcos_cuello_cervical_ext30"><?php echo $this->nm_new_label['arcos_cuello_cervical_ext30']; ?></span></span><br>
<?php
$arcos_cuello_cervical_ext30_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_cuello_cervical_ext30));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_cuello_cervical_ext30"]) &&  $this->nmgp_cmp_readonly["arcos_cuello_cervical_ext30"] == "on") { 

 ?>
<input type="hidden" name="arcos_cuello_cervical_ext30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_ext30) . "\">" . $arcos_cuello_cervical_ext30_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_cuello_cervical_ext30" class="sc-ui-readonly-arcos_cuello_cervical_ext30 css_arcos_cuello_cervical_ext30_line" style="<?php echo $sStyleReadLab_arcos_cuello_cervical_ext30; ?>"><?php echo $this->form_format_readonly("arcos_cuello_cervical_ext30", $this->form_encode_input($arcos_cuello_cervical_ext30_val)); ?></span><span id="id_read_off_arcos_cuello_cervical_ext30" class="css_read_off_arcos_cuello_cervical_ext30<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_cuello_cervical_ext30; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_cuello_cervical_ext30_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_cuello_cervical_ext30" id="id_sc_field_arcos_cuello_cervical_ext30" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_cuello_cervical_ext30; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_cuello_cervical_ext30_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_cuello_cervical_ext30_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_cuello_cervical_inc30']))
    {
        $this->nm_new_label['arcos_cuello_cervical_inc30'] = " Cuello Región Cervical Inclinación 30°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_cuello_cervical_inc30 = $this->arcos_cuello_cervical_inc30;
   $sStyleHidden_arcos_cuello_cervical_inc30 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_inc30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_inc30'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_cuello_cervical_inc30']);
       $sStyleHidden_arcos_cuello_cervical_inc30 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_cuello_cervical_inc30 = 'display: none;';
   $sStyleReadInp_arcos_cuello_cervical_inc30 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_cuello_cervical_inc30']) && $this->nmgp_cmp_readonly['arcos_cuello_cervical_inc30'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_cuello_cervical_inc30']);
       $sStyleReadLab_arcos_cuello_cervical_inc30 = '';
       $sStyleReadInp_arcos_cuello_cervical_inc30 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_inc30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_inc30'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_cuello_cervical_inc30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_inc30) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_cuello_cervical_inc30_line" id="hidden_field_data_arcos_cuello_cervical_inc30" style="<?php echo $sStyleHidden_arcos_cuello_cervical_inc30; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_cuello_cervical_inc30_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_cuello_cervical_inc30_label" style=""><span id="id_label_arcos_cuello_cervical_inc30"><?php echo $this->nm_new_label['arcos_cuello_cervical_inc30']; ?></span></span><br>
<?php
$arcos_cuello_cervical_inc30_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_cuello_cervical_inc30));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_cuello_cervical_inc30"]) &&  $this->nmgp_cmp_readonly["arcos_cuello_cervical_inc30"] == "on") { 

 ?>
<input type="hidden" name="arcos_cuello_cervical_inc30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_inc30) . "\">" . $arcos_cuello_cervical_inc30_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_cuello_cervical_inc30" class="sc-ui-readonly-arcos_cuello_cervical_inc30 css_arcos_cuello_cervical_inc30_line" style="<?php echo $sStyleReadLab_arcos_cuello_cervical_inc30; ?>"><?php echo $this->form_format_readonly("arcos_cuello_cervical_inc30", $this->form_encode_input($arcos_cuello_cervical_inc30_val)); ?></span><span id="id_read_off_arcos_cuello_cervical_inc30" class="css_read_off_arcos_cuello_cervical_inc30<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_cuello_cervical_inc30; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_cuello_cervical_inc30_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_cuello_cervical_inc30" id="id_sc_field_arcos_cuello_cervical_inc30" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_cuello_cervical_inc30; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_cuello_cervical_inc30_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_cuello_cervical_inc30_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_cuello_cervical_ext30_dumb = ('' == $sStyleHidden_arcos_cuello_cervical_ext30) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_cuello_cervical_ext30_dumb" style="<?php echo $sStyleHidden_arcos_cuello_cervical_ext30_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_cuello_cervical_inc30_dumb = ('' == $sStyleHidden_arcos_cuello_cervical_inc30) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_cuello_cervical_inc30_dumb" style="<?php echo $sStyleHidden_arcos_cuello_cervical_inc30_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_cuello_cervical_rot30']))
    {
        $this->nm_new_label['arcos_cuello_cervical_rot30'] = "Cuello Región Cervical Rotación 30°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_cuello_cervical_rot30 = $this->arcos_cuello_cervical_rot30;
   $sStyleHidden_arcos_cuello_cervical_rot30 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_rot30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_rot30'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_cuello_cervical_rot30']);
       $sStyleHidden_arcos_cuello_cervical_rot30 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_cuello_cervical_rot30 = 'display: none;';
   $sStyleReadInp_arcos_cuello_cervical_rot30 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_cuello_cervical_rot30']) && $this->nmgp_cmp_readonly['arcos_cuello_cervical_rot30'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_cuello_cervical_rot30']);
       $sStyleReadLab_arcos_cuello_cervical_rot30 = '';
       $sStyleReadInp_arcos_cuello_cervical_rot30 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_cuello_cervical_rot30']) && $this->nmgp_cmp_hidden['arcos_cuello_cervical_rot30'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_cuello_cervical_rot30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_rot30) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_cuello_cervical_rot30_line" id="hidden_field_data_arcos_cuello_cervical_rot30" style="<?php echo $sStyleHidden_arcos_cuello_cervical_rot30; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_cuello_cervical_rot30_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_cuello_cervical_rot30_label" style=""><span id="id_label_arcos_cuello_cervical_rot30"><?php echo $this->nm_new_label['arcos_cuello_cervical_rot30']; ?></span></span><br>
<?php
$arcos_cuello_cervical_rot30_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_cuello_cervical_rot30));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_cuello_cervical_rot30"]) &&  $this->nmgp_cmp_readonly["arcos_cuello_cervical_rot30"] == "on") { 

 ?>
<input type="hidden" name="arcos_cuello_cervical_rot30" value="<?php echo $this->form_encode_input($arcos_cuello_cervical_rot30) . "\">" . $arcos_cuello_cervical_rot30_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_cuello_cervical_rot30" class="sc-ui-readonly-arcos_cuello_cervical_rot30 css_arcos_cuello_cervical_rot30_line" style="<?php echo $sStyleReadLab_arcos_cuello_cervical_rot30; ?>"><?php echo $this->form_format_readonly("arcos_cuello_cervical_rot30", $this->form_encode_input($arcos_cuello_cervical_rot30_val)); ?></span><span id="id_read_off_arcos_cuello_cervical_rot30" class="css_read_off_arcos_cuello_cervical_rot30<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_cuello_cervical_rot30; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_cuello_cervical_rot30_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_cuello_cervical_rot30" id="id_sc_field_arcos_cuello_cervical_rot30" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_cuello_cervical_rot30; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_cuello_cervical_rot30_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_cuello_cervical_rot30_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_dedos_mano_abduc_20']))
    {
        $this->nm_new_label['arcos_dedos_mano_abduc_20'] = "Dedos de la Mano Abducción 20°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_dedos_mano_abduc_20 = $this->arcos_dedos_mano_abduc_20;
   $sStyleHidden_arcos_dedos_mano_abduc_20 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_abduc_20']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_abduc_20'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_dedos_mano_abduc_20']);
       $sStyleHidden_arcos_dedos_mano_abduc_20 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_dedos_mano_abduc_20 = 'display: none;';
   $sStyleReadInp_arcos_dedos_mano_abduc_20 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_dedos_mano_abduc_20']) && $this->nmgp_cmp_readonly['arcos_dedos_mano_abduc_20'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_dedos_mano_abduc_20']);
       $sStyleReadLab_arcos_dedos_mano_abduc_20 = '';
       $sStyleReadInp_arcos_dedos_mano_abduc_20 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_abduc_20']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_abduc_20'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_dedos_mano_abduc_20" value="<?php echo $this->form_encode_input($arcos_dedos_mano_abduc_20) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_dedos_mano_abduc_20_line" id="hidden_field_data_arcos_dedos_mano_abduc_20" style="<?php echo $sStyleHidden_arcos_dedos_mano_abduc_20; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_dedos_mano_abduc_20_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_dedos_mano_abduc_20_label" style=""><span id="id_label_arcos_dedos_mano_abduc_20"><?php echo $this->nm_new_label['arcos_dedos_mano_abduc_20']; ?></span></span><br>
<?php
$arcos_dedos_mano_abduc_20_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_dedos_mano_abduc_20));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_dedos_mano_abduc_20"]) &&  $this->nmgp_cmp_readonly["arcos_dedos_mano_abduc_20"] == "on") { 

 ?>
<input type="hidden" name="arcos_dedos_mano_abduc_20" value="<?php echo $this->form_encode_input($arcos_dedos_mano_abduc_20) . "\">" . $arcos_dedos_mano_abduc_20_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_dedos_mano_abduc_20" class="sc-ui-readonly-arcos_dedos_mano_abduc_20 css_arcos_dedos_mano_abduc_20_line" style="<?php echo $sStyleReadLab_arcos_dedos_mano_abduc_20; ?>"><?php echo $this->form_format_readonly("arcos_dedos_mano_abduc_20", $this->form_encode_input($arcos_dedos_mano_abduc_20_val)); ?></span><span id="id_read_off_arcos_dedos_mano_abduc_20" class="css_read_off_arcos_dedos_mano_abduc_20<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_dedos_mano_abduc_20; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_dedos_mano_abduc_20_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_dedos_mano_abduc_20" id="id_sc_field_arcos_dedos_mano_abduc_20" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_dedos_mano_abduc_20; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_dedos_mano_abduc_20_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_dedos_mano_abduc_20_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_cuello_cervical_rot30_dumb = ('' == $sStyleHidden_arcos_cuello_cervical_rot30) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_cuello_cervical_rot30_dumb" style="<?php echo $sStyleHidden_arcos_cuello_cervical_rot30_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_dedos_mano_abduc_20_dumb = ('' == $sStyleHidden_arcos_dedos_mano_abduc_20) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_dedos_mano_abduc_20_dumb" style="<?php echo $sStyleHidden_arcos_dedos_mano_abduc_20_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_dedos_mano_ext40']))
    {
        $this->nm_new_label['arcos_dedos_mano_ext40'] = " Dedos de la Mano Extensión 40°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_dedos_mano_ext40 = $this->arcos_dedos_mano_ext40;
   $sStyleHidden_arcos_dedos_mano_ext40 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_ext40']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_ext40'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_dedos_mano_ext40']);
       $sStyleHidden_arcos_dedos_mano_ext40 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_dedos_mano_ext40 = 'display: none;';
   $sStyleReadInp_arcos_dedos_mano_ext40 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_dedos_mano_ext40']) && $this->nmgp_cmp_readonly['arcos_dedos_mano_ext40'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_dedos_mano_ext40']);
       $sStyleReadLab_arcos_dedos_mano_ext40 = '';
       $sStyleReadInp_arcos_dedos_mano_ext40 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_ext40']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_ext40'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_dedos_mano_ext40" value="<?php echo $this->form_encode_input($arcos_dedos_mano_ext40) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_dedos_mano_ext40_line" id="hidden_field_data_arcos_dedos_mano_ext40" style="<?php echo $sStyleHidden_arcos_dedos_mano_ext40; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_dedos_mano_ext40_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_dedos_mano_ext40_label" style=""><span id="id_label_arcos_dedos_mano_ext40"><?php echo $this->nm_new_label['arcos_dedos_mano_ext40']; ?></span></span><br>
<?php
$arcos_dedos_mano_ext40_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_dedos_mano_ext40));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_dedos_mano_ext40"]) &&  $this->nmgp_cmp_readonly["arcos_dedos_mano_ext40"] == "on") { 

 ?>
<input type="hidden" name="arcos_dedos_mano_ext40" value="<?php echo $this->form_encode_input($arcos_dedos_mano_ext40) . "\">" . $arcos_dedos_mano_ext40_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_dedos_mano_ext40" class="sc-ui-readonly-arcos_dedos_mano_ext40 css_arcos_dedos_mano_ext40_line" style="<?php echo $sStyleReadLab_arcos_dedos_mano_ext40; ?>"><?php echo $this->form_format_readonly("arcos_dedos_mano_ext40", $this->form_encode_input($arcos_dedos_mano_ext40_val)); ?></span><span id="id_read_off_arcos_dedos_mano_ext40" class="css_read_off_arcos_dedos_mano_ext40<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_dedos_mano_ext40; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_dedos_mano_ext40_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_dedos_mano_ext40" id="id_sc_field_arcos_dedos_mano_ext40" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_dedos_mano_ext40; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_dedos_mano_ext40_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_dedos_mano_ext40_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_dedos_mano_flex90']))
    {
        $this->nm_new_label['arcos_dedos_mano_flex90'] = "Dedos de la Mano Flexión 90°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_dedos_mano_flex90 = $this->arcos_dedos_mano_flex90;
   $sStyleHidden_arcos_dedos_mano_flex90 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_flex90']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_flex90'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_dedos_mano_flex90']);
       $sStyleHidden_arcos_dedos_mano_flex90 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_dedos_mano_flex90 = 'display: none;';
   $sStyleReadInp_arcos_dedos_mano_flex90 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_dedos_mano_flex90']) && $this->nmgp_cmp_readonly['arcos_dedos_mano_flex90'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_dedos_mano_flex90']);
       $sStyleReadLab_arcos_dedos_mano_flex90 = '';
       $sStyleReadInp_arcos_dedos_mano_flex90 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_dedos_mano_flex90']) && $this->nmgp_cmp_hidden['arcos_dedos_mano_flex90'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_dedos_mano_flex90" value="<?php echo $this->form_encode_input($arcos_dedos_mano_flex90) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_dedos_mano_flex90_line" id="hidden_field_data_arcos_dedos_mano_flex90" style="<?php echo $sStyleHidden_arcos_dedos_mano_flex90; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_dedos_mano_flex90_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_dedos_mano_flex90_label" style=""><span id="id_label_arcos_dedos_mano_flex90"><?php echo $this->nm_new_label['arcos_dedos_mano_flex90']; ?></span></span><br>
<?php
$arcos_dedos_mano_flex90_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_dedos_mano_flex90));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_dedos_mano_flex90"]) &&  $this->nmgp_cmp_readonly["arcos_dedos_mano_flex90"] == "on") { 

 ?>
<input type="hidden" name="arcos_dedos_mano_flex90" value="<?php echo $this->form_encode_input($arcos_dedos_mano_flex90) . "\">" . $arcos_dedos_mano_flex90_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_dedos_mano_flex90" class="sc-ui-readonly-arcos_dedos_mano_flex90 css_arcos_dedos_mano_flex90_line" style="<?php echo $sStyleReadLab_arcos_dedos_mano_flex90; ?>"><?php echo $this->form_format_readonly("arcos_dedos_mano_flex90", $this->form_encode_input($arcos_dedos_mano_flex90_val)); ?></span><span id="id_read_off_arcos_dedos_mano_flex90" class="css_read_off_arcos_dedos_mano_flex90<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_dedos_mano_flex90; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_dedos_mano_flex90_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_dedos_mano_flex90" id="id_sc_field_arcos_dedos_mano_flex90" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_dedos_mano_flex90; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_dedos_mano_flex90_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_dedos_mano_flex90_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_dedos_mano_ext40_dumb = ('' == $sStyleHidden_arcos_dedos_mano_ext40) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_dedos_mano_ext40_dumb" style="<?php echo $sStyleHidden_arcos_dedos_mano_ext40_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_dedos_mano_flex90_dumb = ('' == $sStyleHidden_arcos_dedos_mano_flex90) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_dedos_mano_flex90_dumb" style="<?php echo $sStyleHidden_arcos_dedos_mano_flex90_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_hombro_abdu_180']))
    {
        $this->nm_new_label['arcos_hombro_abdu_180'] = "Hombro Abducción 180°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_abdu_180 = $this->arcos_hombro_abdu_180;
   $sStyleHidden_arcos_hombro_abdu_180 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_abdu_180']) && $this->nmgp_cmp_hidden['arcos_hombro_abdu_180'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_abdu_180']);
       $sStyleHidden_arcos_hombro_abdu_180 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_abdu_180 = 'display: none;';
   $sStyleReadInp_arcos_hombro_abdu_180 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_abdu_180']) && $this->nmgp_cmp_readonly['arcos_hombro_abdu_180'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_abdu_180']);
       $sStyleReadLab_arcos_hombro_abdu_180 = '';
       $sStyleReadInp_arcos_hombro_abdu_180 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_abdu_180']) && $this->nmgp_cmp_hidden['arcos_hombro_abdu_180'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_abdu_180" value="<?php echo $this->form_encode_input($arcos_hombro_abdu_180) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_abdu_180_line" id="hidden_field_data_arcos_hombro_abdu_180" style="<?php echo $sStyleHidden_arcos_hombro_abdu_180; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_abdu_180_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_abdu_180_label" style=""><span id="id_label_arcos_hombro_abdu_180"><?php echo $this->nm_new_label['arcos_hombro_abdu_180']; ?></span></span><br>
<?php
$arcos_hombro_abdu_180_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_abdu_180));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_abdu_180"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_abdu_180"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_abdu_180" value="<?php echo $this->form_encode_input($arcos_hombro_abdu_180) . "\">" . $arcos_hombro_abdu_180_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_abdu_180" class="sc-ui-readonly-arcos_hombro_abdu_180 css_arcos_hombro_abdu_180_line" style="<?php echo $sStyleReadLab_arcos_hombro_abdu_180; ?>"><?php echo $this->form_format_readonly("arcos_hombro_abdu_180", $this->form_encode_input($arcos_hombro_abdu_180_val)); ?></span><span id="id_read_off_arcos_hombro_abdu_180" class="css_read_off_arcos_hombro_abdu_180<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_abdu_180; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_abdu_180_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_abdu_180" id="id_sc_field_arcos_hombro_abdu_180" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_abdu_180; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_abdu_180_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_abdu_180_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_hombro_abdu_3045']))
    {
        $this->nm_new_label['arcos_hombro_abdu_3045'] = " Hombro Abducción° 30° - 45°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_abdu_3045 = $this->arcos_hombro_abdu_3045;
   $sStyleHidden_arcos_hombro_abdu_3045 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_abdu_3045']) && $this->nmgp_cmp_hidden['arcos_hombro_abdu_3045'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_abdu_3045']);
       $sStyleHidden_arcos_hombro_abdu_3045 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_abdu_3045 = 'display: none;';
   $sStyleReadInp_arcos_hombro_abdu_3045 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_abdu_3045']) && $this->nmgp_cmp_readonly['arcos_hombro_abdu_3045'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_abdu_3045']);
       $sStyleReadLab_arcos_hombro_abdu_3045 = '';
       $sStyleReadInp_arcos_hombro_abdu_3045 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_abdu_3045']) && $this->nmgp_cmp_hidden['arcos_hombro_abdu_3045'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_abdu_3045" value="<?php echo $this->form_encode_input($arcos_hombro_abdu_3045) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_abdu_3045_line" id="hidden_field_data_arcos_hombro_abdu_3045" style="<?php echo $sStyleHidden_arcos_hombro_abdu_3045; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_abdu_3045_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_abdu_3045_label" style=""><span id="id_label_arcos_hombro_abdu_3045"><?php echo $this->nm_new_label['arcos_hombro_abdu_3045']; ?></span></span><br>
<?php
$arcos_hombro_abdu_3045_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_abdu_3045));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_abdu_3045"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_abdu_3045"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_abdu_3045" value="<?php echo $this->form_encode_input($arcos_hombro_abdu_3045) . "\">" . $arcos_hombro_abdu_3045_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_abdu_3045" class="sc-ui-readonly-arcos_hombro_abdu_3045 css_arcos_hombro_abdu_3045_line" style="<?php echo $sStyleReadLab_arcos_hombro_abdu_3045; ?>"><?php echo $this->form_format_readonly("arcos_hombro_abdu_3045", $this->form_encode_input($arcos_hombro_abdu_3045_val)); ?></span><span id="id_read_off_arcos_hombro_abdu_3045" class="css_read_off_arcos_hombro_abdu_3045<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_abdu_3045; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_abdu_3045_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_abdu_3045" id="id_sc_field_arcos_hombro_abdu_3045" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_abdu_3045; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_abdu_3045_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_abdu_3045_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_hombro_abdu_180_dumb = ('' == $sStyleHidden_arcos_hombro_abdu_180) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_abdu_180_dumb" style="<?php echo $sStyleHidden_arcos_hombro_abdu_180_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_hombro_abdu_3045_dumb = ('' == $sStyleHidden_arcos_hombro_abdu_3045) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_abdu_3045_dumb" style="<?php echo $sStyleHidden_arcos_hombro_abdu_3045_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_hombro_circundiccion360']))
    {
        $this->nm_new_label['arcos_hombro_circundiccion360'] = "Hombro Circundicción 360°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_circundiccion360 = $this->arcos_hombro_circundiccion360;
   $sStyleHidden_arcos_hombro_circundiccion360 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_circundiccion360']) && $this->nmgp_cmp_hidden['arcos_hombro_circundiccion360'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_circundiccion360']);
       $sStyleHidden_arcos_hombro_circundiccion360 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_circundiccion360 = 'display: none;';
   $sStyleReadInp_arcos_hombro_circundiccion360 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_circundiccion360']) && $this->nmgp_cmp_readonly['arcos_hombro_circundiccion360'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_circundiccion360']);
       $sStyleReadLab_arcos_hombro_circundiccion360 = '';
       $sStyleReadInp_arcos_hombro_circundiccion360 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_circundiccion360']) && $this->nmgp_cmp_hidden['arcos_hombro_circundiccion360'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_circundiccion360" value="<?php echo $this->form_encode_input($arcos_hombro_circundiccion360) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_circundiccion360_line" id="hidden_field_data_arcos_hombro_circundiccion360" style="<?php echo $sStyleHidden_arcos_hombro_circundiccion360; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_circundiccion360_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_circundiccion360_label" style=""><span id="id_label_arcos_hombro_circundiccion360"><?php echo $this->nm_new_label['arcos_hombro_circundiccion360']; ?></span></span><br>
<?php
$arcos_hombro_circundiccion360_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_circundiccion360));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_circundiccion360"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_circundiccion360"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_circundiccion360" value="<?php echo $this->form_encode_input($arcos_hombro_circundiccion360) . "\">" . $arcos_hombro_circundiccion360_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_circundiccion360" class="sc-ui-readonly-arcos_hombro_circundiccion360 css_arcos_hombro_circundiccion360_line" style="<?php echo $sStyleReadLab_arcos_hombro_circundiccion360; ?>"><?php echo $this->form_format_readonly("arcos_hombro_circundiccion360", $this->form_encode_input($arcos_hombro_circundiccion360_val)); ?></span><span id="id_read_off_arcos_hombro_circundiccion360" class="css_read_off_arcos_hombro_circundiccion360<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_circundiccion360; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_circundiccion360_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_circundiccion360" id="id_sc_field_arcos_hombro_circundiccion360" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_circundiccion360; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_circundiccion360_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_circundiccion360_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_hombro_ext30']))
    {
        $this->nm_new_label['arcos_hombro_ext30'] = "Hombro Extensión 30°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_ext30 = $this->arcos_hombro_ext30;
   $sStyleHidden_arcos_hombro_ext30 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_ext30']) && $this->nmgp_cmp_hidden['arcos_hombro_ext30'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_ext30']);
       $sStyleHidden_arcos_hombro_ext30 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_ext30 = 'display: none;';
   $sStyleReadInp_arcos_hombro_ext30 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_ext30']) && $this->nmgp_cmp_readonly['arcos_hombro_ext30'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_ext30']);
       $sStyleReadLab_arcos_hombro_ext30 = '';
       $sStyleReadInp_arcos_hombro_ext30 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_ext30']) && $this->nmgp_cmp_hidden['arcos_hombro_ext30'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_ext30" value="<?php echo $this->form_encode_input($arcos_hombro_ext30) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_ext30_line" id="hidden_field_data_arcos_hombro_ext30" style="<?php echo $sStyleHidden_arcos_hombro_ext30; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_ext30_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_ext30_label" style=""><span id="id_label_arcos_hombro_ext30"><?php echo $this->nm_new_label['arcos_hombro_ext30']; ?></span></span><br>
<?php
$arcos_hombro_ext30_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_ext30));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_ext30"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_ext30"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_ext30" value="<?php echo $this->form_encode_input($arcos_hombro_ext30) . "\">" . $arcos_hombro_ext30_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_ext30" class="sc-ui-readonly-arcos_hombro_ext30 css_arcos_hombro_ext30_line" style="<?php echo $sStyleReadLab_arcos_hombro_ext30; ?>"><?php echo $this->form_format_readonly("arcos_hombro_ext30", $this->form_encode_input($arcos_hombro_ext30_val)); ?></span><span id="id_read_off_arcos_hombro_ext30" class="css_read_off_arcos_hombro_ext30<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_ext30; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_ext30_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_ext30" id="id_sc_field_arcos_hombro_ext30" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_ext30; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_ext30_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_ext30_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_hombro_circundiccion360_dumb = ('' == $sStyleHidden_arcos_hombro_circundiccion360) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_circundiccion360_dumb" style="<?php echo $sStyleHidden_arcos_hombro_circundiccion360_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_hombro_ext30_dumb = ('' == $sStyleHidden_arcos_hombro_ext30) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_ext30_dumb" style="<?php echo $sStyleHidden_arcos_hombro_ext30_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_hombro_flex180']))
    {
        $this->nm_new_label['arcos_hombro_flex180'] = " Hombro Flexión 180°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_flex180 = $this->arcos_hombro_flex180;
   $sStyleHidden_arcos_hombro_flex180 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_flex180']) && $this->nmgp_cmp_hidden['arcos_hombro_flex180'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_flex180']);
       $sStyleHidden_arcos_hombro_flex180 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_flex180 = 'display: none;';
   $sStyleReadInp_arcos_hombro_flex180 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_flex180']) && $this->nmgp_cmp_readonly['arcos_hombro_flex180'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_flex180']);
       $sStyleReadLab_arcos_hombro_flex180 = '';
       $sStyleReadInp_arcos_hombro_flex180 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_flex180']) && $this->nmgp_cmp_hidden['arcos_hombro_flex180'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_flex180" value="<?php echo $this->form_encode_input($arcos_hombro_flex180) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_flex180_line" id="hidden_field_data_arcos_hombro_flex180" style="<?php echo $sStyleHidden_arcos_hombro_flex180; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_flex180_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_flex180_label" style=""><span id="id_label_arcos_hombro_flex180"><?php echo $this->nm_new_label['arcos_hombro_flex180']; ?></span></span><br>
<?php
$arcos_hombro_flex180_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_flex180));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_flex180"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_flex180"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_flex180" value="<?php echo $this->form_encode_input($arcos_hombro_flex180) . "\">" . $arcos_hombro_flex180_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_flex180" class="sc-ui-readonly-arcos_hombro_flex180 css_arcos_hombro_flex180_line" style="<?php echo $sStyleReadLab_arcos_hombro_flex180; ?>"><?php echo $this->form_format_readonly("arcos_hombro_flex180", $this->form_encode_input($arcos_hombro_flex180_val)); ?></span><span id="id_read_off_arcos_hombro_flex180" class="css_read_off_arcos_hombro_flex180<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_flex180; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_flex180_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_flex180" id="id_sc_field_arcos_hombro_flex180" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_flex180; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_flex180_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_flex180_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_hombro_rota_ext90']))
    {
        $this->nm_new_label['arcos_hombro_rota_ext90'] = "Hombro Rotación Externa 90°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_rota_ext90 = $this->arcos_hombro_rota_ext90;
   $sStyleHidden_arcos_hombro_rota_ext90 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_rota_ext90']) && $this->nmgp_cmp_hidden['arcos_hombro_rota_ext90'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_rota_ext90']);
       $sStyleHidden_arcos_hombro_rota_ext90 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_rota_ext90 = 'display: none;';
   $sStyleReadInp_arcos_hombro_rota_ext90 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_rota_ext90']) && $this->nmgp_cmp_readonly['arcos_hombro_rota_ext90'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_rota_ext90']);
       $sStyleReadLab_arcos_hombro_rota_ext90 = '';
       $sStyleReadInp_arcos_hombro_rota_ext90 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_rota_ext90']) && $this->nmgp_cmp_hidden['arcos_hombro_rota_ext90'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_rota_ext90" value="<?php echo $this->form_encode_input($arcos_hombro_rota_ext90) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_rota_ext90_line" id="hidden_field_data_arcos_hombro_rota_ext90" style="<?php echo $sStyleHidden_arcos_hombro_rota_ext90; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_rota_ext90_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_rota_ext90_label" style=""><span id="id_label_arcos_hombro_rota_ext90"><?php echo $this->nm_new_label['arcos_hombro_rota_ext90']; ?></span></span><br>
<?php
$arcos_hombro_rota_ext90_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_rota_ext90));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_rota_ext90"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_rota_ext90"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_rota_ext90" value="<?php echo $this->form_encode_input($arcos_hombro_rota_ext90) . "\">" . $arcos_hombro_rota_ext90_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_rota_ext90" class="sc-ui-readonly-arcos_hombro_rota_ext90 css_arcos_hombro_rota_ext90_line" style="<?php echo $sStyleReadLab_arcos_hombro_rota_ext90; ?>"><?php echo $this->form_format_readonly("arcos_hombro_rota_ext90", $this->form_encode_input($arcos_hombro_rota_ext90_val)); ?></span><span id="id_read_off_arcos_hombro_rota_ext90" class="css_read_off_arcos_hombro_rota_ext90<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_rota_ext90; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_rota_ext90_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_rota_ext90" id="id_sc_field_arcos_hombro_rota_ext90" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_rota_ext90; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_rota_ext90_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_rota_ext90_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_hombro_flex180_dumb = ('' == $sStyleHidden_arcos_hombro_flex180) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_flex180_dumb" style="<?php echo $sStyleHidden_arcos_hombro_flex180_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_hombro_rota_ext90_dumb = ('' == $sStyleHidden_arcos_hombro_rota_ext90) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_rota_ext90_dumb" style="<?php echo $sStyleHidden_arcos_hombro_rota_ext90_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_hombro_rota_int90']))
    {
        $this->nm_new_label['arcos_hombro_rota_int90'] = "Hombro Rotación Interna 90°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_hombro_rota_int90 = $this->arcos_hombro_rota_int90;
   $sStyleHidden_arcos_hombro_rota_int90 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_hombro_rota_int90']) && $this->nmgp_cmp_hidden['arcos_hombro_rota_int90'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_hombro_rota_int90']);
       $sStyleHidden_arcos_hombro_rota_int90 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_hombro_rota_int90 = 'display: none;';
   $sStyleReadInp_arcos_hombro_rota_int90 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_hombro_rota_int90']) && $this->nmgp_cmp_readonly['arcos_hombro_rota_int90'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_hombro_rota_int90']);
       $sStyleReadLab_arcos_hombro_rota_int90 = '';
       $sStyleReadInp_arcos_hombro_rota_int90 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_hombro_rota_int90']) && $this->nmgp_cmp_hidden['arcos_hombro_rota_int90'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_hombro_rota_int90" value="<?php echo $this->form_encode_input($arcos_hombro_rota_int90) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_hombro_rota_int90_line" id="hidden_field_data_arcos_hombro_rota_int90" style="<?php echo $sStyleHidden_arcos_hombro_rota_int90; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_hombro_rota_int90_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_hombro_rota_int90_label" style=""><span id="id_label_arcos_hombro_rota_int90"><?php echo $this->nm_new_label['arcos_hombro_rota_int90']; ?></span></span><br>
<?php
$arcos_hombro_rota_int90_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_hombro_rota_int90));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_hombro_rota_int90"]) &&  $this->nmgp_cmp_readonly["arcos_hombro_rota_int90"] == "on") { 

 ?>
<input type="hidden" name="arcos_hombro_rota_int90" value="<?php echo $this->form_encode_input($arcos_hombro_rota_int90) . "\">" . $arcos_hombro_rota_int90_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_hombro_rota_int90" class="sc-ui-readonly-arcos_hombro_rota_int90 css_arcos_hombro_rota_int90_line" style="<?php echo $sStyleReadLab_arcos_hombro_rota_int90; ?>"><?php echo $this->form_format_readonly("arcos_hombro_rota_int90", $this->form_encode_input($arcos_hombro_rota_int90_val)); ?></span><span id="id_read_off_arcos_hombro_rota_int90" class="css_read_off_arcos_hombro_rota_int90<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_hombro_rota_int90; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_hombro_rota_int90_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_hombro_rota_int90" id="id_sc_field_arcos_hombro_rota_int90" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_hombro_rota_int90; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_hombro_rota_int90_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_hombro_rota_int90_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_muneca_desv_ext45']))
    {
        $this->nm_new_label['arcos_muneca_desv_ext45'] = "Muñeca Desviación Exterena 45°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_muneca_desv_ext45 = $this->arcos_muneca_desv_ext45;
   $sStyleHidden_arcos_muneca_desv_ext45 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_muneca_desv_ext45']) && $this->nmgp_cmp_hidden['arcos_muneca_desv_ext45'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_muneca_desv_ext45']);
       $sStyleHidden_arcos_muneca_desv_ext45 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_muneca_desv_ext45 = 'display: none;';
   $sStyleReadInp_arcos_muneca_desv_ext45 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_muneca_desv_ext45']) && $this->nmgp_cmp_readonly['arcos_muneca_desv_ext45'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_muneca_desv_ext45']);
       $sStyleReadLab_arcos_muneca_desv_ext45 = '';
       $sStyleReadInp_arcos_muneca_desv_ext45 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_muneca_desv_ext45']) && $this->nmgp_cmp_hidden['arcos_muneca_desv_ext45'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_muneca_desv_ext45" value="<?php echo $this->form_encode_input($arcos_muneca_desv_ext45) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_muneca_desv_ext45_line" id="hidden_field_data_arcos_muneca_desv_ext45" style="<?php echo $sStyleHidden_arcos_muneca_desv_ext45; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_muneca_desv_ext45_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_muneca_desv_ext45_label" style=""><span id="id_label_arcos_muneca_desv_ext45"><?php echo $this->nm_new_label['arcos_muneca_desv_ext45']; ?></span></span><br>
<?php
$arcos_muneca_desv_ext45_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_muneca_desv_ext45));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_muneca_desv_ext45"]) &&  $this->nmgp_cmp_readonly["arcos_muneca_desv_ext45"] == "on") { 

 ?>
<input type="hidden" name="arcos_muneca_desv_ext45" value="<?php echo $this->form_encode_input($arcos_muneca_desv_ext45) . "\">" . $arcos_muneca_desv_ext45_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_muneca_desv_ext45" class="sc-ui-readonly-arcos_muneca_desv_ext45 css_arcos_muneca_desv_ext45_line" style="<?php echo $sStyleReadLab_arcos_muneca_desv_ext45; ?>"><?php echo $this->form_format_readonly("arcos_muneca_desv_ext45", $this->form_encode_input($arcos_muneca_desv_ext45_val)); ?></span><span id="id_read_off_arcos_muneca_desv_ext45" class="css_read_off_arcos_muneca_desv_ext45<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_muneca_desv_ext45; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_muneca_desv_ext45_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_muneca_desv_ext45" id="id_sc_field_arcos_muneca_desv_ext45" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_muneca_desv_ext45; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_muneca_desv_ext45_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_muneca_desv_ext45_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_hombro_rota_int90_dumb = ('' == $sStyleHidden_arcos_hombro_rota_int90) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_hombro_rota_int90_dumb" style="<?php echo $sStyleHidden_arcos_hombro_rota_int90_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_muneca_desv_ext45_dumb = ('' == $sStyleHidden_arcos_muneca_desv_ext45) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_muneca_desv_ext45_dumb" style="<?php echo $sStyleHidden_arcos_muneca_desv_ext45_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_muneca_desv_int15']))
    {
        $this->nm_new_label['arcos_muneca_desv_int15'] = " Muñeeca Desviación Interna 15°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_muneca_desv_int15 = $this->arcos_muneca_desv_int15;
   $sStyleHidden_arcos_muneca_desv_int15 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_muneca_desv_int15']) && $this->nmgp_cmp_hidden['arcos_muneca_desv_int15'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_muneca_desv_int15']);
       $sStyleHidden_arcos_muneca_desv_int15 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_muneca_desv_int15 = 'display: none;';
   $sStyleReadInp_arcos_muneca_desv_int15 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_muneca_desv_int15']) && $this->nmgp_cmp_readonly['arcos_muneca_desv_int15'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_muneca_desv_int15']);
       $sStyleReadLab_arcos_muneca_desv_int15 = '';
       $sStyleReadInp_arcos_muneca_desv_int15 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_muneca_desv_int15']) && $this->nmgp_cmp_hidden['arcos_muneca_desv_int15'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_muneca_desv_int15" value="<?php echo $this->form_encode_input($arcos_muneca_desv_int15) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_muneca_desv_int15_line" id="hidden_field_data_arcos_muneca_desv_int15" style="<?php echo $sStyleHidden_arcos_muneca_desv_int15; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_muneca_desv_int15_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_muneca_desv_int15_label" style=""><span id="id_label_arcos_muneca_desv_int15"><?php echo $this->nm_new_label['arcos_muneca_desv_int15']; ?></span></span><br>
<?php
$arcos_muneca_desv_int15_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_muneca_desv_int15));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_muneca_desv_int15"]) &&  $this->nmgp_cmp_readonly["arcos_muneca_desv_int15"] == "on") { 

 ?>
<input type="hidden" name="arcos_muneca_desv_int15" value="<?php echo $this->form_encode_input($arcos_muneca_desv_int15) . "\">" . $arcos_muneca_desv_int15_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_muneca_desv_int15" class="sc-ui-readonly-arcos_muneca_desv_int15 css_arcos_muneca_desv_int15_line" style="<?php echo $sStyleReadLab_arcos_muneca_desv_int15; ?>"><?php echo $this->form_format_readonly("arcos_muneca_desv_int15", $this->form_encode_input($arcos_muneca_desv_int15_val)); ?></span><span id="id_read_off_arcos_muneca_desv_int15" class="css_read_off_arcos_muneca_desv_int15<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_muneca_desv_int15; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_muneca_desv_int15_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_muneca_desv_int15" id="id_sc_field_arcos_muneca_desv_int15" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_muneca_desv_int15; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_muneca_desv_int15_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_muneca_desv_int15_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['arcos_muneca_flex_dors_80']))
    {
        $this->nm_new_label['arcos_muneca_flex_dors_80'] = " Muñeca Flexión Dorsal 80°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_muneca_flex_dors_80 = $this->arcos_muneca_flex_dors_80;
   $sStyleHidden_arcos_muneca_flex_dors_80 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_muneca_flex_dors_80']) && $this->nmgp_cmp_hidden['arcos_muneca_flex_dors_80'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_muneca_flex_dors_80']);
       $sStyleHidden_arcos_muneca_flex_dors_80 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_muneca_flex_dors_80 = 'display: none;';
   $sStyleReadInp_arcos_muneca_flex_dors_80 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_muneca_flex_dors_80']) && $this->nmgp_cmp_readonly['arcos_muneca_flex_dors_80'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_muneca_flex_dors_80']);
       $sStyleReadLab_arcos_muneca_flex_dors_80 = '';
       $sStyleReadInp_arcos_muneca_flex_dors_80 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_muneca_flex_dors_80']) && $this->nmgp_cmp_hidden['arcos_muneca_flex_dors_80'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_muneca_flex_dors_80" value="<?php echo $this->form_encode_input($arcos_muneca_flex_dors_80) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_muneca_flex_dors_80_line" id="hidden_field_data_arcos_muneca_flex_dors_80" style="<?php echo $sStyleHidden_arcos_muneca_flex_dors_80; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_muneca_flex_dors_80_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_muneca_flex_dors_80_label" style=""><span id="id_label_arcos_muneca_flex_dors_80"><?php echo $this->nm_new_label['arcos_muneca_flex_dors_80']; ?></span></span><br>
<?php
$arcos_muneca_flex_dors_80_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_muneca_flex_dors_80));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_muneca_flex_dors_80"]) &&  $this->nmgp_cmp_readonly["arcos_muneca_flex_dors_80"] == "on") { 

 ?>
<input type="hidden" name="arcos_muneca_flex_dors_80" value="<?php echo $this->form_encode_input($arcos_muneca_flex_dors_80) . "\">" . $arcos_muneca_flex_dors_80_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_muneca_flex_dors_80" class="sc-ui-readonly-arcos_muneca_flex_dors_80 css_arcos_muneca_flex_dors_80_line" style="<?php echo $sStyleReadLab_arcos_muneca_flex_dors_80; ?>"><?php echo $this->form_format_readonly("arcos_muneca_flex_dors_80", $this->form_encode_input($arcos_muneca_flex_dors_80_val)); ?></span><span id="id_read_off_arcos_muneca_flex_dors_80" class="css_read_off_arcos_muneca_flex_dors_80<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_muneca_flex_dors_80; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_muneca_flex_dors_80_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_muneca_flex_dors_80" id="id_sc_field_arcos_muneca_flex_dors_80" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_muneca_flex_dors_80; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_muneca_flex_dors_80_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_muneca_flex_dors_80_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_arcos_muneca_desv_int15_dumb = ('' == $sStyleHidden_arcos_muneca_desv_int15) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_muneca_desv_int15_dumb" style="<?php echo $sStyleHidden_arcos_muneca_desv_int15_dumb; ?>"></TD>
<?php $sStyleHidden_arcos_muneca_flex_dors_80_dumb = ('' == $sStyleHidden_arcos_muneca_flex_dors_80) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_muneca_flex_dors_80_dumb" style="<?php echo $sStyleHidden_arcos_muneca_flex_dors_80_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['arcos_muneca_flex_pal_85']))
    {
        $this->nm_new_label['arcos_muneca_flex_pal_85'] = "Muñeca Flexión Palmar 85°";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arcos_muneca_flex_pal_85 = $this->arcos_muneca_flex_pal_85;
   $sStyleHidden_arcos_muneca_flex_pal_85 = '';
   if (isset($this->nmgp_cmp_hidden['arcos_muneca_flex_pal_85']) && $this->nmgp_cmp_hidden['arcos_muneca_flex_pal_85'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arcos_muneca_flex_pal_85']);
       $sStyleHidden_arcos_muneca_flex_pal_85 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arcos_muneca_flex_pal_85 = 'display: none;';
   $sStyleReadInp_arcos_muneca_flex_pal_85 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arcos_muneca_flex_pal_85']) && $this->nmgp_cmp_readonly['arcos_muneca_flex_pal_85'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arcos_muneca_flex_pal_85']);
       $sStyleReadLab_arcos_muneca_flex_pal_85 = '';
       $sStyleReadInp_arcos_muneca_flex_pal_85 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arcos_muneca_flex_pal_85']) && $this->nmgp_cmp_hidden['arcos_muneca_flex_pal_85'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="arcos_muneca_flex_pal_85" value="<?php echo $this->form_encode_input($arcos_muneca_flex_pal_85) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arcos_muneca_flex_pal_85_line" id="hidden_field_data_arcos_muneca_flex_pal_85" style="<?php echo $sStyleHidden_arcos_muneca_flex_pal_85; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arcos_muneca_flex_pal_85_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arcos_muneca_flex_pal_85_label" style=""><span id="id_label_arcos_muneca_flex_pal_85"><?php echo $this->nm_new_label['arcos_muneca_flex_pal_85']; ?></span></span><br>
<?php
$arcos_muneca_flex_pal_85_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($arcos_muneca_flex_pal_85));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arcos_muneca_flex_pal_85"]) &&  $this->nmgp_cmp_readonly["arcos_muneca_flex_pal_85"] == "on") { 

 ?>
<input type="hidden" name="arcos_muneca_flex_pal_85" value="<?php echo $this->form_encode_input($arcos_muneca_flex_pal_85) . "\">" . $arcos_muneca_flex_pal_85_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_arcos_muneca_flex_pal_85" class="sc-ui-readonly-arcos_muneca_flex_pal_85 css_arcos_muneca_flex_pal_85_line" style="<?php echo $sStyleReadLab_arcos_muneca_flex_pal_85; ?>"><?php echo $this->form_format_readonly("arcos_muneca_flex_pal_85", $this->form_encode_input($arcos_muneca_flex_pal_85_val)); ?></span><span id="id_read_off_arcos_muneca_flex_pal_85" class="css_read_off_arcos_muneca_flex_pal_85<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_arcos_muneca_flex_pal_85; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_arcos_muneca_flex_pal_85_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="arcos_muneca_flex_pal_85" id="id_sc_field_arcos_muneca_flex_pal_85" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $arcos_muneca_flex_pal_85; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arcos_muneca_flex_pal_85_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arcos_muneca_flex_pal_85_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_arcos_muneca_flex_pal_85_dumb = ('' == $sStyleHidden_arcos_muneca_flex_pal_85) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_arcos_muneca_flex_pal_85_dumb" style="<?php echo $sStyleHidden_arcos_muneca_flex_pal_85_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_20"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_20"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_20" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">MIEMBROS SUPERIORES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_finkel_d']))
    {
        $this->nm_new_label['miemsup_finkel_d'] = "Finkelstein derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_finkel_d = $this->miemsup_finkel_d;
   $sStyleHidden_miemsup_finkel_d = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_finkel_d']) && $this->nmgp_cmp_hidden['miemsup_finkel_d'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_finkel_d']);
       $sStyleHidden_miemsup_finkel_d = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_finkel_d = 'display: none;';
   $sStyleReadInp_miemsup_finkel_d = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_finkel_d']) && $this->nmgp_cmp_readonly['miemsup_finkel_d'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_finkel_d']);
       $sStyleReadLab_miemsup_finkel_d = '';
       $sStyleReadInp_miemsup_finkel_d = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_finkel_d']) && $this->nmgp_cmp_hidden['miemsup_finkel_d'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_finkel_d" value="<?php echo $this->form_encode_input($miemsup_finkel_d) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_finkel_d_line" id="hidden_field_data_miemsup_finkel_d" style="<?php echo $sStyleHidden_miemsup_finkel_d; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_finkel_d_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_finkel_d_label" style=""><span id="id_label_miemsup_finkel_d"><?php echo $this->nm_new_label['miemsup_finkel_d']; ?></span></span><br>
<?php
$miemsup_finkel_d_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_finkel_d));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_finkel_d"]) &&  $this->nmgp_cmp_readonly["miemsup_finkel_d"] == "on") { 

 ?>
<input type="hidden" name="miemsup_finkel_d" value="<?php echo $this->form_encode_input($miemsup_finkel_d) . "\">" . $miemsup_finkel_d_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_finkel_d" class="sc-ui-readonly-miemsup_finkel_d css_miemsup_finkel_d_line" style="<?php echo $sStyleReadLab_miemsup_finkel_d; ?>"><?php echo $this->form_format_readonly("miemsup_finkel_d", $this->form_encode_input($miemsup_finkel_d_val)); ?></span><span id="id_read_off_miemsup_finkel_d" class="css_read_off_miemsup_finkel_d<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_finkel_d; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_finkel_d_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_finkel_d" id="id_sc_field_miemsup_finkel_d" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_finkel_d; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_finkel_d_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_finkel_d_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_finkel_i']))
    {
        $this->nm_new_label['miemsup_finkel_i'] = "Finkelstein izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_finkel_i = $this->miemsup_finkel_i;
   $sStyleHidden_miemsup_finkel_i = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_finkel_i']) && $this->nmgp_cmp_hidden['miemsup_finkel_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_finkel_i']);
       $sStyleHidden_miemsup_finkel_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_finkel_i = 'display: none;';
   $sStyleReadInp_miemsup_finkel_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_finkel_i']) && $this->nmgp_cmp_readonly['miemsup_finkel_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_finkel_i']);
       $sStyleReadLab_miemsup_finkel_i = '';
       $sStyleReadInp_miemsup_finkel_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_finkel_i']) && $this->nmgp_cmp_hidden['miemsup_finkel_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_finkel_i" value="<?php echo $this->form_encode_input($miemsup_finkel_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_finkel_i_line" id="hidden_field_data_miemsup_finkel_i" style="<?php echo $sStyleHidden_miemsup_finkel_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_finkel_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_finkel_i_label" style=""><span id="id_label_miemsup_finkel_i"><?php echo $this->nm_new_label['miemsup_finkel_i']; ?></span></span><br>
<?php
$miemsup_finkel_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_finkel_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_finkel_i"]) &&  $this->nmgp_cmp_readonly["miemsup_finkel_i"] == "on") { 

 ?>
<input type="hidden" name="miemsup_finkel_i" value="<?php echo $this->form_encode_input($miemsup_finkel_i) . "\">" . $miemsup_finkel_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_finkel_i" class="sc-ui-readonly-miemsup_finkel_i css_miemsup_finkel_i_line" style="<?php echo $sStyleReadLab_miemsup_finkel_i; ?>"><?php echo $this->form_format_readonly("miemsup_finkel_i", $this->form_encode_input($miemsup_finkel_i_val)); ?></span><span id="id_read_off_miemsup_finkel_i" class="css_read_off_miemsup_finkel_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_finkel_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_finkel_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_finkel_i" id="id_sc_field_miemsup_finkel_i" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_finkel_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_finkel_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_finkel_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_miemsup_finkel_d_dumb = ('' == $sStyleHidden_miemsup_finkel_d) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_finkel_d_dumb" style="<?php echo $sStyleHidden_miemsup_finkel_d_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_finkel_i_dumb = ('' == $sStyleHidden_miemsup_finkel_i) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_finkel_i_dumb" style="<?php echo $sStyleHidden_miemsup_finkel_i_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_tinel_d']))
    {
        $this->nm_new_label['miemsup_tinel_d'] = "Tinel derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_tinel_d = $this->miemsup_tinel_d;
   $sStyleHidden_miemsup_tinel_d = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_tinel_d']) && $this->nmgp_cmp_hidden['miemsup_tinel_d'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_tinel_d']);
       $sStyleHidden_miemsup_tinel_d = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_tinel_d = 'display: none;';
   $sStyleReadInp_miemsup_tinel_d = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_tinel_d']) && $this->nmgp_cmp_readonly['miemsup_tinel_d'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_tinel_d']);
       $sStyleReadLab_miemsup_tinel_d = '';
       $sStyleReadInp_miemsup_tinel_d = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_tinel_d']) && $this->nmgp_cmp_hidden['miemsup_tinel_d'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_tinel_d" value="<?php echo $this->form_encode_input($miemsup_tinel_d) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_tinel_d_line" id="hidden_field_data_miemsup_tinel_d" style="<?php echo $sStyleHidden_miemsup_tinel_d; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_tinel_d_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_tinel_d_label" style=""><span id="id_label_miemsup_tinel_d"><?php echo $this->nm_new_label['miemsup_tinel_d']; ?></span></span><br>
<?php
$miemsup_tinel_d_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_tinel_d));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_tinel_d"]) &&  $this->nmgp_cmp_readonly["miemsup_tinel_d"] == "on") { 

 ?>
<input type="hidden" name="miemsup_tinel_d" value="<?php echo $this->form_encode_input($miemsup_tinel_d) . "\">" . $miemsup_tinel_d_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_tinel_d" class="sc-ui-readonly-miemsup_tinel_d css_miemsup_tinel_d_line" style="<?php echo $sStyleReadLab_miemsup_tinel_d; ?>"><?php echo $this->form_format_readonly("miemsup_tinel_d", $this->form_encode_input($miemsup_tinel_d_val)); ?></span><span id="id_read_off_miemsup_tinel_d" class="css_read_off_miemsup_tinel_d<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_tinel_d; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_tinel_d_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_tinel_d" id="id_sc_field_miemsup_tinel_d" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_tinel_d; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_tinel_d_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_tinel_d_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup__tinel_i']))
    {
        $this->nm_new_label['miemsup__tinel_i'] = "Tinel izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup__tinel_i = $this->miemsup__tinel_i;
   $sStyleHidden_miemsup__tinel_i = '';
   if (isset($this->nmgp_cmp_hidden['miemsup__tinel_i']) && $this->nmgp_cmp_hidden['miemsup__tinel_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup__tinel_i']);
       $sStyleHidden_miemsup__tinel_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup__tinel_i = 'display: none;';
   $sStyleReadInp_miemsup__tinel_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup__tinel_i']) && $this->nmgp_cmp_readonly['miemsup__tinel_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup__tinel_i']);
       $sStyleReadLab_miemsup__tinel_i = '';
       $sStyleReadInp_miemsup__tinel_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup__tinel_i']) && $this->nmgp_cmp_hidden['miemsup__tinel_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup__tinel_i" value="<?php echo $this->form_encode_input($miemsup__tinel_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup__tinel_i_line" id="hidden_field_data_miemsup__tinel_i" style="<?php echo $sStyleHidden_miemsup__tinel_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup__tinel_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup__tinel_i_label" style=""><span id="id_label_miemsup__tinel_i"><?php echo $this->nm_new_label['miemsup__tinel_i']; ?></span></span><br>
<?php
$miemsup__tinel_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup__tinel_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup__tinel_i"]) &&  $this->nmgp_cmp_readonly["miemsup__tinel_i"] == "on") { 

 ?>
<input type="hidden" name="miemsup__tinel_i" value="<?php echo $this->form_encode_input($miemsup__tinel_i) . "\">" . $miemsup__tinel_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup__tinel_i" class="sc-ui-readonly-miemsup__tinel_i css_miemsup__tinel_i_line" style="<?php echo $sStyleReadLab_miemsup__tinel_i; ?>"><?php echo $this->form_format_readonly("miemsup__tinel_i", $this->form_encode_input($miemsup__tinel_i_val)); ?></span><span id="id_read_off_miemsup__tinel_i" class="css_read_off_miemsup__tinel_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup__tinel_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup__tinel_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup__tinel_i" id="id_sc_field_miemsup__tinel_i" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup__tinel_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup__tinel_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup__tinel_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_miemsup_tinel_d_dumb = ('' == $sStyleHidden_miemsup_tinel_d) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_tinel_d_dumb" style="<?php echo $sStyleHidden_miemsup_tinel_d_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup__tinel_i_dumb = ('' == $sStyleHidden_miemsup__tinel_i) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup__tinel_i_dumb" style="<?php echo $sStyleHidden_miemsup__tinel_i_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_phalen_d']))
    {
        $this->nm_new_label['miemsup_phalen_d'] = "Phalen derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_phalen_d = $this->miemsup_phalen_d;
   $sStyleHidden_miemsup_phalen_d = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_phalen_d']) && $this->nmgp_cmp_hidden['miemsup_phalen_d'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_phalen_d']);
       $sStyleHidden_miemsup_phalen_d = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_phalen_d = 'display: none;';
   $sStyleReadInp_miemsup_phalen_d = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_phalen_d']) && $this->nmgp_cmp_readonly['miemsup_phalen_d'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_phalen_d']);
       $sStyleReadLab_miemsup_phalen_d = '';
       $sStyleReadInp_miemsup_phalen_d = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_phalen_d']) && $this->nmgp_cmp_hidden['miemsup_phalen_d'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_phalen_d" value="<?php echo $this->form_encode_input($miemsup_phalen_d) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_phalen_d_line" id="hidden_field_data_miemsup_phalen_d" style="<?php echo $sStyleHidden_miemsup_phalen_d; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_phalen_d_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_phalen_d_label" style=""><span id="id_label_miemsup_phalen_d"><?php echo $this->nm_new_label['miemsup_phalen_d']; ?></span></span><br>
<?php
$miemsup_phalen_d_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_phalen_d));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_phalen_d"]) &&  $this->nmgp_cmp_readonly["miemsup_phalen_d"] == "on") { 

 ?>
<input type="hidden" name="miemsup_phalen_d" value="<?php echo $this->form_encode_input($miemsup_phalen_d) . "\">" . $miemsup_phalen_d_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_phalen_d" class="sc-ui-readonly-miemsup_phalen_d css_miemsup_phalen_d_line" style="<?php echo $sStyleReadLab_miemsup_phalen_d; ?>"><?php echo $this->form_format_readonly("miemsup_phalen_d", $this->form_encode_input($miemsup_phalen_d_val)); ?></span><span id="id_read_off_miemsup_phalen_d" class="css_read_off_miemsup_phalen_d<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_phalen_d; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_phalen_d_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_phalen_d" id="id_sc_field_miemsup_phalen_d" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_phalen_d; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_phalen_d_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_phalen_d_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_phalen_i']))
    {
        $this->nm_new_label['miemsup_phalen_i'] = "Phalen izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_phalen_i = $this->miemsup_phalen_i;
   $sStyleHidden_miemsup_phalen_i = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_phalen_i']) && $this->nmgp_cmp_hidden['miemsup_phalen_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_phalen_i']);
       $sStyleHidden_miemsup_phalen_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_phalen_i = 'display: none;';
   $sStyleReadInp_miemsup_phalen_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_phalen_i']) && $this->nmgp_cmp_readonly['miemsup_phalen_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_phalen_i']);
       $sStyleReadLab_miemsup_phalen_i = '';
       $sStyleReadInp_miemsup_phalen_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_phalen_i']) && $this->nmgp_cmp_hidden['miemsup_phalen_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_phalen_i" value="<?php echo $this->form_encode_input($miemsup_phalen_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_phalen_i_line" id="hidden_field_data_miemsup_phalen_i" style="<?php echo $sStyleHidden_miemsup_phalen_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_phalen_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_phalen_i_label" style=""><span id="id_label_miemsup_phalen_i"><?php echo $this->nm_new_label['miemsup_phalen_i']; ?></span></span><br>
<?php
$miemsup_phalen_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_phalen_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_phalen_i"]) &&  $this->nmgp_cmp_readonly["miemsup_phalen_i"] == "on") { 

 ?>
<input type="hidden" name="miemsup_phalen_i" value="<?php echo $this->form_encode_input($miemsup_phalen_i) . "\">" . $miemsup_phalen_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_phalen_i" class="sc-ui-readonly-miemsup_phalen_i css_miemsup_phalen_i_line" style="<?php echo $sStyleReadLab_miemsup_phalen_i; ?>"><?php echo $this->form_format_readonly("miemsup_phalen_i", $this->form_encode_input($miemsup_phalen_i_val)); ?></span><span id="id_read_off_miemsup_phalen_i" class="css_read_off_miemsup_phalen_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_phalen_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_phalen_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_phalen_i" id="id_sc_field_miemsup_phalen_i" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_phalen_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_phalen_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_phalen_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_miemsup_phalen_d_dumb = ('' == $sStyleHidden_miemsup_phalen_d) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_phalen_d_dumb" style="<?php echo $sStyleHidden_miemsup_phalen_d_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_phalen_i_dumb = ('' == $sStyleHidden_miemsup_phalen_i) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_phalen_i_dumb" style="<?php echo $sStyleHidden_miemsup_phalen_i_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_pinz_der']))
    {
        $this->nm_new_label['miemsup_pinz_der'] = "Pinzamiento subacromial derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_pinz_der = $this->miemsup_pinz_der;
   $sStyleHidden_miemsup_pinz_der = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_pinz_der']) && $this->nmgp_cmp_hidden['miemsup_pinz_der'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_pinz_der']);
       $sStyleHidden_miemsup_pinz_der = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_pinz_der = 'display: none;';
   $sStyleReadInp_miemsup_pinz_der = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_pinz_der']) && $this->nmgp_cmp_readonly['miemsup_pinz_der'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_pinz_der']);
       $sStyleReadLab_miemsup_pinz_der = '';
       $sStyleReadInp_miemsup_pinz_der = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_pinz_der']) && $this->nmgp_cmp_hidden['miemsup_pinz_der'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_pinz_der" value="<?php echo $this->form_encode_input($miemsup_pinz_der) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_pinz_der_line" id="hidden_field_data_miemsup_pinz_der" style="<?php echo $sStyleHidden_miemsup_pinz_der; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_pinz_der_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_pinz_der_label" style=""><span id="id_label_miemsup_pinz_der"><?php echo $this->nm_new_label['miemsup_pinz_der']; ?></span></span><br>
<?php
$miemsup_pinz_der_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_pinz_der));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_pinz_der"]) &&  $this->nmgp_cmp_readonly["miemsup_pinz_der"] == "on") { 

 ?>
<input type="hidden" name="miemsup_pinz_der" value="<?php echo $this->form_encode_input($miemsup_pinz_der) . "\">" . $miemsup_pinz_der_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_pinz_der" class="sc-ui-readonly-miemsup_pinz_der css_miemsup_pinz_der_line" style="<?php echo $sStyleReadLab_miemsup_pinz_der; ?>"><?php echo $this->form_format_readonly("miemsup_pinz_der", $this->form_encode_input($miemsup_pinz_der_val)); ?></span><span id="id_read_off_miemsup_pinz_der" class="css_read_off_miemsup_pinz_der<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_pinz_der; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_pinz_der_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_pinz_der" id="id_sc_field_miemsup_pinz_der" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_pinz_der; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_pinz_der_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_pinz_der_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_pinz_izq']))
    {
        $this->nm_new_label['miemsup_pinz_izq'] = "Pinzamiento subacromial izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_pinz_izq = $this->miemsup_pinz_izq;
   $sStyleHidden_miemsup_pinz_izq = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_pinz_izq']) && $this->nmgp_cmp_hidden['miemsup_pinz_izq'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_pinz_izq']);
       $sStyleHidden_miemsup_pinz_izq = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_pinz_izq = 'display: none;';
   $sStyleReadInp_miemsup_pinz_izq = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_pinz_izq']) && $this->nmgp_cmp_readonly['miemsup_pinz_izq'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_pinz_izq']);
       $sStyleReadLab_miemsup_pinz_izq = '';
       $sStyleReadInp_miemsup_pinz_izq = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_pinz_izq']) && $this->nmgp_cmp_hidden['miemsup_pinz_izq'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_pinz_izq" value="<?php echo $this->form_encode_input($miemsup_pinz_izq) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_pinz_izq_line" id="hidden_field_data_miemsup_pinz_izq" style="<?php echo $sStyleHidden_miemsup_pinz_izq; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_pinz_izq_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_pinz_izq_label" style=""><span id="id_label_miemsup_pinz_izq"><?php echo $this->nm_new_label['miemsup_pinz_izq']; ?></span></span><br>
<?php
$miemsup_pinz_izq_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_pinz_izq));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_pinz_izq"]) &&  $this->nmgp_cmp_readonly["miemsup_pinz_izq"] == "on") { 

 ?>
<input type="hidden" name="miemsup_pinz_izq" value="<?php echo $this->form_encode_input($miemsup_pinz_izq) . "\">" . $miemsup_pinz_izq_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_pinz_izq" class="sc-ui-readonly-miemsup_pinz_izq css_miemsup_pinz_izq_line" style="<?php echo $sStyleReadLab_miemsup_pinz_izq; ?>"><?php echo $this->form_format_readonly("miemsup_pinz_izq", $this->form_encode_input($miemsup_pinz_izq_val)); ?></span><span id="id_read_off_miemsup_pinz_izq" class="css_read_off_miemsup_pinz_izq<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_pinz_izq; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_pinz_izq_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_pinz_izq" id="id_sc_field_miemsup_pinz_izq" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_pinz_izq; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_pinz_izq_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_pinz_izq_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_miemsup_pinz_der_dumb = ('' == $sStyleHidden_miemsup_pinz_der) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_pinz_der_dumb" style="<?php echo $sStyleHidden_miemsup_pinz_der_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_pinz_izq_dumb = ('' == $sStyleHidden_miemsup_pinz_izq) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_pinz_izq_dumb" style="<?php echo $sStyleHidden_miemsup_pinz_izq_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_epicon_d']))
    {
        $this->nm_new_label['miemsup_epicon_d'] = "Prueba para epicondilitis derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_epicon_d = $this->miemsup_epicon_d;
   $sStyleHidden_miemsup_epicon_d = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_epicon_d']) && $this->nmgp_cmp_hidden['miemsup_epicon_d'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_epicon_d']);
       $sStyleHidden_miemsup_epicon_d = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_epicon_d = 'display: none;';
   $sStyleReadInp_miemsup_epicon_d = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_epicon_d']) && $this->nmgp_cmp_readonly['miemsup_epicon_d'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_epicon_d']);
       $sStyleReadLab_miemsup_epicon_d = '';
       $sStyleReadInp_miemsup_epicon_d = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_epicon_d']) && $this->nmgp_cmp_hidden['miemsup_epicon_d'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_epicon_d" value="<?php echo $this->form_encode_input($miemsup_epicon_d) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_epicon_d_line" id="hidden_field_data_miemsup_epicon_d" style="<?php echo $sStyleHidden_miemsup_epicon_d; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_epicon_d_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_epicon_d_label" style=""><span id="id_label_miemsup_epicon_d"><?php echo $this->nm_new_label['miemsup_epicon_d']; ?></span></span><br>
<?php
$miemsup_epicon_d_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_epicon_d));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_epicon_d"]) &&  $this->nmgp_cmp_readonly["miemsup_epicon_d"] == "on") { 

 ?>
<input type="hidden" name="miemsup_epicon_d" value="<?php echo $this->form_encode_input($miemsup_epicon_d) . "\">" . $miemsup_epicon_d_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_epicon_d" class="sc-ui-readonly-miemsup_epicon_d css_miemsup_epicon_d_line" style="<?php echo $sStyleReadLab_miemsup_epicon_d; ?>"><?php echo $this->form_format_readonly("miemsup_epicon_d", $this->form_encode_input($miemsup_epicon_d_val)); ?></span><span id="id_read_off_miemsup_epicon_d" class="css_read_off_miemsup_epicon_d<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_epicon_d; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_epicon_d_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_epicon_d" id="id_sc_field_miemsup_epicon_d" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_epicon_d; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_epicon_d_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_epicon_d_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_epicon_i']))
    {
        $this->nm_new_label['miemsup_epicon_i'] = "Prueba para epicondilitis izquierda";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_epicon_i = $this->miemsup_epicon_i;
   $sStyleHidden_miemsup_epicon_i = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_epicon_i']) && $this->nmgp_cmp_hidden['miemsup_epicon_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_epicon_i']);
       $sStyleHidden_miemsup_epicon_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_epicon_i = 'display: none;';
   $sStyleReadInp_miemsup_epicon_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_epicon_i']) && $this->nmgp_cmp_readonly['miemsup_epicon_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_epicon_i']);
       $sStyleReadLab_miemsup_epicon_i = '';
       $sStyleReadInp_miemsup_epicon_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_epicon_i']) && $this->nmgp_cmp_hidden['miemsup_epicon_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_epicon_i" value="<?php echo $this->form_encode_input($miemsup_epicon_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_epicon_i_line" id="hidden_field_data_miemsup_epicon_i" style="<?php echo $sStyleHidden_miemsup_epicon_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_epicon_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_epicon_i_label" style=""><span id="id_label_miemsup_epicon_i"><?php echo $this->nm_new_label['miemsup_epicon_i']; ?></span></span><br>
<?php
$miemsup_epicon_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_epicon_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_epicon_i"]) &&  $this->nmgp_cmp_readonly["miemsup_epicon_i"] == "on") { 

 ?>
<input type="hidden" name="miemsup_epicon_i" value="<?php echo $this->form_encode_input($miemsup_epicon_i) . "\">" . $miemsup_epicon_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_epicon_i" class="sc-ui-readonly-miemsup_epicon_i css_miemsup_epicon_i_line" style="<?php echo $sStyleReadLab_miemsup_epicon_i; ?>"><?php echo $this->form_format_readonly("miemsup_epicon_i", $this->form_encode_input($miemsup_epicon_i_val)); ?></span><span id="id_read_off_miemsup_epicon_i" class="css_read_off_miemsup_epicon_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_epicon_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_epicon_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_epicon_i" id="id_sc_field_miemsup_epicon_i" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_epicon_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_epicon_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_epicon_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_miemsup_epicon_d_dumb = ('' == $sStyleHidden_miemsup_epicon_d) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_epicon_d_dumb" style="<?php echo $sStyleHidden_miemsup_epicon_d_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_epicon_i_dumb = ('' == $sStyleHidden_miemsup_epicon_i) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_epicon_i_dumb" style="<?php echo $sStyleHidden_miemsup_epicon_i_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_otro']))
    {
        $this->nm_new_label['miemsup_otro'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_otro = $this->miemsup_otro;
   $sStyleHidden_miemsup_otro = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_otro']) && $this->nmgp_cmp_hidden['miemsup_otro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_otro']);
       $sStyleHidden_miemsup_otro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_otro = 'display: none;';
   $sStyleReadInp_miemsup_otro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_otro']) && $this->nmgp_cmp_readonly['miemsup_otro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_otro']);
       $sStyleReadLab_miemsup_otro = '';
       $sStyleReadInp_miemsup_otro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_otro']) && $this->nmgp_cmp_hidden['miemsup_otro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_otro" value="<?php echo $this->form_encode_input($miemsup_otro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_otro_line" id="hidden_field_data_miemsup_otro" style="<?php echo $sStyleHidden_miemsup_otro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_otro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_otro_label" style=""><span id="id_label_miemsup_otro"><?php echo $this->nm_new_label['miemsup_otro']; ?></span></span><br>
<?php
$miemsup_otro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_otro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_otro"]) &&  $this->nmgp_cmp_readonly["miemsup_otro"] == "on") { 

 ?>
<input type="hidden" name="miemsup_otro" value="<?php echo $this->form_encode_input($miemsup_otro) . "\">" . $miemsup_otro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_otro" class="sc-ui-readonly-miemsup_otro css_miemsup_otro_line" style="<?php echo $sStyleReadLab_miemsup_otro; ?>"><?php echo $this->form_format_readonly("miemsup_otro", $this->form_encode_input($miemsup_otro_val)); ?></span><span id="id_read_off_miemsup_otro" class="css_read_off_miemsup_otro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_otro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_otro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_otro" id="id_sc_field_miemsup_otro" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_otro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_otro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_otro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_miemsup_otro_dumb = ('' == $sStyleHidden_miemsup_otro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_otro_dumb" style="<?php echo $sStyleHidden_miemsup_otro_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_21"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_21"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_21" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">MIEMBROS INFERIORES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['mieminf_lassegue_d']))
    {
        $this->nm_new_label['mieminf_lassegue_d'] = "Lassegue derecho";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $mieminf_lassegue_d = $this->mieminf_lassegue_d;
   $sStyleHidden_mieminf_lassegue_d = '';
   if (isset($this->nmgp_cmp_hidden['mieminf_lassegue_d']) && $this->nmgp_cmp_hidden['mieminf_lassegue_d'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['mieminf_lassegue_d']);
       $sStyleHidden_mieminf_lassegue_d = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_mieminf_lassegue_d = 'display: none;';
   $sStyleReadInp_mieminf_lassegue_d = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['mieminf_lassegue_d']) && $this->nmgp_cmp_readonly['mieminf_lassegue_d'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['mieminf_lassegue_d']);
       $sStyleReadLab_mieminf_lassegue_d = '';
       $sStyleReadInp_mieminf_lassegue_d = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['mieminf_lassegue_d']) && $this->nmgp_cmp_hidden['mieminf_lassegue_d'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="mieminf_lassegue_d" value="<?php echo $this->form_encode_input($mieminf_lassegue_d) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_mieminf_lassegue_d_line" id="hidden_field_data_mieminf_lassegue_d" style="<?php echo $sStyleHidden_mieminf_lassegue_d; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_mieminf_lassegue_d_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_mieminf_lassegue_d_label" style=""><span id="id_label_mieminf_lassegue_d"><?php echo $this->nm_new_label['mieminf_lassegue_d']; ?></span></span><br>
<?php
$mieminf_lassegue_d_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($mieminf_lassegue_d));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["mieminf_lassegue_d"]) &&  $this->nmgp_cmp_readonly["mieminf_lassegue_d"] == "on") { 

 ?>
<input type="hidden" name="mieminf_lassegue_d" value="<?php echo $this->form_encode_input($mieminf_lassegue_d) . "\">" . $mieminf_lassegue_d_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_mieminf_lassegue_d" class="sc-ui-readonly-mieminf_lassegue_d css_mieminf_lassegue_d_line" style="<?php echo $sStyleReadLab_mieminf_lassegue_d; ?>"><?php echo $this->form_format_readonly("mieminf_lassegue_d", $this->form_encode_input($mieminf_lassegue_d_val)); ?></span><span id="id_read_off_mieminf_lassegue_d" class="css_read_off_mieminf_lassegue_d<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_mieminf_lassegue_d; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_mieminf_lassegue_d_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="mieminf_lassegue_d" id="id_sc_field_mieminf_lassegue_d" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $mieminf_lassegue_d; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_mieminf_lassegue_d_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_mieminf_lassegue_d_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_lassegue_i']))
    {
        $this->nm_new_label['miemsup_lassegue_i'] = "Lassegue izquierdo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_lassegue_i = $this->miemsup_lassegue_i;
   $sStyleHidden_miemsup_lassegue_i = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_lassegue_i']) && $this->nmgp_cmp_hidden['miemsup_lassegue_i'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_lassegue_i']);
       $sStyleHidden_miemsup_lassegue_i = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_lassegue_i = 'display: none;';
   $sStyleReadInp_miemsup_lassegue_i = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_lassegue_i']) && $this->nmgp_cmp_readonly['miemsup_lassegue_i'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_lassegue_i']);
       $sStyleReadLab_miemsup_lassegue_i = '';
       $sStyleReadInp_miemsup_lassegue_i = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_lassegue_i']) && $this->nmgp_cmp_hidden['miemsup_lassegue_i'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_lassegue_i" value="<?php echo $this->form_encode_input($miemsup_lassegue_i) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_lassegue_i_line" id="hidden_field_data_miemsup_lassegue_i" style="<?php echo $sStyleHidden_miemsup_lassegue_i; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_lassegue_i_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_lassegue_i_label" style=""><span id="id_label_miemsup_lassegue_i"><?php echo $this->nm_new_label['miemsup_lassegue_i']; ?></span></span><br>
<?php
$miemsup_lassegue_i_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_lassegue_i));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_lassegue_i"]) &&  $this->nmgp_cmp_readonly["miemsup_lassegue_i"] == "on") { 

 ?>
<input type="hidden" name="miemsup_lassegue_i" value="<?php echo $this->form_encode_input($miemsup_lassegue_i) . "\">" . $miemsup_lassegue_i_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_lassegue_i" class="sc-ui-readonly-miemsup_lassegue_i css_miemsup_lassegue_i_line" style="<?php echo $sStyleReadLab_miemsup_lassegue_i; ?>"><?php echo $this->form_format_readonly("miemsup_lassegue_i", $this->form_encode_input($miemsup_lassegue_i_val)); ?></span><span id="id_read_off_miemsup_lassegue_i" class="css_read_off_miemsup_lassegue_i<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_lassegue_i; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_lassegue_i_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_lassegue_i" id="id_sc_field_miemsup_lassegue_i" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_lassegue_i; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_lassegue_i_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_lassegue_i_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_mieminf_lassegue_d_dumb = ('' == $sStyleHidden_mieminf_lassegue_d) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_mieminf_lassegue_d_dumb" style="<?php echo $sStyleHidden_mieminf_lassegue_d_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_lassegue_i_dumb = ('' == $sStyleHidden_miemsup_lassegue_i) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_lassegue_i_dumb" style="<?php echo $sStyleHidden_miemsup_lassegue_i_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['miemsup_pulsos_per']))
    {
        $this->nm_new_label['miemsup_pulsos_per'] = "Pulsos periféricos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_pulsos_per = $this->miemsup_pulsos_per;
   $sStyleHidden_miemsup_pulsos_per = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_pulsos_per']) && $this->nmgp_cmp_hidden['miemsup_pulsos_per'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_pulsos_per']);
       $sStyleHidden_miemsup_pulsos_per = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_pulsos_per = 'display: none;';
   $sStyleReadInp_miemsup_pulsos_per = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_pulsos_per']) && $this->nmgp_cmp_readonly['miemsup_pulsos_per'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_pulsos_per']);
       $sStyleReadLab_miemsup_pulsos_per = '';
       $sStyleReadInp_miemsup_pulsos_per = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_pulsos_per']) && $this->nmgp_cmp_hidden['miemsup_pulsos_per'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_pulsos_per" value="<?php echo $this->form_encode_input($miemsup_pulsos_per) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_pulsos_per_line" id="hidden_field_data_miemsup_pulsos_per" style="<?php echo $sStyleHidden_miemsup_pulsos_per; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_pulsos_per_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_pulsos_per_label" style=""><span id="id_label_miemsup_pulsos_per"><?php echo $this->nm_new_label['miemsup_pulsos_per']; ?></span></span><br>
<?php
$miemsup_pulsos_per_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_pulsos_per));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_pulsos_per"]) &&  $this->nmgp_cmp_readonly["miemsup_pulsos_per"] == "on") { 

 ?>
<input type="hidden" name="miemsup_pulsos_per" value="<?php echo $this->form_encode_input($miemsup_pulsos_per) . "\">" . $miemsup_pulsos_per_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_pulsos_per" class="sc-ui-readonly-miemsup_pulsos_per css_miemsup_pulsos_per_line" style="<?php echo $sStyleReadLab_miemsup_pulsos_per; ?>"><?php echo $this->form_format_readonly("miemsup_pulsos_per", $this->form_encode_input($miemsup_pulsos_per_val)); ?></span><span id="id_read_off_miemsup_pulsos_per" class="css_read_off_miemsup_pulsos_per<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_pulsos_per; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_pulsos_per_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_pulsos_per" id="id_sc_field_miemsup_pulsos_per" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_pulsos_per; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_pulsos_per_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_pulsos_per_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['miemsup_otros']))
    {
        $this->nm_new_label['miemsup_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $miemsup_otros = $this->miemsup_otros;
   $sStyleHidden_miemsup_otros = '';
   if (isset($this->nmgp_cmp_hidden['miemsup_otros']) && $this->nmgp_cmp_hidden['miemsup_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['miemsup_otros']);
       $sStyleHidden_miemsup_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_miemsup_otros = 'display: none;';
   $sStyleReadInp_miemsup_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['miemsup_otros']) && $this->nmgp_cmp_readonly['miemsup_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['miemsup_otros']);
       $sStyleReadLab_miemsup_otros = '';
       $sStyleReadInp_miemsup_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['miemsup_otros']) && $this->nmgp_cmp_hidden['miemsup_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="miemsup_otros" value="<?php echo $this->form_encode_input($miemsup_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_miemsup_otros_line" id="hidden_field_data_miemsup_otros" style="<?php echo $sStyleHidden_miemsup_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_miemsup_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_miemsup_otros_label" style=""><span id="id_label_miemsup_otros"><?php echo $this->nm_new_label['miemsup_otros']; ?></span></span><br>
<?php
$miemsup_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($miemsup_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["miemsup_otros"]) &&  $this->nmgp_cmp_readonly["miemsup_otros"] == "on") { 

 ?>
<input type="hidden" name="miemsup_otros" value="<?php echo $this->form_encode_input($miemsup_otros) . "\">" . $miemsup_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_miemsup_otros" class="sc-ui-readonly-miemsup_otros css_miemsup_otros_line" style="<?php echo $sStyleReadLab_miemsup_otros; ?>"><?php echo $this->form_format_readonly("miemsup_otros", $this->form_encode_input($miemsup_otros_val)); ?></span><span id="id_read_off_miemsup_otros" class="css_read_off_miemsup_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_miemsup_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_miemsup_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="miemsup_otros" id="id_sc_field_miemsup_otros" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $miemsup_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_miemsup_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_miemsup_otros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_miemsup_pulsos_per_dumb = ('' == $sStyleHidden_miemsup_pulsos_per) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_pulsos_per_dumb" style="<?php echo $sStyleHidden_miemsup_pulsos_per_dumb; ?>"></TD>
<?php $sStyleHidden_miemsup_otros_dumb = ('' == $sStyleHidden_miemsup_otros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_miemsup_otros_dumb" style="<?php echo $sStyleHidden_miemsup_otros_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_22"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_22"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_22" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">COLUMNA VERTEBRAL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_cifosis_dorsal']))
    {
        $this->nm_new_label['columna_cifosis_dorsal'] = "Cifósis dorsal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_cifosis_dorsal = $this->columna_cifosis_dorsal;
   $sStyleHidden_columna_cifosis_dorsal = '';
   if (isset($this->nmgp_cmp_hidden['columna_cifosis_dorsal']) && $this->nmgp_cmp_hidden['columna_cifosis_dorsal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_cifosis_dorsal']);
       $sStyleHidden_columna_cifosis_dorsal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_cifosis_dorsal = 'display: none;';
   $sStyleReadInp_columna_cifosis_dorsal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_cifosis_dorsal']) && $this->nmgp_cmp_readonly['columna_cifosis_dorsal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_cifosis_dorsal']);
       $sStyleReadLab_columna_cifosis_dorsal = '';
       $sStyleReadInp_columna_cifosis_dorsal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_cifosis_dorsal']) && $this->nmgp_cmp_hidden['columna_cifosis_dorsal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_cifosis_dorsal" value="<?php echo $this->form_encode_input($columna_cifosis_dorsal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_cifosis_dorsal_line" id="hidden_field_data_columna_cifosis_dorsal" style="<?php echo $sStyleHidden_columna_cifosis_dorsal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_cifosis_dorsal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_cifosis_dorsal_label" style=""><span id="id_label_columna_cifosis_dorsal"><?php echo $this->nm_new_label['columna_cifosis_dorsal']; ?></span></span><br>
<?php
$columna_cifosis_dorsal_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_cifosis_dorsal));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_cifosis_dorsal"]) &&  $this->nmgp_cmp_readonly["columna_cifosis_dorsal"] == "on") { 

 ?>
<input type="hidden" name="columna_cifosis_dorsal" value="<?php echo $this->form_encode_input($columna_cifosis_dorsal) . "\">" . $columna_cifosis_dorsal_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_cifosis_dorsal" class="sc-ui-readonly-columna_cifosis_dorsal css_columna_cifosis_dorsal_line" style="<?php echo $sStyleReadLab_columna_cifosis_dorsal; ?>"><?php echo $this->form_format_readonly("columna_cifosis_dorsal", $this->form_encode_input($columna_cifosis_dorsal_val)); ?></span><span id="id_read_off_columna_cifosis_dorsal" class="css_read_off_columna_cifosis_dorsal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_cifosis_dorsal; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_cifosis_dorsal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_cifosis_dorsal" id="id_sc_field_columna_cifosis_dorsal" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_cifosis_dorsal; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_cifosis_dorsal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_cifosis_dorsal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_espalda_plana']))
    {
        $this->nm_new_label['columna_espalda_plana'] = "Espalda plana";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_espalda_plana = $this->columna_espalda_plana;
   $sStyleHidden_columna_espalda_plana = '';
   if (isset($this->nmgp_cmp_hidden['columna_espalda_plana']) && $this->nmgp_cmp_hidden['columna_espalda_plana'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_espalda_plana']);
       $sStyleHidden_columna_espalda_plana = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_espalda_plana = 'display: none;';
   $sStyleReadInp_columna_espalda_plana = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_espalda_plana']) && $this->nmgp_cmp_readonly['columna_espalda_plana'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_espalda_plana']);
       $sStyleReadLab_columna_espalda_plana = '';
       $sStyleReadInp_columna_espalda_plana = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_espalda_plana']) && $this->nmgp_cmp_hidden['columna_espalda_plana'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_espalda_plana" value="<?php echo $this->form_encode_input($columna_espalda_plana) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_espalda_plana_line" id="hidden_field_data_columna_espalda_plana" style="<?php echo $sStyleHidden_columna_espalda_plana; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_espalda_plana_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_espalda_plana_label" style=""><span id="id_label_columna_espalda_plana"><?php echo $this->nm_new_label['columna_espalda_plana']; ?></span></span><br>
<?php
$columna_espalda_plana_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_espalda_plana));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_espalda_plana"]) &&  $this->nmgp_cmp_readonly["columna_espalda_plana"] == "on") { 

 ?>
<input type="hidden" name="columna_espalda_plana" value="<?php echo $this->form_encode_input($columna_espalda_plana) . "\">" . $columna_espalda_plana_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_espalda_plana" class="sc-ui-readonly-columna_espalda_plana css_columna_espalda_plana_line" style="<?php echo $sStyleReadLab_columna_espalda_plana; ?>"><?php echo $this->form_format_readonly("columna_espalda_plana", $this->form_encode_input($columna_espalda_plana_val)); ?></span><span id="id_read_off_columna_espalda_plana" class="css_read_off_columna_espalda_plana<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_espalda_plana; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_espalda_plana_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_espalda_plana" id="id_sc_field_columna_espalda_plana" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_espalda_plana; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_espalda_plana_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_espalda_plana_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_cifosis_dorsal_dumb = ('' == $sStyleHidden_columna_cifosis_dorsal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_cifosis_dorsal_dumb" style="<?php echo $sStyleHidden_columna_cifosis_dorsal_dumb; ?>"></TD>
<?php $sStyleHidden_columna_espalda_plana_dumb = ('' == $sStyleHidden_columna_espalda_plana) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_espalda_plana_dumb" style="<?php echo $sStyleHidden_columna_espalda_plana_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_lordosis_cervical']))
    {
        $this->nm_new_label['columna_lordosis_cervical'] = "Lordósis cervical";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_lordosis_cervical = $this->columna_lordosis_cervical;
   $sStyleHidden_columna_lordosis_cervical = '';
   if (isset($this->nmgp_cmp_hidden['columna_lordosis_cervical']) && $this->nmgp_cmp_hidden['columna_lordosis_cervical'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_lordosis_cervical']);
       $sStyleHidden_columna_lordosis_cervical = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_lordosis_cervical = 'display: none;';
   $sStyleReadInp_columna_lordosis_cervical = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_lordosis_cervical']) && $this->nmgp_cmp_readonly['columna_lordosis_cervical'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_lordosis_cervical']);
       $sStyleReadLab_columna_lordosis_cervical = '';
       $sStyleReadInp_columna_lordosis_cervical = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_lordosis_cervical']) && $this->nmgp_cmp_hidden['columna_lordosis_cervical'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_lordosis_cervical" value="<?php echo $this->form_encode_input($columna_lordosis_cervical) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_lordosis_cervical_line" id="hidden_field_data_columna_lordosis_cervical" style="<?php echo $sStyleHidden_columna_lordosis_cervical; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_lordosis_cervical_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_lordosis_cervical_label" style=""><span id="id_label_columna_lordosis_cervical"><?php echo $this->nm_new_label['columna_lordosis_cervical']; ?></span></span><br>
<?php
$columna_lordosis_cervical_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_lordosis_cervical));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_lordosis_cervical"]) &&  $this->nmgp_cmp_readonly["columna_lordosis_cervical"] == "on") { 

 ?>
<input type="hidden" name="columna_lordosis_cervical" value="<?php echo $this->form_encode_input($columna_lordosis_cervical) . "\">" . $columna_lordosis_cervical_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_lordosis_cervical" class="sc-ui-readonly-columna_lordosis_cervical css_columna_lordosis_cervical_line" style="<?php echo $sStyleReadLab_columna_lordosis_cervical; ?>"><?php echo $this->form_format_readonly("columna_lordosis_cervical", $this->form_encode_input($columna_lordosis_cervical_val)); ?></span><span id="id_read_off_columna_lordosis_cervical" class="css_read_off_columna_lordosis_cervical<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_lordosis_cervical; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_lordosis_cervical_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_lordosis_cervical" id="id_sc_field_columna_lordosis_cervical" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_lordosis_cervical; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_lordosis_cervical_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_lordosis_cervical_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_lordosis_lumbar']))
    {
        $this->nm_new_label['columna_lordosis_lumbar'] = "Lordósis lumbar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_lordosis_lumbar = $this->columna_lordosis_lumbar;
   $sStyleHidden_columna_lordosis_lumbar = '';
   if (isset($this->nmgp_cmp_hidden['columna_lordosis_lumbar']) && $this->nmgp_cmp_hidden['columna_lordosis_lumbar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_lordosis_lumbar']);
       $sStyleHidden_columna_lordosis_lumbar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_lordosis_lumbar = 'display: none;';
   $sStyleReadInp_columna_lordosis_lumbar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_lordosis_lumbar']) && $this->nmgp_cmp_readonly['columna_lordosis_lumbar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_lordosis_lumbar']);
       $sStyleReadLab_columna_lordosis_lumbar = '';
       $sStyleReadInp_columna_lordosis_lumbar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_lordosis_lumbar']) && $this->nmgp_cmp_hidden['columna_lordosis_lumbar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_lordosis_lumbar" value="<?php echo $this->form_encode_input($columna_lordosis_lumbar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_lordosis_lumbar_line" id="hidden_field_data_columna_lordosis_lumbar" style="<?php echo $sStyleHidden_columna_lordosis_lumbar; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_lordosis_lumbar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_lordosis_lumbar_label" style=""><span id="id_label_columna_lordosis_lumbar"><?php echo $this->nm_new_label['columna_lordosis_lumbar']; ?></span></span><br>
<?php
$columna_lordosis_lumbar_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_lordosis_lumbar));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_lordosis_lumbar"]) &&  $this->nmgp_cmp_readonly["columna_lordosis_lumbar"] == "on") { 

 ?>
<input type="hidden" name="columna_lordosis_lumbar" value="<?php echo $this->form_encode_input($columna_lordosis_lumbar) . "\">" . $columna_lordosis_lumbar_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_lordosis_lumbar" class="sc-ui-readonly-columna_lordosis_lumbar css_columna_lordosis_lumbar_line" style="<?php echo $sStyleReadLab_columna_lordosis_lumbar; ?>"><?php echo $this->form_format_readonly("columna_lordosis_lumbar", $this->form_encode_input($columna_lordosis_lumbar_val)); ?></span><span id="id_read_off_columna_lordosis_lumbar" class="css_read_off_columna_lordosis_lumbar<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_lordosis_lumbar; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_lordosis_lumbar_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_lordosis_lumbar" id="id_sc_field_columna_lordosis_lumbar" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_lordosis_lumbar; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_lordosis_lumbar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_lordosis_lumbar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_lordosis_cervical_dumb = ('' == $sStyleHidden_columna_lordosis_cervical) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_lordosis_cervical_dumb" style="<?php echo $sStyleHidden_columna_lordosis_cervical_dumb; ?>"></TD>
<?php $sStyleHidden_columna_lordosis_lumbar_dumb = ('' == $sStyleHidden_columna_lordosis_lumbar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_lordosis_lumbar_dumb" style="<?php echo $sStyleHidden_columna_lordosis_lumbar_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_rectificacion']))
    {
        $this->nm_new_label['columna_rectificacion'] = "Rectificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_rectificacion = $this->columna_rectificacion;
   $sStyleHidden_columna_rectificacion = '';
   if (isset($this->nmgp_cmp_hidden['columna_rectificacion']) && $this->nmgp_cmp_hidden['columna_rectificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_rectificacion']);
       $sStyleHidden_columna_rectificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_rectificacion = 'display: none;';
   $sStyleReadInp_columna_rectificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_rectificacion']) && $this->nmgp_cmp_readonly['columna_rectificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_rectificacion']);
       $sStyleReadLab_columna_rectificacion = '';
       $sStyleReadInp_columna_rectificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_rectificacion']) && $this->nmgp_cmp_hidden['columna_rectificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_rectificacion" value="<?php echo $this->form_encode_input($columna_rectificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_rectificacion_line" id="hidden_field_data_columna_rectificacion" style="<?php echo $sStyleHidden_columna_rectificacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_rectificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_rectificacion_label" style=""><span id="id_label_columna_rectificacion"><?php echo $this->nm_new_label['columna_rectificacion']; ?></span></span><br>
<?php
$columna_rectificacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_rectificacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_rectificacion"]) &&  $this->nmgp_cmp_readonly["columna_rectificacion"] == "on") { 

 ?>
<input type="hidden" name="columna_rectificacion" value="<?php echo $this->form_encode_input($columna_rectificacion) . "\">" . $columna_rectificacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_rectificacion" class="sc-ui-readonly-columna_rectificacion css_columna_rectificacion_line" style="<?php echo $sStyleReadLab_columna_rectificacion; ?>"><?php echo $this->form_format_readonly("columna_rectificacion", $this->form_encode_input($columna_rectificacion_val)); ?></span><span id="id_read_off_columna_rectificacion" class="css_read_off_columna_rectificacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_rectificacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_rectificacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_rectificacion" id="id_sc_field_columna_rectificacion" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_rectificacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_rectificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_rectificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_rotoescoliosis']))
    {
        $this->nm_new_label['columna_rotoescoliosis'] = "Rotoescoliosis";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_rotoescoliosis = $this->columna_rotoescoliosis;
   $sStyleHidden_columna_rotoescoliosis = '';
   if (isset($this->nmgp_cmp_hidden['columna_rotoescoliosis']) && $this->nmgp_cmp_hidden['columna_rotoescoliosis'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_rotoescoliosis']);
       $sStyleHidden_columna_rotoescoliosis = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_rotoescoliosis = 'display: none;';
   $sStyleReadInp_columna_rotoescoliosis = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_rotoescoliosis']) && $this->nmgp_cmp_readonly['columna_rotoescoliosis'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_rotoescoliosis']);
       $sStyleReadLab_columna_rotoescoliosis = '';
       $sStyleReadInp_columna_rotoescoliosis = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_rotoescoliosis']) && $this->nmgp_cmp_hidden['columna_rotoescoliosis'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_rotoescoliosis" value="<?php echo $this->form_encode_input($columna_rotoescoliosis) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_rotoescoliosis_line" id="hidden_field_data_columna_rotoescoliosis" style="<?php echo $sStyleHidden_columna_rotoescoliosis; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_rotoescoliosis_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_rotoescoliosis_label" style=""><span id="id_label_columna_rotoescoliosis"><?php echo $this->nm_new_label['columna_rotoescoliosis']; ?></span></span><br>
<?php
$columna_rotoescoliosis_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_rotoescoliosis));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_rotoescoliosis"]) &&  $this->nmgp_cmp_readonly["columna_rotoescoliosis"] == "on") { 

 ?>
<input type="hidden" name="columna_rotoescoliosis" value="<?php echo $this->form_encode_input($columna_rotoescoliosis) . "\">" . $columna_rotoescoliosis_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_rotoescoliosis" class="sc-ui-readonly-columna_rotoescoliosis css_columna_rotoescoliosis_line" style="<?php echo $sStyleReadLab_columna_rotoescoliosis; ?>"><?php echo $this->form_format_readonly("columna_rotoescoliosis", $this->form_encode_input($columna_rotoescoliosis_val)); ?></span><span id="id_read_off_columna_rotoescoliosis" class="css_read_off_columna_rotoescoliosis<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_rotoescoliosis; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_rotoescoliosis_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_rotoescoliosis" id="id_sc_field_columna_rotoescoliosis" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_rotoescoliosis; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_rotoescoliosis_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_rotoescoliosis_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_rectificacion_dumb = ('' == $sStyleHidden_columna_rectificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_rectificacion_dumb" style="<?php echo $sStyleHidden_columna_rectificacion_dumb; ?>"></TD>
<?php $sStyleHidden_columna_rotoescoliosis_dumb = ('' == $sStyleHidden_columna_rotoescoliosis) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_rotoescoliosis_dumb" style="<?php echo $sStyleHidden_columna_rotoescoliosis_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_prueba_schrober']))
    {
        $this->nm_new_label['columna_prueba_schrober'] = "Prueba Schrober";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_prueba_schrober = $this->columna_prueba_schrober;
   $sStyleHidden_columna_prueba_schrober = '';
   if (isset($this->nmgp_cmp_hidden['columna_prueba_schrober']) && $this->nmgp_cmp_hidden['columna_prueba_schrober'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_prueba_schrober']);
       $sStyleHidden_columna_prueba_schrober = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_prueba_schrober = 'display: none;';
   $sStyleReadInp_columna_prueba_schrober = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_prueba_schrober']) && $this->nmgp_cmp_readonly['columna_prueba_schrober'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_prueba_schrober']);
       $sStyleReadLab_columna_prueba_schrober = '';
       $sStyleReadInp_columna_prueba_schrober = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_prueba_schrober']) && $this->nmgp_cmp_hidden['columna_prueba_schrober'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_prueba_schrober" value="<?php echo $this->form_encode_input($columna_prueba_schrober) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_prueba_schrober_line" id="hidden_field_data_columna_prueba_schrober" style="<?php echo $sStyleHidden_columna_prueba_schrober; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_prueba_schrober_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_prueba_schrober_label" style=""><span id="id_label_columna_prueba_schrober"><?php echo $this->nm_new_label['columna_prueba_schrober']; ?></span></span><br>
<?php
$columna_prueba_schrober_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_prueba_schrober));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_prueba_schrober"]) &&  $this->nmgp_cmp_readonly["columna_prueba_schrober"] == "on") { 

 ?>
<input type="hidden" name="columna_prueba_schrober" value="<?php echo $this->form_encode_input($columna_prueba_schrober) . "\">" . $columna_prueba_schrober_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_prueba_schrober" class="sc-ui-readonly-columna_prueba_schrober css_columna_prueba_schrober_line" style="<?php echo $sStyleReadLab_columna_prueba_schrober; ?>"><?php echo $this->form_format_readonly("columna_prueba_schrober", $this->form_encode_input($columna_prueba_schrober_val)); ?></span><span id="id_read_off_columna_prueba_schrober" class="css_read_off_columna_prueba_schrober<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_prueba_schrober; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_prueba_schrober_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_prueba_schrober" id="id_sc_field_columna_prueba_schrober" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_prueba_schrober; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_prueba_schrober_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_prueba_schrober_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_alineacion']))
    {
        $this->nm_new_label['columna_alineacion'] = "Alineación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_alineacion = $this->columna_alineacion;
   $sStyleHidden_columna_alineacion = '';
   if (isset($this->nmgp_cmp_hidden['columna_alineacion']) && $this->nmgp_cmp_hidden['columna_alineacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_alineacion']);
       $sStyleHidden_columna_alineacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_alineacion = 'display: none;';
   $sStyleReadInp_columna_alineacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_alineacion']) && $this->nmgp_cmp_readonly['columna_alineacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_alineacion']);
       $sStyleReadLab_columna_alineacion = '';
       $sStyleReadInp_columna_alineacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_alineacion']) && $this->nmgp_cmp_hidden['columna_alineacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_alineacion" value="<?php echo $this->form_encode_input($columna_alineacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_alineacion_line" id="hidden_field_data_columna_alineacion" style="<?php echo $sStyleHidden_columna_alineacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_alineacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_alineacion_label" style=""><span id="id_label_columna_alineacion"><?php echo $this->nm_new_label['columna_alineacion']; ?></span></span><br>
<?php
$columna_alineacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_alineacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_alineacion"]) &&  $this->nmgp_cmp_readonly["columna_alineacion"] == "on") { 

 ?>
<input type="hidden" name="columna_alineacion" value="<?php echo $this->form_encode_input($columna_alineacion) . "\">" . $columna_alineacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_alineacion" class="sc-ui-readonly-columna_alineacion css_columna_alineacion_line" style="<?php echo $sStyleReadLab_columna_alineacion; ?>"><?php echo $this->form_format_readonly("columna_alineacion", $this->form_encode_input($columna_alineacion_val)); ?></span><span id="id_read_off_columna_alineacion" class="css_read_off_columna_alineacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_alineacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_alineacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_alineacion" id="id_sc_field_columna_alineacion" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_alineacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_alineacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_alineacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_prueba_schrober_dumb = ('' == $sStyleHidden_columna_prueba_schrober) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_prueba_schrober_dumb" style="<?php echo $sStyleHidden_columna_prueba_schrober_dumb; ?>"></TD>
<?php $sStyleHidden_columna_alineacion_dumb = ('' == $sStyleHidden_columna_alineacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_alineacion_dumb" style="<?php echo $sStyleHidden_columna_alineacion_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_testwells']))
    {
        $this->nm_new_label['columna_testwells'] = "Test de Wells";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_testwells = $this->columna_testwells;
   $sStyleHidden_columna_testwells = '';
   if (isset($this->nmgp_cmp_hidden['columna_testwells']) && $this->nmgp_cmp_hidden['columna_testwells'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_testwells']);
       $sStyleHidden_columna_testwells = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_testwells = 'display: none;';
   $sStyleReadInp_columna_testwells = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_testwells']) && $this->nmgp_cmp_readonly['columna_testwells'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_testwells']);
       $sStyleReadLab_columna_testwells = '';
       $sStyleReadInp_columna_testwells = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_testwells']) && $this->nmgp_cmp_hidden['columna_testwells'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_testwells" value="<?php echo $this->form_encode_input($columna_testwells) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_testwells_line" id="hidden_field_data_columna_testwells" style="<?php echo $sStyleHidden_columna_testwells; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_testwells_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_testwells_label" style=""><span id="id_label_columna_testwells"><?php echo $this->nm_new_label['columna_testwells']; ?></span></span><br>
<?php
$columna_testwells_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_testwells));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_testwells"]) &&  $this->nmgp_cmp_readonly["columna_testwells"] == "on") { 

 ?>
<input type="hidden" name="columna_testwells" value="<?php echo $this->form_encode_input($columna_testwells) . "\">" . $columna_testwells_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_testwells" class="sc-ui-readonly-columna_testwells css_columna_testwells_line" style="<?php echo $sStyleReadLab_columna_testwells; ?>"><?php echo $this->form_format_readonly("columna_testwells", $this->form_encode_input($columna_testwells_val)); ?></span><span id="id_read_off_columna_testwells" class="css_read_off_columna_testwells<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_testwells; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_testwells_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_testwells" id="id_sc_field_columna_testwells" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_testwells; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_testwells_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_testwells_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_flex_lateral']))
    {
        $this->nm_new_label['columna_flex_lateral'] = "Flexión Lateral";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_flex_lateral = $this->columna_flex_lateral;
   $sStyleHidden_columna_flex_lateral = '';
   if (isset($this->nmgp_cmp_hidden['columna_flex_lateral']) && $this->nmgp_cmp_hidden['columna_flex_lateral'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_flex_lateral']);
       $sStyleHidden_columna_flex_lateral = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_flex_lateral = 'display: none;';
   $sStyleReadInp_columna_flex_lateral = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_flex_lateral']) && $this->nmgp_cmp_readonly['columna_flex_lateral'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_flex_lateral']);
       $sStyleReadLab_columna_flex_lateral = '';
       $sStyleReadInp_columna_flex_lateral = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_flex_lateral']) && $this->nmgp_cmp_hidden['columna_flex_lateral'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_flex_lateral" value="<?php echo $this->form_encode_input($columna_flex_lateral) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_flex_lateral_line" id="hidden_field_data_columna_flex_lateral" style="<?php echo $sStyleHidden_columna_flex_lateral; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_flex_lateral_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_flex_lateral_label" style=""><span id="id_label_columna_flex_lateral"><?php echo $this->nm_new_label['columna_flex_lateral']; ?></span></span><br>
<?php
$columna_flex_lateral_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_flex_lateral));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_flex_lateral"]) &&  $this->nmgp_cmp_readonly["columna_flex_lateral"] == "on") { 

 ?>
<input type="hidden" name="columna_flex_lateral" value="<?php echo $this->form_encode_input($columna_flex_lateral) . "\">" . $columna_flex_lateral_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_flex_lateral" class="sc-ui-readonly-columna_flex_lateral css_columna_flex_lateral_line" style="<?php echo $sStyleReadLab_columna_flex_lateral; ?>"><?php echo $this->form_format_readonly("columna_flex_lateral", $this->form_encode_input($columna_flex_lateral_val)); ?></span><span id="id_read_off_columna_flex_lateral" class="css_read_off_columna_flex_lateral<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_flex_lateral; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_flex_lateral_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_flex_lateral" id="id_sc_field_columna_flex_lateral" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_flex_lateral; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_flex_lateral_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_flex_lateral_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_testwells_dumb = ('' == $sStyleHidden_columna_testwells) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_testwells_dumb" style="<?php echo $sStyleHidden_columna_testwells_dumb; ?>"></TD>
<?php $sStyleHidden_columna_flex_lateral_dumb = ('' == $sStyleHidden_columna_flex_lateral) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_flex_lateral_dumb" style="<?php echo $sStyleHidden_columna_flex_lateral_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_rotacion']))
    {
        $this->nm_new_label['columna_rotacion'] = "Rotación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_rotacion = $this->columna_rotacion;
   $sStyleHidden_columna_rotacion = '';
   if (isset($this->nmgp_cmp_hidden['columna_rotacion']) && $this->nmgp_cmp_hidden['columna_rotacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_rotacion']);
       $sStyleHidden_columna_rotacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_rotacion = 'display: none;';
   $sStyleReadInp_columna_rotacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_rotacion']) && $this->nmgp_cmp_readonly['columna_rotacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_rotacion']);
       $sStyleReadLab_columna_rotacion = '';
       $sStyleReadInp_columna_rotacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_rotacion']) && $this->nmgp_cmp_hidden['columna_rotacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_rotacion" value="<?php echo $this->form_encode_input($columna_rotacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_rotacion_line" id="hidden_field_data_columna_rotacion" style="<?php echo $sStyleHidden_columna_rotacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_rotacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_rotacion_label" style=""><span id="id_label_columna_rotacion"><?php echo $this->nm_new_label['columna_rotacion']; ?></span></span><br>
<?php
$columna_rotacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_rotacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_rotacion"]) &&  $this->nmgp_cmp_readonly["columna_rotacion"] == "on") { 

 ?>
<input type="hidden" name="columna_rotacion" value="<?php echo $this->form_encode_input($columna_rotacion) . "\">" . $columna_rotacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_rotacion" class="sc-ui-readonly-columna_rotacion css_columna_rotacion_line" style="<?php echo $sStyleReadLab_columna_rotacion; ?>"><?php echo $this->form_format_readonly("columna_rotacion", $this->form_encode_input($columna_rotacion_val)); ?></span><span id="id_read_off_columna_rotacion" class="css_read_off_columna_rotacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_rotacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_rotacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_rotacion" id="id_sc_field_columna_rotacion" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_rotacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_rotacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_rotacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_dolor']))
    {
        $this->nm_new_label['columna_dolor'] = "Dolor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_dolor = $this->columna_dolor;
   $sStyleHidden_columna_dolor = '';
   if (isset($this->nmgp_cmp_hidden['columna_dolor']) && $this->nmgp_cmp_hidden['columna_dolor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_dolor']);
       $sStyleHidden_columna_dolor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_dolor = 'display: none;';
   $sStyleReadInp_columna_dolor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_dolor']) && $this->nmgp_cmp_readonly['columna_dolor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_dolor']);
       $sStyleReadLab_columna_dolor = '';
       $sStyleReadInp_columna_dolor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_dolor']) && $this->nmgp_cmp_hidden['columna_dolor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_dolor" value="<?php echo $this->form_encode_input($columna_dolor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_dolor_line" id="hidden_field_data_columna_dolor" style="<?php echo $sStyleHidden_columna_dolor; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_dolor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_dolor_label" style=""><span id="id_label_columna_dolor"><?php echo $this->nm_new_label['columna_dolor']; ?></span></span><br>
<?php
$columna_dolor_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_dolor));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_dolor"]) &&  $this->nmgp_cmp_readonly["columna_dolor"] == "on") { 

 ?>
<input type="hidden" name="columna_dolor" value="<?php echo $this->form_encode_input($columna_dolor) . "\">" . $columna_dolor_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_dolor" class="sc-ui-readonly-columna_dolor css_columna_dolor_line" style="<?php echo $sStyleReadLab_columna_dolor; ?>"><?php echo $this->form_format_readonly("columna_dolor", $this->form_encode_input($columna_dolor_val)); ?></span><span id="id_read_off_columna_dolor" class="css_read_off_columna_dolor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_dolor; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_dolor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_dolor" id="id_sc_field_columna_dolor" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_dolor; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_dolor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_dolor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_columna_rotacion_dumb = ('' == $sStyleHidden_columna_rotacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_rotacion_dumb" style="<?php echo $sStyleHidden_columna_rotacion_dumb; ?>"></TD>
<?php $sStyleHidden_columna_dolor_dumb = ('' == $sStyleHidden_columna_dolor) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_columna_dolor_dumb" style="<?php echo $sStyleHidden_columna_dolor_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['columna_masas']))
    {
        $this->nm_new_label['columna_masas'] = "Masas o espasmos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_masas = $this->columna_masas;
   $sStyleHidden_columna_masas = '';
   if (isset($this->nmgp_cmp_hidden['columna_masas']) && $this->nmgp_cmp_hidden['columna_masas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_masas']);
       $sStyleHidden_columna_masas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_masas = 'display: none;';
   $sStyleReadInp_columna_masas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_masas']) && $this->nmgp_cmp_readonly['columna_masas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_masas']);
       $sStyleReadLab_columna_masas = '';
       $sStyleReadInp_columna_masas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_masas']) && $this->nmgp_cmp_hidden['columna_masas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_masas" value="<?php echo $this->form_encode_input($columna_masas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_masas_line" id="hidden_field_data_columna_masas" style="<?php echo $sStyleHidden_columna_masas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_masas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_masas_label" style=""><span id="id_label_columna_masas"><?php echo $this->nm_new_label['columna_masas']; ?></span></span><br>
<?php
$columna_masas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_masas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_masas"]) &&  $this->nmgp_cmp_readonly["columna_masas"] == "on") { 

 ?>
<input type="hidden" name="columna_masas" value="<?php echo $this->form_encode_input($columna_masas) . "\">" . $columna_masas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_masas" class="sc-ui-readonly-columna_masas css_columna_masas_line" style="<?php echo $sStyleReadLab_columna_masas; ?>"><?php echo $this->form_format_readonly("columna_masas", $this->form_encode_input($columna_masas_val)); ?></span><span id="id_read_off_columna_masas" class="css_read_off_columna_masas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_masas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_masas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_masas" id="id_sc_field_columna_masas" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_masas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_masas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_masas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['columna_otros']))
    {
        $this->nm_new_label['columna_otros'] = "Otros";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $columna_otros = $this->columna_otros;
   $sStyleHidden_columna_otros = '';
   if (isset($this->nmgp_cmp_hidden['columna_otros']) && $this->nmgp_cmp_hidden['columna_otros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['columna_otros']);
       $sStyleHidden_columna_otros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_columna_otros = 'display: none;';
   $sStyleReadInp_columna_otros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['columna_otros']) && $this->nmgp_cmp_readonly['columna_otros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['columna_otros']);
       $sStyleReadLab_columna_otros = '';
       $sStyleReadInp_columna_otros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['columna_otros']) && $this->nmgp_cmp_hidden['columna_otros'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="columna_otros" value="<?php echo $this->form_encode_input($columna_otros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_columna_otros_line" id="hidden_field_data_columna_otros" style="<?php echo $sStyleHidden_columna_otros; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_columna_otros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_columna_otros_label" style=""><span id="id_label_columna_otros"><?php echo $this->nm_new_label['columna_otros']; ?></span></span><br>
<?php
$columna_otros_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($columna_otros));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["columna_otros"]) &&  $this->nmgp_cmp_readonly["columna_otros"] == "on") { 

 ?>
<input type="hidden" name="columna_otros" value="<?php echo $this->form_encode_input($columna_otros) . "\">" . $columna_otros_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_columna_otros" class="sc-ui-readonly-columna_otros css_columna_otros_line" style="<?php echo $sStyleReadLab_columna_otros; ?>"><?php echo $this->form_format_readonly("columna_otros", $this->form_encode_input($columna_otros_val)); ?></span><span id="id_read_off_columna_otros" class="css_read_off_columna_otros<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_columna_otros; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_columna_otros_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="columna_otros" id="id_sc_field_columna_otros" rows="1" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $columna_otros; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_columna_otros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_columna_otros_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-4", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-5", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-6", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-7", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['update'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "balterar", "scBtnFn_sys_format_alt()", "scBtnFn_sys_format_alt()", "sc_b_upd_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-8", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
 $NM_pag_atual = "gs_form_examen_fisico_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "gs_form_examen_fisico_form" . $this->nmgp_ancora;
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("gs_form_examen_fisico");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("gs_form_examen_fisico");
 parent.scAjaxDetailHeight("gs_form_examen_fisico", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("gs_form_examen_fisico", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("gs_form_examen_fisico", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['sc_modal'])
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
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-1").length && $("#sc_b_sai_t.sc-unique-btn-1").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-2").length && $("#sc_b_sai_t.sc-unique-btn-2").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-4").length && $("#sc_b_ini_b.sc-unique-btn-4").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-5").length && $("#sc_b_ret_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-6").length && $("#sc_b_avc_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-7").length && $("#sc_b_fim_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_b.sc-unique-btn-8").length && $("#sc_b_upd_b.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('alterar');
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
<span id="sc-id-mobile-in"><?php echo $this->Ini->Nm_lang['lang_version_mobile']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['buttonStatus'] = $this->nmgp_botoes;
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
