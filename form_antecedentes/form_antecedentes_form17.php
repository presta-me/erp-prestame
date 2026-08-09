<div id="form_antecedentes_form17" style='<?php echo ($this->tabCssClass["form_antecedentes_form17"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_20"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_20" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">USO DE DROGAS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_anestesico_dumb = ('' == $sStyleHidden_anestesico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_anestesico_dumb" style="<?php echo $sStyleHidden_anestesico_dumb; ?>"></TD>
<?php $sStyleHidden_hist_anestesico_dumb = ('' == $sStyleHidden_hist_anestesico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_anestesico_dumb" style="<?php echo $sStyleHidden_hist_anestesico_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['drogas']))
    {
        $this->nm_new_label['drogas'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $drogas = $this->drogas;
   $sStyleHidden_drogas = '';
   if (isset($this->nmgp_cmp_hidden['drogas']) && $this->nmgp_cmp_hidden['drogas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['drogas']);
       $sStyleHidden_drogas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_drogas = 'display: none;';
   $sStyleReadInp_drogas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['drogas']) && $this->nmgp_cmp_readonly['drogas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['drogas']);
       $sStyleReadLab_drogas = '';
       $sStyleReadInp_drogas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['drogas']) && $this->nmgp_cmp_hidden['drogas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="drogas" value="<?php echo $this->form_encode_input($drogas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_drogas_line" id="hidden_field_data_drogas" style="<?php echo $sStyleHidden_drogas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_drogas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_drogas_label" style=""><span id="id_label_drogas"><?php echo $this->nm_new_label['drogas']; ?></span></span><br>
<?php
$drogas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($drogas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["drogas"]) &&  $this->nmgp_cmp_readonly["drogas"] == "on") { 

 ?>
<input type="hidden" name="drogas" value="<?php echo $this->form_encode_input($drogas) . "\">" . $drogas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_drogas" class="sc-ui-readonly-drogas css_drogas_line" style="<?php echo $sStyleReadLab_drogas; ?>"><?php echo $this->form_format_readonly("drogas", $this->form_encode_input($drogas_val)); ?></span><span id="id_read_off_drogas" class="css_read_off_drogas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_drogas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_drogas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="drogas" id="id_sc_field_drogas" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $drogas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_drogas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_drogas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_drogas']))
    {
        $this->nm_new_label['hist_drogas'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_drogas = $this->hist_drogas;
   $sStyleHidden_hist_drogas = '';
   if (isset($this->nmgp_cmp_hidden['hist_drogas']) && $this->nmgp_cmp_hidden['hist_drogas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_drogas']);
       $sStyleHidden_hist_drogas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_drogas = 'display: none;';
   $sStyleReadInp_hist_drogas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_drogas']) && $this->nmgp_cmp_readonly['hist_drogas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_drogas']);
       $sStyleReadLab_hist_drogas = '';
       $sStyleReadInp_hist_drogas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_drogas']) && $this->nmgp_cmp_hidden['hist_drogas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_drogas" value="<?php echo $this->form_encode_input($hist_drogas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_drogas_line" id="hidden_field_data_hist_drogas" style="<?php echo $sStyleHidden_hist_drogas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_drogas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_drogas_label" style=""><span id="id_label_hist_drogas"><?php echo $this->nm_new_label['hist_drogas']; ?></span></span><br><input type="hidden" name="hist_drogas" value="<?php echo $this->form_encode_input($hist_drogas); ?>"><span id="id_ajax_label_hist_drogas"><?php echo nl2br($hist_drogas); ?></span>

<?php
$hist_drogas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_drogas));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_drogas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_drogas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
