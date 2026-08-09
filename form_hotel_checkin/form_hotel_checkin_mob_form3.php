<div id="form_hotel_checkin_mob_form3" style='<?php echo ($this->tabCssClass["form_hotel_checkin_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dt_objetos_valor']))
    {
        $this->nm_new_label['dt_objetos_valor'] = "dt_objetos_valor";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dt_objetos_valor = $this->dt_objetos_valor;
   $sStyleHidden_dt_objetos_valor = '';
   if (isset($this->nmgp_cmp_hidden['dt_objetos_valor']) && $this->nmgp_cmp_hidden['dt_objetos_valor'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dt_objetos_valor']);
       $sStyleHidden_dt_objetos_valor = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dt_objetos_valor = 'display: none;';
   $sStyleReadInp_dt_objetos_valor = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dt_objetos_valor']) && $this->nmgp_cmp_readonly['dt_objetos_valor'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dt_objetos_valor']);
       $sStyleReadLab_dt_objetos_valor = '';
       $sStyleReadInp_dt_objetos_valor = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dt_objetos_valor']) && $this->nmgp_cmp_hidden['dt_objetos_valor'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dt_objetos_valor" value="<?php echo $this->form_encode_input($dt_objetos_valor) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dt_objetos_valor_line" id="hidden_field_data_dt_objetos_valor" style="<?php echo $sStyleHidden_dt_objetos_valor; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_dt_objetos_valor_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['foreign_key']['checkin_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['where_filter'] = "checkin_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['where_detal']  = "checkin_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_checkin_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_checkin_mob_empty.htm' : $this->Ini->link_form_hotel_objetos_valor_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init'] ]['form_hotel_objetos_valor'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor']) && 'nmsc_iframe_liga_form_hotel_objetos_valor_mob' != $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['form_hotel_objetos_valor_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_dt_objetos_valor'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_hotel_objetos_valor_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_form_hotel_objetos_valor_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dt_objetos_valor_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dt_objetos_valor_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
