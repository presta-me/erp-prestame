<div id="form_empresa_matriz_NEW_mob_form2" style='<?php echo ($this->tabCssClass["form_empresa_matriz_NEW_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CLASIFICACIÓN<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_a']))
    {
        $this->nm_new_label['tipo_a'] = "TIPO A";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_a = $this->tipo_a;
   $sStyleHidden_tipo_a = '';
   if (isset($this->nmgp_cmp_hidden['tipo_a']) && $this->nmgp_cmp_hidden['tipo_a'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_a']);
       $sStyleHidden_tipo_a = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_a = 'display: none;';
   $sStyleReadInp_tipo_a = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_a']) && $this->nmgp_cmp_readonly['tipo_a'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_a']);
       $sStyleReadLab_tipo_a = '';
       $sStyleReadInp_tipo_a = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_a']) && $this->nmgp_cmp_hidden['tipo_a'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_a" value="<?php echo $this->form_encode_input($tipo_a) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_a_line" id="hidden_field_data_tipo_a" style="<?php echo $sStyleHidden_tipo_a; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_a_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_a_label" style=""><span id="id_label_tipo_a"><?php echo $this->nm_new_label['tipo_a']; ?></span></span><br><span id="id_ajax_label_tipo_a"><?php echo $tipo_a?></span>
<input type="hidden" name="tipo_a" value="<?php echo $this->form_encode_input($tipo_a); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_a_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_a_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inicio_a']))
    {
        $this->nm_new_label['inicio_a'] = "Desde";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inicio_a = $this->inicio_a;
   $sStyleHidden_inicio_a = '';
   if (isset($this->nmgp_cmp_hidden['inicio_a']) && $this->nmgp_cmp_hidden['inicio_a'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inicio_a']);
       $sStyleHidden_inicio_a = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inicio_a = 'display: none;';
   $sStyleReadInp_inicio_a = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inicio_a']) && $this->nmgp_cmp_readonly['inicio_a'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inicio_a']);
       $sStyleReadLab_inicio_a = '';
       $sStyleReadInp_inicio_a = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inicio_a']) && $this->nmgp_cmp_hidden['inicio_a'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inicio_a" value="<?php echo $this->form_encode_input($inicio_a) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inicio_a_line" id="hidden_field_data_inicio_a" style="<?php echo $sStyleHidden_inicio_a; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inicio_a_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inicio_a_label" style=""><span id="id_label_inicio_a"><?php echo $this->nm_new_label['inicio_a']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inicio_a"]) &&  $this->nmgp_cmp_readonly["inicio_a"] == "on") { 

 ?>
<input type="hidden" name="inicio_a" value="<?php echo $this->form_encode_input($inicio_a) . "\">" . $inicio_a . ""; ?>
<?php } else { ?>
<span id="id_read_on_inicio_a" class="sc-ui-readonly-inicio_a css_inicio_a_line" style="<?php echo $sStyleReadLab_inicio_a; ?>"><?php echo $this->form_format_readonly("inicio_a", $this->form_encode_input($this->inicio_a)); ?></span><span id="id_read_off_inicio_a" class="css_read_off_inicio_a<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inicio_a; ?>">
 <input class="sc-js-input scFormObjectOdd css_inicio_a_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inicio_a" type=text name="inicio_a" value="<?php echo $this->form_encode_input($inicio_a) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inicio_a']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inicio_a']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inicio_a']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inicio_a_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inicio_a_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fin_a']))
    {
        $this->nm_new_label['fin_a'] = "Hasta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fin_a = $this->fin_a;
   $sStyleHidden_fin_a = '';
   if (isset($this->nmgp_cmp_hidden['fin_a']) && $this->nmgp_cmp_hidden['fin_a'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fin_a']);
       $sStyleHidden_fin_a = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fin_a = 'display: none;';
   $sStyleReadInp_fin_a = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fin_a']) && $this->nmgp_cmp_readonly['fin_a'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fin_a']);
       $sStyleReadLab_fin_a = '';
       $sStyleReadInp_fin_a = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fin_a']) && $this->nmgp_cmp_hidden['fin_a'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fin_a" value="<?php echo $this->form_encode_input($fin_a) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fin_a_line" id="hidden_field_data_fin_a" style="<?php echo $sStyleHidden_fin_a; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fin_a_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fin_a_label" style=""><span id="id_label_fin_a"><?php echo $this->nm_new_label['fin_a']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fin_a"]) &&  $this->nmgp_cmp_readonly["fin_a"] == "on") { 

 ?>
<input type="hidden" name="fin_a" value="<?php echo $this->form_encode_input($fin_a) . "\">" . $fin_a . ""; ?>
<?php } else { ?>
<span id="id_read_on_fin_a" class="sc-ui-readonly-fin_a css_fin_a_line" style="<?php echo $sStyleReadLab_fin_a; ?>"><?php echo $this->form_format_readonly("fin_a", $this->form_encode_input($this->fin_a)); ?></span><span id="id_read_off_fin_a" class="css_read_off_fin_a<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fin_a; ?>">
 <input class="sc-js-input scFormObjectOdd css_fin_a_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fin_a" type=text name="fin_a" value="<?php echo $this->form_encode_input($fin_a) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['fin_a']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['fin_a']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['fin_a']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fin_a_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fin_a_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_b']))
    {
        $this->nm_new_label['tipo_b'] = "TIPO B";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_b = $this->tipo_b;
   $sStyleHidden_tipo_b = '';
   if (isset($this->nmgp_cmp_hidden['tipo_b']) && $this->nmgp_cmp_hidden['tipo_b'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_b']);
       $sStyleHidden_tipo_b = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_b = 'display: none;';
   $sStyleReadInp_tipo_b = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_b']) && $this->nmgp_cmp_readonly['tipo_b'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_b']);
       $sStyleReadLab_tipo_b = '';
       $sStyleReadInp_tipo_b = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_b']) && $this->nmgp_cmp_hidden['tipo_b'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_b" value="<?php echo $this->form_encode_input($tipo_b) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_b_line" id="hidden_field_data_tipo_b" style="<?php echo $sStyleHidden_tipo_b; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_b_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_b_label" style=""><span id="id_label_tipo_b"><?php echo $this->nm_new_label['tipo_b']; ?></span></span><br><span id="id_ajax_label_tipo_b"><?php echo $tipo_b?></span>
<input type="hidden" name="tipo_b" value="<?php echo $this->form_encode_input($tipo_b); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_b_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_b_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inicio_b']))
    {
        $this->nm_new_label['inicio_b'] = "Desde";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inicio_b = $this->inicio_b;
   $sStyleHidden_inicio_b = '';
   if (isset($this->nmgp_cmp_hidden['inicio_b']) && $this->nmgp_cmp_hidden['inicio_b'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inicio_b']);
       $sStyleHidden_inicio_b = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inicio_b = 'display: none;';
   $sStyleReadInp_inicio_b = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inicio_b']) && $this->nmgp_cmp_readonly['inicio_b'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inicio_b']);
       $sStyleReadLab_inicio_b = '';
       $sStyleReadInp_inicio_b = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inicio_b']) && $this->nmgp_cmp_hidden['inicio_b'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inicio_b" value="<?php echo $this->form_encode_input($inicio_b) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inicio_b_line" id="hidden_field_data_inicio_b" style="<?php echo $sStyleHidden_inicio_b; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inicio_b_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inicio_b_label" style=""><span id="id_label_inicio_b"><?php echo $this->nm_new_label['inicio_b']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inicio_b"]) &&  $this->nmgp_cmp_readonly["inicio_b"] == "on") { 

 ?>
<input type="hidden" name="inicio_b" value="<?php echo $this->form_encode_input($inicio_b) . "\">" . $inicio_b . ""; ?>
<?php } else { ?>
<span id="id_read_on_inicio_b" class="sc-ui-readonly-inicio_b css_inicio_b_line" style="<?php echo $sStyleReadLab_inicio_b; ?>"><?php echo $this->form_format_readonly("inicio_b", $this->form_encode_input($this->inicio_b)); ?></span><span id="id_read_off_inicio_b" class="css_read_off_inicio_b<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inicio_b; ?>">
 <input class="sc-js-input scFormObjectOdd css_inicio_b_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inicio_b" type=text name="inicio_b" value="<?php echo $this->form_encode_input($inicio_b) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inicio_b']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inicio_b']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inicio_b']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inicio_b_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inicio_b_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fin_b']))
    {
        $this->nm_new_label['fin_b'] = "Hasta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fin_b = $this->fin_b;
   $sStyleHidden_fin_b = '';
   if (isset($this->nmgp_cmp_hidden['fin_b']) && $this->nmgp_cmp_hidden['fin_b'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fin_b']);
       $sStyleHidden_fin_b = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fin_b = 'display: none;';
   $sStyleReadInp_fin_b = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fin_b']) && $this->nmgp_cmp_readonly['fin_b'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fin_b']);
       $sStyleReadLab_fin_b = '';
       $sStyleReadInp_fin_b = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fin_b']) && $this->nmgp_cmp_hidden['fin_b'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fin_b" value="<?php echo $this->form_encode_input($fin_b) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fin_b_line" id="hidden_field_data_fin_b" style="<?php echo $sStyleHidden_fin_b; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fin_b_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fin_b_label" style=""><span id="id_label_fin_b"><?php echo $this->nm_new_label['fin_b']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fin_b"]) &&  $this->nmgp_cmp_readonly["fin_b"] == "on") { 

 ?>
<input type="hidden" name="fin_b" value="<?php echo $this->form_encode_input($fin_b) . "\">" . $fin_b . ""; ?>
<?php } else { ?>
<span id="id_read_on_fin_b" class="sc-ui-readonly-fin_b css_fin_b_line" style="<?php echo $sStyleReadLab_fin_b; ?>"><?php echo $this->form_format_readonly("fin_b", $this->form_encode_input($this->fin_b)); ?></span><span id="id_read_off_fin_b" class="css_read_off_fin_b<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fin_b; ?>">
 <input class="sc-js-input scFormObjectOdd css_fin_b_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fin_b" type=text name="fin_b" value="<?php echo $this->form_encode_input($fin_b) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['fin_b']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['fin_b']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['fin_b']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fin_b_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fin_b_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_c']))
    {
        $this->nm_new_label['tipo_c'] = "TIPO C";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_c = $this->tipo_c;
   $sStyleHidden_tipo_c = '';
   if (isset($this->nmgp_cmp_hidden['tipo_c']) && $this->nmgp_cmp_hidden['tipo_c'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_c']);
       $sStyleHidden_tipo_c = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_c = 'display: none;';
   $sStyleReadInp_tipo_c = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_c']) && $this->nmgp_cmp_readonly['tipo_c'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_c']);
       $sStyleReadLab_tipo_c = '';
       $sStyleReadInp_tipo_c = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_c']) && $this->nmgp_cmp_hidden['tipo_c'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_c" value="<?php echo $this->form_encode_input($tipo_c) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_c_line" id="hidden_field_data_tipo_c" style="<?php echo $sStyleHidden_tipo_c; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_c_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_c_label" style=""><span id="id_label_tipo_c"><?php echo $this->nm_new_label['tipo_c']; ?></span></span><br><span id="id_ajax_label_tipo_c"><?php echo $tipo_c?></span>
<input type="hidden" name="tipo_c" value="<?php echo $this->form_encode_input($tipo_c); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_c_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_c_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['inicio_c']))
    {
        $this->nm_new_label['inicio_c'] = "Desde";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inicio_c = $this->inicio_c;
   $sStyleHidden_inicio_c = '';
   if (isset($this->nmgp_cmp_hidden['inicio_c']) && $this->nmgp_cmp_hidden['inicio_c'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inicio_c']);
       $sStyleHidden_inicio_c = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inicio_c = 'display: none;';
   $sStyleReadInp_inicio_c = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inicio_c']) && $this->nmgp_cmp_readonly['inicio_c'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inicio_c']);
       $sStyleReadLab_inicio_c = '';
       $sStyleReadInp_inicio_c = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inicio_c']) && $this->nmgp_cmp_hidden['inicio_c'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="inicio_c" value="<?php echo $this->form_encode_input($inicio_c) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inicio_c_line" id="hidden_field_data_inicio_c" style="<?php echo $sStyleHidden_inicio_c; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inicio_c_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inicio_c_label" style=""><span id="id_label_inicio_c"><?php echo $this->nm_new_label['inicio_c']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inicio_c"]) &&  $this->nmgp_cmp_readonly["inicio_c"] == "on") { 

 ?>
<input type="hidden" name="inicio_c" value="<?php echo $this->form_encode_input($inicio_c) . "\">" . $inicio_c . ""; ?>
<?php } else { ?>
<span id="id_read_on_inicio_c" class="sc-ui-readonly-inicio_c css_inicio_c_line" style="<?php echo $sStyleReadLab_inicio_c; ?>"><?php echo $this->form_format_readonly("inicio_c", $this->form_encode_input($this->inicio_c)); ?></span><span id="id_read_off_inicio_c" class="css_read_off_inicio_c<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_inicio_c; ?>">
 <input class="sc-js-input scFormObjectOdd css_inicio_c_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_inicio_c" type=text name="inicio_c" value="<?php echo $this->form_encode_input($inicio_c) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['inicio_c']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['inicio_c']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['inicio_c']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inicio_c_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inicio_c_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>


   <?php
    if (!isset($this->nm_new_label['fin_c']))
    {
        $this->nm_new_label['fin_c'] = "Hasta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fin_c = $this->fin_c;
   $sStyleHidden_fin_c = '';
   if (isset($this->nmgp_cmp_hidden['fin_c']) && $this->nmgp_cmp_hidden['fin_c'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fin_c']);
       $sStyleHidden_fin_c = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fin_c = 'display: none;';
   $sStyleReadInp_fin_c = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fin_c']) && $this->nmgp_cmp_readonly['fin_c'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fin_c']);
       $sStyleReadLab_fin_c = '';
       $sStyleReadInp_fin_c = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fin_c']) && $this->nmgp_cmp_hidden['fin_c'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fin_c" value="<?php echo $this->form_encode_input($fin_c) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fin_c_line" id="hidden_field_data_fin_c" style="<?php echo $sStyleHidden_fin_c; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fin_c_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fin_c_label" style=""><span id="id_label_fin_c"><?php echo $this->nm_new_label['fin_c']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fin_c"]) &&  $this->nmgp_cmp_readonly["fin_c"] == "on") { 

 ?>
<input type="hidden" name="fin_c" value="<?php echo $this->form_encode_input($fin_c) . "\">" . $fin_c . ""; ?>
<?php } else { ?>
<span id="id_read_on_fin_c" class="sc-ui-readonly-fin_c css_fin_c_line" style="<?php echo $sStyleReadLab_fin_c; ?>"><?php echo $this->form_format_readonly("fin_c", $this->form_encode_input($this->fin_c)); ?></span><span id="id_read_off_fin_c" class="css_read_off_fin_c<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fin_c; ?>">
 <input class="sc-js-input scFormObjectOdd css_fin_c_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fin_c" type=text name="fin_c" value="<?php echo $this->form_encode_input($fin_c) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['fin_c']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['fin_c']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['fin_c']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fin_c_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fin_c_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['codigoempresa']))
    {
        $this->nm_new_label['codigoempresa'] = "Codigoempresa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $codigoempresa = $this->codigoempresa;
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
   $sStyleHidden_codigoempresa = '';
   if (isset($this->nmgp_cmp_hidden['codigoempresa']) && $this->nmgp_cmp_hidden['codigoempresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['codigoempresa']);
       $sStyleHidden_codigoempresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_codigoempresa = 'display: none;';
   $sStyleReadInp_codigoempresa = '';
   if (/*($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir") || */(isset($this->nmgp_cmp_readonly["codigoempresa"]) &&  $this->nmgp_cmp_readonly["codigoempresa"] == "on"))
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['codigoempresa']);
       $sStyleReadLab_codigoempresa = '';
       $sStyleReadInp_codigoempresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['codigoempresa']) && $this->nmgp_cmp_hidden['codigoempresa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="codigoempresa" value="<?php echo $this->form_encode_input($codigoempresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php if ((isset($this->Embutida_form) && $this->Embutida_form) || ($this->nmgp_opcao != "novo" && $this->nmgp_opc_ant != "incluir")) { ?>

    <TD class="scFormDataOdd css_codigoempresa_line" id="hidden_field_data_codigoempresa" style="<?php echo $sStyleHidden_codigoempresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_codigoempresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_codigoempresa_label" style=""><span id="id_label_codigoempresa"><?php echo $this->nm_new_label['codigoempresa']; ?></span></span><br><span id="id_read_on_codigoempresa" class="css_codigoempresa_line" style="<?php echo $sStyleReadLab_codigoempresa; ?>"><?php echo $this->form_format_readonly("codigoempresa", $this->form_encode_input($this->codigoempresa)); ?></span><span id="id_read_off_codigoempresa" class="css_read_off_codigoempresa" style="<?php echo $sStyleReadInp_codigoempresa; ?>"><input type="hidden" name="codigoempresa" value="<?php echo $this->form_encode_input($codigoempresa) . "\">"?><span id="id_ajax_label_codigoempresa"><?php echo nl2br($codigoempresa); ?></span>
</span></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_codigoempresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_codigoempresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }
      else
      {
         $sc_hidden_no--;
      }
?>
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-15", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-16", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-17", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-18", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 'b');</script><?php } ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
 $NM_pag_atual = "form_empresa_matriz_NEW_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_empresa_matriz_NEW_mob_form" . $this->nmgp_ancora;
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
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_empresa_matriz_NEW_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_empresa_matriz_NEW_mob");
 parent.scAjaxDetailHeight("form_empresa_matriz_NEW_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_empresa_matriz_NEW_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_empresa_matriz_NEW_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['sc_modal'])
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
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-10").length && $("#sc_b_new_t.sc-unique-btn-10").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-11").length && $("#sc_b_ins_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-12").length && $("#sc_b_sai_t.sc-unique-btn-12").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-13").length && $("#sc_b_upd_t.sc-unique-btn-13").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-14").length && $("#sc_b_ini_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-6").length && $("#sc_b_ret_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-15").length && $("#sc_b_ret_b.sc-unique-btn-15").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-7").length && $("#sc_b_avc_b.sc-unique-btn-7").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-16").length && $("#sc_b_avc_b.sc-unique-btn-16").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-8").length && $("#sc_b_fim_b.sc-unique-btn-8").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-17").length && $("#sc_b_fim_b.sc-unique-btn-17").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-9").length && $("#sc_b_sai_b.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-18").length && $("#sc_b_sai_b.sc-unique-btn-18").is(":visible")) {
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW_mob']['buttonStatus'] = $this->nmgp_botoes;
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
