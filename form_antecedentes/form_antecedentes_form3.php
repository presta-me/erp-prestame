<div id="form_antecedentes_form3" style='<?php echo ($this->tabCssClass["form_antecedentes_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">QUIRURGICOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_alergias_dumb = ('' == $sStyleHidden_alergias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_alergias_dumb" style="<?php echo $sStyleHidden_alergias_dumb; ?>"></TD>
<?php $sStyleHidden_hist_alergias_dumb = ('' == $sStyleHidden_hist_alergias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_alergias_dumb" style="<?php echo $sStyleHidden_hist_alergias_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['quirurgicos']))
    {
        $this->nm_new_label['quirurgicos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $quirurgicos = $this->quirurgicos;
   $sStyleHidden_quirurgicos = '';
   if (isset($this->nmgp_cmp_hidden['quirurgicos']) && $this->nmgp_cmp_hidden['quirurgicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['quirurgicos']);
       $sStyleHidden_quirurgicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_quirurgicos = 'display: none;';
   $sStyleReadInp_quirurgicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['quirurgicos']) && $this->nmgp_cmp_readonly['quirurgicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['quirurgicos']);
       $sStyleReadLab_quirurgicos = '';
       $sStyleReadInp_quirurgicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['quirurgicos']) && $this->nmgp_cmp_hidden['quirurgicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="quirurgicos" value="<?php echo $this->form_encode_input($quirurgicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_quirurgicos_line" id="hidden_field_data_quirurgicos" style="<?php echo $sStyleHidden_quirurgicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_quirurgicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_quirurgicos_label" style=""><span id="id_label_quirurgicos"><?php echo $this->nm_new_label['quirurgicos']; ?></span></span><br>
<?php
$quirurgicos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($quirurgicos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["quirurgicos"]) &&  $this->nmgp_cmp_readonly["quirurgicos"] == "on") { 

 ?>
<input type="hidden" name="quirurgicos" value="<?php echo $this->form_encode_input($quirurgicos) . "\">" . $quirurgicos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_quirurgicos" class="sc-ui-readonly-quirurgicos css_quirurgicos_line" style="<?php echo $sStyleReadLab_quirurgicos; ?>"><?php echo $this->form_format_readonly("quirurgicos", $this->form_encode_input($quirurgicos_val)); ?></span><span id="id_read_off_quirurgicos" class="css_read_off_quirurgicos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_quirurgicos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_quirurgicos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="quirurgicos" id="id_sc_field_quirurgicos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $quirurgicos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_quirurgicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_quirurgicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_qirurgicos']))
    {
        $this->nm_new_label['hist_qirurgicos'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_qirurgicos = $this->hist_qirurgicos;
   $sStyleHidden_hist_qirurgicos = '';
   if (isset($this->nmgp_cmp_hidden['hist_qirurgicos']) && $this->nmgp_cmp_hidden['hist_qirurgicos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_qirurgicos']);
       $sStyleHidden_hist_qirurgicos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_qirurgicos = 'display: none;';
   $sStyleReadInp_hist_qirurgicos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_qirurgicos']) && $this->nmgp_cmp_readonly['hist_qirurgicos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_qirurgicos']);
       $sStyleReadLab_hist_qirurgicos = '';
       $sStyleReadInp_hist_qirurgicos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_qirurgicos']) && $this->nmgp_cmp_hidden['hist_qirurgicos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_qirurgicos" value="<?php echo $this->form_encode_input($hist_qirurgicos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_qirurgicos_line" id="hidden_field_data_hist_qirurgicos" style="<?php echo $sStyleHidden_hist_qirurgicos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_qirurgicos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_qirurgicos_label" style=""><span id="id_label_hist_qirurgicos"><?php echo $this->nm_new_label['hist_qirurgicos']; ?></span></span><br><input type="hidden" name="hist_qirurgicos" value="<?php echo $this->form_encode_input($hist_qirurgicos); ?>"><span id="id_ajax_label_hist_qirurgicos"><?php echo nl2br($hist_qirurgicos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_qirurgicos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_qirurgicos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
