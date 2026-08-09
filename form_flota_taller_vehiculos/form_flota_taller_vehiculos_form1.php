<div id="form_flota_taller_vehiculos_form1" style='<?php echo ($this->tabCssClass["form_flota_taller_vehiculos_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['latoneria']))
    {
        $this->nm_new_label['latoneria'] = "Latoneria";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $latoneria = $this->latoneria;
   $sStyleHidden_latoneria = '';
   if (isset($this->nmgp_cmp_hidden['latoneria']) && $this->nmgp_cmp_hidden['latoneria'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['latoneria']);
       $sStyleHidden_latoneria = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_latoneria = 'display: none;';
   $sStyleReadInp_latoneria = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['latoneria']) && $this->nmgp_cmp_readonly['latoneria'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['latoneria']);
       $sStyleReadLab_latoneria = '';
       $sStyleReadInp_latoneria = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['latoneria']) && $this->nmgp_cmp_hidden['latoneria'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="latoneria" value="<?php echo $this->form_encode_input($latoneria) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_latoneria_label" id="hidden_field_label_latoneria" style="<?php echo $sStyleHidden_latoneria; ?>"><span id="id_label_latoneria"><?php echo $this->nm_new_label['latoneria']; ?></span></TD>
    <TD class="scFormDataOdd css_latoneria_line" id="hidden_field_data_latoneria" style="<?php echo $sStyleHidden_latoneria; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_latoneria_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["latoneria"]) &&  $this->nmgp_cmp_readonly["latoneria"] == "on") { 

 if ("1" == $this->latoneria) { $latoneria_look = "Bueno";} 
 if ("2" == $this->latoneria) { $latoneria_look = "Regular";} 
 if ("3" == $this->latoneria) { $latoneria_look = "Malo";} 
?>
<input type="hidden" name="latoneria" value="<?php echo $this->form_encode_input($latoneria) . "\">" . $latoneria_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->latoneria) { $latoneria_look = "Bueno";} 
 if ("2" == $this->latoneria) { $latoneria_look = "Regular";} 
 if ("3" == $this->latoneria) { $latoneria_look = "Malo";} 
?>
<span id="id_read_on_latoneria"  class="css_latoneria_line" style="<?php echo $sStyleReadLab_latoneria; ?>"><?php echo $this->form_encode_input($latoneria_look); ?></span><span id="id_read_off_latoneria" class="css_read_off_latoneria css_latoneria_line" style="<?php echo $sStyleReadInp_latoneria; ?>"><div id="idAjaxRadio_latoneria" style="display: inline-block"  class="css_latoneria_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_latoneria_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-latoneria" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-latoneria sc-ui-radio-latoneria" type=radio name="latoneria" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_latoneria'][] = '1'; ?>
<?php  if ("1" == $this->latoneria)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_latoneria_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-latoneria" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-latoneria sc-ui-radio-latoneria" type=radio name="latoneria" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_latoneria'][] = '2'; ?>
<?php  if ("2" == $this->latoneria)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_latoneria_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-latoneria" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-latoneria sc-ui-radio-latoneria" type=radio name="latoneria" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_latoneria'][] = '3'; ?>
<?php  if ("3" == $this->latoneria)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_latoneria_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_latoneria_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pintura']))
    {
        $this->nm_new_label['pintura'] = "Pintura";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pintura = $this->pintura;
   $sStyleHidden_pintura = '';
   if (isset($this->nmgp_cmp_hidden['pintura']) && $this->nmgp_cmp_hidden['pintura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pintura']);
       $sStyleHidden_pintura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pintura = 'display: none;';
   $sStyleReadInp_pintura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pintura']) && $this->nmgp_cmp_readonly['pintura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pintura']);
       $sStyleReadLab_pintura = '';
       $sStyleReadInp_pintura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pintura']) && $this->nmgp_cmp_hidden['pintura'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pintura" value="<?php echo $this->form_encode_input($pintura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_pintura_label" id="hidden_field_label_pintura" style="<?php echo $sStyleHidden_pintura; ?>"><span id="id_label_pintura"><?php echo $this->nm_new_label['pintura']; ?></span></TD>
    <TD class="scFormDataOdd css_pintura_line" id="hidden_field_data_pintura" style="<?php echo $sStyleHidden_pintura; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pintura_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pintura"]) &&  $this->nmgp_cmp_readonly["pintura"] == "on") { 

 if ("1" == $this->pintura) { $pintura_look = "Bueno";} 
 if ("2" == $this->pintura) { $pintura_look = "Regular";} 
 if ("3" == $this->pintura) { $pintura_look = "Malo";} 
?>
<input type="hidden" name="pintura" value="<?php echo $this->form_encode_input($pintura) . "\">" . $pintura_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->pintura) { $pintura_look = "Bueno";} 
 if ("2" == $this->pintura) { $pintura_look = "Regular";} 
 if ("3" == $this->pintura) { $pintura_look = "Malo";} 
?>
<span id="id_read_on_pintura"  class="css_pintura_line" style="<?php echo $sStyleReadLab_pintura; ?>"><?php echo $this->form_encode_input($pintura_look); ?></span><span id="id_read_off_pintura" class="css_read_off_pintura css_pintura_line" style="<?php echo $sStyleReadInp_pintura; ?>"><div id="idAjaxRadio_pintura" style="display: inline-block"  class="css_pintura_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pintura_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-pintura" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-pintura sc-ui-radio-pintura" type=radio name="pintura" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_pintura'][] = '1'; ?>
<?php  if ("1" == $this->pintura)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_pintura_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-pintura" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-pintura sc-ui-radio-pintura" type=radio name="pintura" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_pintura'][] = '2'; ?>
<?php  if ("2" == $this->pintura)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_pintura_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-pintura" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-pintura sc-ui-radio-pintura" type=radio name="pintura" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_pintura'][] = '3'; ?>
<?php  if ("3" == $this->pintura)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pintura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pintura_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['luces']))
    {
        $this->nm_new_label['luces'] = "Luces";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $luces = $this->luces;
   $sStyleHidden_luces = '';
   if (isset($this->nmgp_cmp_hidden['luces']) && $this->nmgp_cmp_hidden['luces'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['luces']);
       $sStyleHidden_luces = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_luces = 'display: none;';
   $sStyleReadInp_luces = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['luces']) && $this->nmgp_cmp_readonly['luces'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['luces']);
       $sStyleReadLab_luces = '';
       $sStyleReadInp_luces = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['luces']) && $this->nmgp_cmp_hidden['luces'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="luces" value="<?php echo $this->form_encode_input($luces) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_luces_label" id="hidden_field_label_luces" style="<?php echo $sStyleHidden_luces; ?>"><span id="id_label_luces"><?php echo $this->nm_new_label['luces']; ?></span></TD>
    <TD class="scFormDataOdd css_luces_line" id="hidden_field_data_luces" style="<?php echo $sStyleHidden_luces; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_luces_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["luces"]) &&  $this->nmgp_cmp_readonly["luces"] == "on") { 

 if ("1" == $this->luces) { $luces_look = "Bueno";} 
 if ("2" == $this->luces) { $luces_look = "Regular";} 
 if ("3" == $this->luces) { $luces_look = "Malo";} 
?>
<input type="hidden" name="luces" value="<?php echo $this->form_encode_input($luces) . "\">" . $luces_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->luces) { $luces_look = "Bueno";} 
 if ("2" == $this->luces) { $luces_look = "Regular";} 
 if ("3" == $this->luces) { $luces_look = "Malo";} 
?>
<span id="id_read_on_luces"  class="css_luces_line" style="<?php echo $sStyleReadLab_luces; ?>"><?php echo $this->form_encode_input($luces_look); ?></span><span id="id_read_off_luces" class="css_read_off_luces css_luces_line" style="<?php echo $sStyleReadInp_luces; ?>"><div id="idAjaxRadio_luces" style="display: inline-block"  class="css_luces_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_luces_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-luces" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-luces sc-ui-radio-luces" type=radio name="luces" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_luces'][] = '1'; ?>
<?php  if ("1" == $this->luces)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_luces_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-luces" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-luces sc-ui-radio-luces" type=radio name="luces" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_luces'][] = '2'; ?>
<?php  if ("2" == $this->luces)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_luces_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-luces" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-luces sc-ui-radio-luces" type=radio name="luces" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_luces'][] = '3'; ?>
<?php  if ("3" == $this->luces)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_luces_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_luces_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llantas']))
    {
        $this->nm_new_label['llantas'] = "Llantas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llantas = $this->llantas;
   $sStyleHidden_llantas = '';
   if (isset($this->nmgp_cmp_hidden['llantas']) && $this->nmgp_cmp_hidden['llantas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llantas']);
       $sStyleHidden_llantas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llantas = 'display: none;';
   $sStyleReadInp_llantas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llantas']) && $this->nmgp_cmp_readonly['llantas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llantas']);
       $sStyleReadLab_llantas = '';
       $sStyleReadInp_llantas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llantas']) && $this->nmgp_cmp_hidden['llantas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llantas" value="<?php echo $this->form_encode_input($llantas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_llantas_label" id="hidden_field_label_llantas" style="<?php echo $sStyleHidden_llantas; ?>"><span id="id_label_llantas"><?php echo $this->nm_new_label['llantas']; ?></span></TD>
    <TD class="scFormDataOdd css_llantas_line" id="hidden_field_data_llantas" style="<?php echo $sStyleHidden_llantas; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llantas_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llantas"]) &&  $this->nmgp_cmp_readonly["llantas"] == "on") { 

 if ("1" == $this->llantas) { $llantas_look = "Bueno";} 
 if ("2" == $this->llantas) { $llantas_look = "Regular";} 
 if ("3" == $this->llantas) { $llantas_look = "Malo";} 
?>
<input type="hidden" name="llantas" value="<?php echo $this->form_encode_input($llantas) . "\">" . $llantas_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->llantas) { $llantas_look = "Bueno";} 
 if ("2" == $this->llantas) { $llantas_look = "Regular";} 
 if ("3" == $this->llantas) { $llantas_look = "Malo";} 
?>
<span id="id_read_on_llantas"  class="css_llantas_line" style="<?php echo $sStyleReadLab_llantas; ?>"><?php echo $this->form_encode_input($llantas_look); ?></span><span id="id_read_off_llantas" class="css_read_off_llantas css_llantas_line" style="<?php echo $sStyleReadInp_llantas; ?>"><div id="idAjaxRadio_llantas" style="display: inline-block"  class="css_llantas_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llantas_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas sc-ui-radio-llantas" type=radio name="llantas" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas'][] = '1'; ?>
<?php  if ("1" == $this->llantas)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_llantas_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas sc-ui-radio-llantas" type=radio name="llantas" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas'][] = '2'; ?>
<?php  if ("2" == $this->llantas)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_llantas_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas sc-ui-radio-llantas" type=radio name="llantas" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas'][] = '3'; ?>
<?php  if ("3" == $this->llantas)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llantas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llantas_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['llantas_repuesto']))
    {
        $this->nm_new_label['llantas_repuesto'] = "Llantas Repuesto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $llantas_repuesto = $this->llantas_repuesto;
   $sStyleHidden_llantas_repuesto = '';
   if (isset($this->nmgp_cmp_hidden['llantas_repuesto']) && $this->nmgp_cmp_hidden['llantas_repuesto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['llantas_repuesto']);
       $sStyleHidden_llantas_repuesto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_llantas_repuesto = 'display: none;';
   $sStyleReadInp_llantas_repuesto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['llantas_repuesto']) && $this->nmgp_cmp_readonly['llantas_repuesto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['llantas_repuesto']);
       $sStyleReadLab_llantas_repuesto = '';
       $sStyleReadInp_llantas_repuesto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['llantas_repuesto']) && $this->nmgp_cmp_hidden['llantas_repuesto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="llantas_repuesto" value="<?php echo $this->form_encode_input($llantas_repuesto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_llantas_repuesto_label" id="hidden_field_label_llantas_repuesto" style="<?php echo $sStyleHidden_llantas_repuesto; ?>"><span id="id_label_llantas_repuesto"><?php echo $this->nm_new_label['llantas_repuesto']; ?></span></TD>
    <TD class="scFormDataOdd css_llantas_repuesto_line" id="hidden_field_data_llantas_repuesto" style="<?php echo $sStyleHidden_llantas_repuesto; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_llantas_repuesto_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["llantas_repuesto"]) &&  $this->nmgp_cmp_readonly["llantas_repuesto"] == "on") { 

 if ("1" == $this->llantas_repuesto) { $llantas_repuesto_look = "Bueno";} 
 if ("2" == $this->llantas_repuesto) { $llantas_repuesto_look = "Regular";} 
 if ("3" == $this->llantas_repuesto) { $llantas_repuesto_look = "Malo";} 
?>
<input type="hidden" name="llantas_repuesto" value="<?php echo $this->form_encode_input($llantas_repuesto) . "\">" . $llantas_repuesto_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->llantas_repuesto) { $llantas_repuesto_look = "Bueno";} 
 if ("2" == $this->llantas_repuesto) { $llantas_repuesto_look = "Regular";} 
 if ("3" == $this->llantas_repuesto) { $llantas_repuesto_look = "Malo";} 
?>
<span id="id_read_on_llantas_repuesto"  class="css_llantas_repuesto_line" style="<?php echo $sStyleReadLab_llantas_repuesto; ?>"><?php echo $this->form_encode_input($llantas_repuesto_look); ?></span><span id="id_read_off_llantas_repuesto" class="css_read_off_llantas_repuesto css_llantas_repuesto_line" style="<?php echo $sStyleReadInp_llantas_repuesto; ?>"><div id="idAjaxRadio_llantas_repuesto" style="display: inline-block"  class="css_llantas_repuesto_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_llantas_repuesto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas_repuesto" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas_repuesto sc-ui-radio-llantas_repuesto" type=radio name="llantas_repuesto" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas_repuesto'][] = '1'; ?>
<?php  if ("1" == $this->llantas_repuesto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_llantas_repuesto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas_repuesto" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas_repuesto sc-ui-radio-llantas_repuesto" type=radio name="llantas_repuesto" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas_repuesto'][] = '2'; ?>
<?php  if ("2" == $this->llantas_repuesto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_llantas_repuesto_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-llantas_repuesto" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-llantas_repuesto sc-ui-radio-llantas_repuesto" type=radio name="llantas_repuesto" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_llantas_repuesto'][] = '3'; ?>
<?php  if ("3" == $this->llantas_repuesto)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_llantas_repuesto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_llantas_repuesto_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vidrios']))
    {
        $this->nm_new_label['vidrios'] = "Vidrios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vidrios = $this->vidrios;
   $sStyleHidden_vidrios = '';
   if (isset($this->nmgp_cmp_hidden['vidrios']) && $this->nmgp_cmp_hidden['vidrios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vidrios']);
       $sStyleHidden_vidrios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vidrios = 'display: none;';
   $sStyleReadInp_vidrios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vidrios']) && $this->nmgp_cmp_readonly['vidrios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vidrios']);
       $sStyleReadLab_vidrios = '';
       $sStyleReadInp_vidrios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vidrios']) && $this->nmgp_cmp_hidden['vidrios'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vidrios" value="<?php echo $this->form_encode_input($vidrios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_vidrios_label" id="hidden_field_label_vidrios" style="<?php echo $sStyleHidden_vidrios; ?>"><span id="id_label_vidrios"><?php echo $this->nm_new_label['vidrios']; ?></span></TD>
    <TD class="scFormDataOdd css_vidrios_line" id="hidden_field_data_vidrios" style="<?php echo $sStyleHidden_vidrios; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vidrios_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vidrios"]) &&  $this->nmgp_cmp_readonly["vidrios"] == "on") { 

 if ("1" == $this->vidrios) { $vidrios_look = "Bueno";} 
 if ("2" == $this->vidrios) { $vidrios_look = "Regular";} 
 if ("3" == $this->vidrios) { $vidrios_look = "Malo";} 
?>
<input type="hidden" name="vidrios" value="<?php echo $this->form_encode_input($vidrios) . "\">" . $vidrios_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->vidrios) { $vidrios_look = "Bueno";} 
 if ("2" == $this->vidrios) { $vidrios_look = "Regular";} 
 if ("3" == $this->vidrios) { $vidrios_look = "Malo";} 
?>
<span id="id_read_on_vidrios"  class="css_vidrios_line" style="<?php echo $sStyleReadLab_vidrios; ?>"><?php echo $this->form_encode_input($vidrios_look); ?></span><span id="id_read_off_vidrios" class="css_read_off_vidrios css_vidrios_line" style="<?php echo $sStyleReadInp_vidrios; ?>"><div id="idAjaxRadio_vidrios" style="display: inline-block"  class="css_vidrios_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_vidrios_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-vidrios" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-vidrios sc-ui-radio-vidrios" type=radio name="vidrios" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_vidrios'][] = '1'; ?>
<?php  if ("1" == $this->vidrios)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_vidrios_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-vidrios" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-vidrios sc-ui-radio-vidrios" type=radio name="vidrios" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_vidrios'][] = '2'; ?>
<?php  if ("2" == $this->vidrios)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_vidrios_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-vidrios" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-vidrios sc-ui-radio-vidrios" type=radio name="vidrios" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_vidrios'][] = '3'; ?>
<?php  if ("3" == $this->vidrios)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vidrios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vidrios_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['espejos']))
    {
        $this->nm_new_label['espejos'] = "Espejos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $espejos = $this->espejos;
   $sStyleHidden_espejos = '';
   if (isset($this->nmgp_cmp_hidden['espejos']) && $this->nmgp_cmp_hidden['espejos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['espejos']);
       $sStyleHidden_espejos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_espejos = 'display: none;';
   $sStyleReadInp_espejos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['espejos']) && $this->nmgp_cmp_readonly['espejos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['espejos']);
       $sStyleReadLab_espejos = '';
       $sStyleReadInp_espejos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['espejos']) && $this->nmgp_cmp_hidden['espejos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="espejos" value="<?php echo $this->form_encode_input($espejos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_espejos_label" id="hidden_field_label_espejos" style="<?php echo $sStyleHidden_espejos; ?>"><span id="id_label_espejos"><?php echo $this->nm_new_label['espejos']; ?></span></TD>
    <TD class="scFormDataOdd css_espejos_line" id="hidden_field_data_espejos" style="<?php echo $sStyleHidden_espejos; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_espejos_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["espejos"]) &&  $this->nmgp_cmp_readonly["espejos"] == "on") { 

 if ("1" == $this->espejos) { $espejos_look = "Bueno";} 
 if ("2" == $this->espejos) { $espejos_look = "Regular";} 
 if ("3" == $this->espejos) { $espejos_look = "Malo";} 
?>
<input type="hidden" name="espejos" value="<?php echo $this->form_encode_input($espejos) . "\">" . $espejos_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->espejos) { $espejos_look = "Bueno";} 
 if ("2" == $this->espejos) { $espejos_look = "Regular";} 
 if ("3" == $this->espejos) { $espejos_look = "Malo";} 
?>
<span id="id_read_on_espejos"  class="css_espejos_line" style="<?php echo $sStyleReadLab_espejos; ?>"><?php echo $this->form_encode_input($espejos_look); ?></span><span id="id_read_off_espejos" class="css_read_off_espejos css_espejos_line" style="<?php echo $sStyleReadInp_espejos; ?>"><div id="idAjaxRadio_espejos" style="display: inline-block"  class="css_espejos_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_espejos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-espejos" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-espejos sc-ui-radio-espejos" type=radio name="espejos" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_espejos'][] = '1'; ?>
<?php  if ("1" == $this->espejos)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Bueno</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_espejos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-espejos" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-espejos sc-ui-radio-espejos" type=radio name="espejos" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_espejos'][] = '2'; ?>
<?php  if ("2" == $this->espejos)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Regular</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_espejos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-espejos" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-espejos sc-ui-radio-espejos" type=radio name="espejos" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos']['Lookup_espejos'][] = '3'; ?>
<?php  if ("3" == $this->espejos)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Malo</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_espejos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_espejos_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['observacion_estado']))
    {
        $this->nm_new_label['observacion_estado'] = "Observaciones adicionales";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $observacion_estado = $this->observacion_estado;
   $sStyleHidden_observacion_estado = '';
   if (isset($this->nmgp_cmp_hidden['observacion_estado']) && $this->nmgp_cmp_hidden['observacion_estado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['observacion_estado']);
       $sStyleHidden_observacion_estado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_observacion_estado = 'display: none;';
   $sStyleReadInp_observacion_estado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['observacion_estado']) && $this->nmgp_cmp_readonly['observacion_estado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['observacion_estado']);
       $sStyleReadLab_observacion_estado = '';
       $sStyleReadInp_observacion_estado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['observacion_estado']) && $this->nmgp_cmp_hidden['observacion_estado'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="observacion_estado" value="<?php echo $this->form_encode_input($observacion_estado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormLabelOdd scUiLabelWidthFix css_observacion_estado_label" id="hidden_field_label_observacion_estado" style="<?php echo $sStyleHidden_observacion_estado; ?>"><span id="id_label_observacion_estado"><?php echo $this->nm_new_label['observacion_estado']; ?></span></TD>
    <TD class="scFormDataOdd css_observacion_estado_line" id="hidden_field_data_observacion_estado" style="<?php echo $sStyleHidden_observacion_estado; ?>vertical-align: top;"><table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_observacion_estado_line" style="vertical-align: top;padding: 0px">
<?php
$observacion_estado_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($observacion_estado));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["observacion_estado"]) &&  $this->nmgp_cmp_readonly["observacion_estado"] == "on") { 

 ?>
<input type="hidden" name="observacion_estado" value="<?php echo $this->form_encode_input($observacion_estado) . "\">" . $observacion_estado_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_observacion_estado" class="sc-ui-readonly-observacion_estado css_observacion_estado_line" style="<?php echo $sStyleReadLab_observacion_estado; ?>"><?php echo $this->form_encode_input($observacion_estado_val); ?></span><span id="id_read_off_observacion_estado" class="css_read_off_observacion_estado" style="white-space: nowrap;<?php echo $sStyleReadInp_observacion_estado; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_observacion_estado_obj" style="white-space: pre-wrap;" name="observacion_estado" id="id_sc_field_observacion_estado" rows="4" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion_estado; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_estado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_estado_text"></span></td></tr></table></td></tr></table></TD>
   <?php }?>

<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
