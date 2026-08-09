<div id="analisis_accidentes_mob_form2" style='<?php echo ($this->tabCssClass["analisis_accidentes_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_accidente']))
   {
       $this->nmgp_cmp_hidden['id_accidente'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_trabajador']))
   {
       $this->nmgp_cmp_hidden['id_trabajador'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_accidente']))
           {
               $this->nmgp_cmp_readonly['id_accidente'] = 'on';
           }
?>
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Equipo Investigador<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['equipo']))
    {
        $this->nm_new_label['equipo'] = "equipo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $equipo = $this->equipo;
   $sStyleHidden_equipo = '';
   if (isset($this->nmgp_cmp_hidden['equipo']) && $this->nmgp_cmp_hidden['equipo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['equipo']);
       $sStyleHidden_equipo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_equipo = 'display: none;';
   $sStyleReadInp_equipo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['equipo']) && $this->nmgp_cmp_readonly['equipo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['equipo']);
       $sStyleReadLab_equipo = '';
       $sStyleReadInp_equipo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['equipo']) && $this->nmgp_cmp_hidden['equipo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="equipo" value="<?php echo $this->form_encode_input($equipo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_equipo_line" id="hidden_field_data_equipo" style="<?php echo $sStyleHidden_equipo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_equipo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_equipo_label"><span id="id_label_equipo"><?php echo $this->nm_new_label['equipo']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equipo'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equipo'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_equipo'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['foreign_key']['accidente'] = $this->nmgp_dados_form['id_accidente'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_filter'] = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_detal']  = "accidente = " . $this->nmgp_dados_form['id_accidente'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['analisis_accidentes_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'analisis_accidentes_mob_empty.htm' : $this->Ini->link_form_equipo_investigador_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init'] ]['form_equipo_investigador'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_equipo']) && 'nmsc_iframe_liga_form_equipo_investigador_mob' != $this->Ini->sc_lig_target['C_@scinf_equipo'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_equipo'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['form_equipo_investigador_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_equipo'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_equipo_investigador_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_equipo_investigador_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_equipo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_equipo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_equipo_dumb = ('' == $sStyleHidden_equipo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_equipo_dumb" style="<?php echo $sStyleHidden_equipo_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Lugar y Fecha de Investigación<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['depto_investigacion']))
   {
       $this->nm_new_label['depto_investigacion'] = "Departamento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $depto_investigacion = $this->depto_investigacion;
   $sStyleHidden_depto_investigacion = '';
   if (isset($this->nmgp_cmp_hidden['depto_investigacion']) && $this->nmgp_cmp_hidden['depto_investigacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['depto_investigacion']);
       $sStyleHidden_depto_investigacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_depto_investigacion = 'display: none;';
   $sStyleReadInp_depto_investigacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['depto_investigacion']) && $this->nmgp_cmp_readonly['depto_investigacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['depto_investigacion']);
       $sStyleReadLab_depto_investigacion = '';
       $sStyleReadInp_depto_investigacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['depto_investigacion']) && $this->nmgp_cmp_hidden['depto_investigacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="depto_investigacion" value="<?php echo $this->form_encode_input($this->depto_investigacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_depto_investigacion_line" id="hidden_field_data_depto_investigacion" style="<?php echo $sStyleHidden_depto_investigacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_depto_investigacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_depto_investigacion_label"><span id="id_label_depto_investigacion"><?php echo $this->nm_new_label['depto_investigacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["depto_investigacion"]) &&  $this->nmgp_cmp_readonly["depto_investigacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT iddepartamento, nombre  FROM departamento  ORDER BY nombre";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
   $x = 0; 
   $depto_investigacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->depto_investigacion_1))
          {
              foreach ($this->depto_investigacion_1 as $tmp_depto_investigacion)
              {
                  if (trim($tmp_depto_investigacion) === trim($cadaselect[1])) { $depto_investigacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->depto_investigacion) === trim($cadaselect[1])) { $depto_investigacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="depto_investigacion" value="<?php echo $this->form_encode_input($depto_investigacion) . "\">" . $depto_investigacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_depto_investigacion();
   $x = 0 ; 
   $depto_investigacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->depto_investigacion_1))
          {
              foreach ($this->depto_investigacion_1 as $tmp_depto_investigacion)
              {
                  if (trim($tmp_depto_investigacion) === trim($cadaselect[1])) { $depto_investigacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->depto_investigacion) === trim($cadaselect[1])) { $depto_investigacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($depto_investigacion_look))
          {
              $depto_investigacion_look = $this->depto_investigacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_depto_investigacion\" class=\"css_depto_investigacion_line\" style=\"" .  $sStyleReadLab_depto_investigacion . "\">" . $this->form_encode_input($depto_investigacion_look) . "</span><span id=\"id_read_off_depto_investigacion\" style=\"" . $sStyleReadInp_depto_investigacion . "\">";
   echo " <span id=\"idAjaxSelect_depto_investigacion\"><select class=\"sc-js-input scFormObjectOdd css_depto_investigacion_obj\" style=\"\" id=\"id_sc_field_depto_investigacion\" name=\"depto_investigacion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_depto_investigacion'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->depto_investigacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->depto_investigacion)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">$cadaselect[0] </option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_depto_investigacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_depto_investigacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['muni_investigacion']))
   {
       $this->nm_new_label['muni_investigacion'] = "Municipio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $muni_investigacion = $this->muni_investigacion;
   $sStyleHidden_muni_investigacion = '';
   if (isset($this->nmgp_cmp_hidden['muni_investigacion']) && $this->nmgp_cmp_hidden['muni_investigacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['muni_investigacion']);
       $sStyleHidden_muni_investigacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_muni_investigacion = 'display: none;';
   $sStyleReadInp_muni_investigacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['muni_investigacion']) && $this->nmgp_cmp_readonly['muni_investigacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['muni_investigacion']);
       $sStyleReadLab_muni_investigacion = '';
       $sStyleReadInp_muni_investigacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['muni_investigacion']) && $this->nmgp_cmp_hidden['muni_investigacion'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="muni_investigacion" value="<?php echo $this->form_encode_input($this->muni_investigacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_muni_investigacion_line" id="hidden_field_data_muni_investigacion" style="<?php echo $sStyleHidden_muni_investigacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_muni_investigacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_muni_investigacion_label"><span id="id_label_muni_investigacion"><?php echo $this->nm_new_label['muni_investigacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["muni_investigacion"]) &&  $this->nmgp_cmp_readonly["muni_investigacion"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array(); 
}
if ($this->depto_investigacion != "")
{ 
   $this->nm_clear_val("depto_investigacion");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT idmunicipios, nombremunicipio  FROM municipio  WHERE iddepartamento = $this->depto_investigacion ORDER BY nombremunicipio";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_muni_investigacion'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
} 
   $x = 0; 
   $muni_investigacion_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->muni_investigacion_1))
          {
              foreach ($this->muni_investigacion_1 as $tmp_muni_investigacion)
              {
                  if (trim($tmp_muni_investigacion) === trim($cadaselect[1])) { $muni_investigacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->muni_investigacion) === trim($cadaselect[1])) { $muni_investigacion_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="muni_investigacion" value="<?php echo $this->form_encode_input($muni_investigacion) . "\">" . $muni_investigacion_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_muni_investigacion();
   $x = 0 ; 
   $muni_investigacion_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->muni_investigacion_1))
          {
              foreach ($this->muni_investigacion_1 as $tmp_muni_investigacion)
              {
                  if (trim($tmp_muni_investigacion) === trim($cadaselect[1])) { $muni_investigacion_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->muni_investigacion) === trim($cadaselect[1])) { $muni_investigacion_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($muni_investigacion_look))
          {
              $muni_investigacion_look = $this->muni_investigacion;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_muni_investigacion\" class=\"css_muni_investigacion_line\" style=\"" .  $sStyleReadLab_muni_investigacion . "\">" . $this->form_encode_input($muni_investigacion_look) . "</span><span id=\"id_read_off_muni_investigacion\" style=\"" . $sStyleReadInp_muni_investigacion . "\">";
   echo " <span id=\"idAjaxSelect_muni_investigacion\"><select class=\"sc-js-input scFormObjectOdd css_muni_investigacion_obj\" style=\"\" id=\"id_sc_field_muni_investigacion\" name=\"muni_investigacion\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->muni_investigacion) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->muni_investigacion)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">$cadaselect[0] </option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_muni_investigacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_muni_investigacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_investigacion']))
    {
        $this->nm_new_label['fecha_investigacion'] = "Fecha";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_investigacion = $this->fecha_investigacion;
   $sStyleHidden_fecha_investigacion = '';
   if (isset($this->nmgp_cmp_hidden['fecha_investigacion']) && $this->nmgp_cmp_hidden['fecha_investigacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_investigacion']);
       $sStyleHidden_fecha_investigacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_investigacion = 'display: none;';
   $sStyleReadInp_fecha_investigacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_investigacion']) && $this->nmgp_cmp_readonly['fecha_investigacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_investigacion']);
       $sStyleReadLab_fecha_investigacion = '';
       $sStyleReadInp_fecha_investigacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_investigacion']) && $this->nmgp_cmp_hidden['fecha_investigacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_investigacion" value="<?php echo $this->form_encode_input($fecha_investigacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_investigacion_line" id="hidden_field_data_fecha_investigacion" style="<?php echo $sStyleHidden_fecha_investigacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_investigacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_investigacion_label"><span id="id_label_fecha_investigacion"><?php echo $this->nm_new_label['fecha_investigacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_investigacion"]) &&  $this->nmgp_cmp_readonly["fecha_investigacion"] == "on") { 

 ?>
<input type="hidden" name="fecha_investigacion" value="<?php echo $this->form_encode_input($fecha_investigacion) . "\">" . $fecha_investigacion . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_investigacion" class="sc-ui-readonly-fecha_investigacion css_fecha_investigacion_line" style="<?php echo $sStyleReadLab_fecha_investigacion; ?>"><?php echo $this->form_encode_input($fecha_investigacion); ?></span><span id="id_read_off_fecha_investigacion" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_investigacion; ?>">
 <input class="sc-js-input scFormObjectOdd css_fecha_investigacion_obj" style="" id="id_sc_field_fecha_investigacion" type=text name="fecha_investigacion" value="<?php echo $this->form_encode_input($fecha_investigacion) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_investigacion']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_investigacion']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_investigacion']['date_format'];
$tmp_form_data = str_replace('aaaa', 'yyyy', $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_othr_date_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_othr_date_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_othr_date_year'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_othr_date_hour'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_othr_date_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_othr_date_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
&nbsp;<?php echo $tmp_form_data; ?></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_investigacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_investigacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
