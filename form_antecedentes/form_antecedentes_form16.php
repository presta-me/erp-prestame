<div id="form_antecedentes_form16" style='<?php echo ($this->tabCssClass["form_antecedentes_form16"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_19"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_19" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">DIFICULTADES ANESTESICAS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_neuro_dumb = ('' == $sStyleHidden_neuro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_neuro_dumb" style="<?php echo $sStyleHidden_neuro_dumb; ?>"></TD>
<?php $sStyleHidden_hist_neuro_dumb = ('' == $sStyleHidden_hist_neuro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_neuro_dumb" style="<?php echo $sStyleHidden_hist_neuro_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['anestesico']))
    {
        $this->nm_new_label['anestesico'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $anestesico = $this->anestesico;
   $sStyleHidden_anestesico = '';
   if (isset($this->nmgp_cmp_hidden['anestesico']) && $this->nmgp_cmp_hidden['anestesico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['anestesico']);
       $sStyleHidden_anestesico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_anestesico = 'display: none;';
   $sStyleReadInp_anestesico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['anestesico']) && $this->nmgp_cmp_readonly['anestesico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['anestesico']);
       $sStyleReadLab_anestesico = '';
       $sStyleReadInp_anestesico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['anestesico']) && $this->nmgp_cmp_hidden['anestesico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="anestesico" value="<?php echo $this->form_encode_input($anestesico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_anestesico_line" id="hidden_field_data_anestesico" style="<?php echo $sStyleHidden_anestesico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_anestesico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_anestesico_label" style=""><span id="id_label_anestesico"><?php echo $this->nm_new_label['anestesico']; ?></span></span><br>
<?php
$anestesico_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($anestesico));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["anestesico"]) &&  $this->nmgp_cmp_readonly["anestesico"] == "on") { 

 ?>
<input type="hidden" name="anestesico" value="<?php echo $this->form_encode_input($anestesico) . "\">" . $anestesico_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_anestesico" class="sc-ui-readonly-anestesico css_anestesico_line" style="<?php echo $sStyleReadLab_anestesico; ?>"><?php echo $this->form_format_readonly("anestesico", $this->form_encode_input($anestesico_val)); ?></span><span id="id_read_off_anestesico" class="css_read_off_anestesico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_anestesico; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_anestesico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="anestesico" id="id_sc_field_anestesico" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $anestesico; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_anestesico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_anestesico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_anestesico']))
    {
        $this->nm_new_label['hist_anestesico'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_anestesico = $this->hist_anestesico;
   $sStyleHidden_hist_anestesico = '';
   if (isset($this->nmgp_cmp_hidden['hist_anestesico']) && $this->nmgp_cmp_hidden['hist_anestesico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_anestesico']);
       $sStyleHidden_hist_anestesico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_anestesico = 'display: none;';
   $sStyleReadInp_hist_anestesico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_anestesico']) && $this->nmgp_cmp_readonly['hist_anestesico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_anestesico']);
       $sStyleReadLab_hist_anestesico = '';
       $sStyleReadInp_hist_anestesico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_anestesico']) && $this->nmgp_cmp_hidden['hist_anestesico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_anestesico" value="<?php echo $this->form_encode_input($hist_anestesico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_anestesico_line" id="hidden_field_data_hist_anestesico" style="<?php echo $sStyleHidden_hist_anestesico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_anestesico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_anestesico_label" style=""><span id="id_label_hist_anestesico"><?php echo $this->nm_new_label['hist_anestesico']; ?></span></span><br><input type="hidden" name="hist_anestesico" value="<?php echo $this->form_encode_input($hist_anestesico); ?>"><span id="id_ajax_label_hist_anestesico"><?php echo nl2br($hist_anestesico); ?></span>

<?php
$hist_anestesico_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_anestesico));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_anestesico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_anestesico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
