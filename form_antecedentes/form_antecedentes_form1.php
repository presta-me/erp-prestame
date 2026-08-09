<div id="form_antecedentes_form1" style='<?php echo ($this->tabCssClass["form_antecedentes_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">MEDICAMENTOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_medicos_psiquiatricos_dumb = ('' == $sStyleHidden_medicos_psiquiatricos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_medicos_psiquiatricos_dumb" style="<?php echo $sStyleHidden_medicos_psiquiatricos_dumb; ?>"></TD>
<?php $sStyleHidden_hist_enfpsiquiatricas_dumb = ('' == $sStyleHidden_hist_enfpsiquiatricas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_enfpsiquiatricas_dumb" style="<?php echo $sStyleHidden_hist_enfpsiquiatricas_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['medicamentos']))
    {
        $this->nm_new_label['medicamentos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $medicamentos = $this->medicamentos;
   $sStyleHidden_medicamentos = '';
   if (isset($this->nmgp_cmp_hidden['medicamentos']) && $this->nmgp_cmp_hidden['medicamentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['medicamentos']);
       $sStyleHidden_medicamentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_medicamentos = 'display: none;';
   $sStyleReadInp_medicamentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['medicamentos']) && $this->nmgp_cmp_readonly['medicamentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['medicamentos']);
       $sStyleReadLab_medicamentos = '';
       $sStyleReadInp_medicamentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['medicamentos']) && $this->nmgp_cmp_hidden['medicamentos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="medicamentos" value="<?php echo $this->form_encode_input($medicamentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_medicamentos_line" id="hidden_field_data_medicamentos" style="<?php echo $sStyleHidden_medicamentos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_medicamentos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_medicamentos_label" style=""><span id="id_label_medicamentos"><?php echo $this->nm_new_label['medicamentos']; ?></span></span><br>
<?php
$medicamentos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($medicamentos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["medicamentos"]) &&  $this->nmgp_cmp_readonly["medicamentos"] == "on") { 

 ?>
<input type="hidden" name="medicamentos" value="<?php echo $this->form_encode_input($medicamentos) . "\">" . $medicamentos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_medicamentos" class="sc-ui-readonly-medicamentos css_medicamentos_line" style="<?php echo $sStyleReadLab_medicamentos; ?>"><?php echo $this->form_format_readonly("medicamentos", $this->form_encode_input($medicamentos_val)); ?></span><span id="id_read_off_medicamentos" class="css_read_off_medicamentos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_medicamentos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_medicamentos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="medicamentos" id="id_sc_field_medicamentos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $medicamentos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_medicamentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_medicamentos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_medicamentos']))
    {
        $this->nm_new_label['hist_medicamentos'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_medicamentos = $this->hist_medicamentos;
   $sStyleHidden_hist_medicamentos = '';
   if (isset($this->nmgp_cmp_hidden['hist_medicamentos']) && $this->nmgp_cmp_hidden['hist_medicamentos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_medicamentos']);
       $sStyleHidden_hist_medicamentos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_medicamentos = 'display: none;';
   $sStyleReadInp_hist_medicamentos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_medicamentos']) && $this->nmgp_cmp_readonly['hist_medicamentos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_medicamentos']);
       $sStyleReadLab_hist_medicamentos = '';
       $sStyleReadInp_hist_medicamentos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_medicamentos']) && $this->nmgp_cmp_hidden['hist_medicamentos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_medicamentos" value="<?php echo $this->form_encode_input($hist_medicamentos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_medicamentos_line" id="hidden_field_data_hist_medicamentos" style="<?php echo $sStyleHidden_hist_medicamentos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_medicamentos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_medicamentos_label" style=""><span id="id_label_hist_medicamentos"><?php echo $this->nm_new_label['hist_medicamentos']; ?></span></span><br><input type="hidden" name="hist_medicamentos" value="<?php echo $this->form_encode_input($hist_medicamentos); ?>"><span id="id_ajax_label_hist_medicamentos"><?php echo nl2br($hist_medicamentos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_medicamentos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_medicamentos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
