<div id="form_flota_taller_vehiculos_mob_form2" style='<?php echo ($this->tabCssClass["form_flota_taller_vehiculos_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_mant']))
   {
       $this->nm_new_label['tipo_mant'] = "Tipo de mantenimiento";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_mant = $this->tipo_mant;
   $sStyleHidden_tipo_mant = '';
   if (isset($this->nmgp_cmp_hidden['tipo_mant']) && $this->nmgp_cmp_hidden['tipo_mant'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_mant']);
       $sStyleHidden_tipo_mant = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_mant = 'display: none;';
   $sStyleReadInp_tipo_mant = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_mant']) && $this->nmgp_cmp_readonly['tipo_mant'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_mant']);
       $sStyleReadLab_tipo_mant = '';
       $sStyleReadInp_tipo_mant = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_mant']) && $this->nmgp_cmp_hidden['tipo_mant'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_mant" value="<?php echo $this->form_encode_input($this->tipo_mant) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_mant_line" id="hidden_field_data_tipo_mant" style="<?php echo $sStyleHidden_tipo_mant; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_mant_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_mant_label"><span id="id_label_tipo_mant"><?php echo $this->nm_new_label['tipo_mant']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_mant"]) &&  $this->nmgp_cmp_readonly["tipo_mant"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $old_value_fecha_salida = $this->fecha_salida;
   $old_value_fecha_salida_hora = $this->fecha_salida_hora;
   $old_value_ultimo_km = $this->ultimo_km;
   $old_value_propietario = $this->propietario;
   $old_value_modelo = $this->modelo;
   $old_value_articulo = $this->articulo;
   $old_value_cantid = $this->cantid;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $unformatted_value_fecha_salida = $this->fecha_salida;
   $unformatted_value_fecha_salida_hora = $this->fecha_salida_hora;
   $unformatted_value_ultimo_km = $this->ultimo_km;
   $unformatted_value_propietario = $this->propietario;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_articulo = $this->articulo;
   $unformatted_value_cantid = $this->cantid;

   $nm_comando = "SELECT id, titulo  FROM flota_tipo_labores  ORDER BY titulo";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_ingreso_hora = $old_value_fecha_ingreso_hora;
   $this->fecha_salida = $old_value_fecha_salida;
   $this->fecha_salida_hora = $old_value_fecha_salida_hora;
   $this->ultimo_km = $old_value_ultimo_km;
   $this->propietario = $old_value_propietario;
   $this->modelo = $old_value_modelo;
   $this->articulo = $old_value_articulo;
   $this->cantid = $old_value_cantid;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'][] = $rs->fields[0];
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
   $tipo_mant_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_mant_1))
          {
              foreach ($this->tipo_mant_1 as $tmp_tipo_mant)
              {
                  if (trim($tmp_tipo_mant) === trim($cadaselect[1])) { $tipo_mant_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_mant) === trim($cadaselect[1])) { $tipo_mant_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_mant" value="<?php echo $this->form_encode_input($tipo_mant) . "\">" . $tipo_mant_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_mant();
   $x = 0 ; 
   $tipo_mant_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_mant_1))
          {
              foreach ($this->tipo_mant_1 as $tmp_tipo_mant)
              {
                  if (trim($tmp_tipo_mant) === trim($cadaselect[1])) { $tipo_mant_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_mant) === trim($cadaselect[1])) { $tipo_mant_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_mant_look))
          {
              $tipo_mant_look = $this->tipo_mant;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_mant\" class=\"css_tipo_mant_line\" style=\"" .  $sStyleReadLab_tipo_mant . "\">" . $this->form_encode_input($tipo_mant_look) . "</span><span id=\"id_read_off_tipo_mant\" class=\"css_read_off_tipo_mant\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_mant . "\">";
   echo " <span id=\"idAjaxSelect_tipo_mant\"><select class=\"sc-js-input scFormObjectOdd css_tipo_mant_obj\" style=\"\" id=\"id_sc_field_tipo_mant\" name=\"tipo_mant\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_tipo_mant'][] = '0'; 
   echo "  <option value=\"0\">Elija una opción</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_mant) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_mant)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_mant_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_mant_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['falla']))
   {
       $this->nm_new_label['falla'] = "Falla";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $falla = $this->falla;
   $sStyleHidden_falla = '';
   if (isset($this->nmgp_cmp_hidden['falla']) && $this->nmgp_cmp_hidden['falla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['falla']);
       $sStyleHidden_falla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_falla = 'display: none;';
   $sStyleReadInp_falla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['falla']) && $this->nmgp_cmp_readonly['falla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['falla']);
       $sStyleReadLab_falla = '';
       $sStyleReadInp_falla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['falla']) && $this->nmgp_cmp_hidden['falla'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="falla" value="<?php echo $this->form_encode_input($this->falla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_falla_line" id="hidden_field_data_falla" style="<?php echo $sStyleHidden_falla; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_falla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_falla_label"><span id="id_label_falla"><?php echo $this->nm_new_label['falla']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["falla"]) &&  $this->nmgp_cmp_readonly["falla"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $old_value_fecha_salida = $this->fecha_salida;
   $old_value_fecha_salida_hora = $this->fecha_salida_hora;
   $old_value_ultimo_km = $this->ultimo_km;
   $old_value_propietario = $this->propietario;
   $old_value_modelo = $this->modelo;
   $old_value_articulo = $this->articulo;
   $old_value_cantid = $this->cantid;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_fecha_ingreso_hora = $this->fecha_ingreso_hora;
   $unformatted_value_fecha_salida = $this->fecha_salida;
   $unformatted_value_fecha_salida_hora = $this->fecha_salida_hora;
   $unformatted_value_ultimo_km = $this->ultimo_km;
   $unformatted_value_propietario = $this->propietario;
   $unformatted_value_modelo = $this->modelo;
   $unformatted_value_articulo = $this->articulo;
   $unformatted_value_cantid = $this->cantid;

   $nm_comando = "SELECT id, titulo  FROM flota_fallas_mant WHERE tipo_labor_id = '$this->tipo_mant' ORDER BY titulo";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->fecha_ingreso_hora = $old_value_fecha_ingreso_hora;
   $this->fecha_salida = $old_value_fecha_salida;
   $this->fecha_salida_hora = $old_value_fecha_salida_hora;
   $this->ultimo_km = $old_value_ultimo_km;
   $this->propietario = $old_value_propietario;
   $this->modelo = $old_value_modelo;
   $this->articulo = $old_value_articulo;
   $this->cantid = $old_value_cantid;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'][] = $rs->fields[0];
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
   $falla_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->falla_1))
          {
              foreach ($this->falla_1 as $tmp_falla)
              {
                  if (trim($tmp_falla) === trim($cadaselect[1])) { $falla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->falla) === trim($cadaselect[1])) { $falla_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="falla" value="<?php echo $this->form_encode_input($falla) . "\">" . $falla_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_falla();
   $x = 0 ; 
   $falla_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->falla_1))
          {
              foreach ($this->falla_1 as $tmp_falla)
              {
                  if (trim($tmp_falla) === trim($cadaselect[1])) { $falla_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->falla) === trim($cadaselect[1])) { $falla_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($falla_look))
          {
              $falla_look = $this->falla;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_falla\" class=\"css_falla_line\" style=\"" .  $sStyleReadLab_falla . "\">" . $this->form_encode_input($falla_look) . "</span><span id=\"id_read_off_falla\" class=\"css_read_off_falla\" style=\"white-space: nowrap; " . $sStyleReadInp_falla . "\">";
   echo " <span id=\"idAjaxSelect_falla\"><select class=\"sc-js-input scFormObjectOdd css_falla_obj\" style=\"\" id=\"id_sc_field_falla\" name=\"falla\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['Lookup_falla'][] = '0'; 
   echo "  <option value=\"0\">Elija una opción</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->falla) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->falla)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_falla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_falla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['boton_insertar_falla']))
    {
        $this->nm_new_label['boton_insertar_falla'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $boton_insertar_falla = $this->boton_insertar_falla;
   $sStyleHidden_boton_insertar_falla = '';
   if (isset($this->nmgp_cmp_hidden['boton_insertar_falla']) && $this->nmgp_cmp_hidden['boton_insertar_falla'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['boton_insertar_falla']);
       $sStyleHidden_boton_insertar_falla = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_boton_insertar_falla = 'display: none;';
   $sStyleReadInp_boton_insertar_falla = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['boton_insertar_falla']) && $this->nmgp_cmp_readonly['boton_insertar_falla'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['boton_insertar_falla']);
       $sStyleReadLab_boton_insertar_falla = '';
       $sStyleReadInp_boton_insertar_falla = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['boton_insertar_falla']) && $this->nmgp_cmp_hidden['boton_insertar_falla'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="boton_insertar_falla" value="<?php echo $this->form_encode_input($boton_insertar_falla) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_boton_insertar_falla_line" id="hidden_field_data_boton_insertar_falla" style="<?php echo $sStyleHidden_boton_insertar_falla; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_boton_insertar_falla_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_boton_insertar_falla_label"><span id="id_label_boton_insertar_falla"><?php echo $this->nm_new_label['boton_insertar_falla']; ?></span></span><br><span id="id_ajax_label_boton_insertar_falla"><?php echo $boton_insertar_falla?></span>
<input type="hidden" name="boton_insertar_falla" value="<?php echo $this->form_encode_input($boton_insertar_falla); ?>">
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_boton_insertar_falla_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_boton_insertar_falla_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_boton_insertar_falla_dumb = ('' == $sStyleHidden_boton_insertar_falla) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_boton_insertar_falla_dumb" style="<?php echo $sStyleHidden_boton_insertar_falla_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['diagnostico_fallas']))
    {
        $this->nm_new_label['diagnostico_fallas'] = "diagnostico_fallas";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $diagnostico_fallas = $this->diagnostico_fallas;
   $sStyleHidden_diagnostico_fallas = '';
   if (isset($this->nmgp_cmp_hidden['diagnostico_fallas']) && $this->nmgp_cmp_hidden['diagnostico_fallas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['diagnostico_fallas']);
       $sStyleHidden_diagnostico_fallas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_diagnostico_fallas = 'display: none;';
   $sStyleReadInp_diagnostico_fallas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['diagnostico_fallas']) && $this->nmgp_cmp_readonly['diagnostico_fallas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['diagnostico_fallas']);
       $sStyleReadLab_diagnostico_fallas = '';
       $sStyleReadInp_diagnostico_fallas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['diagnostico_fallas']) && $this->nmgp_cmp_hidden['diagnostico_fallas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="diagnostico_fallas" value="<?php echo $this->form_encode_input($diagnostico_fallas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_diagnostico_fallas_line" id="hidden_field_data_diagnostico_fallas" style="<?php echo $sStyleHidden_diagnostico_fallas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_diagnostico_fallas_line" style="vertical-align: top;padding: 0px">
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_form_insert'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_form_update'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['embutida_parms'] = "NM_btn_insert*scinN*scoutNM_btn_update*scinN*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['foreign_key']['taller_vehiculo_id'] = $this->nmgp_dados_form['id'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['where_filter'] = "taller_vehiculo_id = " . $this->nmgp_dados_form['id'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['where_detal']  = "taller_vehiculo_id = " . $this->nmgp_dados_form['id'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_vehiculos_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_flota_taller_vehiculos_mob_empty.htm' : $this->Ini->link_form_flota_taller_diagnostico_fallas_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_session=' . session_id() . '&script_case_detail=Y&sc_ifr_height=380';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init'] ]['form_flota_taller_diagnostico_fallas'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas']) && 'nmsc_iframe_liga_form_flota_taller_diagnostico_fallas_mob' != $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_flota_taller_vehiculos_mob']['form_flota_taller_diagnostico_fallas_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_diagnostico_fallas'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_flota_taller_diagnostico_fallas_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="380" width="100%" name="nmsc_iframe_liga_form_flota_taller_diagnostico_fallas_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_diagnostico_fallas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_diagnostico_fallas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
