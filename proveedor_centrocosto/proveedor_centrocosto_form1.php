<div id="proveedor_centrocosto_form1" style='<?php echo ($this->tabCssClass["proveedor_centrocosto_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_5" class="scFormTable" width="100%" style="height: 100%;"><?php $sStyleHidden_actividad_ciiu_dumb = ('' == $sStyleHidden_actividad_ciiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_actividad_ciiu_dumb" style="<?php echo $sStyleHidden_actividad_ciiu_dumb; ?>"></TD>
<?php $sStyleHidden_descrip_dumb = ('' == $sStyleHidden_descrip) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_descrip_dumb" style="<?php echo $sStyleHidden_descrip_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['banco']))
   {
       $this->nm_new_label['banco'] = "Banco";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $banco = $this->banco;
   $sStyleHidden_banco = '';
   if (isset($this->nmgp_cmp_hidden['banco']) && $this->nmgp_cmp_hidden['banco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['banco']);
       $sStyleHidden_banco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_banco = 'display: none;';
   $sStyleReadInp_banco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['banco']) && $this->nmgp_cmp_readonly['banco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['banco']);
       $sStyleReadLab_banco = '';
       $sStyleReadInp_banco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['banco']) && $this->nmgp_cmp_hidden['banco'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="banco" value="<?php echo $this->form_encode_input($this->banco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_banco_line" id="hidden_field_data_banco" style="<?php echo $sStyleHidden_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_banco_label"><span id="id_label_banco"><?php echo $this->nm_new_label['banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["banco"]) &&  $this->nmgp_cmp_readonly["banco"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $estado_val_str = "";
   if (!empty($this->estado))
   {
       if (is_array($this->estado))
       {
           $Tmp_array = $this->estado;
       }
       else
       {
           $Tmp_array = explode(";", $this->estado);
       }
       $estado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $estado_val_str)
          {
             $estado_val_str .= ", ";
          }
          $estado_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_val_str = "''";
   if (!empty($this->impuestos))
   {
       if (is_array($this->impuestos))
       {
           $Tmp_array = $this->impuestos;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos);
       }
       $impuestos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_val_str)
          {
             $impuestos_val_str .= ", ";
          }
          $impuestos_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idbanco, nombre  FROM banco  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'][] = $rs->fields[0];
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
   $banco_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->banco_1))
          {
              foreach ($this->banco_1 as $tmp_banco)
              {
                  if (trim($tmp_banco) === trim($cadaselect[1])) { $banco_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->banco) === trim($cadaselect[1])) { $banco_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="banco" value="<?php echo $this->form_encode_input($banco) . "\">" . $banco_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_banco();
   $x = 0 ; 
   $banco_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->banco_1))
          {
              foreach ($this->banco_1 as $tmp_banco)
              {
                  if (trim($tmp_banco) === trim($cadaselect[1])) { $banco_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->banco) === trim($cadaselect[1])) { $banco_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($banco_look))
          {
              $banco_look = $this->banco;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_banco\" class=\"css_banco_line\" style=\"" .  $sStyleReadLab_banco . "\">" . $this->form_encode_input($banco_look) . "</span><span id=\"id_read_off_banco\" style=\"" . $sStyleReadInp_banco . "\">";
   echo " <span id=\"idAjaxSelect_banco\"><select class=\"sc-js-input scFormObjectOdd css_banco_obj\" style=\"\" id=\"id_sc_field_banco\" name=\"banco\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_banco'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->banco) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->banco)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_banco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_banco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['sucursal']))
   {
       $this->nm_new_label['sucursal'] = "Sucursal";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sucursal = $this->sucursal;
   $sStyleHidden_sucursal = '';
   if (isset($this->nmgp_cmp_hidden['sucursal']) && $this->nmgp_cmp_hidden['sucursal'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sucursal']);
       $sStyleHidden_sucursal = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sucursal = 'display: none;';
   $sStyleReadInp_sucursal = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sucursal']) && $this->nmgp_cmp_readonly['sucursal'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sucursal']);
       $sStyleReadLab_sucursal = '';
       $sStyleReadInp_sucursal = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sucursal']) && $this->nmgp_cmp_hidden['sucursal'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="sucursal" value="<?php echo $this->form_encode_input($this->sucursal) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sucursal_line" id="hidden_field_data_sucursal" style="<?php echo $sStyleHidden_sucursal; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sucursal_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sucursal_label"><span id="id_label_sucursal"><?php echo $this->nm_new_label['sucursal']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sucursal"]) &&  $this->nmgp_cmp_readonly["sucursal"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'] = array(); 
}
if ($this->banco != "")
{ 
   $this->nm_clear_val("banco");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'] = array(); 
    }

   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_calificacion = $this->calificacion;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopie = $this->dsctopie;
   $old_value_dsctopronto = $this->dsctopronto;
   $this->nm_tira_formatacao();


   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopie = $this->dsctopie;
   $unformatted_value_dsctopronto = $this->dsctopronto;

   $nm_comando = "SELECT idsucursal, nombre  FROM sucursal_banco where id_banco='$this->banco'  ORDER BY nombre";

   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->calificacion = $old_value_calificacion;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopie = $old_value_dsctopie;
   $this->dsctopronto = $old_value_dsctopronto;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'][] = $rs->fields[0];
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
   $sucursal_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sucursal_1))
          {
              foreach ($this->sucursal_1 as $tmp_sucursal)
              {
                  if (trim($tmp_sucursal) === trim($cadaselect[1])) { $sucursal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sucursal) === trim($cadaselect[1])) { $sucursal_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="sucursal" value="<?php echo $this->form_encode_input($sucursal) . "\">" . $sucursal_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_sucursal();
   $x = 0 ; 
   $sucursal_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->sucursal_1))
          {
              foreach ($this->sucursal_1 as $tmp_sucursal)
              {
                  if (trim($tmp_sucursal) === trim($cadaselect[1])) { $sucursal_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->sucursal) === trim($cadaselect[1])) { $sucursal_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($sucursal_look))
          {
              $sucursal_look = $this->sucursal;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_sucursal\" class=\"css_sucursal_line\" style=\"" .  $sStyleReadLab_sucursal . "\">" . $this->form_encode_input($sucursal_look) . "</span><span id=\"id_read_off_sucursal\" style=\"" . $sStyleReadInp_sucursal . "\">";
   echo " <span id=\"idAjaxSelect_sucursal\"><select class=\"sc-js-input scFormObjectOdd css_sucursal_obj\" style=\"\" id=\"id_sc_field_sucursal\" name=\"sucursal\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_sucursal'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->sucursal) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->sucursal)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sucursal_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sucursal_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_banco_dumb = ('' == $sStyleHidden_banco) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_banco_dumb" style="<?php echo $sStyleHidden_banco_dumb; ?>"></TD>
<?php $sStyleHidden_sucursal_dumb = ('' == $sStyleHidden_sucursal) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sucursal_dumb" style="<?php echo $sStyleHidden_sucursal_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuenta']))
   {
       $this->nm_new_label['tipo_cuenta'] = "Tipo Cuenta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuenta = $this->tipo_cuenta;
   $sStyleHidden_tipo_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuenta']);
       $sStyleHidden_tipo_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuenta = 'display: none;';
   $sStyleReadInp_tipo_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuenta']) && $this->nmgp_cmp_readonly['tipo_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuenta']);
       $sStyleReadLab_tipo_cuenta = '';
       $sStyleReadInp_tipo_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta']) && $this->nmgp_cmp_hidden['tipo_cuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuenta" value="<?php echo $this->form_encode_input($this->tipo_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuenta_line" id="hidden_field_data_tipo_cuenta" style="<?php echo $sStyleHidden_tipo_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta_label"><span id="id_label_tipo_cuenta"><?php echo $this->nm_new_label['tipo_cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta"] == "on") { 

$tipo_cuenta_look = "";
 if ($this->tipo_cuenta == "1") { $tipo_cuenta_look .= "AHORROS" ;} 
 if ($this->tipo_cuenta == "2") { $tipo_cuenta_look .= "CORRIENTE" ;} 
 if (empty($tipo_cuenta_look)) { $tipo_cuenta_look = $this->tipo_cuenta; }
?>
<input type="hidden" name="tipo_cuenta" value="<?php echo $this->form_encode_input($tipo_cuenta) . "\">" . $tipo_cuenta_look . ""; ?>
<?php } else { ?>
<?php

$tipo_cuenta_look = "";
 if ($this->tipo_cuenta == "1") { $tipo_cuenta_look .= "AHORROS" ;} 
 if ($this->tipo_cuenta == "2") { $tipo_cuenta_look .= "CORRIENTE" ;} 
 if (empty($tipo_cuenta_look)) { $tipo_cuenta_look = $this->tipo_cuenta; }
?>
<span id="id_read_on_tipo_cuenta" class="css_tipo_cuenta_line"  style="<?php echo $sStyleReadLab_tipo_cuenta; ?>"><?php echo $this->form_encode_input($tipo_cuenta_look); ?></span><span id="id_read_off_tipo_cuenta" style="<?php echo $sStyleReadInp_tipo_cuenta; ?>">
 <span id="idAjaxSelect_tipo_cuenta"><select class="sc-js-input scFormObjectOdd css_tipo_cuenta_obj" style="" id="id_sc_field_tipo_cuenta" name="tipo_cuenta" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_tipo_cuenta'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipo_cuenta == "1") { echo " selected" ;} ?>>AHORROS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_tipo_cuenta'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipo_cuenta == "2") { echo " selected" ;} ?>>CORRIENTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_tipo_cuenta'][] = '2'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['numero_cuenta']))
    {
        $this->nm_new_label['numero_cuenta'] = "Número Cuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $numero_cuenta = $this->numero_cuenta;
   $sStyleHidden_numero_cuenta = '';
   if (isset($this->nmgp_cmp_hidden['numero_cuenta']) && $this->nmgp_cmp_hidden['numero_cuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['numero_cuenta']);
       $sStyleHidden_numero_cuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_numero_cuenta = 'display: none;';
   $sStyleReadInp_numero_cuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['numero_cuenta']) && $this->nmgp_cmp_readonly['numero_cuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['numero_cuenta']);
       $sStyleReadLab_numero_cuenta = '';
       $sStyleReadInp_numero_cuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['numero_cuenta']) && $this->nmgp_cmp_hidden['numero_cuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_numero_cuenta_line" id="hidden_field_data_numero_cuenta" style="<?php echo $sStyleHidden_numero_cuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_numero_cuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_numero_cuenta_label"><span id="id_label_numero_cuenta"><?php echo $this->nm_new_label['numero_cuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["numero_cuenta"]) &&  $this->nmgp_cmp_readonly["numero_cuenta"] == "on") { 

 ?>
<input type="hidden" name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) . "\">" . $numero_cuenta . ""; ?>
<?php } else { ?>
<span id="id_read_on_numero_cuenta" class="sc-ui-readonly-numero_cuenta css_numero_cuenta_line" style="<?php echo $sStyleReadLab_numero_cuenta; ?>"><?php echo $this->form_encode_input($this->numero_cuenta); ?></span><span id="id_read_off_numero_cuenta" style="white-space: nowrap;<?php echo $sStyleReadInp_numero_cuenta; ?>">
 <input class="sc-js-input scFormObjectOdd css_numero_cuenta_obj" style="" id="id_sc_field_numero_cuenta" type=text name="numero_cuenta" value="<?php echo $this->form_encode_input($numero_cuenta) ?>"
 size=50 maxlength=100 alt="{datatype: 'text', maxLength: 100, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_numero_cuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_numero_cuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tipo_cuenta_dumb = ('' == $sStyleHidden_tipo_cuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipo_cuenta_dumb" style="<?php echo $sStyleHidden_tipo_cuenta_dumb; ?>"></TD>
<?php $sStyleHidden_numero_cuenta_dumb = ('' == $sStyleHidden_numero_cuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_numero_cuenta_dumb" style="<?php echo $sStyleHidden_numero_cuenta_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_6"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_6" class="scFormTable" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempoentrega']))
    {
        $this->nm_new_label['tiempoentrega'] = "Tiempo de entrega (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempoentrega = $this->tiempoentrega;
   $sStyleHidden_tiempoentrega = '';
   if (isset($this->nmgp_cmp_hidden['tiempoentrega']) && $this->nmgp_cmp_hidden['tiempoentrega'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempoentrega']);
       $sStyleHidden_tiempoentrega = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempoentrega = 'display: none;';
   $sStyleReadInp_tiempoentrega = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempoentrega']) && $this->nmgp_cmp_readonly['tiempoentrega'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempoentrega']);
       $sStyleReadLab_tiempoentrega = '';
       $sStyleReadInp_tiempoentrega = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempoentrega']) && $this->nmgp_cmp_hidden['tiempoentrega'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempoentrega" value="<?php echo $this->form_encode_input($tiempoentrega) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempoentrega_line" id="hidden_field_data_tiempoentrega" style="<?php echo $sStyleHidden_tiempoentrega; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempoentrega_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempoentrega_label"><span id="id_label_tiempoentrega"><?php echo $this->nm_new_label['tiempoentrega']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempoentrega"]) &&  $this->nmgp_cmp_readonly["tiempoentrega"] == "on") { 

 ?>
<input type="hidden" name="tiempoentrega" value="<?php echo $this->form_encode_input($tiempoentrega) . "\">" . $tiempoentrega . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempoentrega" class="sc-ui-readonly-tiempoentrega css_tiempoentrega_line" style="<?php echo $sStyleReadLab_tiempoentrega; ?>"><?php echo $this->form_encode_input($this->tiempoentrega); ?></span><span id="id_read_off_tiempoentrega" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempoentrega; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempoentrega_obj" style="" id="id_sc_field_tiempoentrega" type=text name="tiempoentrega" value="<?php echo $this->form_encode_input($tiempoentrega) ?>"
 size=3 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempoentrega']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempoentrega']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempoentrega_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempoentrega_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['calificacion']))
    {
        $this->nm_new_label['calificacion'] = "Calificación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $calificacion = $this->calificacion;
   $sStyleHidden_calificacion = '';
   if (isset($this->nmgp_cmp_hidden['calificacion']) && $this->nmgp_cmp_hidden['calificacion'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['calificacion']);
       $sStyleHidden_calificacion = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_calificacion = 'display: none;';
   $sStyleReadInp_calificacion = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['calificacion']) && $this->nmgp_cmp_readonly['calificacion'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['calificacion']);
       $sStyleReadLab_calificacion = '';
       $sStyleReadInp_calificacion = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['calificacion']) && $this->nmgp_cmp_hidden['calificacion'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="calificacion" value="<?php echo $this->form_encode_input($calificacion) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_calificacion_line" id="hidden_field_data_calificacion" style="<?php echo $sStyleHidden_calificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_calificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_calificacion_label"><span id="id_label_calificacion"><?php echo $this->nm_new_label['calificacion']; ?></span></span><br><input type="hidden" name="calificacion" value="<?php echo $this->form_encode_input($calificacion); ?>"><span id="id_ajax_label_calificacion"><?php echo nl2br($calificacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_calificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_calificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tiempoentrega_dumb = ('' == $sStyleHidden_tiempoentrega) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tiempoentrega_dumb" style="<?php echo $sStyleHidden_tiempoentrega_dumb; ?>"></TD>
<?php $sStyleHidden_calificacion_dumb = ('' == $sStyleHidden_calificacion) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_calificacion_dumb" style="<?php echo $sStyleHidden_calificacion_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cupo_credito']))
    {
        $this->nm_new_label['cupo_credito'] = "Cupo Crédito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cupo_credito = $this->cupo_credito;
   $sStyleHidden_cupo_credito = '';
   if (isset($this->nmgp_cmp_hidden['cupo_credito']) && $this->nmgp_cmp_hidden['cupo_credito'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cupo_credito']);
       $sStyleHidden_cupo_credito = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cupo_credito = 'display: none;';
   $sStyleReadInp_cupo_credito = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cupo_credito']) && $this->nmgp_cmp_readonly['cupo_credito'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cupo_credito']);
       $sStyleReadLab_cupo_credito = '';
       $sStyleReadInp_cupo_credito = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cupo_credito']) && $this->nmgp_cmp_hidden['cupo_credito'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cupo_credito" value="<?php echo $this->form_encode_input($cupo_credito) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cupo_credito_line" id="hidden_field_data_cupo_credito" style="<?php echo $sStyleHidden_cupo_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cupo_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cupo_credito_label"><span id="id_label_cupo_credito"><?php echo $this->nm_new_label['cupo_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cupo_credito"]) &&  $this->nmgp_cmp_readonly["cupo_credito"] == "on") { 

 ?>
<input type="hidden" name="cupo_credito" value="<?php echo $this->form_encode_input($cupo_credito) . "\">" . $cupo_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_cupo_credito" class="sc-ui-readonly-cupo_credito css_cupo_credito_line" style="<?php echo $sStyleReadLab_cupo_credito; ?>"><?php echo $this->form_encode_input($this->cupo_credito); ?></span><span id="id_read_off_cupo_credito" style="white-space: nowrap;<?php echo $sStyleReadInp_cupo_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_cupo_credito_obj" style="" id="id_sc_field_cupo_credito" type=text name="cupo_credito" value="<?php echo $this->form_encode_input($cupo_credito) ?>"
 size=12 alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cupo_credito']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cupo_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cupo_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['termino_pago']))
    {
        $this->nm_new_label['termino_pago'] = "Término Pago (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $termino_pago = $this->termino_pago;
   $sStyleHidden_termino_pago = '';
   if (isset($this->nmgp_cmp_hidden['termino_pago']) && $this->nmgp_cmp_hidden['termino_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['termino_pago']);
       $sStyleHidden_termino_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_termino_pago = 'display: none;';
   $sStyleReadInp_termino_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['termino_pago']) && $this->nmgp_cmp_readonly['termino_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['termino_pago']);
       $sStyleReadLab_termino_pago = '';
       $sStyleReadInp_termino_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['termino_pago']) && $this->nmgp_cmp_hidden['termino_pago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="termino_pago" value="<?php echo $this->form_encode_input($termino_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_termino_pago_line" id="hidden_field_data_termino_pago" style="<?php echo $sStyleHidden_termino_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_termino_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_termino_pago_label"><span id="id_label_termino_pago"><?php echo $this->nm_new_label['termino_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["termino_pago"]) &&  $this->nmgp_cmp_readonly["termino_pago"] == "on") { 

 ?>
<input type="hidden" name="termino_pago" value="<?php echo $this->form_encode_input($termino_pago) . "\">" . $termino_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_termino_pago" class="sc-ui-readonly-termino_pago css_termino_pago_line" style="<?php echo $sStyleReadLab_termino_pago; ?>"><?php echo $this->form_encode_input($this->termino_pago); ?></span><span id="id_read_off_termino_pago" style="white-space: nowrap;<?php echo $sStyleReadInp_termino_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_termino_pago_obj" style="" id="id_sc_field_termino_pago" type=text name="termino_pago" value="<?php echo $this->form_encode_input($termino_pago) ?>"
 size=12 alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['termino_pago']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['termino_pago']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_termino_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_termino_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_cupo_credito_dumb = ('' == $sStyleHidden_cupo_credito) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cupo_credito_dumb" style="<?php echo $sStyleHidden_cupo_credito_dumb; ?>"></TD>
<?php $sStyleHidden_termino_pago_dumb = ('' == $sStyleHidden_termino_pago) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_termino_pago_dumb" style="<?php echo $sStyleHidden_termino_pago_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dsctopie']))
    {
        $this->nm_new_label['dsctopie'] = "Desto. Pie/Fact. (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dsctopie = $this->dsctopie;
   $sStyleHidden_dsctopie = '';
   if (isset($this->nmgp_cmp_hidden['dsctopie']) && $this->nmgp_cmp_hidden['dsctopie'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dsctopie']);
       $sStyleHidden_dsctopie = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dsctopie = 'display: none;';
   $sStyleReadInp_dsctopie = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dsctopie']) && $this->nmgp_cmp_readonly['dsctopie'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dsctopie']);
       $sStyleReadLab_dsctopie = '';
       $sStyleReadInp_dsctopie = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dsctopie']) && $this->nmgp_cmp_hidden['dsctopie'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dsctopie" value="<?php echo $this->form_encode_input($dsctopie) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dsctopie_line" id="hidden_field_data_dsctopie" style="<?php echo $sStyleHidden_dsctopie; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dsctopie_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dsctopie_label"><span id="id_label_dsctopie"><?php echo $this->nm_new_label['dsctopie']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dsctopie"]) &&  $this->nmgp_cmp_readonly["dsctopie"] == "on") { 

 ?>
<input type="hidden" name="dsctopie" value="<?php echo $this->form_encode_input($dsctopie) . "\">" . $dsctopie . ""; ?>
<?php } else { ?>
<span id="id_read_on_dsctopie" class="sc-ui-readonly-dsctopie css_dsctopie_line" style="<?php echo $sStyleReadLab_dsctopie; ?>"><?php echo $this->form_encode_input($this->dsctopie); ?></span><span id="id_read_off_dsctopie" style="white-space: nowrap;<?php echo $sStyleReadInp_dsctopie; ?>">
 <input class="sc-js-input scFormObjectOdd css_dsctopie_obj" style="" id="id_sc_field_dsctopie" type=text name="dsctopie" value="<?php echo $this->form_encode_input($dsctopie) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 12, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopie']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopie']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dsctopie']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dsctopie_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dsctopie_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['dsctopronto']))
    {
        $this->nm_new_label['dsctopronto'] = "Desto. Pronto/Pago (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dsctopronto = $this->dsctopronto;
   $sStyleHidden_dsctopronto = '';
   if (isset($this->nmgp_cmp_hidden['dsctopronto']) && $this->nmgp_cmp_hidden['dsctopronto'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dsctopronto']);
       $sStyleHidden_dsctopronto = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dsctopronto = 'display: none;';
   $sStyleReadInp_dsctopronto = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dsctopronto']) && $this->nmgp_cmp_readonly['dsctopronto'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dsctopronto']);
       $sStyleReadLab_dsctopronto = '';
       $sStyleReadInp_dsctopronto = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dsctopronto']) && $this->nmgp_cmp_hidden['dsctopronto'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dsctopronto" value="<?php echo $this->form_encode_input($dsctopronto) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dsctopronto_line" id="hidden_field_data_dsctopronto" style="<?php echo $sStyleHidden_dsctopronto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dsctopronto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dsctopronto_label"><span id="id_label_dsctopronto"><?php echo $this->nm_new_label['dsctopronto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dsctopronto"]) &&  $this->nmgp_cmp_readonly["dsctopronto"] == "on") { 

 ?>
<input type="hidden" name="dsctopronto" value="<?php echo $this->form_encode_input($dsctopronto) . "\">" . $dsctopronto . ""; ?>
<?php } else { ?>
<span id="id_read_on_dsctopronto" class="sc-ui-readonly-dsctopronto css_dsctopronto_line" style="<?php echo $sStyleReadLab_dsctopronto; ?>"><?php echo $this->form_encode_input($this->dsctopronto); ?></span><span id="id_read_off_dsctopronto" style="white-space: nowrap;<?php echo $sStyleReadInp_dsctopronto; ?>">
 <input class="sc-js-input scFormObjectOdd css_dsctopronto_obj" style="" id="id_sc_field_dsctopronto" type=text name="dsctopronto" value="<?php echo $this->form_encode_input($dsctopronto) ?>"
 size=12 alt="{datatype: 'decimal', maxLength: 12, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopronto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopronto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dsctopronto']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dsctopronto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dsctopronto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_dsctopie_dumb = ('' == $sStyleHidden_dsctopie) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dsctopie_dumb" style="<?php echo $sStyleHidden_dsctopie_dumb; ?>"></TD>
<?php $sStyleHidden_dsctopronto_dumb = ('' == $sStyleHidden_dsctopronto) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dsctopronto_dumb" style="<?php echo $sStyleHidden_dsctopronto_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Impuestos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['impuestos']))
   {
       $this->nm_new_label['impuestos'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impuestos = $this->impuestos;
   $sStyleHidden_impuestos = '';
   if (isset($this->nmgp_cmp_hidden['impuestos']) && $this->nmgp_cmp_hidden['impuestos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impuestos']);
       $sStyleHidden_impuestos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impuestos = 'display: none;';
   $sStyleReadInp_impuestos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impuestos']) && $this->nmgp_cmp_readonly['impuestos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impuestos']);
       $sStyleReadLab_impuestos = '';
       $sStyleReadInp_impuestos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impuestos']) && $this->nmgp_cmp_hidden['impuestos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="impuestos" value="<?php echo $this->form_encode_input($this->impuestos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->impuestos_1 = explode(";", trim($this->impuestos));
  } 
  else
  {
      if (empty($this->impuestos))
      {
          $this->impuestos_1= array(); 
      } 
      else
      {
          $this->impuestos_1= $this->impuestos; 
          $this->impuestos= ""; 
          foreach ($this->impuestos_1 as $cada_impuestos)
          {
             if (!empty($impuestos))
             {
                 $this->impuestos.= ";"; 
             } 
             $this->impuestos.= $cada_impuestos; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_impuestos_line" id="hidden_field_data_impuestos" style="<?php echo $sStyleHidden_impuestos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuestos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuestos_label"><span id="id_label_impuestos"><?php echo $this->nm_new_label['impuestos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuestos"]) &&  $this->nmgp_cmp_readonly["impuestos"] == "on") { 

$impuestos_look = "";
 if (in_array("1", $this->impuestos_1))  { $impuestos_look .= "NO APLICA RET. FUENTE<br />";} 
 if (in_array("2", $this->impuestos_1))  { $impuestos_look .= "RET. ICA<br />";} 
 if (in_array("3", $this->impuestos_1))  { $impuestos_look .= "RET. IVA<br />";} 
 if (in_array("4", $this->impuestos_1))  { $impuestos_look .= "RET.CREE<br />";} 
?>
<input type="hidden" name="impuestos" value="<?php echo $this->form_encode_input($impuestos) . "\">" . $impuestos_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_look = "";
 if (in_array("1", $this->impuestos_1))  { $impuestos_look .= "NO APLICA RET. FUENTE<br />";} 
 if (in_array("2", $this->impuestos_1))  { $impuestos_look .= "RET. ICA<br />";} 
 if (in_array("3", $this->impuestos_1))  { $impuestos_look .= "RET. IVA<br />";} 
 if (in_array("4", $this->impuestos_1))  { $impuestos_look .= "RET.CREE<br />";} 
?>
<span id="id_read_on_impuestos" class="css_impuestos_line" style="<?php echo $sStyleReadLab_impuestos; ?>"><?php echo $this->form_encode_input($impuestos_look); ?></span><span id="id_read_off_impuestos" class="css_impuestos_line" style="<?php echo $sStyleReadInp_impuestos; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos\" style=\"display: inline-block\" class=\"css_impuestos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-1"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_impuestos'][] = '1'; ?>
<?php  if (in_array("1", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">NO APLICA RET. FUENTE</label></TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-2"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_impuestos'][] = '2'; ?>
<?php  if (in_array("2", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">RET. ICA</label></TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-3"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="3"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_impuestos'][] = '3'; ?>
<?php  if (in_array("3", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">RET. IVA</label></TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-4"; ?>
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="4"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['proveedor_centrocosto']['Lookup_impuestos'][] = '4'; ?>
<?php  if (in_array("4", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><label for="<?php echo $tempOptionId ?>">RET.CREE</label></TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
