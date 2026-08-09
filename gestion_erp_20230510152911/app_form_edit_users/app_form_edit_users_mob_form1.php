<div id="app_form_edit_users_mob_form1" style='<?php echo ($this->tabCssClass["app_form_edit_users_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['login']))
           {
               $this->nmgp_cmp_readonly['login'] = 'on';
           }
?>
   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Parametros<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['parametro']))
   {
       $this->nm_new_label['parametro'] = " Tipo cuenta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $parametro = $this->parametro;
   $sStyleHidden_parametro = '';
   if (isset($this->nmgp_cmp_hidden['parametro']) && $this->nmgp_cmp_hidden['parametro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['parametro']);
       $sStyleHidden_parametro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_parametro = 'display: none;';
   $sStyleReadInp_parametro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['parametro']) && $this->nmgp_cmp_readonly['parametro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['parametro']);
       $sStyleReadLab_parametro = '';
       $sStyleReadInp_parametro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['parametro']) && $this->nmgp_cmp_hidden['parametro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="parametro" value="<?php echo $this->form_encode_input($this->parametro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_parametro_line" id="hidden_field_data_parametro" style="<?php echo $sStyleHidden_parametro; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_parametro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_parametro_label" style=""><span id="id_label_parametro"><?php echo $this->nm_new_label['parametro']; ?></span><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('parametro')", "nm_mostra_mens('parametro')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["parametro"]) &&  $this->nmgp_cmp_readonly["parametro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;

   $nm_comando = "SELECT tipo_cuenta,(SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) 								FROM relacion_tcuenta_tmovimiento where movimiento in (16,43,2,47) ORDER BY tipo_cuenta";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'][] = $rs->fields[0];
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
   $parametro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->parametro_1))
          {
              foreach ($this->parametro_1 as $tmp_parametro)
              {
                  if (trim($tmp_parametro) === trim($cadaselect[1])) { $parametro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->parametro) === trim($cadaselect[1])) { $parametro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="parametro" value="<?php echo $this->form_encode_input($parametro) . "\">" . $parametro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_parametro();
   $x = 0 ; 
   $parametro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->parametro_1))
          {
              foreach ($this->parametro_1 as $tmp_parametro)
              {
                  if (trim($tmp_parametro) === trim($cadaselect[1])) { $parametro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->parametro) === trim($cadaselect[1])) { $parametro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($parametro_look))
          {
              $parametro_look = $this->parametro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_parametro\" class=\"css_parametro_line\" style=\"" .  $sStyleReadLab_parametro . "\">" . $this->form_format_readonly("parametro", $this->form_encode_input($parametro_look)) . "</span><span id=\"id_read_off_parametro\" class=\"css_read_off_parametro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_parametro . "\">";
   echo " <span id=\"idAjaxSelect_parametro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_parametro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_parametro\" name=\"parametro\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_parametro'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccionar") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->parametro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->parametro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_parametro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_parametro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_1']))
   {
       $this->nm_new_label['lista_1'] = "Lista de precio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_1 = $this->lista_1;
   $sStyleHidden_lista_1 = '';
   if (isset($this->nmgp_cmp_hidden['lista_1']) && $this->nmgp_cmp_hidden['lista_1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_1']);
       $sStyleHidden_lista_1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_1 = 'display: none;';
   $sStyleReadInp_lista_1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_1']) && $this->nmgp_cmp_readonly['lista_1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_1']);
       $sStyleReadLab_lista_1 = '';
       $sStyleReadInp_lista_1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_1']) && $this->nmgp_cmp_hidden['lista_1'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_1" value="<?php echo $this->form_encode_input($this->lista_1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_1_line" id="hidden_field_data_lista_1" style="<?php echo $sStyleHidden_lista_1; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_1_label" style=""><span id="id_label_lista_1"><?php echo $this->nm_new_label['lista_1']; ?></span><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('lista_1')", "nm_mostra_mens('lista_1')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_1"]) &&  $this->nmgp_cmp_readonly["lista_1"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;

   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'][] = $rs->fields[0];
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
   $lista_1_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_1_1))
          {
              foreach ($this->lista_1_1 as $tmp_lista_1)
              {
                  if (trim($tmp_lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lista_1" value="<?php echo $this->form_encode_input($lista_1) . "\">" . $lista_1_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lista_1();
   $x = 0 ; 
   $lista_1_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_1_1))
          {
              foreach ($this->lista_1_1 as $tmp_lista_1)
              {
                  if (trim($tmp_lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_1) === trim($cadaselect[1])) { $lista_1_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lista_1_look))
          {
              $lista_1_look = $this->lista_1;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lista_1\" class=\"css_lista_1_line\" style=\"" .  $sStyleReadLab_lista_1 . "\">" . $this->form_format_readonly("lista_1", $this->form_encode_input($lista_1_look)) . "</span><span id=\"id_read_off_lista_1\" class=\"css_read_off_lista_1" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lista_1 . "\">";
   echo " <span id=\"idAjaxSelect_lista_1\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lista_1_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lista_1\" name=\"lista_1\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_lista_1'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccione") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lista_1) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lista_1)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['impresion']))
    {
        $this->nm_new_label['impresion'] = "Tipo de Impresión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impresion = $this->impresion;
   $sStyleHidden_impresion = '';
   if (isset($this->nmgp_cmp_hidden['impresion']) && $this->nmgp_cmp_hidden['impresion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impresion']);
       $sStyleHidden_impresion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impresion = 'display: none;';
   $sStyleReadInp_impresion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impresion']) && $this->nmgp_cmp_readonly['impresion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impresion']);
       $sStyleReadLab_impresion = '';
       $sStyleReadInp_impresion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impresion']) && $this->nmgp_cmp_hidden['impresion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="impresion" value="<?php echo $this->form_encode_input($impresion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_impresion_line" id="hidden_field_data_impresion" style="<?php echo $sStyleHidden_impresion; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impresion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impresion_label" style=""><span id="id_label_impresion"><?php echo $this->nm_new_label['impresion']; ?></span><span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('impresion')", "nm_mostra_mens('impresion')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impresion"]) &&  $this->nmgp_cmp_readonly["impresion"] == "on") { 

 if ("1" == $this->impresion) { $impresion_look = "TICKET POS";} 
 if ("2" == $this->impresion) { $impresion_look = "HOJA PDF";} 
 if ("3" == $this->impresion) { $impresion_look = "TICKET POS 2";} 
?>
<input type="hidden" name="impresion" value="<?php echo $this->form_encode_input($impresion) . "\">" . $impresion_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->impresion) { $impresion_look = "TICKET POS";} 
 if ("2" == $this->impresion) { $impresion_look = "HOJA PDF";} 
 if ("3" == $this->impresion) { $impresion_look = "TICKET POS 2";} 
?>
<span id="id_read_on_impresion"  class="css_impresion_line" style="<?php echo $sStyleReadLab_impresion; ?>"><?php echo $this->form_format_readonly("impresion", $this->form_encode_input($impresion_look)); ?></span><span id="id_read_off_impresion" class="css_read_off_impresion css_impresion_line" style="<?php echo $sStyleReadInp_impresion; ?>"><div id="idAjaxRadio_impresion" style="display: inline-block"  class="css_impresion_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impresion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-impresion" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion sc-ui-radio-impresion" type=radio name="impresion" value="1"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_impresion'][] = '1'; ?>
<?php  if ("1" == $this->impresion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impresion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-impresion" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion sc-ui-radio-impresion" type=radio name="impresion" value="2"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_impresion'][] = '2'; ?>
<?php  if ("2" == $this->impresion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HOJA PDF</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impresion_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-impresion" . $sc_seq_vert . "-3"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-impresion sc-ui-radio-impresion" type=radio name="impresion" value="3"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_impresion'][] = '3'; ?>
<?php  if ("3" == $this->impresion)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">TICKET POS 2</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impresion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impresion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cliente_default']))
    {
        $this->nm_new_label['cliente_default'] = "Cliente Default";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cliente_default = $this->cliente_default;
   $sStyleHidden_cliente_default = '';
   if (isset($this->nmgp_cmp_hidden['cliente_default']) && $this->nmgp_cmp_hidden['cliente_default'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cliente_default']);
       $sStyleHidden_cliente_default = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cliente_default = 'display: none;';
   $sStyleReadInp_cliente_default = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cliente_default']) && $this->nmgp_cmp_readonly['cliente_default'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cliente_default']);
       $sStyleReadLab_cliente_default = '';
       $sStyleReadInp_cliente_default = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cliente_default']) && $this->nmgp_cmp_hidden['cliente_default'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cliente_default" value="<?php echo $this->form_encode_input($cliente_default) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cliente_default_line" id="hidden_field_data_cliente_default" style="<?php echo $sStyleHidden_cliente_default; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cliente_default_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cliente_default_label" style=""><span id="id_label_cliente_default"><?php echo $this->nm_new_label['cliente_default']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cliente_default"]) &&  $this->nmgp_cmp_readonly["cliente_default"] == "on") { 

 ?>
<input type="hidden" name="cliente_default" value="<?php echo $this->form_encode_input($cliente_default) . "\">" . $cliente_default . ""; ?>
<?php } else { ?>

<?php
$aRecData['cliente_default'] = $this->cliente_default;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;

   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cliente_default])) ? $aLookup[0][$this->cliente_default] : $this->cliente_default;
$cliente_default_look = (isset($aLookup[0][$this->cliente_default])) ? $aLookup[0][$this->cliente_default] : $this->cliente_default;
?>
<span id="id_read_on_cliente_default" class="sc-ui-readonly-cliente_default css_cliente_default_line" style="<?php echo $sStyleReadLab_cliente_default; ?>"><?php echo $this->form_format_readonly("cliente_default", str_replace("<", "&lt;", $cliente_default_look)); ?></span><span id="id_read_off_cliente_default" class="css_read_off_cliente_default<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cliente_default; ?>">
 <input class="sc-js-input scFormObjectOdd css_cliente_default_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_cliente_default" type=text name="cliente_default" value="<?php echo $this->form_encode_input($cliente_default) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 style="display: none" alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['cliente_default'] = $this->cliente_default;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;

   $funciones_val_str = "''";
   if (!empty($this->funciones))
   {
       if (is_array($this->funciones))
       {
           $Tmp_array = $this->funciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->funciones);
       }
       $funciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $funciones_val_str)
          {
             $funciones_val_str .= ", ";
          }
          $funciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $busqueda_val_str = "''";
   if (!empty($this->busqueda))
   {
       if (is_array($this->busqueda))
       {
           $Tmp_array = $this->busqueda;
       }
       else
       {
           $Tmp_array = explode(";", $this->busqueda);
       }
       $busqueda_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $busqueda_val_str)
          {
             $busqueda_val_str .= ", ";
          }
          $busqueda_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $report_campo_val_str = "";
   if (!empty($this->report_campo))
   {
       if (is_array($this->report_campo))
       {
           $Tmp_array = $this->report_campo;
       }
       else
       {
           $Tmp_array = explode(";", $this->report_campo);
       }
       $report_campo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $report_campo_val_str)
          {
             $report_campo_val_str .= ", ";
          }
          $report_campo_val_str .= $Tmp_val_cmp;
       }
   }
   $no_tramitar_requisiciones_val_str = "";
   if (!empty($this->no_tramitar_requisiciones))
   {
       if (is_array($this->no_tramitar_requisiciones))
       {
           $Tmp_array = $this->no_tramitar_requisiciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->no_tramitar_requisiciones);
       }
       $no_tramitar_requisiciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $no_tramitar_requisiciones_val_str)
          {
             $no_tramitar_requisiciones_val_str .= ", ";
          }
          $no_tramitar_requisiciones_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT identificacion, concat(identificacion,' - ',razon_social) FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT identificacion, identificacion&' - '&razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT identificacion, identificacion + ' - ' + razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }
   else
   {
       $nm_comando = "SELECT identificacion, identificacion||' - '||razon_social FROM clientes WHERE identificacion = '" . substr($this->Db->qstr($this->cliente_default), 1, -1) . "' ORDER BY identificacion, razon_social";
   }

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_cliente_default'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$this->cliente_default])) ? $aLookup[0][$this->cliente_default] : '';
$cliente_default_look = (isset($aLookup[0][$this->cliente_default])) ? $aLookup[0][$this->cliente_default] : '';
?>
<select id="id_ac_cliente_default" class="scFormObjectOdd sc-ui-autocomp-cliente_default css_cliente_default_obj"><?php if ('' != $this->cliente_default) { ?><option value="<?php echo $this->cliente_default ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cliente_default_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cliente_default_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['resolucion_credito']))
   {
       $this->nm_new_label['resolucion_credito'] = "Resolucion Credito";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $resolucion_credito = $this->resolucion_credito;
   $sStyleHidden_resolucion_credito = '';
   if (isset($this->nmgp_cmp_hidden['resolucion_credito']) && $this->nmgp_cmp_hidden['resolucion_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['resolucion_credito']);
       $sStyleHidden_resolucion_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_resolucion_credito = 'display: none;';
   $sStyleReadInp_resolucion_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['resolucion_credito']) && $this->nmgp_cmp_readonly['resolucion_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['resolucion_credito']);
       $sStyleReadLab_resolucion_credito = '';
       $sStyleReadInp_resolucion_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['resolucion_credito']) && $this->nmgp_cmp_hidden['resolucion_credito'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="resolucion_credito" value="<?php echo $this->form_encode_input($this->resolucion_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_resolucion_credito_line" id="hidden_field_data_resolucion_credito" style="<?php echo $sStyleHidden_resolucion_credito; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_resolucion_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_resolucion_credito_label" style=""><span id="id_label_resolucion_credito"><?php echo $this->nm_new_label['resolucion_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["resolucion_credito"]) &&  $this->nmgp_cmp_readonly["resolucion_credito"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'] = array(); 
}
if ($this->centro != "")
{ 
   $this->nm_clear_val("centro");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'] = array(); 
    }

   $old_value_name = $this->name;
   $old_value_nom_ext = $this->nom_ext;
   $this->nm_tira_formatacao();


   $unformatted_value_name = $this->name;
   $unformatted_value_nom_ext = $this->nom_ext;

   $nm_comando = "SELECT id_factp, concat(prefijo,' - ',resolucion)  FROM factura_parametros  where idcentrocosto IN(0,(SELECT id_sede FROM empresa_subcentrocosto WHERE id=$this->centro limit 1)) and movimiento in (6,99) AND cast(consecutivo AS SIGNED) < cast(valor_final AS SIGNED) and fecha_vence >= DATE(NOW()) ORDER BY prefijo, resolucion";

   $this->name = $old_value_name;
   $this->nom_ext = $old_value_nom_ext;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'][] = $rs->fields[0];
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
   $resolucion_credito_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_credito_1))
          {
              foreach ($this->resolucion_credito_1 as $tmp_resolucion_credito)
              {
                  if (trim($tmp_resolucion_credito) === trim($cadaselect[1])) { $resolucion_credito_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_credito) === trim($cadaselect[1])) { $resolucion_credito_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="resolucion_credito" value="<?php echo $this->form_encode_input($resolucion_credito) . "\">" . $resolucion_credito_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_resolucion_credito();
   $x = 0 ; 
   $resolucion_credito_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->resolucion_credito_1))
          {
              foreach ($this->resolucion_credito_1 as $tmp_resolucion_credito)
              {
                  if (trim($tmp_resolucion_credito) === trim($cadaselect[1])) { $resolucion_credito_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->resolucion_credito) === trim($cadaselect[1])) { $resolucion_credito_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($resolucion_credito_look))
          {
              $resolucion_credito_look = $this->resolucion_credito;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_resolucion_credito\" class=\"css_resolucion_credito_line\" style=\"" .  $sStyleReadLab_resolucion_credito . "\">" . $this->form_format_readonly("resolucion_credito", $this->form_encode_input($resolucion_credito_look)) . "</span><span id=\"id_read_off_resolucion_credito\" class=\"css_read_off_resolucion_credito" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_resolucion_credito . "\">";
   echo " <span id=\"idAjaxSelect_resolucion_credito\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_resolucion_credito_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_resolucion_credito\" name=\"resolucion_credito\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_resolucion_credito'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->resolucion_credito) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->resolucion_credito)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_resolucion_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_resolucion_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_resolucion_credito_dumb = ('' == $sStyleHidden_resolucion_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_resolucion_credito_dumb" style="<?php echo $sStyleHidden_resolucion_credito_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Funciones <?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['funciones']))
   {
       $this->nm_new_label['funciones'] = "Funciones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $funciones = $this->funciones;
   $sStyleHidden_funciones = '';
   if (isset($this->nmgp_cmp_hidden['funciones']) && $this->nmgp_cmp_hidden['funciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['funciones']);
       $sStyleHidden_funciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_funciones = 'display: none;';
   $sStyleReadInp_funciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['funciones']) && $this->nmgp_cmp_readonly['funciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['funciones']);
       $sStyleReadLab_funciones = '';
       $sStyleReadInp_funciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['funciones']) && $this->nmgp_cmp_hidden['funciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="funciones" value="<?php echo $this->form_encode_input($this->funciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->funciones_1 = explode(";", trim($this->funciones));
  } 
  else
  {
      if (empty($this->funciones))
      {
          $this->funciones_1= array(); 
      } 
      else
      {
          $this->funciones_1= $this->funciones; 
          $this->funciones= ""; 
          foreach ($this->funciones_1 as $cada_funciones)
          {
             if (!empty($funciones))
             {
                 $this->funciones.= ";"; 
             } 
             $this->funciones.= $cada_funciones; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_funciones_line" id="hidden_field_data_funciones" style="<?php echo $sStyleHidden_funciones; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_funciones_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["funciones"]) &&  $this->nmgp_cmp_readonly["funciones"] == "on") { 

$funciones_look = "";
 if (in_array("C", $this->funciones_1))  { $funciones_look .= "COTIZAR<br />";} 
 if (in_array("S", $this->funciones_1))  { $funciones_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones_1))  { $funciones_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones_1))  { $funciones_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("P", $this->funciones_1))  { $funciones_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones_1))  { $funciones_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones_1))  { $funciones_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones_1))  { $funciones_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones_1))  { $funciones_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones_1))  { $funciones_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones_1))  { $funciones_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("L", $this->funciones_1))  { $funciones_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones_1))  { $funciones_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones_1))  { $funciones_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones_1))  { $funciones_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("J", $this->funciones_1))  { $funciones_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones_1))  { $funciones_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("G", $this->funciones_1))  { $funciones_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones_1))  { $funciones_look .= "OBSEQUIO<br />";} 
 if (in_array("OC", $this->funciones_1))  { $funciones_look .= " OMITIR CUPO CREDITO<br />";} 
 if (in_array("V", $this->funciones_1))  { $funciones_look .= "CLIENTE x DEFECTO<br />";} 
 if (in_array("I", $this->funciones_1))  { $funciones_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("CR", $this->funciones_1))  { $funciones_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones_1))  { $funciones_look .= "CREAR REMISION<br />";} 
 if (in_array("CN", $this->funciones_1))  { $funciones_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones_1))  { $funciones_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones_1))  { $funciones_look .= "SUPERMERCADO<br />";} 
 if (in_array("FF", $this->funciones_1))  { $funciones_look .= "FACTURAR A CREDITO<br />";} 
?>
<input type="hidden" name="funciones" value="<?php echo $this->form_encode_input($funciones) . "\">" . $funciones_look . ""; ?>
<?php } else { ?>

<?php

$funciones_look = "";
 if (in_array("C", $this->funciones_1))  { $funciones_look .= "COTIZAR<br />";} 
 if (in_array("S", $this->funciones_1))  { $funciones_look .= "CONSULTAR<br />";} 
 if (in_array("U", $this->funciones_1))  { $funciones_look .= "ACTUALIZAR<br />";} 
 if (in_array("A", $this->funciones_1))  { $funciones_look .= "AGREGAR POR LISTA<br />";} 
 if (in_array("P", $this->funciones_1))  { $funciones_look .= "HABILITAR PRECIO <br />";} 
 if (in_array("PZ", $this->funciones_1))  { $funciones_look .= "PRECIO HASTA COSTO<br />";} 
 if (in_array("T", $this->funciones_1))  { $funciones_look .= "PRECIO DEBAJO COSTO<br />";} 
 if (in_array("BC", $this->funciones_1))  { $funciones_look .= "BLOQUEO PVP PROM. BAJO COSTO<br />";} 
 if (in_array("H", $this->funciones_1))  { $funciones_look .= "HABILITAR CANTIDAD<br />";} 
 if (in_array("M", $this->funciones_1))  { $funciones_look .= "DESCUENTO x ITEM<br />";} 
 if (in_array("DG", $this->funciones_1))  { $funciones_look .= "DESCUENTO GENERAL<br />";} 
 if (in_array("L", $this->funciones_1))  { $funciones_look .= "LINEA POR LINEA<br />";} 
 if (in_array("D", $this->funciones_1))  { $funciones_look .= "DEVOLUCION VENTA<br />";} 
 if (in_array("VP", $this->funciones_1))  { $funciones_look .= "VALIDAR PRECIO COT<br />";} 
 if (in_array("K", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (FACT, COT)<br />";} 
 if (in_array("RV", $this->funciones_1))  { $funciones_look .= "VALIDAR EXISTENCIA (REMISION)<br />";} 
 if (in_array("KL", $this->funciones_1))  { $funciones_look .= "COTIZAR SIN EXISTENCIA<br />";} 
 if (in_array("J", $this->funciones_1))  { $funciones_look .= "MODIFICAR FECHA<br />";} 
 if (in_array("O", $this->funciones_1))  { $funciones_look .= "DECIMALES EN PRECIO<br />";} 
 if (in_array("G", $this->funciones_1))  { $funciones_look .= "MODIFICAR VENDEDOR<br />";} 
 if (in_array("OB", $this->funciones_1))  { $funciones_look .= "OBSEQUIO<br />";} 
 if (in_array("OC", $this->funciones_1))  { $funciones_look .= " OMITIR CUPO CREDITO<br />";} 
 if (in_array("V", $this->funciones_1))  { $funciones_look .= "CLIENTE x DEFECTO<br />";} 
 if (in_array("I", $this->funciones_1))  { $funciones_look .= "DETALLES CLIENTE<br />";} 
 if (in_array("CR", $this->funciones_1))  { $funciones_look .= "CONSULTAR REMISION<br />";} 
 if (in_array("EC", $this->funciones_1))  { $funciones_look .= "CREAR REMISION<br />";} 
 if (in_array("CN", $this->funciones_1))  { $funciones_look .= "CAMBIAR NOMBRE ARTICULO<br />";} 
 if (in_array("HI", $this->funciones_1))  { $funciones_look .= "IMP. COTIZACION COMPLETA<br />";} 
 if (in_array("SM", $this->funciones_1))  { $funciones_look .= "SUPERMERCADO<br />";} 
 if (in_array("FF", $this->funciones_1))  { $funciones_look .= "FACTURAR A CREDITO<br />";} 
?>
<span id="id_read_on_funciones" class="css_funciones_line" style="<?php echo $sStyleReadLab_funciones; ?>"><?php echo $this->form_format_readonly("funciones", $this->form_encode_input($funciones_look)); ?></span><span id="id_read_off_funciones" class="css_read_off_funciones css_funciones_line" style="<?php echo $sStyleReadInp_funciones; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_funciones\" style=\"display: inline-block\" class=\"css_funciones_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="C"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'C'; ?>
<?php  if (in_array("C", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="S"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'S'; ?>
<?php  if (in_array("S", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="U"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'U'; ?>
<?php  if (in_array("U", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">ACTUALIZAR</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="A"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'A'; ?>
<?php  if (in_array("A", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">AGREGAR POR LISTA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="P"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'P'; ?>
<?php  if (in_array("P", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR PRECIO </label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="PZ"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'PZ'; ?>
<?php  if (in_array("PZ", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO HASTA COSTO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-7"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="T"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'T'; ?>
<?php  if (in_array("T", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">PRECIO DEBAJO COSTO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-8"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="BC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'BC'; ?>
<?php  if (in_array("BC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">BLOQUEO PVP PROM. BAJO COSTO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-9"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="H"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'H'; ?>
<?php  if (in_array("H", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">HABILITAR CANTIDAD</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-10"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="M"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'M'; ?>
<?php  if (in_array("M", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO x ITEM</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-11"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="DG"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'DG'; ?>
<?php  if (in_array("DG", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DESCUENTO GENERAL</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-12"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="L"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'L'; ?>
<?php  if (in_array("L", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">LINEA POR LINEA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-13"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="D"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'D'; ?>
<?php  if (in_array("D", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DEVOLUCION VENTA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-14"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="VP"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'VP'; ?>
<?php  if (in_array("VP", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR PRECIO COT</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-15"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="K"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'K'; ?>
<?php  if (in_array("K", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (FACT, COT)</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-16"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="RV"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'RV'; ?>
<?php  if (in_array("RV", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VALIDAR EXISTENCIA (REMISION)</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-17"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="KL"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'KL'; ?>
<?php  if (in_array("KL", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">COTIZAR SIN EXISTENCIA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-18"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="J"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'J'; ?>
<?php  if (in_array("J", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR FECHA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-19"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="O"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'O'; ?>
<?php  if (in_array("O", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DECIMALES EN PRECIO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-20"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="G"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'G'; ?>
<?php  if (in_array("G", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">MODIFICAR VENDEDOR</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-21"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="OB"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'OB'; ?>
<?php  if (in_array("OB", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">OBSEQUIO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-22"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="OC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'OC'; ?>
<?php  if (in_array("OC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"> OMITIR CUPO CREDITO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-23"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="V"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'V'; ?>
<?php  if (in_array("V", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CLIENTE x DEFECTO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-24"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="I"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'I'; ?>
<?php  if (in_array("I", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">DETALLES CLIENTE</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-25"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="CR"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'CR'; ?>
<?php  if (in_array("CR", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CONSULTAR REMISION</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-26"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="EC"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'EC'; ?>
<?php  if (in_array("EC", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CREAR REMISION</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-27"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="CN"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'CN'; ?>
<?php  if (in_array("CN", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">CAMBIAR NOMBRE ARTICULO</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-28"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="HI"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'HI'; ?>
<?php  if (in_array("HI", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">IMP. COTIZACION COMPLETA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-29"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="SM"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'SM'; ?>
<?php  if (in_array("SM", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SUPERMERCADO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_funciones_line"><?php $tempOptionId = "id-opt-funciones" . $sc_seq_vert . "-30"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-funciones sc-ui-checkbox-funciones" name="funciones[]" value="FF"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_funciones'][] = 'FF'; ?>
<?php  if (in_array("FF", $this->funciones_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FACTURAR A CREDITO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_funciones" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('funciones', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('funciones', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_funciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_funciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['busqueda']))
   {
       $this->nm_new_label['busqueda'] = "Busqueda";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $busqueda = $this->busqueda;
   $sStyleHidden_busqueda = '';
   if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['busqueda']);
       $sStyleHidden_busqueda = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_busqueda = 'display: none;';
   $sStyleReadInp_busqueda = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['busqueda']) && $this->nmgp_cmp_readonly['busqueda'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['busqueda']);
       $sStyleReadLab_busqueda = '';
       $sStyleReadInp_busqueda = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['busqueda']) && $this->nmgp_cmp_hidden['busqueda'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="busqueda" value="<?php echo $this->form_encode_input($this->busqueda) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->busqueda_1 = explode(";", trim($this->busqueda));
  } 
  else
  {
      if (empty($this->busqueda))
      {
          $this->busqueda_1= array(); 
      } 
      else
      {
          $this->busqueda_1= $this->busqueda; 
          $this->busqueda= ""; 
          foreach ($this->busqueda_1 as $cada_busqueda)
          {
             if (!empty($busqueda))
             {
                 $this->busqueda.= ";"; 
             } 
             $this->busqueda.= $cada_busqueda; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_busqueda_line" id="hidden_field_data_busqueda" style="<?php echo $sStyleHidden_busqueda; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_busqueda_line" style="vertical-align: top;padding: 0px">
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["busqueda"]) &&  $this->nmgp_cmp_readonly["busqueda"] == "on") { 

$busqueda_look = "";
 if (in_array("referencia_anter", $this->busqueda_1))  { $busqueda_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda_1))  { $busqueda_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda_1))  { $busqueda_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda_1))  { $busqueda_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { $busqueda_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { $busqueda_look .= "Lote<br />";} 
?>
<input type="hidden" name="busqueda" value="<?php echo $this->form_encode_input($busqueda) . "\">" . $busqueda_look . ""; ?>
<?php } else { ?>

<?php

$busqueda_look = "";
 if (in_array("referencia_anter", $this->busqueda_1))  { $busqueda_look .= "Referencia<br />";} 
 if (in_array("codigo_bar", $this->busqueda_1))  { $busqueda_look .= "Código de barras<br />";} 
 if (in_array("nombre", $this->busqueda_1))  { $busqueda_look .= "Nombre<br />";} 
 if (in_array("parte_numero", $this->busqueda_1))  { $busqueda_look .= "Parte numero<br />";} 
 if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { $busqueda_look .= "Código de barras proveedor<br />";} 
 if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { $busqueda_look .= "Lote<br />";} 
?>
<span id="id_read_on_busqueda" class="css_busqueda_line" style="<?php echo $sStyleReadLab_busqueda; ?>"><?php echo $this->form_format_readonly("busqueda", $this->form_encode_input($busqueda_look)); ?></span><span id="id_read_off_busqueda" class="css_read_off_busqueda css_busqueda_line" style="<?php echo $sStyleReadInp_busqueda; ?>"><TABLE style="border-collapse: collapse; border-width: 0">
<TR>
  <TD style="padding: 0">
<?php echo "<div id=\"idAjaxCheckbox_busqueda\" style=\"display: inline-block\" class=\"css_busqueda_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="referencia_anter"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = 'referencia_anter'; ?>
<?php  if (in_array("referencia_anter", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Referencia</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="codigo_bar"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = 'codigo_bar'; ?>
<?php  if (in_array("codigo_bar", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="nombre"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = 'nombre'; ?>
<?php  if (in_array("nombre", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Nombre</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="parte_numero"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = 'parte_numero'; ?>
<?php  if (in_array("parte_numero", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Parte numero</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = '(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = \'#id_art#\')'; ?>
<?php  if (in_array("(SELECT codigo_bar_prov FROM articulo_proveedor WHERE codarticulo_interno = idarticulo and codigo_bar_prov = '#id_art#')", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Código de barras proveedor</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_busqueda_line"><?php $tempOptionId = "id-opt-busqueda" . $sc_seq_vert . "-6"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-busqueda sc-ui-checkbox-busqueda" name="busqueda[]" value="(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)"
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['Lookup_busqueda'][] = '(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra=\'#id_art#\' limit 1)'; ?>
<?php  if (in_array("(SELECT codigo_barra FROM exist_lote_consolidado WHERE  articulo=idarticulo and codigo_barra='#id_art#' limit 1)", $this->busqueda_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Lote</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?>  </TD>
</TR>
<TR>
  <TD id="Check_All_busqueda" style="padding: 0">
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_all.gif" ALIGN="absmiddle" onClick="nm_marca_check('busqueda', 'S'); return false;">&nbsp;
   <IMG SRC="<?php echo $this->Ini->path_img_global; ?>/img_select_none.gif" ALIGN="absmiddle" onClick="nm_limpa_check('busqueda', 'S'); return false;">
  </TD>
</TR>
</TABLE>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_busqueda_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_busqueda_text"></span></td></tr></table></td></tr></table> </TD>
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
 $NM_pag_atual = "app_form_edit_users_mob_form0";
 if (isset($this->nmgp_ancora) && $this->nmgp_ancora != "")
 {
     $NM_pag_atual = "app_form_edit_users_mob_form" . $this->nmgp_ancora;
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
  $nm_sc_blocos_da_pag = array(0,1,2,3,4,5,6);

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
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['masterValue']))
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) {
?>
var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['parent_widget']; ?>']");
if (dbParentFrame && dbParentFrame[0] && dbParentFrame[0].contentWindow.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    dbParentFrame[0].contentWindow.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['masterValue']);
?>
}
<?php
    }
    else {
?>
if (parent && parent.scAjaxDetailValue)
{
<?php
        foreach ($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['masterValue'] as $cmp_master => $val_master)
        {
?>
    parent.scAjaxDetailValue('<?php echo $cmp_master ?>', '<?php echo $val_master ?>');
<?php
        }
        unset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['masterValue']);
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
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) {
?>
<script>
 var dbParentFrame = $(parent.document).find("[name='<?php echo $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['parent_widget']; ?>']");
 dbParentFrame[0].contentWindow.scAjaxDetailStatus("app_form_edit_users_mob");
</script>
<?php
    }
    else {
        $sTamanhoIframe = isset($_POST['sc_ifr_height']) && '' != $_POST['sc_ifr_height'] ? '"' . $_POST['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 parent.scAjaxDetailStatus("app_form_edit_users_mob");
 parent.scAjaxDetailHeight("app_form_edit_users_mob", <?php echo $sTamanhoIframe; ?>);
</script>
<?php
    }
}
elseif (isset($_GET['script_case_detail']) && 'Y' == $_GET['script_case_detail'])
{
    if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['dashboard_info']['under_dashboard']) {
    }
    else {
    $sTamanhoIframe = isset($_GET['sc_ifr_height']) && '' != $_GET['sc_ifr_height'] ? '"' . $_GET['sc_ifr_height'] . '"' : '$(document).innerHeight()';
?>
<script>
 if (0 == <?php echo $sTamanhoIframe; ?>) {
  setTimeout(function() {
   parent.scAjaxDetailHeight("app_form_edit_users_mob", <?php echo $sTamanhoIframe; ?>);
  }, 100);
 }
 else {
  parent.scAjaxDetailHeight("app_form_edit_users_mob", <?php echo $sTamanhoIframe; ?>);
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
if ($this->lig_edit_lookup && isset($_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['sc_modal']) && $_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['sc_modal'])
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
		if ($("#sc_b_del_t.sc-unique-btn-8").length && $("#sc_b_del_t.sc-unique-btn-8").is(":visible")) {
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
		if ($("#sc_b_new_t.sc-unique-btn-9").length && $("#sc_b_new_t.sc-unique-btn-9").is(":visible")) {
			nm_move ('novo');
			 return;
		}
		if ($("#sc_b_ins_t.sc-unique-btn-10").length && $("#sc_b_ins_t.sc-unique-btn-10").is(":visible")) {
			nm_atualiza ('incluir');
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
	function scBtnFn_sys_format_hlp() {
		if ($("#sc_b_hlp_t").length && $("#sc_b_hlp_t").is(":visible")) {
			window.open('<?php echo $this->url_webhelp; ?>', '', 'resizable, scrollbars'); 
			 return;
		}
	}
	function scBtnFn_sys_format_sai() {
		if ($("#sc_b_sai_t.sc-unique-btn-5").length && $("#sc_b_sai_t.sc-unique-btn-5").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-6").length && $("#sc_b_sai_t.sc-unique-btn-6").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-7").length && $("#sc_b_sai_t.sc-unique-btn-7").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
			 return;
		}
		if ($("#sc_b_sai_t.sc-unique-btn-12").length && $("#sc_b_sai_t.sc-unique-btn-12").is(":visible")) {
			scFormClose_F6('<?php echo $nm_url_saida; ?>'); return false;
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
$_SESSION['sc_session'][$this->Ini->sc_page]['app_form_edit_users_mob']['buttonStatus'] = $this->nmgp_botoes;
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
