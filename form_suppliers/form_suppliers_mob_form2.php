<div id="form_suppliers_mob_form2" style='<?php echo ($this->tabCssClass["form_suppliers_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['asesor_ventas']))
   {
       $this->nmgp_cmp_hidden['asesor_ventas'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['contacto']))
    {
        $this->nm_new_label['contacto'] = "Contacto";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $contacto = $this->contacto;
   $sStyleHidden_contacto = '';
   if (isset($this->nmgp_cmp_hidden['contacto']) && $this->nmgp_cmp_hidden['contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['contacto']);
       $sStyleHidden_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_contacto = 'display: none;';
   $sStyleReadInp_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['contacto']) && $this->nmgp_cmp_readonly['contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['contacto']);
       $sStyleReadLab_contacto = '';
       $sStyleReadInp_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['contacto']) && $this->nmgp_cmp_hidden['contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="contacto" value="<?php echo $this->form_encode_input($contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_contacto_line" id="hidden_field_data_contacto" style="<?php echo $sStyleHidden_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_contacto_label" style=""><span id="id_label_contacto"><?php echo $this->nm_new_label['contacto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["contacto"]) &&  $this->nmgp_cmp_readonly["contacto"] == "on") { 

 ?>
<input type="hidden" name="contacto" value="<?php echo $this->form_encode_input($contacto) . "\">" . $contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_contacto" class="sc-ui-readonly-contacto css_contacto_line" style="<?php echo $sStyleReadLab_contacto; ?>"><?php echo $this->form_format_readonly("contacto", $this->form_encode_input($this->contacto)); ?></span><span id="id_read_off_contacto" class="css_read_off_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_contacto" type=text name="contacto" value="<?php echo $this->form_encode_input($contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=150 alt="{datatype: 'text', maxLength: 150, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cargo_contacto']))
    {
        $this->nm_new_label['cargo_contacto'] = "Cargo en la empresa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cargo_contacto = $this->cargo_contacto;
   $sStyleHidden_cargo_contacto = '';
   if (isset($this->nmgp_cmp_hidden['cargo_contacto']) && $this->nmgp_cmp_hidden['cargo_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cargo_contacto']);
       $sStyleHidden_cargo_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cargo_contacto = 'display: none;';
   $sStyleReadInp_cargo_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cargo_contacto']) && $this->nmgp_cmp_readonly['cargo_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cargo_contacto']);
       $sStyleReadLab_cargo_contacto = '';
       $sStyleReadInp_cargo_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cargo_contacto']) && $this->nmgp_cmp_hidden['cargo_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cargo_contacto" value="<?php echo $this->form_encode_input($cargo_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cargo_contacto_line" id="hidden_field_data_cargo_contacto" style="<?php echo $sStyleHidden_cargo_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cargo_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cargo_contacto_label" style=""><span id="id_label_cargo_contacto"><?php echo $this->nm_new_label['cargo_contacto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cargo_contacto"]) &&  $this->nmgp_cmp_readonly["cargo_contacto"] == "on") { 

 ?>
<input type="hidden" name="cargo_contacto" value="<?php echo $this->form_encode_input($cargo_contacto) . "\">" . $cargo_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_cargo_contacto" class="sc-ui-readonly-cargo_contacto css_cargo_contacto_line" style="<?php echo $sStyleReadLab_cargo_contacto; ?>"><?php echo $this->form_format_readonly("cargo_contacto", $this->form_encode_input($this->cargo_contacto)); ?></span><span id="id_read_off_cargo_contacto" class="css_read_off_cargo_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cargo_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_cargo_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cargo_contacto" type=text name="cargo_contacto" value="<?php echo $this->form_encode_input($cargo_contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: 'upper', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cargo_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cargo_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['telefono_contacto']))
    {
        $this->nm_new_label['telefono_contacto'] = "Teléfono";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $telefono_contacto = $this->telefono_contacto;
   $sStyleHidden_telefono_contacto = '';
   if (isset($this->nmgp_cmp_hidden['telefono_contacto']) && $this->nmgp_cmp_hidden['telefono_contacto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['telefono_contacto']);
       $sStyleHidden_telefono_contacto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_telefono_contacto = 'display: none;';
   $sStyleReadInp_telefono_contacto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['telefono_contacto']) && $this->nmgp_cmp_readonly['telefono_contacto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['telefono_contacto']);
       $sStyleReadLab_telefono_contacto = '';
       $sStyleReadInp_telefono_contacto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['telefono_contacto']) && $this->nmgp_cmp_hidden['telefono_contacto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="telefono_contacto" value="<?php echo $this->form_encode_input($telefono_contacto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_telefono_contacto_line" id="hidden_field_data_telefono_contacto" style="<?php echo $sStyleHidden_telefono_contacto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_telefono_contacto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_telefono_contacto_label" style=""><span id="id_label_telefono_contacto"><?php echo $this->nm_new_label['telefono_contacto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["telefono_contacto"]) &&  $this->nmgp_cmp_readonly["telefono_contacto"] == "on") { 

 ?>
<input type="hidden" name="telefono_contacto" value="<?php echo $this->form_encode_input($telefono_contacto) . "\">" . $telefono_contacto . ""; ?>
<?php } else { ?>
<span id="id_read_on_telefono_contacto" class="sc-ui-readonly-telefono_contacto css_telefono_contacto_line" style="<?php echo $sStyleReadLab_telefono_contacto; ?>"><?php echo $this->form_format_readonly("telefono_contacto", $this->form_encode_input($this->telefono_contacto)); ?></span><span id="id_read_off_telefono_contacto" class="css_read_off_telefono_contacto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_telefono_contacto; ?>">
 <input class="sc-js-input scFormObjectOdd css_telefono_contacto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_telefono_contacto" type=text name="telefono_contacto" value="<?php echo $this->form_encode_input($telefono_contacto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_telefono_contacto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_telefono_contacto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_telefono_contacto_dumb = ('' == $sStyleHidden_telefono_contacto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_telefono_contacto_dumb" style="<?php echo $sStyleHidden_telefono_contacto_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Otros Contactos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otc']))
    {
        $this->nm_new_label['otc'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otc = $this->otc;
   $sStyleHidden_otc = '';
   if (isset($this->nmgp_cmp_hidden['otc']) && $this->nmgp_cmp_hidden['otc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otc']);
       $sStyleHidden_otc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otc = 'display: none;';
   $sStyleReadInp_otc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otc']) && $this->nmgp_cmp_readonly['otc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otc']);
       $sStyleReadLab_otc = '';
       $sStyleReadInp_otc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otc']) && $this->nmgp_cmp_hidden['otc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otc" value="<?php echo $this->form_encode_input($otc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otc_line" id="hidden_field_data_otc" style="<?php echo $sStyleHidden_otc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_otc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otc_label" style=""><span id="id_label_otc"><?php echo $this->nm_new_label['otc']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_otc'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_otc'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_otc'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['foreign_key']['id_provee'] = $this->nmgp_dados_form['idproveedores'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_filter'] = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_detal']  = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_suppliers_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_suppliers_mob_empty.htm' : $this->Ini->link_form_otros_cotactos_proveedor_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init'] ]['form_otros_cotactos_proveedor'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_otc']) && 'nmsc_iframe_liga_form_otros_cotactos_proveedor_mob' != $this->Ini->sc_lig_target['C_@scinf_otc'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_otc'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_otros_cotactos_proveedor_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_otc'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_otros_cotactos_proveedor_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="1300" name="nmsc_iframe_liga_form_otros_cotactos_proveedor_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
