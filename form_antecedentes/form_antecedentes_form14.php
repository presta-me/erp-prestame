<div id="form_antecedentes_form14" style='<?php echo ($this->tabCssClass["form_antecedentes_form14"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_17"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_17" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">INFECCIONES</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_renal_dumb = ('' == $sStyleHidden_renal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_renal_dumb" style="<?php echo $sStyleHidden_renal_dumb; ?>"></TD>
<?php $sStyleHidden_hist_renal_dumb = ('' == $sStyleHidden_hist_renal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_renal_dumb" style="<?php echo $sStyleHidden_hist_renal_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['infecciones']))
    {
        $this->nm_new_label['infecciones'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $infecciones = $this->infecciones;
   $sStyleHidden_infecciones = '';
   if (isset($this->nmgp_cmp_hidden['infecciones']) && $this->nmgp_cmp_hidden['infecciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['infecciones']);
       $sStyleHidden_infecciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_infecciones = 'display: none;';
   $sStyleReadInp_infecciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['infecciones']) && $this->nmgp_cmp_readonly['infecciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['infecciones']);
       $sStyleReadLab_infecciones = '';
       $sStyleReadInp_infecciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['infecciones']) && $this->nmgp_cmp_hidden['infecciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="infecciones" value="<?php echo $this->form_encode_input($infecciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_infecciones_line" id="hidden_field_data_infecciones" style="<?php echo $sStyleHidden_infecciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_infecciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_infecciones_label" style=""><span id="id_label_infecciones"><?php echo $this->nm_new_label['infecciones']; ?></span></span><br>
<?php
$infecciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($infecciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["infecciones"]) &&  $this->nmgp_cmp_readonly["infecciones"] == "on") { 

 ?>
<input type="hidden" name="infecciones" value="<?php echo $this->form_encode_input($infecciones) . "\">" . $infecciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_infecciones" class="sc-ui-readonly-infecciones css_infecciones_line" style="<?php echo $sStyleReadLab_infecciones; ?>"><?php echo $this->form_format_readonly("infecciones", $this->form_encode_input($infecciones_val)); ?></span><span id="id_read_off_infecciones" class="css_read_off_infecciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_infecciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_infecciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="infecciones" id="id_sc_field_infecciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $infecciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_infecciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_infecciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_infecciones']))
    {
        $this->nm_new_label['hist_infecciones'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_infecciones = $this->hist_infecciones;
   $sStyleHidden_hist_infecciones = '';
   if (isset($this->nmgp_cmp_hidden['hist_infecciones']) && $this->nmgp_cmp_hidden['hist_infecciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_infecciones']);
       $sStyleHidden_hist_infecciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_infecciones = 'display: none;';
   $sStyleReadInp_hist_infecciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_infecciones']) && $this->nmgp_cmp_readonly['hist_infecciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_infecciones']);
       $sStyleReadLab_hist_infecciones = '';
       $sStyleReadInp_hist_infecciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_infecciones']) && $this->nmgp_cmp_hidden['hist_infecciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_infecciones" value="<?php echo $this->form_encode_input($hist_infecciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_infecciones_line" id="hidden_field_data_hist_infecciones" style="<?php echo $sStyleHidden_hist_infecciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_infecciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_infecciones_label" style=""><span id="id_label_hist_infecciones"><?php echo $this->nm_new_label['hist_infecciones']; ?></span></span><br><input type="hidden" name="hist_infecciones" value="<?php echo $this->form_encode_input($hist_infecciones); ?>"><span id="id_ajax_label_hist_infecciones"><?php echo nl2br($hist_infecciones); ?></span>

<?php
$hist_infecciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_infecciones));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_infecciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_infecciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
