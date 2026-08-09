<div id="gs_form_portafolio_form1" style='<?php echo ($this->tabCssClass["gs_form_portafolio_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
<?php
   if (!isset($this->nmgp_cmp_hidden['fecha']))
   {
       $this->nmgp_cmp_hidden['fecha'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_articulo']))
   {
       $this->nmgp_cmp_hidden['tipo_articulo'] = 'off';
   }
?>
<script type="text/javascript">
function sc_control_tabs_2(iTabIndex)
{
  sc_change_tabs(iTabIndex == 2, 'hidden_bloco_2', 'id_tabs_2_2');
  if (iTabIndex == 2) {
    displayChange_block("2", "on");
  }
  sc_change_tabs(iTabIndex == 3, 'hidden_bloco_3', 'id_tabs_2_3');
  if (iTabIndex == 3) {
    displayChange_block("3", "on");
  }
  sc_change_tabs(iTabIndex == 4, 'hidden_bloco_4', 'id_tabs_2_4');
  if (iTabIndex == 4) {
    displayChange_block("4", "on");
  }
  sc_change_tabs(iTabIndex == 5, 'hidden_bloco_5', 'id_tabs_2_5');
  if (iTabIndex == 5) {
    displayChange_block("5", "on");
  }
  sc_change_tabs(iTabIndex == 6, 'hidden_bloco_6', 'id_tabs_2_6');
  if (iTabIndex == 6) {
    displayChange_block("6", "on");
  }
}
</script>
<ul class="scTabLine">
<li id="id_tabs_2_2" class="scTabActive"><a href="javascript: sc_control_tabs_2(2)"><?php echo $_SESSION['nombre_1'] ?></a></li>
<li id="id_tabs_2_3" class="scTabInactive"><a href="javascript: sc_control_tabs_2(3)"><?php echo $_SESSION['nombre_2'] ?></a></li>
<li id="id_tabs_2_4" class="scTabInactive"><a href="javascript: sc_control_tabs_2(4)"><?php echo $_SESSION['nombre_3'] ?></a></li>
<li id="id_tabs_2_5" class="scTabInactive"><a href="javascript: sc_control_tabs_2(5)"><?php echo $_SESSION['nombre_4'] ?></a></li>
<li id="id_tabs_2_6" class="scTabInactive"><a href="javascript: sc_control_tabs_2(6)"><?php echo $_SESSION['nombre_5'] ?></a></li>
</ul>
<div style='clear:both'></div>
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" cellpadding="0" cellspacing="0" border="0" width="100%" style="height: 100%">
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['gs_form_portafolio']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_portafolio_empty.htm' : $this->Ini->link_form_lista_precios_venta_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta']) && 'nmsc_iframe_liga_form_lista_precios_venta' != $this->Ini->sc_lig_target['C_@scinf_lista_venta'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_3"></a>
<div id="div_hidden_bloco_3" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['listavta2']))
    {
        $this->nm_new_label['listavta2'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $listavta2 = $this->listavta2;
   $sStyleHidden_listavta2 = '';
   if (isset($this->nmgp_cmp_hidden['listavta2']) && $this->nmgp_cmp_hidden['listavta2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['listavta2']);
       $sStyleHidden_listavta2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_listavta2 = 'display: none;';
   $sStyleReadInp_listavta2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['listavta2']) && $this->nmgp_cmp_readonly['listavta2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['listavta2']);
       $sStyleReadLab_listavta2 = '';
       $sStyleReadInp_listavta2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['listavta2']) && $this->nmgp_cmp_hidden['listavta2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="listavta2" value="<?php echo $this->form_encode_input($listavta2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_listavta2_line" id="hidden_field_data_listavta2" style="<?php echo $sStyleHidden_listavta2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_listavta2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_listavta2_label" style=""><span id="id_label_listavta2"><?php echo $this->nm_new_label['listavta2']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listavta2'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listavta2'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listavta2'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['gs_form_portafolio']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_portafolio_empty.htm' : $this->Ini->link_form_lista_precios_venta_2_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_listavta2']) && 'nmsc_iframe_liga_form_lista_precios_venta_2' != $this->Ini->sc_lig_target['C_@scinf_listavta2'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_listavta2'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_2_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_listavta2'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_2"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_2"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_listavta2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_listavta2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_listavta2_dumb = ('' == $sStyleHidden_listavta2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_listavta2_dumb" style="<?php echo $sStyleHidden_listavta2_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_4"></a>
<div id="div_hidden_bloco_4" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['listvta3']))
    {
        $this->nm_new_label['listvta3'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $listvta3 = $this->listvta3;
   $sStyleHidden_listvta3 = '';
   if (isset($this->nmgp_cmp_hidden['listvta3']) && $this->nmgp_cmp_hidden['listvta3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['listvta3']);
       $sStyleHidden_listvta3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_listvta3 = 'display: none;';
   $sStyleReadInp_listvta3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['listvta3']) && $this->nmgp_cmp_readonly['listvta3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['listvta3']);
       $sStyleReadLab_listvta3 = '';
       $sStyleReadInp_listvta3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['listvta3']) && $this->nmgp_cmp_hidden['listvta3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="listvta3" value="<?php echo $this->form_encode_input($listvta3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_listvta3_line" id="hidden_field_data_listvta3" style="<?php echo $sStyleHidden_listvta3; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_listvta3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_listvta3_label" style=""><span id="id_label_listvta3"><?php echo $this->nm_new_label['listvta3']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta3'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta3'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta3'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['gs_form_portafolio']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_portafolio_empty.htm' : $this->Ini->link_form_lista_precios_venta_3_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_listvta3']) && 'nmsc_iframe_liga_form_lista_precios_venta_3' != $this->Ini->sc_lig_target['C_@scinf_listvta3'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_listvta3'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_3_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_listvta3'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_3"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_3"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_listvta3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_listvta3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_listvta3_dumb = ('' == $sStyleHidden_listvta3) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_listvta3_dumb" style="<?php echo $sStyleHidden_listvta3_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_5"></a>
<div id="div_hidden_bloco_5" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['listvta4']))
    {
        $this->nm_new_label['listvta4'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $listvta4 = $this->listvta4;
   $sStyleHidden_listvta4 = '';
   if (isset($this->nmgp_cmp_hidden['listvta4']) && $this->nmgp_cmp_hidden['listvta4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['listvta4']);
       $sStyleHidden_listvta4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_listvta4 = 'display: none;';
   $sStyleReadInp_listvta4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['listvta4']) && $this->nmgp_cmp_readonly['listvta4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['listvta4']);
       $sStyleReadLab_listvta4 = '';
       $sStyleReadInp_listvta4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['listvta4']) && $this->nmgp_cmp_hidden['listvta4'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="listvta4" value="<?php echo $this->form_encode_input($listvta4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_listvta4_line" id="hidden_field_data_listvta4" style="<?php echo $sStyleHidden_listvta4; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_listvta4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_listvta4_label" style=""><span id="id_label_listvta4"><?php echo $this->nm_new_label['listvta4']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta4'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta4'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta4'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['gs_form_portafolio']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_portafolio_empty.htm' : $this->Ini->link_form_lista_precios_venta_4_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_listvta4']) && 'nmsc_iframe_liga_form_lista_precios_venta_4' != $this->Ini->sc_lig_target['C_@scinf_listvta4'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_listvta4'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_4_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_listvta4'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_4"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_4"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_listvta4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_listvta4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_listvta4_dumb = ('' == $sStyleHidden_listvta4) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_listvta4_dumb" style="<?php echo $sStyleHidden_listvta4_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_6"></a>
<div id="div_hidden_bloco_6" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['listvta5']))
    {
        $this->nm_new_label['listvta5'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $listvta5 = $this->listvta5;
   $sStyleHidden_listvta5 = '';
   if (isset($this->nmgp_cmp_hidden['listvta5']) && $this->nmgp_cmp_hidden['listvta5'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['listvta5']);
       $sStyleHidden_listvta5 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_listvta5 = 'display: none;';
   $sStyleReadInp_listvta5 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['listvta5']) && $this->nmgp_cmp_readonly['listvta5'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['listvta5']);
       $sStyleReadLab_listvta5 = '';
       $sStyleReadInp_listvta5 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['listvta5']) && $this->nmgp_cmp_hidden['listvta5'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="listvta5" value="<?php echo $this->form_encode_input($listvta5) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_listvta5_line" id="hidden_field_data_listvta5" style="<?php echo $sStyleHidden_listvta5; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_listvta5_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_listvta5_label" style=""><span id="id_label_listvta5"><?php echo $this->nm_new_label['listvta5']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta5'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta5'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_listvta5'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['gs_form_portafolio']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'gs_form_portafolio_empty.htm' : $this->Ini->link_form_lista_precios_venta_5_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_listvta5']) && 'nmsc_iframe_liga_form_lista_precios_venta_5' != $this->Ini->sc_lig_target['C_@scinf_listvta5'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_listvta5'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['gs_form_portafolio']['form_lista_precios_venta_5_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_listvta5'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_5"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_5"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_listvta5_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_listvta5_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






</TABLE></div><!-- bloco_f -->
   </div>
