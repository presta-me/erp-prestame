<div id="form_creditos_terceros_mob_form1" style='<?php echo ($this->tabCssClass["form_creditos_terceros_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['tipo_interes']))
   {
       $this->nmgp_cmp_hidden['tipo_interes'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['proyec']))
   {
       $this->nmgp_cmp_hidden['proyec'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['capital_actual']))
   {
       $this->nmgp_cmp_hidden['capital_actual'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Proyeccion<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proy']))
    {
        $this->nm_new_label['proy'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proy = $this->proy;
   $sStyleHidden_proy = '';
   if (isset($this->nmgp_cmp_hidden['proy']) && $this->nmgp_cmp_hidden['proy'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proy']);
       $sStyleHidden_proy = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proy = 'display: none;';
   $sStyleReadInp_proy = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proy']) && $this->nmgp_cmp_readonly['proy'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proy']);
       $sStyleReadLab_proy = '';
       $sStyleReadInp_proy = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proy']) && $this->nmgp_cmp_hidden['proy'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proy" value="<?php echo $this->form_encode_input($proy) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proy_line" id="hidden_field_data_proy" style="<?php echo $sStyleHidden_proy; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_proy_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proy_label" style=""><span id="id_label_proy"><?php echo $this->nm_new_label['proy']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle']['embutida_form_full']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle']['embutida_form']       = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle']['embutida_pai']        = "form_creditos_terceros_mob";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle']['embutida_form_parms'] = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 if (isset($this->Ini->sc_lig_md5["grid_creditos_banco_detalle"]) && $this->Ini->sc_lig_md5["grid_creditos_banco_detalle"] == "S") {
     $Parms_Lig  = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
     $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_creditos_terceros_mob@SC_par@" . md5($Parms_Lig);
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
 } else {
     $Md5_Lig  = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 }
 $parms_lig_cons = "&nmgp_parms=" . $Md5_Lig;
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_creditos_terceros_mob_empty.htm' : $this->Ini->link_grid_creditos_banco_detalle_cons . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y' . $parms_lig_cons;
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init'] ]['grid_creditos_banco_detalle'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_proy']) && 'nmsc_iframe_liga_grid_creditos_banco_detalle' != $this->Ini->sc_lig_target['C_@scinf_proy'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_proy'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_proy'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_grid_creditos_banco_detalle"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_grid_creditos_banco_detalle"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proy_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proy_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_proy_dumb = ('' == $sStyleHidden_proy) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_proy_dumb" style="<?php echo $sStyleHidden_proy_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Proyeccion<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proy1']))
    {
        $this->nm_new_label['proy1'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proy1 = $this->proy1;
   $sStyleHidden_proy1 = '';
   if (isset($this->nmgp_cmp_hidden['proy1']) && $this->nmgp_cmp_hidden['proy1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proy1']);
       $sStyleHidden_proy1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proy1 = 'display: none;';
   $sStyleReadInp_proy1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proy1']) && $this->nmgp_cmp_readonly['proy1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proy1']);
       $sStyleReadLab_proy1 = '';
       $sStyleReadInp_proy1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proy1']) && $this->nmgp_cmp_hidden['proy1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proy1" value="<?php echo $this->form_encode_input($proy1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proy1_line" id="hidden_field_data_proy1" style="<?php echo $sStyleHidden_proy1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_proy1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proy1_label" style=""><span id="id_label_proy1"><?php echo $this->nm_new_label['proy1']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy1'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy1'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_proy1'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2']['embutida_form_full']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2']['embutida_form']       = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2']['embutida_pai']        = "form_creditos_terceros_mob";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2']['embutida_form_parms'] = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 if (isset($this->Ini->sc_lig_md5["grid_creditos_banco_detalle2"]) && $this->Ini->sc_lig_md5["grid_creditos_banco_detalle2"] == "S") {
     $Parms_Lig  = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
     $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_creditos_terceros_mob@SC_par@" . md5($Parms_Lig);
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
 } else {
     $Md5_Lig  = "idma*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 }
 $parms_lig_cons = "&nmgp_parms=" . $Md5_Lig;
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_creditos_terceros_mob_empty.htm' : $this->Ini->link_grid_creditos_banco_detalle2_cons . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y' . $parms_lig_cons;
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init'] ]['grid_creditos_banco_detalle2'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_proy1']) && 'nmsc_iframe_liga_grid_creditos_banco_detalle2' != $this->Ini->sc_lig_target['C_@scinf_proy1'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_proy1'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_creditos_terceros_mob']['grid_creditos_banco_detalle2_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_proy1'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_grid_creditos_banco_detalle2"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_grid_creditos_banco_detalle2"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proy1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proy1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
