<div id="form_antecedentes_form13" style='<?php echo ($this->tabCssClass["form_antecedentes_form13"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_16"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_16" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">RENAL</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_cardio_dumb = ('' == $sStyleHidden_cardio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cardio_dumb" style="<?php echo $sStyleHidden_cardio_dumb; ?>"></TD>
<?php $sStyleHidden_hist_cardio_dumb = ('' == $sStyleHidden_hist_cardio) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_cardio_dumb" style="<?php echo $sStyleHidden_hist_cardio_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['renal']))
    {
        $this->nm_new_label['renal'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $renal = $this->renal;
   $sStyleHidden_renal = '';
   if (isset($this->nmgp_cmp_hidden['renal']) && $this->nmgp_cmp_hidden['renal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['renal']);
       $sStyleHidden_renal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_renal = 'display: none;';
   $sStyleReadInp_renal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['renal']) && $this->nmgp_cmp_readonly['renal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['renal']);
       $sStyleReadLab_renal = '';
       $sStyleReadInp_renal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['renal']) && $this->nmgp_cmp_hidden['renal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="renal" value="<?php echo $this->form_encode_input($renal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_renal_line" id="hidden_field_data_renal" style="<?php echo $sStyleHidden_renal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_renal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_renal_label" style=""><span id="id_label_renal"><?php echo $this->nm_new_label['renal']; ?></span></span><br>
<?php
$renal_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($renal));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["renal"]) &&  $this->nmgp_cmp_readonly["renal"] == "on") { 

 ?>
<input type="hidden" name="renal" value="<?php echo $this->form_encode_input($renal) . "\">" . $renal_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_renal" class="sc-ui-readonly-renal css_renal_line" style="<?php echo $sStyleReadLab_renal; ?>"><?php echo $this->form_format_readonly("renal", $this->form_encode_input($renal_val)); ?></span><span id="id_read_off_renal" class="css_read_off_renal<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_renal; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_renal_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="renal" id="id_sc_field_renal" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $renal; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_renal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_renal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_renal']))
    {
        $this->nm_new_label['hist_renal'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_renal = $this->hist_renal;
   $sStyleHidden_hist_renal = '';
   if (isset($this->nmgp_cmp_hidden['hist_renal']) && $this->nmgp_cmp_hidden['hist_renal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_renal']);
       $sStyleHidden_hist_renal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_renal = 'display: none;';
   $sStyleReadInp_hist_renal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_renal']) && $this->nmgp_cmp_readonly['hist_renal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_renal']);
       $sStyleReadLab_hist_renal = '';
       $sStyleReadInp_hist_renal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_renal']) && $this->nmgp_cmp_hidden['hist_renal'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_renal" value="<?php echo $this->form_encode_input($hist_renal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_renal_line" id="hidden_field_data_hist_renal" style="<?php echo $sStyleHidden_hist_renal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_renal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_renal_label" style=""><span id="id_label_hist_renal"><?php echo $this->nm_new_label['hist_renal']; ?></span></span><br><input type="hidden" name="hist_renal" value="<?php echo $this->form_encode_input($hist_renal); ?>"><span id="id_ajax_label_hist_renal"><?php echo nl2br($hist_renal); ?></span>

<?php
$hist_renal_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_renal));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_renal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_renal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
