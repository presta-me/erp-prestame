<div id="form_empleados_mob_form5" style='<?php echo ($this->tabCssClass["form_empleados_mob_form5"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['vacas']))
    {
        $this->nm_new_label['vacas'] = "vacas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $vacas = $this->vacas;
   $sStyleHidden_vacas = '';
   if (isset($this->nmgp_cmp_hidden['vacas']) && $this->nmgp_cmp_hidden['vacas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['vacas']);
       $sStyleHidden_vacas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_vacas = 'display: none;';
   $sStyleReadInp_vacas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['vacas']) && $this->nmgp_cmp_readonly['vacas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['vacas']);
       $sStyleReadLab_vacas = '';
       $sStyleReadInp_vacas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['vacas']) && $this->nmgp_cmp_hidden['vacas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="vacas" value="<?php echo $this->form_encode_input($vacas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_vacas_line" id="hidden_field_data_vacas" style="<?php echo $sStyleHidden_vacas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_vacas_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_vacas'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_vacas'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_vacas'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_form_delete'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinN*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['foreign_key']['idmaster'] = $this->nmgp_dados_form['id_t'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['where_filter'] = "idmaster = " . $this->nmgp_dados_form['id_t'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['where_detal']  = "idmaster = " . $this->nmgp_dados_form['id_t'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_empleados_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_empleados_mob_empty.htm' : $this->Ini->link_form_rh_vacaciones_periodo_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=700';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init'] ]['form_rh_vacaciones_periodo'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_vacas']) && 'nmsc_iframe_liga_form_rh_vacaciones_periodo_mob' != $this->Ini->sc_lig_target['C_@scinf_vacas'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_vacas'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['form_rh_vacaciones_periodo_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_vacas'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_rh_vacaciones_periodo_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="700" width="100%" name="nmsc_iframe_liga_form_rh_vacaciones_periodo_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_vacas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_vacas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
