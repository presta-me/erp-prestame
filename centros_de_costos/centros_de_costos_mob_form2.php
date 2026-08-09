<div id="centros_de_costos_mob_form2" style='<?php echo ($this->tabCssClass["centros_de_costos_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_13"><!-- bloco_c -->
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
<TABLE align="center" id="hidden_bloco_13" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf13\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CENTROS DE COSTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cen']))
    {
        $this->nm_new_label['cen'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cen = $this->cen;
   $sStyleHidden_cen = '';
   if (isset($this->nmgp_cmp_hidden['cen']) && $this->nmgp_cmp_hidden['cen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cen']);
       $sStyleHidden_cen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cen = 'display: none;';
   $sStyleReadInp_cen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cen']) && $this->nmgp_cmp_readonly['cen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cen']);
       $sStyleReadLab_cen = '';
       $sStyleReadInp_cen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cen']) && $this->nmgp_cmp_hidden['cen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cen" value="<?php echo $this->form_encode_input($cen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cen_line" id="hidden_field_data_cen" style="<?php echo $sStyleHidden_cen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_cen_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cen'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cen'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cen'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_form_btn_nav'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinS*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['foreign_key']['idalmacen'] = $this->nmgp_dados_form['codigoempresa'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_filter'] = "idalmacen = " . $this->nmgp_dados_form['codigoempresa'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_detal']  = "idalmacen = " . $this->nmgp_dados_form['codigoempresa'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['centros_de_costos_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'centros_de_costos_mob_empty.htm' : $this->Ini->link_form_empresa_centrocosto_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init'] ]['form_empresa_centrocosto'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_cen']) && 'nmsc_iframe_liga_form_empresa_centrocosto_mob' != $this->Ini->sc_lig_target['C_@scinf_cen'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_cen'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['centros_de_costos_mob']['form_empresa_centrocosto_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_cen'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_empresa_centrocosto_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_empresa_centrocosto_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cen_text"></span></td></tr></table></td></tr></table> </TD>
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
