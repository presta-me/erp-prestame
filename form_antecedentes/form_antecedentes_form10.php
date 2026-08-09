<div id="form_antecedentes_form10" style='<?php echo ($this->tabCssClass["form_antecedentes_form10"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">ENDOCRINO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_gastro_dumb = ('' == $sStyleHidden_gastro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_gastro_dumb" style="<?php echo $sStyleHidden_gastro_dumb; ?>"></TD>
<?php $sStyleHidden_hist_gastro_dumb = ('' == $sStyleHidden_hist_gastro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_gastro_dumb" style="<?php echo $sStyleHidden_hist_gastro_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['endocrino']))
    {
        $this->nm_new_label['endocrino'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $endocrino = $this->endocrino;
   $sStyleHidden_endocrino = '';
   if (isset($this->nmgp_cmp_hidden['endocrino']) && $this->nmgp_cmp_hidden['endocrino'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['endocrino']);
       $sStyleHidden_endocrino = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_endocrino = 'display: none;';
   $sStyleReadInp_endocrino = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['endocrino']) && $this->nmgp_cmp_readonly['endocrino'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['endocrino']);
       $sStyleReadLab_endocrino = '';
       $sStyleReadInp_endocrino = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['endocrino']) && $this->nmgp_cmp_hidden['endocrino'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="endocrino" value="<?php echo $this->form_encode_input($endocrino) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_endocrino_line" id="hidden_field_data_endocrino" style="<?php echo $sStyleHidden_endocrino; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_endocrino_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_endocrino_label" style=""><span id="id_label_endocrino"><?php echo $this->nm_new_label['endocrino']; ?></span></span><br>
<?php
$endocrino_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($endocrino));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["endocrino"]) &&  $this->nmgp_cmp_readonly["endocrino"] == "on") { 

 ?>
<input type="hidden" name="endocrino" value="<?php echo $this->form_encode_input($endocrino) . "\">" . $endocrino_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_endocrino" class="sc-ui-readonly-endocrino css_endocrino_line" style="<?php echo $sStyleReadLab_endocrino; ?>"><?php echo $this->form_format_readonly("endocrino", $this->form_encode_input($endocrino_val)); ?></span><span id="id_read_off_endocrino" class="css_read_off_endocrino<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_endocrino; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_endocrino_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="endocrino" id="id_sc_field_endocrino" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $endocrino; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_endocrino_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_endocrino_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_endocrino']))
    {
        $this->nm_new_label['hist_endocrino'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_endocrino = $this->hist_endocrino;
   $sStyleHidden_hist_endocrino = '';
   if (isset($this->nmgp_cmp_hidden['hist_endocrino']) && $this->nmgp_cmp_hidden['hist_endocrino'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_endocrino']);
       $sStyleHidden_hist_endocrino = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_endocrino = 'display: none;';
   $sStyleReadInp_hist_endocrino = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_endocrino']) && $this->nmgp_cmp_readonly['hist_endocrino'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_endocrino']);
       $sStyleReadLab_hist_endocrino = '';
       $sStyleReadInp_hist_endocrino = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_endocrino']) && $this->nmgp_cmp_hidden['hist_endocrino'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_endocrino" value="<?php echo $this->form_encode_input($hist_endocrino) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_endocrino_line" id="hidden_field_data_hist_endocrino" style="<?php echo $sStyleHidden_hist_endocrino; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_endocrino_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_endocrino_label" style=""><span id="id_label_hist_endocrino"><?php echo $this->nm_new_label['hist_endocrino']; ?></span></span><br><input type="hidden" name="hist_endocrino" value="<?php echo $this->form_encode_input($hist_endocrino); ?>"><span id="id_ajax_label_hist_endocrino"><?php echo nl2br($hist_endocrino); ?></span>

<?php
$hist_endocrino_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($hist_endocrino));

?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_endocrino_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_endocrino_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
