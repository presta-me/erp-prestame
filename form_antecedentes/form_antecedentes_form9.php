<div id="form_antecedentes_form9" style='<?php echo ($this->tabCssClass["form_antecedentes_form9"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">GASTRO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_chk_pulmonar_dumb = ('' == $sStyleHidden_chk_pulmonar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_chk_pulmonar_dumb" style="<?php echo $sStyleHidden_chk_pulmonar_dumb; ?>"></TD>
<?php $sStyleHidden_pulmonar_dumb = ('' == $sStyleHidden_pulmonar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pulmonar_dumb" style="<?php echo $sStyleHidden_pulmonar_dumb; ?>"></TD>
<?php $sStyleHidden_hist_pulmonar_dumb = ('' == $sStyleHidden_hist_pulmonar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_pulmonar_dumb" style="<?php echo $sStyleHidden_hist_pulmonar_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['gastro']))
    {
        $this->nm_new_label['gastro'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $gastro = $this->gastro;
   $sStyleHidden_gastro = '';
   if (isset($this->nmgp_cmp_hidden['gastro']) && $this->nmgp_cmp_hidden['gastro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['gastro']);
       $sStyleHidden_gastro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_gastro = 'display: none;';
   $sStyleReadInp_gastro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['gastro']) && $this->nmgp_cmp_readonly['gastro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['gastro']);
       $sStyleReadLab_gastro = '';
       $sStyleReadInp_gastro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['gastro']) && $this->nmgp_cmp_hidden['gastro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="gastro" value="<?php echo $this->form_encode_input($gastro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_gastro_line" id="hidden_field_data_gastro" style="<?php echo $sStyleHidden_gastro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_gastro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_gastro_label" style=""><span id="id_label_gastro"><?php echo $this->nm_new_label['gastro']; ?></span></span><br>
<?php
$gastro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($gastro));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["gastro"]) &&  $this->nmgp_cmp_readonly["gastro"] == "on") { 

 ?>
<input type="hidden" name="gastro" value="<?php echo $this->form_encode_input($gastro) . "\">" . $gastro_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_gastro" class="sc-ui-readonly-gastro css_gastro_line" style="<?php echo $sStyleReadLab_gastro; ?>"><?php echo $this->form_format_readonly("gastro", $this->form_encode_input($gastro_val)); ?></span><span id="id_read_off_gastro" class="css_read_off_gastro<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_gastro; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_gastro_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="gastro" id="id_sc_field_gastro" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $gastro; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_gastro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_gastro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_gastro']))
    {
        $this->nm_new_label['hist_gastro'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_gastro = $this->hist_gastro;
   $sStyleHidden_hist_gastro = '';
   if (isset($this->nmgp_cmp_hidden['hist_gastro']) && $this->nmgp_cmp_hidden['hist_gastro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_gastro']);
       $sStyleHidden_hist_gastro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_gastro = 'display: none;';
   $sStyleReadInp_hist_gastro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_gastro']) && $this->nmgp_cmp_readonly['hist_gastro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_gastro']);
       $sStyleReadLab_hist_gastro = '';
       $sStyleReadInp_hist_gastro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_gastro']) && $this->nmgp_cmp_hidden['hist_gastro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_gastro" value="<?php echo $this->form_encode_input($hist_gastro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_gastro_line" id="hidden_field_data_hist_gastro" style="<?php echo $sStyleHidden_hist_gastro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_gastro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_gastro_label" style=""><span id="id_label_hist_gastro"><?php echo $this->nm_new_label['hist_gastro']; ?></span></span><br><input type="hidden" name="hist_gastro" value="<?php echo $this->form_encode_input($hist_gastro); ?>"><span id="id_ajax_label_hist_gastro"><?php echo nl2br($hist_gastro); ?></span>

<?php
$hist_gastro_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_gastro));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_gastro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_gastro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
