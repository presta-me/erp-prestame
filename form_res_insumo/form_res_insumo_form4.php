<div id="form_res_insumo_form4" style='<?php echo ($this->tabCssClass["form_res_insumo_form4"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['video']))
           {
               $this->nmgp_cmp_readonly['video'] = 'on';
           }
?>
<script type="text/javascript">
function sc_control_tabs_7(iTabIndex)
{
  sc_change_tabs(iTabIndex == 7, 'hidden_bloco_7', 'id_tabs_7_7');
  if (iTabIndex == 7) {
    displayChange_block("7", "on");
  }
  sc_change_tabs(iTabIndex == 8, 'hidden_bloco_8', 'id_tabs_7_8');
  if (iTabIndex == 8) {
    displayChange_block("8", "on");
  }
  sc_change_tabs(iTabIndex == 9, 'hidden_bloco_9', 'id_tabs_7_9');
  if (iTabIndex == 9) {
    displayChange_block("9", "on");
  }
  sc_change_tabs(iTabIndex == 10, 'hidden_bloco_10', 'id_tabs_7_10');
  if (iTabIndex == 10) {
    displayChange_block("10", "on");
  }
  sc_change_tabs(iTabIndex == 11, 'hidden_bloco_11', 'id_tabs_7_11');
  if (iTabIndex == 11) {
    displayChange_block("11", "on");
  }
}
</script>
<ul class="scTabLine">
<li id="id_tabs_7_7" class="scTabActive"><a href="javascript: sc_control_tabs_7(7)">LISTA 1</a></li>
<li id="id_tabs_7_8" class="scTabInactive"><a href="javascript: sc_control_tabs_7(8)">LISTA 2</a></li>
<li id="id_tabs_7_9" class="scTabInactive"><a href="javascript: sc_control_tabs_7(9)">LISTA 3</a></li>
<li id="id_tabs_7_10" class="scTabInactive"><a href="javascript: sc_control_tabs_7(10)">LISTA 4</a></li>
<li id="id_tabs_7_11" class="scTabInactive"><a href="javascript: sc_control_tabs_7(11)">LISTA 5</a></li>
</ul>
<div style='clear:both'></div>
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" cellpadding="0" cellspacing="0" border="0" width="100%" style="height: 100%">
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_res_insumo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init'] ]['form_lista_precios_venta']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumo_empty.htm' : $this->Ini->link_form_lista_precios_venta_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=400';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta']) && 'nmsc_iframe_liga_form_lista_precios_venta' != $this->Ini->sc_lig_target['C_@scinf_lista_venta'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="400" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
   <a name="bloco_8"></a>
<div id="div_hidden_bloco_8" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_res_insumo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init'] ]['form_lista_precios_venta_2']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumo_empty.htm' : $this->Ini->link_form_lista_precios_venta_2_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_2']) && 'nmsc_iframe_liga_form_lista_precios_venta_2' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_2'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_2_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_2"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_2"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
   <a name="bloco_9"></a>
<div id="div_hidden_bloco_9" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_res_insumo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init'] ]['form_lista_precios_venta_3']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumo_empty.htm' : $this->Ini->link_form_lista_precios_venta_3_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_3']) && 'nmsc_iframe_liga_form_lista_precios_venta_3' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_3'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_3_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_3"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_3"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   <a name="bloco_10"></a>
<div id="div_hidden_bloco_10" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_res_insumo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init'] ]['form_lista_precios_venta_4']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumo_empty.htm' : $this->Ini->link_form_lista_precios_venta_4_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_4']) && 'nmsc_iframe_liga_form_lista_precios_venta_4' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_4'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_4_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_4"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_4"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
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
   <a name="bloco_11"></a>
<div id="div_hidden_bloco_11" style="display: none; width: 1px; height: 0px; overflow: scroll"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_qtd_reg'] = '';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_liga_tp_pag'] = 'total';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['embutida_parms'] = "id_idarticulo*scin" . $this->nmgp_dados_form['idarticulo'] . "*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['foreign_key']['id_articulo'] = $this->nmgp_dados_form['idarticulo'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_filter'] = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_detal']  = "id_articulo = " . $this->nmgp_dados_form['idarticulo'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_res_insumo']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init'] ]['form_lista_precios_venta_5']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_res_insumo_empty.htm' : $this->Ini->link_form_lista_precios_venta_5_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_lista_venta_5']) && 'nmsc_iframe_liga_form_lista_precios_venta_5' != $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_lista_venta_5'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_res_insumo']['form_lista_precios_venta_5_script_case_init']);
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
<iframe border="0" id="nmsc_iframe_liga_form_lista_precios_venta_5"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_lista_precios_venta_5"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_venta_5_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_venta_5_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






</TABLE></div><!-- bloco_f -->
   </div>
