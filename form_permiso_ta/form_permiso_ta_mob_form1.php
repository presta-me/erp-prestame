<div id="form_permiso_ta_mob_form1" style='<?php echo ($this->tabCssClass["form_permiso_ta_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id']))
   {
       $this->nmgp_cmp_hidden['id'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id']))
           {
               $this->nmgp_cmp_readonly['id'] = 'on';
           }
?>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['elemento_protec']))
   {
       $this->nm_new_label['elemento_protec'] = "Elementos de protección";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $elemento_protec = $this->elemento_protec;
   $sStyleHidden_elemento_protec = '';
   if (isset($this->nmgp_cmp_hidden['elemento_protec']) && $this->nmgp_cmp_hidden['elemento_protec'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['elemento_protec']);
       $sStyleHidden_elemento_protec = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_elemento_protec = 'display: none;';
   $sStyleReadInp_elemento_protec = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['elemento_protec']) && $this->nmgp_cmp_readonly['elemento_protec'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['elemento_protec']);
       $sStyleReadLab_elemento_protec = '';
       $sStyleReadInp_elemento_protec = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['elemento_protec']) && $this->nmgp_cmp_hidden['elemento_protec'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="elemento_protec" value="<?php echo $this->form_encode_input($this->elemento_protec) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->elemento_protec_1 = explode(";", trim($this->elemento_protec));
  } 
  else
  {
      if (empty($this->elemento_protec))
      {
          $this->elemento_protec_1 = array(); 
      } 
      else
      {
          $this->elemento_protec_1 = $this->elemento_protec; 
          $this->elemento_protec= ""; 
          foreach ($this->elemento_protec_1 as $cada_elemento_protec)
          {
             if (!empty($this->elemento_protec))
             {
                 $this->elemento_protec.= ";"; 
             } 
             $this->elemento_protec.= $cada_elemento_protec; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_elemento_protec_line" id="hidden_field_data_elemento_protec" style="<?php echo $sStyleHidden_elemento_protec; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_elemento_protec_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_elemento_protec_label"><span id="id_label_elemento_protec"><?php echo $this->nm_new_label['elemento_protec']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["elemento_protec"]) &&  $this->nmgp_cmp_readonly["elemento_protec"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec'] = array(); 
    }

   $old_value_id_empresa = $this->id_empresa;
   $old_value_fecha_realiza = $this->fecha_realiza;
   $old_value_hora_ini = $this->hora_ini;
   $old_value_hora_fin = $this->hora_fin;
   $old_value_altura_aprox = $this->altura_aprox;
   $old_value_id = $this->id;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_empresa = $this->id_empresa;
   $unformatted_value_fecha_realiza = $this->fecha_realiza;
   $unformatted_value_hora_ini = $this->hora_ini;
   $unformatted_value_hora_fin = $this->hora_fin;
   $unformatted_value_altura_aprox = $this->altura_aprox;
   $unformatted_value_id = $this->id;

   $sistema_acceso_val_str = "''";
   if (!empty($this->sistema_acceso))
   {
       if (is_array($this->sistema_acceso))
       {
           $Tmp_array = $this->sistema_acceso;
       }
       else
       {
           $Tmp_array = explode(";", $this->sistema_acceso);
       }
       $sistema_acceso_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $sistema_acceso_val_str)
          {
             $sistema_acceso_val_str .= ", ";
          }
          $sistema_acceso_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $lista_tar_val_str = "''";
   if (!empty($this->lista_tar))
   {
       if (is_array($this->lista_tar))
       {
           $Tmp_array = $this->lista_tar;
       }
       else
       {
           $Tmp_array = explode(";", $this->lista_tar);
       }
       $lista_tar_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $lista_tar_val_str)
          {
             $lista_tar_val_str .= ", ";
          }
          $lista_tar_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $elemento_protec_val_str = "''";
   if (!empty($this->elemento_protec))
   {
       if (is_array($this->elemento_protec))
       {
           $Tmp_array = $this->elemento_protec;
       }
       else
       {
           $Tmp_array = explode(";", $this->elemento_protec);
       }
       $elemento_protec_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $elemento_protec_val_str)
          {
             $elemento_protec_val_str .= ", ";
          }
          $elemento_protec_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $items_val_str = "''";
   if (!empty($this->items))
   {
       if (is_array($this->items))
       {
           $Tmp_array = $this->items;
       }
       else
       {
           $Tmp_array = explode(";", $this->items);
       }
       $items_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $items_val_str)
          {
             $items_val_str .= ", ";
          }
          $items_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM elementos_epp  ORDER BY descripcion";

   $this->id_empresa = $old_value_id_empresa;
   $this->fecha_realiza = $old_value_fecha_realiza;
   $this->hora_ini = $old_value_hora_ini;
   $this->hora_fin = $old_value_hora_fin;
   $this->altura_aprox = $old_value_altura_aprox;
   $this->id = $old_value_id;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_permiso_ta_mob']['Lookup_elemento_protec'][] = $rs->fields[0];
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
   $elemento_protec_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->elemento_protec_1))
          {
              foreach ($this->elemento_protec_1 as $tmp_elemento_protec)
              {
                  if (trim($tmp_elemento_protec) === trim($cadaselect[1])) { $elemento_protec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->elemento_protec) === trim($cadaselect[1])) { $elemento_protec_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="elemento_protec" value="<?php echo $this->form_encode_input($elemento_protec) . "\">" . $elemento_protec_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_elemento_protec();
   $x = 0 ; 
   $elemento_protec_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->elemento_protec_1))
          {
              foreach ($this->elemento_protec_1 as $tmp_elemento_protec)
              {
                  if (trim($tmp_elemento_protec) === trim($cadaselect[1])) { $elemento_protec_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->elemento_protec) === trim($cadaselect[1])) { $elemento_protec_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_elemento_protec\" class=\"css_elemento_protec_line\" style=\"" .  $sStyleReadLab_elemento_protec . "\">" . $this->form_encode_input($elemento_protec_look) . "</span><span id=\"id_read_off_elemento_protec\" class=\"css_elemento_protec_line\" style=\"" . $sStyleReadInp_elemento_protec . "\">";
   echo "<div id=\"idAjaxCheckbox_elemento_protec\" class=\"css_elemento_protec_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   unset($cadacheck); 
   while (!empty($todo[$x])) 
   {
          $cadacheck = explode("?#?", $todo[$x]) ; 
          if ($y == 5)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd  css_elemento_protec_line\">\r\n";
          $tempOptionId = "id-opt-elemento_protec-" . $x;
          echo "      <input type=checkbox id=\"" . $tempOptionId . "\" class=\"sc-ui-checkbox-elemento_protec sc-ui-checkbox-elemento_protec\" name=\"elemento_protec[]\" value=\"$cadacheck[1]\"" ; 
          foreach ($this->elemento_protec_1 as $Dados)
          {
              if ($Dados === $cadacheck[1])
              {
                  echo " checked" ; 
                  break;
              }
          }
          if (strtoupper($cadacheck[2]) == "S") 
          {
              if (empty($this->elemento_protec)) 
              {
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadacheck[0] . "</label>";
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_elemento_protec_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_elemento_protec_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
