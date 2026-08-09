<div id="form_antecedentes_form2" style='<?php echo ($this->tabCssClass["form_antecedentes_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ALERGIAS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_medicamentos_dumb = ('' == $sStyleHidden_medicamentos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medicamentos_dumb" style="<?php echo $sStyleHidden_medicamentos_dumb; ?>"></TD>
<?php $sStyleHidden_hist_medicamentos_dumb = ('' == $sStyleHidden_hist_medicamentos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_medicamentos_dumb" style="<?php echo $sStyleHidden_hist_medicamentos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alergias']))
    {
        $this->nm_new_label['alergias'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alergias = $this->alergias;
   $sStyleHidden_alergias = '';
   if (isset($this->nmgp_cmp_hidden['alergias']) && $this->nmgp_cmp_hidden['alergias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alergias']);
       $sStyleHidden_alergias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alergias = 'display: none;';
   $sStyleReadInp_alergias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alergias']) && $this->nmgp_cmp_readonly['alergias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alergias']);
       $sStyleReadLab_alergias = '';
       $sStyleReadInp_alergias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alergias']) && $this->nmgp_cmp_hidden['alergias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alergias" value="<?php echo $this->form_encode_input($alergias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_alergias_line" id="hidden_field_data_alergias" style="<?php echo $sStyleHidden_alergias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alergias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_alergias_label" style=""><span id="id_label_alergias"><?php echo $this->nm_new_label['alergias']; ?></span></span><br>
<?php
$alergias_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($alergias));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alergias"]) &&  $this->nmgp_cmp_readonly["alergias"] == "on") { 

 ?>
<input type="hidden" name="alergias" value="<?php echo $this->form_encode_input($alergias) . "\">" . $alergias_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_alergias" class="sc-ui-readonly-alergias css_alergias_line" style="<?php echo $sStyleReadLab_alergias; ?>"><?php echo $this->form_format_readonly("alergias", $this->form_encode_input($alergias_val)); ?></span><span id="id_read_off_alergias" class="css_read_off_alergias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_alergias; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_alergias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="alergias" id="id_sc_field_alergias" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $alergias; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alergias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alergias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_alergias']))
    {
        $this->nm_new_label['hist_alergias'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_alergias = $this->hist_alergias;
   $sStyleHidden_hist_alergias = '';
   if (isset($this->nmgp_cmp_hidden['hist_alergias']) && $this->nmgp_cmp_hidden['hist_alergias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_alergias']);
       $sStyleHidden_hist_alergias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_alergias = 'display: none;';
   $sStyleReadInp_hist_alergias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_alergias']) && $this->nmgp_cmp_readonly['hist_alergias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_alergias']);
       $sStyleReadLab_hist_alergias = '';
       $sStyleReadInp_hist_alergias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_alergias']) && $this->nmgp_cmp_hidden['hist_alergias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_alergias" value="<?php echo $this->form_encode_input($hist_alergias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_alergias_line" id="hidden_field_data_hist_alergias" style="<?php echo $sStyleHidden_hist_alergias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_alergias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_alergias_label" style=""><span id="id_label_hist_alergias"><?php echo $this->nm_new_label['hist_alergias']; ?></span></span><br><input type="hidden" name="hist_alergias" value="<?php echo $this->form_encode_input($hist_alergias); ?>"><span id="id_ajax_label_hist_alergias"><?php echo nl2br($hist_alergias); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_alergias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_alergias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
