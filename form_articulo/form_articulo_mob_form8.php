<div id="form_articulo_mob_form8" style='<?php echo ($this->tabCssClass["form_articulo_mob_form8"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_17"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_17" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['rangos']))
    {
        $this->nm_new_label['rangos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rangos = $this->rangos;
   $sStyleHidden_rangos = '';
   if (isset($this->nmgp_cmp_hidden['rangos']) && $this->nmgp_cmp_hidden['rangos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rangos']);
       $sStyleHidden_rangos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rangos = 'display: none;';
   $sStyleReadInp_rangos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rangos']) && $this->nmgp_cmp_readonly['rangos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rangos']);
       $sStyleReadLab_rangos = '';
       $sStyleReadInp_rangos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rangos']) && $this->nmgp_cmp_hidden['rangos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="rangos" value="<?php echo $this->form_encode_input($rangos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rangos_line" id="hidden_field_data_rangos" style="<?php echo $sStyleHidden_rangos; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_rangos_label" style=""><span id="id_label_rangos"><?php echo $this->nm_new_label['rangos']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_rangos'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_rangos'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_rangos'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['foreign_key']['idmaster'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['where_filter'] = "idmaster = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['where_detal']  = "idmaster = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_articulo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_articulo_mob_empty.htm' : $this->Ini->link_form_rangos_dscto_articulo_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=600';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init'] ]['form_rangos_dscto_articulo'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_rangos']) && 'nmsc_iframe_liga_form_rangos_dscto_articulo_mob' != $this->Ini->sc_lig_target['C_@scinf_rangos'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_rangos'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_rangos_dscto_articulo_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_rangos'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_rangos_dscto_articulo_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="600" width="850" name="nmsc_iframe_liga_form_rangos_dscto_articulo_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
 </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
