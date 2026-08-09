<div id="form_hotel_checkin_mob_form5" style='<?php echo ($this->tabCssClass["form_hotel_checkin_mob_form5"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_11"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_11" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['serial']))
           {
               $this->nmgp_cmp_readonly['serial'] = 'on';
           }
?>
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf11\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CONSUMOS DESDE RESTAURANTE DETALLADOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['total_restaurante']))
    {
        $this->nm_new_label['total_restaurante'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $total_restaurante = $this->total_restaurante;
   $sStyleHidden_total_restaurante = '';
   if (isset($this->nmgp_cmp_hidden['total_restaurante']) && $this->nmgp_cmp_hidden['total_restaurante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['total_restaurante']);
       $sStyleHidden_total_restaurante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_total_restaurante = 'display: none;';
   $sStyleReadInp_total_restaurante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['total_restaurante']) && $this->nmgp_cmp_readonly['total_restaurante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['total_restaurante']);
       $sStyleReadLab_total_restaurante = '';
       $sStyleReadInp_total_restaurante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['total_restaurante']) && $this->nmgp_cmp_hidden['total_restaurante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="total_restaurante" value="<?php echo $this->form_encode_input($total_restaurante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_total_restaurante_line" id="hidden_field_data_total_restaurante" style="<?php echo $sStyleHidden_total_restaurante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_total_restaurante_line" style="vertical-align: top;padding: 0px"><span id="id_ajax_label_total_restaurante"><?php echo $total_restaurante?></span>
<input type="hidden" name="total_restaurante" value="<?php echo $this->form_encode_input($total_restaurante); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_total_restaurante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_total_restaurante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['restaurante_id']))
    {
        $this->nm_new_label['restaurante_id'] = "restaurante_id";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $restaurante_id = $this->restaurante_id;
   $sStyleHidden_restaurante_id = '';
   if (isset($this->nmgp_cmp_hidden['restaurante_id']) && $this->nmgp_cmp_hidden['restaurante_id'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['restaurante_id']);
       $sStyleHidden_restaurante_id = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_restaurante_id = 'display: none;';
   $sStyleReadInp_restaurante_id = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['restaurante_id']) && $this->nmgp_cmp_readonly['restaurante_id'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['restaurante_id']);
       $sStyleReadLab_restaurante_id = '';
       $sStyleReadInp_restaurante_id = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['restaurante_id']) && $this->nmgp_cmp_hidden['restaurante_id'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="restaurante_id" value="<?php echo $this->form_encode_input($restaurante_id) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_restaurante_id_line" id="hidden_field_data_restaurante_id" style="<?php echo $sStyleHidden_restaurante_id; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_restaurante_id_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_restaurante_id'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_restaurante_id'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_restaurante_id'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante']['embutida_form_full']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante']['embutida_form']       = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante']['embutida_pai']        = "form_hotel_checkin_mob";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante']['embutida_form_parms'] = "maestro_chk*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 if (isset($this->Ini->sc_lig_md5["grid_hotel_chekin_restaurante"]) && $this->Ini->sc_lig_md5["grid_hotel_chekin_restaurante"] == "S") {
     $Parms_Lig  = "maestro_chk*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
     $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_hotel_checkin_mob@SC_par@" . md5($Parms_Lig);
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
 } else {
     $Md5_Lig  = "maestro_chk*scin" . $this->nmgp_dados_form['id'] . "*scoutNMSC_inicial*scininicio*scoutNMSC_paginacao*scinFULL*scoutNMSC_cab*scinN*scout";
 }
 $parms_lig_cons = "&nmgp_parms=" . $Md5_Lig;
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_hotel_checkin_mob_empty.htm' : $this->Ini->link_grid_hotel_chekin_restaurante_cons . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=500px' . $parms_lig_cons;
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init'] ]['grid_hotel_chekin_restaurante'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_restaurante_id']) && 'nmsc_iframe_liga_grid_hotel_chekin_restaurante' != $this->Ini->sc_lig_target['C_@scinf_restaurante_id'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_restaurante_id'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_hotel_checkin_mob']['grid_hotel_chekin_restaurante_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_restaurante_id'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_grid_hotel_chekin_restaurante"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="500px" width="100%" name="nmsc_iframe_liga_grid_hotel_chekin_restaurante"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_restaurante_id_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_restaurante_id_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
