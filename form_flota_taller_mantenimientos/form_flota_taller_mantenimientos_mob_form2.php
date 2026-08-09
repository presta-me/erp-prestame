<div id="form_flota_taller_mantenimientos_mob_form2" style='<?php echo ($this->tabCssClass["form_flota_taller_mantenimientos_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llanta_di']))
    {
        $this->nm_new_label['llanta_di'] = "Llanta (DI)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llanta_di = $this->llanta_di;
   $sStyleHidden_llanta_di = '';
   if (isset($this->nmgp_cmp_hidden['llanta_di']) && $this->nmgp_cmp_hidden['llanta_di'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llanta_di']);
       $sStyleHidden_llanta_di = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llanta_di = 'display: none;';
   $sStyleReadInp_llanta_di = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llanta_di']) && $this->nmgp_cmp_readonly['llanta_di'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llanta_di']);
       $sStyleReadLab_llanta_di = '';
       $sStyleReadInp_llanta_di = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llanta_di']) && $this->nmgp_cmp_hidden['llanta_di'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llanta_di" value="<?php echo $this->form_encode_input($llanta_di) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_llanta_di_line" id="hidden_field_data_llanta_di" style="<?php echo $sStyleHidden_llanta_di; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llanta_di_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_llanta_di_label" style=""><span id="id_label_llanta_di"><?php echo $this->nm_new_label['llanta_di']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llanta_di"]) &&  $this->nmgp_cmp_readonly["llanta_di"] == "on") { 

 if ("BUENO" == $this->llanta_di) { $llanta_di_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_di) { $llanta_di_look = "REGULAR";} 
 if ("MALO" == $this->llanta_di) { $llanta_di_look = "MALO";} 
?>
<input type="hidden" name="llanta_di" value="<?php echo $this->form_encode_input($llanta_di) . "\">" . $llanta_di_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->llanta_di) { $llanta_di_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_di) { $llanta_di_look = "REGULAR";} 
 if ("MALO" == $this->llanta_di) { $llanta_di_look = "MALO";} 
?>
<span id="id_read_on_llanta_di"  class="css_llanta_di_line" style="<?php echo $sStyleReadLab_llanta_di; ?>"><?php echo $this->form_format_readonly("llanta_di", $this->form_encode_input($llanta_di_look)); ?></span><span id="id_read_off_llanta_di" class="css_read_off_llanta_di css_llanta_di_line" style="<?php echo $sStyleReadInp_llanta_di; ?>"><div id="idAjaxRadio_llanta_di" style="display: inline-block"  class="css_llanta_di_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llanta_di_line"><?php $tempOptionId = "id-opt-llanta_di" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_di sc-ui-radio-llanta_di" type=radio name="llanta_di" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_di'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->llanta_di)  { echo " checked" ;} ?><?php  if (empty($this->llanta_di)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_llanta_di_line"><?php $tempOptionId = "id-opt-llanta_di" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_di sc-ui-radio-llanta_di" type=radio name="llanta_di" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_di'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->llanta_di)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_llanta_di_line"><?php $tempOptionId = "id-opt-llanta_di" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_di sc-ui-radio-llanta_di" type=radio name="llanta_di" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_di'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->llanta_di)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llanta_di_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llanta_di_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llanta_dd']))
    {
        $this->nm_new_label['llanta_dd'] = "Llanta (DD)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llanta_dd = $this->llanta_dd;
   $sStyleHidden_llanta_dd = '';
   if (isset($this->nmgp_cmp_hidden['llanta_dd']) && $this->nmgp_cmp_hidden['llanta_dd'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llanta_dd']);
       $sStyleHidden_llanta_dd = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llanta_dd = 'display: none;';
   $sStyleReadInp_llanta_dd = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llanta_dd']) && $this->nmgp_cmp_readonly['llanta_dd'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llanta_dd']);
       $sStyleReadLab_llanta_dd = '';
       $sStyleReadInp_llanta_dd = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llanta_dd']) && $this->nmgp_cmp_hidden['llanta_dd'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llanta_dd" value="<?php echo $this->form_encode_input($llanta_dd) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_llanta_dd_line" id="hidden_field_data_llanta_dd" style="<?php echo $sStyleHidden_llanta_dd; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llanta_dd_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_llanta_dd_label" style=""><span id="id_label_llanta_dd"><?php echo $this->nm_new_label['llanta_dd']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llanta_dd"]) &&  $this->nmgp_cmp_readonly["llanta_dd"] == "on") { 

 if ("BUENO" == $this->llanta_dd) { $llanta_dd_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_dd) { $llanta_dd_look = "REGULAR";} 
 if ("MALO" == $this->llanta_dd) { $llanta_dd_look = "MALO";} 
?>
<input type="hidden" name="llanta_dd" value="<?php echo $this->form_encode_input($llanta_dd) . "\">" . $llanta_dd_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->llanta_dd) { $llanta_dd_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_dd) { $llanta_dd_look = "REGULAR";} 
 if ("MALO" == $this->llanta_dd) { $llanta_dd_look = "MALO";} 
?>
<span id="id_read_on_llanta_dd"  class="css_llanta_dd_line" style="<?php echo $sStyleReadLab_llanta_dd; ?>"><?php echo $this->form_format_readonly("llanta_dd", $this->form_encode_input($llanta_dd_look)); ?></span><span id="id_read_off_llanta_dd" class="css_read_off_llanta_dd css_llanta_dd_line" style="<?php echo $sStyleReadInp_llanta_dd; ?>"><div id="idAjaxRadio_llanta_dd" style="display: inline-block"  class="css_llanta_dd_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llanta_dd_line"><?php $tempOptionId = "id-opt-llanta_dd" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_dd sc-ui-radio-llanta_dd" type=radio name="llanta_dd" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_dd'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->llanta_dd)  { echo " checked" ;} ?><?php  if (empty($this->llanta_dd)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_llanta_dd_line"><?php $tempOptionId = "id-opt-llanta_dd" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_dd sc-ui-radio-llanta_dd" type=radio name="llanta_dd" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_dd'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->llanta_dd)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_llanta_dd_line"><?php $tempOptionId = "id-opt-llanta_dd" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_dd sc-ui-radio-llanta_dd" type=radio name="llanta_dd" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_dd'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->llanta_dd)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llanta_dd_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llanta_dd_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llanta_ti']))
    {
        $this->nm_new_label['llanta_ti'] = "Llanta (TI)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llanta_ti = $this->llanta_ti;
   $sStyleHidden_llanta_ti = '';
   if (isset($this->nmgp_cmp_hidden['llanta_ti']) && $this->nmgp_cmp_hidden['llanta_ti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llanta_ti']);
       $sStyleHidden_llanta_ti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llanta_ti = 'display: none;';
   $sStyleReadInp_llanta_ti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llanta_ti']) && $this->nmgp_cmp_readonly['llanta_ti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llanta_ti']);
       $sStyleReadLab_llanta_ti = '';
       $sStyleReadInp_llanta_ti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llanta_ti']) && $this->nmgp_cmp_hidden['llanta_ti'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llanta_ti" value="<?php echo $this->form_encode_input($llanta_ti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_llanta_ti_line" id="hidden_field_data_llanta_ti" style="<?php echo $sStyleHidden_llanta_ti; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llanta_ti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_llanta_ti_label" style=""><span id="id_label_llanta_ti"><?php echo $this->nm_new_label['llanta_ti']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llanta_ti"]) &&  $this->nmgp_cmp_readonly["llanta_ti"] == "on") { 

 if ("BUENO" == $this->llanta_ti) { $llanta_ti_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_ti) { $llanta_ti_look = "REGULAR";} 
 if ("MALO" == $this->llanta_ti) { $llanta_ti_look = "MALO";} 
?>
<input type="hidden" name="llanta_ti" value="<?php echo $this->form_encode_input($llanta_ti) . "\">" . $llanta_ti_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->llanta_ti) { $llanta_ti_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_ti) { $llanta_ti_look = "REGULAR";} 
 if ("MALO" == $this->llanta_ti) { $llanta_ti_look = "MALO";} 
?>
<span id="id_read_on_llanta_ti"  class="css_llanta_ti_line" style="<?php echo $sStyleReadLab_llanta_ti; ?>"><?php echo $this->form_format_readonly("llanta_ti", $this->form_encode_input($llanta_ti_look)); ?></span><span id="id_read_off_llanta_ti" class="css_read_off_llanta_ti css_llanta_ti_line" style="<?php echo $sStyleReadInp_llanta_ti; ?>"><div id="idAjaxRadio_llanta_ti" style="display: inline-block"  class="css_llanta_ti_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llanta_ti_line"><?php $tempOptionId = "id-opt-llanta_ti" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_ti sc-ui-radio-llanta_ti" type=radio name="llanta_ti" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_ti'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->llanta_ti)  { echo " checked" ;} ?><?php  if (empty($this->llanta_ti)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_llanta_ti_line"><?php $tempOptionId = "id-opt-llanta_ti" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_ti sc-ui-radio-llanta_ti" type=radio name="llanta_ti" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_ti'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->llanta_ti)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_llanta_ti_line"><?php $tempOptionId = "id-opt-llanta_ti" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_ti sc-ui-radio-llanta_ti" type=radio name="llanta_ti" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_ti'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->llanta_ti)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llanta_ti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llanta_ti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llanta_td']))
    {
        $this->nm_new_label['llanta_td'] = "Llanta (TD)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llanta_td = $this->llanta_td;
   $sStyleHidden_llanta_td = '';
   if (isset($this->nmgp_cmp_hidden['llanta_td']) && $this->nmgp_cmp_hidden['llanta_td'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llanta_td']);
       $sStyleHidden_llanta_td = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llanta_td = 'display: none;';
   $sStyleReadInp_llanta_td = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llanta_td']) && $this->nmgp_cmp_readonly['llanta_td'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llanta_td']);
       $sStyleReadLab_llanta_td = '';
       $sStyleReadInp_llanta_td = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llanta_td']) && $this->nmgp_cmp_hidden['llanta_td'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llanta_td" value="<?php echo $this->form_encode_input($llanta_td) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_llanta_td_line" id="hidden_field_data_llanta_td" style="<?php echo $sStyleHidden_llanta_td; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llanta_td_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_llanta_td_label" style=""><span id="id_label_llanta_td"><?php echo $this->nm_new_label['llanta_td']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llanta_td"]) &&  $this->nmgp_cmp_readonly["llanta_td"] == "on") { 

 if ("BUENO" == $this->llanta_td) { $llanta_td_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_td) { $llanta_td_look = "REGULAR";} 
 if ("MALO" == $this->llanta_td) { $llanta_td_look = "MALO";} 
?>
<input type="hidden" name="llanta_td" value="<?php echo $this->form_encode_input($llanta_td) . "\">" . $llanta_td_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->llanta_td) { $llanta_td_look = "BUENO";} 
 if ("REGULAR" == $this->llanta_td) { $llanta_td_look = "REGULAR";} 
 if ("MALO" == $this->llanta_td) { $llanta_td_look = "MALO";} 
?>
<span id="id_read_on_llanta_td"  class="css_llanta_td_line" style="<?php echo $sStyleReadLab_llanta_td; ?>"><?php echo $this->form_format_readonly("llanta_td", $this->form_encode_input($llanta_td_look)); ?></span><span id="id_read_off_llanta_td" class="css_read_off_llanta_td css_llanta_td_line" style="<?php echo $sStyleReadInp_llanta_td; ?>"><div id="idAjaxRadio_llanta_td" style="display: inline-block"  class="css_llanta_td_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llanta_td_line"><?php $tempOptionId = "id-opt-llanta_td" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_td sc-ui-radio-llanta_td" type=radio name="llanta_td" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_td'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->llanta_td)  { echo " checked" ;} ?><?php  if (empty($this->llanta_td)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_llanta_td_line"><?php $tempOptionId = "id-opt-llanta_td" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_td sc-ui-radio-llanta_td" type=radio name="llanta_td" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_td'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->llanta_td)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_llanta_td_line"><?php $tempOptionId = "id-opt-llanta_td" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llanta_td sc-ui-radio-llanta_td" type=radio name="llanta_td" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_llanta_td'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->llanta_td)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llanta_td_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llanta_td_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correa_tiempo']))
    {
        $this->nm_new_label['correa_tiempo'] = "Correa de tiempo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correa_tiempo = $this->correa_tiempo;
   $sStyleHidden_correa_tiempo = '';
   if (isset($this->nmgp_cmp_hidden['correa_tiempo']) && $this->nmgp_cmp_hidden['correa_tiempo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correa_tiempo']);
       $sStyleHidden_correa_tiempo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correa_tiempo = 'display: none;';
   $sStyleReadInp_correa_tiempo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correa_tiempo']) && $this->nmgp_cmp_readonly['correa_tiempo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correa_tiempo']);
       $sStyleReadLab_correa_tiempo = '';
       $sStyleReadInp_correa_tiempo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correa_tiempo']) && $this->nmgp_cmp_hidden['correa_tiempo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correa_tiempo" value="<?php echo $this->form_encode_input($correa_tiempo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correa_tiempo_line" id="hidden_field_data_correa_tiempo" style="<?php echo $sStyleHidden_correa_tiempo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correa_tiempo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correa_tiempo_label" style=""><span id="id_label_correa_tiempo"><?php echo $this->nm_new_label['correa_tiempo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correa_tiempo"]) &&  $this->nmgp_cmp_readonly["correa_tiempo"] == "on") { 

 if ("BUENO" == $this->correa_tiempo) { $correa_tiempo_look = "BUENO";} 
 if ("REGULAR" == $this->correa_tiempo) { $correa_tiempo_look = "REGULAR";} 
 if ("MALO" == $this->correa_tiempo) { $correa_tiempo_look = "MALO";} 
?>
<input type="hidden" name="correa_tiempo" value="<?php echo $this->form_encode_input($correa_tiempo) . "\">" . $correa_tiempo_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->correa_tiempo) { $correa_tiempo_look = "BUENO";} 
 if ("REGULAR" == $this->correa_tiempo) { $correa_tiempo_look = "REGULAR";} 
 if ("MALO" == $this->correa_tiempo) { $correa_tiempo_look = "MALO";} 
?>
<span id="id_read_on_correa_tiempo"  class="css_correa_tiempo_line" style="<?php echo $sStyleReadLab_correa_tiempo; ?>"><?php echo $this->form_format_readonly("correa_tiempo", $this->form_encode_input($correa_tiempo_look)); ?></span><span id="id_read_off_correa_tiempo" class="css_read_off_correa_tiempo css_correa_tiempo_line" style="<?php echo $sStyleReadInp_correa_tiempo; ?>"><div id="idAjaxRadio_correa_tiempo" style="display: inline-block"  class="css_correa_tiempo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_correa_tiempo_line"><?php $tempOptionId = "id-opt-correa_tiempo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_tiempo sc-ui-radio-correa_tiempo" type=radio name="correa_tiempo" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_tiempo'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->correa_tiempo)  { echo " checked" ;} ?><?php  if (empty($this->correa_tiempo)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_correa_tiempo_line"><?php $tempOptionId = "id-opt-correa_tiempo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_tiempo sc-ui-radio-correa_tiempo" type=radio name="correa_tiempo" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_tiempo'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->correa_tiempo)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_correa_tiempo_line"><?php $tempOptionId = "id-opt-correa_tiempo" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_tiempo sc-ui-radio-correa_tiempo" type=radio name="correa_tiempo" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_tiempo'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->correa_tiempo)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correa_tiempo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correa_tiempo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correa_compresor']))
    {
        $this->nm_new_label['correa_compresor'] = "Correa de compresor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correa_compresor = $this->correa_compresor;
   $sStyleHidden_correa_compresor = '';
   if (isset($this->nmgp_cmp_hidden['correa_compresor']) && $this->nmgp_cmp_hidden['correa_compresor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correa_compresor']);
       $sStyleHidden_correa_compresor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correa_compresor = 'display: none;';
   $sStyleReadInp_correa_compresor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correa_compresor']) && $this->nmgp_cmp_readonly['correa_compresor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correa_compresor']);
       $sStyleReadLab_correa_compresor = '';
       $sStyleReadInp_correa_compresor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correa_compresor']) && $this->nmgp_cmp_hidden['correa_compresor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correa_compresor" value="<?php echo $this->form_encode_input($correa_compresor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correa_compresor_line" id="hidden_field_data_correa_compresor" style="<?php echo $sStyleHidden_correa_compresor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correa_compresor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correa_compresor_label" style=""><span id="id_label_correa_compresor"><?php echo $this->nm_new_label['correa_compresor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correa_compresor"]) &&  $this->nmgp_cmp_readonly["correa_compresor"] == "on") { 

 if ("BUENO" == $this->correa_compresor) { $correa_compresor_look = "BUENO";} 
 if ("REGULAR" == $this->correa_compresor) { $correa_compresor_look = "REGULAR";} 
 if ("MALO" == $this->correa_compresor) { $correa_compresor_look = "MALO";} 
?>
<input type="hidden" name="correa_compresor" value="<?php echo $this->form_encode_input($correa_compresor) . "\">" . $correa_compresor_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->correa_compresor) { $correa_compresor_look = "BUENO";} 
 if ("REGULAR" == $this->correa_compresor) { $correa_compresor_look = "REGULAR";} 
 if ("MALO" == $this->correa_compresor) { $correa_compresor_look = "MALO";} 
?>
<span id="id_read_on_correa_compresor"  class="css_correa_compresor_line" style="<?php echo $sStyleReadLab_correa_compresor; ?>"><?php echo $this->form_format_readonly("correa_compresor", $this->form_encode_input($correa_compresor_look)); ?></span><span id="id_read_off_correa_compresor" class="css_read_off_correa_compresor css_correa_compresor_line" style="<?php echo $sStyleReadInp_correa_compresor; ?>"><div id="idAjaxRadio_correa_compresor" style="display: inline-block"  class="css_correa_compresor_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_correa_compresor_line"><?php $tempOptionId = "id-opt-correa_compresor" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_compresor sc-ui-radio-correa_compresor" type=radio name="correa_compresor" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_compresor'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->correa_compresor)  { echo " checked" ;} ?><?php  if (empty($this->correa_compresor)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_correa_compresor_line"><?php $tempOptionId = "id-opt-correa_compresor" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_compresor sc-ui-radio-correa_compresor" type=radio name="correa_compresor" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_compresor'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->correa_compresor)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_correa_compresor_line"><?php $tempOptionId = "id-opt-correa_compresor" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correa_compresor sc-ui-radio-correa_compresor" type=radio name="correa_compresor" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_correa_compresor'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->correa_compresor)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correa_compresor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correa_compresor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['bateria']))
    {
        $this->nm_new_label['bateria'] = "Batería";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $bateria = $this->bateria;
   $sStyleHidden_bateria = '';
   if (isset($this->nmgp_cmp_hidden['bateria']) && $this->nmgp_cmp_hidden['bateria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['bateria']);
       $sStyleHidden_bateria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_bateria = 'display: none;';
   $sStyleReadInp_bateria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['bateria']) && $this->nmgp_cmp_readonly['bateria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['bateria']);
       $sStyleReadLab_bateria = '';
       $sStyleReadInp_bateria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['bateria']) && $this->nmgp_cmp_hidden['bateria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="bateria" value="<?php echo $this->form_encode_input($bateria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_bateria_line" id="hidden_field_data_bateria" style="<?php echo $sStyleHidden_bateria; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_bateria_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_bateria_label" style=""><span id="id_label_bateria"><?php echo $this->nm_new_label['bateria']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["bateria"]) &&  $this->nmgp_cmp_readonly["bateria"] == "on") { 

 if ("BUENO" == $this->bateria) { $bateria_look = "BUENO";} 
 if ("REGULAR" == $this->bateria) { $bateria_look = "REGULAR";} 
 if ("MALO" == $this->bateria) { $bateria_look = "MALO";} 
?>
<input type="hidden" name="bateria" value="<?php echo $this->form_encode_input($bateria) . "\">" . $bateria_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->bateria) { $bateria_look = "BUENO";} 
 if ("REGULAR" == $this->bateria) { $bateria_look = "REGULAR";} 
 if ("MALO" == $this->bateria) { $bateria_look = "MALO";} 
?>
<span id="id_read_on_bateria"  class="css_bateria_line" style="<?php echo $sStyleReadLab_bateria; ?>"><?php echo $this->form_format_readonly("bateria", $this->form_encode_input($bateria_look)); ?></span><span id="id_read_off_bateria" class="css_read_off_bateria css_bateria_line" style="<?php echo $sStyleReadInp_bateria; ?>"><div id="idAjaxRadio_bateria" style="display: inline-block"  class="css_bateria_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_bateria_line"><?php $tempOptionId = "id-opt-bateria" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-bateria sc-ui-radio-bateria" type=radio name="bateria" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_bateria'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->bateria)  { echo " checked" ;} ?><?php  if (empty($this->bateria)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_bateria_line"><?php $tempOptionId = "id-opt-bateria" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-bateria sc-ui-radio-bateria" type=radio name="bateria" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_bateria'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->bateria)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_bateria_line"><?php $tempOptionId = "id-opt-bateria" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-bateria sc-ui-radio-bateria" type=radio name="bateria" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_bateria'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->bateria)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_bateria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_bateria_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alternador']))
    {
        $this->nm_new_label['alternador'] = "Alternador";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alternador = $this->alternador;
   $sStyleHidden_alternador = '';
   if (isset($this->nmgp_cmp_hidden['alternador']) && $this->nmgp_cmp_hidden['alternador'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alternador']);
       $sStyleHidden_alternador = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alternador = 'display: none;';
   $sStyleReadInp_alternador = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alternador']) && $this->nmgp_cmp_readonly['alternador'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alternador']);
       $sStyleReadLab_alternador = '';
       $sStyleReadInp_alternador = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alternador']) && $this->nmgp_cmp_hidden['alternador'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alternador" value="<?php echo $this->form_encode_input($alternador) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_alternador_line" id="hidden_field_data_alternador" style="<?php echo $sStyleHidden_alternador; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alternador_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_alternador_label" style=""><span id="id_label_alternador"><?php echo $this->nm_new_label['alternador']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alternador"]) &&  $this->nmgp_cmp_readonly["alternador"] == "on") { 

 if ("BUENO" == $this->alternador) { $alternador_look = "BUENO";} 
 if ("REGULAR" == $this->alternador) { $alternador_look = "REGULAR";} 
 if ("MALO" == $this->alternador) { $alternador_look = "MALO";} 
?>
<input type="hidden" name="alternador" value="<?php echo $this->form_encode_input($alternador) . "\">" . $alternador_look . ""; ?>
<?php } else { ?>

<?php

 if ("BUENO" == $this->alternador) { $alternador_look = "BUENO";} 
 if ("REGULAR" == $this->alternador) { $alternador_look = "REGULAR";} 
 if ("MALO" == $this->alternador) { $alternador_look = "MALO";} 
?>
<span id="id_read_on_alternador"  class="css_alternador_line" style="<?php echo $sStyleReadLab_alternador; ?>"><?php echo $this->form_format_readonly("alternador", $this->form_encode_input($alternador_look)); ?></span><span id="id_read_off_alternador" class="css_read_off_alternador css_alternador_line" style="<?php echo $sStyleReadInp_alternador; ?>"><div id="idAjaxRadio_alternador" style="display: inline-block"  class="css_alternador_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_alternador_line"><?php $tempOptionId = "id-opt-alternador" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alternador sc-ui-radio-alternador" type=radio name="alternador" value="BUENO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_alternador'][] = 'BUENO'; ?>
<?php  if ("BUENO" == $this->alternador)  { echo " checked" ;} ?><?php  if (empty($this->alternador)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">BUENO</label></TD>
  <TD class="scFormDataFontOdd css_alternador_line"><?php $tempOptionId = "id-opt-alternador" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alternador sc-ui-radio-alternador" type=radio name="alternador" value="REGULAR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_alternador'][] = 'REGULAR'; ?>
<?php  if ("REGULAR" == $this->alternador)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">REGULAR</label></TD>
  <TD class="scFormDataFontOdd css_alternador_line"><?php $tempOptionId = "id-opt-alternador" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alternador sc-ui-radio-alternador" type=radio name="alternador" value="MALO"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['Lookup_alternador'][] = 'MALO'; ?>
<?php  if ("MALO" == $this->alternador)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">MALO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alternador_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alternador_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observacion']))
    {
        $this->nm_new_label['observacion'] = "Observación adicional";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observacion = $this->observacion;
   $sStyleHidden_observacion = '';
   if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observacion']);
       $sStyleHidden_observacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observacion = 'display: none;';
   $sStyleReadInp_observacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observacion']) && $this->nmgp_cmp_readonly['observacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observacion']);
       $sStyleReadLab_observacion = '';
       $sStyleReadInp_observacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observacion']) && $this->nmgp_cmp_hidden['observacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_observacion_line" id="hidden_field_data_observacion" style="<?php echo $sStyleHidden_observacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_observacion_label" style=""><span id="id_label_observacion"><?php echo $this->nm_new_label['observacion']; ?></span></span><br>
<?php
$observacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion"]) &&  $this->nmgp_cmp_readonly["observacion"] == "on") { 

 ?>
<input type="hidden" name="observacion" value="<?php echo $this->form_encode_input($observacion) . "\">" . $observacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion" class="sc-ui-readonly-observacion css_observacion_line" style="<?php echo $sStyleReadLab_observacion; ?>"><?php echo $this->form_format_readonly("observacion", $this->form_encode_input($observacion_val)); ?></span><span id="id_read_off_observacion" class="css_read_off_observacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
</td></tr>
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
</table> 
</div> 
</td> 
</tr> 
</table> 

<div id="id_debug_window" style="display: none; position: absolute; left: 50px; top: 50px"><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideDebug()", "scAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>

</form> 
<script> 
<?php
 $NM_pag_atual = "form_flota_taller_mantenimientos_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_flota_taller_mantenimientos_mob_form" . $this->nmgp_ancora;
 }
?>
<?php
if (!$this->nmgp_form_empty) {
?>
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.width='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.height='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.display='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.overflow='visible';
<?php
}
else {
?>
  $(".sc-ui-page-tab-line").hide();
  $("#sc-id-required-row").hide();
<?php
}
?>
</script> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['masterValue']);
?>
}
<?php
    }
}
?>
function updateHeaderFooter(sFldName, sFldValue)
{
  if (sFldValue[0] && sFldValue[0]["value"])
  {
    sFldValue = sFldValue[0]["value"];
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_flota_taller_mantenimientos_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_flota_taller_mantenimientos_mob");
 parent.scAjaxDetailHeight("form_flota_taller_mantenimientos_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_flota_taller_mantenimientos_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_flota_taller_mantenimientos_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
</script>
<?php
}
?>
<?php
if ('' != $this->scFormFocusErrorName)
{
?>
<script>
scAjaxFocusError();
</script>
<?php
}
?>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-6").length && $("#sc_b_del_t.sc-unique-btn-6").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_reabrir_ot() {
		if ($("#sc_reabrir_ot_top").length && $("#sc_reabrir_ot_top").is(":visible")) {
			sc_btn_reabrir_ot()
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-7").length && $("#sc_b_new_t.sc-unique-btn-7").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-8").length && $("#sc_b_ins_t.sc-unique-btn-8").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-9").length && $("#sc_b_upd_t.sc-unique-btn-9").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_cerrar_ot() {
		if ($("#sc_cerrar_ot_top").length && $("#sc_cerrar_ot_top").is(":visible")) {
			sc_btn_cerrar_ot()
			 return;
		}
	}
	function scBtnFn_volver() {
		if ($("#sc_volver_top").length && $("#sc_volver_top").is(":visible")) {
			sc_btn_volver()
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
</script>
<script type="text/javascript">
$(function() {
 $("#sc-id-mobile-in").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("in");
 });
 $("#sc-id-mobile-out").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("out");
 });
});
function scMobileDisplayControl(sOption) {
 $("#sc-id-mobile-control").val(sOption);
 nm_atualiza("recarga_mobile");
}
</script>
<?php
       if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'])
       {
?>
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_mantenimientos_mob']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
