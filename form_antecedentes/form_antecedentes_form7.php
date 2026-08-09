<div id="form_antecedentes_form7" style='<?php echo ($this->tabCssClass["form_antecedentes_form7"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">OTROS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_obs_hijosvivos_dumb = ('' == $sStyleHidden_obs_hijosvivos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obs_hijosvivos_dumb" style="<?php echo $sStyleHidden_obs_hijosvivos_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_psicoactivas']))
    {
        $this->nm_new_label['otros_psicoactivas'] = "Sustancias Psicoactivas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_psicoactivas = $this->otros_psicoactivas;
   $sStyleHidden_otros_psicoactivas = '';
   if (isset($this->nmgp_cmp_hidden['otros_psicoactivas']) && $this->nmgp_cmp_hidden['otros_psicoactivas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_psicoactivas']);
       $sStyleHidden_otros_psicoactivas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_psicoactivas = 'display: none;';
   $sStyleReadInp_otros_psicoactivas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_psicoactivas']) && $this->nmgp_cmp_readonly['otros_psicoactivas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_psicoactivas']);
       $sStyleReadLab_otros_psicoactivas = '';
       $sStyleReadInp_otros_psicoactivas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_psicoactivas']) && $this->nmgp_cmp_hidden['otros_psicoactivas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_psicoactivas" value="<?php echo $this->form_encode_input($otros_psicoactivas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_psicoactivas_line" id="hidden_field_data_otros_psicoactivas" style="<?php echo $sStyleHidden_otros_psicoactivas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_psicoactivas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_psicoactivas_label" style=""><span id="id_label_otros_psicoactivas"><?php echo $this->nm_new_label['otros_psicoactivas']; ?></span></span><br>
<?php
$otros_psicoactivas_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($otros_psicoactivas));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_psicoactivas"]) &&  $this->nmgp_cmp_readonly["otros_psicoactivas"] == "on") { 

 ?>
<input type="hidden" name="otros_psicoactivas" value="<?php echo $this->form_encode_input($otros_psicoactivas) . "\">" . $otros_psicoactivas_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_otros_psicoactivas" class="sc-ui-readonly-otros_psicoactivas css_otros_psicoactivas_line" style="<?php echo $sStyleReadLab_otros_psicoactivas; ?>"><?php echo $this->form_format_readonly("otros_psicoactivas", $this->form_encode_input($otros_psicoactivas_val)); ?></span><span id="id_read_off_otros_psicoactivas" class="css_read_off_otros_psicoactivas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_psicoactivas; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_otros_psicoactivas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="otros_psicoactivas" id="id_sc_field_otros_psicoactivas" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $otros_psicoactivas; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_psicoactivas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_psicoactivas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['hist_sustancias']))
    {
        $this->nm_new_label['hist_sustancias'] = "Antecedentes";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $hist_sustancias = $this->hist_sustancias;
   $sStyleHidden_hist_sustancias = '';
   if (isset($this->nmgp_cmp_hidden['hist_sustancias']) && $this->nmgp_cmp_hidden['hist_sustancias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['hist_sustancias']);
       $sStyleHidden_hist_sustancias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_hist_sustancias = 'display: none;';
   $sStyleReadInp_hist_sustancias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['hist_sustancias']) && $this->nmgp_cmp_readonly['hist_sustancias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['hist_sustancias']);
       $sStyleReadLab_hist_sustancias = '';
       $sStyleReadInp_hist_sustancias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['hist_sustancias']) && $this->nmgp_cmp_hidden['hist_sustancias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="hist_sustancias" value="<?php echo $this->form_encode_input($hist_sustancias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_hist_sustancias_line" id="hidden_field_data_hist_sustancias" style="<?php echo $sStyleHidden_hist_sustancias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_hist_sustancias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_hist_sustancias_label" style=""><span id="id_label_hist_sustancias"><?php echo $this->nm_new_label['hist_sustancias']; ?></span></span><br><input type="hidden" name="hist_sustancias" value="<?php echo $this->form_encode_input($hist_sustancias); ?>"><span id="id_ajax_label_hist_sustancias"><?php echo nl2br($hist_sustancias); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_hist_sustancias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_hist_sustancias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_otros_psicoactivas_dumb = ('' == $sStyleHidden_otros_psicoactivas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_otros_psicoactivas_dumb" style="<?php echo $sStyleHidden_otros_psicoactivas_dumb; ?>"></TD>
<?php $sStyleHidden_hist_sustancias_dumb = ('' == $sStyleHidden_hist_sustancias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_hist_sustancias_dumb" style="<?php echo $sStyleHidden_hist_sustancias_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_fuma']))
    {
        $this->nm_new_label['otros_fuma'] = "Fuma";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_fuma = $this->otros_fuma;
   $sStyleHidden_otros_fuma = '';
   if (isset($this->nmgp_cmp_hidden['otros_fuma']) && $this->nmgp_cmp_hidden['otros_fuma'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_fuma']);
       $sStyleHidden_otros_fuma = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_fuma = 'display: none;';
   $sStyleReadInp_otros_fuma = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_fuma']) && $this->nmgp_cmp_readonly['otros_fuma'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_fuma']);
       $sStyleReadLab_otros_fuma = '';
       $sStyleReadInp_otros_fuma = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_fuma']) && $this->nmgp_cmp_hidden['otros_fuma'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_fuma" value="<?php echo $this->form_encode_input($otros_fuma) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_fuma_line" id="hidden_field_data_otros_fuma" style="<?php echo $sStyleHidden_otros_fuma; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_fuma_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_fuma_label" style=""><span id="id_label_otros_fuma"><?php echo $this->nm_new_label['otros_fuma']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_fuma"]) &&  $this->nmgp_cmp_readonly["otros_fuma"] == "on") { 

 if ("1" == $this->otros_fuma) { $otros_fuma_look = "Si";} 
 if ("0" == $this->otros_fuma) { $otros_fuma_look = "No";} 
?>
<input type="hidden" name="otros_fuma" value="<?php echo $this->form_encode_input($otros_fuma) . "\">" . $otros_fuma_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->otros_fuma) { $otros_fuma_look = "Si";} 
 if ("0" == $this->otros_fuma) { $otros_fuma_look = "No";} 
?>
<span id="id_read_on_otros_fuma"  class="css_otros_fuma_line" style="<?php echo $sStyleReadLab_otros_fuma; ?>"><?php echo $this->form_format_readonly("otros_fuma", $this->form_encode_input($otros_fuma_look)); ?></span><span id="id_read_off_otros_fuma" class="css_read_off_otros_fuma css_otros_fuma_line" style="<?php echo $sStyleReadInp_otros_fuma; ?>"><div id="idAjaxRadio_otros_fuma" style="display: inline-block"  class="css_otros_fuma_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_otros_fuma_line"><?php $tempOptionId = "id-opt-otros_fuma" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otros_fuma sc-ui-radio-otros_fuma" type=radio name="otros_fuma" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_otros_fuma'][] = '1'; ?>
<?php  if ("1" == $this->otros_fuma)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Si</label></TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_otros_fuma_line"><?php $tempOptionId = "id-opt-otros_fuma" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-otros_fuma sc-ui-radio-otros_fuma" type=radio name="otros_fuma" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_antecedentes']['Lookup_otros_fuma'][] = '0'; ?>
<?php  if ("0" == $this->otros_fuma)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">No</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_fuma_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_fuma_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
