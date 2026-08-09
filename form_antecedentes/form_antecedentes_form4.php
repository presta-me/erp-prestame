<div id="form_antecedentes_form4" style='<?php echo ($this->tabCssClass["form_antecedentes_form4"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">TRAUMATICOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_quirurgicos_dumb = ('' == $sStyleHidden_quirurgicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_quirurgicos_dumb" style="<?php echo $sStyleHidden_quirurgicos_dumb; ?>"></TD>
<?php $sStyleHidden_hist_qirurgicos_dumb = ('' == $sStyleHidden_hist_qirurgicos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_qirurgicos_dumb" style="<?php echo $sStyleHidden_hist_qirurgicos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['traumaticos']))
    {
        $this->nm_new_label['traumaticos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $traumaticos = $this->traumaticos;
   $sStyleHidden_traumaticos = '';
   if (isset($this->nmgp_cmp_hidden['traumaticos']) && $this->nmgp_cmp_hidden['traumaticos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['traumaticos']);
       $sStyleHidden_traumaticos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_traumaticos = 'display: none;';
   $sStyleReadInp_traumaticos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['traumaticos']) && $this->nmgp_cmp_readonly['traumaticos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['traumaticos']);
       $sStyleReadLab_traumaticos = '';
       $sStyleReadInp_traumaticos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['traumaticos']) && $this->nmgp_cmp_hidden['traumaticos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="traumaticos" value="<?php echo $this->form_encode_input($traumaticos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_traumaticos_line" id="hidden_field_data_traumaticos" style="<?php echo $sStyleHidden_traumaticos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_traumaticos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_traumaticos_label" style=""><span id="id_label_traumaticos"><?php echo $this->nm_new_label['traumaticos']; ?></span></span><br>
<?php
$traumaticos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($traumaticos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["traumaticos"]) &&  $this->nmgp_cmp_readonly["traumaticos"] == "on") { 

 ?>
<input type="hidden" name="traumaticos" value="<?php echo $this->form_encode_input($traumaticos) . "\">" . $traumaticos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_traumaticos" class="sc-ui-readonly-traumaticos css_traumaticos_line" style="<?php echo $sStyleReadLab_traumaticos; ?>"><?php echo $this->form_format_readonly("traumaticos", $this->form_encode_input($traumaticos_val)); ?></span><span id="id_read_off_traumaticos" class="css_read_off_traumaticos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_traumaticos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_traumaticos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="traumaticos" id="id_sc_field_traumaticos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $traumaticos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_traumaticos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_traumaticos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_traumaticos']))
    {
        $this->nm_new_label['hist_traumaticos'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_traumaticos = $this->hist_traumaticos;
   $sStyleHidden_hist_traumaticos = '';
   if (isset($this->nmgp_cmp_hidden['hist_traumaticos']) && $this->nmgp_cmp_hidden['hist_traumaticos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_traumaticos']);
       $sStyleHidden_hist_traumaticos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_traumaticos = 'display: none;';
   $sStyleReadInp_hist_traumaticos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_traumaticos']) && $this->nmgp_cmp_readonly['hist_traumaticos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_traumaticos']);
       $sStyleReadLab_hist_traumaticos = '';
       $sStyleReadInp_hist_traumaticos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_traumaticos']) && $this->nmgp_cmp_hidden['hist_traumaticos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_traumaticos" value="<?php echo $this->form_encode_input($hist_traumaticos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_traumaticos_line" id="hidden_field_data_hist_traumaticos" style="<?php echo $sStyleHidden_hist_traumaticos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_traumaticos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_traumaticos_label" style=""><span id="id_label_hist_traumaticos"><?php echo $this->nm_new_label['hist_traumaticos']; ?></span></span><br><input type="hidden" name="hist_traumaticos" value="<?php echo $this->form_encode_input($hist_traumaticos); ?>"><span id="id_ajax_label_hist_traumaticos"><?php echo nl2br($hist_traumaticos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_traumaticos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_traumaticos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
