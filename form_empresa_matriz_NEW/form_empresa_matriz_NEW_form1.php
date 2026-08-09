<div id="form_empresa_matriz_NEW_form1" style='<?php echo ($this->tabCssClass["form_empresa_matriz_NEW_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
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


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>IMPUESTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_logo_dumb = ('' == $sStyleHidden_logo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_logo_dumb" style="<?php echo $sStyleHidden_logo_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['autoretenedor_cree']))
    {
        $this->nm_new_label['autoretenedor_cree'] = "Autoretenedor de renta";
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

    <TD class="scFormDataOdd css_autoretenedor_cree_line" id="hidden_field_data_autoretenedor_cree" style="<?php echo $sStyleHidden_autoretenedor_cree; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_autoretenedor_cree_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_autoretenedor_cree_label" style=""><span id="id_label_autoretenedor_cree"><?php echo $this->nm_new_label['autoretenedor_cree']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['autoretenedor_cree']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['autoretenedor_cree'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
  <TD class="scFormDataFontOdd css_autoretenedor_cree_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-autoretenedor_cree" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoretenedor_cree sc-ui-radio-autoretenedor_cree" type=radio name="autoretenedor_cree" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_autoretenedor_cree'][] = '0'; ?>
<?php  if ("0" == $this->autoretenedor_cree)  { echo " checked" ;} ?><?php  if (empty($this->autoretenedor_cree)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_autoretenedor_cree_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-autoretenedor_cree" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-autoretenedor_cree sc-ui-radio-autoretenedor_cree" type=radio name="autoretenedor_cree" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_autoretenedor_cree'][] = '1'; ?>
<?php  if ("1" == $this->autoretenedor_cree)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_autoretenedor_cree_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_autoretenedor_cree_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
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


    <TD colspan="2" height="20" class="scFormBlock">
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

    <TD class="scFormDataOdd css_factor_seguridad_line" id="hidden_field_data_factor_seguridad" style="<?php echo $sStyleHidden_factor_seguridad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factor_seguridad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factor_seguridad_label" style=""><span id="id_label_factor_seguridad"><?php echo $this->nm_new_label['factor_seguridad']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['factor_seguridad']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['factor_seguridad'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factor_seguridad"]) &&  $this->nmgp_cmp_readonly["factor_seguridad"] == "on") { 

 ?>
<input type="hidden" name="factor_seguridad" value="<?php echo $this->form_encode_input($factor_seguridad) . "\">" . $factor_seguridad . ""; ?>
<?php } else { ?>
<span id="id_read_on_factor_seguridad" class="sc-ui-readonly-factor_seguridad css_factor_seguridad_line" style="<?php echo $sStyleReadLab_factor_seguridad; ?>"><?php echo $this->form_format_readonly("factor_seguridad", $this->form_encode_input($this->factor_seguridad)); ?></span><span id="id_read_off_factor_seguridad" class="css_read_off_factor_seguridad<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_factor_seguridad; ?>">
 <input class="sc-js-input scFormObjectOdd css_factor_seguridad_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_factor_seguridad" type=text name="factor_seguridad" value="<?php echo $this->form_encode_input($factor_seguridad) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_seguridad']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['factor_seguridad']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['factor_seguridad']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['factor_seguridad']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factor_seguridad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factor_seguridad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['periodo_dias']))
    {
        $this->nm_new_label['periodo_dias'] = "No. de días";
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

    <TD class="scFormDataOdd css_periodo_dias_line" id="hidden_field_data_periodo_dias" style="<?php echo $sStyleHidden_periodo_dias; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_periodo_dias_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_periodo_dias_label" style=""><span id="id_label_periodo_dias"><?php echo $this->nm_new_label['periodo_dias']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['periodo_dias']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['periodo_dias'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
<?php $sStyleHidden_factor_seguridad_dumb = ('' == $sStyleHidden_factor_seguridad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_factor_seguridad_dumb" style="<?php echo $sStyleHidden_factor_seguridad_dumb; ?>"></TD>
<?php $sStyleHidden_periodo_dias_dumb = ('' == $sStyleHidden_periodo_dias) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_periodo_dias_dumb" style="<?php echo $sStyleHidden_periodo_dias_dumb; ?>"></TD>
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

    <TD class="scFormDataOdd css_cambio_sub_line" id="hidden_field_data_cambio_sub" style="<?php echo $sStyleHidden_cambio_sub; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cambio_sub_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cambio_sub_label" style=""><span id="id_label_cambio_sub"><?php echo $this->nm_new_label['cambio_sub']; ?></span><span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Si selecciona esta opción, podrás elegir que campo en el <br />
modelo contable de las facturas de venta pueden cambiar <br />
el subcentro en el momento de la venta. <br />
Solo para consumo interno de la empresa  (NIT).</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Si selecciona esta opción, podrás elegir que campo en el <br />
modelo contable de las facturas de venta pueden cambiar <br />
el subcentro en el momento de la venta. <br />
Solo para consumo interno de la empresa  (NIT).</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></span><br>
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
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_cambio_sub'][] = '1'; ?>
<?php  if (in_array("1", $this->cambio_sub_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cambio_sub_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cambio_sub_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['meses_sugerido']))
    {
        $this->nm_new_label['meses_sugerido'] = "No. de períodos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $meses_sugerido = $this->meses_sugerido;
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

    <TD class="scFormDataOdd css_meses_sugerido_line" id="hidden_field_data_meses_sugerido" style="<?php echo $sStyleHidden_meses_sugerido; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_meses_sugerido_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_meses_sugerido_label" style=""><span id="id_label_meses_sugerido"><?php echo $this->nm_new_label['meses_sugerido']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['meses_sugerido']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['php_cmp_required']['meses_sugerido'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["meses_sugerido"]) &&  $this->nmgp_cmp_readonly["meses_sugerido"] == "on") { 

 ?>
<input type="hidden" name="meses_sugerido" value="<?php echo $this->form_encode_input($meses_sugerido) . "\">" . $meses_sugerido . ""; ?>
<?php } else { ?>
<span id="id_read_on_meses_sugerido" class="sc-ui-readonly-meses_sugerido css_meses_sugerido_line" style="<?php echo $sStyleReadLab_meses_sugerido; ?>"><?php echo $this->form_format_readonly("meses_sugerido", $this->form_encode_input($this->meses_sugerido)); ?></span><span id="id_read_off_meses_sugerido" class="css_read_off_meses_sugerido<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_meses_sugerido; ?>">
 <input class="sc-js-input scFormObjectOdd css_meses_sugerido_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_meses_sugerido" type=text name="meses_sugerido" value="<?php echo $this->form_encode_input($meses_sugerido) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=3"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['meses_sugerido']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['meses_sugerido']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['meses_sugerido']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_meses_sugerido_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_meses_sugerido_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_cambio_sub_dumb = ('' == $sStyleHidden_cambio_sub) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cambio_sub_dumb" style="<?php echo $sStyleHidden_cambio_sub_dumb; ?>"></TD>
<?php $sStyleHidden_meses_sugerido_dumb = ('' == $sStyleHidden_meses_sugerido) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_meses_sugerido_dumb" style="<?php echo $sStyleHidden_meses_sugerido_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['par_resolucion']))
   {
       $this->nm_new_label['par_resolucion'] = "Parámetro en Resolución";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $par_resolucion = $this->par_resolucion;
   $sStyleHidden_par_resolucion = '';
   if (isset($this->nmgp_cmp_hidden['par_resolucion']) && $this->nmgp_cmp_hidden['par_resolucion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['par_resolucion']);
       $sStyleHidden_par_resolucion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_par_resolucion = 'display: none;';
   $sStyleReadInp_par_resolucion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['par_resolucion']) && $this->nmgp_cmp_readonly['par_resolucion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['par_resolucion']);
       $sStyleReadLab_par_resolucion = '';
       $sStyleReadInp_par_resolucion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['par_resolucion']) && $this->nmgp_cmp_hidden['par_resolucion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="par_resolucion" value="<?php echo $this->form_encode_input($this->par_resolucion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->par_resolucion_1 = explode(";", trim($this->par_resolucion));
  } 
  else
  {
      if (empty($this->par_resolucion))
      {
          $this->par_resolucion_1= array(); 
      } 
      else
      {
          $this->par_resolucion_1= $this->par_resolucion; 
          $this->par_resolucion= ""; 
          foreach ($this->par_resolucion_1 as $cada_par_resolucion)
          {
             if (!empty($par_resolucion))
             {
                 $this->par_resolucion.= ";"; 
             } 
             $this->par_resolucion.= $cada_par_resolucion; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_par_resolucion_line" id="hidden_field_data_par_resolucion" style="<?php echo $sStyleHidden_par_resolucion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_par_resolucion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_par_resolucion_label" style=""><span id="id_label_par_resolucion"><?php echo $this->nm_new_label['par_resolucion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["par_resolucion"]) &&  $this->nmgp_cmp_readonly["par_resolucion"] == "on") { 

$par_resolucion_look = "";
 if (in_array("1", $this->par_resolucion_1))  { $par_resolucion_look .= "SI<br />";} 
?>
<input type="hidden" name="par_resolucion" value="<?php echo $this->form_encode_input($par_resolucion) . "\">" . $par_resolucion_look . ""; ?>
<?php } else { ?>

<?php

$par_resolucion_look = "";
 if (in_array("1", $this->par_resolucion_1))  { $par_resolucion_look .= "SI<br />";} 
?>
<span id="id_read_on_par_resolucion" class="css_par_resolucion_line" style="<?php echo $sStyleReadLab_par_resolucion; ?>"><?php echo $this->form_format_readonly("par_resolucion", $this->form_encode_input($par_resolucion_look)); ?></span><span id="id_read_off_par_resolucion" class="css_read_off_par_resolucion css_par_resolucion_line" style="<?php echo $sStyleReadInp_par_resolucion; ?>"><?php echo "<div id=\"idAjaxCheckbox_par_resolucion\" style=\"display: inline-block\" class=\"css_par_resolucion_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_par_resolucion_line"><?php $tempOptionId = "id-opt-par_resolucion" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-par_resolucion sc-ui-checkbox-par_resolucion" name="par_resolucion[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_par_resolucion'][] = '1'; ?>
<?php  if (in_array("1", $this->par_resolucion_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('par_resolucion')", "nm_mostra_mens('par_resolucion')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_par_resolucion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_par_resolucion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['calcular_diferencia_precio_oc']))
   {
       $this->nm_new_label['calcular_diferencia_precio_oc'] = "¿Calcular diferencia de precio en OC?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $calcular_diferencia_precio_oc = $this->calcular_diferencia_precio_oc;
   $sStyleHidden_calcular_diferencia_precio_oc = '';
   if (isset($this->nmgp_cmp_hidden['calcular_diferencia_precio_oc']) && $this->nmgp_cmp_hidden['calcular_diferencia_precio_oc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['calcular_diferencia_precio_oc']);
       $sStyleHidden_calcular_diferencia_precio_oc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_calcular_diferencia_precio_oc = 'display: none;';
   $sStyleReadInp_calcular_diferencia_precio_oc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['calcular_diferencia_precio_oc']) && $this->nmgp_cmp_readonly['calcular_diferencia_precio_oc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['calcular_diferencia_precio_oc']);
       $sStyleReadLab_calcular_diferencia_precio_oc = '';
       $sStyleReadInp_calcular_diferencia_precio_oc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['calcular_diferencia_precio_oc']) && $this->nmgp_cmp_hidden['calcular_diferencia_precio_oc'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="calcular_diferencia_precio_oc" value="<?php echo $this->form_encode_input($this->calcular_diferencia_precio_oc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->calcular_diferencia_precio_oc_1 = explode(";", trim($this->calcular_diferencia_precio_oc));
  } 
  else
  {
      if (empty($this->calcular_diferencia_precio_oc))
      {
          $this->calcular_diferencia_precio_oc_1= array(); 
      } 
      else
      {
          $this->calcular_diferencia_precio_oc_1= $this->calcular_diferencia_precio_oc; 
          $this->calcular_diferencia_precio_oc= ""; 
          foreach ($this->calcular_diferencia_precio_oc_1 as $cada_calcular_diferencia_precio_oc)
          {
             if (!empty($calcular_diferencia_precio_oc))
             {
                 $this->calcular_diferencia_precio_oc.= ";"; 
             } 
             $this->calcular_diferencia_precio_oc.= $cada_calcular_diferencia_precio_oc; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_calcular_diferencia_precio_oc_line" id="hidden_field_data_calcular_diferencia_precio_oc" style="<?php echo $sStyleHidden_calcular_diferencia_precio_oc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_calcular_diferencia_precio_oc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_calcular_diferencia_precio_oc_label" style=""><span id="id_label_calcular_diferencia_precio_oc"><?php echo $this->nm_new_label['calcular_diferencia_precio_oc']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["calcular_diferencia_precio_oc"]) &&  $this->nmgp_cmp_readonly["calcular_diferencia_precio_oc"] == "on") { 

$calcular_diferencia_precio_oc_look = "";
 if (in_array("1", $this->calcular_diferencia_precio_oc_1))  { $calcular_diferencia_precio_oc_look .= "SI<br />";} 
?>
<input type="hidden" name="calcular_diferencia_precio_oc" value="<?php echo $this->form_encode_input($calcular_diferencia_precio_oc) . "\">" . $calcular_diferencia_precio_oc_look . ""; ?>
<?php } else { ?>

<?php

$calcular_diferencia_precio_oc_look = "";
 if (in_array("1", $this->calcular_diferencia_precio_oc_1))  { $calcular_diferencia_precio_oc_look .= "SI<br />";} 
?>
<span id="id_read_on_calcular_diferencia_precio_oc" class="css_calcular_diferencia_precio_oc_line" style="<?php echo $sStyleReadLab_calcular_diferencia_precio_oc; ?>"><?php echo $this->form_format_readonly("calcular_diferencia_precio_oc", $this->form_encode_input($calcular_diferencia_precio_oc_look)); ?></span><span id="id_read_off_calcular_diferencia_precio_oc" class="css_read_off_calcular_diferencia_precio_oc css_calcular_diferencia_precio_oc_line" style="<?php echo $sStyleReadInp_calcular_diferencia_precio_oc; ?>"><?php echo "<div id=\"idAjaxCheckbox_calcular_diferencia_precio_oc\" style=\"display: inline-block\" class=\"css_calcular_diferencia_precio_oc_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_calcular_diferencia_precio_oc_line"><?php $tempOptionId = "id-opt-calcular_diferencia_precio_oc" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-calcular_diferencia_precio_oc sc-ui-checkbox-calcular_diferencia_precio_oc" name="calcular_diferencia_precio_oc[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_calcular_diferencia_precio_oc'][] = '1'; ?>
<?php  if (in_array("1", $this->calcular_diferencia_precio_oc_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span class="scFormPopupBubble" style="display: inline-block"><span class="scFormPopupTrigger"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "return false;", "return false;", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span><table class="scFormPopup"><tbody><?php
if (isset($_SESSION['scriptcase']['reg_conf']['html_dir']) && $_SESSION['scriptcase']['reg_conf']['html_dir'] == " DIR='RTL'") {
?>
<tr><td class="scFormPopupTopRight scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopLeft scFormPopupCorner"></td></tr><tr><td class="scFormPopupRight"></td><td class="scFormPopupContent">Permite calcular la diferencia de precio de los productos en la orden de compra y en la factura XML del proveedor.</td><td class="scFormPopupLeft"></td></tr><tr><td class="scFormPopupBottomRight scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomLeft scFormPopupCorner"></td></tr><?php
} else {
?>
<tr><td class="scFormPopupTopLeft scFormPopupCorner"></td><td class="scFormPopupTop"></td><td class="scFormPopupTopRight scFormPopupCorner"></td></tr><tr><td class="scFormPopupLeft"></td><td class="scFormPopupContent">Permite calcular la diferencia de precio de los productos en la orden de compra y en la factura XML del proveedor.</td><td class="scFormPopupRight"></td></tr><tr><td class="scFormPopupBottomLeft scFormPopupCorner"></td><td class="scFormPopupBottom"><img src="<?php echo $this->Ini->path_icones . '/' . $this->Ini->Bubble_tail; ?>" /></td><td class="scFormPopupBottomRight scFormPopupCorner"></td></tr><?php
}
?>
</tbody></table></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_calcular_diferencia_precio_oc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_calcular_diferencia_precio_oc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_par_resolucion_dumb = ('' == $sStyleHidden_par_resolucion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_par_resolucion_dumb" style="<?php echo $sStyleHidden_par_resolucion_dumb; ?>"></TD>
<?php $sStyleHidden_calcular_diferencia_precio_oc_dumb = ('' == $sStyleHidden_calcular_diferencia_precio_oc) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_calcular_diferencia_precio_oc_dumb" style="<?php echo $sStyleHidden_calcular_diferencia_precio_oc_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>OTRAS CONFIGURACIONES<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiene_articulo_atributo']))
    {
        $this->nm_new_label['tiene_articulo_atributo'] = "¿Articulos con atributos?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiene_articulo_atributo = $this->tiene_articulo_atributo;
   $sStyleHidden_tiene_articulo_atributo = '';
   if (isset($this->nmgp_cmp_hidden['tiene_articulo_atributo']) && $this->nmgp_cmp_hidden['tiene_articulo_atributo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiene_articulo_atributo']);
       $sStyleHidden_tiene_articulo_atributo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiene_articulo_atributo = 'display: none;';
   $sStyleReadInp_tiene_articulo_atributo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiene_articulo_atributo']) && $this->nmgp_cmp_readonly['tiene_articulo_atributo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiene_articulo_atributo']);
       $sStyleReadLab_tiene_articulo_atributo = '';
       $sStyleReadInp_tiene_articulo_atributo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiene_articulo_atributo']) && $this->nmgp_cmp_hidden['tiene_articulo_atributo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiene_articulo_atributo" value="<?php echo $this->form_encode_input($tiene_articulo_atributo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiene_articulo_atributo_line" id="hidden_field_data_tiene_articulo_atributo" style="<?php echo $sStyleHidden_tiene_articulo_atributo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiene_articulo_atributo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiene_articulo_atributo_label" style=""><span id="id_label_tiene_articulo_atributo"><?php echo $this->nm_new_label['tiene_articulo_atributo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiene_articulo_atributo"]) &&  $this->nmgp_cmp_readonly["tiene_articulo_atributo"] == "on") { 

 if ("1" == $this->tiene_articulo_atributo) { $tiene_articulo_atributo_look = "SI";} 
 if ("0" == $this->tiene_articulo_atributo) { $tiene_articulo_atributo_look = "NO";} 
?>
<input type="hidden" name="tiene_articulo_atributo" value="<?php echo $this->form_encode_input($tiene_articulo_atributo) . "\">" . $tiene_articulo_atributo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tiene_articulo_atributo) { $tiene_articulo_atributo_look = "SI";} 
 if ("0" == $this->tiene_articulo_atributo) { $tiene_articulo_atributo_look = "NO";} 
?>
<span id="id_read_on_tiene_articulo_atributo"  class="css_tiene_articulo_atributo_line" style="<?php echo $sStyleReadLab_tiene_articulo_atributo; ?>"><?php echo $this->form_format_readonly("tiene_articulo_atributo", $this->form_encode_input($tiene_articulo_atributo_look)); ?></span><span id="id_read_off_tiene_articulo_atributo" class="css_read_off_tiene_articulo_atributo css_tiene_articulo_atributo_line" style="<?php echo $sStyleReadInp_tiene_articulo_atributo; ?>"><div id="idAjaxRadio_tiene_articulo_atributo" style="display: inline-block"  class="css_tiene_articulo_atributo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tiene_articulo_atributo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tiene_articulo_atributo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tiene_articulo_atributo sc-ui-radio-tiene_articulo_atributo" type=radio name="tiene_articulo_atributo" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_tiene_articulo_atributo'][] = '1'; ?>
<?php  if ("1" == $this->tiene_articulo_atributo)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_tiene_articulo_atributo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tiene_articulo_atributo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tiene_articulo_atributo sc-ui-radio-tiene_articulo_atributo" type=radio name="tiene_articulo_atributo" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_tiene_articulo_atributo'][] = '0'; ?>
<?php  if ("0" == $this->tiene_articulo_atributo)  { echo " checked" ;} ?><?php  if (empty($this->tiene_articulo_atributo)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiene_articulo_atributo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiene_articulo_atributo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['docs_elect_segundo_plano']))
    {
        $this->nm_new_label['docs_elect_segundo_plano'] = "¿Enviar docs electrónicos en segundo plano?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $docs_elect_segundo_plano = $this->docs_elect_segundo_plano;
   $sStyleHidden_docs_elect_segundo_plano = '';
   if (isset($this->nmgp_cmp_hidden['docs_elect_segundo_plano']) && $this->nmgp_cmp_hidden['docs_elect_segundo_plano'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['docs_elect_segundo_plano']);
       $sStyleHidden_docs_elect_segundo_plano = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_docs_elect_segundo_plano = 'display: none;';
   $sStyleReadInp_docs_elect_segundo_plano = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['docs_elect_segundo_plano']) && $this->nmgp_cmp_readonly['docs_elect_segundo_plano'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['docs_elect_segundo_plano']);
       $sStyleReadLab_docs_elect_segundo_plano = '';
       $sStyleReadInp_docs_elect_segundo_plano = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['docs_elect_segundo_plano']) && $this->nmgp_cmp_hidden['docs_elect_segundo_plano'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="docs_elect_segundo_plano" value="<?php echo $this->form_encode_input($docs_elect_segundo_plano) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_docs_elect_segundo_plano_line" id="hidden_field_data_docs_elect_segundo_plano" style="<?php echo $sStyleHidden_docs_elect_segundo_plano; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_docs_elect_segundo_plano_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_docs_elect_segundo_plano_label" style=""><span id="id_label_docs_elect_segundo_plano"><?php echo $this->nm_new_label['docs_elect_segundo_plano']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["docs_elect_segundo_plano"]) &&  $this->nmgp_cmp_readonly["docs_elect_segundo_plano"] == "on") { 

 if ("1" == $this->docs_elect_segundo_plano) { $docs_elect_segundo_plano_look = "SI";} 
 if ("0" == $this->docs_elect_segundo_plano) { $docs_elect_segundo_plano_look = "NO";} 
?>
<input type="hidden" name="docs_elect_segundo_plano" value="<?php echo $this->form_encode_input($docs_elect_segundo_plano) . "\">" . $docs_elect_segundo_plano_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->docs_elect_segundo_plano) { $docs_elect_segundo_plano_look = "SI";} 
 if ("0" == $this->docs_elect_segundo_plano) { $docs_elect_segundo_plano_look = "NO";} 
?>
<span id="id_read_on_docs_elect_segundo_plano"  class="css_docs_elect_segundo_plano_line" style="<?php echo $sStyleReadLab_docs_elect_segundo_plano; ?>"><?php echo $this->form_format_readonly("docs_elect_segundo_plano", $this->form_encode_input($docs_elect_segundo_plano_look)); ?></span><span id="id_read_off_docs_elect_segundo_plano" class="css_read_off_docs_elect_segundo_plano css_docs_elect_segundo_plano_line" style="<?php echo $sStyleReadInp_docs_elect_segundo_plano; ?>"><div id="idAjaxRadio_docs_elect_segundo_plano" style="display: inline-block"  class="css_docs_elect_segundo_plano_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_docs_elect_segundo_plano_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-docs_elect_segundo_plano" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-docs_elect_segundo_plano sc-ui-radio-docs_elect_segundo_plano" type=radio name="docs_elect_segundo_plano" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_docs_elect_segundo_plano'][] = '1'; ?>
<?php  if ("1" == $this->docs_elect_segundo_plano)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_docs_elect_segundo_plano_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-docs_elect_segundo_plano" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-docs_elect_segundo_plano sc-ui-radio-docs_elect_segundo_plano" type=radio name="docs_elect_segundo_plano" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_docs_elect_segundo_plano'][] = '0'; ?>
<?php  if ("0" == $this->docs_elect_segundo_plano)  { echo " checked" ;} ?><?php  if (empty($this->docs_elect_segundo_plano)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_docs_elect_segundo_plano_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_docs_elect_segundo_plano_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tiene_articulo_atributo_dumb = ('' == $sStyleHidden_tiene_articulo_atributo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiene_articulo_atributo_dumb" style="<?php echo $sStyleHidden_tiene_articulo_atributo_dumb; ?>"></TD>
<?php $sStyleHidden_docs_elect_segundo_plano_dumb = ('' == $sStyleHidden_docs_elect_segundo_plano) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_docs_elect_segundo_plano_dumb" style="<?php echo $sStyleHidden_docs_elect_segundo_plano_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['subcentros_dashboard']))
    {
        $this->nm_new_label['subcentros_dashboard'] = "Subcentros a tener en cuenta en dashboard de costos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentros_dashboard = $this->subcentros_dashboard;
   $sStyleHidden_subcentros_dashboard = '';
   if (isset($this->nmgp_cmp_hidden['subcentros_dashboard']) && $this->nmgp_cmp_hidden['subcentros_dashboard'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentros_dashboard']);
       $sStyleHidden_subcentros_dashboard = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentros_dashboard = 'display: none;';
   $sStyleReadInp_subcentros_dashboard = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentros_dashboard']) && $this->nmgp_cmp_readonly['subcentros_dashboard'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentros_dashboard']);
       $sStyleReadLab_subcentros_dashboard = '';
       $sStyleReadInp_subcentros_dashboard = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentros_dashboard']) && $this->nmgp_cmp_hidden['subcentros_dashboard'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subcentros_dashboard" value="<?php echo $this->form_encode_input($subcentros_dashboard) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentros_dashboard_line" id="hidden_field_data_subcentros_dashboard" style="<?php echo $sStyleHidden_subcentros_dashboard; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subcentros_dashboard_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subcentros_dashboard_label" style=""><span id="id_label_subcentros_dashboard"><?php echo $this->nm_new_label['subcentros_dashboard']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subcentros_dashboard"]) &&  $this->nmgp_cmp_readonly["subcentros_dashboard"] == "on") { 

 if ("0" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "Manejan Inventario";} 
 if ("1" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "No manejan Inventario";} 
 if ("2" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "Ambos";} 
?>
<input type="hidden" name="subcentros_dashboard" value="<?php echo $this->form_encode_input($subcentros_dashboard) . "\">" . $subcentros_dashboard_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "Manejan Inventario";} 
 if ("1" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "No manejan Inventario";} 
 if ("2" == $this->subcentros_dashboard) { $subcentros_dashboard_look = "Ambos";} 
?>
<span id="id_read_on_subcentros_dashboard"  class="css_subcentros_dashboard_line" style="<?php echo $sStyleReadLab_subcentros_dashboard; ?>"><?php echo $this->form_format_readonly("subcentros_dashboard", $this->form_encode_input($subcentros_dashboard_look)); ?></span><span id="id_read_off_subcentros_dashboard" class="css_read_off_subcentros_dashboard css_subcentros_dashboard_line" style="<?php echo $sStyleReadInp_subcentros_dashboard; ?>"><div id="idAjaxRadio_subcentros_dashboard" style="display: inline-block"  class="css_subcentros_dashboard_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_subcentros_dashboard_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-subcentros_dashboard" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-subcentros_dashboard sc-ui-radio-subcentros_dashboard" type=radio name="subcentros_dashboard" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_subcentros_dashboard'][] = '0'; ?>
<?php  if ("0" == $this->subcentros_dashboard)  { echo " checked" ;} ?><?php  if (empty($this->subcentros_dashboard)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Manejan Inventario</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_subcentros_dashboard_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-subcentros_dashboard" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-subcentros_dashboard sc-ui-radio-subcentros_dashboard" type=radio name="subcentros_dashboard" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_subcentros_dashboard'][] = '1'; ?>
<?php  if ("1" == $this->subcentros_dashboard)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">No manejan Inventario</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_subcentros_dashboard_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-subcentros_dashboard" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-subcentros_dashboard sc-ui-radio-subcentros_dashboard" type=radio name="subcentros_dashboard" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_subcentros_dashboard'][] = '2'; ?>
<?php  if ("2" == $this->subcentros_dashboard)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Ambos</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentros_dashboard_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentros_dashboard_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['activar_art_ref']))
    {
        $this->nm_new_label['activar_art_ref'] = "¿Referencia de articulo automático?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $activar_art_ref = $this->activar_art_ref;
   $sStyleHidden_activar_art_ref = '';
   if (isset($this->nmgp_cmp_hidden['activar_art_ref']) && $this->nmgp_cmp_hidden['activar_art_ref'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['activar_art_ref']);
       $sStyleHidden_activar_art_ref = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_activar_art_ref = 'display: none;';
   $sStyleReadInp_activar_art_ref = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['activar_art_ref']) && $this->nmgp_cmp_readonly['activar_art_ref'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['activar_art_ref']);
       $sStyleReadLab_activar_art_ref = '';
       $sStyleReadInp_activar_art_ref = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['activar_art_ref']) && $this->nmgp_cmp_hidden['activar_art_ref'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="activar_art_ref" value="<?php echo $this->form_encode_input($activar_art_ref) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_activar_art_ref_line" id="hidden_field_data_activar_art_ref" style="<?php echo $sStyleHidden_activar_art_ref; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_activar_art_ref_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_activar_art_ref_label" style=""><span id="id_label_activar_art_ref"><?php echo $this->nm_new_label['activar_art_ref']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["activar_art_ref"]) &&  $this->nmgp_cmp_readonly["activar_art_ref"] == "on") { 

 if ("1" == $this->activar_art_ref) { $activar_art_ref_look = "SI";} 
 if ("0" == $this->activar_art_ref) { $activar_art_ref_look = "NO";} 
?>
<input type="hidden" name="activar_art_ref" value="<?php echo $this->form_encode_input($activar_art_ref) . "\">" . $activar_art_ref_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->activar_art_ref) { $activar_art_ref_look = "SI";} 
 if ("0" == $this->activar_art_ref) { $activar_art_ref_look = "NO";} 
?>
<span id="id_read_on_activar_art_ref"  class="css_activar_art_ref_line" style="<?php echo $sStyleReadLab_activar_art_ref; ?>"><?php echo $this->form_format_readonly("activar_art_ref", $this->form_encode_input($activar_art_ref_look)); ?></span><span id="id_read_off_activar_art_ref" class="css_read_off_activar_art_ref css_activar_art_ref_line" style="<?php echo $sStyleReadInp_activar_art_ref; ?>"><div id="idAjaxRadio_activar_art_ref" style="display: inline-block"  class="css_activar_art_ref_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_activar_art_ref_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-activar_art_ref" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-activar_art_ref sc-ui-radio-activar_art_ref" type=radio name="activar_art_ref" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_activar_art_ref'][] = '1'; ?>
<?php  if ("1" == $this->activar_art_ref)  { echo " checked" ;} ?>  onClick="do_ajax_form_empresa_matriz_NEW_event_activar_art_ref_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_activar_art_ref_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-activar_art_ref" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-activar_art_ref sc-ui-radio-activar_art_ref" type=radio name="activar_art_ref" value="0"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['Lookup_activar_art_ref'][] = '0'; ?>
<?php  if ("0" == $this->activar_art_ref)  { echo " checked" ;} ?>  onClick="do_ajax_form_empresa_matriz_NEW_event_activar_art_ref_onclick();" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_activar_art_ref_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_activar_art_ref_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_subcentros_dashboard_dumb = ('' == $sStyleHidden_subcentros_dashboard) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_subcentros_dashboard_dumb" style="<?php echo $sStyleHidden_subcentros_dashboard_dumb; ?>"></TD>
<?php $sStyleHidden_activar_art_ref_dumb = ('' == $sStyleHidden_activar_art_ref) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_activar_art_ref_dumb" style="<?php echo $sStyleHidden_activar_art_ref_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>REFERENCIA ARTICULO AUTOMATICO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['referencia_anter_auto']))
    {
        $this->nm_new_label['referencia_anter_auto'] = "referencia_anter_auto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $referencia_anter_auto = $this->referencia_anter_auto;
   $sStyleHidden_referencia_anter_auto = '';
   if (isset($this->nmgp_cmp_hidden['referencia_anter_auto']) && $this->nmgp_cmp_hidden['referencia_anter_auto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['referencia_anter_auto']);
       $sStyleHidden_referencia_anter_auto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_referencia_anter_auto = 'display: none;';
   $sStyleReadInp_referencia_anter_auto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['referencia_anter_auto']) && $this->nmgp_cmp_readonly['referencia_anter_auto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['referencia_anter_auto']);
       $sStyleReadLab_referencia_anter_auto = '';
       $sStyleReadInp_referencia_anter_auto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['referencia_anter_auto']) && $this->nmgp_cmp_hidden['referencia_anter_auto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="referencia_anter_auto" value="<?php echo $this->form_encode_input($referencia_anter_auto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_referencia_anter_auto_line" id="hidden_field_data_referencia_anter_auto" style="<?php echo $sStyleHidden_referencia_anter_auto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_referencia_anter_auto_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['foreign_key']['empresa_matriz_id'] = $this->nmgp_dados_form['codigoempresa'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['where_filter'] = "empresa_matriz_id = " . $this->nmgp_dados_form['codigoempresa'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['where_detal']  = "empresa_matriz_id = " . $this->nmgp_dados_form['codigoempresa'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_empresa_matriz_NEW']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init'] ]['form_referencia_anter_auto']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_empresa_matriz_NEW_empty.htm' : $this->Ini->link_form_referencia_anter_auto_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto']) && 'nmsc_iframe_liga_form_referencia_anter_auto' != $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_empresa_matriz_NEW']['form_referencia_anter_auto_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_referencia_anter_auto'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_referencia_anter_auto"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_referencia_anter_auto"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_referencia_anter_auto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_referencia_anter_auto_text"></span></td></tr></table></td></tr></table> </TD>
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
