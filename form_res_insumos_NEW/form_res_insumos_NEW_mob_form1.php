<div id="form_res_insumos_NEW_mob_form1" style='<?php echo ($this->tabCssClass["form_res_insumos_NEW_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LISTA 1</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_venta']))
    {
        $this->nm_new_label['lista_venta'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_venta = $this->lista_venta;
   $sStyleHidden_lista_venta = '';
   if (isset($this->nmgp_cmp_hidden['lista_venta']) && $this->nmgp_cmp_hidden['lista_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_venta']);
       $sStyleHidden_lista_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_venta = 'display: none;';
   $sStyleReadInp_lista_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_venta']) && $this->nmgp_cmp_readonly['lista_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_venta']);
       $sStyleReadLab_lista_venta = '';
       $sStyleReadInp_lista_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_venta']) && $this->nmgp_cmp_hidden['lista_venta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_venta" value="<?php echo $this->form_encode_input($lista_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_venta_line" id="hidden_field_data_lista_venta" style="<?php echo $sStyleHidden_lista_venta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_lista_venta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_venta_label" style=""><span id="id_label_lista_venta"><?php echo $this->nm_new_label['lista_venta']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_res_insumos_NEW_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumos_NEW_mob_empty.htm' : $this->Ini->link_form_lista_precios_venta_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=400';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init'] ]['form_lista_precios_venta'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta']) && 'nmsc_iframe_liga_form_lista_precios_venta_mob' != $this->Ini->sc_lig_target['C_@scinf_lista_venta'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_venta_dumb = ('' == $sStyleHidden_lista_venta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_venta_dumb" style="<?php echo $sStyleHidden_lista_venta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LISTA 2</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_venta_2']))
    {
        $this->nm_new_label['lista_venta_2'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_venta_2 = $this->lista_venta_2;
   $sStyleHidden_lista_venta_2 = '';
   if (isset($this->nmgp_cmp_hidden['lista_venta_2']) && $this->nmgp_cmp_hidden['lista_venta_2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_venta_2']);
       $sStyleHidden_lista_venta_2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_venta_2 = 'display: none;';
   $sStyleReadInp_lista_venta_2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_venta_2']) && $this->nmgp_cmp_readonly['lista_venta_2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_venta_2']);
       $sStyleReadLab_lista_venta_2 = '';
       $sStyleReadInp_lista_venta_2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_venta_2']) && $this->nmgp_cmp_hidden['lista_venta_2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_venta_2" value="<?php echo $this->form_encode_input($lista_venta_2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_venta_2_line" id="hidden_field_data_lista_venta_2" style="<?php echo $sStyleHidden_lista_venta_2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_lista_venta_2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_venta_2_label" style=""><span id="id_label_lista_venta_2"><?php echo $this->nm_new_label['lista_venta_2']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_res_insumos_NEW_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumos_NEW_mob_empty.htm' : $this->Ini->link_form_lista_precios_venta_2_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init'] ]['form_lista_precios_venta_2'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_2']) && 'nmsc_iframe_liga_form_lista_precios_venta_2_mob' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_2_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_2_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_2_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_venta_2_dumb = ('' == $sStyleHidden_lista_venta_2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_venta_2_dumb" style="<?php echo $sStyleHidden_lista_venta_2_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LISTA 3</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_venta_3']))
    {
        $this->nm_new_label['lista_venta_3'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_venta_3 = $this->lista_venta_3;
   $sStyleHidden_lista_venta_3 = '';
   if (isset($this->nmgp_cmp_hidden['lista_venta_3']) && $this->nmgp_cmp_hidden['lista_venta_3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_venta_3']);
       $sStyleHidden_lista_venta_3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_venta_3 = 'display: none;';
   $sStyleReadInp_lista_venta_3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_venta_3']) && $this->nmgp_cmp_readonly['lista_venta_3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_venta_3']);
       $sStyleReadLab_lista_venta_3 = '';
       $sStyleReadInp_lista_venta_3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_venta_3']) && $this->nmgp_cmp_hidden['lista_venta_3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_venta_3" value="<?php echo $this->form_encode_input($lista_venta_3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_venta_3_line" id="hidden_field_data_lista_venta_3" style="<?php echo $sStyleHidden_lista_venta_3; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_lista_venta_3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_venta_3_label" style=""><span id="id_label_lista_venta_3"><?php echo $this->nm_new_label['lista_venta_3']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_res_insumos_NEW_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumos_NEW_mob_empty.htm' : $this->Ini->link_form_lista_precios_venta_3_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init'] ]['form_lista_precios_venta_3'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_3']) && 'nmsc_iframe_liga_form_lista_precios_venta_3_mob' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_3_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_3_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_3_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_venta_3_dumb = ('' == $sStyleHidden_lista_venta_3) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_venta_3_dumb" style="<?php echo $sStyleHidden_lista_venta_3_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LISTA 4</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_venta_4']))
    {
        $this->nm_new_label['lista_venta_4'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_venta_4 = $this->lista_venta_4;
   $sStyleHidden_lista_venta_4 = '';
   if (isset($this->nmgp_cmp_hidden['lista_venta_4']) && $this->nmgp_cmp_hidden['lista_venta_4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_venta_4']);
       $sStyleHidden_lista_venta_4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_venta_4 = 'display: none;';
   $sStyleReadInp_lista_venta_4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_venta_4']) && $this->nmgp_cmp_readonly['lista_venta_4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_venta_4']);
       $sStyleReadLab_lista_venta_4 = '';
       $sStyleReadInp_lista_venta_4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_venta_4']) && $this->nmgp_cmp_hidden['lista_venta_4'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_venta_4" value="<?php echo $this->form_encode_input($lista_venta_4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_venta_4_line" id="hidden_field_data_lista_venta_4" style="<?php echo $sStyleHidden_lista_venta_4; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_lista_venta_4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_venta_4_label" style=""><span id="id_label_lista_venta_4"><?php echo $this->nm_new_label['lista_venta_4']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_res_insumos_NEW_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumos_NEW_mob_empty.htm' : $this->Ini->link_form_lista_precios_venta_4_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init'] ]['form_lista_precios_venta_4'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_4']) && 'nmsc_iframe_liga_form_lista_precios_venta_4_mob' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_4_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_4_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_4_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_lista_venta_4_dumb = ('' == $sStyleHidden_lista_venta_4) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_venta_4_dumb" style="<?php echo $sStyleHidden_lista_venta_4_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont">LISTA 5</TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['lista_venta_5']))
    {
        $this->nm_new_label['lista_venta_5'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_venta_5 = $this->lista_venta_5;
   $sStyleHidden_lista_venta_5 = '';
   if (isset($this->nmgp_cmp_hidden['lista_venta_5']) && $this->nmgp_cmp_hidden['lista_venta_5'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_venta_5']);
       $sStyleHidden_lista_venta_5 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_venta_5 = 'display: none;';
   $sStyleReadInp_lista_venta_5 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_venta_5']) && $this->nmgp_cmp_readonly['lista_venta_5'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_venta_5']);
       $sStyleReadLab_lista_venta_5 = '';
       $sStyleReadInp_lista_venta_5 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_venta_5']) && $this->nmgp_cmp_hidden['lista_venta_5'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="lista_venta_5" value="<?php echo $this->form_encode_input($lista_venta_5) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_venta_5_line" id="hidden_field_data_lista_venta_5" style="<?php echo $sStyleHidden_lista_venta_5; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_lista_venta_5_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_venta_5_label" style=""><span id="id_label_lista_venta_5"><?php echo $this->nm_new_label['lista_venta_5']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_res_insumos_NEW_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumos_NEW_mob_empty.htm' : $this->Ini->link_form_lista_precios_venta_5_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init'] ]['form_lista_precios_venta_5'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_5']) && 'nmsc_iframe_liga_form_lista_precios_venta_5_mob' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['form_lista_precios_venta_5_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_5_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_5_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_5_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_5_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
</td></tr>
</td></tr>
<tr id="sc-id-required-row"><td class="scFormPageText">
<span class="scFormRequiredOddColor">* <?php echo $this->Ini->Nm_lang['lang_othr_reqr']; ?></span>
</td></tr> 
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
      if ($opcao_botoes != "novo" && $this->nmgp_botoes['goto'] == "on")
      {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "birpara", "scBtnFn_sys_GridPermiteSeq()", "scBtnFn_sys_GridPermiteSeq()", "brec_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
?> 
   <input type="text" class="scFormToolbarInput" name="nmgp_rec_b" value="" style="width:25px;vertical-align: middle;"/> 
<?php 
      }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R")
{
?>
   </td></tr> 
   </table> 
   </td></tr></table> 
<?php
}
?>
<?php
if (!$NM_btn && isset($NM_ult_sep))
{
    echo "    <script language=\"javascript\">";
    echo "      document.getElementById('" .  $NM_ult_sep . "').style.display='none';";
    echo "    </script>";
}
unset($NM_ult_sep);
?>
<?php if ('novo' != $this->nmgp_opcao || $this->Embutida_form) { ?><script>nav_atualiza(Nav_permite_ret, Nav_permite_ava, 'b');</script><?php } ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
</td></tr> 
</table> 
</div> 
</td> 
</tr> 
</table> 

<div id="id_debug_window" style="display: none; position: absolute; left: 50px; top: 50px"><table class="scFormMessageTable">
<tr><td class="scFormMessageTitle"><?php echo nmButtonOutput($this->arr_buttons, "berrm_clse", "scAjaxHideDebug()", "scAjaxHideDebug()", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
&nbsp;&nbsp;Output</td></tr>
<tr><td class="scFormMessageMessage" style="padding: 0px; vertical-align: top"><div style="padding: 2px; height: 200px; width: 350px; overflow: auto" id="id_debug_text"></div></td></tr>
</table></div>

<div id="id_youtube_window" style="display: none"></div>

</form> 
<script> 
<?php
 $NM_pag_atual = "form_res_insumos_NEW_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_res_insumos_NEW_mob_form" . $this->nmgp_ancora;
 }
?>
<?php
if (!$this->nmgp_form_empty) {
?>
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.width='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.height='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.display='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.overflow='visible';
<?php
}
else {
?>
  $(".sc-ui-page-tab-line").hide();
  $("#sc-id-required-row").hide();
<?php
}
?>
</script> 
<?php
      $Tzone = ini_get('date.timezone');
      if (empty($Tzone))
      {
?>
<script> 
  _scAjaxShowMessage({title: '', message: "<?php echo $this->Ini->Nm_lang['lang_errm_tz']; ?>", isModal: false, timeout: 0, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: true, showBodyIcon: false, isToast: false, toastPos: ""});
</script> 
<?php
      }
?>
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = 'hidden';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
$(window).bind("load", function() {
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8);

  foreach ($this->Ini->nm_hidden_blocos as $bloco => $hidden)
  {
      if ($hidden == "off" && in_array($bloco, $nm_sc_blocos_da_pag))
      {
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.visibility = '';";
      }
  }
?>
});
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['masterValue']);
?>
}
<?php
    }
}
?>
function updateHeaderFooter(sFldName, sFldValue)
{
  if (sFldValue[0] && sFldValue[0]["value"])
  {
    sFldValue = sFldValue[0]["value"];
  }
}
</script>
<?php
if (isset($_POST['master_nav']) && 'on' == $_POST['master_nav'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_res_insumos_NEW_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_res_insumos_NEW_mob");
 parent.scAjaxDetailHeight("form_res_insumos_NEW_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_res_insumos_NEW_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_res_insumos_NEW_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
    $isToast   = isset($this->NM_ajax_info['displayMsgToast']) && $this->NM_ajax_info['displayMsgToast'] ? 'true' : 'false';
    $toastType = $isToast && isset($this->NM_ajax_info['displayMsgToastType']) ? $this->NM_ajax_info['displayMsgToastType'] : '';
?>
<script type="text/javascript">
_scAjaxShowMessage({title: scMsgDefTitle, message: "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", isModal: false, timeout: sc_ajaxMsgTime, showButton: false, buttonLabel: "Ok", topPos: 0, leftPos: 0, width: 0, height: 0, redirUrl: "", redirTarget: "", redirParam: "", showClose: false, showBodyIcon: true, isToast: <?php echo $isToast ?>, toastPos: "", type: "<?php echo $toastType ?>"});
</script>
<?php
}
?>
<?php
if ('' != $this->scFormFocusErrorName)
{
?>
<script>
scAjaxFocusError();
</script>
<?php
}
?>
<script type='text/javascript'>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['sc_modal'])
{
?>
  parent.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
elseif ($this->lig_edit_lookup)
{
?>
  opener.<?php echo $this->lig_edit_lookup_cb; ?>(<?php echo $this->lig_edit_lookup_row; ?>);
<?php
}
?>
}
if (bLigEditLookupCall)
{
  scLigEditLookupCall();
}
<?php
if (isset($this->redir_modal) && !empty($this->redir_modal))
{
    echo $this->redir_modal;
}
?>
</script>
<?php
if ($this->nmgp_form_empty) {
?>
<script type="text/javascript">
scAjax_displayEmptyForm();
</script>
<?php
}
?>
<script type="text/javascript">
	function scBtnFn_sys_format_exc() {
		if ($("#sc_b_del_t.sc-unique-btn-1").length && $("#sc_b_del_t.sc-unique-btn-1").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
		if ($("#sc_b_del_t.sc-unique-btn-16").length && $("#sc_b_del_t.sc-unique-btn-16").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-2").length && $("#sc_b_new_t.sc-unique-btn-2").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-3").length && $("#sc_b_ins_t.sc-unique-btn-3").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-17").length && $("#sc_b_new_t.sc-unique-btn-17").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-18").length && $("#sc_b_ins_t.sc-unique-btn-18").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-4").length && $("#sc_b_sai_t.sc-unique-btn-4").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-5").length && $("#sc_b_upd_t.sc-unique-btn-5").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-20").length && $("#sc_b_upd_t.sc-unique-btn-20").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_separator() {
		if ($("#sys_separator.sc-unique-btn-6").length && $("#sys_separator.sc-unique-btn-6").is(":visible")) {
			return false;
			 return;
		}
		if ($("#sys_separator.sc-unique-btn-21").length && $("#sys_separator.sc-unique-btn-21").is(":visible")) {
			return false;
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_t.sc-unique-btn-7").length && $("#sc_b_ini_t.sc-unique-btn-7").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_t.sc-unique-btn-22").length && $("#sc_b_ini_t.sc-unique-btn-22").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_t.sc-unique-btn-8").length && $("#sc_b_ret_t.sc-unique-btn-8").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_t.sc-unique-btn-23").length && $("#sc_b_ret_t.sc-unique-btn-23").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_t.sc-unique-btn-9").length && $("#sc_b_avc_t.sc-unique-btn-9").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_t.sc-unique-btn-24").length && $("#sc_b_avc_t.sc-unique-btn-24").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_t.sc-unique-btn-10").length && $("#sc_b_fim_t.sc-unique-btn-10").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_t.sc-unique-btn-25").length && $("#sc_b_fim_t.sc-unique-btn-25").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-11").length && $("#sc_b_sai_t.sc-unique-btn-11").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-12").length && $("#sc_b_sai_t.sc-unique-btn-12").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-13").length && $("#sc_b_sai_t.sc-unique-btn-13").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-14").length && $("#sc_b_sai_t.sc-unique-btn-14").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-15").length && $("#sc_b_sai_t.sc-unique-btn-15").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-26").length && $("#sc_b_sai_t.sc-unique-btn-26").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-27").length && $("#sc_b_sai_t.sc-unique-btn-27").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-28").length && $("#sc_b_sai_t.sc-unique-btn-28").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-29").length && $("#sc_b_sai_t.sc-unique-btn-29").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-30").length && $("#sc_b_sai_t.sc-unique-btn-30").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
	}
	function scBtnFn_sys_GridPermiteSeq() {
		if ($("#brec_b").length && $("#brec_b").is(":visible")) {
			nm_navpage(document.F1.nmgp_rec_b.value, 'P'); document.F1.nmgp_rec_b.value = '';
			 return;
		}
	}
</script>
<script type="text/javascript">
$(function() {
 $("#sc-id-mobile-in").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("in");
 });
 $("#sc-id-mobile-out").mouseover(function() {
  $(this).css("cursor", "pointer");
 }).click(function() {
  scMobileDisplayControl("out");
 });
});
function scMobileDisplayControl(sOption) {
 $("#sc-id-mobile-control").val(sOption);
 nm_atualiza("recarga_mobile");
}
</script>
<?php
       if (isset($_SESSION['scriptcase']['device_mobile']) && $_SESSION['scriptcase']['device_mobile'])
       {
?>
<span id="sc-id-mobile-out"><?php echo $this->Ini->Nm_lang['lang_version_web']; ?></span>
<?php
       }
?>
<iframe id="sc-id-download-iframe" name="sc_name_download_iframe" style="display: none"></iframe>
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumos_NEW_mob']['buttonStatus'] = $this->nmgp_botoes;
?>
<script type="text/javascript">
   function sc_session_redir(url_redir)
   {
       if (window.parent && window.parent.document != window.document && typeof window.parent.sc_session_redir === 'function')
       {
           window.parent.sc_session_redir(url_redir);
       }
       else
       {
           if (window.opener && typeof window.opener.sc_session_redir === 'function')
           {
               window.close();
               window.opener.sc_session_redir(url_redir);
           }
           else
           {
               window.location = url_redir;
           }
       }
   }
</script>
</body> 
</html> 
