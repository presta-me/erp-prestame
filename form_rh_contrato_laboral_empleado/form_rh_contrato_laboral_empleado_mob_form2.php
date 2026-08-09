<div id="form_rh_contrato_laboral_empleado_mob_form2" style='<?php echo ($this->tabCssClass["form_rh_contrato_laboral_empleado_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dt_prorroga']))
    {
        $this->nm_new_label['dt_prorroga'] = "dt_prorroga";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dt_prorroga = $this->dt_prorroga;
   $sStyleHidden_dt_prorroga = '';
   if (isset($this->nmgp_cmp_hidden['dt_prorroga']) && $this->nmgp_cmp_hidden['dt_prorroga'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dt_prorroga']);
       $sStyleHidden_dt_prorroga = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dt_prorroga = 'display: none;';
   $sStyleReadInp_dt_prorroga = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dt_prorroga']) && $this->nmgp_cmp_readonly['dt_prorroga'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dt_prorroga']);
       $sStyleReadLab_dt_prorroga = '';
       $sStyleReadInp_dt_prorroga = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dt_prorroga']) && $this->nmgp_cmp_hidden['dt_prorroga'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dt_prorroga" value="<?php echo $this->form_encode_input($dt_prorroga) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dt_prorroga_line" id="hidden_field_data_dt_prorroga" style="<?php echo $sStyleHidden_dt_prorroga; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_dt_prorroga_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas']['embutida_form_full']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas']['embutida_form']       = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas']['embutida_pai']        = "form_rh_contrato_laboral_empleado_mob";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas']['embutida_form_parms'] = "contrato_id*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_cab*scinN*scout";
 if (isset($this->Ini->sc_lig_md5["grid_rh_contrato_laboral_prorrogas"]) && $this->Ini->sc_lig_md5["grid_rh_contrato_laboral_prorrogas"] == "S") {
     $Parms_Lig  = "contrato_id*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_cab*scinN*scout";
     $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_rh_contrato_laboral_empleado_mob@SC_par@" . md5($Parms_Lig);
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
 } else {
     $Md5_Lig  = "contrato_id*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_cab*scinN*scout";
 }
 $parms_lig_cons = "&nmgp_parms=" . $Md5_Lig;
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_rh_contrato_laboral_empleado_mob_empty.htm' : $this->Ini->link_grid_rh_contrato_laboral_prorrogas_cons . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=750' . $parms_lig_cons;
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init'] ]['grid_rh_contrato_laboral_prorrogas'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_dt_prorroga']) && 'nmsc_iframe_liga_grid_rh_contrato_laboral_prorrogas' != $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_contrato_laboral_empleado_mob']['grid_rh_contrato_laboral_prorrogas_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_dt_prorroga'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_grid_rh_contrato_laboral_prorrogas"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="750" width="100%" name="nmsc_iframe_liga_grid_rh_contrato_laboral_prorrogas"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dt_prorroga_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dt_prorroga_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
