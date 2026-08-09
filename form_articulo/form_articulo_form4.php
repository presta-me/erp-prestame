<div id="form_articulo_form4" style='<?php echo ($this->tabCssClass["form_articulo_form4"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


    <TD class="scFormDataOdd" id="hidden_field_data_provee" style="<?php echo $sStyleHidden_provee; ?>vertical-align: top;">
   <?php
    if (!isset($this->nm_new_label['provee']))
    {
        $this->nm_new_label['provee'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $provee = $this->provee;
   $sStyleHidden_provee = '';
   if (isset($this->nmgp_cmp_hidden['provee']) && $this->nmgp_cmp_hidden['provee'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['provee']);
       $sStyleHidden_provee = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_provee = 'display: none;';
   $sStyleReadInp_provee = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['provee']) && $this->nmgp_cmp_readonly['provee'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['provee']);
       $sStyleReadLab_provee = '';
       $sStyleReadInp_provee = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['provee']) && $this->nmgp_cmp_hidden['provee'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="provee" value="<?php echo $this->form_encode_input($provee) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<td style="padding: 0px; spacing: 0px; <?php echo $sStyleHidden_provee?>">
   <span class="scFormLabelOddFormat css_provee_label" style=""><span id="id_label_provee"><?php echo $this->nm_new_label['provee']; ?></span></span>&nbsp;
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_provee'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_provee'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_provee'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['foreign_key']['codarticulo_interno'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['where_filter'] = "codarticulo_interno = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['where_detal']  = "codarticulo_interno = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articulo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init'] ]['form_articuloprov']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_articulo_empty.htm' : $this->Ini->link_form_articuloprov_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_provee']) && 'nmsc_iframe_liga_form_articuloprov' != $this->Ini->sc_lig_target['C_@scinf_provee'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_provee'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['form_articuloprov_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_provee'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_articuloprov"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_articuloprov"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>

   </td><?php }?>

    </TD>




<?php if ($sc_hidden_no > 0) { echo "</tr>"; } ?>


    <TD class="scFormDataOdd" >




   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
