<div id="form_empleados_mob_form2" style='<?php echo ($this->tabCssClass["form_empleados_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pratica_deporte']))
   {
       $this->nm_new_label['pratica_deporte'] = "Practica Deporte";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pratica_deporte = $this->pratica_deporte;
   $sStyleHidden_pratica_deporte = '';
   if (isset($this->nmgp_cmp_hidden['pratica_deporte']) && $this->nmgp_cmp_hidden['pratica_deporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pratica_deporte']);
       $sStyleHidden_pratica_deporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pratica_deporte = 'display: none;';
   $sStyleReadInp_pratica_deporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pratica_deporte']) && $this->nmgp_cmp_readonly['pratica_deporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pratica_deporte']);
       $sStyleReadLab_pratica_deporte = '';
       $sStyleReadInp_pratica_deporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pratica_deporte']) && $this->nmgp_cmp_hidden['pratica_deporte'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pratica_deporte" value="<?php echo $this->form_encode_input($this->pratica_deporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pratica_deporte_line" id="hidden_field_data_pratica_deporte" style="<?php echo $sStyleHidden_pratica_deporte; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pratica_deporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pratica_deporte_label" style=""><span id="id_label_pratica_deporte"><?php echo $this->nm_new_label['pratica_deporte']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pratica_deporte"]) &&  $this->nmgp_cmp_readonly["pratica_deporte"] == "on") { 

$pratica_deporte_look = "";
 if ($this->pratica_deporte == "1") { $pratica_deporte_look .= "SI" ;} 
 if ($this->pratica_deporte == "2") { $pratica_deporte_look .= "NO" ;} 
 if (empty($pratica_deporte_look)) { $pratica_deporte_look = $this->pratica_deporte; }
?>
<input type="hidden" name="pratica_deporte" value="<?php echo $this->form_encode_input($pratica_deporte) . "\">" . $pratica_deporte_look . ""; ?>
<?php } else { ?>
<?php

$pratica_deporte_look = "";
 if ($this->pratica_deporte == "1") { $pratica_deporte_look .= "SI" ;} 
 if ($this->pratica_deporte == "2") { $pratica_deporte_look .= "NO" ;} 
 if (empty($pratica_deporte_look)) { $pratica_deporte_look = $this->pratica_deporte; }
?>
<span id="id_read_on_pratica_deporte" class="css_pratica_deporte_line"  style="<?php echo $sStyleReadLab_pratica_deporte; ?>"><?php echo $this->form_format_readonly("pratica_deporte", $this->form_encode_input($pratica_deporte_look)); ?></span><span id="id_read_off_pratica_deporte" class="css_read_off_pratica_deporte<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_pratica_deporte; ?>">
 <span id="idAjaxSelect_pratica_deporte" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_pratica_deporte_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pratica_deporte" name="pratica_deporte" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pratica_deporte'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->pratica_deporte == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pratica_deporte'][] = '1'; ?>
 <option  value="2" <?php  if ($this->pratica_deporte == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pratica_deporte'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pratica_deporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pratica_deporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cual_deporte']))
    {
        $this->nm_new_label['cual_deporte'] = "Cual Deporte";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cual_deporte = $this->cual_deporte;
   $sStyleHidden_cual_deporte = '';
   if (isset($this->nmgp_cmp_hidden['cual_deporte']) && $this->nmgp_cmp_hidden['cual_deporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cual_deporte']);
       $sStyleHidden_cual_deporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cual_deporte = 'display: none;';
   $sStyleReadInp_cual_deporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cual_deporte']) && $this->nmgp_cmp_readonly['cual_deporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cual_deporte']);
       $sStyleReadLab_cual_deporte = '';
       $sStyleReadInp_cual_deporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cual_deporte']) && $this->nmgp_cmp_hidden['cual_deporte'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cual_deporte" value="<?php echo $this->form_encode_input($cual_deporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cual_deporte_line" id="hidden_field_data_cual_deporte" style="<?php echo $sStyleHidden_cual_deporte; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cual_deporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cual_deporte_label" style=""><span id="id_label_cual_deporte"><?php echo $this->nm_new_label['cual_deporte']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cual_deporte"]) &&  $this->nmgp_cmp_readonly["cual_deporte"] == "on") { 

 ?>
<input type="hidden" name="cual_deporte" value="<?php echo $this->form_encode_input($cual_deporte) . "\">" . $cual_deporte . ""; ?>
<?php } else { ?>
<span id="id_read_on_cual_deporte" class="sc-ui-readonly-cual_deporte css_cual_deporte_line" style="<?php echo $sStyleReadLab_cual_deporte; ?>"><?php echo $this->form_format_readonly("cual_deporte", $this->form_encode_input($this->cual_deporte)); ?></span><span id="id_read_off_cual_deporte" class="css_read_off_cual_deporte<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cual_deporte; ?>">
 <input class="sc-js-input scFormObjectOdd css_cual_deporte_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cual_deporte" type=text name="cual_deporte" value="<?php echo $this->form_encode_input($cual_deporte) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=30"; } ?> maxlength=30 alt="{datatype: 'text', maxLength: 30, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cual_deporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cual_deporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['alergico']))
   {
       $this->nm_new_label['alergico'] = "Alergico";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $alergico = $this->alergico;
   $sStyleHidden_alergico = '';
   if (isset($this->nmgp_cmp_hidden['alergico']) && $this->nmgp_cmp_hidden['alergico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['alergico']);
       $sStyleHidden_alergico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_alergico = 'display: none;';
   $sStyleReadInp_alergico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['alergico']) && $this->nmgp_cmp_readonly['alergico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['alergico']);
       $sStyleReadLab_alergico = '';
       $sStyleReadInp_alergico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['alergico']) && $this->nmgp_cmp_hidden['alergico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="alergico" value="<?php echo $this->form_encode_input($this->alergico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_alergico_line" id="hidden_field_data_alergico" style="<?php echo $sStyleHidden_alergico; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_alergico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_alergico_label" style=""><span id="id_label_alergico"><?php echo $this->nm_new_label['alergico']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["alergico"]) &&  $this->nmgp_cmp_readonly["alergico"] == "on") { 

$alergico_look = "";
 if ($this->alergico == "1") { $alergico_look .= "SI" ;} 
 if ($this->alergico == "2") { $alergico_look .= "NO" ;} 
 if (empty($alergico_look)) { $alergico_look = $this->alergico; }
?>
<input type="hidden" name="alergico" value="<?php echo $this->form_encode_input($alergico) . "\">" . $alergico_look . ""; ?>
<?php } else { ?>
<?php

$alergico_look = "";
 if ($this->alergico == "1") { $alergico_look .= "SI" ;} 
 if ($this->alergico == "2") { $alergico_look .= "NO" ;} 
 if (empty($alergico_look)) { $alergico_look = $this->alergico; }
?>
<span id="id_read_on_alergico" class="css_alergico_line"  style="<?php echo $sStyleReadLab_alergico; ?>"><?php echo $this->form_format_readonly("alergico", $this->form_encode_input($alergico_look)); ?></span><span id="id_read_off_alergico" class="css_read_off_alergico<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_alergico; ?>">
 <span id="idAjaxSelect_alergico" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_alergico_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_alergico" name="alergico" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_alergico'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->alergico == "1") { echo " selected" ;} ?>>SI</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_alergico'][] = '1'; ?>
 <option  value="2" <?php  if ($this->alergico == "2") { echo " selected" ;} ?>>NO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_alergico'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_alergico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_alergico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nombre_alergia']))
    {
        $this->nm_new_label['nombre_alergia'] = "Nombre Alergia";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nombre_alergia = $this->nombre_alergia;
   $sStyleHidden_nombre_alergia = '';
   if (isset($this->nmgp_cmp_hidden['nombre_alergia']) && $this->nmgp_cmp_hidden['nombre_alergia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nombre_alergia']);
       $sStyleHidden_nombre_alergia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nombre_alergia = 'display: none;';
   $sStyleReadInp_nombre_alergia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nombre_alergia']) && $this->nmgp_cmp_readonly['nombre_alergia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nombre_alergia']);
       $sStyleReadLab_nombre_alergia = '';
       $sStyleReadInp_nombre_alergia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nombre_alergia']) && $this->nmgp_cmp_hidden['nombre_alergia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nombre_alergia" value="<?php echo $this->form_encode_input($nombre_alergia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nombre_alergia_line" id="hidden_field_data_nombre_alergia" style="<?php echo $sStyleHidden_nombre_alergia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nombre_alergia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nombre_alergia_label" style=""><span id="id_label_nombre_alergia"><?php echo $this->nm_new_label['nombre_alergia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nombre_alergia"]) &&  $this->nmgp_cmp_readonly["nombre_alergia"] == "on") { 

 ?>
<input type="hidden" name="nombre_alergia" value="<?php echo $this->form_encode_input($nombre_alergia) . "\">" . $nombre_alergia . ""; ?>
<?php } else { ?>
<span id="id_read_on_nombre_alergia" class="sc-ui-readonly-nombre_alergia css_nombre_alergia_line" style="<?php echo $sStyleReadLab_nombre_alergia; ?>"><?php echo $this->form_format_readonly("nombre_alergia", $this->form_encode_input($this->nombre_alergia)); ?></span><span id="id_read_off_nombre_alergia" class="css_read_off_nombre_alergia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nombre_alergia; ?>">
 <input class="sc-js-input scFormObjectOdd css_nombre_alergia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nombre_alergia" type=text name="nombre_alergia" value="<?php echo $this->form_encode_input($nombre_alergia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nombre_alergia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nombre_alergia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['personas_acargo']))
    {
        $this->nm_new_label['personas_acargo'] = "Personas a cargo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $personas_acargo = $this->personas_acargo;
   $sStyleHidden_personas_acargo = '';
   if (isset($this->nmgp_cmp_hidden['personas_acargo']) && $this->nmgp_cmp_hidden['personas_acargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['personas_acargo']);
       $sStyleHidden_personas_acargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_personas_acargo = 'display: none;';
   $sStyleReadInp_personas_acargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['personas_acargo']) && $this->nmgp_cmp_readonly['personas_acargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['personas_acargo']);
       $sStyleReadLab_personas_acargo = '';
       $sStyleReadInp_personas_acargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['personas_acargo']) && $this->nmgp_cmp_hidden['personas_acargo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="personas_acargo" value="<?php echo $this->form_encode_input($personas_acargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_personas_acargo_line" id="hidden_field_data_personas_acargo" style="<?php echo $sStyleHidden_personas_acargo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_personas_acargo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_personas_acargo_label" style=""><span id="id_label_personas_acargo"><?php echo $this->nm_new_label['personas_acargo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["personas_acargo"]) &&  $this->nmgp_cmp_readonly["personas_acargo"] == "on") { 

 ?>
<input type="hidden" name="personas_acargo" value="<?php echo $this->form_encode_input($personas_acargo) . "\">" . $personas_acargo . ""; ?>
<?php } else { ?>
<span id="id_read_on_personas_acargo" class="sc-ui-readonly-personas_acargo css_personas_acargo_line" style="<?php echo $sStyleReadLab_personas_acargo; ?>"><?php echo $this->form_format_readonly("personas_acargo", $this->form_encode_input($this->personas_acargo)); ?></span><span id="id_read_off_personas_acargo" class="css_read_off_personas_acargo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_personas_acargo; ?>">
 <input class="sc-js-input scFormObjectOdd css_personas_acargo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_personas_acargo" type=text name="personas_acargo" value="<?php echo $this->form_encode_input($personas_acargo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['personas_acargo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['personas_acargo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['personas_acargo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_personas_acargo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_personas_acargo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['num_hijos']))
    {
        $this->nm_new_label['num_hijos'] = "Num Hijos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $num_hijos = $this->num_hijos;
   $sStyleHidden_num_hijos = '';
   if (isset($this->nmgp_cmp_hidden['num_hijos']) && $this->nmgp_cmp_hidden['num_hijos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['num_hijos']);
       $sStyleHidden_num_hijos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_num_hijos = 'display: none;';
   $sStyleReadInp_num_hijos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['num_hijos']) && $this->nmgp_cmp_readonly['num_hijos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['num_hijos']);
       $sStyleReadLab_num_hijos = '';
       $sStyleReadInp_num_hijos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['num_hijos']) && $this->nmgp_cmp_hidden['num_hijos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="num_hijos" value="<?php echo $this->form_encode_input($num_hijos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_num_hijos_line" id="hidden_field_data_num_hijos" style="<?php echo $sStyleHidden_num_hijos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_num_hijos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_num_hijos_label" style=""><span id="id_label_num_hijos"><?php echo $this->nm_new_label['num_hijos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["num_hijos"]) &&  $this->nmgp_cmp_readonly["num_hijos"] == "on") { 

 ?>
<input type="hidden" name="num_hijos" value="<?php echo $this->form_encode_input($num_hijos) . "\">" . $num_hijos . ""; ?>
<?php } else { ?>
<span id="id_read_on_num_hijos" class="sc-ui-readonly-num_hijos css_num_hijos_line" style="<?php echo $sStyleReadLab_num_hijos; ?>"><?php echo $this->form_format_readonly("num_hijos", $this->form_encode_input($this->num_hijos)); ?></span><span id="id_read_off_num_hijos" class="css_read_off_num_hijos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_num_hijos; ?>">
 <input class="sc-js-input scFormObjectOdd css_num_hijos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_num_hijos" type=text name="num_hijos" value="<?php echo $this->form_encode_input($num_hijos) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['num_hijos']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['num_hijos']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['num_hijos']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_num_hijos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_num_hijos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fexpcarnet']))
    {
        $this->nm_new_label['fexpcarnet'] = "Fecha Expedición Carné";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fexpcarnet = $this->fexpcarnet;
   $sStyleHidden_fexpcarnet = '';
   if (isset($this->nmgp_cmp_hidden['fexpcarnet']) && $this->nmgp_cmp_hidden['fexpcarnet'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fexpcarnet']);
       $sStyleHidden_fexpcarnet = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fexpcarnet = 'display: none;';
   $sStyleReadInp_fexpcarnet = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fexpcarnet']) && $this->nmgp_cmp_readonly['fexpcarnet'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fexpcarnet']);
       $sStyleReadLab_fexpcarnet = '';
       $sStyleReadInp_fexpcarnet = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fexpcarnet']) && $this->nmgp_cmp_hidden['fexpcarnet'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fexpcarnet" value="<?php echo $this->form_encode_input($fexpcarnet) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fexpcarnet_line" id="hidden_field_data_fexpcarnet" style="<?php echo $sStyleHidden_fexpcarnet; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fexpcarnet_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fexpcarnet_label" style=""><span id="id_label_fexpcarnet"><?php echo $this->nm_new_label['fexpcarnet']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fexpcarnet"]) &&  $this->nmgp_cmp_readonly["fexpcarnet"] == "on") { 

 ?>
<input type="hidden" name="fexpcarnet" value="<?php echo $this->form_encode_input($fexpcarnet) . "\">" . $fexpcarnet . ""; ?>
<?php } else { ?>
<span id="id_read_on_fexpcarnet" class="sc-ui-readonly-fexpcarnet css_fexpcarnet_line" style="<?php echo $sStyleReadLab_fexpcarnet; ?>"><?php echo $this->form_format_readonly("fexpcarnet", $this->form_encode_input($fexpcarnet)); ?></span><span id="id_read_off_fexpcarnet" class="css_read_off_fexpcarnet<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fexpcarnet; ?>"><?php
$tmp_form_data = $this->field_config['fexpcarnet']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fexpcarnet_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fexpcarnet" type=text name="fexpcarnet" value="<?php echo $this->form_encode_input($fexpcarnet) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fexpcarnet']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fexpcarnet']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
<span class="scFormDataHelpOdd" style="display: block"><?php echo $tmp_form_data; ?></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fexpcarnet_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fexpcarnet_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nrocarnet']))
    {
        $this->nm_new_label['nrocarnet'] = "Nro.Carné";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nrocarnet = $this->nrocarnet;
   $sStyleHidden_nrocarnet = '';
   if (isset($this->nmgp_cmp_hidden['nrocarnet']) && $this->nmgp_cmp_hidden['nrocarnet'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nrocarnet']);
       $sStyleHidden_nrocarnet = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nrocarnet = 'display: none;';
   $sStyleReadInp_nrocarnet = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nrocarnet']) && $this->nmgp_cmp_readonly['nrocarnet'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nrocarnet']);
       $sStyleReadLab_nrocarnet = '';
       $sStyleReadInp_nrocarnet = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nrocarnet']) && $this->nmgp_cmp_hidden['nrocarnet'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nrocarnet" value="<?php echo $this->form_encode_input($nrocarnet) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nrocarnet_line" id="hidden_field_data_nrocarnet" style="<?php echo $sStyleHidden_nrocarnet; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nrocarnet_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nrocarnet_label" style=""><span id="id_label_nrocarnet"><?php echo $this->nm_new_label['nrocarnet']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nrocarnet"]) &&  $this->nmgp_cmp_readonly["nrocarnet"] == "on") { 

 ?>
<input type="hidden" name="nrocarnet" value="<?php echo $this->form_encode_input($nrocarnet) . "\">" . $nrocarnet . ""; ?>
<?php } else { ?>
<span id="id_read_on_nrocarnet" class="sc-ui-readonly-nrocarnet css_nrocarnet_line" style="<?php echo $sStyleReadLab_nrocarnet; ?>"><?php echo $this->form_format_readonly("nrocarnet", $this->form_encode_input($this->nrocarnet)); ?></span><span id="id_read_off_nrocarnet" class="css_read_off_nrocarnet<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nrocarnet; ?>">
 <input class="sc-js-input scFormObjectOdd css_nrocarnet_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nrocarnet" type=text name="nrocarnet" value="<?php echo $this->form_encode_input($nrocarnet) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nrocarnet_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nrocarnet_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fvencecarnet']))
    {
        $this->nm_new_label['fvencecarnet'] = "Fecha de Vencimiento Carné";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fvencecarnet = $this->fvencecarnet;
   $sStyleHidden_fvencecarnet = '';
   if (isset($this->nmgp_cmp_hidden['fvencecarnet']) && $this->nmgp_cmp_hidden['fvencecarnet'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fvencecarnet']);
       $sStyleHidden_fvencecarnet = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fvencecarnet = 'display: none;';
   $sStyleReadInp_fvencecarnet = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fvencecarnet']) && $this->nmgp_cmp_readonly['fvencecarnet'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fvencecarnet']);
       $sStyleReadLab_fvencecarnet = '';
       $sStyleReadInp_fvencecarnet = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fvencecarnet']) && $this->nmgp_cmp_hidden['fvencecarnet'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fvencecarnet" value="<?php echo $this->form_encode_input($fvencecarnet) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fvencecarnet_line" id="hidden_field_data_fvencecarnet" style="<?php echo $sStyleHidden_fvencecarnet; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fvencecarnet_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fvencecarnet_label" style=""><span id="id_label_fvencecarnet"><?php echo $this->nm_new_label['fvencecarnet']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fvencecarnet"]) &&  $this->nmgp_cmp_readonly["fvencecarnet"] == "on") { 

 ?>
<input type="hidden" name="fvencecarnet" value="<?php echo $this->form_encode_input($fvencecarnet) . "\">" . $fvencecarnet . ""; ?>
<?php } else { ?>
<span id="id_read_on_fvencecarnet" class="sc-ui-readonly-fvencecarnet css_fvencecarnet_line" style="<?php echo $sStyleReadLab_fvencecarnet; ?>"><?php echo $this->form_format_readonly("fvencecarnet", $this->form_encode_input($fvencecarnet)); ?></span><span id="id_read_off_fvencecarnet" class="css_read_off_fvencecarnet<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fvencecarnet; ?>"><?php
$tmp_form_data = $this->field_config['fvencecarnet']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fvencecarnet_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fvencecarnet" type=text name="fvencecarnet" value="<?php echo $this->form_encode_input($fvencecarnet) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fvencecarnet']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fvencecarnet']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fvencecarnet_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fvencecarnet_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['motivoret']))
   {
       $this->nm_new_label['motivoret'] = "Motivo Retiro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motivoret = $this->motivoret;
   $sStyleHidden_motivoret = '';
   if (isset($this->nmgp_cmp_hidden['motivoret']) && $this->nmgp_cmp_hidden['motivoret'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motivoret']);
       $sStyleHidden_motivoret = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motivoret = 'display: none;';
   $sStyleReadInp_motivoret = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motivoret']) && $this->nmgp_cmp_readonly['motivoret'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motivoret']);
       $sStyleReadLab_motivoret = '';
       $sStyleReadInp_motivoret = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motivoret']) && $this->nmgp_cmp_hidden['motivoret'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="motivoret" value="<?php echo $this->form_encode_input($this->motivoret) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motivoret_line" id="hidden_field_data_motivoret" style="<?php echo $sStyleHidden_motivoret; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motivoret_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motivoret_label" style=""><span id="id_label_motivoret"><?php echo $this->nm_new_label['motivoret']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivoret"]) &&  $this->nmgp_cmp_readonly["motivoret"] == "on") { 

$motivoret_look = "";
 if ($this->motivoret == "1") { $motivoret_look .= "Mutuo Acuerdo" ;} 
 if ($this->motivoret == "2") { $motivoret_look .= "Vencimiento de Contrato" ;} 
 if ($this->motivoret == "3") { $motivoret_look .= "Vencimiento de la Obra o Servicio" ;} 
 if ($this->motivoret == "4") { $motivoret_look .= "Voluntad del Trabajador" ;} 
 if ($this->motivoret == "5") { $motivoret_look .= "Situación que afecta al Trabajador" ;} 
 if ($this->motivoret == "6") { $motivoret_look .= "Situación que afecta al Empresario" ;} 
 if ($this->motivoret == "7") { $motivoret_look .= "Otras" ;} 
 if (empty($motivoret_look)) { $motivoret_look = $this->motivoret; }
?>
<input type="hidden" name="motivoret" value="<?php echo $this->form_encode_input($motivoret) . "\">" . $motivoret_look . ""; ?>
<?php } else { ?>
<?php

$motivoret_look = "";
 if ($this->motivoret == "1") { $motivoret_look .= "Mutuo Acuerdo" ;} 
 if ($this->motivoret == "2") { $motivoret_look .= "Vencimiento de Contrato" ;} 
 if ($this->motivoret == "3") { $motivoret_look .= "Vencimiento de la Obra o Servicio" ;} 
 if ($this->motivoret == "4") { $motivoret_look .= "Voluntad del Trabajador" ;} 
 if ($this->motivoret == "5") { $motivoret_look .= "Situación que afecta al Trabajador" ;} 
 if ($this->motivoret == "6") { $motivoret_look .= "Situación que afecta al Empresario" ;} 
 if ($this->motivoret == "7") { $motivoret_look .= "Otras" ;} 
 if (empty($motivoret_look)) { $motivoret_look = $this->motivoret; }
?>
<span id="id_read_on_motivoret" class="css_motivoret_line"  style="<?php echo $sStyleReadLab_motivoret; ?>"><?php echo $this->form_format_readonly("motivoret", $this->form_encode_input($motivoret_look)); ?></span><span id="id_read_off_motivoret" class="css_read_off_motivoret<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_motivoret; ?>">
 <span id="idAjaxSelect_motivoret" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_motivoret_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_motivoret" name="motivoret" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->motivoret == "1") { echo " selected" ;} ?>>Mutuo Acuerdo</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '1'; ?>
 <option  value="2" <?php  if ($this->motivoret == "2") { echo " selected" ;} ?>>Vencimiento de Contrato</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '2'; ?>
 <option  value="3" <?php  if ($this->motivoret == "3") { echo " selected" ;} ?>>Vencimiento de la Obra o Servicio</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '3'; ?>
 <option  value="4" <?php  if ($this->motivoret == "4") { echo " selected" ;} ?>>Voluntad del Trabajador</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '4'; ?>
 <option  value="5" <?php  if ($this->motivoret == "5") { echo " selected" ;} ?>>Situación que afecta al Trabajador</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '5'; ?>
 <option  value="6" <?php  if ($this->motivoret == "6") { echo " selected" ;} ?>>Situación que afecta al Empresario</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '6'; ?>
 <option  value="7" <?php  if ($this->motivoret == "7") { echo " selected" ;} ?>>Otras</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_motivoret'][] = '7'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivoret_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivoret_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['codvendedor']))
    {
        $this->nm_new_label['codvendedor'] = "Cod. Vendedor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codvendedor = $this->codvendedor;
   $sStyleHidden_codvendedor = '';
   if (isset($this->nmgp_cmp_hidden['codvendedor']) && $this->nmgp_cmp_hidden['codvendedor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codvendedor']);
       $sStyleHidden_codvendedor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codvendedor = 'display: none;';
   $sStyleReadInp_codvendedor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['codvendedor']) && $this->nmgp_cmp_readonly['codvendedor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codvendedor']);
       $sStyleReadLab_codvendedor = '';
       $sStyleReadInp_codvendedor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codvendedor']) && $this->nmgp_cmp_hidden['codvendedor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codvendedor" value="<?php echo $this->form_encode_input($codvendedor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_codvendedor_line" id="hidden_field_data_codvendedor" style="<?php echo $sStyleHidden_codvendedor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_codvendedor_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_codvendedor_label" style=""><span id="id_label_codvendedor"><?php echo $this->nm_new_label['codvendedor']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["codvendedor"]) &&  $this->nmgp_cmp_readonly["codvendedor"] == "on") { 

 ?>
<input type="hidden" name="codvendedor" value="<?php echo $this->form_encode_input($codvendedor) . "\">" . $codvendedor . ""; ?>
<?php } else { ?>
<span id="id_read_on_codvendedor" class="sc-ui-readonly-codvendedor css_codvendedor_line" style="<?php echo $sStyleReadLab_codvendedor; ?>"><?php echo $this->form_format_readonly("codvendedor", $this->form_encode_input($this->codvendedor)); ?></span><span id="id_read_off_codvendedor" class="css_read_off_codvendedor<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_codvendedor; ?>">
 <input class="sc-js-input scFormObjectOdd css_codvendedor_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_codvendedor" type=text name="codvendedor" value="<?php echo $this->form_encode_input($codvendedor) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codvendedor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codvendedor_text"></span></td></tr></table></td></tr></table> </TD>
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
        $this->nm_new_label['observacion'] = "Observaciones Importantes";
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
 <textarea class="sc-js-input scFormObjectOdd css_observacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="observacion" id="id_sc_field_observacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 250, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $observacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_observacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_observacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_observacion_dumb = ('' == $sStyleHidden_observacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observacion_dumb" style="<?php echo $sStyleHidden_observacion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Firma digital<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['firma_digital']))
    {
        $this->nm_new_label['firma_digital'] = "Firma Digital";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $firma_digital = $this->firma_digital;
   $sStyleHidden_firma_digital = '';
   if (isset($this->nmgp_cmp_hidden['firma_digital']) && $this->nmgp_cmp_hidden['firma_digital'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['firma_digital']);
       $sStyleHidden_firma_digital = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_firma_digital = 'display: none;';
   $sStyleReadInp_firma_digital = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['firma_digital']) && $this->nmgp_cmp_readonly['firma_digital'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['firma_digital']);
       $sStyleReadLab_firma_digital = '';
       $sStyleReadInp_firma_digital = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['firma_digital']) && $this->nmgp_cmp_hidden['firma_digital'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="firma_digital" value="<?php echo $this->form_encode_input($firma_digital) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_firma_digital_line" id="hidden_field_data_firma_digital" style="<?php echo $sStyleHidden_firma_digital; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_firma_digital_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_firma_digital_label" style=""><span id="id_label_firma_digital"><?php echo $this->nm_new_label['firma_digital']; ?></span></span><br>
 <?php $this->NM_ajax_info['varList'][] = array("var_ajax_img_firma_digital" => $out_firma_digital); ?><script>var var_ajax_img_firma_digital = '<?php echo $out_firma_digital; ?>';</script><?php if (!empty($out_firma_digital)){ echo "<a  href=\"javascript:nm_mostra_img(var_ajax_img_firma_digital, '" . $this->nmgp_return_img['firma_digital'][0] . "', '" . $this->nmgp_return_img['firma_digital'][1] . "')\"><img id=\"id_ajax_img_firma_digital\" border=\"0\" src=\"$out_firma_digital\"></a> &nbsp;" . "<span id=\"txt_ajax_img_firma_digital\">" . $this->form_format_readonly("firma_digital", $firma_digital) . "</span>"; if (!empty($firma_digital)){ echo "<br>";} } else { echo "<img id=\"id_ajax_img_firma_digital\" border=\"0\" style=\"display: none\"> &nbsp;<span id=\"txt_ajax_img_firma_digital\"></span><br />"; } ?>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["firma_digital"]) &&  $this->nmgp_cmp_readonly["firma_digital"] == "on") { 

 ?>
<img id=\"firma_digital_img_uploading\" style=\"display: none\" border=\"0\" src=\"" . $this->Ini->path_icones . "/scriptcase__NM__ajax_load.gif\" align=\"absmiddle\" /><input type="hidden" name="firma_digital" value="<?php echo $this->form_encode_input($firma_digital) . "\">" . $firma_digital . ""; ?>
<?php } else { ?>
<span id="id_read_off_firma_digital" class="css_read_off_firma_digital<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_firma_digital; ?>"><span style="display:inline-block"><span id="sc-id-upload-select-firma_digital" class="fileinput-button fileinput-button-padding scButton_default">
 <span><?php echo $this->Ini->Nm_lang['lang_select_file'] ?></span>

 <input class="sc-js-input scFormObjectOdd css_firma_digital_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" title="<?php echo $this->Ini->Nm_lang['lang_select_file'] ?>" type="file" name="firma_digital[]" id="id_sc_field_firma_digital" onchange="<?php if ($this->nmgp_opcao == "novo") {echo "if (document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]']) { document.F1.elements['sc_check_vert[" . $sc_seq_vert . "]'].checked = true }"; }?>"></span></span>
<?php
   $sCheckInsert = "";
?>
<span id="chk_ajax_img_firma_digital"<?php if ($this->nmgp_opcao == "novo" || empty($firma_digital)) { echo " style=\"display: none\""; } ?>> <input type=checkbox name="firma_digital_limpa" value="<?php echo $firma_digital_limpa . '" '; if ($firma_digital_limpa == "S"){echo "checked ";} ?> onclick="this.value = ''; if (this.checked){ this.value = 'S'};<?php echo $sCheckInsert ?>"><?php echo $this->Ini->Nm_lang['lang_btns_dele_hint']; ?> &nbsp;</span><img id="firma_digital_img_uploading" style="display: none" border="0" src="<?php echo $this->Ini->path_icones; ?>/scriptcase__NM__ajax_load.gif" align="absmiddle" /><div id="id_img_loader_firma_digital" class="progress progress-success progress-striped active scProgressBarStart" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" style="display: none"><div class="bar scProgressBarLoading">&nbsp;</div></div><img id="id_ajax_loader_firma_digital" src="<?php echo $this->Ini->path_icones ?>/scriptcase__NM__ajax_load.gif" style="display: none" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_firma_digital_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_firma_digital_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
