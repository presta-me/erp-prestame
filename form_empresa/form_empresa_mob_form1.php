<div id="form_empresa_mob_form1" style='<?php echo ($this->tabCssClass["form_empresa_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>VIGENCIA DOCUMENTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vigencia_coti']))
    {
        $this->nm_new_label['vigencia_coti'] = "Vigencia cotización (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vigencia_coti = $this->vigencia_coti;
   $sStyleHidden_vigencia_coti = '';
   if (isset($this->nmgp_cmp_hidden['vigencia_coti']) && $this->nmgp_cmp_hidden['vigencia_coti'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vigencia_coti']);
       $sStyleHidden_vigencia_coti = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vigencia_coti = 'display: none;';
   $sStyleReadInp_vigencia_coti = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vigencia_coti']) && $this->nmgp_cmp_readonly['vigencia_coti'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vigencia_coti']);
       $sStyleReadLab_vigencia_coti = '';
       $sStyleReadInp_vigencia_coti = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vigencia_coti']) && $this->nmgp_cmp_hidden['vigencia_coti'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vigencia_coti" value="<?php echo $this->form_encode_input($vigencia_coti) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vigencia_coti_line" id="hidden_field_data_vigencia_coti" style="<?php echo $sStyleHidden_vigencia_coti; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vigencia_coti_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vigencia_coti_label" style=""><span id="id_label_vigencia_coti"><?php echo $this->nm_new_label['vigencia_coti']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vigencia_coti']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vigencia_coti'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vigencia_coti"]) &&  $this->nmgp_cmp_readonly["vigencia_coti"] == "on") { 

 ?>
<input type="hidden" name="vigencia_coti" value="<?php echo $this->form_encode_input($vigencia_coti) . "\">" . $vigencia_coti . ""; ?>
<?php } else { ?>
<span id="id_read_on_vigencia_coti" class="sc-ui-readonly-vigencia_coti css_vigencia_coti_line" style="<?php echo $sStyleReadLab_vigencia_coti; ?>"><?php echo $this->form_format_readonly("vigencia_coti", $this->form_encode_input($this->vigencia_coti)); ?></span><span id="id_read_off_vigencia_coti" class="css_read_off_vigencia_coti<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vigencia_coti; ?>">
 <input class="sc-js-input scFormObjectOdd css_vigencia_coti_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vigencia_coti" type=text name="vigencia_coti" value="<?php echo $this->form_encode_input($vigencia_coti) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vigencia_coti']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vigencia_coti']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vigencia_coti']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vigencia_coti_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vigencia_coti_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vig_fact_credito']))
    {
        $this->nm_new_label['vig_fact_credito'] = "Vigencia Factura a Crédito (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vig_fact_credito = $this->vig_fact_credito;
   $sStyleHidden_vig_fact_credito = '';
   if (isset($this->nmgp_cmp_hidden['vig_fact_credito']) && $this->nmgp_cmp_hidden['vig_fact_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vig_fact_credito']);
       $sStyleHidden_vig_fact_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vig_fact_credito = 'display: none;';
   $sStyleReadInp_vig_fact_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vig_fact_credito']) && $this->nmgp_cmp_readonly['vig_fact_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vig_fact_credito']);
       $sStyleReadLab_vig_fact_credito = '';
       $sStyleReadInp_vig_fact_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vig_fact_credito']) && $this->nmgp_cmp_hidden['vig_fact_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vig_fact_credito" value="<?php echo $this->form_encode_input($vig_fact_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vig_fact_credito_line" id="hidden_field_data_vig_fact_credito" style="<?php echo $sStyleHidden_vig_fact_credito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_vig_fact_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_vig_fact_credito_label" style=""><span id="id_label_vig_fact_credito"><?php echo $this->nm_new_label['vig_fact_credito']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vig_fact_credito']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['vig_fact_credito'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["vig_fact_credito"]) &&  $this->nmgp_cmp_readonly["vig_fact_credito"] == "on") { 

 ?>
<input type="hidden" name="vig_fact_credito" value="<?php echo $this->form_encode_input($vig_fact_credito) . "\">" . $vig_fact_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_vig_fact_credito" class="sc-ui-readonly-vig_fact_credito css_vig_fact_credito_line" style="<?php echo $sStyleReadLab_vig_fact_credito; ?>"><?php echo $this->form_format_readonly("vig_fact_credito", $this->form_encode_input($this->vig_fact_credito)); ?></span><span id="id_read_off_vig_fact_credito" class="css_read_off_vig_fact_credito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_vig_fact_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_vig_fact_credito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_vig_fact_credito" type=text name="vig_fact_credito" value="<?php echo $this->form_encode_input($vig_fact_credito) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['vig_fact_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['vig_fact_credito']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['vig_fact_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vig_fact_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vig_fact_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_vig_fact_credito_dumb = ('' == $sStyleHidden_vig_fact_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_vig_fact_credito_dumb" style="<?php echo $sStyleHidden_vig_fact_credito_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>TEXTO PIE DE DOCUMENTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_cotizacion']))
    {
        $this->nm_new_label['pie_cotizacion'] = "Texto pie cotización";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_cotizacion = $this->pie_cotizacion;
   $sStyleHidden_pie_cotizacion = '';
   if (isset($this->nmgp_cmp_hidden['pie_cotizacion']) && $this->nmgp_cmp_hidden['pie_cotizacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_cotizacion']);
       $sStyleHidden_pie_cotizacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_cotizacion = 'display: none;';
   $sStyleReadInp_pie_cotizacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_cotizacion']) && $this->nmgp_cmp_readonly['pie_cotizacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_cotizacion']);
       $sStyleReadLab_pie_cotizacion = '';
       $sStyleReadInp_pie_cotizacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_cotizacion']) && $this->nmgp_cmp_hidden['pie_cotizacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_cotizacion" value="<?php echo $this->form_encode_input($pie_cotizacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_cotizacion_line" id="hidden_field_data_pie_cotizacion" style="<?php echo $sStyleHidden_pie_cotizacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_cotizacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_cotizacion_label" style=""><span id="id_label_pie_cotizacion"><?php echo $this->nm_new_label['pie_cotizacion']; ?></span></span><br>
<?php
$pie_cotizacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_cotizacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_cotizacion"]) &&  $this->nmgp_cmp_readonly["pie_cotizacion"] == "on") { 

 ?>
<input type="hidden" name="pie_cotizacion" value="<?php echo $this->form_encode_input($pie_cotizacion) . "\">" . $pie_cotizacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_cotizacion" class="sc-ui-readonly-pie_cotizacion css_pie_cotizacion_line" style="<?php echo $sStyleReadLab_pie_cotizacion; ?>"><?php echo $this->form_format_readonly("pie_cotizacion", $this->form_encode_input($pie_cotizacion_val)); ?></span><span id="id_read_off_pie_cotizacion" class="css_read_off_pie_cotizacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_cotizacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_cotizacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_cotizacion" id="id_sc_field_pie_cotizacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_cotizacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_cotizacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_cotizacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_facturapdf']))
    {
        $this->nm_new_label['pie_facturapdf'] = "Texto pie de factura pdf";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_facturapdf = $this->pie_facturapdf;
   $sStyleHidden_pie_facturapdf = '';
   if (isset($this->nmgp_cmp_hidden['pie_facturapdf']) && $this->nmgp_cmp_hidden['pie_facturapdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_facturapdf']);
       $sStyleHidden_pie_facturapdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_facturapdf = 'display: none;';
   $sStyleReadInp_pie_facturapdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_facturapdf']) && $this->nmgp_cmp_readonly['pie_facturapdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_facturapdf']);
       $sStyleReadLab_pie_facturapdf = '';
       $sStyleReadInp_pie_facturapdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_facturapdf']) && $this->nmgp_cmp_hidden['pie_facturapdf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_facturapdf" value="<?php echo $this->form_encode_input($pie_facturapdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_facturapdf_line" id="hidden_field_data_pie_facturapdf" style="<?php echo $sStyleHidden_pie_facturapdf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_facturapdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_facturapdf_label" style=""><span id="id_label_pie_facturapdf"><?php echo $this->nm_new_label['pie_facturapdf']; ?></span></span><br>
<?php
$pie_facturapdf_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_facturapdf));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_facturapdf"]) &&  $this->nmgp_cmp_readonly["pie_facturapdf"] == "on") { 

 ?>
<input type="hidden" name="pie_facturapdf" value="<?php echo $this->form_encode_input($pie_facturapdf) . "\">" . $pie_facturapdf_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_facturapdf" class="sc-ui-readonly-pie_facturapdf css_pie_facturapdf_line" style="<?php echo $sStyleReadLab_pie_facturapdf; ?>"><?php echo $this->form_format_readonly("pie_facturapdf", $this->form_encode_input($pie_facturapdf_val)); ?></span><span id="id_read_off_pie_facturapdf" class="css_read_off_pie_facturapdf<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_facturapdf; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_facturapdf_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_facturapdf" id="id_sc_field_pie_facturapdf" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_facturapdf; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_facturapdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_facturapdf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['pie_facturapos']))
    {
        $this->nm_new_label['pie_facturapos'] = "Texto pie de factura pos (tirilla)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pie_facturapos = $this->pie_facturapos;
   $sStyleHidden_pie_facturapos = '';
   if (isset($this->nmgp_cmp_hidden['pie_facturapos']) && $this->nmgp_cmp_hidden['pie_facturapos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pie_facturapos']);
       $sStyleHidden_pie_facturapos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pie_facturapos = 'display: none;';
   $sStyleReadInp_pie_facturapos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pie_facturapos']) && $this->nmgp_cmp_readonly['pie_facturapos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pie_facturapos']);
       $sStyleReadLab_pie_facturapos = '';
       $sStyleReadInp_pie_facturapos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pie_facturapos']) && $this->nmgp_cmp_hidden['pie_facturapos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="pie_facturapos" value="<?php echo $this->form_encode_input($pie_facturapos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pie_facturapos_line" id="hidden_field_data_pie_facturapos" style="<?php echo $sStyleHidden_pie_facturapos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pie_facturapos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pie_facturapos_label" style=""><span id="id_label_pie_facturapos"><?php echo $this->nm_new_label['pie_facturapos']; ?></span></span><br>
<?php
$pie_facturapos_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($pie_facturapos));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pie_facturapos"]) &&  $this->nmgp_cmp_readonly["pie_facturapos"] == "on") { 

 ?>
<input type="hidden" name="pie_facturapos" value="<?php echo $this->form_encode_input($pie_facturapos) . "\">" . $pie_facturapos_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_pie_facturapos" class="sc-ui-readonly-pie_facturapos css_pie_facturapos_line" style="<?php echo $sStyleReadLab_pie_facturapos; ?>"><?php echo $this->form_format_readonly("pie_facturapos", $this->form_encode_input($pie_facturapos_val)); ?></span><span id="id_read_off_pie_facturapos" class="css_read_off_pie_facturapos<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_pie_facturapos; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_pie_facturapos_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="pie_facturapos" id="id_sc_field_pie_facturapos" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $pie_facturapos; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pie_facturapos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pie_facturapos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_pie_facturapos_dumb = ('' == $sStyleHidden_pie_facturapos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_pie_facturapos_dumb" style="<?php echo $sStyleHidden_pie_facturapos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETROS VENTAS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['redondear']))
   {
       $this->nm_new_label['redondear'] = "Aprox. Precios de Venta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $redondear = $this->redondear;
   $sStyleHidden_redondear = '';
   if (isset($this->nmgp_cmp_hidden['redondear']) && $this->nmgp_cmp_hidden['redondear'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['redondear']);
       $sStyleHidden_redondear = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_redondear = 'display: none;';
   $sStyleReadInp_redondear = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['redondear']) && $this->nmgp_cmp_readonly['redondear'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['redondear']);
       $sStyleReadLab_redondear = '';
       $sStyleReadInp_redondear = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['redondear']) && $this->nmgp_cmp_hidden['redondear'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="redondear" value="<?php echo $this->form_encode_input($this->redondear) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_redondear_line" id="hidden_field_data_redondear" style="<?php echo $sStyleHidden_redondear; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_redondear_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_redondear_label" style=""><span id="id_label_redondear"><?php echo $this->nm_new_label['redondear']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["redondear"]) &&  $this->nmgp_cmp_readonly["redondear"] == "on") { 

$redondear_look = "";
 if ($this->redondear == "10") { $redondear_look .= "Decima" ;} 
 if ($this->redondear == "100") { $redondear_look .= "Centésima" ;} 
 if ($this->redondear == "1000") { $redondear_look .= "Milésima" ;} 
 if (empty($redondear_look)) { $redondear_look = $this->redondear; }
?>
<input type="hidden" name="redondear" value="<?php echo $this->form_encode_input($redondear) . "\">" . $redondear_look . ""; ?>
<?php } else { ?>
<?php

$redondear_look = "";
 if ($this->redondear == "10") { $redondear_look .= "Decima" ;} 
 if ($this->redondear == "100") { $redondear_look .= "Centésima" ;} 
 if ($this->redondear == "1000") { $redondear_look .= "Milésima" ;} 
 if (empty($redondear_look)) { $redondear_look = $this->redondear; }
?>
<span id="id_read_on_redondear" class="css_redondear_line"  style="<?php echo $sStyleReadLab_redondear; ?>"><?php echo $this->form_format_readonly("redondear", $this->form_encode_input($redondear_look)); ?></span><span id="id_read_off_redondear" class="css_read_off_redondear<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_redondear; ?>">
 <span id="idAjaxSelect_redondear" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_redondear_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_redondear" name="redondear" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '0'; ?>
 <option value="0">Ninguno</option>
 <option  value="10" <?php  if ($this->redondear == "10") { echo " selected" ;} ?>>Decima</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '10'; ?>
 <option  value="100" <?php  if ($this->redondear == "100") { echo " selected" ;} ?>>Centésima</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '100'; ?>
 <option  value="1000" <?php  if ($this->redondear == "1000") { echo " selected" ;} ?>>Milésima</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_redondear'][] = '1000'; ?>
 </select></span>
</span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('redondear')", "nm_mostra_mens('redondear')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_redondear_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_redondear_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pvp_x_sede']))
   {
       $this->nm_new_label['pvp_x_sede'] = "Precio de venta al publico";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pvp_x_sede = $this->pvp_x_sede;
   $sStyleHidden_pvp_x_sede = '';
   if (isset($this->nmgp_cmp_hidden['pvp_x_sede']) && $this->nmgp_cmp_hidden['pvp_x_sede'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pvp_x_sede']);
       $sStyleHidden_pvp_x_sede = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pvp_x_sede = 'display: none;';
   $sStyleReadInp_pvp_x_sede = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pvp_x_sede']) && $this->nmgp_cmp_readonly['pvp_x_sede'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pvp_x_sede']);
       $sStyleReadLab_pvp_x_sede = '';
       $sStyleReadInp_pvp_x_sede = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pvp_x_sede']) && $this->nmgp_cmp_hidden['pvp_x_sede'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pvp_x_sede" value="<?php echo $this->form_encode_input($this->pvp_x_sede) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_pvp_x_sede_line" id="hidden_field_data_pvp_x_sede" style="<?php echo $sStyleHidden_pvp_x_sede; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pvp_x_sede_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pvp_x_sede_label" style=""><span id="id_label_pvp_x_sede"><?php echo $this->nm_new_label['pvp_x_sede']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pvp_x_sede"]) &&  $this->nmgp_cmp_readonly["pvp_x_sede"] == "on") { 

$pvp_x_sede_look = "";
 if ($this->pvp_x_sede == "0") { $pvp_x_sede_look .= "PVP. DIFERENTE X SEDE" ;} 
 if ($this->pvp_x_sede == "1") { $pvp_x_sede_look .= "PVP. IGUAL EN TODAS LAS SEDES" ;} 
 if (empty($pvp_x_sede_look)) { $pvp_x_sede_look = $this->pvp_x_sede; }
?>
<input type="hidden" name="pvp_x_sede" value="<?php echo $this->form_encode_input($pvp_x_sede) . "\">" . $pvp_x_sede_look . ""; ?>
<?php } else { ?>
<?php

$pvp_x_sede_look = "";
 if ($this->pvp_x_sede == "0") { $pvp_x_sede_look .= "PVP. DIFERENTE X SEDE" ;} 
 if ($this->pvp_x_sede == "1") { $pvp_x_sede_look .= "PVP. IGUAL EN TODAS LAS SEDES" ;} 
 if (empty($pvp_x_sede_look)) { $pvp_x_sede_look = $this->pvp_x_sede; }
?>
<span id="id_read_on_pvp_x_sede" class="css_pvp_x_sede_line"  style="<?php echo $sStyleReadLab_pvp_x_sede; ?>"><?php echo $this->form_format_readonly("pvp_x_sede", $this->form_encode_input($pvp_x_sede_look)); ?></span><span id="id_read_off_pvp_x_sede" class="css_read_off_pvp_x_sede<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_pvp_x_sede; ?>">
 <span id="idAjaxSelect_pvp_x_sede" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_pvp_x_sede_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_pvp_x_sede" name="pvp_x_sede" size="1" alt="{type: 'select', enterTab: false}">
 <option  value="0" <?php  if ($this->pvp_x_sede == "0") { echo " selected" ;} ?><?php  if (empty($this->pvp_x_sede)) { echo " selected" ;} ?>>PVP. DIFERENTE X SEDE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_pvp_x_sede'][] = '0'; ?>
 <option  value="1" <?php  if ($this->pvp_x_sede == "1") { echo " selected" ;} ?>>PVP. IGUAL EN TODAS LAS SEDES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_pvp_x_sede'][] = '1'; ?>
 </select></span>
</span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('pvp_x_sede')", "nm_mostra_mens('pvp_x_sede')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pvp_x_sede_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pvp_x_sede_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['refe_art']))
   {
       $this->nm_new_label['refe_art'] = "Opciones Tirilla de venta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $refe_art = $this->refe_art;
   $sStyleHidden_refe_art = '';
   if (isset($this->nmgp_cmp_hidden['refe_art']) && $this->nmgp_cmp_hidden['refe_art'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['refe_art']);
       $sStyleHidden_refe_art = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_refe_art = 'display: none;';
   $sStyleReadInp_refe_art = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['refe_art']) && $this->nmgp_cmp_readonly['refe_art'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['refe_art']);
       $sStyleReadLab_refe_art = '';
       $sStyleReadInp_refe_art = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['refe_art']) && $this->nmgp_cmp_hidden['refe_art'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="refe_art" value="<?php echo $this->form_encode_input($this->refe_art) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->refe_art_1 = explode(";", trim($this->refe_art));
  } 
  else
  {
      if (empty($this->refe_art))
      {
          $this->refe_art_1= array(); 
          $this->refe_art= "";
      } 
      else
      {
          $this->refe_art_1= $this->refe_art; 
          $this->refe_art= ""; 
          foreach ($this->refe_art_1 as $cada_refe_art)
          {
             if (!empty($refe_art))
             {
                 $this->refe_art.= ";"; 
             } 
             $this->refe_art.= $cada_refe_art; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_refe_art_line" id="hidden_field_data_refe_art" style="<?php echo $sStyleHidden_refe_art; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_refe_art_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_refe_art_label" style=""><span id="id_label_refe_art"><?php echo $this->nm_new_label['refe_art']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["refe_art"]) &&  $this->nmgp_cmp_readonly["refe_art"] == "on") { 

$refe_art_look = "";
 if ($this->refe_art == "AC") { $refe_art_look .= "NOMBRE COMPLETO ARTICULO" ;} 
 if ($this->refe_art == "PN") { $refe_art_look .= "MOSTRAR PARTE NUMERO" ;} 
 if (empty($refe_art_look)) { $refe_art_look = $this->refe_art; }
?>
<input type="hidden" name="refe_art" value="<?php echo $this->form_encode_input($refe_art) . "\">" . $refe_art_look . ""; ?>
<?php } else { ?>

<?php

$refe_art_look = "";
 if ($this->refe_art == "AC") { $refe_art_look .= "NOMBRE COMPLETO ARTICULO" ;} 
 if ($this->refe_art == "PN") { $refe_art_look .= "MOSTRAR PARTE NUMERO" ;} 
 if (empty($refe_art_look)) { $refe_art_look = $this->refe_art; }
?>
<span id="id_read_on_refe_art" class="css_refe_art_line" style="<?php echo $sStyleReadLab_refe_art; ?>"><?php echo $this->form_format_readonly("refe_art", $this->form_encode_input($refe_art_look)); ?></span><span id="id_read_off_refe_art" class="css_read_off_refe_art css_refe_art_line" style="<?php echo $sStyleReadInp_refe_art; ?>"><?php echo "<div id=\"idAjaxCheckbox_refe_art\" style=\"display: inline-block\" class=\"css_refe_art_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_refe_art_line"><?php $tempOptionId = "id-opt-refe_art" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-refe_art sc-ui-checkbox-refe_art" name="refe_art[]" value="AC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_refe_art'][] = 'AC'; ?>
<?php  if (in_array("AC", $this->refe_art_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NOMBRE COMPLETO ARTICULO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_refe_art_line"><?php $tempOptionId = "id-opt-refe_art" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-refe_art sc-ui-checkbox-refe_art" name="refe_art[]" value="PN"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_refe_art'][] = 'PN'; ?>
<?php  if (in_array("PN", $this->refe_art_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MOSTRAR PARTE NUMERO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('refe_art')", "nm_mostra_mens('refe_art')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_refe_art_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_refe_art_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['calculo_rent']))
   {
       $this->nm_new_label['calculo_rent'] = "Calculo Rentabilidad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $calculo_rent = $this->calculo_rent;
   $sStyleHidden_calculo_rent = '';
   if (isset($this->nmgp_cmp_hidden['calculo_rent']) && $this->nmgp_cmp_hidden['calculo_rent'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['calculo_rent']);
       $sStyleHidden_calculo_rent = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_calculo_rent = 'display: none;';
   $sStyleReadInp_calculo_rent = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['calculo_rent']) && $this->nmgp_cmp_readonly['calculo_rent'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['calculo_rent']);
       $sStyleReadLab_calculo_rent = '';
       $sStyleReadInp_calculo_rent = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['calculo_rent']) && $this->nmgp_cmp_hidden['calculo_rent'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="calculo_rent" value="<?php echo $this->form_encode_input($this->calculo_rent) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_calculo_rent_line" id="hidden_field_data_calculo_rent" style="<?php echo $sStyleHidden_calculo_rent; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_calculo_rent_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_calculo_rent_label" style=""><span id="id_label_calculo_rent"><?php echo $this->nm_new_label['calculo_rent']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['calculo_rent']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['calculo_rent'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["calculo_rent"]) &&  $this->nmgp_cmp_readonly["calculo_rent"] == "on") { 

$calculo_rent_look = "";
 if ($this->calculo_rent == "0") { $calculo_rent_look .= "NO APLICA" ;} 
 if ($this->calculo_rent == "1") { $calculo_rent_look .= "RENTABILIDAD SOBRE COSTO" ;} 
 if ($this->calculo_rent == "2") { $calculo_rent_look .= "RENTABILIDAD SOBRE VENTA" ;} 
 if (empty($calculo_rent_look)) { $calculo_rent_look = $this->calculo_rent; }
?>
<input type="hidden" name="calculo_rent" value="<?php echo $this->form_encode_input($calculo_rent) . "\">" . $calculo_rent_look . ""; ?>
<?php } else { ?>
<?php

$calculo_rent_look = "";
 if ($this->calculo_rent == "0") { $calculo_rent_look .= "NO APLICA" ;} 
 if ($this->calculo_rent == "1") { $calculo_rent_look .= "RENTABILIDAD SOBRE COSTO" ;} 
 if ($this->calculo_rent == "2") { $calculo_rent_look .= "RENTABILIDAD SOBRE VENTA" ;} 
 if (empty($calculo_rent_look)) { $calculo_rent_look = $this->calculo_rent; }
?>
<span id="id_read_on_calculo_rent" class="css_calculo_rent_line"  style="<?php echo $sStyleReadLab_calculo_rent; ?>"><?php echo $this->form_format_readonly("calculo_rent", $this->form_encode_input($calculo_rent_look)); ?></span><span id="id_read_off_calculo_rent" class="css_read_off_calculo_rent<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_calculo_rent; ?>">
 <span id="idAjaxSelect_calculo_rent" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_calculo_rent_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_calculo_rent" name="calculo_rent" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = ''; ?>
 <option value=""></option>
 <option  value="0" <?php  if ($this->calculo_rent == "0") { echo " selected" ;} ?>>NO APLICA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '0'; ?>
 <option  value="1" <?php  if ($this->calculo_rent == "1") { echo " selected" ;} ?>>RENTABILIDAD SOBRE COSTO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '1'; ?>
 <option  value="2" <?php  if ($this->calculo_rent == "2") { echo " selected" ;} ?>>RENTABILIDAD SOBRE VENTA</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_calculo_rent'][] = '2'; ?>
 </select></span>
</span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('calculo_rent')", "nm_mostra_mens('calculo_rent')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_calculo_rent_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_calculo_rent_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rentabilidad_con_impuestos']))
   {
       $this->nm_new_label['rentabilidad_con_impuestos'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rentabilidad_con_impuestos = $this->rentabilidad_con_impuestos;
   $sStyleHidden_rentabilidad_con_impuestos = '';
   if (isset($this->nmgp_cmp_hidden['rentabilidad_con_impuestos']) && $this->nmgp_cmp_hidden['rentabilidad_con_impuestos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rentabilidad_con_impuestos']);
       $sStyleHidden_rentabilidad_con_impuestos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rentabilidad_con_impuestos = 'display: none;';
   $sStyleReadInp_rentabilidad_con_impuestos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rentabilidad_con_impuestos']) && $this->nmgp_cmp_readonly['rentabilidad_con_impuestos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rentabilidad_con_impuestos']);
       $sStyleReadLab_rentabilidad_con_impuestos = '';
       $sStyleReadInp_rentabilidad_con_impuestos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rentabilidad_con_impuestos']) && $this->nmgp_cmp_hidden['rentabilidad_con_impuestos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rentabilidad_con_impuestos" value="<?php echo $this->form_encode_input($this->rentabilidad_con_impuestos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->rentabilidad_con_impuestos_1 = explode(";", trim($this->rentabilidad_con_impuestos));
  } 
  else
  {
      if (empty($this->rentabilidad_con_impuestos))
      {
          $this->rentabilidad_con_impuestos_1= array(); 
      } 
      else
      {
          $this->rentabilidad_con_impuestos_1= $this->rentabilidad_con_impuestos; 
          $this->rentabilidad_con_impuestos= ""; 
          foreach ($this->rentabilidad_con_impuestos_1 as $cada_rentabilidad_con_impuestos)
          {
             if (!empty($rentabilidad_con_impuestos))
             {
                 $this->rentabilidad_con_impuestos.= ";"; 
             } 
             $this->rentabilidad_con_impuestos.= $cada_rentabilidad_con_impuestos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_rentabilidad_con_impuestos_line" id="hidden_field_data_rentabilidad_con_impuestos" style="<?php echo $sStyleHidden_rentabilidad_con_impuestos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rentabilidad_con_impuestos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rentabilidad_con_impuestos_label" style=""><span id="id_label_rentabilidad_con_impuestos"><?php echo $this->nm_new_label['rentabilidad_con_impuestos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rentabilidad_con_impuestos"]) &&  $this->nmgp_cmp_readonly["rentabilidad_con_impuestos"] == "on") { 

$rentabilidad_con_impuestos_look = "";
 if (in_array("1", $this->rentabilidad_con_impuestos_1))  { $rentabilidad_con_impuestos_look .= "RENTABILIDAD CON IMPUESTOS EN REPORTES<br />";} 
?>
<input type="hidden" name="rentabilidad_con_impuestos" value="<?php echo $this->form_encode_input($rentabilidad_con_impuestos) . "\">" . $rentabilidad_con_impuestos_look . ""; ?>
<?php } else { ?>

<?php

$rentabilidad_con_impuestos_look = "";
 if (in_array("1", $this->rentabilidad_con_impuestos_1))  { $rentabilidad_con_impuestos_look .= "RENTABILIDAD CON IMPUESTOS EN REPORTES<br />";} 
?>
<span id="id_read_on_rentabilidad_con_impuestos" class="css_rentabilidad_con_impuestos_line" style="<?php echo $sStyleReadLab_rentabilidad_con_impuestos; ?>"><?php echo $this->form_format_readonly("rentabilidad_con_impuestos", $this->form_encode_input($rentabilidad_con_impuestos_look)); ?></span><span id="id_read_off_rentabilidad_con_impuestos" class="css_read_off_rentabilidad_con_impuestos css_rentabilidad_con_impuestos_line" style="<?php echo $sStyleReadInp_rentabilidad_con_impuestos; ?>"><?php echo "<div id=\"idAjaxCheckbox_rentabilidad_con_impuestos\" style=\"display: inline-block\" class=\"css_rentabilidad_con_impuestos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_rentabilidad_con_impuestos_line"><?php $tempOptionId = "id-opt-rentabilidad_con_impuestos" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-rentabilidad_con_impuestos sc-ui-checkbox-rentabilidad_con_impuestos" name="rentabilidad_con_impuestos[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_rentabilidad_con_impuestos'][] = '1'; ?>
<?php  if (in_array("1", $this->rentabilidad_con_impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RENTABILIDAD CON IMPUESTOS EN REPORTES</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rentabilidad_con_impuestos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rentabilidad_con_impuestos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_rentabilidad_con_impuestos_dumb = ('' == $sStyleHidden_rentabilidad_con_impuestos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_rentabilidad_con_impuestos_dumb" style="<?php echo $sStyleHidden_rentabilidad_con_impuestos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETROS TRASLADOS</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['traslado_sin_exi']))
   {
       $this->nm_new_label['traslado_sin_exi'] = "Opciones de Traslado de Mercancía";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $traslado_sin_exi = $this->traslado_sin_exi;
   $sStyleHidden_traslado_sin_exi = '';
   if (isset($this->nmgp_cmp_hidden['traslado_sin_exi']) && $this->nmgp_cmp_hidden['traslado_sin_exi'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['traslado_sin_exi']);
       $sStyleHidden_traslado_sin_exi = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_traslado_sin_exi = 'display: none;';
   $sStyleReadInp_traslado_sin_exi = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['traslado_sin_exi']) && $this->nmgp_cmp_readonly['traslado_sin_exi'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['traslado_sin_exi']);
       $sStyleReadLab_traslado_sin_exi = '';
       $sStyleReadInp_traslado_sin_exi = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['traslado_sin_exi']) && $this->nmgp_cmp_hidden['traslado_sin_exi'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="traslado_sin_exi" value="<?php echo $this->form_encode_input($this->traslado_sin_exi) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->traslado_sin_exi_1 = explode(";", trim($this->traslado_sin_exi));
  } 
  else
  {
      if (empty($this->traslado_sin_exi))
      {
          $this->traslado_sin_exi_1= array(); 
          $this->traslado_sin_exi= "";
      } 
      else
      {
          $this->traslado_sin_exi_1= $this->traslado_sin_exi; 
          $this->traslado_sin_exi= ""; 
          foreach ($this->traslado_sin_exi_1 as $cada_traslado_sin_exi)
          {
             if (!empty($traslado_sin_exi))
             {
                 $this->traslado_sin_exi.= ";"; 
             } 
             $this->traslado_sin_exi.= $cada_traslado_sin_exi; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_traslado_sin_exi_line" id="hidden_field_data_traslado_sin_exi" style="<?php echo $sStyleHidden_traslado_sin_exi; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_traslado_sin_exi_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_traslado_sin_exi_label" style=""><span id="id_label_traslado_sin_exi"><?php echo $this->nm_new_label['traslado_sin_exi']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["traslado_sin_exi"]) &&  $this->nmgp_cmp_readonly["traslado_sin_exi"] == "on") { 

$traslado_sin_exi_look = "";
 if ($this->traslado_sin_exi == "1") { $traslado_sin_exi_look .= "Traslado Sin Existencia" ;} 
 if ($this->traslado_sin_exi == "2") { $traslado_sin_exi_look .= "Editar Costo" ;} 
 if ($this->traslado_sin_exi == "4") { $traslado_sin_exi_look .= "Códigos de Barra" ;} 
 if ($this->traslado_sin_exi == "5") { $traslado_sin_exi_look .= "Costos en PDF" ;} 
 if ($this->traslado_sin_exi == "6") { $traslado_sin_exi_look .= "Mostrar Costo + Impuestos" ;} 
 if (empty($traslado_sin_exi_look)) { $traslado_sin_exi_look = $this->traslado_sin_exi; }
?>
<input type="hidden" name="traslado_sin_exi" value="<?php echo $this->form_encode_input($traslado_sin_exi) . "\">" . $traslado_sin_exi_look . ""; ?>
<?php } else { ?>

<?php

$traslado_sin_exi_look = "";
 if ($this->traslado_sin_exi == "1") { $traslado_sin_exi_look .= "Traslado Sin Existencia" ;} 
 if ($this->traslado_sin_exi == "2") { $traslado_sin_exi_look .= "Editar Costo" ;} 
 if ($this->traslado_sin_exi == "4") { $traslado_sin_exi_look .= "Códigos de Barra" ;} 
 if ($this->traslado_sin_exi == "5") { $traslado_sin_exi_look .= "Costos en PDF" ;} 
 if ($this->traslado_sin_exi == "6") { $traslado_sin_exi_look .= "Mostrar Costo + Impuestos" ;} 
 if (empty($traslado_sin_exi_look)) { $traslado_sin_exi_look = $this->traslado_sin_exi; }
?>
<span id="id_read_on_traslado_sin_exi" class="css_traslado_sin_exi_line" style="<?php echo $sStyleReadLab_traslado_sin_exi; ?>"><?php echo $this->form_format_readonly("traslado_sin_exi", $this->form_encode_input($traslado_sin_exi_look)); ?></span><span id="id_read_off_traslado_sin_exi" class="css_read_off_traslado_sin_exi css_traslado_sin_exi_line" style="<?php echo $sStyleReadInp_traslado_sin_exi; ?>"><?php echo "<div id=\"idAjaxCheckbox_traslado_sin_exi\" style=\"display: inline-block\" class=\"css_traslado_sin_exi_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_traslado_sin_exi_line"><?php $tempOptionId = "id-opt-traslado_sin_exi" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-traslado_sin_exi sc-ui-checkbox-traslado_sin_exi" name="traslado_sin_exi[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '1'; ?>
<?php  if (in_array("1", $this->traslado_sin_exi_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Traslado Sin Existencia</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_traslado_sin_exi_line"><?php $tempOptionId = "id-opt-traslado_sin_exi" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-traslado_sin_exi sc-ui-checkbox-traslado_sin_exi" name="traslado_sin_exi[]" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '2'; ?>
<?php  if (in_array("2", $this->traslado_sin_exi_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Editar Costo</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_traslado_sin_exi_line"><?php $tempOptionId = "id-opt-traslado_sin_exi" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-traslado_sin_exi sc-ui-checkbox-traslado_sin_exi" name="traslado_sin_exi[]" value="4"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '4'; ?>
<?php  if (in_array("4", $this->traslado_sin_exi_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Códigos de Barra</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_traslado_sin_exi_line"><?php $tempOptionId = "id-opt-traslado_sin_exi" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-traslado_sin_exi sc-ui-checkbox-traslado_sin_exi" name="traslado_sin_exi[]" value="5"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '5'; ?>
<?php  if (in_array("5", $this->traslado_sin_exi_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Costos en PDF</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_traslado_sin_exi_line"><?php $tempOptionId = "id-opt-traslado_sin_exi" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-traslado_sin_exi sc-ui-checkbox-traslado_sin_exi" name="traslado_sin_exi[]" value="6"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_traslado_sin_exi'][] = '6'; ?>
<?php  if (in_array("6", $this->traslado_sin_exi_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Mostrar Costo + Impuestos</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('traslado_sin_exi')", "nm_mostra_mens('traslado_sin_exi')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_traslado_sin_exi_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_traslado_sin_exi_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_traslado_sin_exi_dumb = ('' == $sStyleHidden_traslado_sin_exi) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_traslado_sin_exi_dumb" style="<?php echo $sStyleHidden_traslado_sin_exi_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETRO DEVOLUCION VENTA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['parametro_devolucion']))
   {
       $this->nm_new_label['parametro_devolucion'] = "Tipo devolución venta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parametro_devolucion = $this->parametro_devolucion;
   $sStyleHidden_parametro_devolucion = '';
   if (isset($this->nmgp_cmp_hidden['parametro_devolucion']) && $this->nmgp_cmp_hidden['parametro_devolucion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parametro_devolucion']);
       $sStyleHidden_parametro_devolucion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parametro_devolucion = 'display: none;';
   $sStyleReadInp_parametro_devolucion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parametro_devolucion']) && $this->nmgp_cmp_readonly['parametro_devolucion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parametro_devolucion']);
       $sStyleReadLab_parametro_devolucion = '';
       $sStyleReadInp_parametro_devolucion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parametro_devolucion']) && $this->nmgp_cmp_hidden['parametro_devolucion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="parametro_devolucion" value="<?php echo $this->form_encode_input($this->parametro_devolucion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->parametro_devolucion_1 = explode(",", trim($this->parametro_devolucion));
  } 
  else
  {
      if (empty($this->parametro_devolucion))
      {
          $this->parametro_devolucion_1 = array(); 
      } 
      else
      {
          $this->parametro_devolucion_1 = $this->parametro_devolucion; 
          $this->parametro_devolucion= ""; 
          foreach ($this->parametro_devolucion_1 as $cada_parametro_devolucion)
          {
             if (!empty($this->parametro_devolucion))
             {
                 $this->parametro_devolucion.= ","; 
             } 
             $this->parametro_devolucion.= $cada_parametro_devolucion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_parametro_devolucion_line" id="hidden_field_data_parametro_devolucion" style="<?php echo $sStyleHidden_parametro_devolucion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_parametro_devolucion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_parametro_devolucion_label" style=""><span id="id_label_parametro_devolucion"><?php echo $this->nm_new_label['parametro_devolucion']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['parametro_devolucion']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['php_cmp_required']['parametro_devolucion'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parametro_devolucion"]) &&  $this->nmgp_cmp_readonly["parametro_devolucion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'] = array(); 
    }

   $old_value_actividad_economica = $this->actividad_economica;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_vigencia_coti = $this->vigencia_coti;
   $old_value_vig_fact_credito = $this->vig_fact_credito;
   $old_value_propina = $this->propina;
   $old_value_nombrecompra = $this->nombrecompra;
   $old_value_compras_consumo = $this->compras_consumo;
   $old_value_anticipo_cree = $this->anticipo_cree;
   $old_value_codigoempresa = $this->codigoempresa;
   $this->nm_tira_formatacao();


   $unformatted_value_actividad_economica = $this->actividad_economica;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_vigencia_coti = $this->vigencia_coti;
   $unformatted_value_vig_fact_credito = $this->vig_fact_credito;
   $unformatted_value_propina = $this->propina;
   $unformatted_value_nombrecompra = $this->nombrecompra;
   $unformatted_value_compras_consumo = $this->compras_consumo;
   $unformatted_value_anticipo_cree = $this->anticipo_cree;
   $unformatted_value_codigoempresa = $this->codigoempresa;

   $traslado_sin_exi_val_str = "''";
   if (!empty($this->traslado_sin_exi))
   {
       if (is_array($this->traslado_sin_exi))
       {
           $Tmp_array = $this->traslado_sin_exi;
       }
       else
       {
           $Tmp_array = explode(";", $this->traslado_sin_exi);
       }
       $traslado_sin_exi_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $traslado_sin_exi_val_str)
          {
             $traslado_sin_exi_val_str .= ", ";
          }
          $traslado_sin_exi_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $precio_notadebito_prov_val_str = "";
   if (!empty($this->precio_notadebito_prov))
   {
       if (is_array($this->precio_notadebito_prov))
       {
           $Tmp_array = $this->precio_notadebito_prov;
       }
       else
       {
           $Tmp_array = explode(";", $this->precio_notadebito_prov);
       }
       $precio_notadebito_prov_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $precio_notadebito_prov_val_str)
          {
             $precio_notadebito_prov_val_str .= ", ";
          }
          $precio_notadebito_prov_val_str .= $Tmp_val_cmp;
       }
   }
   $parametro_devolucion_val_str = "''";
   if (!empty($this->parametro_devolucion))
   {
       if (is_array($this->parametro_devolucion))
       {
           $Tmp_array = $this->parametro_devolucion;
       }
       else
       {
           $Tmp_array = explode(",", $this->parametro_devolucion);
       }
       $parametro_devolucion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $parametro_devolucion_val_str)
          {
             $parametro_devolucion_val_str .= ", ";
          }
          $parametro_devolucion_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $refe_art_val_str = "''";
   if (!empty($this->refe_art))
   {
       if (is_array($this->refe_art))
       {
           $Tmp_array = $this->refe_art;
       }
       else
       {
           $Tmp_array = explode(";", $this->refe_art);
       }
       $refe_art_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $refe_art_val_str)
          {
             $refe_art_val_str .= ", ";
          }
          $refe_art_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_proveedor_val_str = "";
   if (!empty($this->lista_proveedor))
   {
       if (is_array($this->lista_proveedor))
       {
           $Tmp_array = $this->lista_proveedor;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_proveedor);
       }
       $lista_proveedor_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_proveedor_val_str)
          {
             $lista_proveedor_val_str .= ", ";
          }
          $lista_proveedor_val_str .= $Tmp_val_cmp;
       }
   }
   $rentabilidad_con_impuestos_val_str = "";
   if (!empty($this->rentabilidad_con_impuestos))
   {
       if (is_array($this->rentabilidad_con_impuestos))
       {
           $Tmp_array = $this->rentabilidad_con_impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->rentabilidad_con_impuestos);
       }
       $rentabilidad_con_impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $rentabilidad_con_impuestos_val_str)
          {
             $rentabilidad_con_impuestos_val_str .= ", ";
          }
          $rentabilidad_con_impuestos_val_str .= $Tmp_val_cmp;
       }
   }
   $inv_precio_venta_unico_val_str = "";
   if (!empty($this->inv_precio_venta_unico))
   {
       if (is_array($this->inv_precio_venta_unico))
       {
           $Tmp_array = $this->inv_precio_venta_unico;
       }
       else
       {
           $Tmp_array = explode(";", $this->inv_precio_venta_unico);
       }
       $inv_precio_venta_unico_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $inv_precio_venta_unico_val_str)
          {
             $inv_precio_venta_unico_val_str .= ", ";
          }
          $inv_precio_venta_unico_val_str .= $Tmp_val_cmp;
       }
   }
   $sol_bodegasal_val_str = "";
   if (!empty($this->sol_bodegasal))
   {
       if (is_array($this->sol_bodegasal))
       {
           $Tmp_array = $this->sol_bodegasal;
       }
       else
       {
           $Tmp_array = explode(";", $this->sol_bodegasal);
       }
       $sol_bodegasal_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sol_bodegasal_val_str)
          {
             $sol_bodegasal_val_str .= ", ";
          }
          $sol_bodegasal_val_str .= $Tmp_val_cmp;
       }
   }
   $firma_salida_val_str = "";
   if (!empty($this->firma_salida))
   {
       if (is_array($this->firma_salida))
       {
           $Tmp_array = $this->firma_salida;
       }
       else
       {
           $Tmp_array = explode(";", $this->firma_salida);
       }
       $firma_salida_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $firma_salida_val_str)
          {
             $firma_salida_val_str .= ", ";
          }
          $firma_salida_val_str .= $Tmp_val_cmp;
       }
   }
   $cont_manual_val_str = "";
   if (!empty($this->cont_manual))
   {
       if (is_array($this->cont_manual))
       {
           $Tmp_array = $this->cont_manual;
       }
       else
       {
           $Tmp_array = explode(";", $this->cont_manual);
       }
       $cont_manual_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $cont_manual_val_str)
          {
             $cont_manual_val_str .= ", ";
          }
          $cont_manual_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM devolucion_venta_tipo  ORDER BY descripcion";

   $this->actividad_economica = $old_value_actividad_economica;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->vigencia_coti = $old_value_vigencia_coti;
   $this->vig_fact_credito = $old_value_vig_fact_credito;
   $this->propina = $old_value_propina;
   $this->nombrecompra = $old_value_nombrecompra;
   $this->compras_consumo = $old_value_compras_consumo;
   $this->anticipo_cree = $old_value_anticipo_cree;
   $this->codigoempresa = $old_value_codigoempresa;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_parametro_devolucion'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $parametro_devolucion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->parametro_devolucion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $parametro_devolucion_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="parametro_devolucion" value="<?php echo $this->form_encode_input($parametro_devolucion) . "\">" . $parametro_devolucion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_parametro_devolucion();
   $x = 0 ; 
   $parametro_devolucion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->parametro_devolucion_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $parametro_devolucion_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_parametro_devolucion\" class=\"css_parametro_devolucion_line\" style=\"" .  $sStyleReadLab_parametro_devolucion . "\">" . $this->form_format_readonly("parametro_devolucion", $this->form_encode_input($parametro_devolucion_look)) . "</span><span id=\"id_read_off_parametro_devolucion\" class=\"css_read_off_parametro_devolucion css_parametro_devolucion_line\" style=\"" . $sStyleReadInp_parametro_devolucion . "\">";
   echo "<div id=\"idAjaxCheckbox_parametro_devolucion\" class=\"css_parametro_devolucion_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 4)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_parametro_devolucion_line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-parametro_devolucion-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-parametro_devolucion sc-ui-checkbox-parametro_devolucion\" name=\"parametro_devolucion[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->parametro_devolucion_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->parametro_devolucion)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          echo "      </div>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('parametro_devolucion')", "nm_mostra_mens('parametro_devolucion')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_parametro_devolucion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_parametro_devolucion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_parametro_devolucion_dumb = ('' == $sStyleHidden_parametro_devolucion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_parametro_devolucion_dumb" style="<?php echo $sStyleHidden_parametro_devolucion_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETRO INVENTARIO</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['param_inv_manual']))
   {
       $this->nm_new_label['param_inv_manual'] = "Método de contabilizar ajuste inventario manual";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $param_inv_manual = $this->param_inv_manual;
   $sStyleHidden_param_inv_manual = '';
   if (isset($this->nmgp_cmp_hidden['param_inv_manual']) && $this->nmgp_cmp_hidden['param_inv_manual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['param_inv_manual']);
       $sStyleHidden_param_inv_manual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_param_inv_manual = 'display: none;';
   $sStyleReadInp_param_inv_manual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['param_inv_manual']) && $this->nmgp_cmp_readonly['param_inv_manual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['param_inv_manual']);
       $sStyleReadLab_param_inv_manual = '';
       $sStyleReadInp_param_inv_manual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['param_inv_manual']) && $this->nmgp_cmp_hidden['param_inv_manual'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="param_inv_manual" value="<?php echo $this->form_encode_input($this->param_inv_manual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_param_inv_manual_line" id="hidden_field_data_param_inv_manual" style="<?php echo $sStyleHidden_param_inv_manual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_param_inv_manual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_param_inv_manual_label" style=""><span id="id_label_param_inv_manual"><?php echo $this->nm_new_label['param_inv_manual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["param_inv_manual"]) &&  $this->nmgp_cmp_readonly["param_inv_manual"] == "on") { 

$param_inv_manual_look = "";
 if ($this->param_inv_manual == "1") { $param_inv_manual_look .= "CUENTA CONTABLE DEL GRUPO" ;} 
 if ($this->param_inv_manual == "2") { $param_inv_manual_look .= "CUENTA CONTABLE DEL MODELO" ;} 
 if (empty($param_inv_manual_look)) { $param_inv_manual_look = $this->param_inv_manual; }
?>
<input type="hidden" name="param_inv_manual" value="<?php echo $this->form_encode_input($param_inv_manual) . "\">" . $param_inv_manual_look . ""; ?>
<?php } else { ?>
<?php

$param_inv_manual_look = "";
 if ($this->param_inv_manual == "1") { $param_inv_manual_look .= "CUENTA CONTABLE DEL GRUPO" ;} 
 if ($this->param_inv_manual == "2") { $param_inv_manual_look .= "CUENTA CONTABLE DEL MODELO" ;} 
 if (empty($param_inv_manual_look)) { $param_inv_manual_look = $this->param_inv_manual; }
?>
<span id="id_read_on_param_inv_manual" class="css_param_inv_manual_line"  style="<?php echo $sStyleReadLab_param_inv_manual; ?>"><?php echo $this->form_format_readonly("param_inv_manual", $this->form_encode_input($param_inv_manual_look)); ?></span><span id="id_read_off_param_inv_manual" class="css_read_off_param_inv_manual<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_param_inv_manual; ?>">
 <span id="idAjaxSelect_param_inv_manual" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_param_inv_manual_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_param_inv_manual" name="param_inv_manual" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_param_inv_manual'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->param_inv_manual == "1") { echo " selected" ;} ?>>CUENTA CONTABLE DEL GRUPO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_param_inv_manual'][] = '1'; ?>
 <option  value="2" <?php  if ($this->param_inv_manual == "2") { echo " selected" ;} ?>>CUENTA CONTABLE DEL MODELO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_param_inv_manual'][] = '2'; ?>
 </select></span>
</span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('param_inv_manual')", "nm_mostra_mens('param_inv_manual')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_param_inv_manual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_param_inv_manual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['precio_notadebito_prov']))
   {
       $this->nm_new_label['precio_notadebito_prov'] = "Deshabilitar campo Valor en  Nota Debito Factura  Proveedor";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $precio_notadebito_prov = $this->precio_notadebito_prov;
   $sStyleHidden_precio_notadebito_prov = '';
   if (isset($this->nmgp_cmp_hidden['precio_notadebito_prov']) && $this->nmgp_cmp_hidden['precio_notadebito_prov'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['precio_notadebito_prov']);
       $sStyleHidden_precio_notadebito_prov = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_precio_notadebito_prov = 'display: none;';
   $sStyleReadInp_precio_notadebito_prov = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['precio_notadebito_prov']) && $this->nmgp_cmp_readonly['precio_notadebito_prov'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['precio_notadebito_prov']);
       $sStyleReadLab_precio_notadebito_prov = '';
       $sStyleReadInp_precio_notadebito_prov = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['precio_notadebito_prov']) && $this->nmgp_cmp_hidden['precio_notadebito_prov'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="precio_notadebito_prov" value="<?php echo $this->form_encode_input($this->precio_notadebito_prov) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->precio_notadebito_prov_1 = explode(";", trim($this->precio_notadebito_prov));
  } 
  else
  {
      if (empty($this->precio_notadebito_prov))
      {
          $this->precio_notadebito_prov_1= array(); 
      } 
      else
      {
          $this->precio_notadebito_prov_1= $this->precio_notadebito_prov; 
          $this->precio_notadebito_prov= ""; 
          foreach ($this->precio_notadebito_prov_1 as $cada_precio_notadebito_prov)
          {
             if (!empty($precio_notadebito_prov))
             {
                 $this->precio_notadebito_prov.= ";"; 
             } 
             $this->precio_notadebito_prov.= $cada_precio_notadebito_prov; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_precio_notadebito_prov_line" id="hidden_field_data_precio_notadebito_prov" style="<?php echo $sStyleHidden_precio_notadebito_prov; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_precio_notadebito_prov_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_precio_notadebito_prov_label" style=""><span id="id_label_precio_notadebito_prov"><?php echo $this->nm_new_label['precio_notadebito_prov']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["precio_notadebito_prov"]) &&  $this->nmgp_cmp_readonly["precio_notadebito_prov"] == "on") { 

$precio_notadebito_prov_look = "";
 if (in_array("1", $this->precio_notadebito_prov_1))  { $precio_notadebito_prov_look .= "<br />";} 
?>
<input type="hidden" name="precio_notadebito_prov" value="<?php echo $this->form_encode_input($precio_notadebito_prov) . "\">" . $precio_notadebito_prov_look . ""; ?>
<?php } else { ?>

<?php

$precio_notadebito_prov_look = "";
 if (in_array("1", $this->precio_notadebito_prov_1))  { $precio_notadebito_prov_look .= "<br />";} 
?>
<span id="id_read_on_precio_notadebito_prov" class="css_precio_notadebito_prov_line" style="<?php echo $sStyleReadLab_precio_notadebito_prov; ?>"><?php echo $this->form_format_readonly("precio_notadebito_prov", $this->form_encode_input($precio_notadebito_prov_look)); ?></span><span id="id_read_off_precio_notadebito_prov" class="css_read_off_precio_notadebito_prov css_precio_notadebito_prov_line" style="<?php echo $sStyleReadInp_precio_notadebito_prov; ?>"><?php echo "<div id=\"idAjaxCheckbox_precio_notadebito_prov\" style=\"display: inline-block\" class=\"css_precio_notadebito_prov_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_precio_notadebito_prov_line"><?php $tempOptionId = "id-opt-precio_notadebito_prov" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-precio_notadebito_prov sc-ui-checkbox-precio_notadebito_prov" name="precio_notadebito_prov[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_precio_notadebito_prov'][] = '1'; ?>
<?php  if (in_array("1", $this->precio_notadebito_prov_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('precio_notadebito_prov')", "nm_mostra_mens('precio_notadebito_prov')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_precio_notadebito_prov_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_precio_notadebito_prov_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['inv_precio_venta_unico']))
   {
       $this->nm_new_label['inv_precio_venta_unico'] = "¿Precio Venta unico para todas las sedes?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inv_precio_venta_unico = $this->inv_precio_venta_unico;
   $sStyleHidden_inv_precio_venta_unico = '';
   if (isset($this->nmgp_cmp_hidden['inv_precio_venta_unico']) && $this->nmgp_cmp_hidden['inv_precio_venta_unico'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inv_precio_venta_unico']);
       $sStyleHidden_inv_precio_venta_unico = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inv_precio_venta_unico = 'display: none;';
   $sStyleReadInp_inv_precio_venta_unico = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inv_precio_venta_unico']) && $this->nmgp_cmp_readonly['inv_precio_venta_unico'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inv_precio_venta_unico']);
       $sStyleReadLab_inv_precio_venta_unico = '';
       $sStyleReadInp_inv_precio_venta_unico = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inv_precio_venta_unico']) && $this->nmgp_cmp_hidden['inv_precio_venta_unico'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="inv_precio_venta_unico" value="<?php echo $this->form_encode_input($this->inv_precio_venta_unico) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->inv_precio_venta_unico_1 = explode(";", trim($this->inv_precio_venta_unico));
  } 
  else
  {
      if (empty($this->inv_precio_venta_unico))
      {
          $this->inv_precio_venta_unico_1= array(); 
      } 
      else
      {
          $this->inv_precio_venta_unico_1= $this->inv_precio_venta_unico; 
          $this->inv_precio_venta_unico= ""; 
          foreach ($this->inv_precio_venta_unico_1 as $cada_inv_precio_venta_unico)
          {
             if (!empty($inv_precio_venta_unico))
             {
                 $this->inv_precio_venta_unico.= ";"; 
             } 
             $this->inv_precio_venta_unico.= $cada_inv_precio_venta_unico; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_inv_precio_venta_unico_line" id="hidden_field_data_inv_precio_venta_unico" style="<?php echo $sStyleHidden_inv_precio_venta_unico; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inv_precio_venta_unico_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inv_precio_venta_unico_label" style=""><span id="id_label_inv_precio_venta_unico"><?php echo $this->nm_new_label['inv_precio_venta_unico']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">El artículo solo manejará un precio<br />
por unidad de medida y<br />
en cada lista para todas las sedes</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">El artículo solo manejará un precio<br />
por unidad de medida y<br />
en cada lista para todas las sedes</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inv_precio_venta_unico"]) &&  $this->nmgp_cmp_readonly["inv_precio_venta_unico"] == "on") { 

$inv_precio_venta_unico_look = "";
 if (in_array("1", $this->inv_precio_venta_unico_1))  { $inv_precio_venta_unico_look .= "<br />";} 
?>
<input type="hidden" name="inv_precio_venta_unico" value="<?php echo $this->form_encode_input($inv_precio_venta_unico) . "\">" . $inv_precio_venta_unico_look . ""; ?>
<?php } else { ?>

<?php

$inv_precio_venta_unico_look = "";
 if (in_array("1", $this->inv_precio_venta_unico_1))  { $inv_precio_venta_unico_look .= "<br />";} 
?>
<span id="id_read_on_inv_precio_venta_unico" class="css_inv_precio_venta_unico_line" style="<?php echo $sStyleReadLab_inv_precio_venta_unico; ?>"><?php echo $this->form_format_readonly("inv_precio_venta_unico", $this->form_encode_input($inv_precio_venta_unico_look)); ?></span><span id="id_read_off_inv_precio_venta_unico" class="css_read_off_inv_precio_venta_unico css_inv_precio_venta_unico_line" style="<?php echo $sStyleReadInp_inv_precio_venta_unico; ?>"><?php echo "<div id=\"idAjaxCheckbox_inv_precio_venta_unico\" style=\"display: inline-block\" class=\"css_inv_precio_venta_unico_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_inv_precio_venta_unico_line"><?php $tempOptionId = "id-opt-inv_precio_venta_unico" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-inv_precio_venta_unico sc-ui-checkbox-inv_precio_venta_unico" name="inv_precio_venta_unico[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_inv_precio_venta_unico'][] = '1'; ?>
<?php  if (in_array("1", $this->inv_precio_venta_unico_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inv_precio_venta_unico_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inv_precio_venta_unico_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_inv_precio_venta_unico_dumb = ('' == $sStyleHidden_inv_precio_venta_unico) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_inv_precio_venta_unico_dumb" style="<?php echo $sStyleHidden_inv_precio_venta_unico_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETRO RESTAURANTE</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['propina']))
    {
        $this->nm_new_label['propina'] = "Porcentaje de propina (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $propina = $this->propina;
   $sStyleHidden_propina = '';
   if (isset($this->nmgp_cmp_hidden['propina']) && $this->nmgp_cmp_hidden['propina'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['propina']);
       $sStyleHidden_propina = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_propina = 'display: none;';
   $sStyleReadInp_propina = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['propina']) && $this->nmgp_cmp_readonly['propina'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['propina']);
       $sStyleReadLab_propina = '';
       $sStyleReadInp_propina = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['propina']) && $this->nmgp_cmp_hidden['propina'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="propina" value="<?php echo $this->form_encode_input($propina) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_propina_line" id="hidden_field_data_propina" style="<?php echo $sStyleHidden_propina; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_propina_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_propina_label" style=""><span id="id_label_propina"><?php echo $this->nm_new_label['propina']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["propina"]) &&  $this->nmgp_cmp_readonly["propina"] == "on") { 

 ?>
<input type="hidden" name="propina" value="<?php echo $this->form_encode_input($propina) . "\">" . $propina . ""; ?>
<?php } else { ?>
<span id="id_read_on_propina" class="sc-ui-readonly-propina css_propina_line" style="<?php echo $sStyleReadLab_propina; ?>"><?php echo $this->form_format_readonly("propina", $this->form_encode_input($this->propina)); ?></span><span id="id_read_off_propina" class="css_read_off_propina<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_propina; ?>">
 <input class="sc-js-input scFormObjectOdd css_propina_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_propina" type=text name="propina" value="<?php echo $this->form_encode_input($propina) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['propina']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['propina']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['propina']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['propina']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('propina')", "nm_mostra_mens('propina')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_propina_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_propina_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_propina_dumb = ('' == $sStyleHidden_propina) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_propina_dumb" style="<?php echo $sStyleHidden_propina_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont">PARAMETROS DOC. ELECTR.</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['deo_elect_formato_pdf']))
    {
        $this->nm_new_label['deo_elect_formato_pdf'] = "Usar formato PDF de:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $deo_elect_formato_pdf = $this->deo_elect_formato_pdf;
   $sStyleHidden_deo_elect_formato_pdf = '';
   if (isset($this->nmgp_cmp_hidden['deo_elect_formato_pdf']) && $this->nmgp_cmp_hidden['deo_elect_formato_pdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['deo_elect_formato_pdf']);
       $sStyleHidden_deo_elect_formato_pdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_deo_elect_formato_pdf = 'display: none;';
   $sStyleReadInp_deo_elect_formato_pdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['deo_elect_formato_pdf']) && $this->nmgp_cmp_readonly['deo_elect_formato_pdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['deo_elect_formato_pdf']);
       $sStyleReadLab_deo_elect_formato_pdf = '';
       $sStyleReadInp_deo_elect_formato_pdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['deo_elect_formato_pdf']) && $this->nmgp_cmp_hidden['deo_elect_formato_pdf'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="deo_elect_formato_pdf" value="<?php echo $this->form_encode_input($deo_elect_formato_pdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_deo_elect_formato_pdf_line" id="hidden_field_data_deo_elect_formato_pdf" style="<?php echo $sStyleHidden_deo_elect_formato_pdf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_deo_elect_formato_pdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_deo_elect_formato_pdf_label" style=""><span id="id_label_deo_elect_formato_pdf"><?php echo $this->nm_new_label['deo_elect_formato_pdf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["deo_elect_formato_pdf"]) &&  $this->nmgp_cmp_readonly["deo_elect_formato_pdf"] == "on") { 

 if ("0" == $this->deo_elect_formato_pdf) { $deo_elect_formato_pdf_look = "Proveedor tecnológico";} 
 if ("1" == $this->deo_elect_formato_pdf) { $deo_elect_formato_pdf_look = "T-ONE ERP";} 
?>
<input type="hidden" name="deo_elect_formato_pdf" value="<?php echo $this->form_encode_input($deo_elect_formato_pdf) . "\">" . $deo_elect_formato_pdf_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->deo_elect_formato_pdf) { $deo_elect_formato_pdf_look = "Proveedor tecnológico";} 
 if ("1" == $this->deo_elect_formato_pdf) { $deo_elect_formato_pdf_look = "T-ONE ERP";} 
?>
<span id="id_read_on_deo_elect_formato_pdf"  class="css_deo_elect_formato_pdf_line" style="<?php echo $sStyleReadLab_deo_elect_formato_pdf; ?>"><?php echo $this->form_format_readonly("deo_elect_formato_pdf", $this->form_encode_input($deo_elect_formato_pdf_look)); ?></span><span id="id_read_off_deo_elect_formato_pdf" class="css_read_off_deo_elect_formato_pdf css_deo_elect_formato_pdf_line" style="<?php echo $sStyleReadInp_deo_elect_formato_pdf; ?>"><div id="idAjaxRadio_deo_elect_formato_pdf" style="display: inline-block"  class="css_deo_elect_formato_pdf_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_deo_elect_formato_pdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-deo_elect_formato_pdf" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-deo_elect_formato_pdf sc-ui-radio-deo_elect_formato_pdf" type=radio name="deo_elect_formato_pdf" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf'][] = '0'; ?>
<?php  if ("0" == $this->deo_elect_formato_pdf)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Proveedor tecnológico</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_deo_elect_formato_pdf_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-deo_elect_formato_pdf" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-deo_elect_formato_pdf sc-ui-radio-deo_elect_formato_pdf" type=radio name="deo_elect_formato_pdf" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_deo_elect_formato_pdf'][] = '1'; ?>
<?php  if ("1" == $this->deo_elect_formato_pdf)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">T-ONE ERP</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_deo_elect_formato_pdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_deo_elect_formato_pdf_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_deo_elect_formato_pdf_dumb = ('' == $sStyleHidden_deo_elect_formato_pdf) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_deo_elect_formato_pdf_dumb" style="<?php echo $sStyleHidden_deo_elect_formato_pdf_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_11"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETROS BODEGA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['sol_bodegasal']))
   {
       $this->nm_new_label['sol_bodegasal'] = "Solicitud Obligatoria en salida de materiales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sol_bodegasal = $this->sol_bodegasal;
   $sStyleHidden_sol_bodegasal = '';
   if (isset($this->nmgp_cmp_hidden['sol_bodegasal']) && $this->nmgp_cmp_hidden['sol_bodegasal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sol_bodegasal']);
       $sStyleHidden_sol_bodegasal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sol_bodegasal = 'display: none;';
   $sStyleReadInp_sol_bodegasal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sol_bodegasal']) && $this->nmgp_cmp_readonly['sol_bodegasal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sol_bodegasal']);
       $sStyleReadLab_sol_bodegasal = '';
       $sStyleReadInp_sol_bodegasal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sol_bodegasal']) && $this->nmgp_cmp_hidden['sol_bodegasal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sol_bodegasal" value="<?php echo $this->form_encode_input($this->sol_bodegasal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->sol_bodegasal_1 = explode(";", trim($this->sol_bodegasal));
  } 
  else
  {
      if (empty($this->sol_bodegasal))
      {
          $this->sol_bodegasal_1= array(); 
      } 
      else
      {
          $this->sol_bodegasal_1= $this->sol_bodegasal; 
          $this->sol_bodegasal= ""; 
          foreach ($this->sol_bodegasal_1 as $cada_sol_bodegasal)
          {
             if (!empty($sol_bodegasal))
             {
                 $this->sol_bodegasal.= ";"; 
             } 
             $this->sol_bodegasal.= $cada_sol_bodegasal; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_sol_bodegasal_line" id="hidden_field_data_sol_bodegasal" style="<?php echo $sStyleHidden_sol_bodegasal; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sol_bodegasal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sol_bodegasal_label" style=""><span id="id_label_sol_bodegasal"><?php echo $this->nm_new_label['sol_bodegasal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sol_bodegasal"]) &&  $this->nmgp_cmp_readonly["sol_bodegasal"] == "on") { 

$sol_bodegasal_look = "";
 if (in_array("1", $this->sol_bodegasal_1))  { $sol_bodegasal_look .= "<br />";} 
?>
<input type="hidden" name="sol_bodegasal" value="<?php echo $this->form_encode_input($sol_bodegasal) . "\">" . $sol_bodegasal_look . ""; ?>
<?php } else { ?>

<?php

$sol_bodegasal_look = "";
 if (in_array("1", $this->sol_bodegasal_1))  { $sol_bodegasal_look .= "<br />";} 
?>
<span id="id_read_on_sol_bodegasal" class="css_sol_bodegasal_line" style="<?php echo $sStyleReadLab_sol_bodegasal; ?>"><?php echo $this->form_format_readonly("sol_bodegasal", $this->form_encode_input($sol_bodegasal_look)); ?></span><span id="id_read_off_sol_bodegasal" class="css_read_off_sol_bodegasal css_sol_bodegasal_line" style="<?php echo $sStyleReadInp_sol_bodegasal; ?>"><?php echo "<div id=\"idAjaxCheckbox_sol_bodegasal\" style=\"display: inline-block\" class=\"css_sol_bodegasal_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sol_bodegasal_line"><?php $tempOptionId = "id-opt-sol_bodegasal" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-sol_bodegasal sc-ui-checkbox-sol_bodegasal" name="sol_bodegasal[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_sol_bodegasal'][] = '1'; ?>
<?php  if (in_array("1", $this->sol_bodegasal_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sol_bodegasal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sol_bodegasal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['firma_salida']))
   {
       $this->nm_new_label['firma_salida'] = "Nombre y Firma  obligatoria en salida de materiales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $firma_salida = $this->firma_salida;
   $sStyleHidden_firma_salida = '';
   if (isset($this->nmgp_cmp_hidden['firma_salida']) && $this->nmgp_cmp_hidden['firma_salida'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['firma_salida']);
       $sStyleHidden_firma_salida = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_firma_salida = 'display: none;';
   $sStyleReadInp_firma_salida = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['firma_salida']) && $this->nmgp_cmp_readonly['firma_salida'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['firma_salida']);
       $sStyleReadLab_firma_salida = '';
       $sStyleReadInp_firma_salida = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['firma_salida']) && $this->nmgp_cmp_hidden['firma_salida'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="firma_salida" value="<?php echo $this->form_encode_input($this->firma_salida) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->firma_salida_1 = explode(";", trim($this->firma_salida));
  } 
  else
  {
      if (empty($this->firma_salida))
      {
          $this->firma_salida_1= array(); 
      } 
      else
      {
          $this->firma_salida_1= $this->firma_salida; 
          $this->firma_salida= ""; 
          foreach ($this->firma_salida_1 as $cada_firma_salida)
          {
             if (!empty($firma_salida))
             {
                 $this->firma_salida.= ";"; 
             } 
             $this->firma_salida.= $cada_firma_salida; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_firma_salida_line" id="hidden_field_data_firma_salida" style="<?php echo $sStyleHidden_firma_salida; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_firma_salida_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_firma_salida_label" style=""><span id="id_label_firma_salida"><?php echo $this->nm_new_label['firma_salida']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["firma_salida"]) &&  $this->nmgp_cmp_readonly["firma_salida"] == "on") { 

$firma_salida_look = "";
 if (in_array("1", $this->firma_salida_1))  { $firma_salida_look .= "<br />";} 
?>
<input type="hidden" name="firma_salida" value="<?php echo $this->form_encode_input($firma_salida) . "\">" . $firma_salida_look . ""; ?>
<?php } else { ?>

<?php

$firma_salida_look = "";
 if (in_array("1", $this->firma_salida_1))  { $firma_salida_look .= "<br />";} 
?>
<span id="id_read_on_firma_salida" class="css_firma_salida_line" style="<?php echo $sStyleReadLab_firma_salida; ?>"><?php echo $this->form_format_readonly("firma_salida", $this->form_encode_input($firma_salida_look)); ?></span><span id="id_read_off_firma_salida" class="css_read_off_firma_salida css_firma_salida_line" style="<?php echo $sStyleReadInp_firma_salida; ?>"><?php echo "<div id=\"idAjaxCheckbox_firma_salida\" style=\"display: inline-block\" class=\"css_firma_salida_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_firma_salida_line"><?php $tempOptionId = "id-opt-firma_salida" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-firma_salida sc-ui-checkbox-firma_salida" name="firma_salida[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_firma_salida'][] = '1'; ?>
<?php  if (in_array("1", $this->firma_salida_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_firma_salida_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_firma_salida_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_firma_salida_dumb = ('' == $sStyleHidden_firma_salida) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_firma_salida_dumb" style="<?php echo $sStyleHidden_firma_salida_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_12"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_12"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_12" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">PARAMETROS COMPRA</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cont_manual']))
   {
       $this->nm_new_label['cont_manual'] = "Causación - Contabilidad  Manual ";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cont_manual = $this->cont_manual;
   $sStyleHidden_cont_manual = '';
   if (isset($this->nmgp_cmp_hidden['cont_manual']) && $this->nmgp_cmp_hidden['cont_manual'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cont_manual']);
       $sStyleHidden_cont_manual = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cont_manual = 'display: none;';
   $sStyleReadInp_cont_manual = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cont_manual']) && $this->nmgp_cmp_readonly['cont_manual'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cont_manual']);
       $sStyleReadLab_cont_manual = '';
       $sStyleReadInp_cont_manual = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cont_manual']) && $this->nmgp_cmp_hidden['cont_manual'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cont_manual" value="<?php echo $this->form_encode_input($this->cont_manual) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->cont_manual_1 = explode(";", trim($this->cont_manual));
  } 
  else
  {
      if (empty($this->cont_manual))
      {
          $this->cont_manual_1= array(); 
      } 
      else
      {
          $this->cont_manual_1= $this->cont_manual; 
          $this->cont_manual= ""; 
          foreach ($this->cont_manual_1 as $cada_cont_manual)
          {
             if (!empty($cont_manual))
             {
                 $this->cont_manual.= ";"; 
             } 
             $this->cont_manual.= $cada_cont_manual; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_cont_manual_line" id="hidden_field_data_cont_manual" style="<?php echo $sStyleHidden_cont_manual; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cont_manual_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cont_manual_label" style=""><span id="id_label_cont_manual"><?php echo $this->nm_new_label['cont_manual']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cont_manual"]) &&  $this->nmgp_cmp_readonly["cont_manual"] == "on") { 

$cont_manual_look = "";
 if (in_array("1", $this->cont_manual_1))  { $cont_manual_look .= "<br />";} 
?>
<input type="hidden" name="cont_manual" value="<?php echo $this->form_encode_input($cont_manual) . "\">" . $cont_manual_look . ""; ?>
<?php } else { ?>

<?php

$cont_manual_look = "";
 if (in_array("1", $this->cont_manual_1))  { $cont_manual_look .= "<br />";} 
?>
<span id="id_read_on_cont_manual" class="css_cont_manual_line" style="<?php echo $sStyleReadLab_cont_manual; ?>"><?php echo $this->form_format_readonly("cont_manual", $this->form_encode_input($cont_manual_look)); ?></span><span id="id_read_off_cont_manual" class="css_read_off_cont_manual css_cont_manual_line" style="<?php echo $sStyleReadInp_cont_manual; ?>"><?php echo "<div id=\"idAjaxCheckbox_cont_manual\" style=\"display: inline-block\" class=\"css_cont_manual_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_cont_manual_line"><?php $tempOptionId = "id-opt-cont_manual" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-cont_manual sc-ui-checkbox-cont_manual" name="cont_manual[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_mob']['Lookup_cont_manual'][] = '1'; ?>
<?php  if (in_array("1", $this->cont_manual_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cont_manual_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cont_manual_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['codigoempresa']))
           {
               $this->nmgp_cmp_readonly['codigoempresa'] = 'on';
           }
?>






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
