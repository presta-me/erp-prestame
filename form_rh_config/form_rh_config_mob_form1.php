<div id="form_rh_config_mob_form1" style='<?php echo ($this->tabCssClass["form_rh_config_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>PIE DE PAGINA LIQUIDACION LABORAL<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['texto_liquidacion']))
    {
        $this->nm_new_label['texto_liquidacion'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $texto_liquidacion = $this->texto_liquidacion;
   $sStyleHidden_texto_liquidacion = '';
   if (isset($this->nmgp_cmp_hidden['texto_liquidacion']) && $this->nmgp_cmp_hidden['texto_liquidacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['texto_liquidacion']);
       $sStyleHidden_texto_liquidacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_texto_liquidacion = 'display: none;';
   $sStyleReadInp_texto_liquidacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['texto_liquidacion']) && $this->nmgp_cmp_readonly['texto_liquidacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['texto_liquidacion']);
       $sStyleReadLab_texto_liquidacion = '';
       $sStyleReadInp_texto_liquidacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['texto_liquidacion']) && $this->nmgp_cmp_hidden['texto_liquidacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="texto_liquidacion" value="<?php echo $this->form_encode_input($texto_liquidacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_texto_liquidacion_line" id="hidden_field_data_texto_liquidacion" style="<?php echo $sStyleHidden_texto_liquidacion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_texto_liquidacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_texto_liquidacion_label" style=""><span id="id_label_texto_liquidacion"><?php echo $this->nm_new_label['texto_liquidacion']; ?></span></span><br>
<?php
$texto_liquidacion_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($texto_liquidacion));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["texto_liquidacion"]) &&  $this->nmgp_cmp_readonly["texto_liquidacion"] == "on") { 

 ?>
<input type="hidden" name="texto_liquidacion" value="<?php echo $this->form_encode_input($texto_liquidacion) . "\">" . $texto_liquidacion_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_texto_liquidacion" class="sc-ui-readonly-texto_liquidacion css_texto_liquidacion_line" style="<?php echo $sStyleReadLab_texto_liquidacion; ?>"><?php echo $this->form_format_readonly("texto_liquidacion", $this->form_encode_input($texto_liquidacion_val)); ?></span><span id="id_read_off_texto_liquidacion" class="css_read_off_texto_liquidacion<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_texto_liquidacion; ?>">
 <textarea class="sc-js-input scFormObjectOdd css_texto_liquidacion_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="white-space: pre-wrap;" name="texto_liquidacion" id="id_sc_field_texto_liquidacion" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $texto_liquidacion; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_texto_liquidacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_texto_liquidacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_texto_liquidacion_dumb = ('' == $sStyleHidden_texto_liquidacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_texto_liquidacion_dumb" style="<?php echo $sStyleHidden_texto_liquidacion_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CATEGORIA COSTOS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['categoria_costos']))
   {
       $this->nm_new_label['categoria_costos'] = "Categoria de productos que suman a los costos de nomina";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $categoria_costos = $this->categoria_costos;
   $sStyleHidden_categoria_costos = '';
   if (isset($this->nmgp_cmp_hidden['categoria_costos']) && $this->nmgp_cmp_hidden['categoria_costos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['categoria_costos']);
       $sStyleHidden_categoria_costos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_categoria_costos = 'display: none;';
   $sStyleReadInp_categoria_costos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['categoria_costos']) && $this->nmgp_cmp_readonly['categoria_costos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['categoria_costos']);
       $sStyleReadLab_categoria_costos = '';
       $sStyleReadInp_categoria_costos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['categoria_costos']) && $this->nmgp_cmp_hidden['categoria_costos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="categoria_costos" value="<?php echo $this->form_encode_input($this->categoria_costos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_categoria_costos_line" id="hidden_field_data_categoria_costos" style="<?php echo $sStyleHidden_categoria_costos; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%;float:right"><tr><td  class="scFormDataFontOdd css_categoria_costos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_categoria_costos_label" style=""><span id="id_label_categoria_costos"><?php echo $this->nm_new_label['categoria_costos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["categoria_costos"]) &&  $this->nmgp_cmp_readonly["categoria_costos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'] = array(); 
    }

   $old_value_h_ord_diarias = $this->h_ord_diarias;
   $old_value_prima_serv = $this->prima_serv;
   $old_value_cesantias = $this->cesantias;
   $old_value_int_cesantias = $this->int_cesantias;
   $old_value_vaca = $this->vaca;
   $old_value_caja_comp = $this->caja_comp;
   $old_value_icbf = $this->icbf;
   $old_value_sena = $this->sena;
   $this->nm_tira_formatacao();


   $unformatted_value_h_ord_diarias = $this->h_ord_diarias;
   $unformatted_value_prima_serv = $this->prima_serv;
   $unformatted_value_cesantias = $this->cesantias;
   $unformatted_value_int_cesantias = $this->int_cesantias;
   $unformatted_value_vaca = $this->vaca;
   $unformatted_value_caja_comp = $this->caja_comp;
   $unformatted_value_icbf = $this->icbf;
   $unformatted_value_sena = $this->sena;

   $lic_noremuneradapdf_val_str = "";
   if (!empty($this->lic_noremuneradapdf))
   {
       if (is_array($this->lic_noremuneradapdf))
       {
           $Tmp_array = $this->lic_noremuneradapdf;
       }
       else
       {
           $Tmp_array = explode(";", $this->lic_noremuneradapdf);
       }
       $lic_noremuneradapdf_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lic_noremuneradapdf_val_str)
          {
             $lic_noremuneradapdf_val_str .= ", ";
          }
          $lic_noremuneradapdf_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idgrupocat, nombre  FROM grupo_categoria  ORDER BY nombre";

   $this->h_ord_diarias = $old_value_h_ord_diarias;
   $this->prima_serv = $old_value_prima_serv;
   $this->cesantias = $old_value_cesantias;
   $this->int_cesantias = $old_value_int_cesantias;
   $this->vaca = $old_value_vaca;
   $this->caja_comp = $old_value_caja_comp;
   $this->icbf = $old_value_icbf;
   $this->sena = $old_value_sena;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'][] = $rs->fields[0];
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
   $categoria_costos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_costos_1))
          {
              foreach ($this->categoria_costos_1 as $tmp_categoria_costos)
              {
                  if (trim($tmp_categoria_costos) === trim($cadaselect[1])) { $categoria_costos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria_costos) === trim($cadaselect[1])) { $categoria_costos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="categoria_costos" value="<?php echo $this->form_encode_input($categoria_costos) . "\">" . $categoria_costos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_categoria_costos();
   $x = 0 ; 
   $categoria_costos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->categoria_costos_1))
          {
              foreach ($this->categoria_costos_1 as $tmp_categoria_costos)
              {
                  if (trim($tmp_categoria_costos) === trim($cadaselect[1])) { $categoria_costos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->categoria_costos) === trim($cadaselect[1])) { $categoria_costos_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($categoria_costos_look))
          {
              $categoria_costos_look = $this->categoria_costos;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_categoria_costos\" class=\"css_categoria_costos_line\" style=\"" .  $sStyleReadLab_categoria_costos . "\">" . $this->form_format_readonly("categoria_costos", $this->form_encode_input($categoria_costos_look)) . "</span><span id=\"id_read_off_categoria_costos\" class=\"css_read_off_categoria_costos" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_categoria_costos . "\">";
   echo " <span id=\"idAjaxSelect_categoria_costos\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_categoria_costos_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_categoria_costos\" name=\"categoria_costos\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_categoria_costos'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->categoria_costos) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->categoria_costos)) 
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
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('categoria_costos')", "nm_mostra_mens('categoria_costos')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_categoria_costos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_categoria_costos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lic_noremuneradapdf']))
   {
       $this->nm_new_label['lic_noremuneradapdf'] = "Licencia  NO REMUNERADA en desprendible de pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lic_noremuneradapdf = $this->lic_noremuneradapdf;
   $sStyleHidden_lic_noremuneradapdf = '';
   if (isset($this->nmgp_cmp_hidden['lic_noremuneradapdf']) && $this->nmgp_cmp_hidden['lic_noremuneradapdf'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lic_noremuneradapdf']);
       $sStyleHidden_lic_noremuneradapdf = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lic_noremuneradapdf = 'display: none;';
   $sStyleReadInp_lic_noremuneradapdf = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lic_noremuneradapdf']) && $this->nmgp_cmp_readonly['lic_noremuneradapdf'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lic_noremuneradapdf']);
       $sStyleReadLab_lic_noremuneradapdf = '';
       $sStyleReadInp_lic_noremuneradapdf = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lic_noremuneradapdf']) && $this->nmgp_cmp_hidden['lic_noremuneradapdf'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lic_noremuneradapdf" value="<?php echo $this->form_encode_input($this->lic_noremuneradapdf) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->lic_noremuneradapdf_1 = explode(";", trim($this->lic_noremuneradapdf));
  } 
  else
  {
      if (empty($this->lic_noremuneradapdf))
      {
          $this->lic_noremuneradapdf_1= array(); 
      } 
      else
      {
          $this->lic_noremuneradapdf_1= $this->lic_noremuneradapdf; 
          $this->lic_noremuneradapdf= ""; 
          foreach ($this->lic_noremuneradapdf_1 as $cada_lic_noremuneradapdf)
          {
             if (!empty($lic_noremuneradapdf))
             {
                 $this->lic_noremuneradapdf.= ";"; 
             } 
             $this->lic_noremuneradapdf.= $cada_lic_noremuneradapdf; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_lic_noremuneradapdf_line" id="hidden_field_data_lic_noremuneradapdf" style="<?php echo $sStyleHidden_lic_noremuneradapdf; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lic_noremuneradapdf_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lic_noremuneradapdf_label" style=""><span id="id_label_lic_noremuneradapdf"><?php echo $this->nm_new_label['lic_noremuneradapdf']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lic_noremuneradapdf"]) &&  $this->nmgp_cmp_readonly["lic_noremuneradapdf"] == "on") { 

$lic_noremuneradapdf_look = "";
 if (in_array("1", $this->lic_noremuneradapdf_1))  { $lic_noremuneradapdf_look .= "<br />";} 
?>
<input type="hidden" name="lic_noremuneradapdf" value="<?php echo $this->form_encode_input($lic_noremuneradapdf) . "\">" . $lic_noremuneradapdf_look . ""; ?>
<?php } else { ?>

<?php

$lic_noremuneradapdf_look = "";
 if (in_array("1", $this->lic_noremuneradapdf_1))  { $lic_noremuneradapdf_look .= "<br />";} 
?>
<span id="id_read_on_lic_noremuneradapdf" class="css_lic_noremuneradapdf_line" style="<?php echo $sStyleReadLab_lic_noremuneradapdf; ?>"><?php echo $this->form_format_readonly("lic_noremuneradapdf", $this->form_encode_input($lic_noremuneradapdf_look)); ?></span><span id="id_read_off_lic_noremuneradapdf" class="css_read_off_lic_noremuneradapdf css_lic_noremuneradapdf_line" style="<?php echo $sStyleReadInp_lic_noremuneradapdf; ?>"><?php echo "<div id=\"idAjaxCheckbox_lic_noremuneradapdf\" style=\"display: inline-block\" class=\"css_lic_noremuneradapdf_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_lic_noremuneradapdf_line"><?php $tempOptionId = "id-opt-lic_noremuneradapdf" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-lic_noremuneradapdf sc-ui-checkbox-lic_noremuneradapdf" name="lic_noremuneradapdf[]" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['Lookup_lic_noremuneradapdf'][] = '1'; ?>
<?php  if (in_array("1", $this->lic_noremuneradapdf_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('lic_noremuneradapdf')", "nm_mostra_mens('lic_noremuneradapdf')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lic_noremuneradapdf_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lic_noremuneradapdf_text"></span></td></tr></table></td></tr></table> </TD>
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
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
{
?>
    <table style="border-collapse: collapse; border-width: 0px; width: 100%"><tr><td class="scFormToolbar" style="padding: 0px; spacing: 0px">
    <table style="border-collapse: collapse; border-width: 0px; width: 100%">
    <tr> 
     <td nowrap align="left" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
{
    $NM_btn = false;
?> 
     </td> 
     <td nowrap align="center" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['first'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "binicio", "scBtnFn_sys_format_ini()", "scBtnFn_sys_format_ini()", "sc_b_ini_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-12", "", "");?>
 
<?php
        $NM_btn = true;
    }
    if ($opcao_botoes != "novo") {
        $sCondStyle = ($this->nmgp_botoes['last'] == "on") ? '' : 'display: none;';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bfinal", "scBtnFn_sys_format_fim()", "scBtnFn_sys_format_fim()", "sc_b_fim_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-13", "", "");?>
 
<?php
        $NM_btn = true;
    }
?> 
     </td> 
     <td nowrap align="right" valign="middle" width="33%" class="scFormToolbarPadding"> 
<?php 
    if (isset($this->NMSC_modal) && $this->NMSC_modal == "ok") {
        $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bsair", "scBtnFn_sys_format_sai_modal()", "scBtnFn_sys_format_sai_modal()", "sc_b_sai_b", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "sc-unique-btn-14", "", "");?>
 
<?php
        $NM_btn = true;
    }
}
if (($this->Embutida_form || !$this->Embutida_call || $this->Grid_editavel || $this->Embutida_multi || ($this->Embutida_call && 'on' == $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['embutida_liga_form_btn_nav'])) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "F" && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['run_iframe'] != "R")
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
 $NM_pag_atual = "form_rh_config_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "form_rh_config_mob_form" . $this->nmgp_ancora;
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
          echo "document.getElementById('hidden_bloco_" . $bloco . "').style.display = 'none';";
          if (isset($nm_sc_blocos_aba[$bloco]))
          {
               echo "document.getElementById('id_tabs_" . $nm_sc_blocos_aba[$bloco] . "_" . $bloco . "').style.display = 'none';";
          }
      }
  }
?>
</script> 
<script>
<?php
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("form_rh_config_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("form_rh_config_mob");
 parent.scAjaxDetailHeight("form_rh_config_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("form_rh_config_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("form_rh_config_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['sc_modal'])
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
	function scBtnFn_sys_format_inc() {
		if ($("#sc_b_new_t.sc-unique-btn-1").length && $("#sc_b_new_t.sc-unique-btn-1").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-2").length && $("#sc_b_ins_t.sc-unique-btn-2").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
		if ($("#sc_b_new_t.sc-unique-btn-8").length && $("#sc_b_new_t.sc-unique-btn-8").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-9").length && $("#sc_b_ins_t.sc-unique-btn-9").is(":visible")) {
			nm_atualiza ('incluir');
			 return;
		}
	}
	function scBtnFn_sys_format_cnl() {
		if ($("#sc_b_sai_t.sc-unique-btn-3").length && $("#sc_b_sai_t.sc-unique-btn-3").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-10").length && $("#sc_b_sai_t.sc-unique-btn-10").is(":visible")) {
			<?php echo $this->NM_cancel_insert_new ?> document.F5.submit();
			 return;
		}
	}
	function scBtnFn_sys_format_alt() {
		if ($("#sc_b_upd_t.sc-unique-btn-4").length && $("#sc_b_upd_t.sc-unique-btn-4").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
		if ($("#sc_b_upd_t.sc-unique-btn-11").length && $("#sc_b_upd_t.sc-unique-btn-11").is(":visible")) {
			nm_atualiza ('alterar');
			 return;
		}
	}
	function scBtnFn_sys_format_ini() {
		if ($("#sc_b_ini_b.sc-unique-btn-5").length && $("#sc_b_ini_b.sc-unique-btn-5").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
		if ($("#sc_b_ini_b.sc-unique-btn-12").length && $("#sc_b_ini_b.sc-unique-btn-12").is(":visible")) {
			nm_move ('inicio');
			 return;
		}
	}
	function scBtnFn_sys_format_fim() {
		if ($("#sc_b_fim_b.sc-unique-btn-6").length && $("#sc_b_fim_b.sc-unique-btn-6").is(":visible")) {
			nm_move ('final');
			 return;
		}
		if ($("#sc_b_fim_b.sc-unique-btn-13").length && $("#sc_b_fim_b.sc-unique-btn-13").is(":visible")) {
			nm_move ('final');
			 return;
		}
	}
	function scBtnFn_sys_format_sai_modal() {
		if ($("#sc_b_sai_b.sc-unique-btn-7").length && $("#sc_b_sai_b.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_b.sc-unique-btn-14").length && $("#sc_b_sai_b.sc-unique-btn-14").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['form_rh_config_mob']['buttonStatus'] = $this->nmgp_botoes;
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
