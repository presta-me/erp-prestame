<div id="analisis_accidentes_mob_form3" style='<?php echo ($this->tabCssClass["analisis_accidentes_mob_form3"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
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
<TABLE align="center" id="hidden_bloco_7" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_accidente']))
           {
               $this->nmgp_cmp_readonly['id_accidente'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_incapacidad']))
   {
       $this->nm_new_label['tipo_incapacidad'] = "Tipo Incapacidad";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_incapacidad = $this->tipo_incapacidad;
   $sStyleHidden_tipo_incapacidad = '';
   if (isset($this->nmgp_cmp_hidden['tipo_incapacidad']) && $this->nmgp_cmp_hidden['tipo_incapacidad'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_incapacidad']);
       $sStyleHidden_tipo_incapacidad = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_incapacidad = 'display: none;';
   $sStyleReadInp_tipo_incapacidad = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_incapacidad']) && $this->nmgp_cmp_readonly['tipo_incapacidad'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_incapacidad']);
       $sStyleReadLab_tipo_incapacidad = '';
       $sStyleReadInp_tipo_incapacidad = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_incapacidad']) && $this->nmgp_cmp_hidden['tipo_incapacidad'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_incapacidad" value="<?php echo $this->form_encode_input($this->tipo_incapacidad) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_incapacidad_line" id="hidden_field_data_tipo_incapacidad" style="<?php echo $sStyleHidden_tipo_incapacidad; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_incapacidad_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_incapacidad_label"><span id="id_label_tipo_incapacidad"><?php echo $this->nm_new_label['tipo_incapacidad']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_incapacidad"]) &&  $this->nmgp_cmp_readonly["tipo_incapacidad"] == "on") { 

$tipo_incapacidad_look = "";
 if ($this->tipo_incapacidad == "1") { $tipo_incapacidad_look .= "Enfermedad Común" ;} 
 if ($this->tipo_incapacidad == "2") { $tipo_incapacidad_look .= "Enfermedad Laboral" ;} 
 if (empty($tipo_incapacidad_look)) { $tipo_incapacidad_look = $this->tipo_incapacidad; }
?>
<input type="hidden" name="tipo_incapacidad" value="<?php echo $this->form_encode_input($tipo_incapacidad) . "\">" . $tipo_incapacidad_look . ""; ?>
<?php } else { ?>
<?php

$tipo_incapacidad_look = "";
 if ($this->tipo_incapacidad == "1") { $tipo_incapacidad_look .= "Enfermedad Común" ;} 
 if ($this->tipo_incapacidad == "2") { $tipo_incapacidad_look .= "Enfermedad Laboral" ;} 
 if (empty($tipo_incapacidad_look)) { $tipo_incapacidad_look = $this->tipo_incapacidad; }
?>
<span id="id_read_on_tipo_incapacidad" class="css_tipo_incapacidad_line"  style="<?php echo $sStyleReadLab_tipo_incapacidad; ?>"><?php echo $this->form_encode_input($tipo_incapacidad_look); ?></span><span id="id_read_off_tipo_incapacidad" style="<?php echo $sStyleReadInp_tipo_incapacidad; ?>">
 <span id="idAjaxSelect_tipo_incapacidad"><select class="sc-js-input scFormObjectOdd css_tipo_incapacidad_obj" style="" id="id_sc_field_tipo_incapacidad" name="tipo_incapacidad" size="1" alt="{type: 'select', enterTab: false}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_tipo_incapacidad'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_incapacidad == "1") { echo " selected" ;} ?>>Enfermedad Común</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_tipo_incapacidad'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_incapacidad == "2") { echo " selected" ;} ?>>Enfermedad Laboral</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lookup_tipo_incapacidad'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_incapacidad_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_incapacidad_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_incapacidad_dumb = ('' == $sStyleHidden_tipo_incapacidad) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_incapacidad_dumb" style="<?php echo $sStyleHidden_tipo_incapacidad_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_ini_incap']))
    {
        $this->nm_new_label['fecha_ini_incap'] = "Fecha de Inicio";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_ini_incap = $this->fecha_ini_incap;
   $sStyleHidden_fecha_ini_incap = '';
   if (isset($this->nmgp_cmp_hidden['fecha_ini_incap']) && $this->nmgp_cmp_hidden['fecha_ini_incap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_ini_incap']);
       $sStyleHidden_fecha_ini_incap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_ini_incap = 'display: none;';
   $sStyleReadInp_fecha_ini_incap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_ini_incap']) && $this->nmgp_cmp_readonly['fecha_ini_incap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_ini_incap']);
       $sStyleReadLab_fecha_ini_incap = '';
       $sStyleReadInp_fecha_ini_incap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_ini_incap']) && $this->nmgp_cmp_hidden['fecha_ini_incap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ini_incap" value="<?php echo $this->form_encode_input($fecha_ini_incap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_ini_incap_line" id="hidden_field_data_fecha_ini_incap" style="<?php echo $sStyleHidden_fecha_ini_incap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_ini_incap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_ini_incap_label"><span id="id_label_fecha_ini_incap"><?php echo $this->nm_new_label['fecha_ini_incap']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ini_incap"]) &&  $this->nmgp_cmp_readonly["fecha_ini_incap"] == "on") { 

 ?>
<input type="hidden" name="fecha_ini_incap" value="<?php echo $this->form_encode_input($fecha_ini_incap) . "\">" . $fecha_ini_incap . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ini_incap" class="sc-ui-readonly-fecha_ini_incap css_fecha_ini_incap_line" style="<?php echo $sStyleReadLab_fecha_ini_incap; ?>"><?php echo $this->form_encode_input($fecha_ini_incap); ?></span><span id="id_read_off_fecha_ini_incap" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ini_incap; ?>">
 <input class="sc-js-input scFormObjectOdd css_fecha_ini_incap_obj" style="" id="id_sc_field_fecha_ini_incap" type=text name="fecha_ini_incap" value="<?php echo $this->form_encode_input($fecha_ini_incap) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ini_incap']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ini_incap']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_ini_incap']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ini_incap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ini_incap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_fin_incap']))
    {
        $this->nm_new_label['fecha_fin_incap'] = "Fecha Final";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_fin_incap = $this->fecha_fin_incap;
   $sStyleHidden_fecha_fin_incap = '';
   if (isset($this->nmgp_cmp_hidden['fecha_fin_incap']) && $this->nmgp_cmp_hidden['fecha_fin_incap'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_fin_incap']);
       $sStyleHidden_fecha_fin_incap = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_fin_incap = 'display: none;';
   $sStyleReadInp_fecha_fin_incap = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_fin_incap']) && $this->nmgp_cmp_readonly['fecha_fin_incap'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_fin_incap']);
       $sStyleReadLab_fecha_fin_incap = '';
       $sStyleReadInp_fecha_fin_incap = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_fin_incap']) && $this->nmgp_cmp_hidden['fecha_fin_incap'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_fin_incap" value="<?php echo $this->form_encode_input($fecha_fin_incap) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_fin_incap_line" id="hidden_field_data_fecha_fin_incap" style="<?php echo $sStyleHidden_fecha_fin_incap; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_fin_incap_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_fin_incap_label"><span id="id_label_fecha_fin_incap"><?php echo $this->nm_new_label['fecha_fin_incap']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_fin_incap"]) &&  $this->nmgp_cmp_readonly["fecha_fin_incap"] == "on") { 

 ?>
<input type="hidden" name="fecha_fin_incap" value="<?php echo $this->form_encode_input($fecha_fin_incap) . "\">" . $fecha_fin_incap . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_fin_incap" class="sc-ui-readonly-fecha_fin_incap css_fecha_fin_incap_line" style="<?php echo $sStyleReadLab_fecha_fin_incap; ?>"><?php echo $this->form_encode_input($fecha_fin_incap); ?></span><span id="id_read_off_fecha_fin_incap" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_fin_incap; ?>">
 <input class="sc-js-input scFormObjectOdd css_fecha_fin_incap_obj" style="" id="id_sc_field_fecha_fin_incap" type=text name="fecha_fin_incap" value="<?php echo $this->form_encode_input($fecha_fin_incap) ?>"
 size=10 alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_fin_incap']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_fin_incap']['date_format']; ?>', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ><?php
$tmp_form_data = $this->field_config['fecha_fin_incap']['date_format'];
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_fin_incap_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_fin_incap_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_fecha_fin_incap_dumb = ('' == $sStyleHidden_fecha_fin_incap) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_fecha_fin_incap_dumb" style="<?php echo $sStyleHidden_fecha_fin_incap_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_9"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_9"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_9" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_cie']))
    {
        $this->nm_new_label['cod_cie'] = "Enfermedad Común (CIE)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_cie = $this->cod_cie;
   $sStyleHidden_cod_cie = '';
   if (isset($this->nmgp_cmp_hidden['cod_cie']) && $this->nmgp_cmp_hidden['cod_cie'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_cie']);
       $sStyleHidden_cod_cie = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_cie = 'display: none;';
   $sStyleReadInp_cod_cie = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_cie']) && $this->nmgp_cmp_readonly['cod_cie'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_cie']);
       $sStyleReadLab_cod_cie = '';
       $sStyleReadInp_cod_cie = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_cie']) && $this->nmgp_cmp_hidden['cod_cie'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_cie" value="<?php echo $this->form_encode_input($cod_cie) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_cie_line" id="hidden_field_data_cod_cie" style="<?php echo $sStyleHidden_cod_cie; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_cie_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_cie_label"><span id="id_label_cod_cie"><?php echo $this->nm_new_label['cod_cie']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_cie"]) &&  $this->nmgp_cmp_readonly["cod_cie"] == "on") { 

 ?>
<input type="hidden" name="cod_cie" value="<?php echo $this->form_encode_input($cod_cie) . "\">" . $cod_cie . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_cie" class="sc-ui-readonly-cod_cie css_cod_cie_line" style="<?php echo $sStyleReadLab_cod_cie; ?>"><?php echo $this->form_encode_input($this->cod_cie); ?></span><span id="id_read_off_cod_cie" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_cie; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_cie_obj" style="" id="id_sc_field_cod_cie" type=text name="cod_cie" value="<?php echo $this->form_encode_input($cod_cie) ?>"
 size=10 maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php
   $Sc_iframe_master = ($this->Embutida_call) ? 'nmgp_iframe_ret*scinnmsc_iframe_liga_analisis_accidentes_mob*scout' : '';
   if (isset($this->Ini->sc_lig_md5["grid_cie10"]) && $this->Ini->sc_lig_md5["grid_cie10"] == "S") {
       $Parms_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,cod_cie,cod4*scoutnm_evt_ret_busca*scinsc_analisis_accidentes_cod_cie_onchange(this)*scout" . $Sc_iframe_master;
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@analisis_accidentes_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nmgp_url_saida*scin*scoutnmgp_parms_ret*scinF1,cod_cie,cod4*scoutnm_evt_ret_busca*scinsc_analisis_accidentes_cod_cie_onchange(this)*scout" . $Sc_iframe_master;
   }
?>

<?php echo nmButtonOutput($this->arr_buttons, "bform_captura", "nm_submit_cap('" . $this->Ini->link_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_grid_cie10_cons_psq. "', '" . $Md5_Lig . "')", "cap_cod_cie", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>

<?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_cie_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_cie_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['desccie']))
    {
        $this->nm_new_label['desccie'] = "Descripción";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $desccie = $this->desccie;
   $sStyleHidden_desccie = '';
   if (isset($this->nmgp_cmp_hidden['desccie']) && $this->nmgp_cmp_hidden['desccie'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['desccie']);
       $sStyleHidden_desccie = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_desccie = 'display: none;';
   $sStyleReadInp_desccie = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['desccie']) && $this->nmgp_cmp_readonly['desccie'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['desccie']);
       $sStyleReadLab_desccie = '';
       $sStyleReadInp_desccie = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['desccie']) && $this->nmgp_cmp_hidden['desccie'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="desccie" value="<?php echo $this->form_encode_input($desccie) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_desccie_line" id="hidden_field_data_desccie" style="<?php echo $sStyleHidden_desccie; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_desccie_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_desccie_label"><span id="id_label_desccie"><?php echo $this->nm_new_label['desccie']; ?></span></span><br>
<?php
$desccie_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($desccie));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["desccie"]) &&  $this->nmgp_cmp_readonly["desccie"] == "on") { 

 ?>
<input type="hidden" name="desccie" value="<?php echo $this->form_encode_input($desccie) . "\">" . $desccie_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_desccie" class="sc-ui-readonly-desccie css_desccie_line" style="<?php echo $sStyleReadLab_desccie; ?>"><?php echo $this->form_encode_input($desccie_val); ?></span><span id="id_read_off_desccie" style="white-space: nowrap;<?php echo $sStyleReadInp_desccie; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_desccie_obj" style="white-space: pre-wrap;" name="desccie" id="id_sc_field_desccie" rows="2" cols="10"
 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $desccie; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_desccie_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_desccie_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_furat']))
    {
        $this->nm_new_label['cod_furat'] = "Enfemedad Laboral (FURAT)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_furat = $this->cod_furat;
   $sStyleHidden_cod_furat = '';
   if (isset($this->nmgp_cmp_hidden['cod_furat']) && $this->nmgp_cmp_hidden['cod_furat'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_furat']);
       $sStyleHidden_cod_furat = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_furat = 'display: none;';
   $sStyleReadInp_cod_furat = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_furat']) && $this->nmgp_cmp_readonly['cod_furat'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_furat']);
       $sStyleReadLab_cod_furat = '';
       $sStyleReadInp_cod_furat = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_furat']) && $this->nmgp_cmp_hidden['cod_furat'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_furat" value="<?php echo $this->form_encode_input($cod_furat) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_furat_line" id="hidden_field_data_cod_furat" style="<?php echo $sStyleHidden_cod_furat; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_furat_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_furat_label"><span id="id_label_cod_furat"><?php echo $this->nm_new_label['cod_furat']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cod_furat"]) &&  $this->nmgp_cmp_readonly["cod_furat"] == "on") { 

 ?>
<input type="hidden" name="cod_furat" value="<?php echo $this->form_encode_input($cod_furat) . "\">" . $cod_furat . ""; ?>
<?php } else { ?>
<span id="id_read_on_cod_furat" class="sc-ui-readonly-cod_furat css_cod_furat_line" style="<?php echo $sStyleReadLab_cod_furat; ?>"><?php echo $this->form_encode_input($this->cod_furat); ?></span><span id="id_read_off_cod_furat" style="white-space: nowrap;<?php echo $sStyleReadInp_cod_furat; ?>">
 <input class="sc-js-input scFormObjectOdd css_cod_furat_obj" style="" id="id_sc_field_cod_furat" type=text name="cod_furat" value="<?php echo $this->form_encode_input($cod_furat) ?>"
 size=10 maxlength=10 alt="{datatype: 'text', maxLength: 10, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_furat_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_furat_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_cod_furat_dumb = ('' == $sStyleHidden_cod_furat) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_furat_dumb" style="<?php echo $sStyleHidden_cod_furat_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_10"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_10"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_10" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf10\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Costos Asociados<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dias_perdidos']))
    {
        $this->nm_new_label['dias_perdidos'] = "Dias Perdidos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dias_perdidos = $this->dias_perdidos;
   $sStyleHidden_dias_perdidos = '';
   if (isset($this->nmgp_cmp_hidden['dias_perdidos']) && $this->nmgp_cmp_hidden['dias_perdidos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dias_perdidos']);
       $sStyleHidden_dias_perdidos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dias_perdidos = 'display: none;';
   $sStyleReadInp_dias_perdidos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dias_perdidos']) && $this->nmgp_cmp_readonly['dias_perdidos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dias_perdidos']);
       $sStyleReadLab_dias_perdidos = '';
       $sStyleReadInp_dias_perdidos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dias_perdidos']) && $this->nmgp_cmp_hidden['dias_perdidos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dias_perdidos" value="<?php echo $this->form_encode_input($dias_perdidos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dias_perdidos_line" id="hidden_field_data_dias_perdidos" style="<?php echo $sStyleHidden_dias_perdidos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dias_perdidos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dias_perdidos_label"><span id="id_label_dias_perdidos"><?php echo $this->nm_new_label['dias_perdidos']; ?></span></span><br><input type="hidden" name="dias_perdidos" value="<?php echo $this->form_encode_input($dias_perdidos); ?>"><span id="id_ajax_label_dias_perdidos"><?php echo nl2br($dias_perdidos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dias_perdidos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dias_perdidos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['costo_productivo']))
    {
        $this->nm_new_label['costo_productivo'] = "Costo Productivo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $costo_productivo = $this->costo_productivo;
   $sStyleHidden_costo_productivo = '';
   if (isset($this->nmgp_cmp_hidden['costo_productivo']) && $this->nmgp_cmp_hidden['costo_productivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['costo_productivo']);
       $sStyleHidden_costo_productivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_costo_productivo = 'display: none;';
   $sStyleReadInp_costo_productivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['costo_productivo']) && $this->nmgp_cmp_readonly['costo_productivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['costo_productivo']);
       $sStyleReadLab_costo_productivo = '';
       $sStyleReadInp_costo_productivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['costo_productivo']) && $this->nmgp_cmp_hidden['costo_productivo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="costo_productivo" value="<?php echo $this->form_encode_input($costo_productivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_costo_productivo_line" id="hidden_field_data_costo_productivo" style="<?php echo $sStyleHidden_costo_productivo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_costo_productivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_costo_productivo_label"><span id="id_label_costo_productivo"><?php echo $this->nm_new_label['costo_productivo']; ?></span></span><br><input type="hidden" name="costo_productivo" value="<?php echo $this->form_encode_input($costo_productivo); ?>"><span id="id_ajax_label_costo_productivo"><?php echo nl2br($costo_productivo); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_costo_productivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_costo_productivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['costo_gastos']))
    {
        $this->nm_new_label['costo_gastos'] = "Costo Gastos";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $costo_gastos = $this->costo_gastos;
   $sStyleHidden_costo_gastos = '';
   if (isset($this->nmgp_cmp_hidden['costo_gastos']) && $this->nmgp_cmp_hidden['costo_gastos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['costo_gastos']);
       $sStyleHidden_costo_gastos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_costo_gastos = 'display: none;';
   $sStyleReadInp_costo_gastos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['costo_gastos']) && $this->nmgp_cmp_readonly['costo_gastos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['costo_gastos']);
       $sStyleReadLab_costo_gastos = '';
       $sStyleReadInp_costo_gastos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['costo_gastos']) && $this->nmgp_cmp_hidden['costo_gastos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="costo_gastos" value="<?php echo $this->form_encode_input($costo_gastos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_costo_gastos_line" id="hidden_field_data_costo_gastos" style="<?php echo $sStyleHidden_costo_gastos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_costo_gastos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_costo_gastos_label"><span id="id_label_costo_gastos"><?php echo $this->nm_new_label['costo_gastos']; ?></span></span><br><input type="hidden" name="costo_gastos" value="<?php echo $this->form_encode_input($costo_gastos); ?>"><span id="id_ajax_label_costo_gastos"><?php echo nl2br($costo_gastos); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_costo_gastos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_costo_gastos_text"></span></td></tr></table></td></tr></table> </TD>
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
<tr><td>
<?php
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio_off", "nm_move ('inicio');", "nm_move ('inicio');", "sc_b_ini_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna_off", "nm_move ('retorna');", "nm_move ('retorna');", "sc_b_ret_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-29", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['summary'] == "on")
{
?> 
     <span nowrap id="sc_b_summary_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-30", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca_off", "nm_move ('avanca');", "nm_move ('avanca');", "sc_b_avc_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-31", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-32", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal_off", "nm_move ('final');", "nm_move ('final');", "sc_b_fim_off_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-33", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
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

</form> 
<script> 
<?php
 $NM_pag_atual = "analisis_accidentes_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "analisis_accidentes_mob_form" . $this->nmgp_ancora;
 }
?>
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.width='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.height='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.display='';
  document.getElementById('<?php echo $NM_pag_atual; ?>').style.overflow='visible';
</script> 
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6,7,8,9,10);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("analisis_accidentes_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("analisis_accidentes_mob");
 parent.scAjaxDetailHeight("analisis_accidentes_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("analisis_accidentes_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("analisis_accidentes_mob", <?php echo $sTamanhoIframe; ?>);
 }
</script>
<?php
    }
}
?>
<?php
if (isset($this->NM_ajax_info['displayMsg']) && $this->NM_ajax_info['displayMsg'])
{
?>
<script type="text/javascript">
_scAjaxShowMessage(scMsgDefTitle, "<?php echo $this->NM_ajax_info['displayMsgTxt']; ?>", false, sc_ajaxMsgTime, false, "Ok", 0, 0, 0, 0, "", "", "", false, true);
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
<script>
bLigEditLookupCall = <?php if ($this->lig_edit_lookup_call) { ?>true<?php } else { ?>false<?php } ?>;
function scLigEditLookupCall()
{
<?php
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes_mob']['sc_modal'])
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
</body> 
</html> 
