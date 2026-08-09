<div id="form_antecedentes_form15" style='<?php echo ($this->tabCssClass["form_antecedentes_form15"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_18"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_18" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">NEUROLOGICO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_infecciones_dumb = ('' == $sStyleHidden_infecciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_infecciones_dumb" style="<?php echo $sStyleHidden_infecciones_dumb; ?>"></TD>
<?php $sStyleHidden_hist_infecciones_dumb = ('' == $sStyleHidden_hist_infecciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_infecciones_dumb" style="<?php echo $sStyleHidden_hist_infecciones_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['neuro']))
    {
        $this->nm_new_label['neuro'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $neuro = $this->neuro;
   $sStyleHidden_neuro = '';
   if (isset($this->nmgp_cmp_hidden['neuro']) && $this->nmgp_cmp_hidden['neuro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['neuro']);
       $sStyleHidden_neuro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_neuro = 'display: none;';
   $sStyleReadInp_neuro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['neuro']) && $this->nmgp_cmp_readonly['neuro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['neuro']);
       $sStyleReadLab_neuro = '';
       $sStyleReadInp_neuro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['neuro']) && $this->nmgp_cmp_hidden['neuro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="neuro" value="<?php echo $this->form_encode_input($neuro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_neuro_line" id="hidden_field_data_neuro" style="<?php echo $sStyleHidden_neuro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_neuro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_neuro_label" style=""><span id="id_label_neuro"><?php echo $this->nm_new_label['neuro']; ?></span></span><br>
<?php
$neuro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($neuro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["neuro"]) &&  $this->nmgp_cmp_readonly["neuro"] == "on") { 

 ?>
<input type="hidden" name="neuro" value="<?php echo $this->form_encode_input($neuro) . "\">" . $neuro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_neuro" class="sc-ui-readonly-neuro css_neuro_line" style="<?php echo $sStyleReadLab_neuro; ?>"><?php echo $this->form_format_readonly("neuro", $this->form_encode_input($neuro_val)); ?></span><span id="id_read_off_neuro" class="css_read_off_neuro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_neuro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_neuro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="neuro" id="id_sc_field_neuro" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $neuro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_neuro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_neuro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_neuro']))
    {
        $this->nm_new_label['hist_neuro'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_neuro = $this->hist_neuro;
   $sStyleHidden_hist_neuro = '';
   if (isset($this->nmgp_cmp_hidden['hist_neuro']) && $this->nmgp_cmp_hidden['hist_neuro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_neuro']);
       $sStyleHidden_hist_neuro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_neuro = 'display: none;';
   $sStyleReadInp_hist_neuro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_neuro']) && $this->nmgp_cmp_readonly['hist_neuro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_neuro']);
       $sStyleReadLab_hist_neuro = '';
       $sStyleReadInp_hist_neuro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_neuro']) && $this->nmgp_cmp_hidden['hist_neuro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_neuro" value="<?php echo $this->form_encode_input($hist_neuro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_neuro_line" id="hidden_field_data_hist_neuro" style="<?php echo $sStyleHidden_hist_neuro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_neuro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_neuro_label" style=""><span id="id_label_hist_neuro"><?php echo $this->nm_new_label['hist_neuro']; ?></span></span><br><input type="hidden" name="hist_neuro" value="<?php echo $this->form_encode_input($hist_neuro); ?>"><span id="id_ajax_label_hist_neuro"><?php echo nl2br($hist_neuro); ?></span>

<?php
$hist_neuro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_neuro));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_neuro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_neuro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
