<div id="gs_form_examen_fisico_form1" style='<?php echo ($this->tabCssClass["gs_form_examen_fisico_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_17"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_examenfisico']))
   {
       $this->nmgp_cmp_hidden['id_examenfisico'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['consulta']))
   {
       $this->nmgp_cmp_hidden['consulta'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['control']))
   {
       $this->nmgp_cmp_hidden['control'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_17" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_examenfisico']))
           {
               $this->nmgp_cmp_readonly['id_examenfisico'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alturas_romberg']))
    {
        $this->nm_new_label['alturas_romberg'] = "Prueba de Romberg";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alturas_romberg = $this->alturas_romberg;
   $sStyleHidden_alturas_romberg = '';
   if (isset($this->nmgp_cmp_hidden['alturas_romberg']) && $this->nmgp_cmp_hidden['alturas_romberg'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alturas_romberg']);
       $sStyleHidden_alturas_romberg = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alturas_romberg = 'display: none;';
   $sStyleReadInp_alturas_romberg = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alturas_romberg']) && $this->nmgp_cmp_readonly['alturas_romberg'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alturas_romberg']);
       $sStyleReadLab_alturas_romberg = '';
       $sStyleReadInp_alturas_romberg = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alturas_romberg']) && $this->nmgp_cmp_hidden['alturas_romberg'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alturas_romberg" value="<?php echo $this->form_encode_input($alturas_romberg) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_alturas_romberg_label" id="hidden_field_label_alturas_romberg" style="<?php echo $sStyleHidden_alturas_romberg; ?>"><span id="id_label_alturas_romberg"><?php echo $this->nm_new_label['alturas_romberg']; ?></span></TD>
    <TD class="scFormDataOdd css_alturas_romberg_line" id="hidden_field_data_alturas_romberg" style="<?php echo $sStyleHidden_alturas_romberg; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alturas_romberg_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alturas_romberg"]) &&  $this->nmgp_cmp_readonly["alturas_romberg"] == "on") { 

 if ("1" == $this->alturas_romberg) { $alturas_romberg_look = "Normal";} 
 if ("2" == $this->alturas_romberg) { $alturas_romberg_look = "Anormal";} 
?>
<input type="hidden" name="alturas_romberg" value="<?php echo $this->form_encode_input($alturas_romberg) . "\">" . $alturas_romberg_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->alturas_romberg) { $alturas_romberg_look = "Normal";} 
 if ("2" == $this->alturas_romberg) { $alturas_romberg_look = "Anormal";} 
?>
<span id="id_read_on_alturas_romberg"  class="css_alturas_romberg_line" style="<?php echo $sStyleReadLab_alturas_romberg; ?>"><?php echo $this->form_format_readonly("alturas_romberg", $this->form_encode_input($alturas_romberg_look)); ?></span><span id="id_read_off_alturas_romberg" class="css_read_off_alturas_romberg css_alturas_romberg_line" style="<?php echo $sStyleReadInp_alturas_romberg; ?>"><div id="idAjaxRadio_alturas_romberg" style="display: inline-block"  class="css_alturas_romberg_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_alturas_romberg_line"><?php $tempOptionId = "id-opt-alturas_romberg" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_romberg sc-ui-radio-alturas_romberg" type=radio name="alturas_romberg" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_romberg'][] = '1'; ?>
<?php  if ("1" == $this->alturas_romberg)  { echo " checked" ;} ?><?php  if (empty($this->alturas_romberg)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
  <TD class="scFormDataFontOdd css_alturas_romberg_line"><?php $tempOptionId = "id-opt-alturas_romberg" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_romberg sc-ui-radio-alturas_romberg" type=radio name="alturas_romberg" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_romberg'][] = '2'; ?>
<?php  if ("2" == $this->alturas_romberg)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alturas_romberg_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alturas_romberg_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alturas_dedonariz']))
    {
        $this->nm_new_label['alturas_dedonariz'] = "Prueba Dedo Nariz";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alturas_dedonariz = $this->alturas_dedonariz;
   $sStyleHidden_alturas_dedonariz = '';
   if (isset($this->nmgp_cmp_hidden['alturas_dedonariz']) && $this->nmgp_cmp_hidden['alturas_dedonariz'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alturas_dedonariz']);
       $sStyleHidden_alturas_dedonariz = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alturas_dedonariz = 'display: none;';
   $sStyleReadInp_alturas_dedonariz = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alturas_dedonariz']) && $this->nmgp_cmp_readonly['alturas_dedonariz'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alturas_dedonariz']);
       $sStyleReadLab_alturas_dedonariz = '';
       $sStyleReadInp_alturas_dedonariz = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alturas_dedonariz']) && $this->nmgp_cmp_hidden['alturas_dedonariz'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alturas_dedonariz" value="<?php echo $this->form_encode_input($alturas_dedonariz) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_alturas_dedonariz_label" id="hidden_field_label_alturas_dedonariz" style="<?php echo $sStyleHidden_alturas_dedonariz; ?>"><span id="id_label_alturas_dedonariz"><?php echo $this->nm_new_label['alturas_dedonariz']; ?></span></TD>
    <TD class="scFormDataOdd css_alturas_dedonariz_line" id="hidden_field_data_alturas_dedonariz" style="<?php echo $sStyleHidden_alturas_dedonariz; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alturas_dedonariz_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alturas_dedonariz"]) &&  $this->nmgp_cmp_readonly["alturas_dedonariz"] == "on") { 

 if ("1" == $this->alturas_dedonariz) { $alturas_dedonariz_look = "Normal";} 
 if ("2" == $this->alturas_dedonariz) { $alturas_dedonariz_look = "Anormal";} 
?>
<input type="hidden" name="alturas_dedonariz" value="<?php echo $this->form_encode_input($alturas_dedonariz) . "\">" . $alturas_dedonariz_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->alturas_dedonariz) { $alturas_dedonariz_look = "Normal";} 
 if ("2" == $this->alturas_dedonariz) { $alturas_dedonariz_look = "Anormal";} 
?>
<span id="id_read_on_alturas_dedonariz"  class="css_alturas_dedonariz_line" style="<?php echo $sStyleReadLab_alturas_dedonariz; ?>"><?php echo $this->form_format_readonly("alturas_dedonariz", $this->form_encode_input($alturas_dedonariz_look)); ?></span><span id="id_read_off_alturas_dedonariz" class="css_read_off_alturas_dedonariz css_alturas_dedonariz_line" style="<?php echo $sStyleReadInp_alturas_dedonariz; ?>"><div id="idAjaxRadio_alturas_dedonariz" style="display: inline-block"  class="css_alturas_dedonariz_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_alturas_dedonariz_line"><?php $tempOptionId = "id-opt-alturas_dedonariz" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_dedonariz sc-ui-radio-alturas_dedonariz" type=radio name="alturas_dedonariz" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_dedonariz'][] = '1'; ?>
<?php  if ("1" == $this->alturas_dedonariz)  { echo " checked" ;} ?><?php  if (empty($this->alturas_dedonariz)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
  <TD class="scFormDataFontOdd css_alturas_dedonariz_line"><?php $tempOptionId = "id-opt-alturas_dedonariz" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_dedonariz sc-ui-radio-alturas_dedonariz" type=radio name="alturas_dedonariz" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_dedonariz'][] = '2'; ?>
<?php  if ("2" == $this->alturas_dedonariz)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alturas_dedonariz_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alturas_dedonariz_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alturas_marchaciegas']))
    {
        $this->nm_new_label['alturas_marchaciegas'] = "Marcha a Ciegas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alturas_marchaciegas = $this->alturas_marchaciegas;
   $sStyleHidden_alturas_marchaciegas = '';
   if (isset($this->nmgp_cmp_hidden['alturas_marchaciegas']) && $this->nmgp_cmp_hidden['alturas_marchaciegas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alturas_marchaciegas']);
       $sStyleHidden_alturas_marchaciegas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alturas_marchaciegas = 'display: none;';
   $sStyleReadInp_alturas_marchaciegas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alturas_marchaciegas']) && $this->nmgp_cmp_readonly['alturas_marchaciegas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alturas_marchaciegas']);
       $sStyleReadLab_alturas_marchaciegas = '';
       $sStyleReadInp_alturas_marchaciegas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alturas_marchaciegas']) && $this->nmgp_cmp_hidden['alturas_marchaciegas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alturas_marchaciegas" value="<?php echo $this->form_encode_input($alturas_marchaciegas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_alturas_marchaciegas_label" id="hidden_field_label_alturas_marchaciegas" style="<?php echo $sStyleHidden_alturas_marchaciegas; ?>"><span id="id_label_alturas_marchaciegas"><?php echo $this->nm_new_label['alturas_marchaciegas']; ?></span></TD>
    <TD class="scFormDataOdd css_alturas_marchaciegas_line" id="hidden_field_data_alturas_marchaciegas" style="<?php echo $sStyleHidden_alturas_marchaciegas; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alturas_marchaciegas_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alturas_marchaciegas"]) &&  $this->nmgp_cmp_readonly["alturas_marchaciegas"] == "on") { 

 if ("1" == $this->alturas_marchaciegas) { $alturas_marchaciegas_look = "Normal";} 
 if ("2" == $this->alturas_marchaciegas) { $alturas_marchaciegas_look = "Anormal";} 
?>
<input type="hidden" name="alturas_marchaciegas" value="<?php echo $this->form_encode_input($alturas_marchaciegas) . "\">" . $alturas_marchaciegas_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->alturas_marchaciegas) { $alturas_marchaciegas_look = "Normal";} 
 if ("2" == $this->alturas_marchaciegas) { $alturas_marchaciegas_look = "Anormal";} 
?>
<span id="id_read_on_alturas_marchaciegas"  class="css_alturas_marchaciegas_line" style="<?php echo $sStyleReadLab_alturas_marchaciegas; ?>"><?php echo $this->form_format_readonly("alturas_marchaciegas", $this->form_encode_input($alturas_marchaciegas_look)); ?></span><span id="id_read_off_alturas_marchaciegas" class="css_read_off_alturas_marchaciegas css_alturas_marchaciegas_line" style="<?php echo $sStyleReadInp_alturas_marchaciegas; ?>"><div id="idAjaxRadio_alturas_marchaciegas" style="display: inline-block"  class="css_alturas_marchaciegas_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_alturas_marchaciegas_line"><?php $tempOptionId = "id-opt-alturas_marchaciegas" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_marchaciegas sc-ui-radio-alturas_marchaciegas" type=radio name="alturas_marchaciegas" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_marchaciegas'][] = '1'; ?>
<?php  if ("1" == $this->alturas_marchaciegas)  { echo " checked" ;} ?><?php  if (empty($this->alturas_marchaciegas)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
  <TD class="scFormDataFontOdd css_alturas_marchaciegas_line"><?php $tempOptionId = "id-opt-alturas_marchaciegas" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_marchaciegas sc-ui-radio-alturas_marchaciegas" type=radio name="alturas_marchaciegas" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_marchaciegas'][] = '2'; ?>
<?php  if ("2" == $this->alturas_marchaciegas)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alturas_marchaciegas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alturas_marchaciegas_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alturas_escalones']))
    {
        $this->nm_new_label['alturas_escalones'] = "Subida de Escalones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alturas_escalones = $this->alturas_escalones;
   $sStyleHidden_alturas_escalones = '';
   if (isset($this->nmgp_cmp_hidden['alturas_escalones']) && $this->nmgp_cmp_hidden['alturas_escalones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alturas_escalones']);
       $sStyleHidden_alturas_escalones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alturas_escalones = 'display: none;';
   $sStyleReadInp_alturas_escalones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alturas_escalones']) && $this->nmgp_cmp_readonly['alturas_escalones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alturas_escalones']);
       $sStyleReadLab_alturas_escalones = '';
       $sStyleReadInp_alturas_escalones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alturas_escalones']) && $this->nmgp_cmp_hidden['alturas_escalones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alturas_escalones" value="<?php echo $this->form_encode_input($alturas_escalones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_alturas_escalones_label" id="hidden_field_label_alturas_escalones" style="<?php echo $sStyleHidden_alturas_escalones; ?>"><span id="id_label_alturas_escalones"><?php echo $this->nm_new_label['alturas_escalones']; ?></span></TD>
    <TD class="scFormDataOdd css_alturas_escalones_line" id="hidden_field_data_alturas_escalones" style="<?php echo $sStyleHidden_alturas_escalones; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alturas_escalones_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alturas_escalones"]) &&  $this->nmgp_cmp_readonly["alturas_escalones"] == "on") { 

 if ("1" == $this->alturas_escalones) { $alturas_escalones_look = "Normal";} 
 if ("2" == $this->alturas_escalones) { $alturas_escalones_look = "Anormal";} 
?>
<input type="hidden" name="alturas_escalones" value="<?php echo $this->form_encode_input($alturas_escalones) . "\">" . $alturas_escalones_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->alturas_escalones) { $alturas_escalones_look = "Normal";} 
 if ("2" == $this->alturas_escalones) { $alturas_escalones_look = "Anormal";} 
?>
<span id="id_read_on_alturas_escalones"  class="css_alturas_escalones_line" style="<?php echo $sStyleReadLab_alturas_escalones; ?>"><?php echo $this->form_format_readonly("alturas_escalones", $this->form_encode_input($alturas_escalones_look)); ?></span><span id="id_read_off_alturas_escalones" class="css_read_off_alturas_escalones css_alturas_escalones_line" style="<?php echo $sStyleReadInp_alturas_escalones; ?>"><div id="idAjaxRadio_alturas_escalones" style="display: inline-block"  class="css_alturas_escalones_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_alturas_escalones_line"><?php $tempOptionId = "id-opt-alturas_escalones" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_escalones sc-ui-radio-alturas_escalones" type=radio name="alturas_escalones" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_escalones'][] = '1'; ?>
<?php  if ("1" == $this->alturas_escalones)  { echo " checked" ;} ?><?php  if (empty($this->alturas_escalones)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Normal</label></TD>
  <TD class="scFormDataFontOdd css_alturas_escalones_line"><?php $tempOptionId = "id-opt-alturas_escalones" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-alturas_escalones sc-ui-radio-alturas_escalones" type=radio name="alturas_escalones" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_examen_fisico']['Lookup_alturas_escalones'][] = '2'; ?>
<?php  if ("2" == $this->alturas_escalones)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">Anormal</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alturas_escalones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alturas_escalones_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['alturas_observaciones']))
    {
        $this->nm_new_label['alturas_observaciones'] = "Observaciones";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alturas_observaciones = $this->alturas_observaciones;
   $sStyleHidden_alturas_observaciones = '';
   if (isset($this->nmgp_cmp_hidden['alturas_observaciones']) && $this->nmgp_cmp_hidden['alturas_observaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alturas_observaciones']);
       $sStyleHidden_alturas_observaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alturas_observaciones = 'display: none;';
   $sStyleReadInp_alturas_observaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alturas_observaciones']) && $this->nmgp_cmp_readonly['alturas_observaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alturas_observaciones']);
       $sStyleReadLab_alturas_observaciones = '';
       $sStyleReadInp_alturas_observaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alturas_observaciones']) && $this->nmgp_cmp_hidden['alturas_observaciones'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="alturas_observaciones" value="<?php echo $this->form_encode_input($alturas_observaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_alturas_observaciones_label" id="hidden_field_label_alturas_observaciones" style="<?php echo $sStyleHidden_alturas_observaciones; ?>"><span id="id_label_alturas_observaciones"><?php echo $this->nm_new_label['alturas_observaciones']; ?></span></TD>
    <TD class="scFormDataOdd css_alturas_observaciones_line" id="hidden_field_data_alturas_observaciones" style="<?php echo $sStyleHidden_alturas_observaciones; ?>"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alturas_observaciones_line" style="vertical-align: top;padding: 0px">
<?php
$alturas_observaciones_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($alturas_observaciones));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alturas_observaciones"]) &&  $this->nmgp_cmp_readonly["alturas_observaciones"] == "on") { 

 ?>
<input type="hidden" name="alturas_observaciones" value="<?php echo $this->form_encode_input($alturas_observaciones) . "\">" . $alturas_observaciones_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_alturas_observaciones" class="sc-ui-readonly-alturas_observaciones css_alturas_observaciones_line" style="<?php echo $sStyleReadLab_alturas_observaciones; ?>"><?php echo $this->form_format_readonly("alturas_observaciones", $this->form_encode_input($alturas_observaciones_val)); ?></span><span id="id_read_off_alturas_observaciones" class="css_read_off_alturas_observaciones<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_alturas_observaciones; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_alturas_observaciones_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="alturas_observaciones" id="id_sc_field_alturas_observaciones" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $alturas_observaciones; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alturas_observaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alturas_observaciones_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
