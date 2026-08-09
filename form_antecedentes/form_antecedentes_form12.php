<div id="form_antecedentes_form12" style='<?php echo ($this->tabCssClass["form_antecedentes_form12"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_15"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_15" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">CARDIOVASCULAR</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_hematologico_dumb = ('' == $sStyleHidden_hematologico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hematologico_dumb" style="<?php echo $sStyleHidden_hematologico_dumb; ?>"></TD>
<?php $sStyleHidden_hist_hematologico_dumb = ('' == $sStyleHidden_hist_hematologico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_hematologico_dumb" style="<?php echo $sStyleHidden_hist_hematologico_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cardio']))
    {
        $this->nm_new_label['cardio'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cardio = $this->cardio;
   $sStyleHidden_cardio = '';
   if (isset($this->nmgp_cmp_hidden['cardio']) && $this->nmgp_cmp_hidden['cardio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cardio']);
       $sStyleHidden_cardio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cardio = 'display: none;';
   $sStyleReadInp_cardio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cardio']) && $this->nmgp_cmp_readonly['cardio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cardio']);
       $sStyleReadLab_cardio = '';
       $sStyleReadInp_cardio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cardio']) && $this->nmgp_cmp_hidden['cardio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cardio" value="<?php echo $this->form_encode_input($cardio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cardio_line" id="hidden_field_data_cardio" style="<?php echo $sStyleHidden_cardio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cardio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cardio_label" style=""><span id="id_label_cardio"><?php echo $this->nm_new_label['cardio']; ?></span></span><br>
<?php
$cardio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($cardio));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cardio"]) &&  $this->nmgp_cmp_readonly["cardio"] == "on") { 

 ?>
<input type="hidden" name="cardio" value="<?php echo $this->form_encode_input($cardio) . "\">" . $cardio_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_cardio" class="sc-ui-readonly-cardio css_cardio_line" style="<?php echo $sStyleReadLab_cardio; ?>"><?php echo $this->form_format_readonly("cardio", $this->form_encode_input($cardio_val)); ?></span><span id="id_read_off_cardio" class="css_read_off_cardio<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cardio; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_cardio_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="cardio" id="id_sc_field_cardio" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $cardio; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cardio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cardio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_cardio']))
    {
        $this->nm_new_label['hist_cardio'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_cardio = $this->hist_cardio;
   $sStyleHidden_hist_cardio = '';
   if (isset($this->nmgp_cmp_hidden['hist_cardio']) && $this->nmgp_cmp_hidden['hist_cardio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_cardio']);
       $sStyleHidden_hist_cardio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_cardio = 'display: none;';
   $sStyleReadInp_hist_cardio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_cardio']) && $this->nmgp_cmp_readonly['hist_cardio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_cardio']);
       $sStyleReadLab_hist_cardio = '';
       $sStyleReadInp_hist_cardio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_cardio']) && $this->nmgp_cmp_hidden['hist_cardio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_cardio" value="<?php echo $this->form_encode_input($hist_cardio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_cardio_line" id="hidden_field_data_hist_cardio" style="<?php echo $sStyleHidden_hist_cardio; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_cardio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_cardio_label" style=""><span id="id_label_hist_cardio"><?php echo $this->nm_new_label['hist_cardio']; ?></span></span><br><input type="hidden" name="hist_cardio" value="<?php echo $this->form_encode_input($hist_cardio); ?>"><span id="id_ajax_label_hist_cardio"><?php echo nl2br($hist_cardio); ?></span>

<?php
$hist_cardio_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_cardio));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_cardio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_cardio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
