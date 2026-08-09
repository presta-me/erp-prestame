<div id="form_rh_liquidacion_mob_form1" style='<?php echo ($this->tabCssClass["form_rh_liquidacion_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['estado']))
   {
       $this->nmgp_cmp_hidden['estado'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_prima']))
   {
       $this->nmgp_cmp_hidden['dif_prima'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_cesa']))
   {
       $this->nmgp_cmp_hidden['dif_cesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_intcesa']))
   {
       $this->nmgp_cmp_hidden['dif_intcesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['dif_vacas']))
   {
       $this->nmgp_cmp_hidden['dif_vacas'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['causa_cesa']))
   {
       $this->nmgp_cmp_hidden['causa_cesa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['causa_int']))
   {
       $this->nmgp_cmp_hidden['causa_int'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sueldo_promedio']))
           {
               $this->nmgp_cmp_readonly['sueldo_promedio'] = 'on';
           }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_bas_cesa']))
           {
               $this->nmgp_cmp_readonly['sld_bas_cesa'] = 'on';
           }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_base_prima']))
           {
               $this->nmgp_cmp_readonly['sld_base_prima'] = 'on';
           }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['cant_prima']))
           {
               $this->nmgp_cmp_readonly['cant_prima'] = 'on';
           }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['sld_base_vaca']))
           {
               $this->nmgp_cmp_readonly['sld_base_vaca'] = 'on';
           }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['cant_vacas']))
           {
               $this->nmgp_cmp_readonly['cant_vacas'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['novedad']))
    {
        $this->nm_new_label['novedad'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $novedad = $this->novedad;
   $sStyleHidden_novedad = '';
   if (isset($this->nmgp_cmp_hidden['novedad']) && $this->nmgp_cmp_hidden['novedad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['novedad']);
       $sStyleHidden_novedad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_novedad = 'display: none;';
   $sStyleReadInp_novedad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['novedad']) && $this->nmgp_cmp_readonly['novedad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['novedad']);
       $sStyleReadLab_novedad = '';
       $sStyleReadInp_novedad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['novedad']) && $this->nmgp_cmp_hidden['novedad'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="novedad" value="<?php echo $this->form_encode_input($novedad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_novedad_line" id="hidden_field_data_novedad" style="<?php echo $sStyleHidden_novedad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_novedad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_novedad_label" style=""><span id="id_label_novedad"><?php echo $this->nm_new_label['novedad']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_novedad'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_novedad'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_novedad'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['foreign_key']['idmaestro'] = $this->nmgp_dados_form['id_liquidacion'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['where_filter'] = "idmaestro = " . $this->nmgp_dados_form['id_liquidacion'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['where_detal']  = "idmaestro = " . $this->nmgp_dados_form['id_liquidacion'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_rh_liquidacion_mob_empty.htm' : $this->Ini->link_form_rh_liquidacion_novedad_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=800';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init'] ]['form_rh_liquidacion_novedad'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_novedad']) && 'nmsc_iframe_liga_form_rh_liquidacion_novedad_mob' != $this->Ini->sc_lig_target['C_@scinf_novedad'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_novedad'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_liquidacion_mob']['form_rh_liquidacion_novedad_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_novedad'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_rh_liquidacion_novedad_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="800" width="100%" name="nmsc_iframe_liga_form_rh_liquidacion_novedad_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_novedad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_novedad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "Usuario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_format_readonly("usuario", $this->form_encode_input($this->usuario)); ?></span><span id="id_read_off_usuario" class="css_read_off_usuario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['causa_cesa']))
    {
        $this->nm_new_label['causa_cesa'] = "Causa Cesa";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $causa_cesa = $this->causa_cesa;
   if (!isset($this->nmgp_cmp_hidden['causa_cesa']))
   {
       $this->nmgp_cmp_hidden['causa_cesa'] = 'off';
   }
   $sStyleHidden_causa_cesa = '';
   if (isset($this->nmgp_cmp_hidden['causa_cesa']) && $this->nmgp_cmp_hidden['causa_cesa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['causa_cesa']);
       $sStyleHidden_causa_cesa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_causa_cesa = 'display: none;';
   $sStyleReadInp_causa_cesa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['causa_cesa']) && $this->nmgp_cmp_readonly['causa_cesa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['causa_cesa']);
       $sStyleReadLab_causa_cesa = '';
       $sStyleReadInp_causa_cesa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['causa_cesa']) && $this->nmgp_cmp_hidden['causa_cesa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="causa_cesa" value="<?php echo $this->form_encode_input($causa_cesa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_causa_cesa_line" id="hidden_field_data_causa_cesa" style="<?php echo $sStyleHidden_causa_cesa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_causa_cesa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_causa_cesa_label" style=""><span id="id_label_causa_cesa"><?php echo $this->nm_new_label['causa_cesa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa_cesa"]) &&  $this->nmgp_cmp_readonly["causa_cesa"] == "on") { 

 ?>
<input type="hidden" name="causa_cesa" value="<?php echo $this->form_encode_input($causa_cesa) . "\">" . $causa_cesa . ""; ?>
<?php } else { ?>
<span id="id_read_on_causa_cesa" class="sc-ui-readonly-causa_cesa css_causa_cesa_line" style="<?php echo $sStyleReadLab_causa_cesa; ?>"><?php echo $this->form_format_readonly("causa_cesa", $this->form_encode_input($this->causa_cesa)); ?></span><span id="id_read_off_causa_cesa" class="css_read_off_causa_cesa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_causa_cesa; ?>">
 <input class="sc-js-input scFormObjectOdd css_causa_cesa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_causa_cesa" type=text name="causa_cesa" value="<?php echo $this->form_encode_input($causa_cesa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['causa_cesa']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['causa_cesa']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['causa_cesa']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_cesa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_cesa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['causa_int']))
    {
        $this->nm_new_label['causa_int'] = "Causa Int";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $causa_int = $this->causa_int;
   if (!isset($this->nmgp_cmp_hidden['causa_int']))
   {
       $this->nmgp_cmp_hidden['causa_int'] = 'off';
   }
   $sStyleHidden_causa_int = '';
   if (isset($this->nmgp_cmp_hidden['causa_int']) && $this->nmgp_cmp_hidden['causa_int'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['causa_int']);
       $sStyleHidden_causa_int = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_causa_int = 'display: none;';
   $sStyleReadInp_causa_int = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['causa_int']) && $this->nmgp_cmp_readonly['causa_int'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['causa_int']);
       $sStyleReadLab_causa_int = '';
       $sStyleReadInp_causa_int = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['causa_int']) && $this->nmgp_cmp_hidden['causa_int'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="causa_int" value="<?php echo $this->form_encode_input($causa_int) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_causa_int_line" id="hidden_field_data_causa_int" style="<?php echo $sStyleHidden_causa_int; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_causa_int_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_causa_int_label" style=""><span id="id_label_causa_int"><?php echo $this->nm_new_label['causa_int']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["causa_int"]) &&  $this->nmgp_cmp_readonly["causa_int"] == "on") { 

 ?>
<input type="hidden" name="causa_int" value="<?php echo $this->form_encode_input($causa_int) . "\">" . $causa_int . ""; ?>
<?php } else { ?>
<span id="id_read_on_causa_int" class="sc-ui-readonly-causa_int css_causa_int_line" style="<?php echo $sStyleReadLab_causa_int; ?>"><?php echo $this->form_format_readonly("causa_int", $this->form_encode_input($this->causa_int)); ?></span><span id="id_read_off_causa_int" class="css_read_off_causa_int<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_causa_int; ?>">
 <input class="sc-js-input scFormObjectOdd css_causa_int_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_causa_int" type=text name="causa_int" value="<?php echo $this->form_encode_input($causa_int) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['causa_int']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['causa_int']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['causa_int']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_causa_int_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_causa_int_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
