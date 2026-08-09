<div id="form_rh_solicitud_empleado_mob_form1" style='<?php echo ($this->tabCssClass["form_rh_solicitud_empleado_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>INSERTAR REGISTRO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['iden']))
    {
        $this->nm_new_label['iden'] = "Identificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iden = $this->iden;
   $sStyleHidden_iden = '';
   if (isset($this->nmgp_cmp_hidden['iden']) && $this->nmgp_cmp_hidden['iden'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iden']);
       $sStyleHidden_iden = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iden = 'display: none;';
   $sStyleReadInp_iden = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iden']) && $this->nmgp_cmp_readonly['iden'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iden']);
       $sStyleReadLab_iden = '';
       $sStyleReadInp_iden = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iden']) && $this->nmgp_cmp_hidden['iden'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="iden" value="<?php echo $this->form_encode_input($iden) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iden_line" id="hidden_field_data_iden" style="<?php echo $sStyleHidden_iden; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iden_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iden_label" style=""><span id="id_label_iden"><?php echo $this->nm_new_label['iden']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iden"]) &&  $this->nmgp_cmp_readonly["iden"] == "on") { 

 ?>
<input type="hidden" name="iden" value="<?php echo $this->form_encode_input($iden) . "\">" . $iden . ""; ?>
<?php } else { ?>
<span id="id_read_on_iden" class="sc-ui-readonly-iden css_iden_line" style="<?php echo $sStyleReadLab_iden; ?>"><?php echo $this->form_format_readonly("iden", $this->form_encode_input($this->iden)); ?></span><span id="id_read_off_iden" class="css_read_off_iden<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_iden; ?>">
 <input class="sc-js-input scFormObjectOdd css_iden_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_iden" type=text name="iden" value="<?php echo $this->form_encode_input($iden) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=20 alt="{datatype: 'text', maxLength: 20, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iden_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iden_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['nom']))
    {
        $this->nm_new_label['nom'] = "Nombre";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $nom = $this->nom;
   $sStyleHidden_nom = '';
   if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['nom']);
       $sStyleHidden_nom = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_nom = 'display: none;';
   $sStyleReadInp_nom = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['nom']) && $this->nmgp_cmp_readonly['nom'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['nom']);
       $sStyleReadLab_nom = '';
       $sStyleReadInp_nom = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['nom']) && $this->nmgp_cmp_hidden['nom'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_nom_line" id="hidden_field_data_nom" style="<?php echo $sStyleHidden_nom; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_nom_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_nom_label" style=""><span id="id_label_nom"><?php echo $this->nm_new_label['nom']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["nom"]) &&  $this->nmgp_cmp_readonly["nom"] == "on") { 

 ?>
<input type="hidden" name="nom" value="<?php echo $this->form_encode_input($nom) . "\">" . $nom . ""; ?>
<?php } else { ?>
<span id="id_read_on_nom" class="sc-ui-readonly-nom css_nom_line" style="<?php echo $sStyleReadLab_nom; ?>"><?php echo $this->form_format_readonly("nom", $this->form_encode_input($this->nom)); ?></span><span id="id_read_off_nom" class="css_read_off_nom<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_nom; ?>">
 <input class="sc-js-input scFormObjectOdd css_nom_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_nom" type=text name="nom" value="<?php echo $this->form_encode_input($nom) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_nom_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_nom_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['motivo']))
   {
       $this->nm_new_label['motivo'] = "Motivo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $motivo = $this->motivo;
   $sStyleHidden_motivo = '';
   if (isset($this->nmgp_cmp_hidden['motivo']) && $this->nmgp_cmp_hidden['motivo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['motivo']);
       $sStyleHidden_motivo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_motivo = 'display: none;';
   $sStyleReadInp_motivo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['motivo']) && $this->nmgp_cmp_readonly['motivo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['motivo']);
       $sStyleReadLab_motivo = '';
       $sStyleReadInp_motivo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['motivo']) && $this->nmgp_cmp_hidden['motivo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="motivo" value="<?php echo $this->form_encode_input($this->motivo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_motivo_line" id="hidden_field_data_motivo" style="<?php echo $sStyleHidden_motivo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_motivo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_motivo_label" style=""><span id="id_label_motivo"><?php echo $this->nm_new_label['motivo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["motivo"]) &&  $this->nmgp_cmp_readonly["motivo"] == "on") { 

$motivo_look = "";
 if ($this->motivo == "1") { $motivo_look .= "CARGO NUEVO" ;} 
 if ($this->motivo == "2") { $motivo_look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo == "3") { $motivo_look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo == "4") { $motivo_look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo_look)) { $motivo_look = $this->motivo; }
?>
<input type="hidden" name="motivo" value="<?php echo $this->form_encode_input($motivo) . "\">" . $motivo_look . ""; ?>
<?php } else { ?>
<?php

$motivo_look = "";
 if ($this->motivo == "1") { $motivo_look .= "CARGO NUEVO" ;} 
 if ($this->motivo == "2") { $motivo_look .= "REEMPLAZO POR LICENCIA O INCAPACIDAD" ;} 
 if ($this->motivo == "3") { $motivo_look .= "REEMPLAZO POR VACACIONES" ;} 
 if ($this->motivo == "4") { $motivo_look .= "REEMPLAZO POR VACANTE" ;} 
 if (empty($motivo_look)) { $motivo_look = $this->motivo; }
?>
<span id="id_read_on_motivo" class="css_motivo_line"  style="<?php echo $sStyleReadLab_motivo; ?>"><?php echo $this->form_format_readonly("motivo", $this->form_encode_input($motivo_look)); ?></span><span id="id_read_off_motivo" class="css_read_off_motivo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_motivo; ?>">
 <span id="idAjaxSelect_motivo" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_motivo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_motivo" name="motivo" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_motivo'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->motivo == "1") { echo " selected" ;} ?>>CARGO NUEVO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_motivo'][] = '1'; ?>
 <option  value="2" <?php  if ($this->motivo == "2") { echo " selected" ;} ?>>REEMPLAZO POR LICENCIA O INCAPACIDAD</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_motivo'][] = '2'; ?>
 <option  value="3" <?php  if ($this->motivo == "3") { echo " selected" ;} ?>>REEMPLAZO POR VACACIONES</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_motivo'][] = '3'; ?>
 <option  value="4" <?php  if ($this->motivo == "4") { echo " selected" ;} ?>>REEMPLAZO POR VACANTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_motivo'][] = '4'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_motivo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_motivo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cargo']))
   {
       $this->nm_new_label['cargo'] = "Cargo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cargo = $this->cargo;
   $sStyleHidden_cargo = '';
   if (isset($this->nmgp_cmp_hidden['cargo']) && $this->nmgp_cmp_hidden['cargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cargo']);
       $sStyleHidden_cargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cargo = 'display: none;';
   $sStyleReadInp_cargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cargo']) && $this->nmgp_cmp_readonly['cargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cargo']);
       $sStyleReadLab_cargo = '';
       $sStyleReadInp_cargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cargo']) && $this->nmgp_cmp_hidden['cargo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cargo" value="<?php echo $this->form_encode_input($this->cargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cargo_line" id="hidden_field_data_cargo" style="<?php echo $sStyleHidden_cargo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cargo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cargo_label" style=""><span id="id_label_cargo"><?php echo $this->nm_new_label['cargo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cargo"]) &&  $this->nmgp_cmp_readonly["cargo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'] = array(); 
    }

   $old_value_fecha_solicitud = $this->fecha_solicitud;
   $old_value_fecha_vinculacion = $this->fecha_vinculacion;
   $old_value_duracion_meses = $this->duracion_meses;
   $old_value_experiencia = $this->experiencia;
   $old_value_salario = $this->salario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_solicitud = $this->fecha_solicitud;
   $unformatted_value_fecha_vinculacion = $this->fecha_vinculacion;
   $unformatted_value_duracion_meses = $this->duracion_meses;
   $unformatted_value_experiencia = $this->experiencia;
   $unformatted_value_salario = $this->salario;

   $aux_gastos_fam_val_str = "''";
   if (!empty($this->aux_gastos_fam))
   {
       if (is_array($this->aux_gastos_fam))
       {
           $Tmp_array = $this->aux_gastos_fam;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_gastos_fam);
       }
       $aux_gastos_fam_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_gastos_fam_val_str)
          {
             $aux_gastos_fam_val_str .= ", ";
          }
          $aux_gastos_fam_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->fecha_solicitud = $old_value_fecha_solicitud;
   $this->fecha_vinculacion = $old_value_fecha_vinculacion;
   $this->duracion_meses = $old_value_duracion_meses;
   $this->experiencia = $old_value_experiencia;
   $this->salario = $old_value_salario;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'][] = $rs->fields[0];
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
   $cargo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo_1))
          {
              foreach ($this->cargo_1 as $tmp_cargo)
              {
                  if (trim($tmp_cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cargo" value="<?php echo $this->form_encode_input($cargo) . "\">" . $cargo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cargo();
   $x = 0 ; 
   $cargo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo_1))
          {
              foreach ($this->cargo_1 as $tmp_cargo)
              {
                  if (trim($tmp_cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cargo_look))
          {
              $cargo_look = $this->cargo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cargo\" class=\"css_cargo_line\" style=\"" .  $sStyleReadLab_cargo . "\">" . $this->form_format_readonly("cargo", $this->form_encode_input($cargo_look)) . "</span><span id=\"id_read_off_cargo\" class=\"css_read_off_cargo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cargo . "\">";
   echo " <span id=\"idAjaxSelect_cargo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cargo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cargo\" name=\"cargo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_cargo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cargo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cargo)) 
              {
                  echo " selected" ;
              } 
           } 
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cargo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cargo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['experiencia']))
    {
        $this->nm_new_label['experiencia'] = "Experiencia (AÑOS)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $experiencia = $this->experiencia;
   $sStyleHidden_experiencia = '';
   if (isset($this->nmgp_cmp_hidden['experiencia']) && $this->nmgp_cmp_hidden['experiencia'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['experiencia']);
       $sStyleHidden_experiencia = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_experiencia = 'display: none;';
   $sStyleReadInp_experiencia = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['experiencia']) && $this->nmgp_cmp_readonly['experiencia'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['experiencia']);
       $sStyleReadLab_experiencia = '';
       $sStyleReadInp_experiencia = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['experiencia']) && $this->nmgp_cmp_hidden['experiencia'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="experiencia" value="<?php echo $this->form_encode_input($experiencia) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_experiencia_line" id="hidden_field_data_experiencia" style="<?php echo $sStyleHidden_experiencia; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_experiencia_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_experiencia_label" style=""><span id="id_label_experiencia"><?php echo $this->nm_new_label['experiencia']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["experiencia"]) &&  $this->nmgp_cmp_readonly["experiencia"] == "on") { 

 ?>
<input type="hidden" name="experiencia" value="<?php echo $this->form_encode_input($experiencia) . "\">" . $experiencia . ""; ?>
<?php } else { ?>
<span id="id_read_on_experiencia" class="sc-ui-readonly-experiencia css_experiencia_line" style="<?php echo $sStyleReadLab_experiencia; ?>"><?php echo $this->form_format_readonly("experiencia", $this->form_encode_input($this->experiencia)); ?></span><span id="id_read_off_experiencia" class="css_read_off_experiencia<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_experiencia; ?>">
 <input class="sc-js-input scFormObjectOdd css_experiencia_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_experiencia" type=text name="experiencia" value="<?php echo $this->form_encode_input($experiencia) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['experiencia']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['experiencia']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['experiencia']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_experiencia_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_experiencia_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salario']))
    {
        $this->nm_new_label['salario'] = "Salario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salario = $this->salario;
   $sStyleHidden_salario = '';
   if (isset($this->nmgp_cmp_hidden['salario']) && $this->nmgp_cmp_hidden['salario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salario']);
       $sStyleHidden_salario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salario = 'display: none;';
   $sStyleReadInp_salario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salario']) && $this->nmgp_cmp_readonly['salario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salario']);
       $sStyleReadLab_salario = '';
       $sStyleReadInp_salario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salario']) && $this->nmgp_cmp_hidden['salario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salario" value="<?php echo $this->form_encode_input($salario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_salario_line" id="hidden_field_data_salario" style="<?php echo $sStyleHidden_salario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_salario_label" style=""><span id="id_label_salario"><?php echo $this->nm_new_label['salario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salario"]) &&  $this->nmgp_cmp_readonly["salario"] == "on") { 

 ?>
<input type="hidden" name="salario" value="<?php echo $this->form_encode_input($salario) . "\">" . $salario . ""; ?>
<?php } else { ?>
<span id="id_read_on_salario" class="sc-ui-readonly-salario css_salario_line" style="<?php echo $sStyleReadLab_salario; ?>"><?php echo $this->form_format_readonly("salario", $this->form_encode_input($this->salario)); ?></span><span id="id_read_off_salario" class="css_read_off_salario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_salario; ?>">
 <input class="sc-js-input scFormObjectOdd css_salario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_salario" type=text name="salario" value="<?php echo $this->form_encode_input($salario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'integer', maxLength: 20, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['salario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['salario']['symbol_fmt']; ?>, allowNegative: true, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['salario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['aux_transporte']))
    {
        $this->nm_new_label['aux_transporte'] = "Aux Transporte";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_transporte = $this->aux_transporte;
   $sStyleHidden_aux_transporte = '';
   if (isset($this->nmgp_cmp_hidden['aux_transporte']) && $this->nmgp_cmp_hidden['aux_transporte'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_transporte']);
       $sStyleHidden_aux_transporte = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_transporte = 'display: none;';
   $sStyleReadInp_aux_transporte = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_transporte']) && $this->nmgp_cmp_readonly['aux_transporte'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_transporte']);
       $sStyleReadLab_aux_transporte = '';
       $sStyleReadInp_aux_transporte = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_transporte']) && $this->nmgp_cmp_hidden['aux_transporte'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="aux_transporte" value="<?php echo $this->form_encode_input($aux_transporte) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aux_transporte_line" id="hidden_field_data_aux_transporte" style="<?php echo $sStyleHidden_aux_transporte; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_transporte_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_transporte_label" style=""><span id="id_label_aux_transporte"><?php echo $this->nm_new_label['aux_transporte']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_transporte"]) &&  $this->nmgp_cmp_readonly["aux_transporte"] == "on") { 

 if ("0" == $this->aux_transporte) { $aux_transporte_look = "NO";} 
 if ("1" == $this->aux_transporte) { $aux_transporte_look = "SI";} 
?>
<input type="hidden" name="aux_transporte" value="<?php echo $this->form_encode_input($aux_transporte) . "\">" . $aux_transporte_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->aux_transporte) { $aux_transporte_look = "NO";} 
 if ("1" == $this->aux_transporte) { $aux_transporte_look = "SI";} 
?>
<span id="id_read_on_aux_transporte"  class="css_aux_transporte_line" style="<?php echo $sStyleReadLab_aux_transporte; ?>"><?php echo $this->form_format_readonly("aux_transporte", $this->form_encode_input($aux_transporte_look)); ?></span><span id="id_read_off_aux_transporte" class="css_read_off_aux_transporte css_aux_transporte_line" style="<?php echo $sStyleReadInp_aux_transporte; ?>"><div id="idAjaxRadio_aux_transporte" style="display: inline-block"  class="css_aux_transporte_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aux_transporte_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aux_transporte" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aux_transporte sc-ui-radio-aux_transporte sc-js-input" type=radio name="aux_transporte" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_transporte'][] = '0'; ?>
<?php  if ("0" == $this->aux_transporte)  { echo " checked" ;} ?><?php  if (empty($this->aux_transporte)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_aux_transporte_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aux_transporte" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aux_transporte sc-ui-radio-aux_transporte sc-js-input" type=radio name="aux_transporte" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_transporte'][] = '1'; ?>
<?php  if ("1" == $this->aux_transporte)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_transporte_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_transporte_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dotacion']))
    {
        $this->nm_new_label['dotacion'] = "Dotación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dotacion = $this->dotacion;
   $sStyleHidden_dotacion = '';
   if (isset($this->nmgp_cmp_hidden['dotacion']) && $this->nmgp_cmp_hidden['dotacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dotacion']);
       $sStyleHidden_dotacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dotacion = 'display: none;';
   $sStyleReadInp_dotacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dotacion']) && $this->nmgp_cmp_readonly['dotacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dotacion']);
       $sStyleReadLab_dotacion = '';
       $sStyleReadInp_dotacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dotacion']) && $this->nmgp_cmp_hidden['dotacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dotacion" value="<?php echo $this->form_encode_input($dotacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dotacion_line" id="hidden_field_data_dotacion" style="<?php echo $sStyleHidden_dotacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dotacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dotacion_label" style=""><span id="id_label_dotacion"><?php echo $this->nm_new_label['dotacion']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dotacion"]) &&  $this->nmgp_cmp_readonly["dotacion"] == "on") { 

 if ("0" == $this->dotacion) { $dotacion_look = "NO";} 
 if ("1" == $this->dotacion) { $dotacion_look = "SI";} 
?>
<input type="hidden" name="dotacion" value="<?php echo $this->form_encode_input($dotacion) . "\">" . $dotacion_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->dotacion) { $dotacion_look = "NO";} 
 if ("1" == $this->dotacion) { $dotacion_look = "SI";} 
?>
<span id="id_read_on_dotacion"  class="css_dotacion_line" style="<?php echo $sStyleReadLab_dotacion; ?>"><?php echo $this->form_format_readonly("dotacion", $this->form_encode_input($dotacion_look)); ?></span><span id="id_read_off_dotacion" class="css_read_off_dotacion css_dotacion_line" style="<?php echo $sStyleReadInp_dotacion; ?>"><div id="idAjaxRadio_dotacion" style="display: inline-block"  class="css_dotacion_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_dotacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-dotacion" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-dotacion sc-ui-radio-dotacion sc-js-input" type=radio name="dotacion" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_dotacion'][] = '0'; ?>
<?php  if ("0" == $this->dotacion)  { echo " checked" ;} ?><?php  if (empty($this->dotacion)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_dotacion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-dotacion" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-dotacion sc-ui-radio-dotacion sc-js-input" type=radio name="dotacion" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_dotacion'][] = '1'; ?>
<?php  if ("1" == $this->dotacion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dotacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dotacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_gastos_fam']))
   {
       $this->nm_new_label['aux_gastos_fam'] = "Aux. Extralegal";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_gastos_fam = $this->aux_gastos_fam;
   $sStyleHidden_aux_gastos_fam = '';
   if (isset($this->nmgp_cmp_hidden['aux_gastos_fam']) && $this->nmgp_cmp_hidden['aux_gastos_fam'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_gastos_fam']);
       $sStyleHidden_aux_gastos_fam = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_gastos_fam = 'display: none;';
   $sStyleReadInp_aux_gastos_fam = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_gastos_fam']) && $this->nmgp_cmp_readonly['aux_gastos_fam'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_gastos_fam']);
       $sStyleReadLab_aux_gastos_fam = '';
       $sStyleReadInp_aux_gastos_fam = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_gastos_fam']) && $this->nmgp_cmp_hidden['aux_gastos_fam'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_gastos_fam" value="<?php echo $this->form_encode_input($this->aux_gastos_fam) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aux_gastos_fam_1 = explode(";", trim($this->aux_gastos_fam));
  } 
  else
  {
      if (empty($this->aux_gastos_fam))
      {
          $this->aux_gastos_fam_1 = array(); 
      } 
      else
      {
          $this->aux_gastos_fam_1 = $this->aux_gastos_fam; 
          $this->aux_gastos_fam= ""; 
          foreach ($this->aux_gastos_fam_1 as $cada_aux_gastos_fam)
          {
             if (!empty($this->aux_gastos_fam))
             {
                 $this->aux_gastos_fam.= ";"; 
             } 
             $this->aux_gastos_fam.= $cada_aux_gastos_fam; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_aux_gastos_fam_line" id="hidden_field_data_aux_gastos_fam" style="<?php echo $sStyleHidden_aux_gastos_fam; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_gastos_fam_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_gastos_fam_label" style=""><span id="id_label_aux_gastos_fam"><?php echo $this->nm_new_label['aux_gastos_fam']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_gastos_fam"]) &&  $this->nmgp_cmp_readonly["aux_gastos_fam"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam'] = array(); 
    }

   $old_value_fecha_solicitud = $this->fecha_solicitud;
   $old_value_fecha_vinculacion = $this->fecha_vinculacion;
   $old_value_duracion_meses = $this->duracion_meses;
   $old_value_experiencia = $this->experiencia;
   $old_value_salario = $this->salario;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_solicitud = $this->fecha_solicitud;
   $unformatted_value_fecha_vinculacion = $this->fecha_vinculacion;
   $unformatted_value_duracion_meses = $this->duracion_meses;
   $unformatted_value_experiencia = $this->experiencia;
   $unformatted_value_salario = $this->salario;

   $aux_gastos_fam_val_str = "''";
   if (!empty($this->aux_gastos_fam))
   {
       if (is_array($this->aux_gastos_fam))
       {
           $Tmp_array = $this->aux_gastos_fam;
       }
       else
       {
           $Tmp_array = explode(";", $this->aux_gastos_fam);
       }
       $aux_gastos_fam_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aux_gastos_fam_val_str)
          {
             $aux_gastos_fam_val_str .= ", ";
          }
          $aux_gastos_fam_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM aux_gastos_familiares  ORDER BY descripcion";

   $this->fecha_solicitud = $old_value_fecha_solicitud;
   $this->fecha_vinculacion = $old_value_fecha_vinculacion;
   $this->duracion_meses = $old_value_duracion_meses;
   $this->experiencia = $old_value_experiencia;
   $this->salario = $old_value_salario;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_aux_gastos_fam'][] = $rs->fields[0];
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
   $aux_gastos_fam_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aux_gastos_fam_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $aux_gastos_fam_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="aux_gastos_fam" value="<?php echo $this->form_encode_input($aux_gastos_fam) . "\">" . $aux_gastos_fam_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_gastos_fam();
   $x = 0 ; 
   $aux_gastos_fam_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->aux_gastos_fam_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $aux_gastos_fam_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_gastos_fam\" class=\"css_aux_gastos_fam_line\" style=\"" .  $sStyleReadLab_aux_gastos_fam . "\">" . $this->form_format_readonly("aux_gastos_fam", $this->form_encode_input($aux_gastos_fam_look)) . "</span><span id=\"id_read_off_aux_gastos_fam\" class=\"css_read_off_aux_gastos_fam css_aux_gastos_fam_line\" style=\"" . $sStyleReadInp_aux_gastos_fam . "\">";
   echo "<div id=\"idAjaxCheckbox_aux_gastos_fam\" class=\"css_aux_gastos_fam_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 2)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_aux_gastos_fam_line\">\r\n";
          echo "      <div class=\"sc switch\">";
          $tempOptionId = "id-opt-aux_gastos_fam-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-aux_gastos_fam sc-ui-checkbox-aux_gastos_fam sc-js-input\" name=\"aux_gastos_fam[]\" value=\"$cadacheck[1]\"" ; 
          echo " alt=\"{type: 'checkbox', enterTab: true}\"";
          foreach ($this->aux_gastos_fam_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->aux_gastos_fam)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<span></span>";
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
          echo "      </div>";
          $x++ ; 
          $y++ ; 
          echo "  </td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_gastos_fam_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_gastos_fam_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['computador']))
    {
        $this->nm_new_label['computador'] = "Computador";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $computador = $this->computador;
   $sStyleHidden_computador = '';
   if (isset($this->nmgp_cmp_hidden['computador']) && $this->nmgp_cmp_hidden['computador'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['computador']);
       $sStyleHidden_computador = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_computador = 'display: none;';
   $sStyleReadInp_computador = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['computador']) && $this->nmgp_cmp_readonly['computador'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['computador']);
       $sStyleReadLab_computador = '';
       $sStyleReadInp_computador = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['computador']) && $this->nmgp_cmp_hidden['computador'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="computador" value="<?php echo $this->form_encode_input($computador) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_computador_line" id="hidden_field_data_computador" style="<?php echo $sStyleHidden_computador; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_computador_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_computador_label" style=""><span id="id_label_computador"><?php echo $this->nm_new_label['computador']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["computador"]) &&  $this->nmgp_cmp_readonly["computador"] == "on") { 

 if ("1" == $this->computador) { $computador_look = "Equipo";} 
 if ("2" == $this->computador) { $computador_look = "Aux. Tecnológico";} 
?>
<input type="hidden" name="computador" value="<?php echo $this->form_encode_input($computador) . "\">" . $computador_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->computador) { $computador_look = "Equipo";} 
 if ("2" == $this->computador) { $computador_look = "Aux. Tecnológico";} 
?>
<span id="id_read_on_computador"  class="css_computador_line" style="<?php echo $sStyleReadLab_computador; ?>"><?php echo $this->form_format_readonly("computador", $this->form_encode_input($computador_look)); ?></span><span id="id_read_off_computador" class="css_read_off_computador css_computador_line" style="<?php echo $sStyleReadInp_computador; ?>"><div id="idAjaxRadio_computador" style="display: inline-block"  class="css_computador_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_computador_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-computador" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-computador sc-ui-radio-computador sc-js-input" type=radio name="computador" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_computador'][] = '1'; ?>
<?php  if ("1" == $this->computador)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Equipo</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_computador_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-computador" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-computador sc-ui-radio-computador sc-js-input" type=radio name="computador" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_computador'][] = '2'; ?>
<?php  if ("2" == $this->computador)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Aux. Tecnológico</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_computador_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_computador_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['celular']))
    {
        $this->nm_new_label['celular'] = "Celular";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $celular = $this->celular;
   $sStyleHidden_celular = '';
   if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['celular']);
       $sStyleHidden_celular = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_celular = 'display: none;';
   $sStyleReadInp_celular = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['celular']) && $this->nmgp_cmp_readonly['celular'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['celular']);
       $sStyleReadLab_celular = '';
       $sStyleReadInp_celular = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['celular']) && $this->nmgp_cmp_hidden['celular'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_celular_line" id="hidden_field_data_celular" style="<?php echo $sStyleHidden_celular; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_celular_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_celular_label" style=""><span id="id_label_celular"><?php echo $this->nm_new_label['celular']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["celular"]) &&  $this->nmgp_cmp_readonly["celular"] == "on") { 

 if ("1" == $this->celular) { $celular_look = "Equipo y Linea";} 
 if ("2" == $this->celular) { $celular_look = "Linea";} 
?>
<input type="hidden" name="celular" value="<?php echo $this->form_encode_input($celular) . "\">" . $celular_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->celular) { $celular_look = "Equipo y Linea";} 
 if ("2" == $this->celular) { $celular_look = "Linea";} 
?>
<span id="id_read_on_celular"  class="css_celular_line" style="<?php echo $sStyleReadLab_celular; ?>"><?php echo $this->form_format_readonly("celular", $this->form_encode_input($celular_look)); ?></span><span id="id_read_off_celular" class="css_read_off_celular css_celular_line" style="<?php echo $sStyleReadInp_celular; ?>"><div id="idAjaxRadio_celular" style="display: inline-block"  class="css_celular_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_celular_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-celular" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-celular sc-ui-radio-celular sc-js-input" type=radio name="celular" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_celular'][] = '1'; ?>
<?php  if ("1" == $this->celular)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Equipo y Linea</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_celular_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-celular" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-celular sc-ui-radio-celular sc-js-input" type=radio name="celular" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_celular'][] = '2'; ?>
<?php  if ("2" == $this->celular)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Linea</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_celular_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_celular_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['correo_corporativo']))
    {
        $this->nm_new_label['correo_corporativo'] = "Correo Corporativo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $correo_corporativo = $this->correo_corporativo;
   $sStyleHidden_correo_corporativo = '';
   if (isset($this->nmgp_cmp_hidden['correo_corporativo']) && $this->nmgp_cmp_hidden['correo_corporativo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['correo_corporativo']);
       $sStyleHidden_correo_corporativo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_correo_corporativo = 'display: none;';
   $sStyleReadInp_correo_corporativo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['correo_corporativo']) && $this->nmgp_cmp_readonly['correo_corporativo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['correo_corporativo']);
       $sStyleReadLab_correo_corporativo = '';
       $sStyleReadInp_correo_corporativo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['correo_corporativo']) && $this->nmgp_cmp_hidden['correo_corporativo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="correo_corporativo" value="<?php echo $this->form_encode_input($correo_corporativo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_correo_corporativo_line" id="hidden_field_data_correo_corporativo" style="<?php echo $sStyleHidden_correo_corporativo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_correo_corporativo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_correo_corporativo_label" style=""><span id="id_label_correo_corporativo"><?php echo $this->nm_new_label['correo_corporativo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["correo_corporativo"]) &&  $this->nmgp_cmp_readonly["correo_corporativo"] == "on") { 

 if ("1" == $this->correo_corporativo) { $correo_corporativo_look = "Requiere";} 
 if ("2" == $this->correo_corporativo) { $correo_corporativo_look = "No Requiere";} 
?>
<input type="hidden" name="correo_corporativo" value="<?php echo $this->form_encode_input($correo_corporativo) . "\">" . $correo_corporativo_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->correo_corporativo) { $correo_corporativo_look = "Requiere";} 
 if ("2" == $this->correo_corporativo) { $correo_corporativo_look = "No Requiere";} 
?>
<span id="id_read_on_correo_corporativo"  class="css_correo_corporativo_line" style="<?php echo $sStyleReadLab_correo_corporativo; ?>"><?php echo $this->form_format_readonly("correo_corporativo", $this->form_encode_input($correo_corporativo_look)); ?></span><span id="id_read_off_correo_corporativo" class="css_read_off_correo_corporativo css_correo_corporativo_line" style="<?php echo $sStyleReadInp_correo_corporativo; ?>"><div id="idAjaxRadio_correo_corporativo" style="display: inline-block"  class="css_correo_corporativo_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_correo_corporativo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-correo_corporativo" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correo_corporativo sc-ui-radio-correo_corporativo sc-js-input" type=radio name="correo_corporativo" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_correo_corporativo'][] = '1'; ?>
<?php  if ("1" == $this->correo_corporativo)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Requiere</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_correo_corporativo_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-correo_corporativo" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-correo_corporativo sc-ui-radio-correo_corporativo sc-js-input" type=radio name="correo_corporativo" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['Lookup_correo_corporativo'][] = '2'; ?>
<?php  if ("2" == $this->correo_corporativo)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">No Requiere</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_correo_corporativo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_correo_corporativo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['obs']))
    {
        $this->nm_new_label['obs'] = "Observación adicional:";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obs = $this->obs;
   $sStyleHidden_obs = '';
   if (isset($this->nmgp_cmp_hidden['obs']) && $this->nmgp_cmp_hidden['obs'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obs']);
       $sStyleHidden_obs = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obs = 'display: none;';
   $sStyleReadInp_obs = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obs']) && $this->nmgp_cmp_readonly['obs'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obs']);
       $sStyleReadLab_obs = '';
       $sStyleReadInp_obs = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obs']) && $this->nmgp_cmp_hidden['obs'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="obs" value="<?php echo $this->form_encode_input($obs) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_obs_line" id="hidden_field_data_obs" style="<?php echo $sStyleHidden_obs; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obs_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obs_label" style=""><span id="id_label_obs"><?php echo $this->nm_new_label['obs']; ?></span></span><br>
<?php
$obs_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($obs));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obs"]) &&  $this->nmgp_cmp_readonly["obs"] == "on") { 

 ?>
<input type="hidden" name="obs" value="<?php echo $this->form_encode_input($obs) . "\">" . $obs_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_obs" class="sc-ui-readonly-obs css_obs_line" style="<?php echo $sStyleReadLab_obs; ?>"><?php echo $this->form_format_readonly("obs", $this->form_encode_input($obs_val)); ?></span><span id="id_read_off_obs" class="css_read_off_obs<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_obs; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_obs_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="obs" id="id_sc_field_obs" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $obs; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obs_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obs_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['insertar']))
    {
        $this->nm_new_label['insertar'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $insertar = $this->insertar;
   $sStyleHidden_insertar = '';
   if (isset($this->nmgp_cmp_hidden['insertar']) && $this->nmgp_cmp_hidden['insertar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['insertar']);
       $sStyleHidden_insertar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_insertar = 'display: none;';
   $sStyleReadInp_insertar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['insertar']) && $this->nmgp_cmp_readonly['insertar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['insertar']);
       $sStyleReadLab_insertar = '';
       $sStyleReadInp_insertar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['insertar']) && $this->nmgp_cmp_hidden['insertar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="insertar" value="<?php echo $this->form_encode_input($insertar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_insertar_line" id="hidden_field_data_insertar" style="<?php echo $sStyleHidden_insertar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_insertar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_insertar_label" style=""><span id="id_label_insertar"><?php echo $this->nm_new_label['insertar']; ?></span></span><br><span id="id_ajax_label_insertar"><?php echo $insertar?></span>
<input type="hidden" name="insertar" value="<?php echo $this->form_encode_input($insertar); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_insertar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_insertar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_insertar_dumb = ('' == $sStyleHidden_insertar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_insertar_dumb" style="<?php echo $sStyleHidden_insertar_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PERSONAL SUGERIDO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['detalle']))
    {
        $this->nm_new_label['detalle'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $detalle = $this->detalle;
   $sStyleHidden_detalle = '';
   if (isset($this->nmgp_cmp_hidden['detalle']) && $this->nmgp_cmp_hidden['detalle'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['detalle']);
       $sStyleHidden_detalle = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_detalle = 'display: none;';
   $sStyleReadInp_detalle = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['detalle']) && $this->nmgp_cmp_readonly['detalle'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['detalle']);
       $sStyleReadLab_detalle = '';
       $sStyleReadInp_detalle = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['detalle']) && $this->nmgp_cmp_hidden['detalle'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="detalle" value="<?php echo $this->form_encode_input($detalle) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_detalle_line" id="hidden_field_data_detalle" style="<?php echo $sStyleHidden_detalle; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_detalle_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_detalle_label" style=""><span id="id_label_detalle"><?php echo $this->nm_new_label['detalle']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_detalle'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['foreign_key']['rh_solicitud_empleado_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['where_filter'] = "rh_solicitud_empleado_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['where_detal']  = "rh_solicitud_empleado_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_solicitud_empleado_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_rh_solicitud_empleado_mob_empty.htm' : $this->Ini->link_form_rh_empleados_solicitud_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=600';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init'] ]['form_rh_empleados_solicitud'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_detalle']) && 'nmsc_iframe_liga_form_rh_empleados_solicitud_mob' != $this->Ini->sc_lig_target['C_@scinf_detalle'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_detalle'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['form_rh_empleados_solicitud_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_detalle'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_rh_empleados_solicitud_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="600" width="100%" name="nmsc_iframe_liga_form_rh_empleados_solicitud_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_detalle_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_detalle_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R")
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
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-25", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['back'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bretorna", "scBtnFn_sys_format_ret()", "scBtnFn_sys_format_ret()", "sc_b_ret_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-26", "", "");?>
 
<?php
        $NM_btn = true;
    }
if ($opcao_botoes != "novo" && $this->nmgp_botoes['navpage'] == "on")
{
?> 
     <span nowrap id="sc_b_navpage_b" class="scFormToolbarPadding"></span> 
<?php 
}
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['forward'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bavanca", "scBtnFn_sys_format_ava()", "scBtnFn_sys_format_ava()", "sc_b_avc_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-27", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-28", "", "");?>
 
<?php
        $NM_btn = true;
    }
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R")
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
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F") { if ('parcial' == $this->form_paginacao) {?><script>summary_atualiza(<?php echo ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['reg_start'] + 1). ", " . $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['reg_qtd'] . ", " . ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['total'] + 1)?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F") { if ('total' == $this->form_paginacao) {?><script>summary_atualiza(1, <?php echo $this->sc_max_reg . ", " . $this->sc_max_reg?>);</script><?php }} ?>
<?php if (('novo' != $this->nmgp_opcao || $this->Embutida_form) && !$this->nmgp_form_empty && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "R" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['run_iframe'] != "F") { ?><script>navpage_atualiza('<?php echo $this->SC_nav_page ?>');</script><?php } ?>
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
 $NM_pag_atual = "form_rh_solicitud_empleado_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_rh_solicitud_empleado_mob_form" . $this->nmgp_ancora;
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
<script> 
<?php
  $nm_sc_blocos_da_pag = array(0,1,2,3,4);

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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_solicitud_empleado_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_solicitud_empleado_mob");
 parent.scAjaxDetailHeight("form_rh_solicitud_empleado_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_solicitud_empleado_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_solicitud_empleado_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-15").length && $("#sc_b_del_t.sc-unique-btn-15").is(":visible")) {
			nm_atualiza ('excluir');
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-2").length && $("#sc_b_upd_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-16").length && $("#sc_b_upd_t.sc-unique-btn-16").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-3").length && $("#sc_b_new_t.sc-unique-btn-3").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-4").length && $("#sc_b_ins_t.sc-unique-btn-4").is(":visible")) {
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
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-19").length && $("#sc_b_sai_t.sc-unique-btn-19").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_solicitud() {
		if ($("#sc_solicitud_top").length && $("#sc_solicitud_top").is(":visible")) {
			sc_btn_solicitud()
			 return;
		}
	}
	function scBtnFn_finalizar() {
		if ($("#sc_finalizar_top").length && $("#sc_finalizar_top").is(":visible")) {
			sc_btn_finalizar()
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
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-8").length && $("#sc_b_sai_t.sc-unique-btn-8").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-9").length && $("#sc_b_sai_t.sc-unique-btn-9").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-20").length && $("#sc_b_sai_t.sc-unique-btn-20").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-21").length && $("#sc_b_sai_t.sc-unique-btn-21").is(":visible")) {
			scFormClose_F5('<?php echo $nm_url_saida; ?>');
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-22").length && $("#sc_b_sai_t.sc-unique-btn-22").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-23").length && $("#sc_b_sai_t.sc-unique-btn-23").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-24").length && $("#sc_b_sai_t.sc-unique-btn-24").is(":visible")) {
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
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-11").length && $("#sc_b_ini_b.sc-unique-btn-11").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-25").length && $("#sc_b_ini_b.sc-unique-btn-25").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_ret() {
		if ($("#sc_b_ret_b.sc-unique-btn-12").length && $("#sc_b_ret_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
		if ($("#sc_b_ret_b.sc-unique-btn-26").length && $("#sc_b_ret_b.sc-unique-btn-26").is(":visible")) {
			nm_move ('retorna');
			 return;
		}
	}
	function scBtnFn_sys_format_ava() {
		if ($("#sc_b_avc_b.sc-unique-btn-13").length && $("#sc_b_avc_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
		if ($("#sc_b_avc_b.sc-unique-btn-27").length && $("#sc_b_avc_b.sc-unique-btn-27").is(":visible")) {
			nm_move ('avanca');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-14").length && $("#sc_b_fim_b.sc-unique-btn-14").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-28").length && $("#sc_b_fim_b.sc-unique-btn-28").is(":visible")) {
			nm_move ('final');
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
<?php
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_solicitud_empleado_mob']['buttonStatus'] = $this->nmgp_botoes;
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
