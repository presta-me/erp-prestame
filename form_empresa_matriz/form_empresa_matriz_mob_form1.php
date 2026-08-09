<div id="form_empresa_matriz_mob_form1" style='<?php echo ($this->tabCssClass["form_empresa_matriz_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['meses_sugerido']))
   {
       $this->nmgp_cmp_hidden['meses_sugerido'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>IMPUESTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['autoretenedor_cree']))
    {
        $this->nm_new_label['autoretenedor_cree'] = "Autoretenedor Renta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $autoretenedor_cree = $this->autoretenedor_cree;
   $sStyleHidden_autoretenedor_cree = '';
   if (isset($this->nmgp_cmp_hidden['autoretenedor_cree']) && $this->nmgp_cmp_hidden['autoretenedor_cree'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['autoretenedor_cree']);
       $sStyleHidden_autoretenedor_cree = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_autoretenedor_cree = 'display: none;';
   $sStyleReadInp_autoretenedor_cree = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['autoretenedor_cree']) && $this->nmgp_cmp_readonly['autoretenedor_cree'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['autoretenedor_cree']);
       $sStyleReadLab_autoretenedor_cree = '';
       $sStyleReadInp_autoretenedor_cree = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['autoretenedor_cree']) && $this->nmgp_cmp_hidden['autoretenedor_cree'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="autoretenedor_cree" value="<?php echo $this->form_encode_input($autoretenedor_cree) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_autoretenedor_cree_line" id="hidden_field_data_autoretenedor_cree" style="<?php echo $sStyleHidden_autoretenedor_cree; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoretenedor_cree_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoretenedor_cree_label" style=""><span id="id_label_autoretenedor_cree"><?php echo $this->nm_new_label['autoretenedor_cree']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["autoretenedor_cree"]) &&  $this->nmgp_cmp_readonly["autoretenedor_cree"] == "on") { 

 if ("0" == $this->autoretenedor_cree) { $autoretenedor_cree_look = "SI";} 
 if ("1" == $this->autoretenedor_cree) { $autoretenedor_cree_look = "NO";} 
?>
<input type="hidden" name="autoretenedor_cree" value="<?php echo $this->form_encode_input($autoretenedor_cree) . "\">" . $autoretenedor_cree_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->autoretenedor_cree) { $autoretenedor_cree_look = "SI";} 
 if ("1" == $this->autoretenedor_cree) { $autoretenedor_cree_look = "NO";} 
?>
<span id="id_read_on_autoretenedor_cree"  class="css_autoretenedor_cree_line" style="<?php echo $sStyleReadLab_autoretenedor_cree; ?>"><?php echo $this->form_format_readonly("autoretenedor_cree", $this->form_encode_input($autoretenedor_cree_look)); ?></span><span id="id_read_off_autoretenedor_cree" class="css_read_off_autoretenedor_cree css_autoretenedor_cree_line" style="<?php echo $sStyleReadInp_autoretenedor_cree; ?>"><div id="idAjaxRadio_autoretenedor_cree" style="display: inline-block"  class="css_autoretenedor_cree_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_autoretenedor_cree_line"><?php $tempOptionId = "id-opt-autoretenedor_cree" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoretenedor_cree sc-ui-radio-autoretenedor_cree" type=radio name="autoretenedor_cree" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['Lookup_autoretenedor_cree'][] = '0'; ?>
<?php  if ("0" == $this->autoretenedor_cree)  { echo " checked" ;} ?><?php  if (empty($this->autoretenedor_cree)) { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_autoretenedor_cree_line"><?php $tempOptionId = "id-opt-autoretenedor_cree" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoretenedor_cree sc-ui-radio-autoretenedor_cree" type=radio name="autoretenedor_cree" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['Lookup_autoretenedor_cree'][] = '1'; ?>
<?php  if ("1" == $this->autoretenedor_cree)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoretenedor_cree_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoretenedor_cree_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_autoretenedor_cree_dumb = ('' == $sStyleHidden_autoretenedor_cree) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_autoretenedor_cree_dumb" style="<?php echo $sStyleHidden_autoretenedor_cree_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>FORMULA COMPRAS SUGERIDAS / DATOS ADICIONALES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['factor_seguridad']))
    {
        $this->nm_new_label['factor_seguridad'] = "Factor Seguridad";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factor_seguridad = $this->factor_seguridad;
   $sStyleHidden_factor_seguridad = '';
   if (isset($this->nmgp_cmp_hidden['factor_seguridad']) && $this->nmgp_cmp_hidden['factor_seguridad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factor_seguridad']);
       $sStyleHidden_factor_seguridad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factor_seguridad = 'display: none;';
   $sStyleReadInp_factor_seguridad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factor_seguridad']) && $this->nmgp_cmp_readonly['factor_seguridad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factor_seguridad']);
       $sStyleReadLab_factor_seguridad = '';
       $sStyleReadInp_factor_seguridad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factor_seguridad']) && $this->nmgp_cmp_hidden['factor_seguridad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="factor_seguridad" value="<?php echo $this->form_encode_input($factor_seguridad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factor_seguridad_line" id="hidden_field_data_factor_seguridad" style="<?php echo $sStyleHidden_factor_seguridad; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factor_seguridad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factor_seguridad_label" style=""><span id="id_label_factor_seguridad"><?php echo $this->nm_new_label['factor_seguridad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['factor_seguridad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['factor_seguridad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factor_seguridad"]) &&  $this->nmgp_cmp_readonly["factor_seguridad"] == "on") { 

 ?>
<input type="hidden" name="factor_seguridad" value="<?php echo $this->form_encode_input($factor_seguridad) . "\">" . $factor_seguridad . ""; ?>
<?php } else { ?>
<span id="id_read_on_factor_seguridad" class="sc-ui-readonly-factor_seguridad css_factor_seguridad_line" style="<?php echo $sStyleReadLab_factor_seguridad; ?>"><?php echo $this->form_format_readonly("factor_seguridad", $this->form_encode_input($this->factor_seguridad)); ?></span><span id="id_read_off_factor_seguridad" class="css_read_off_factor_seguridad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_factor_seguridad; ?>">
 <input class="sc-js-input scFormObjectOdd css_factor_seguridad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factor_seguridad" type=text name="factor_seguridad" value="<?php echo $this->form_encode_input($factor_seguridad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_seguridad']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_seguridad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['factor_seguridad']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['factor_seguridad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factor_seguridad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factor_seguridad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['periodo_dias']))
    {
        $this->nm_new_label['periodo_dias'] = "No. de Dias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $periodo_dias = $this->periodo_dias;
   $sStyleHidden_periodo_dias = '';
   if (isset($this->nmgp_cmp_hidden['periodo_dias']) && $this->nmgp_cmp_hidden['periodo_dias'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['periodo_dias']);
       $sStyleHidden_periodo_dias = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_periodo_dias = 'display: none;';
   $sStyleReadInp_periodo_dias = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['periodo_dias']) && $this->nmgp_cmp_readonly['periodo_dias'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['periodo_dias']);
       $sStyleReadLab_periodo_dias = '';
       $sStyleReadInp_periodo_dias = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['periodo_dias']) && $this->nmgp_cmp_hidden['periodo_dias'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="periodo_dias" value="<?php echo $this->form_encode_input($periodo_dias) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_periodo_dias_line" id="hidden_field_data_periodo_dias" style="<?php echo $sStyleHidden_periodo_dias; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_periodo_dias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_periodo_dias_label" style=""><span id="id_label_periodo_dias"><?php echo $this->nm_new_label['periodo_dias']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['periodo_dias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['periodo_dias'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["periodo_dias"]) &&  $this->nmgp_cmp_readonly["periodo_dias"] == "on") { 

 ?>
<input type="hidden" name="periodo_dias" value="<?php echo $this->form_encode_input($periodo_dias) . "\">" . $periodo_dias . ""; ?>
<?php } else { ?>
<span id="id_read_on_periodo_dias" class="sc-ui-readonly-periodo_dias css_periodo_dias_line" style="<?php echo $sStyleReadLab_periodo_dias; ?>"><?php echo $this->form_format_readonly("periodo_dias", $this->form_encode_input($this->periodo_dias)); ?></span><span id="id_read_off_periodo_dias" class="css_read_off_periodo_dias<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_periodo_dias; ?>">
 <input class="sc-js-input scFormObjectOdd css_periodo_dias_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_periodo_dias" type=text name="periodo_dias" value="<?php echo $this->form_encode_input($periodo_dias) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['periodo_dias']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['periodo_dias']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['periodo_dias']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_periodo_dias_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_periodo_dias_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cambio_sub']))
   {
       $this->nm_new_label['cambio_sub'] = "Cambio subcentro consumo interno";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cambio_sub = $this->cambio_sub;
   $sStyleHidden_cambio_sub = '';
   if (isset($this->nmgp_cmp_hidden['cambio_sub']) && $this->nmgp_cmp_hidden['cambio_sub'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cambio_sub']);
       $sStyleHidden_cambio_sub = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cambio_sub = 'display: none;';
   $sStyleReadInp_cambio_sub = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cambio_sub']) && $this->nmgp_cmp_readonly['cambio_sub'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cambio_sub']);
       $sStyleReadLab_cambio_sub = '';
       $sStyleReadInp_cambio_sub = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cambio_sub']) && $this->nmgp_cmp_hidden['cambio_sub'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cambio_sub" value="<?php echo $this->form_encode_input($this->cambio_sub) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->cambio_sub_1 = explode(";", trim($this->cambio_sub));
  } 
  else
  {
      if (empty($this->cambio_sub))
      {
          $this->cambio_sub_1= array(); 
      } 
      else
      {
          $this->cambio_sub_1= $this->cambio_sub; 
          $this->cambio_sub= ""; 
          foreach ($this->cambio_sub_1 as $cada_cambio_sub)
          {
             if (!empty($cambio_sub))
             {
                 $this->cambio_sub.= ";"; 
             } 
             $this->cambio_sub.= $cada_cambio_sub; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_cambio_sub_line" id="hidden_field_data_cambio_sub" style="<?php echo $sStyleHidden_cambio_sub; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cambio_sub_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cambio_sub_label" style=""><span id="id_label_cambio_sub"><?php echo $this->nm_new_label['cambio_sub']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cambio_sub"]) &&  $this->nmgp_cmp_readonly["cambio_sub"] == "on") { 

$cambio_sub_look = "";
 if (in_array("1", $this->cambio_sub_1))  { $cambio_sub_look .= "<br />";} 
?>
<input type="hidden" name="cambio_sub" value="<?php echo $this->form_encode_input($cambio_sub) . "\">" . $cambio_sub_look . ""; ?>
<?php } else { ?>

<?php

$cambio_sub_look = "";
 if (in_array("1", $this->cambio_sub_1))  { $cambio_sub_look .= "<br />";} 
?>
<span id="id_read_on_cambio_sub" class="css_cambio_sub_line" style="<?php echo $sStyleReadLab_cambio_sub; ?>"><?php echo $this->form_format_readonly("cambio_sub", $this->form_encode_input($cambio_sub_look)); ?></span><span id="id_read_off_cambio_sub" class="css_read_off_cambio_sub css_cambio_sub_line" style="<?php echo $sStyleReadInp_cambio_sub; ?>"><?php echo "<div id=\"idAjaxCheckbox_cambio_sub\" style=\"display: inline-block\" class=\"css_cambio_sub_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_cambio_sub_line"><?php $tempOptionId = "id-opt-cambio_sub" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-cambio_sub sc-ui-checkbox-cambio_sub" name="cambio_sub[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['Lookup_cambio_sub'][] = '1'; ?>
<?php  if (in_array("1", $this->cambio_sub_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('cambio_sub')", "nm_mostra_mens('cambio_sub')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cambio_sub_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cambio_sub_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['meses_sugerido']))
    {
        $this->nm_new_label['meses_sugerido'] = "No. de Periodos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $meses_sugerido = $this->meses_sugerido;
   if (!isset($this->nmgp_cmp_hidden['meses_sugerido']))
   {
       $this->nmgp_cmp_hidden['meses_sugerido'] = 'off';
   }
   $sStyleHidden_meses_sugerido = '';
   if (isset($this->nmgp_cmp_hidden['meses_sugerido']) && $this->nmgp_cmp_hidden['meses_sugerido'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['meses_sugerido']);
       $sStyleHidden_meses_sugerido = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_meses_sugerido = 'display: none;';
   $sStyleReadInp_meses_sugerido = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['meses_sugerido']) && $this->nmgp_cmp_readonly['meses_sugerido'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['meses_sugerido']);
       $sStyleReadLab_meses_sugerido = '';
       $sStyleReadInp_meses_sugerido = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['meses_sugerido']) && $this->nmgp_cmp_hidden['meses_sugerido'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="meses_sugerido" value="<?php echo $this->form_encode_input($meses_sugerido) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_meses_sugerido_line" id="hidden_field_data_meses_sugerido" style="<?php echo $sStyleHidden_meses_sugerido; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_meses_sugerido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_meses_sugerido_label" style=""><span id="id_label_meses_sugerido"><?php echo $this->nm_new_label['meses_sugerido']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['meses_sugerido']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_mob']['php_cmp_required']['meses_sugerido'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["meses_sugerido"]) &&  $this->nmgp_cmp_readonly["meses_sugerido"] == "on") { 

 ?>
<input type="hidden" name="meses_sugerido" value="<?php echo $this->form_encode_input($meses_sugerido) . "\">" . $meses_sugerido . ""; ?>
<?php } else { ?>
<span id="id_read_on_meses_sugerido" class="sc-ui-readonly-meses_sugerido css_meses_sugerido_line" style="<?php echo $sStyleReadLab_meses_sugerido; ?>"><?php echo $this->form_format_readonly("meses_sugerido", $this->form_encode_input($this->meses_sugerido)); ?></span><span id="id_read_off_meses_sugerido" class="css_read_off_meses_sugerido<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_meses_sugerido; ?>">
 <input class="sc-js-input scFormObjectOdd css_meses_sugerido_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_meses_sugerido" type=text name="meses_sugerido" value="<?php echo $this->form_encode_input($meses_sugerido) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['meses_sugerido']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['meses_sugerido']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['meses_sugerido']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_meses_sugerido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_meses_sugerido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
