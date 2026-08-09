<div id="form_categories_mob_form2" style='<?php echo ($this->tabCssClass["form_categories_mob_form2"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CUENTAS CONTABLES DEVOLUCION EN COMPRAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['rete_dev_compra']))
   {
       $this->nm_new_label['rete_dev_compra'] = "Porcentaje de  Retención (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $rete_dev_compra = $this->rete_dev_compra;
   $sStyleHidden_rete_dev_compra = '';
   if (isset($this->nmgp_cmp_hidden['rete_dev_compra']) && $this->nmgp_cmp_hidden['rete_dev_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['rete_dev_compra']);
       $sStyleHidden_rete_dev_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_rete_dev_compra = 'display: none;';
   $sStyleReadInp_rete_dev_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['rete_dev_compra']) && $this->nmgp_cmp_readonly['rete_dev_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['rete_dev_compra']);
       $sStyleReadLab_rete_dev_compra = '';
       $sStyleReadInp_rete_dev_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['rete_dev_compra']) && $this->nmgp_cmp_hidden['rete_dev_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="rete_dev_compra" value="<?php echo $this->form_encode_input($this->rete_dev_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_rete_dev_compra_line" id="hidden_field_data_rete_dev_compra" style="<?php echo $sStyleHidden_rete_dev_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_rete_dev_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_rete_dev_compra_label" style=""><span id="id_label_rete_dev_compra"><?php echo $this->nm_new_label['rete_dev_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["rete_dev_compra"]) &&  $this->nmgp_cmp_readonly["rete_dev_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'][] = $rs->fields[0];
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
   $rete_dev_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_dev_compra_1))
          {
              foreach ($this->rete_dev_compra_1 as $tmp_rete_dev_compra)
              {
                  if (trim($tmp_rete_dev_compra) === trim($cadaselect[1])) { $rete_dev_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_dev_compra) === trim($cadaselect[1])) { $rete_dev_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="rete_dev_compra" value="<?php echo $this->form_encode_input($rete_dev_compra) . "\">" . $rete_dev_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_rete_dev_compra();
   $x = 0 ; 
   $rete_dev_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->rete_dev_compra_1))
          {
              foreach ($this->rete_dev_compra_1 as $tmp_rete_dev_compra)
              {
                  if (trim($tmp_rete_dev_compra) === trim($cadaselect[1])) { $rete_dev_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->rete_dev_compra) === trim($cadaselect[1])) { $rete_dev_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($rete_dev_compra_look))
          {
              $rete_dev_compra_look = $this->rete_dev_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_rete_dev_compra\" class=\"css_rete_dev_compra_line\" style=\"" .  $sStyleReadLab_rete_dev_compra . "\">" . $this->form_format_readonly("rete_dev_compra", $this->form_encode_input($rete_dev_compra_look)) . "</span><span id=\"id_read_off_rete_dev_compra\" class=\"css_read_off_rete_dev_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_rete_dev_compra . "\">";
   echo " <span id=\"idAjaxSelect_rete_dev_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_rete_dev_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_rete_dev_compra\" name=\"rete_dev_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_rete_dev_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->rete_dev_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->rete_dev_compra)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_rete_dev_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_rete_dev_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retefuente_compdev']))
   {
       $this->nm_new_label['retefuente_compdev'] = "Retefuente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente_compdev = $this->retefuente_compdev;
   $sStyleHidden_retefuente_compdev = '';
   if (isset($this->nmgp_cmp_hidden['retefuente_compdev']) && $this->nmgp_cmp_hidden['retefuente_compdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente_compdev']);
       $sStyleHidden_retefuente_compdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente_compdev = 'display: none;';
   $sStyleReadInp_retefuente_compdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente_compdev']) && $this->nmgp_cmp_readonly['retefuente_compdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente_compdev']);
       $sStyleReadLab_retefuente_compdev = '';
       $sStyleReadInp_retefuente_compdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente_compdev']) && $this->nmgp_cmp_hidden['retefuente_compdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retefuente_compdev" value="<?php echo $this->form_encode_input($this->retefuente_compdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_compdev_line" id="hidden_field_data_retefuente_compdev" style="<?php echo $sStyleHidden_retefuente_compdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_compdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_compdev_label" style=""><span id="id_label_retefuente_compdev"><?php echo $this->nm_new_label['retefuente_compdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente_compdev"]) &&  $this->nmgp_cmp_readonly["retefuente_compdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'] = array(); 
}
if ($this->rete_dev_compra != "")
{ 
   $this->nm_clear_val("rete_dev_compra");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tipo_retenciones where id='$this->rete_dev_compra')  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'][] = $rs->fields[0];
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
   $retefuente_compdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_compdev_1))
          {
              foreach ($this->retefuente_compdev_1 as $tmp_retefuente_compdev)
              {
                  if (trim($tmp_retefuente_compdev) === trim($cadaselect[1])) { $retefuente_compdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_compdev) === trim($cadaselect[1])) { $retefuente_compdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retefuente_compdev" value="<?php echo $this->form_encode_input($retefuente_compdev) . "\">" . $retefuente_compdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retefuente_compdev();
   $x = 0 ; 
   $retefuente_compdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_compdev_1))
          {
              foreach ($this->retefuente_compdev_1 as $tmp_retefuente_compdev)
              {
                  if (trim($tmp_retefuente_compdev) === trim($cadaselect[1])) { $retefuente_compdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_compdev) === trim($cadaselect[1])) { $retefuente_compdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retefuente_compdev_look))
          {
              $retefuente_compdev_look = $this->retefuente_compdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retefuente_compdev\" class=\"css_retefuente_compdev_line\" style=\"" .  $sStyleReadLab_retefuente_compdev . "\">" . $this->form_format_readonly("retefuente_compdev", $this->form_encode_input($retefuente_compdev_look)) . "</span><span id=\"id_read_off_retefuente_compdev\" class=\"css_read_off_retefuente_compdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retefuente_compdev . "\">";
   echo " <span id=\"idAjaxSelect_retefuente_compdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retefuente_compdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retefuente_compdev\" name=\"retefuente_compdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retefuente_compdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retefuente_compdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_compdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_compdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_dev_compra']))
   {
       $this->nm_new_label['iva_dev_compra'] = "Porcentaje de IVA (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_dev_compra = $this->iva_dev_compra;
   $sStyleHidden_iva_dev_compra = '';
   if (isset($this->nmgp_cmp_hidden['iva_dev_compra']) && $this->nmgp_cmp_hidden['iva_dev_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_dev_compra']);
       $sStyleHidden_iva_dev_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_dev_compra = 'display: none;';
   $sStyleReadInp_iva_dev_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_dev_compra']) && $this->nmgp_cmp_readonly['iva_dev_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_dev_compra']);
       $sStyleReadLab_iva_dev_compra = '';
       $sStyleReadInp_iva_dev_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_dev_compra']) && $this->nmgp_cmp_hidden['iva_dev_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_dev_compra" value="<?php echo $this->form_encode_input($this->iva_dev_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_dev_compra_line" id="hidden_field_data_iva_dev_compra" style="<?php echo $sStyleHidden_iva_dev_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_dev_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_dev_compra_label" style=""><span id="id_label_iva_dev_compra"><?php echo $this->nm_new_label['iva_dev_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_dev_compra"]) &&  $this->nmgp_cmp_readonly["iva_dev_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'][] = $rs->fields[0];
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
   $iva_dev_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_dev_compra_1))
          {
              foreach ($this->iva_dev_compra_1 as $tmp_iva_dev_compra)
              {
                  if (trim($tmp_iva_dev_compra) === trim($cadaselect[1])) { $iva_dev_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_dev_compra) === trim($cadaselect[1])) { $iva_dev_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_dev_compra" value="<?php echo $this->form_encode_input($iva_dev_compra) . "\">" . $iva_dev_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_dev_compra();
   $x = 0 ; 
   $iva_dev_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_dev_compra_1))
          {
              foreach ($this->iva_dev_compra_1 as $tmp_iva_dev_compra)
              {
                  if (trim($tmp_iva_dev_compra) === trim($cadaselect[1])) { $iva_dev_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_dev_compra) === trim($cadaselect[1])) { $iva_dev_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_dev_compra_look))
          {
              $iva_dev_compra_look = $this->iva_dev_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_dev_compra\" class=\"css_iva_dev_compra_line\" style=\"" .  $sStyleReadLab_iva_dev_compra . "\">" . $this->form_format_readonly("iva_dev_compra", $this->form_encode_input($iva_dev_compra_look)) . "</span><span id=\"id_read_off_iva_dev_compra\" class=\"css_read_off_iva_dev_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_dev_compra . "\">";
   echo " <span id=\"idAjaxSelect_iva_dev_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_dev_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_dev_compra\" name=\"iva_dev_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_dev_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_dev_compra)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_dev_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_dev_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_iva_comprasdev']))
   {
       $this->nm_new_label['aux_iva_comprasdev'] = "IVA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_iva_comprasdev = $this->aux_iva_comprasdev;
   $sStyleHidden_aux_iva_comprasdev = '';
   if (isset($this->nmgp_cmp_hidden['aux_iva_comprasdev']) && $this->nmgp_cmp_hidden['aux_iva_comprasdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_iva_comprasdev']);
       $sStyleHidden_aux_iva_comprasdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_iva_comprasdev = 'display: none;';
   $sStyleReadInp_aux_iva_comprasdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_iva_comprasdev']) && $this->nmgp_cmp_readonly['aux_iva_comprasdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_iva_comprasdev']);
       $sStyleReadLab_aux_iva_comprasdev = '';
       $sStyleReadInp_aux_iva_comprasdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_iva_comprasdev']) && $this->nmgp_cmp_hidden['aux_iva_comprasdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_iva_comprasdev" value="<?php echo $this->form_encode_input($this->aux_iva_comprasdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aux_iva_comprasdev_line" id="hidden_field_data_aux_iva_comprasdev" style="<?php echo $sStyleHidden_aux_iva_comprasdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_iva_comprasdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_iva_comprasdev_label" style=""><span id="id_label_aux_iva_comprasdev"><?php echo $this->nm_new_label['aux_iva_comprasdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_iva_comprasdev"]) &&  $this->nmgp_cmp_readonly["aux_iva_comprasdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'] = array(); 
}
if ($this->iva_dev_compra != "")
{ 
   $this->nm_clear_val("iva_dev_compra");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tabla_iva where id='$this->iva_dev_compra')  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'][] = $rs->fields[0];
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
   $aux_iva_comprasdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_comprasdev_1))
          {
              foreach ($this->aux_iva_comprasdev_1 as $tmp_aux_iva_comprasdev)
              {
                  if (trim($tmp_aux_iva_comprasdev) === trim($cadaselect[1])) { $aux_iva_comprasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_comprasdev) === trim($cadaselect[1])) { $aux_iva_comprasdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aux_iva_comprasdev" value="<?php echo $this->form_encode_input($aux_iva_comprasdev) . "\">" . $aux_iva_comprasdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_iva_comprasdev();
   $x = 0 ; 
   $aux_iva_comprasdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_comprasdev_1))
          {
              foreach ($this->aux_iva_comprasdev_1 as $tmp_aux_iva_comprasdev)
              {
                  if (trim($tmp_aux_iva_comprasdev) === trim($cadaselect[1])) { $aux_iva_comprasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_comprasdev) === trim($cadaselect[1])) { $aux_iva_comprasdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aux_iva_comprasdev_look))
          {
              $aux_iva_comprasdev_look = $this->aux_iva_comprasdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_iva_comprasdev\" class=\"css_aux_iva_comprasdev_line\" style=\"" .  $sStyleReadLab_aux_iva_comprasdev . "\">" . $this->form_format_readonly("aux_iva_comprasdev", $this->form_encode_input($aux_iva_comprasdev_look)) . "</span><span id=\"id_read_off_aux_iva_comprasdev\" class=\"css_read_off_aux_iva_comprasdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aux_iva_comprasdev . "\">";
   echo " <span id=\"idAjaxSelect_aux_iva_comprasdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aux_iva_comprasdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aux_iva_comprasdev\" name=\"aux_iva_comprasdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_comprasdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->aux_iva_comprasdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->aux_iva_comprasdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_iva_comprasdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_iva_comprasdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_grav_sinflecompdev']))
   {
       $this->nm_new_label['base_grav_sinflecompdev'] = "Base";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_grav_sinflecompdev = $this->base_grav_sinflecompdev;
   $sStyleHidden_base_grav_sinflecompdev = '';
   if (isset($this->nmgp_cmp_hidden['base_grav_sinflecompdev']) && $this->nmgp_cmp_hidden['base_grav_sinflecompdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_grav_sinflecompdev']);
       $sStyleHidden_base_grav_sinflecompdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_grav_sinflecompdev = 'display: none;';
   $sStyleReadInp_base_grav_sinflecompdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_grav_sinflecompdev']) && $this->nmgp_cmp_readonly['base_grav_sinflecompdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_grav_sinflecompdev']);
       $sStyleReadLab_base_grav_sinflecompdev = '';
       $sStyleReadInp_base_grav_sinflecompdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_grav_sinflecompdev']) && $this->nmgp_cmp_hidden['base_grav_sinflecompdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_grav_sinflecompdev" value="<?php echo $this->form_encode_input($this->base_grav_sinflecompdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_grav_sinflecompdev_line" id="hidden_field_data_base_grav_sinflecompdev" style="<?php echo $sStyleHidden_base_grav_sinflecompdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_grav_sinflecompdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_grav_sinflecompdev_label" style=""><span id="id_label_base_grav_sinflecompdev"><?php echo $this->nm_new_label['base_grav_sinflecompdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_grav_sinflecompdev"]) &&  $this->nmgp_cmp_readonly["base_grav_sinflecompdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . "  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'][] = $rs->fields[0];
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
   $base_grav_sinflecompdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_sinflecompdev_1))
          {
              foreach ($this->base_grav_sinflecompdev_1 as $tmp_base_grav_sinflecompdev)
              {
                  if (trim($tmp_base_grav_sinflecompdev) === trim($cadaselect[1])) { $base_grav_sinflecompdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_sinflecompdev) === trim($cadaselect[1])) { $base_grav_sinflecompdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="base_grav_sinflecompdev" value="<?php echo $this->form_encode_input($base_grav_sinflecompdev) . "\">" . $base_grav_sinflecompdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_base_grav_sinflecompdev();
   $x = 0 ; 
   $base_grav_sinflecompdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_sinflecompdev_1))
          {
              foreach ($this->base_grav_sinflecompdev_1 as $tmp_base_grav_sinflecompdev)
              {
                  if (trim($tmp_base_grav_sinflecompdev) === trim($cadaselect[1])) { $base_grav_sinflecompdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_sinflecompdev) === trim($cadaselect[1])) { $base_grav_sinflecompdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($base_grav_sinflecompdev_look))
          {
              $base_grav_sinflecompdev_look = $this->base_grav_sinflecompdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_base_grav_sinflecompdev\" class=\"css_base_grav_sinflecompdev_line\" style=\"" .  $sStyleReadLab_base_grav_sinflecompdev . "\">" . $this->form_format_readonly("base_grav_sinflecompdev", $this->form_encode_input($base_grav_sinflecompdev_look)) . "</span><span id=\"id_read_off_base_grav_sinflecompdev\" class=\"css_read_off_base_grav_sinflecompdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_base_grav_sinflecompdev . "\">";
   echo " <span id=\"idAjaxSelect_base_grav_sinflecompdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_base_grav_sinflecompdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_base_grav_sinflecompdev\" name=\"base_grav_sinflecompdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecompdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->base_grav_sinflecompdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->base_grav_sinflecompdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_grav_sinflecompdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_grav_sinflecompdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['imp_consumo_devcompra']))
    {
        $this->nm_new_label['imp_consumo_devcompra'] = "Imp. Consumo (INC)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $sStyleHidden_imp_consumo_devcompra = '';
   if (isset($this->nmgp_cmp_hidden['imp_consumo_devcompra']) && $this->nmgp_cmp_hidden['imp_consumo_devcompra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imp_consumo_devcompra']);
       $sStyleHidden_imp_consumo_devcompra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imp_consumo_devcompra = 'display: none;';
   $sStyleReadInp_imp_consumo_devcompra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imp_consumo_devcompra']) && $this->nmgp_cmp_readonly['imp_consumo_devcompra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imp_consumo_devcompra']);
       $sStyleReadLab_imp_consumo_devcompra = '';
       $sStyleReadInp_imp_consumo_devcompra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imp_consumo_devcompra']) && $this->nmgp_cmp_hidden['imp_consumo_devcompra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imp_consumo_devcompra" value="<?php echo $this->form_encode_input($imp_consumo_devcompra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imp_consumo_devcompra_line" id="hidden_field_data_imp_consumo_devcompra" style="<?php echo $sStyleHidden_imp_consumo_devcompra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imp_consumo_devcompra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imp_consumo_devcompra_label" style=""><span id="id_label_imp_consumo_devcompra"><?php echo $this->nm_new_label['imp_consumo_devcompra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["imp_consumo_devcompra"]) &&  $this->nmgp_cmp_readonly["imp_consumo_devcompra"] == "on") { 

 ?>
<input type="hidden" name="imp_consumo_devcompra" value="<?php echo $this->form_encode_input($imp_consumo_devcompra) . "\">" . $imp_consumo_devcompra . ""; ?>
<?php } else { ?>

<?php
$aRecData['imp_consumo_devcompra'] = $this->imp_consumo_devcompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("imp_consumo_devcompra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->imp_consumo_devcompra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->imp_consumo_devcompra)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_imp_consumo_devcompra])) ? $aLookup[0][$unformatted_value_imp_consumo_devcompra] : $this->imp_consumo_devcompra;
$imp_consumo_devcompra_look = (isset($aLookup[0][$unformatted_value_imp_consumo_devcompra])) ? $aLookup[0][$unformatted_value_imp_consumo_devcompra] : $this->imp_consumo_devcompra;
?>
<span id="id_read_on_imp_consumo_devcompra" class="sc-ui-readonly-imp_consumo_devcompra css_imp_consumo_devcompra_line" style="<?php echo $sStyleReadLab_imp_consumo_devcompra; ?>"><?php echo $this->form_format_readonly("imp_consumo_devcompra", str_replace("<", "&lt;", $imp_consumo_devcompra_look)); ?></span><span id="id_read_off_imp_consumo_devcompra" class="css_read_off_imp_consumo_devcompra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_imp_consumo_devcompra; ?>">
 <input class="sc-js-input scFormObjectOdd css_imp_consumo_devcompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_imp_consumo_devcompra" type=text name="imp_consumo_devcompra" value="<?php echo $this->form_encode_input($imp_consumo_devcompra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['imp_consumo_devcompra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['imp_consumo_devcompra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['imp_consumo_devcompra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['imp_consumo_devcompra'] = $this->imp_consumo_devcompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("imp_consumo_devcompra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->imp_consumo_devcompra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->imp_consumo_devcompra)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_devcompra'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_imp_consumo_devcompra])) ? $aLookup[0][$unformatted_value_imp_consumo_devcompra] : '';
$imp_consumo_devcompra_look = (isset($aLookup[0][$unformatted_value_imp_consumo_devcompra])) ? $aLookup[0][$unformatted_value_imp_consumo_devcompra] : '';
?>
<input type="text" id="id_ac_imp_consumo_devcompra" name="imp_consumo_devcompra_autocomp" class="scFormObjectOdd sc-ui-autocomp-imp_consumo_devcompra sc-js-input css_imp_consumo_devcompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imp_consumo_devcompra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imp_consumo_devcompra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sob_tasa_devcompra']))
    {
        $this->nm_new_label['sob_tasa_devcompra'] = "Otros Imp.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $sStyleHidden_sob_tasa_devcompra = '';
   if (isset($this->nmgp_cmp_hidden['sob_tasa_devcompra']) && $this->nmgp_cmp_hidden['sob_tasa_devcompra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sob_tasa_devcompra']);
       $sStyleHidden_sob_tasa_devcompra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sob_tasa_devcompra = 'display: none;';
   $sStyleReadInp_sob_tasa_devcompra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sob_tasa_devcompra']) && $this->nmgp_cmp_readonly['sob_tasa_devcompra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sob_tasa_devcompra']);
       $sStyleReadLab_sob_tasa_devcompra = '';
       $sStyleReadInp_sob_tasa_devcompra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sob_tasa_devcompra']) && $this->nmgp_cmp_hidden['sob_tasa_devcompra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sob_tasa_devcompra" value="<?php echo $this->form_encode_input($sob_tasa_devcompra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sob_tasa_devcompra_line" id="hidden_field_data_sob_tasa_devcompra" style="<?php echo $sStyleHidden_sob_tasa_devcompra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sob_tasa_devcompra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sob_tasa_devcompra_label" style=""><span id="id_label_sob_tasa_devcompra"><?php echo $this->nm_new_label['sob_tasa_devcompra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sob_tasa_devcompra"]) &&  $this->nmgp_cmp_readonly["sob_tasa_devcompra"] == "on") { 

 ?>
<input type="hidden" name="sob_tasa_devcompra" value="<?php echo $this->form_encode_input($sob_tasa_devcompra) . "\">" . $sob_tasa_devcompra . ""; ?>
<?php } else { ?>

<?php
$aRecData['sob_tasa_devcompra'] = $this->sob_tasa_devcompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("sob_tasa_devcompra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->sob_tasa_devcompra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->sob_tasa_devcompra)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_sob_tasa_devcompra])) ? $aLookup[0][$unformatted_value_sob_tasa_devcompra] : $this->sob_tasa_devcompra;
$sob_tasa_devcompra_look = (isset($aLookup[0][$unformatted_value_sob_tasa_devcompra])) ? $aLookup[0][$unformatted_value_sob_tasa_devcompra] : $this->sob_tasa_devcompra;
?>
<span id="id_read_on_sob_tasa_devcompra" class="sc-ui-readonly-sob_tasa_devcompra css_sob_tasa_devcompra_line" style="<?php echo $sStyleReadLab_sob_tasa_devcompra; ?>"><?php echo $this->form_format_readonly("sob_tasa_devcompra", str_replace("<", "&lt;", $sob_tasa_devcompra_look)); ?></span><span id="id_read_off_sob_tasa_devcompra" class="css_read_off_sob_tasa_devcompra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sob_tasa_devcompra; ?>">
 <input class="sc-js-input scFormObjectOdd css_sob_tasa_devcompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_sob_tasa_devcompra" type=text name="sob_tasa_devcompra" value="<?php echo $this->form_encode_input($sob_tasa_devcompra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sob_tasa_devcompra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sob_tasa_devcompra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sob_tasa_devcompra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['sob_tasa_devcompra'] = $this->sob_tasa_devcompra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("sob_tasa_devcompra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->sob_tasa_devcompra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->sob_tasa_devcompra)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_devcompra'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_sob_tasa_devcompra])) ? $aLookup[0][$unformatted_value_sob_tasa_devcompra] : '';
$sob_tasa_devcompra_look = (isset($aLookup[0][$unformatted_value_sob_tasa_devcompra])) ? $aLookup[0][$unformatted_value_sob_tasa_devcompra] : '';
?>
<input type="text" id="id_ac_sob_tasa_devcompra" name="sob_tasa_devcompra_autocomp" class="scFormObjectOdd sc-ui-autocomp-sob_tasa_devcompra sc-js-input css_sob_tasa_devcompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sob_tasa_devcompra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sob_tasa_devcompra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['impuestos_devcompra']))
   {
       $this->nm_new_label['impuestos_devcompra'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impuestos_devcompra = $this->impuestos_devcompra;
   $sStyleHidden_impuestos_devcompra = '';
   if (isset($this->nmgp_cmp_hidden['impuestos_devcompra']) && $this->nmgp_cmp_hidden['impuestos_devcompra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impuestos_devcompra']);
       $sStyleHidden_impuestos_devcompra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impuestos_devcompra = 'display: none;';
   $sStyleReadInp_impuestos_devcompra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impuestos_devcompra']) && $this->nmgp_cmp_readonly['impuestos_devcompra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impuestos_devcompra']);
       $sStyleReadLab_impuestos_devcompra = '';
       $sStyleReadInp_impuestos_devcompra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impuestos_devcompra']) && $this->nmgp_cmp_hidden['impuestos_devcompra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="impuestos_devcompra" value="<?php echo $this->form_encode_input($this->impuestos_devcompra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->impuestos_devcompra_1 = explode(";", trim($this->impuestos_devcompra));
  } 
  else
  {
      if (empty($this->impuestos_devcompra))
      {
          $this->impuestos_devcompra_1= array(); 
      } 
      else
      {
          $this->impuestos_devcompra_1= $this->impuestos_devcompra; 
          $this->impuestos_devcompra= ""; 
          foreach ($this->impuestos_devcompra_1 as $cada_impuestos_devcompra)
          {
             if (!empty($impuestos_devcompra))
             {
                 $this->impuestos_devcompra.= ";"; 
             } 
             $this->impuestos_devcompra.= $cada_impuestos_devcompra; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_impuestos_devcompra_line" id="hidden_field_data_impuestos_devcompra" style="<?php echo $sStyleHidden_impuestos_devcompra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuestos_devcompra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuestos_devcompra_label" style=""><span id="id_label_impuestos_devcompra"><?php echo $this->nm_new_label['impuestos_devcompra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuestos_devcompra"]) &&  $this->nmgp_cmp_readonly["impuestos_devcompra"] == "on") { 

$impuestos_devcompra_look = "";
 if (in_array("3", $this->impuestos_devcompra_1))  { $impuestos_devcompra_look .= "Calcular INC<br />";} 
 if (in_array("4", $this->impuestos_devcompra_1))  { $impuestos_devcompra_look .= "Calcular Otros Imp.<br />";} 
?>
<input type="hidden" name="impuestos_devcompra" value="<?php echo $this->form_encode_input($impuestos_devcompra) . "\">" . $impuestos_devcompra_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_devcompra_look = "";
 if (in_array("3", $this->impuestos_devcompra_1))  { $impuestos_devcompra_look .= "Calcular INC<br />";} 
 if (in_array("4", $this->impuestos_devcompra_1))  { $impuestos_devcompra_look .= "Calcular Otros Imp.<br />";} 
?>
<span id="id_read_on_impuestos_devcompra" class="css_impuestos_devcompra_line" style="<?php echo $sStyleReadLab_impuestos_devcompra; ?>"><?php echo $this->form_format_readonly("impuestos_devcompra", $this->form_encode_input($impuestos_devcompra_look)); ?></span><span id="id_read_off_impuestos_devcompra" class="css_read_off_impuestos_devcompra css_impuestos_devcompra_line" style="<?php echo $sStyleReadInp_impuestos_devcompra; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos_devcompra\" style=\"display: inline-block\" class=\"css_impuestos_devcompra_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_devcompra_line"><?php $tempOptionId = "id-opt-impuestos_devcompra" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_devcompra sc-ui-checkbox-impuestos_devcompra sc-js-input" name="impuestos_devcompra[]" value="3"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_devcompra'][] = '3'; ?>
<?php  if (in_array("3", $this->impuestos_devcompra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular INC</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_devcompra_line"><?php $tempOptionId = "id-opt-impuestos_devcompra" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_devcompra sc-ui-checkbox-impuestos_devcompra sc-js-input" name="impuestos_devcompra[]" value="4"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_devcompra'][] = '4'; ?>
<?php  if (in_array("4", $this->impuestos_devcompra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular Otros Imp.</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_devcompra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_devcompra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_impuestos_devcompra_dumb = ('' == $sStyleHidden_impuestos_devcompra) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_impuestos_devcompra_dumb" style="<?php echo $sStyleHidden_impuestos_devcompra_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CUENTAS CONTABLES DEVOLUCION EN VENTAS<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retegrupo_dev']))
   {
       $this->nm_new_label['retegrupo_dev'] = "Porcentaje de  Retención (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retegrupo_dev = $this->retegrupo_dev;
   $sStyleHidden_retegrupo_dev = '';
   if (isset($this->nmgp_cmp_hidden['retegrupo_dev']) && $this->nmgp_cmp_hidden['retegrupo_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retegrupo_dev']);
       $sStyleHidden_retegrupo_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retegrupo_dev = 'display: none;';
   $sStyleReadInp_retegrupo_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retegrupo_dev']) && $this->nmgp_cmp_readonly['retegrupo_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retegrupo_dev']);
       $sStyleReadLab_retegrupo_dev = '';
       $sStyleReadInp_retegrupo_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retegrupo_dev']) && $this->nmgp_cmp_hidden['retegrupo_dev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retegrupo_dev" value="<?php echo $this->form_encode_input($this->retegrupo_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retegrupo_dev_line" id="hidden_field_data_retegrupo_dev" style="<?php echo $sStyleHidden_retegrupo_dev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retegrupo_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retegrupo_dev_label" style=""><span id="id_label_retegrupo_dev"><?php echo $this->nm_new_label['retegrupo_dev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retegrupo_dev"]) &&  $this->nmgp_cmp_readonly["retegrupo_dev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tipo_retenciones  ORDER BY porcentaje, descripcion";
   }

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'][] = $rs->fields[0];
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
   $retegrupo_dev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_dev_1))
          {
              foreach ($this->retegrupo_dev_1 as $tmp_retegrupo_dev)
              {
                  if (trim($tmp_retegrupo_dev) === trim($cadaselect[1])) { $retegrupo_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo_dev) === trim($cadaselect[1])) { $retegrupo_dev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retegrupo_dev" value="<?php echo $this->form_encode_input($retegrupo_dev) . "\">" . $retegrupo_dev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retegrupo_dev();
   $x = 0 ; 
   $retegrupo_dev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_dev_1))
          {
              foreach ($this->retegrupo_dev_1 as $tmp_retegrupo_dev)
              {
                  if (trim($tmp_retegrupo_dev) === trim($cadaselect[1])) { $retegrupo_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo_dev) === trim($cadaselect[1])) { $retegrupo_dev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retegrupo_dev_look))
          {
              $retegrupo_dev_look = $this->retegrupo_dev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retegrupo_dev\" class=\"css_retegrupo_dev_line\" style=\"" .  $sStyleReadLab_retegrupo_dev . "\">" . $this->form_format_readonly("retegrupo_dev", $this->form_encode_input($retegrupo_dev_look)) . "</span><span id=\"id_read_off_retegrupo_dev\" class=\"css_read_off_retegrupo_dev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retegrupo_dev . "\">";
   echo " <span id=\"idAjaxSelect_retegrupo_dev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retegrupo_dev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retegrupo_dev\" name=\"retegrupo_dev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_dev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retegrupo_dev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retegrupo_dev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retegrupo_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retegrupo_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retefuente_vtadev']))
   {
       $this->nm_new_label['retefuente_vtadev'] = "Retefuente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente_vtadev = $this->retefuente_vtadev;
   $sStyleHidden_retefuente_vtadev = '';
   if (isset($this->nmgp_cmp_hidden['retefuente_vtadev']) && $this->nmgp_cmp_hidden['retefuente_vtadev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente_vtadev']);
       $sStyleHidden_retefuente_vtadev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente_vtadev = 'display: none;';
   $sStyleReadInp_retefuente_vtadev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente_vtadev']) && $this->nmgp_cmp_readonly['retefuente_vtadev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente_vtadev']);
       $sStyleReadLab_retefuente_vtadev = '';
       $sStyleReadInp_retefuente_vtadev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente_vtadev']) && $this->nmgp_cmp_hidden['retefuente_vtadev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retefuente_vtadev" value="<?php echo $this->form_encode_input($this->retefuente_vtadev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_vtadev_line" id="hidden_field_data_retefuente_vtadev" style="<?php echo $sStyleHidden_retefuente_vtadev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_vtadev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_vtadev_label" style=""><span id="id_label_retefuente_vtadev"><?php echo $this->nm_new_label['retefuente_vtadev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente_vtadev"]) &&  $this->nmgp_cmp_readonly["retefuente_vtadev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'] = array(); 
}
if ($this->retegrupo_dev != "")
{ 
   $this->nm_clear_val("retegrupo_dev");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tipo_retenciones where id='$this->retegrupo_dev')  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'][] = $rs->fields[0];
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
   $retefuente_vtadev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_vtadev_1))
          {
              foreach ($this->retefuente_vtadev_1 as $tmp_retefuente_vtadev)
              {
                  if (trim($tmp_retefuente_vtadev) === trim($cadaselect[1])) { $retefuente_vtadev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_vtadev) === trim($cadaselect[1])) { $retefuente_vtadev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retefuente_vtadev" value="<?php echo $this->form_encode_input($retefuente_vtadev) . "\">" . $retefuente_vtadev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retefuente_vtadev();
   $x = 0 ; 
   $retefuente_vtadev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_vtadev_1))
          {
              foreach ($this->retefuente_vtadev_1 as $tmp_retefuente_vtadev)
              {
                  if (trim($tmp_retefuente_vtadev) === trim($cadaselect[1])) { $retefuente_vtadev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_vtadev) === trim($cadaselect[1])) { $retefuente_vtadev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retefuente_vtadev_look))
          {
              $retefuente_vtadev_look = $this->retefuente_vtadev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retefuente_vtadev\" class=\"css_retefuente_vtadev_line\" style=\"" .  $sStyleReadLab_retefuente_vtadev . "\">" . $this->form_format_readonly("retefuente_vtadev", $this->form_encode_input($retefuente_vtadev_look)) . "</span><span id=\"id_read_off_retefuente_vtadev\" class=\"css_read_off_retefuente_vtadev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retefuente_vtadev . "\">";
   echo " <span id=\"idAjaxSelect_retefuente_vtadev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retefuente_vtadev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retefuente_vtadev\" name=\"retefuente_vtadev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vtadev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retefuente_vtadev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retefuente_vtadev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_vtadev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_vtadev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_dev']))
   {
       $this->nm_new_label['iva_dev'] = "Porcentaje de IVA (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_dev = $this->iva_dev;
   $sStyleHidden_iva_dev = '';
   if (isset($this->nmgp_cmp_hidden['iva_dev']) && $this->nmgp_cmp_hidden['iva_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_dev']);
       $sStyleHidden_iva_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_dev = 'display: none;';
   $sStyleReadInp_iva_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_dev']) && $this->nmgp_cmp_readonly['iva_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_dev']);
       $sStyleReadLab_iva_dev = '';
       $sStyleReadInp_iva_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_dev']) && $this->nmgp_cmp_hidden['iva_dev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_dev" value="<?php echo $this->form_encode_input($this->iva_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_dev_line" id="hidden_field_data_iva_dev" style="<?php echo $sStyleHidden_iva_dev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_dev_label" style=""><span id="id_label_iva_dev"><?php echo $this->nm_new_label['iva_dev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_dev"]) &&  $this->nmgp_cmp_readonly["iva_dev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $ocultar_venta_val_str = "";
   if (!empty($this->ocultar_venta))
   {
       if (is_array($this->ocultar_venta))
       {
           $Tmp_array = $this->ocultar_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->ocultar_venta);
       }
       $ocultar_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $ocultar_venta_val_str)
          {
             $ocultar_venta_val_str .= ", ";
          }
          $ocultar_venta_val_str .= $Tmp_val_cmp;
       }
   }
   $impuestos_compra_val_str = "''";
   if (!empty($this->impuestos_compra))
   {
       if (is_array($this->impuestos_compra))
       {
           $Tmp_array = $this->impuestos_compra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_compra);
       }
       $impuestos_compra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_compra_val_str)
          {
             $impuestos_compra_val_str .= ", ";
          }
          $impuestos_compra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_devcompra_val_str = "''";
   if (!empty($this->impuestos_devcompra))
   {
       if (is_array($this->impuestos_devcompra))
       {
           $Tmp_array = $this->impuestos_devcompra;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_devcompra);
       }
       $impuestos_devcompra_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_devcompra_val_str)
          {
             $impuestos_devcompra_val_str .= ", ";
          }
          $impuestos_devcompra_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $impuestos_venta_val_str = "''";
   if (!empty($this->impuestos_venta))
   {
       if (is_array($this->impuestos_venta))
       {
           $Tmp_array = $this->impuestos_venta;
       }
       else
       {
           $Tmp_array = explode(";", $this->impuestos_venta);
       }
       $impuestos_venta_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $impuestos_venta_val_str)
          {
             $impuestos_venta_val_str .= ", ";
          }
          $impuestos_venta_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $g_gastos_val_str = "";
   if (!empty($this->g_gastos))
   {
       if (is_array($this->g_gastos))
       {
           $Tmp_array = $this->g_gastos;
       }
       else
       {
           $Tmp_array = explode(";", $this->g_gastos);
       }
       $g_gastos_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $g_gastos_val_str)
          {
             $g_gastos_val_str .= ", ";
          }
          $g_gastos_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(porcentaje,' ', descripcion)  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, porcentaje&' '&descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, porcentaje + ' ' + descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }
   else
   {
       $nm_comando = "SELECT id, porcentaje||' '||descripcion  FROM tabla_iva  ORDER BY porcentaje, descripcion";
   }

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'][] = $rs->fields[0];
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
   $iva_dev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_dev_1))
          {
              foreach ($this->iva_dev_1 as $tmp_iva_dev)
              {
                  if (trim($tmp_iva_dev) === trim($cadaselect[1])) { $iva_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_dev) === trim($cadaselect[1])) { $iva_dev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_dev" value="<?php echo $this->form_encode_input($iva_dev) . "\">" . $iva_dev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_dev();
   $x = 0 ; 
   $iva_dev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_dev_1))
          {
              foreach ($this->iva_dev_1 as $tmp_iva_dev)
              {
                  if (trim($tmp_iva_dev) === trim($cadaselect[1])) { $iva_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_dev) === trim($cadaselect[1])) { $iva_dev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_dev_look))
          {
              $iva_dev_look = $this->iva_dev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_dev\" class=\"css_iva_dev_line\" style=\"" .  $sStyleReadLab_iva_dev . "\">" . $this->form_format_readonly("iva_dev", $this->form_encode_input($iva_dev_look)) . "</span><span id=\"id_read_off_iva_dev\" class=\"css_read_off_iva_dev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_dev . "\">";
   echo " <span id=\"idAjaxSelect_iva_dev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_dev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_dev\" name=\"iva_dev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_dev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_dev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_dev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_iva_devventas']))
   {
       $this->nm_new_label['aux_iva_devventas'] = "IVA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_iva_devventas = $this->aux_iva_devventas;
   $sStyleHidden_aux_iva_devventas = '';
   if (isset($this->nmgp_cmp_hidden['aux_iva_devventas']) && $this->nmgp_cmp_hidden['aux_iva_devventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_iva_devventas']);
       $sStyleHidden_aux_iva_devventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_iva_devventas = 'display: none;';
   $sStyleReadInp_aux_iva_devventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_iva_devventas']) && $this->nmgp_cmp_readonly['aux_iva_devventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_iva_devventas']);
       $sStyleReadLab_aux_iva_devventas = '';
       $sStyleReadInp_aux_iva_devventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_iva_devventas']) && $this->nmgp_cmp_hidden['aux_iva_devventas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_iva_devventas" value="<?php echo $this->form_encode_input($this->aux_iva_devventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aux_iva_devventas_line" id="hidden_field_data_aux_iva_devventas" style="<?php echo $sStyleHidden_aux_iva_devventas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_iva_devventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_iva_devventas_label" style=""><span id="id_label_aux_iva_devventas"><?php echo $this->nm_new_label['aux_iva_devventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_iva_devventas"]) &&  $this->nmgp_cmp_readonly["aux_iva_devventas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'] = array(); 
}
if ($this->iva_dev != "")
{ 
   $this->nm_clear_val("iva_dev");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tabla_iva where id='$this->iva_dev')  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'][] = $rs->fields[0];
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
   $aux_iva_devventas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_devventas_1))
          {
              foreach ($this->aux_iva_devventas_1 as $tmp_aux_iva_devventas)
              {
                  if (trim($tmp_aux_iva_devventas) === trim($cadaselect[1])) { $aux_iva_devventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_devventas) === trim($cadaselect[1])) { $aux_iva_devventas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aux_iva_devventas" value="<?php echo $this->form_encode_input($aux_iva_devventas) . "\">" . $aux_iva_devventas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_iva_devventas();
   $x = 0 ; 
   $aux_iva_devventas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_devventas_1))
          {
              foreach ($this->aux_iva_devventas_1 as $tmp_aux_iva_devventas)
              {
                  if (trim($tmp_aux_iva_devventas) === trim($cadaselect[1])) { $aux_iva_devventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_devventas) === trim($cadaselect[1])) { $aux_iva_devventas_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aux_iva_devventas_look))
          {
              $aux_iva_devventas_look = $this->aux_iva_devventas;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_iva_devventas\" class=\"css_aux_iva_devventas_line\" style=\"" .  $sStyleReadLab_aux_iva_devventas . "\">" . $this->form_format_readonly("aux_iva_devventas", $this->form_encode_input($aux_iva_devventas_look)) . "</span><span id=\"id_read_off_aux_iva_devventas\" class=\"css_read_off_aux_iva_devventas" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aux_iva_devventas . "\">";
   echo " <span id=\"idAjaxSelect_aux_iva_devventas\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aux_iva_devventas_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aux_iva_devventas\" name=\"aux_iva_devventas\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_devventas'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->aux_iva_devventas) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->aux_iva_devventas)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_iva_devventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_iva_devventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_grav_ventasdev']))
   {
       $this->nm_new_label['base_grav_ventasdev'] = "Base";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_grav_ventasdev = $this->base_grav_ventasdev;
   $sStyleHidden_base_grav_ventasdev = '';
   if (isset($this->nmgp_cmp_hidden['base_grav_ventasdev']) && $this->nmgp_cmp_hidden['base_grav_ventasdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_grav_ventasdev']);
       $sStyleHidden_base_grav_ventasdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_grav_ventasdev = 'display: none;';
   $sStyleReadInp_base_grav_ventasdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_grav_ventasdev']) && $this->nmgp_cmp_readonly['base_grav_ventasdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_grav_ventasdev']);
       $sStyleReadLab_base_grav_ventasdev = '';
       $sStyleReadInp_base_grav_ventasdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_grav_ventasdev']) && $this->nmgp_cmp_hidden['base_grav_ventasdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_grav_ventasdev" value="<?php echo $this->form_encode_input($this->base_grav_ventasdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_grav_ventasdev_line" id="hidden_field_data_base_grav_ventasdev" style="<?php echo $sStyleHidden_base_grav_ventasdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_grav_ventasdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_grav_ventasdev_label" style=""><span id="id_label_base_grav_ventasdev"><?php echo $this->nm_new_label['base_grav_ventasdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_grav_ventasdev"]) &&  $this->nmgp_cmp_readonly["base_grav_ventasdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . "  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'][] = $rs->fields[0];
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
   $base_grav_ventasdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_ventasdev_1))
          {
              foreach ($this->base_grav_ventasdev_1 as $tmp_base_grav_ventasdev)
              {
                  if (trim($tmp_base_grav_ventasdev) === trim($cadaselect[1])) { $base_grav_ventasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_ventasdev) === trim($cadaselect[1])) { $base_grav_ventasdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="base_grav_ventasdev" value="<?php echo $this->form_encode_input($base_grav_ventasdev) . "\">" . $base_grav_ventasdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_base_grav_ventasdev();
   $x = 0 ; 
   $base_grav_ventasdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_ventasdev_1))
          {
              foreach ($this->base_grav_ventasdev_1 as $tmp_base_grav_ventasdev)
              {
                  if (trim($tmp_base_grav_ventasdev) === trim($cadaselect[1])) { $base_grav_ventasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_ventasdev) === trim($cadaselect[1])) { $base_grav_ventasdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($base_grav_ventasdev_look))
          {
              $base_grav_ventasdev_look = $this->base_grav_ventasdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_base_grav_ventasdev\" class=\"css_base_grav_ventasdev_line\" style=\"" .  $sStyleReadLab_base_grav_ventasdev . "\">" . $this->form_format_readonly("base_grav_ventasdev", $this->form_encode_input($base_grav_ventasdev_look)) . "</span><span id=\"id_read_off_base_grav_ventasdev\" class=\"css_read_off_base_grav_ventasdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_base_grav_ventasdev . "\">";
   echo " <span id=\"idAjaxSelect_base_grav_ventasdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_base_grav_ventasdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_base_grav_ventasdev\" name=\"base_grav_ventasdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventasdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->base_grav_ventasdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->base_grav_ventasdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_grav_ventasdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_grav_ventasdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['costos_grava_ventasdev']))
   {
       $this->nm_new_label['costos_grava_ventasdev'] = "Costos M/cia";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $costos_grava_ventasdev = $this->costos_grava_ventasdev;
   $sStyleHidden_costos_grava_ventasdev = '';
   if (isset($this->nmgp_cmp_hidden['costos_grava_ventasdev']) && $this->nmgp_cmp_hidden['costos_grava_ventasdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['costos_grava_ventasdev']);
       $sStyleHidden_costos_grava_ventasdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_costos_grava_ventasdev = 'display: none;';
   $sStyleReadInp_costos_grava_ventasdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['costos_grava_ventasdev']) && $this->nmgp_cmp_readonly['costos_grava_ventasdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['costos_grava_ventasdev']);
       $sStyleReadLab_costos_grava_ventasdev = '';
       $sStyleReadInp_costos_grava_ventasdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['costos_grava_ventasdev']) && $this->nmgp_cmp_hidden['costos_grava_ventasdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="costos_grava_ventasdev" value="<?php echo $this->form_encode_input($this->costos_grava_ventasdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_costos_grava_ventasdev_line" id="hidden_field_data_costos_grava_ventasdev" style="<?php echo $sStyleHidden_costos_grava_ventasdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_costos_grava_ventasdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_costos_grava_ventasdev_label" style=""><span id="id_label_costos_grava_ventasdev"><?php echo $this->nm_new_label['costos_grava_ventasdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["costos_grava_ventasdev"]) &&  $this->nmgp_cmp_readonly["costos_grava_ventasdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . "  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'][] = $rs->fields[0];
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
   $costos_grava_ventasdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->costos_grava_ventasdev_1))
          {
              foreach ($this->costos_grava_ventasdev_1 as $tmp_costos_grava_ventasdev)
              {
                  if (trim($tmp_costos_grava_ventasdev) === trim($cadaselect[1])) { $costos_grava_ventasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->costos_grava_ventasdev) === trim($cadaselect[1])) { $costos_grava_ventasdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="costos_grava_ventasdev" value="<?php echo $this->form_encode_input($costos_grava_ventasdev) . "\">" . $costos_grava_ventasdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_costos_grava_ventasdev();
   $x = 0 ; 
   $costos_grava_ventasdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->costos_grava_ventasdev_1))
          {
              foreach ($this->costos_grava_ventasdev_1 as $tmp_costos_grava_ventasdev)
              {
                  if (trim($tmp_costos_grava_ventasdev) === trim($cadaselect[1])) { $costos_grava_ventasdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->costos_grava_ventasdev) === trim($cadaselect[1])) { $costos_grava_ventasdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($costos_grava_ventasdev_look))
          {
              $costos_grava_ventasdev_look = $this->costos_grava_ventasdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_costos_grava_ventasdev\" class=\"css_costos_grava_ventasdev_line\" style=\"" .  $sStyleReadLab_costos_grava_ventasdev . "\">" . $this->form_format_readonly("costos_grava_ventasdev", $this->form_encode_input($costos_grava_ventasdev_look)) . "</span><span id=\"id_read_off_costos_grava_ventasdev\" class=\"css_read_off_costos_grava_ventasdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_costos_grava_ventasdev . "\">";
   echo " <span id=\"idAjaxSelect_costos_grava_ventasdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_costos_grava_ventasdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_costos_grava_ventasdev\" name=\"costos_grava_ventasdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventasdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->costos_grava_ventasdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->costos_grava_ventasdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_costos_grava_ventasdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_costos_grava_ventasdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['inv_costvta_gravdev']))
   {
       $this->nm_new_label['inv_costvta_gravdev'] = "Inventario Costo Dev.";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inv_costvta_gravdev = $this->inv_costvta_gravdev;
   $sStyleHidden_inv_costvta_gravdev = '';
   if (isset($this->nmgp_cmp_hidden['inv_costvta_gravdev']) && $this->nmgp_cmp_hidden['inv_costvta_gravdev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inv_costvta_gravdev']);
       $sStyleHidden_inv_costvta_gravdev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inv_costvta_gravdev = 'display: none;';
   $sStyleReadInp_inv_costvta_gravdev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inv_costvta_gravdev']) && $this->nmgp_cmp_readonly['inv_costvta_gravdev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inv_costvta_gravdev']);
       $sStyleReadLab_inv_costvta_gravdev = '';
       $sStyleReadInp_inv_costvta_gravdev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inv_costvta_gravdev']) && $this->nmgp_cmp_hidden['inv_costvta_gravdev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="inv_costvta_gravdev" value="<?php echo $this->form_encode_input($this->inv_costvta_gravdev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inv_costvta_gravdev_line" id="hidden_field_data_inv_costvta_gravdev" style="<?php echo $sStyleHidden_inv_costvta_gravdev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inv_costvta_gravdev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inv_costvta_gravdev_label" style=""><span id="id_label_inv_costvta_gravdev"><?php echo $this->nm_new_label['inv_costvta_gravdev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inv_costvta_gravdev"]) &&  $this->nmgp_cmp_readonly["inv_costvta_gravdev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9 and cuenta_cmp = '' and tipo=" . $_SESSION['tip_puc'] . "  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'][] = $rs->fields[0];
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
   $inv_costvta_gravdev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->inv_costvta_gravdev_1))
          {
              foreach ($this->inv_costvta_gravdev_1 as $tmp_inv_costvta_gravdev)
              {
                  if (trim($tmp_inv_costvta_gravdev) === trim($cadaselect[1])) { $inv_costvta_gravdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->inv_costvta_gravdev) === trim($cadaselect[1])) { $inv_costvta_gravdev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="inv_costvta_gravdev" value="<?php echo $this->form_encode_input($inv_costvta_gravdev) . "\">" . $inv_costvta_gravdev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_inv_costvta_gravdev();
   $x = 0 ; 
   $inv_costvta_gravdev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->inv_costvta_gravdev_1))
          {
              foreach ($this->inv_costvta_gravdev_1 as $tmp_inv_costvta_gravdev)
              {
                  if (trim($tmp_inv_costvta_gravdev) === trim($cadaselect[1])) { $inv_costvta_gravdev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->inv_costvta_gravdev) === trim($cadaselect[1])) { $inv_costvta_gravdev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($inv_costvta_gravdev_look))
          {
              $inv_costvta_gravdev_look = $this->inv_costvta_gravdev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_inv_costvta_gravdev\" class=\"css_inv_costvta_gravdev_line\" style=\"" .  $sStyleReadLab_inv_costvta_gravdev . "\">" . $this->form_format_readonly("inv_costvta_gravdev", $this->form_encode_input($inv_costvta_gravdev_look)) . "</span><span id=\"id_read_off_inv_costvta_gravdev\" class=\"css_read_off_inv_costvta_gravdev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_inv_costvta_gravdev . "\">";
   echo " <span id=\"idAjaxSelect_inv_costvta_gravdev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_inv_costvta_gravdev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_inv_costvta_gravdev\" name=\"inv_costvta_gravdev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_gravdev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->inv_costvta_gravdev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->inv_costvta_gravdev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inv_costvta_gravdev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inv_costvta_gravdev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['otros_imp_dev']))
   {
       $this->nm_new_label['otros_imp_dev'] = "Imp. Consumo (INC)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_imp_dev = $this->otros_imp_dev;
   $sStyleHidden_otros_imp_dev = '';
   if (isset($this->nmgp_cmp_hidden['otros_imp_dev']) && $this->nmgp_cmp_hidden['otros_imp_dev'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_imp_dev']);
       $sStyleHidden_otros_imp_dev = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_imp_dev = 'display: none;';
   $sStyleReadInp_otros_imp_dev = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_imp_dev']) && $this->nmgp_cmp_readonly['otros_imp_dev'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_imp_dev']);
       $sStyleReadLab_otros_imp_dev = '';
       $sStyleReadInp_otros_imp_dev = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_imp_dev']) && $this->nmgp_cmp_hidden['otros_imp_dev'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="otros_imp_dev" value="<?php echo $this->form_encode_input($this->otros_imp_dev) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_imp_dev_line" id="hidden_field_data_otros_imp_dev" style="<?php echo $sStyleHidden_otros_imp_dev; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_imp_dev_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_imp_dev_label" style=""><span id="id_label_otros_imp_dev"><?php echo $this->nm_new_label['otros_imp_dev']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_imp_dev"]) &&  $this->nmgp_cmp_readonly["otros_imp_dev"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();


   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE length(cuenta) = 9  ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'][] = $rs->fields[0];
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
   $otros_imp_dev_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->otros_imp_dev_1))
          {
              foreach ($this->otros_imp_dev_1 as $tmp_otros_imp_dev)
              {
                  if (trim($tmp_otros_imp_dev) === trim($cadaselect[1])) { $otros_imp_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->otros_imp_dev) === trim($cadaselect[1])) { $otros_imp_dev_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="otros_imp_dev" value="<?php echo $this->form_encode_input($otros_imp_dev) . "\">" . $otros_imp_dev_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_otros_imp_dev();
   $x = 0 ; 
   $otros_imp_dev_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->otros_imp_dev_1))
          {
              foreach ($this->otros_imp_dev_1 as $tmp_otros_imp_dev)
              {
                  if (trim($tmp_otros_imp_dev) === trim($cadaselect[1])) { $otros_imp_dev_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->otros_imp_dev) === trim($cadaselect[1])) { $otros_imp_dev_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($otros_imp_dev_look))
          {
              $otros_imp_dev_look = $this->otros_imp_dev;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_otros_imp_dev\" class=\"css_otros_imp_dev_line\" style=\"" .  $sStyleReadLab_otros_imp_dev . "\">" . $this->form_format_readonly("otros_imp_dev", $this->form_encode_input($otros_imp_dev_look)) . "</span><span id=\"id_read_off_otros_imp_dev\" class=\"css_read_off_otros_imp_dev" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_otros_imp_dev . "\">";
   echo " <span id=\"idAjaxSelect_otros_imp_dev\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_otros_imp_dev_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_otros_imp_dev\" name=\"otros_imp_dev\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->otros_imp_dev) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->otros_imp_dev)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_imp_dev_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_imp_dev_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_imp_dev2']))
    {
        $this->nm_new_label['otros_imp_dev2'] = "Otros Imp.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_imp_dev2 = $this->otros_imp_dev2;
   $sStyleHidden_otros_imp_dev2 = '';
   if (isset($this->nmgp_cmp_hidden['otros_imp_dev2']) && $this->nmgp_cmp_hidden['otros_imp_dev2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_imp_dev2']);
       $sStyleHidden_otros_imp_dev2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_imp_dev2 = 'display: none;';
   $sStyleReadInp_otros_imp_dev2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_imp_dev2']) && $this->nmgp_cmp_readonly['otros_imp_dev2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_imp_dev2']);
       $sStyleReadLab_otros_imp_dev2 = '';
       $sStyleReadInp_otros_imp_dev2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_imp_dev2']) && $this->nmgp_cmp_hidden['otros_imp_dev2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_imp_dev2" value="<?php echo $this->form_encode_input($otros_imp_dev2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_imp_dev2_line" id="hidden_field_data_otros_imp_dev2" style="<?php echo $sStyleHidden_otros_imp_dev2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_imp_dev2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_imp_dev2_label" style=""><span id="id_label_otros_imp_dev2"><?php echo $this->nm_new_label['otros_imp_dev2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_imp_dev2"]) &&  $this->nmgp_cmp_readonly["otros_imp_dev2"] == "on") { 

 ?>
<input type="hidden" name="otros_imp_dev2" value="<?php echo $this->form_encode_input($otros_imp_dev2) . "\">" . $otros_imp_dev2 . ""; ?>
<?php } else { ?>

<?php
$aRecData['otros_imp_dev2'] = $this->otros_imp_dev2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_dev2");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_dev2), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_dev2)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_dev2])) ? $aLookup[0][$unformatted_value_otros_imp_dev2] : $this->otros_imp_dev2;
$otros_imp_dev2_look = (isset($aLookup[0][$unformatted_value_otros_imp_dev2])) ? $aLookup[0][$unformatted_value_otros_imp_dev2] : $this->otros_imp_dev2;
?>
<span id="id_read_on_otros_imp_dev2" class="sc-ui-readonly-otros_imp_dev2 css_otros_imp_dev2_line" style="<?php echo $sStyleReadLab_otros_imp_dev2; ?>"><?php echo $this->form_format_readonly("otros_imp_dev2", str_replace("<", "&lt;", $otros_imp_dev2_look)); ?></span><span id="id_read_off_otros_imp_dev2" class="css_read_off_otros_imp_dev2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_imp_dev2; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_imp_dev2_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_otros_imp_dev2" type=text name="otros_imp_dev2" value="<?php echo $this->form_encode_input($otros_imp_dev2) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_imp_dev2']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_imp_dev2']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_imp_dev2']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['otros_imp_dev2'] = $this->otros_imp_dev2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_dev2");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_dev2), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_dev2)
   {
   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->SelectLimit($nm_comando, 10, 0))
   {
       while (!$rs->EOF) 
       { 
              $rs->fields[0] = str_replace(',', '.', $rs->fields[0]);
              $rs->fields[0] = (strpos(strtolower($rs->fields[0]), "e")) ? (float)$rs->fields[0] : $rs->fields[0];
              $rs->fields[0] = (string)$rs->fields[0];
              $aLookup[] = array($rs->fields[0] => $rs->fields[1]);
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_dev2'][] = $rs->fields[0];
              $rs->MoveNext() ; 
       } 
       $rs->Close() ; 
   } 
   elseif ($GLOBALS["NM_ERRO_IBASE"] != 1 && $nm_comando != "")  
   {  
       $this->Erro->mensagem(__FILE__, __LINE__, "banco", $this->Ini->Nm_lang['lang_errm_dber'], $this->Db->ErrorMsg()); 
       exit; 
   } 
   }
   $GLOBALS["NM_ERRO_IBASE"] = 0; 
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_dev2])) ? $aLookup[0][$unformatted_value_otros_imp_dev2] : '';
$otros_imp_dev2_look = (isset($aLookup[0][$unformatted_value_otros_imp_dev2])) ? $aLookup[0][$unformatted_value_otros_imp_dev2] : '';
?>
<select id="id_ac_otros_imp_dev2" class="scFormObjectOdd sc-ui-autocomp-otros_imp_dev2 css_otros_imp_dev2_obj sc-js-input"><?php if ('' != $unformatted_value_otros_imp_dev2) { ?><option value="<?php echo $unformatted_value_otros_imp_dev2 ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_imp_dev2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_imp_dev2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
