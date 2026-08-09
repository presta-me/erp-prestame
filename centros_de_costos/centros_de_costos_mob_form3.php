<div id="centros_de_costos_mob_form3" style='<?php echo ($this->tabCssClass["centros_de_costos_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['codigoempresa']))
   {
       $this->nmgp_cmp_hidden['codigoempresa'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['nit_oculto']))
   {
       $this->nmgp_cmp_hidden['nit_oculto'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['razon_oculto']))
   {
       $this->nmgp_cmp_hidden['razon_oculto'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf14\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>SUBCENTROS DE COSTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['subcentro']))
    {
        $this->nm_new_label['subcentro'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subcentro = $this->subcentro;
   $sStyleHidden_subcentro = '';
   if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subcentro']);
       $sStyleHidden_subcentro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subcentro = 'display: none;';
   $sStyleReadInp_subcentro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subcentro']) && $this->nmgp_cmp_readonly['subcentro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subcentro']);
       $sStyleReadLab_subcentro = '';
       $sStyleReadInp_subcentro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subcentro']) && $this->nmgp_cmp_hidden['subcentro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="subcentro" value="<?php echo $this->form_encode_input($subcentro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subcentro_line" id="hidden_field_data_subcentro" style="<?php echo $sStyleHidden_subcentro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_subcentro_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_subcentro'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_subcentro'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_subcentro'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['foreign_key']['id_sede'] = $this->nmgp_dados_form['codigoempresa'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_filter'] = "id_sede = " . $this->nmgp_dados_form['codigoempresa'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_detal']  = "id_sede = " . $this->nmgp_dados_form['codigoempresa'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['centros_de_costos_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'centros_de_costos_mob_empty.htm' : $this->Ini->link_form_empresa_subcentrocosto_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init'] ]['form_empresa_subcentrocosto'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_subcentro']) && 'nmsc_iframe_liga_form_empresa_subcentrocosto_mob' != $this->Ini->sc_lig_target['C_@scinf_subcentro'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_subcentro'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_subcentrocosto_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_subcentro'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_empresa_subcentrocosto_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_empresa_subcentrocosto_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subcentro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subcentro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nit_oculto']))
    {
        $this->nm_new_label['nit_oculto'] = "Nit";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nit_oculto = $this->nit_oculto;
   if (!isset($this->nmgp_cmp_hidden['nit_oculto']))
   {
       $this->nmgp_cmp_hidden['nit_oculto'] = 'off';
   }
   $sStyleHidden_nit_oculto = '';
   if (isset($this->nmgp_cmp_hidden['nit_oculto']) && $this->nmgp_cmp_hidden['nit_oculto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nit_oculto']);
       $sStyleHidden_nit_oculto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nit_oculto = 'display: none;';
   $sStyleReadInp_nit_oculto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nit_oculto']) && $this->nmgp_cmp_readonly['nit_oculto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nit_oculto']);
       $sStyleReadLab_nit_oculto = '';
       $sStyleReadInp_nit_oculto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nit_oculto']) && $this->nmgp_cmp_hidden['nit_oculto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nit_oculto" value="<?php echo $this->form_encode_input($nit_oculto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nit_oculto_line" id="hidden_field_data_nit_oculto" style="<?php echo $sStyleHidden_nit_oculto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nit_oculto_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nit_oculto"]) &&  $this->nmgp_cmp_readonly["nit_oculto"] == "on") { 

 ?>
<input type="hidden" name="nit_oculto" value="<?php echo $this->form_encode_input($nit_oculto) . "\">" . $nit_oculto . ""; ?>
<?php } else { ?>
<span id="id_read_on_nit_oculto" class="sc-ui-readonly-nit_oculto css_nit_oculto_line" style="<?php echo $sStyleReadLab_nit_oculto; ?>"><?php echo $this->form_format_readonly("nit_oculto", $this->form_encode_input($this->nit_oculto)); ?></span><span id="id_read_off_nit_oculto" class="css_read_off_nit_oculto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nit_oculto; ?>">
 <input class="sc-js-input scFormObjectOdd css_nit_oculto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nit_oculto" type=text name="nit_oculto" value="<?php echo $this->form_encode_input($nit_oculto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nit_oculto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nit_oculto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['razon_oculto']))
    {
        $this->nm_new_label['razon_oculto'] = "Razon";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $razon_oculto = $this->razon_oculto;
   if (!isset($this->nmgp_cmp_hidden['razon_oculto']))
   {
       $this->nmgp_cmp_hidden['razon_oculto'] = 'off';
   }
   $sStyleHidden_razon_oculto = '';
   if (isset($this->nmgp_cmp_hidden['razon_oculto']) && $this->nmgp_cmp_hidden['razon_oculto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['razon_oculto']);
       $sStyleHidden_razon_oculto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_razon_oculto = 'display: none;';
   $sStyleReadInp_razon_oculto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['razon_oculto']) && $this->nmgp_cmp_readonly['razon_oculto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['razon_oculto']);
       $sStyleReadLab_razon_oculto = '';
       $sStyleReadInp_razon_oculto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['razon_oculto']) && $this->nmgp_cmp_hidden['razon_oculto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="razon_oculto" value="<?php echo $this->form_encode_input($razon_oculto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_razon_oculto_line" id="hidden_field_data_razon_oculto" style="<?php echo $sStyleHidden_razon_oculto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_razon_oculto_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["razon_oculto"]) &&  $this->nmgp_cmp_readonly["razon_oculto"] == "on") { 

 ?>
<input type="hidden" name="razon_oculto" value="<?php echo $this->form_encode_input($razon_oculto) . "\">" . $razon_oculto . ""; ?>
<?php } else { ?>
<span id="id_read_on_razon_oculto" class="sc-ui-readonly-razon_oculto css_razon_oculto_line" style="<?php echo $sStyleReadLab_razon_oculto; ?>"><?php echo $this->form_format_readonly("razon_oculto", $this->form_encode_input($this->razon_oculto)); ?></span><span id="id_read_off_razon_oculto" class="css_read_off_razon_oculto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_razon_oculto; ?>">
 <input class="sc-js-input scFormObjectOdd css_razon_oculto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_razon_oculto" type=text name="razon_oculto" value="<?php echo $this->form_encode_input($razon_oculto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_razon_oculto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_razon_oculto_text"></span></td></tr></table></td></tr></table> </TD>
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
