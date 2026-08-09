<div id="form_antecedentes_form11" style='<?php echo ($this->tabCssClass["form_antecedentes_form11"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">HEMATOLOGICO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_endocrino_dumb = ('' == $sStyleHidden_endocrino) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_endocrino_dumb" style="<?php echo $sStyleHidden_endocrino_dumb; ?>"></TD>
<?php $sStyleHidden_hist_endocrino_dumb = ('' == $sStyleHidden_hist_endocrino) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_endocrino_dumb" style="<?php echo $sStyleHidden_hist_endocrino_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['hematologico']))
    {
        $this->nm_new_label['hematologico'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hematologico = $this->hematologico;
   $sStyleHidden_hematologico = '';
   if (isset($this->nmgp_cmp_hidden['hematologico']) && $this->nmgp_cmp_hidden['hematologico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hematologico']);
       $sStyleHidden_hematologico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hematologico = 'display: none;';
   $sStyleReadInp_hematologico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hematologico']) && $this->nmgp_cmp_readonly['hematologico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hematologico']);
       $sStyleReadLab_hematologico = '';
       $sStyleReadInp_hematologico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hematologico']) && $this->nmgp_cmp_hidden['hematologico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hematologico" value="<?php echo $this->form_encode_input($hematologico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hematologico_line" id="hidden_field_data_hematologico" style="<?php echo $sStyleHidden_hematologico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hematologico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hematologico_label" style=""><span id="id_label_hematologico"><?php echo $this->nm_new_label['hematologico']; ?></span></span><br>
<?php
$hematologico_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hematologico));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["hematologico"]) &&  $this->nmgp_cmp_readonly["hematologico"] == "on") { 

 ?>
<input type="hidden" name="hematologico" value="<?php echo $this->form_encode_input($hematologico) . "\">" . $hematologico_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_hematologico" class="sc-ui-readonly-hematologico css_hematologico_line" style="<?php echo $sStyleReadLab_hematologico; ?>"><?php echo $this->form_format_readonly("hematologico", $this->form_encode_input($hematologico_val)); ?></span><span id="id_read_off_hematologico" class="css_read_off_hematologico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_hematologico; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_hematologico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="hematologico" id="id_sc_field_hematologico" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $hematologico; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hematologico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hematologico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_hematologico']))
    {
        $this->nm_new_label['hist_hematologico'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_hematologico = $this->hist_hematologico;
   $sStyleHidden_hist_hematologico = '';
   if (isset($this->nmgp_cmp_hidden['hist_hematologico']) && $this->nmgp_cmp_hidden['hist_hematologico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_hematologico']);
       $sStyleHidden_hist_hematologico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_hematologico = 'display: none;';
   $sStyleReadInp_hist_hematologico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_hematologico']) && $this->nmgp_cmp_readonly['hist_hematologico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_hematologico']);
       $sStyleReadLab_hist_hematologico = '';
       $sStyleReadInp_hist_hematologico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_hematologico']) && $this->nmgp_cmp_hidden['hist_hematologico'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_hematologico" value="<?php echo $this->form_encode_input($hist_hematologico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_hematologico_line" id="hidden_field_data_hist_hematologico" style="<?php echo $sStyleHidden_hist_hematologico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_hematologico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_hematologico_label" style=""><span id="id_label_hist_hematologico"><?php echo $this->nm_new_label['hist_hematologico']; ?></span></span><br><input type="hidden" name="hist_hematologico" value="<?php echo $this->form_encode_input($hist_hematologico); ?>"><span id="id_ajax_label_hist_hematologico"><?php echo nl2br($hist_hematologico); ?></span>

<?php
$hist_hematologico_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_hematologico));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_hematologico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_hematologico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
