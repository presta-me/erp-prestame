<div id="form_articulo_mob_form5" style='<?php echo ($this->tabCssClass["form_articulo_mob_form5"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_14"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_14" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['equiv']))
    {
        $this->nm_new_label['equiv'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $equiv = $this->equiv;
   $sStyleHidden_equiv = '';
   if (isset($this->nmgp_cmp_hidden['equiv']) && $this->nmgp_cmp_hidden['equiv'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['equiv']);
       $sStyleHidden_equiv = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_equiv = 'display: none;';
   $sStyleReadInp_equiv = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['equiv']) && $this->nmgp_cmp_readonly['equiv'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['equiv']);
       $sStyleReadLab_equiv = '';
       $sStyleReadInp_equiv = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['equiv']) && $this->nmgp_cmp_hidden['equiv'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="equiv" value="<?php echo $this->form_encode_input($equiv) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_equiv_line" id="hidden_field_data_equiv" style="<?php echo $sStyleHidden_equiv; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_equiv_label" style=""><span id="id_label_equiv"><?php echo $this->nm_new_label['equiv']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equiv'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equiv'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equiv'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['embutida_parms'] = "id_arti*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_articulo_mob_empty.htm' : $this->Ini->link_form_articulo_equivalente_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init'] ]['form_articulo_equivalente'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_equiv']) && 'nmsc_iframe_liga_form_articulo_equivalente_mob' != $this->Ini->sc_lig_target['C_@scinf_equiv'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_equiv'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_articulo_equivalente_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_equiv'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_articulo_equivalente_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_articulo_equivalente_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
