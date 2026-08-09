<div id="form_articulo_mob_form12" style='<?php echo ($this->tabCssClass["form_articulo_mob_form12"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_21"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_21" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['et']))
    {
        $this->nm_new_label['et'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $et = $this->et;
   $sStyleHidden_et = '';
   if (isset($this->nmgp_cmp_hidden['et']) && $this->nmgp_cmp_hidden['et'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['et']);
       $sStyleHidden_et = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_et = 'display: none;';
   $sStyleReadInp_et = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['et']) && $this->nmgp_cmp_readonly['et'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['et']);
       $sStyleReadLab_et = '';
       $sStyleReadInp_et = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['et']) && $this->nmgp_cmp_hidden['et'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="et" value="<?php echo $this->form_encode_input($et) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_et_line" id="hidden_field_data_et" style="<?php echo $sStyleHidden_et; ?>vertical-align: top;"> <span class="scFormLabelOddFormat css_et_label" style=""><span id="id_label_et"><?php echo $this->nm_new_label['et']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_et'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_et'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_et'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_multi'] = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_form_btn_nav'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_grid_edit'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_grid_edit_link'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['embutida_parms'] = "parametro*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['foreign_key']['id_arti'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['foreign_key']['subgrupo'] = $this->nmgp_dados_form['subgrupo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['where_filter'] = "id_arti = " . $this->nmgp_dados_form['idarticulo'] . " AND subgrupo = " . $this->nmgp_dados_form['subgrupo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['where_detal']  = "id_arti = " . $this->nmgp_dados_form['idarticulo'] . " AND subgrupo = " . $this->nmgp_dados_form['subgrupo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_articulo_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_articulo_mob_empty.htm' : $this->Ini->link_form_etiquetas_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init'] ]['form_etiquetas'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_et']) && 'nmsc_iframe_liga_form_etiquetas_mob' != $this->Ini->sc_lig_target['C_@scinf_et'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_et'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo_mob']['form_etiquetas_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_et'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_etiquetas_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_etiquetas_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
