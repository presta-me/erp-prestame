<div id="form_categories_mob_form1" style='<?php echo ($this->tabCssClass["form_categories_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_2"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_2" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf2\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CUENTAS CONTABLES COMPRAS POR DEFECTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retegrupo']))
   {
       $this->nm_new_label['retegrupo'] = "Porcentaje de  Retención (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retegrupo = $this->retegrupo;
   $sStyleHidden_retegrupo = '';
   if (isset($this->nmgp_cmp_hidden['retegrupo']) && $this->nmgp_cmp_hidden['retegrupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retegrupo']);
       $sStyleHidden_retegrupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retegrupo = 'display: none;';
   $sStyleReadInp_retegrupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retegrupo']) && $this->nmgp_cmp_readonly['retegrupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retegrupo']);
       $sStyleReadLab_retegrupo = '';
       $sStyleReadInp_retegrupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retegrupo']) && $this->nmgp_cmp_hidden['retegrupo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retegrupo" value="<?php echo $this->form_encode_input($this->retegrupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retegrupo_line" id="hidden_field_data_retegrupo" style="<?php echo $sStyleHidden_retegrupo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retegrupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retegrupo_label" style=""><span id="id_label_retegrupo"><?php echo $this->nm_new_label['retegrupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retegrupo"]) &&  $this->nmgp_cmp_readonly["retegrupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'][] = $rs->fields[0];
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
   $retegrupo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_1))
          {
              foreach ($this->retegrupo_1 as $tmp_retegrupo)
              {
                  if (trim($tmp_retegrupo) === trim($cadaselect[1])) { $retegrupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo) === trim($cadaselect[1])) { $retegrupo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retegrupo" value="<?php echo $this->form_encode_input($retegrupo) . "\">" . $retegrupo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retegrupo();
   $x = 0 ; 
   $retegrupo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_1))
          {
              foreach ($this->retegrupo_1 as $tmp_retegrupo)
              {
                  if (trim($tmp_retegrupo) === trim($cadaselect[1])) { $retegrupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo) === trim($cadaselect[1])) { $retegrupo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retegrupo_look))
          {
              $retegrupo_look = $this->retegrupo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retegrupo\" class=\"css_retegrupo_line\" style=\"" .  $sStyleReadLab_retegrupo . "\">" . $this->form_format_readonly("retegrupo", $this->form_encode_input($retegrupo_look)) . "</span><span id=\"id_read_off_retegrupo\" class=\"css_read_off_retegrupo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retegrupo . "\">";
   echo " <span id=\"idAjaxSelect_retegrupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retegrupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retegrupo\" name=\"retegrupo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retegrupo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retegrupo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retegrupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retegrupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retefuente_compras']))
   {
       $this->nm_new_label['retefuente_compras'] = "Retefuente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente_compras = $this->retefuente_compras;
   $sStyleHidden_retefuente_compras = '';
   if (isset($this->nmgp_cmp_hidden['retefuente_compras']) && $this->nmgp_cmp_hidden['retefuente_compras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente_compras']);
       $sStyleHidden_retefuente_compras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente_compras = 'display: none;';
   $sStyleReadInp_retefuente_compras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente_compras']) && $this->nmgp_cmp_readonly['retefuente_compras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente_compras']);
       $sStyleReadLab_retefuente_compras = '';
       $sStyleReadInp_retefuente_compras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente_compras']) && $this->nmgp_cmp_hidden['retefuente_compras'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retefuente_compras" value="<?php echo $this->form_encode_input($this->retefuente_compras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_compras_line" id="hidden_field_data_retefuente_compras" style="<?php echo $sStyleHidden_retefuente_compras; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_compras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_compras_label" style=""><span id="id_label_retefuente_compras"><?php echo $this->nm_new_label['retefuente_compras']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente_compras"]) &&  $this->nmgp_cmp_readonly["retefuente_compras"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras'] = array(); 
}
if ($this->retegrupo != "")
{ 
   $this->nm_clear_val("retegrupo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras'] = array(); 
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

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tipo_retenciones where id='$this->retegrupo')  ORDER BY id_puc";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_compras'][] = $rs->fields[0];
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
   $retefuente_compras_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_compras_1))
          {
              foreach ($this->retefuente_compras_1 as $tmp_retefuente_compras)
              {
                  if (trim($tmp_retefuente_compras) === trim($cadaselect[1])) { $retefuente_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_compras) === trim($cadaselect[1])) { $retefuente_compras_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retefuente_compras" value="<?php echo $this->form_encode_input($retefuente_compras) . "\">" . $retefuente_compras_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retefuente_compras();
   $x = 0 ; 
   $retefuente_compras_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_compras_1))
          {
              foreach ($this->retefuente_compras_1 as $tmp_retefuente_compras)
              {
                  if (trim($tmp_retefuente_compras) === trim($cadaselect[1])) { $retefuente_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_compras) === trim($cadaselect[1])) { $retefuente_compras_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retefuente_compras_look))
          {
              $retefuente_compras_look = $this->retefuente_compras;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retefuente_compras\" class=\"css_retefuente_compras_line\" style=\"" .  $sStyleReadLab_retefuente_compras . "\">" . $this->form_format_readonly("retefuente_compras", $this->form_encode_input($retefuente_compras_look)) . "</span><span id=\"id_read_off_retefuente_compras\" class=\"css_read_off_retefuente_compras" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retefuente_compras . "\">";
   echo " <span id=\"idAjaxSelect_retefuente_compras\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retefuente_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retefuente_compras\" name=\"retefuente_compras\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retefuente_compras) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retefuente_compras)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_compras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_compras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_compra']))
   {
       $this->nm_new_label['iva_compra'] = "Porcentaje de IVA (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_compra = $this->iva_compra;
   $sStyleHidden_iva_compra = '';
   if (isset($this->nmgp_cmp_hidden['iva_compra']) && $this->nmgp_cmp_hidden['iva_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_compra']);
       $sStyleHidden_iva_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_compra = 'display: none;';
   $sStyleReadInp_iva_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_compra']) && $this->nmgp_cmp_readonly['iva_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_compra']);
       $sStyleReadLab_iva_compra = '';
       $sStyleReadInp_iva_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_compra']) && $this->nmgp_cmp_hidden['iva_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_compra" value="<?php echo $this->form_encode_input($this->iva_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_compra_line" id="hidden_field_data_iva_compra" style="<?php echo $sStyleHidden_iva_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_compra_label" style=""><span id="id_label_iva_compra"><?php echo $this->nm_new_label['iva_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_compra"]) &&  $this->nmgp_cmp_readonly["iva_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'][] = $rs->fields[0];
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
   $iva_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_compra_1))
          {
              foreach ($this->iva_compra_1 as $tmp_iva_compra)
              {
                  if (trim($tmp_iva_compra) === trim($cadaselect[1])) { $iva_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_compra) === trim($cadaselect[1])) { $iva_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_compra" value="<?php echo $this->form_encode_input($iva_compra) . "\">" . $iva_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_compra();
   $x = 0 ; 
   $iva_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_compra_1))
          {
              foreach ($this->iva_compra_1 as $tmp_iva_compra)
              {
                  if (trim($tmp_iva_compra) === trim($cadaselect[1])) { $iva_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_compra) === trim($cadaselect[1])) { $iva_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_compra_look))
          {
              $iva_compra_look = $this->iva_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_compra\" class=\"css_iva_compra_line\" style=\"" .  $sStyleReadLab_iva_compra . "\">" . $this->form_format_readonly("iva_compra", $this->form_encode_input($iva_compra_look)) . "</span><span id=\"id_read_off_iva_compra\" class=\"css_read_off_iva_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_compra . "\">";
   echo " <span id=\"idAjaxSelect_iva_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_compra\" name=\"iva_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_compra)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_iva_compras']))
   {
       $this->nm_new_label['aux_iva_compras'] = "IVA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_iva_compras = $this->aux_iva_compras;
   $sStyleHidden_aux_iva_compras = '';
   if (isset($this->nmgp_cmp_hidden['aux_iva_compras']) && $this->nmgp_cmp_hidden['aux_iva_compras'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_iva_compras']);
       $sStyleHidden_aux_iva_compras = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_iva_compras = 'display: none;';
   $sStyleReadInp_aux_iva_compras = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_iva_compras']) && $this->nmgp_cmp_readonly['aux_iva_compras'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_iva_compras']);
       $sStyleReadLab_aux_iva_compras = '';
       $sStyleReadInp_aux_iva_compras = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_iva_compras']) && $this->nmgp_cmp_hidden['aux_iva_compras'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_iva_compras" value="<?php echo $this->form_encode_input($this->aux_iva_compras) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aux_iva_compras_line" id="hidden_field_data_aux_iva_compras" style="<?php echo $sStyleHidden_aux_iva_compras; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_iva_compras_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_iva_compras_label" style=""><span id="id_label_aux_iva_compras"><?php echo $this->nm_new_label['aux_iva_compras']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_iva_compras"]) &&  $this->nmgp_cmp_readonly["aux_iva_compras"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras'] = array(); 
}
if ($this->iva_compra != "")
{ 
   $this->nm_clear_val("iva_compra");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras'] = array(); 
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

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tabla_iva where id='$this->iva_compra')  ORDER BY id_puc";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_compras'][] = $rs->fields[0];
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
   $aux_iva_compras_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_compras_1))
          {
              foreach ($this->aux_iva_compras_1 as $tmp_aux_iva_compras)
              {
                  if (trim($tmp_aux_iva_compras) === trim($cadaselect[1])) { $aux_iva_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_compras) === trim($cadaselect[1])) { $aux_iva_compras_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aux_iva_compras" value="<?php echo $this->form_encode_input($aux_iva_compras) . "\">" . $aux_iva_compras_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_iva_compras();
   $x = 0 ; 
   $aux_iva_compras_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_compras_1))
          {
              foreach ($this->aux_iva_compras_1 as $tmp_aux_iva_compras)
              {
                  if (trim($tmp_aux_iva_compras) === trim($cadaselect[1])) { $aux_iva_compras_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_compras) === trim($cadaselect[1])) { $aux_iva_compras_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aux_iva_compras_look))
          {
              $aux_iva_compras_look = $this->aux_iva_compras;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_iva_compras\" class=\"css_aux_iva_compras_line\" style=\"" .  $sStyleReadLab_aux_iva_compras . "\">" . $this->form_format_readonly("aux_iva_compras", $this->form_encode_input($aux_iva_compras_look)) . "</span><span id=\"id_read_off_aux_iva_compras\" class=\"css_read_off_aux_iva_compras" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aux_iva_compras . "\">";
   echo " <span id=\"idAjaxSelect_aux_iva_compras\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aux_iva_compras_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aux_iva_compras\" name=\"aux_iva_compras\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->aux_iva_compras) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->aux_iva_compras)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_iva_compras_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_iva_compras_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_grav_sinflecomp']))
   {
       $this->nm_new_label['base_grav_sinflecomp'] = "Base";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_grav_sinflecomp = $this->base_grav_sinflecomp;
   $sStyleHidden_base_grav_sinflecomp = '';
   if (isset($this->nmgp_cmp_hidden['base_grav_sinflecomp']) && $this->nmgp_cmp_hidden['base_grav_sinflecomp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_grav_sinflecomp']);
       $sStyleHidden_base_grav_sinflecomp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_grav_sinflecomp = 'display: none;';
   $sStyleReadInp_base_grav_sinflecomp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_grav_sinflecomp']) && $this->nmgp_cmp_readonly['base_grav_sinflecomp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_grav_sinflecomp']);
       $sStyleReadLab_base_grav_sinflecomp = '';
       $sStyleReadInp_base_grav_sinflecomp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_grav_sinflecomp']) && $this->nmgp_cmp_hidden['base_grav_sinflecomp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_grav_sinflecomp" value="<?php echo $this->form_encode_input($this->base_grav_sinflecomp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_grav_sinflecomp_line" id="hidden_field_data_base_grav_sinflecomp" style="<?php echo $sStyleHidden_base_grav_sinflecomp; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_grav_sinflecomp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_grav_sinflecomp_label" style=""><span id="id_label_base_grav_sinflecomp"><?php echo $this->nm_new_label['base_grav_sinflecomp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_grav_sinflecomp"]) &&  $this->nmgp_cmp_readonly["base_grav_sinflecomp"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'][] = $rs->fields[0];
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
   $base_grav_sinflecomp_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_sinflecomp_1))
          {
              foreach ($this->base_grav_sinflecomp_1 as $tmp_base_grav_sinflecomp)
              {
                  if (trim($tmp_base_grav_sinflecomp) === trim($cadaselect[1])) { $base_grav_sinflecomp_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_sinflecomp) === trim($cadaselect[1])) { $base_grav_sinflecomp_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="base_grav_sinflecomp" value="<?php echo $this->form_encode_input($base_grav_sinflecomp) . "\">" . $base_grav_sinflecomp_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_base_grav_sinflecomp();
   $x = 0 ; 
   $base_grav_sinflecomp_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_sinflecomp_1))
          {
              foreach ($this->base_grav_sinflecomp_1 as $tmp_base_grav_sinflecomp)
              {
                  if (trim($tmp_base_grav_sinflecomp) === trim($cadaselect[1])) { $base_grav_sinflecomp_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_sinflecomp) === trim($cadaselect[1])) { $base_grav_sinflecomp_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($base_grav_sinflecomp_look))
          {
              $base_grav_sinflecomp_look = $this->base_grav_sinflecomp;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_base_grav_sinflecomp\" class=\"css_base_grav_sinflecomp_line\" style=\"" .  $sStyleReadLab_base_grav_sinflecomp . "\">" . $this->form_format_readonly("base_grav_sinflecomp", $this->form_encode_input($base_grav_sinflecomp_look)) . "</span><span id=\"id_read_off_base_grav_sinflecomp\" class=\"css_read_off_base_grav_sinflecomp" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_base_grav_sinflecomp . "\">";
   echo " <span id=\"idAjaxSelect_base_grav_sinflecomp\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_base_grav_sinflecomp_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_base_grav_sinflecomp\" name=\"base_grav_sinflecomp\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_sinflecomp'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->base_grav_sinflecomp) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->base_grav_sinflecomp)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_grav_sinflecomp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_grav_sinflecomp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['imp_consumo_compra']))
    {
        $this->nm_new_label['imp_consumo_compra'] = "Imp. Consumo (INC)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imp_consumo_compra = $this->imp_consumo_compra;
   $sStyleHidden_imp_consumo_compra = '';
   if (isset($this->nmgp_cmp_hidden['imp_consumo_compra']) && $this->nmgp_cmp_hidden['imp_consumo_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imp_consumo_compra']);
       $sStyleHidden_imp_consumo_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imp_consumo_compra = 'display: none;';
   $sStyleReadInp_imp_consumo_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imp_consumo_compra']) && $this->nmgp_cmp_readonly['imp_consumo_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imp_consumo_compra']);
       $sStyleReadLab_imp_consumo_compra = '';
       $sStyleReadInp_imp_consumo_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imp_consumo_compra']) && $this->nmgp_cmp_hidden['imp_consumo_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imp_consumo_compra" value="<?php echo $this->form_encode_input($imp_consumo_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imp_consumo_compra_line" id="hidden_field_data_imp_consumo_compra" style="<?php echo $sStyleHidden_imp_consumo_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imp_consumo_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imp_consumo_compra_label" style=""><span id="id_label_imp_consumo_compra"><?php echo $this->nm_new_label['imp_consumo_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["imp_consumo_compra"]) &&  $this->nmgp_cmp_readonly["imp_consumo_compra"] == "on") { 

 ?>
<input type="hidden" name="imp_consumo_compra" value="<?php echo $this->form_encode_input($imp_consumo_compra) . "\">" . $imp_consumo_compra . ""; ?>
<?php } else { ?>

<?php
$aRecData['imp_consumo_compra'] = $this->imp_consumo_compra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("imp_consumo_compra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->imp_consumo_compra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->imp_consumo_compra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_imp_consumo_compra])) ? $aLookup[0][$unformatted_value_imp_consumo_compra] : $this->imp_consumo_compra;
$imp_consumo_compra_look = (isset($aLookup[0][$unformatted_value_imp_consumo_compra])) ? $aLookup[0][$unformatted_value_imp_consumo_compra] : $this->imp_consumo_compra;
?>
<span id="id_read_on_imp_consumo_compra" class="sc-ui-readonly-imp_consumo_compra css_imp_consumo_compra_line" style="<?php echo $sStyleReadLab_imp_consumo_compra; ?>"><?php echo $this->form_format_readonly("imp_consumo_compra", str_replace("<", "&lt;", $imp_consumo_compra_look)); ?></span><span id="id_read_off_imp_consumo_compra" class="css_read_off_imp_consumo_compra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_imp_consumo_compra; ?>">
 <input class="sc-js-input scFormObjectOdd css_imp_consumo_compra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_imp_consumo_compra" type=text name="imp_consumo_compra" value="<?php echo $this->form_encode_input($imp_consumo_compra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['imp_consumo_compra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['imp_consumo_compra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['imp_consumo_compra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['imp_consumo_compra'] = $this->imp_consumo_compra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("imp_consumo_compra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->imp_consumo_compra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->imp_consumo_compra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_imp_consumo_compra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_imp_consumo_compra])) ? $aLookup[0][$unformatted_value_imp_consumo_compra] : '';
$imp_consumo_compra_look = (isset($aLookup[0][$unformatted_value_imp_consumo_compra])) ? $aLookup[0][$unformatted_value_imp_consumo_compra] : '';
?>
<input type="text" id="id_ac_imp_consumo_compra" name="imp_consumo_compra_autocomp" class="scFormObjectOdd sc-ui-autocomp-imp_consumo_compra sc-js-input css_imp_consumo_compra_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imp_consumo_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imp_consumo_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['sob_tasa_compra']))
    {
        $this->nm_new_label['sob_tasa_compra'] = "Otros Imp.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sob_tasa_compra = $this->sob_tasa_compra;
   $sStyleHidden_sob_tasa_compra = '';
   if (isset($this->nmgp_cmp_hidden['sob_tasa_compra']) && $this->nmgp_cmp_hidden['sob_tasa_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sob_tasa_compra']);
       $sStyleHidden_sob_tasa_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sob_tasa_compra = 'display: none;';
   $sStyleReadInp_sob_tasa_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sob_tasa_compra']) && $this->nmgp_cmp_readonly['sob_tasa_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sob_tasa_compra']);
       $sStyleReadLab_sob_tasa_compra = '';
       $sStyleReadInp_sob_tasa_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sob_tasa_compra']) && $this->nmgp_cmp_hidden['sob_tasa_compra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sob_tasa_compra" value="<?php echo $this->form_encode_input($sob_tasa_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sob_tasa_compra_line" id="hidden_field_data_sob_tasa_compra" style="<?php echo $sStyleHidden_sob_tasa_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sob_tasa_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sob_tasa_compra_label" style=""><span id="id_label_sob_tasa_compra"><?php echo $this->nm_new_label['sob_tasa_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sob_tasa_compra"]) &&  $this->nmgp_cmp_readonly["sob_tasa_compra"] == "on") { 

 ?>
<input type="hidden" name="sob_tasa_compra" value="<?php echo $this->form_encode_input($sob_tasa_compra) . "\">" . $sob_tasa_compra . ""; ?>
<?php } else { ?>

<?php
$aRecData['sob_tasa_compra'] = $this->sob_tasa_compra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("sob_tasa_compra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->sob_tasa_compra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->sob_tasa_compra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_sob_tasa_compra])) ? $aLookup[0][$unformatted_value_sob_tasa_compra] : $this->sob_tasa_compra;
$sob_tasa_compra_look = (isset($aLookup[0][$unformatted_value_sob_tasa_compra])) ? $aLookup[0][$unformatted_value_sob_tasa_compra] : $this->sob_tasa_compra;
?>
<span id="id_read_on_sob_tasa_compra" class="sc-ui-readonly-sob_tasa_compra css_sob_tasa_compra_line" style="<?php echo $sStyleReadLab_sob_tasa_compra; ?>"><?php echo $this->form_format_readonly("sob_tasa_compra", str_replace("<", "&lt;", $sob_tasa_compra_look)); ?></span><span id="id_read_off_sob_tasa_compra" class="css_read_off_sob_tasa_compra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_sob_tasa_compra; ?>">
 <input class="sc-js-input scFormObjectOdd css_sob_tasa_compra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_sob_tasa_compra" type=text name="sob_tasa_compra" value="<?php echo $this->form_encode_input($sob_tasa_compra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['sob_tasa_compra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['sob_tasa_compra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['sob_tasa_compra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['sob_tasa_compra'] = $this->sob_tasa_compra;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("sob_tasa_compra");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->sob_tasa_compra), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->sob_tasa_compra)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_sob_tasa_compra'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_sob_tasa_compra])) ? $aLookup[0][$unformatted_value_sob_tasa_compra] : '';
$sob_tasa_compra_look = (isset($aLookup[0][$unformatted_value_sob_tasa_compra])) ? $aLookup[0][$unformatted_value_sob_tasa_compra] : '';
?>
<input type="text" id="id_ac_sob_tasa_compra" name="sob_tasa_compra_autocomp" class="scFormObjectOdd sc-ui-autocomp-sob_tasa_compra sc-js-input css_sob_tasa_compra_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('sob_tasa_compra')", "nm_mostra_mens('sob_tasa_compra')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sob_tasa_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sob_tasa_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['impuestos_compra']))
   {
       $this->nm_new_label['impuestos_compra'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impuestos_compra = $this->impuestos_compra;
   $sStyleHidden_impuestos_compra = '';
   if (isset($this->nmgp_cmp_hidden['impuestos_compra']) && $this->nmgp_cmp_hidden['impuestos_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impuestos_compra']);
       $sStyleHidden_impuestos_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impuestos_compra = 'display: none;';
   $sStyleReadInp_impuestos_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impuestos_compra']) && $this->nmgp_cmp_readonly['impuestos_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impuestos_compra']);
       $sStyleReadLab_impuestos_compra = '';
       $sStyleReadInp_impuestos_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impuestos_compra']) && $this->nmgp_cmp_hidden['impuestos_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="impuestos_compra" value="<?php echo $this->form_encode_input($this->impuestos_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->impuestos_compra_1 = explode(";", trim($this->impuestos_compra));
  } 
  else
  {
      if (empty($this->impuestos_compra))
      {
          $this->impuestos_compra_1= array(); 
      } 
      else
      {
          $this->impuestos_compra_1= $this->impuestos_compra; 
          $this->impuestos_compra= ""; 
          foreach ($this->impuestos_compra_1 as $cada_impuestos_compra)
          {
             if (!empty($impuestos_compra))
             {
                 $this->impuestos_compra.= ";"; 
             } 
             $this->impuestos_compra.= $cada_impuestos_compra; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_impuestos_compra_line" id="hidden_field_data_impuestos_compra" style="<?php echo $sStyleHidden_impuestos_compra; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuestos_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuestos_compra_label" style=""><span id="id_label_impuestos_compra"><?php echo $this->nm_new_label['impuestos_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuestos_compra"]) &&  $this->nmgp_cmp_readonly["impuestos_compra"] == "on") { 

$impuestos_compra_look = "";
 if (in_array("3", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Calcular INC<br />";} 
 if (in_array("4", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Calcular Otros Imp.<br />";} 
 if (in_array("1", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Incluir INC en el costo<br />";} 
 if (in_array("2", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Incluir Otros Imp. en el costo<br />";} 
?>
<input type="hidden" name="impuestos_compra" value="<?php echo $this->form_encode_input($impuestos_compra) . "\">" . $impuestos_compra_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_compra_look = "";
 if (in_array("3", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Calcular INC<br />";} 
 if (in_array("4", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Calcular Otros Imp.<br />";} 
 if (in_array("1", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Incluir INC en el costo<br />";} 
 if (in_array("2", $this->impuestos_compra_1))  { $impuestos_compra_look .= "Incluir Otros Imp. en el costo<br />";} 
?>
<span id="id_read_on_impuestos_compra" class="css_impuestos_compra_line" style="<?php echo $sStyleReadLab_impuestos_compra; ?>"><?php echo $this->form_format_readonly("impuestos_compra", $this->form_encode_input($impuestos_compra_look)); ?></span><span id="id_read_off_impuestos_compra" class="css_read_off_impuestos_compra css_impuestos_compra_line" style="<?php echo $sStyleReadInp_impuestos_compra; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos_compra\" style=\"display: inline-block\" class=\"css_impuestos_compra_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_compra_line"><?php $tempOptionId = "id-opt-impuestos_compra" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_compra sc-ui-checkbox-impuestos_compra sc-js-input" name="impuestos_compra[]" value="3"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_compra'][] = '3'; ?>
<?php  if (in_array("3", $this->impuestos_compra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular INC</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_compra_line"><?php $tempOptionId = "id-opt-impuestos_compra" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_compra sc-ui-checkbox-impuestos_compra sc-js-input" name="impuestos_compra[]" value="4"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_compra'][] = '4'; ?>
<?php  if (in_array("4", $this->impuestos_compra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular Otros Imp.</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_impuestos_compra_line"><?php $tempOptionId = "id-opt-impuestos_compra" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_compra sc-ui-checkbox-impuestos_compra sc-js-input" name="impuestos_compra[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_compra'][] = '1'; ?>
<?php  if (in_array("1", $this->impuestos_compra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Incluir INC en el costo</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_compra_line"><?php $tempOptionId = "id-opt-impuestos_compra" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_compra sc-ui-checkbox-impuestos_compra sc-js-input" name="impuestos_compra[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_compra'][] = '2'; ?>
<?php  if (in_array("2", $this->impuestos_compra_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Incluir Otros Imp. en el costo</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_impuestos_compra_dumb = ('' == $sStyleHidden_impuestos_compra) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_impuestos_compra_dumb" style="<?php echo $sStyleHidden_impuestos_compra_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_3"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_3" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>CUENTAS CONTABLES VENTAS POR DEFECTO<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retegrupo_vta']))
   {
       $this->nm_new_label['retegrupo_vta'] = "Porcentaje de  Retención (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retegrupo_vta = $this->retegrupo_vta;
   $sStyleHidden_retegrupo_vta = '';
   if (isset($this->nmgp_cmp_hidden['retegrupo_vta']) && $this->nmgp_cmp_hidden['retegrupo_vta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retegrupo_vta']);
       $sStyleHidden_retegrupo_vta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retegrupo_vta = 'display: none;';
   $sStyleReadInp_retegrupo_vta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retegrupo_vta']) && $this->nmgp_cmp_readonly['retegrupo_vta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retegrupo_vta']);
       $sStyleReadLab_retegrupo_vta = '';
       $sStyleReadInp_retegrupo_vta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retegrupo_vta']) && $this->nmgp_cmp_hidden['retegrupo_vta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retegrupo_vta" value="<?php echo $this->form_encode_input($this->retegrupo_vta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retegrupo_vta_line" id="hidden_field_data_retegrupo_vta" style="<?php echo $sStyleHidden_retegrupo_vta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retegrupo_vta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retegrupo_vta_label" style=""><span id="id_label_retegrupo_vta"><?php echo $this->nm_new_label['retegrupo_vta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retegrupo_vta"]) &&  $this->nmgp_cmp_readonly["retegrupo_vta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'][] = $rs->fields[0];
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
   $retegrupo_vta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_vta_1))
          {
              foreach ($this->retegrupo_vta_1 as $tmp_retegrupo_vta)
              {
                  if (trim($tmp_retegrupo_vta) === trim($cadaselect[1])) { $retegrupo_vta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo_vta) === trim($cadaselect[1])) { $retegrupo_vta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retegrupo_vta" value="<?php echo $this->form_encode_input($retegrupo_vta) . "\">" . $retegrupo_vta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retegrupo_vta();
   $x = 0 ; 
   $retegrupo_vta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retegrupo_vta_1))
          {
              foreach ($this->retegrupo_vta_1 as $tmp_retegrupo_vta)
              {
                  if (trim($tmp_retegrupo_vta) === trim($cadaselect[1])) { $retegrupo_vta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retegrupo_vta) === trim($cadaselect[1])) { $retegrupo_vta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retegrupo_vta_look))
          {
              $retegrupo_vta_look = $this->retegrupo_vta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retegrupo_vta\" class=\"css_retegrupo_vta_line\" style=\"" .  $sStyleReadLab_retegrupo_vta . "\">" . $this->form_format_readonly("retegrupo_vta", $this->form_encode_input($retegrupo_vta_look)) . "</span><span id=\"id_read_off_retegrupo_vta\" class=\"css_read_off_retegrupo_vta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retegrupo_vta . "\">";
   echo " <span id=\"idAjaxSelect_retegrupo_vta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retegrupo_vta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retegrupo_vta\" name=\"retegrupo_vta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retegrupo_vta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retegrupo_vta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retegrupo_vta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retegrupo_vta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retegrupo_vta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['retefuente_vta']))
   {
       $this->nm_new_label['retefuente_vta'] = "Retefuente";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $retefuente_vta = $this->retefuente_vta;
   $sStyleHidden_retefuente_vta = '';
   if (isset($this->nmgp_cmp_hidden['retefuente_vta']) && $this->nmgp_cmp_hidden['retefuente_vta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['retefuente_vta']);
       $sStyleHidden_retefuente_vta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_retefuente_vta = 'display: none;';
   $sStyleReadInp_retefuente_vta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['retefuente_vta']) && $this->nmgp_cmp_readonly['retefuente_vta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['retefuente_vta']);
       $sStyleReadLab_retefuente_vta = '';
       $sStyleReadInp_retefuente_vta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['retefuente_vta']) && $this->nmgp_cmp_hidden['retefuente_vta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="retefuente_vta" value="<?php echo $this->form_encode_input($this->retefuente_vta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_retefuente_vta_line" id="hidden_field_data_retefuente_vta" style="<?php echo $sStyleHidden_retefuente_vta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_retefuente_vta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_retefuente_vta_label" style=""><span id="id_label_retefuente_vta"><?php echo $this->nm_new_label['retefuente_vta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["retefuente_vta"]) &&  $this->nmgp_cmp_readonly["retefuente_vta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'] = array(); 
}
if ($this->retegrupo_vta != "")
{ 
   $this->nm_clear_val("retegrupo_vta");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'] = array(); 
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

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tipo_retenciones where id='$this->retegrupo_vta')  ORDER BY id_puc";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'][] = $rs->fields[0];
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
   $retefuente_vta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_vta_1))
          {
              foreach ($this->retefuente_vta_1 as $tmp_retefuente_vta)
              {
                  if (trim($tmp_retefuente_vta) === trim($cadaselect[1])) { $retefuente_vta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_vta) === trim($cadaselect[1])) { $retefuente_vta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="retefuente_vta" value="<?php echo $this->form_encode_input($retefuente_vta) . "\">" . $retefuente_vta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_retefuente_vta();
   $x = 0 ; 
   $retefuente_vta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->retefuente_vta_1))
          {
              foreach ($this->retefuente_vta_1 as $tmp_retefuente_vta)
              {
                  if (trim($tmp_retefuente_vta) === trim($cadaselect[1])) { $retefuente_vta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->retefuente_vta) === trim($cadaselect[1])) { $retefuente_vta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($retefuente_vta_look))
          {
              $retefuente_vta_look = $this->retefuente_vta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_retefuente_vta\" class=\"css_retefuente_vta_line\" style=\"" .  $sStyleReadLab_retefuente_vta . "\">" . $this->form_format_readonly("retefuente_vta", $this->form_encode_input($retefuente_vta_look)) . "</span><span id=\"id_read_off_retefuente_vta\" class=\"css_read_off_retefuente_vta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_retefuente_vta . "\">";
   echo " <span id=\"idAjaxSelect_retefuente_vta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_retefuente_vta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_retefuente_vta\" name=\"retefuente_vta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_retefuente_vta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->retefuente_vta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->retefuente_vta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_retefuente_vta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_retefuente_vta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_grupo']))
   {
       $this->nm_new_label['iva_grupo'] = "Porcentaje de IVA (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_grupo = $this->iva_grupo;
   $sStyleHidden_iva_grupo = '';
   if (isset($this->nmgp_cmp_hidden['iva_grupo']) && $this->nmgp_cmp_hidden['iva_grupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_grupo']);
       $sStyleHidden_iva_grupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_grupo = 'display: none;';
   $sStyleReadInp_iva_grupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_grupo']) && $this->nmgp_cmp_readonly['iva_grupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_grupo']);
       $sStyleReadLab_iva_grupo = '';
       $sStyleReadInp_iva_grupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_grupo']) && $this->nmgp_cmp_hidden['iva_grupo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_grupo" value="<?php echo $this->form_encode_input($this->iva_grupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_grupo_line" id="hidden_field_data_iva_grupo" style="<?php echo $sStyleHidden_iva_grupo; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_grupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_grupo_label" style=""><span id="id_label_iva_grupo"><?php echo $this->nm_new_label['iva_grupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_grupo"]) &&  $this->nmgp_cmp_readonly["iva_grupo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'][] = $rs->fields[0];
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
   $iva_grupo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_grupo_1))
          {
              foreach ($this->iva_grupo_1 as $tmp_iva_grupo)
              {
                  if (trim($tmp_iva_grupo) === trim($cadaselect[1])) { $iva_grupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_grupo) === trim($cadaselect[1])) { $iva_grupo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_grupo" value="<?php echo $this->form_encode_input($iva_grupo) . "\">" . $iva_grupo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_grupo();
   $x = 0 ; 
   $iva_grupo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_grupo_1))
          {
              foreach ($this->iva_grupo_1 as $tmp_iva_grupo)
              {
                  if (trim($tmp_iva_grupo) === trim($cadaselect[1])) { $iva_grupo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_grupo) === trim($cadaselect[1])) { $iva_grupo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_grupo_look))
          {
              $iva_grupo_look = $this->iva_grupo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_grupo\" class=\"css_iva_grupo_line\" style=\"" .  $sStyleReadLab_iva_grupo . "\">" . $this->form_format_readonly("iva_grupo", $this->form_encode_input($iva_grupo_look)) . "</span><span id=\"id_read_off_iva_grupo\" class=\"css_read_off_iva_grupo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_grupo . "\">";
   echo " <span id=\"idAjaxSelect_iva_grupo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_grupo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_grupo\" name=\"iva_grupo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_iva_grupo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_grupo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_grupo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_grupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_grupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aux_iva_ventas']))
   {
       $this->nm_new_label['aux_iva_ventas'] = "IVA";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aux_iva_ventas = $this->aux_iva_ventas;
   $sStyleHidden_aux_iva_ventas = '';
   if (isset($this->nmgp_cmp_hidden['aux_iva_ventas']) && $this->nmgp_cmp_hidden['aux_iva_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aux_iva_ventas']);
       $sStyleHidden_aux_iva_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aux_iva_ventas = 'display: none;';
   $sStyleReadInp_aux_iva_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aux_iva_ventas']) && $this->nmgp_cmp_readonly['aux_iva_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aux_iva_ventas']);
       $sStyleReadLab_aux_iva_ventas = '';
       $sStyleReadInp_aux_iva_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aux_iva_ventas']) && $this->nmgp_cmp_hidden['aux_iva_ventas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aux_iva_ventas" value="<?php echo $this->form_encode_input($this->aux_iva_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aux_iva_ventas_line" id="hidden_field_data_aux_iva_ventas" style="<?php echo $sStyleHidden_aux_iva_ventas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aux_iva_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aux_iva_ventas_label" style=""><span id="id_label_aux_iva_ventas"><?php echo $this->nm_new_label['aux_iva_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aux_iva_ventas"]) &&  $this->nmgp_cmp_readonly["aux_iva_ventas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas'] = array(); 
}
if ($this->iva_grupo != "")
{ 
   $this->nm_clear_val("iva_grupo");
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas'] = array(); 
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

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc  WHERE id_puc = (select cta_contable from tabla_iva where id='$this->iva_grupo')  ORDER BY id_puc";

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_aux_iva_ventas'][] = $rs->fields[0];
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
   $aux_iva_ventas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_ventas_1))
          {
              foreach ($this->aux_iva_ventas_1 as $tmp_aux_iva_ventas)
              {
                  if (trim($tmp_aux_iva_ventas) === trim($cadaselect[1])) { $aux_iva_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_ventas) === trim($cadaselect[1])) { $aux_iva_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="aux_iva_ventas" value="<?php echo $this->form_encode_input($aux_iva_ventas) . "\">" . $aux_iva_ventas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_aux_iva_ventas();
   $x = 0 ; 
   $aux_iva_ventas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->aux_iva_ventas_1))
          {
              foreach ($this->aux_iva_ventas_1 as $tmp_aux_iva_ventas)
              {
                  if (trim($tmp_aux_iva_ventas) === trim($cadaselect[1])) { $aux_iva_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->aux_iva_ventas) === trim($cadaselect[1])) { $aux_iva_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($aux_iva_ventas_look))
          {
              $aux_iva_ventas_look = $this->aux_iva_ventas;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_aux_iva_ventas\" class=\"css_aux_iva_ventas_line\" style=\"" .  $sStyleReadLab_aux_iva_ventas . "\">" . $this->form_format_readonly("aux_iva_ventas", $this->form_encode_input($aux_iva_ventas_look)) . "</span><span id=\"id_read_off_aux_iva_ventas\" class=\"css_read_off_aux_iva_ventas" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_aux_iva_ventas . "\">";
   echo " <span id=\"idAjaxSelect_aux_iva_ventas\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_aux_iva_ventas_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_aux_iva_ventas\" name=\"aux_iva_ventas\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->aux_iva_ventas) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->aux_iva_ventas)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aux_iva_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aux_iva_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['base_grav_ventas']))
   {
       $this->nm_new_label['base_grav_ventas'] = "Base";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $base_grav_ventas = $this->base_grav_ventas;
   $sStyleHidden_base_grav_ventas = '';
   if (isset($this->nmgp_cmp_hidden['base_grav_ventas']) && $this->nmgp_cmp_hidden['base_grav_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['base_grav_ventas']);
       $sStyleHidden_base_grav_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_base_grav_ventas = 'display: none;';
   $sStyleReadInp_base_grav_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['base_grav_ventas']) && $this->nmgp_cmp_readonly['base_grav_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['base_grav_ventas']);
       $sStyleReadLab_base_grav_ventas = '';
       $sStyleReadInp_base_grav_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['base_grav_ventas']) && $this->nmgp_cmp_hidden['base_grav_ventas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="base_grav_ventas" value="<?php echo $this->form_encode_input($this->base_grav_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_base_grav_ventas_line" id="hidden_field_data_base_grav_ventas" style="<?php echo $sStyleHidden_base_grav_ventas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_base_grav_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_base_grav_ventas_label" style=""><span id="id_label_base_grav_ventas"><?php echo $this->nm_new_label['base_grav_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["base_grav_ventas"]) &&  $this->nmgp_cmp_readonly["base_grav_ventas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'][] = $rs->fields[0];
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
   $base_grav_ventas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_ventas_1))
          {
              foreach ($this->base_grav_ventas_1 as $tmp_base_grav_ventas)
              {
                  if (trim($tmp_base_grav_ventas) === trim($cadaselect[1])) { $base_grav_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_ventas) === trim($cadaselect[1])) { $base_grav_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="base_grav_ventas" value="<?php echo $this->form_encode_input($base_grav_ventas) . "\">" . $base_grav_ventas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_base_grav_ventas();
   $x = 0 ; 
   $base_grav_ventas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->base_grav_ventas_1))
          {
              foreach ($this->base_grav_ventas_1 as $tmp_base_grav_ventas)
              {
                  if (trim($tmp_base_grav_ventas) === trim($cadaselect[1])) { $base_grav_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->base_grav_ventas) === trim($cadaselect[1])) { $base_grav_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($base_grav_ventas_look))
          {
              $base_grav_ventas_look = $this->base_grav_ventas;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_base_grav_ventas\" class=\"css_base_grav_ventas_line\" style=\"" .  $sStyleReadLab_base_grav_ventas . "\">" . $this->form_format_readonly("base_grav_ventas", $this->form_encode_input($base_grav_ventas_look)) . "</span><span id=\"id_read_off_base_grav_ventas\" class=\"css_read_off_base_grav_ventas" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_base_grav_ventas . "\">";
   echo " <span id=\"idAjaxSelect_base_grav_ventas\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_base_grav_ventas_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_base_grav_ventas\" name=\"base_grav_ventas\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_base_grav_ventas'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->base_grav_ventas) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->base_grav_ventas)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_base_grav_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_base_grav_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['costos_grava_ventas']))
   {
       $this->nm_new_label['costos_grava_ventas'] = "Costos M/cia";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $costos_grava_ventas = $this->costos_grava_ventas;
   $sStyleHidden_costos_grava_ventas = '';
   if (isset($this->nmgp_cmp_hidden['costos_grava_ventas']) && $this->nmgp_cmp_hidden['costos_grava_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['costos_grava_ventas']);
       $sStyleHidden_costos_grava_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_costos_grava_ventas = 'display: none;';
   $sStyleReadInp_costos_grava_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['costos_grava_ventas']) && $this->nmgp_cmp_readonly['costos_grava_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['costos_grava_ventas']);
       $sStyleReadLab_costos_grava_ventas = '';
       $sStyleReadInp_costos_grava_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['costos_grava_ventas']) && $this->nmgp_cmp_hidden['costos_grava_ventas'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="costos_grava_ventas" value="<?php echo $this->form_encode_input($this->costos_grava_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_costos_grava_ventas_line" id="hidden_field_data_costos_grava_ventas" style="<?php echo $sStyleHidden_costos_grava_ventas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_costos_grava_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_costos_grava_ventas_label" style=""><span id="id_label_costos_grava_ventas"><?php echo $this->nm_new_label['costos_grava_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["costos_grava_ventas"]) &&  $this->nmgp_cmp_readonly["costos_grava_ventas"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'][] = $rs->fields[0];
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
   $costos_grava_ventas_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->costos_grava_ventas_1))
          {
              foreach ($this->costos_grava_ventas_1 as $tmp_costos_grava_ventas)
              {
                  if (trim($tmp_costos_grava_ventas) === trim($cadaselect[1])) { $costos_grava_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->costos_grava_ventas) === trim($cadaselect[1])) { $costos_grava_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="costos_grava_ventas" value="<?php echo $this->form_encode_input($costos_grava_ventas) . "\">" . $costos_grava_ventas_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_costos_grava_ventas();
   $x = 0 ; 
   $costos_grava_ventas_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->costos_grava_ventas_1))
          {
              foreach ($this->costos_grava_ventas_1 as $tmp_costos_grava_ventas)
              {
                  if (trim($tmp_costos_grava_ventas) === trim($cadaselect[1])) { $costos_grava_ventas_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->costos_grava_ventas) === trim($cadaselect[1])) { $costos_grava_ventas_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($costos_grava_ventas_look))
          {
              $costos_grava_ventas_look = $this->costos_grava_ventas;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_costos_grava_ventas\" class=\"css_costos_grava_ventas_line\" style=\"" .  $sStyleReadLab_costos_grava_ventas . "\">" . $this->form_format_readonly("costos_grava_ventas", $this->form_encode_input($costos_grava_ventas_look)) . "</span><span id=\"id_read_off_costos_grava_ventas\" class=\"css_read_off_costos_grava_ventas" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_costos_grava_ventas . "\">";
   echo " <span id=\"idAjaxSelect_costos_grava_ventas\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_costos_grava_ventas_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_costos_grava_ventas\" name=\"costos_grava_ventas\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_costos_grava_ventas'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->costos_grava_ventas) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->costos_grava_ventas)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_costos_grava_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_costos_grava_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['inv_costvta_grav']))
   {
       $this->nm_new_label['inv_costvta_grav'] = "Inventario Costo Venta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $inv_costvta_grav = $this->inv_costvta_grav;
   $sStyleHidden_inv_costvta_grav = '';
   if (isset($this->nmgp_cmp_hidden['inv_costvta_grav']) && $this->nmgp_cmp_hidden['inv_costvta_grav'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['inv_costvta_grav']);
       $sStyleHidden_inv_costvta_grav = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_inv_costvta_grav = 'display: none;';
   $sStyleReadInp_inv_costvta_grav = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['inv_costvta_grav']) && $this->nmgp_cmp_readonly['inv_costvta_grav'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['inv_costvta_grav']);
       $sStyleReadLab_inv_costvta_grav = '';
       $sStyleReadInp_inv_costvta_grav = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['inv_costvta_grav']) && $this->nmgp_cmp_hidden['inv_costvta_grav'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="inv_costvta_grav" value="<?php echo $this->form_encode_input($this->inv_costvta_grav) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_inv_costvta_grav_line" id="hidden_field_data_inv_costvta_grav" style="<?php echo $sStyleHidden_inv_costvta_grav; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_inv_costvta_grav_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_inv_costvta_grav_label" style=""><span id="id_label_inv_costvta_grav"><?php echo $this->nm_new_label['inv_costvta_grav']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["inv_costvta_grav"]) &&  $this->nmgp_cmp_readonly["inv_costvta_grav"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'] = array(); 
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'][] = $rs->fields[0];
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
   $inv_costvta_grav_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->inv_costvta_grav_1))
          {
              foreach ($this->inv_costvta_grav_1 as $tmp_inv_costvta_grav)
              {
                  if (trim($tmp_inv_costvta_grav) === trim($cadaselect[1])) { $inv_costvta_grav_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->inv_costvta_grav) === trim($cadaselect[1])) { $inv_costvta_grav_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="inv_costvta_grav" value="<?php echo $this->form_encode_input($inv_costvta_grav) . "\">" . $inv_costvta_grav_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_inv_costvta_grav();
   $x = 0 ; 
   $inv_costvta_grav_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->inv_costvta_grav_1))
          {
              foreach ($this->inv_costvta_grav_1 as $tmp_inv_costvta_grav)
              {
                  if (trim($tmp_inv_costvta_grav) === trim($cadaselect[1])) { $inv_costvta_grav_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->inv_costvta_grav) === trim($cadaselect[1])) { $inv_costvta_grav_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($inv_costvta_grav_look))
          {
              $inv_costvta_grav_look = $this->inv_costvta_grav;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_inv_costvta_grav\" class=\"css_inv_costvta_grav_line\" style=\"" .  $sStyleReadLab_inv_costvta_grav . "\">" . $this->form_format_readonly("inv_costvta_grav", $this->form_encode_input($inv_costvta_grav_look)) . "</span><span id=\"id_read_off_inv_costvta_grav\" class=\"css_read_off_inv_costvta_grav" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_inv_costvta_grav . "\">";
   echo " <span id=\"idAjaxSelect_inv_costvta_grav\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_inv_costvta_grav_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_inv_costvta_grav\" name=\"inv_costvta_grav\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_inv_costvta_grav'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->inv_costvta_grav) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->inv_costvta_grav)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_inv_costvta_grav_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_inv_costvta_grav_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_imp_ventas']))
    {
        $this->nm_new_label['otros_imp_ventas'] = "Imp. Consumo (INC)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_imp_ventas = $this->otros_imp_ventas;
   $sStyleHidden_otros_imp_ventas = '';
   if (isset($this->nmgp_cmp_hidden['otros_imp_ventas']) && $this->nmgp_cmp_hidden['otros_imp_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_imp_ventas']);
       $sStyleHidden_otros_imp_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_imp_ventas = 'display: none;';
   $sStyleReadInp_otros_imp_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_imp_ventas']) && $this->nmgp_cmp_readonly['otros_imp_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_imp_ventas']);
       $sStyleReadLab_otros_imp_ventas = '';
       $sStyleReadInp_otros_imp_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_imp_ventas']) && $this->nmgp_cmp_hidden['otros_imp_ventas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_imp_ventas" value="<?php echo $this->form_encode_input($otros_imp_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_imp_ventas_line" id="hidden_field_data_otros_imp_ventas" style="<?php echo $sStyleHidden_otros_imp_ventas; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_imp_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_imp_ventas_label" style=""><span id="id_label_otros_imp_ventas"><?php echo $this->nm_new_label['otros_imp_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_imp_ventas"]) &&  $this->nmgp_cmp_readonly["otros_imp_ventas"] == "on") { 

 ?>
<input type="hidden" name="otros_imp_ventas" value="<?php echo $this->form_encode_input($otros_imp_ventas) . "\">" . $otros_imp_ventas . ""; ?>
<?php } else { ?>

<?php
$aRecData['otros_imp_ventas'] = $this->otros_imp_ventas;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_ventas");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_ventas), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_ventas)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_ventas])) ? $aLookup[0][$unformatted_value_otros_imp_ventas] : $this->otros_imp_ventas;
$otros_imp_ventas_look = (isset($aLookup[0][$unformatted_value_otros_imp_ventas])) ? $aLookup[0][$unformatted_value_otros_imp_ventas] : $this->otros_imp_ventas;
?>
<span id="id_read_on_otros_imp_ventas" class="sc-ui-readonly-otros_imp_ventas css_otros_imp_ventas_line" style="<?php echo $sStyleReadLab_otros_imp_ventas; ?>"><?php echo $this->form_format_readonly("otros_imp_ventas", str_replace("<", "&lt;", $otros_imp_ventas_look)); ?></span><span id="id_read_off_otros_imp_ventas" class="css_read_off_otros_imp_ventas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_imp_ventas; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_imp_ventas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_otros_imp_ventas" type=text name="otros_imp_ventas" value="<?php echo $this->form_encode_input($otros_imp_ventas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_imp_ventas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_imp_ventas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_imp_ventas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['otros_imp_ventas'] = $this->otros_imp_ventas;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_ventas");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_ventas), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_ventas)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_ventas])) ? $aLookup[0][$unformatted_value_otros_imp_ventas] : '';
$otros_imp_ventas_look = (isset($aLookup[0][$unformatted_value_otros_imp_ventas])) ? $aLookup[0][$unformatted_value_otros_imp_ventas] : '';
?>
<input type="text" id="id_ac_otros_imp_ventas" name="otros_imp_ventas_autocomp" class="scFormObjectOdd sc-ui-autocomp-otros_imp_ventas sc-js-input css_otros_imp_ventas_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_imp_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_imp_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['otros_imp_ventas2']))
    {
        $this->nm_new_label['otros_imp_ventas2'] = "Otros Imp.";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $otros_imp_ventas2 = $this->otros_imp_ventas2;
   $sStyleHidden_otros_imp_ventas2 = '';
   if (isset($this->nmgp_cmp_hidden['otros_imp_ventas2']) && $this->nmgp_cmp_hidden['otros_imp_ventas2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['otros_imp_ventas2']);
       $sStyleHidden_otros_imp_ventas2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_otros_imp_ventas2 = 'display: none;';
   $sStyleReadInp_otros_imp_ventas2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['otros_imp_ventas2']) && $this->nmgp_cmp_readonly['otros_imp_ventas2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['otros_imp_ventas2']);
       $sStyleReadLab_otros_imp_ventas2 = '';
       $sStyleReadInp_otros_imp_ventas2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['otros_imp_ventas2']) && $this->nmgp_cmp_hidden['otros_imp_ventas2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="otros_imp_ventas2" value="<?php echo $this->form_encode_input($otros_imp_ventas2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_otros_imp_ventas2_line" id="hidden_field_data_otros_imp_ventas2" style="<?php echo $sStyleHidden_otros_imp_ventas2; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_otros_imp_ventas2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_otros_imp_ventas2_label" style=""><span id="id_label_otros_imp_ventas2"><?php echo $this->nm_new_label['otros_imp_ventas2']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["otros_imp_ventas2"]) &&  $this->nmgp_cmp_readonly["otros_imp_ventas2"] == "on") { 

 ?>
<input type="hidden" name="otros_imp_ventas2" value="<?php echo $this->form_encode_input($otros_imp_ventas2) . "\">" . $otros_imp_ventas2 . ""; ?>
<?php } else { ?>

<?php
$aRecData['otros_imp_ventas2'] = $this->otros_imp_ventas2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_ventas2");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_ventas2), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_ventas2)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_ventas2])) ? $aLookup[0][$unformatted_value_otros_imp_ventas2] : $this->otros_imp_ventas2;
$otros_imp_ventas2_look = (isset($aLookup[0][$unformatted_value_otros_imp_ventas2])) ? $aLookup[0][$unformatted_value_otros_imp_ventas2] : $this->otros_imp_ventas2;
?>
<span id="id_read_on_otros_imp_ventas2" class="sc-ui-readonly-otros_imp_ventas2 css_otros_imp_ventas2_line" style="<?php echo $sStyleReadLab_otros_imp_ventas2; ?>"><?php echo $this->form_format_readonly("otros_imp_ventas2", str_replace("<", "&lt;", $otros_imp_ventas2_look)); ?></span><span id="id_read_off_otros_imp_ventas2" class="css_read_off_otros_imp_ventas2<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_otros_imp_ventas2; ?>">
 <input class="sc-js-input scFormObjectOdd css_otros_imp_ventas2_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_otros_imp_ventas2" type=text name="otros_imp_ventas2" value="<?php echo $this->form_encode_input($otros_imp_ventas2) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['otros_imp_ventas2']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['otros_imp_ventas2']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['otros_imp_ventas2']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['otros_imp_ventas2'] = $this->otros_imp_ventas2;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'] = array(); 
    }

   $old_value_imp_consumo_compra = $this->imp_consumo_compra;
   $old_value_sob_tasa_compra = $this->sob_tasa_compra;
   $old_value_otros_imp_ventas = $this->otros_imp_ventas;
   $old_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $old_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $old_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $old_value_otros_imp_dev2 = $this->otros_imp_dev2;
   $this->nm_tira_formatacao();

   $this->nm_clear_val("otros_imp_ventas2");

   $unformatted_value_imp_consumo_compra = $this->imp_consumo_compra;
   $unformatted_value_sob_tasa_compra = $this->sob_tasa_compra;
   $unformatted_value_otros_imp_ventas = $this->otros_imp_ventas;
   $unformatted_value_otros_imp_ventas2 = $this->otros_imp_ventas2;
   $unformatted_value_imp_consumo_devcompra = $this->imp_consumo_devcompra;
   $unformatted_value_sob_tasa_devcompra = $this->sob_tasa_devcompra;
   $unformatted_value_otros_imp_dev2 = $this->otros_imp_dev2;

   $nm_comando = "SELECT id_puc, concat(cuenta,' ',descripcion) FROM puc WHERE (length(cuenta) = 9) AND id_puc = " . substr($this->Db->qstr($this->otros_imp_ventas2), 1, -1) . " ORDER BY id_puc";

   $this->imp_consumo_compra = $old_value_imp_consumo_compra;
   $this->sob_tasa_compra = $old_value_sob_tasa_compra;
   $this->otros_imp_ventas = $old_value_otros_imp_ventas;
   $this->otros_imp_ventas2 = $old_value_otros_imp_ventas2;
   $this->imp_consumo_devcompra = $old_value_imp_consumo_devcompra;
   $this->sob_tasa_devcompra = $old_value_sob_tasa_devcompra;
   $this->otros_imp_dev2 = $old_value_otros_imp_dev2;

   if ('' != $this->otros_imp_ventas2)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_otros_imp_ventas2'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_otros_imp_ventas2])) ? $aLookup[0][$unformatted_value_otros_imp_ventas2] : '';
$otros_imp_ventas2_look = (isset($aLookup[0][$unformatted_value_otros_imp_ventas2])) ? $aLookup[0][$unformatted_value_otros_imp_ventas2] : '';
?>
<input type="text" id="id_ac_otros_imp_ventas2" name="otros_imp_ventas2_autocomp" class="scFormObjectOdd sc-ui-autocomp-otros_imp_ventas2 sc-js-input css_otros_imp_ventas2_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_otros_imp_ventas2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_otros_imp_ventas2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['impuestos_venta']))
   {
       $this->nm_new_label['impuestos_venta'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $impuestos_venta = $this->impuestos_venta;
   $sStyleHidden_impuestos_venta = '';
   if (isset($this->nmgp_cmp_hidden['impuestos_venta']) && $this->nmgp_cmp_hidden['impuestos_venta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['impuestos_venta']);
       $sStyleHidden_impuestos_venta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_impuestos_venta = 'display: none;';
   $sStyleReadInp_impuestos_venta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['impuestos_venta']) && $this->nmgp_cmp_readonly['impuestos_venta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['impuestos_venta']);
       $sStyleReadLab_impuestos_venta = '';
       $sStyleReadInp_impuestos_venta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['impuestos_venta']) && $this->nmgp_cmp_hidden['impuestos_venta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="impuestos_venta" value="<?php echo $this->form_encode_input($this->impuestos_venta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->impuestos_venta_1 = explode(";", trim($this->impuestos_venta));
  } 
  else
  {
      if (empty($this->impuestos_venta))
      {
          $this->impuestos_venta_1= array(); 
      } 
      else
      {
          $this->impuestos_venta_1= $this->impuestos_venta; 
          $this->impuestos_venta= ""; 
          foreach ($this->impuestos_venta_1 as $cada_impuestos_venta)
          {
             if (!empty($impuestos_venta))
             {
                 $this->impuestos_venta.= ";"; 
             } 
             $this->impuestos_venta.= $cada_impuestos_venta; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_impuestos_venta_line" id="hidden_field_data_impuestos_venta" style="<?php echo $sStyleHidden_impuestos_venta; ?>"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuestos_venta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuestos_venta_label" style=""><span id="id_label_impuestos_venta"><?php echo $this->nm_new_label['impuestos_venta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuestos_venta"]) &&  $this->nmgp_cmp_readonly["impuestos_venta"] == "on") { 

$impuestos_venta_look = "";
 if (in_array("1", $this->impuestos_venta_1))  { $impuestos_venta_look .= "Calcular INC<br />";} 
 if (in_array("2", $this->impuestos_venta_1))  { $impuestos_venta_look .= "Calcular Otros Imp<br />";} 
?>
<input type="hidden" name="impuestos_venta" value="<?php echo $this->form_encode_input($impuestos_venta) . "\">" . $impuestos_venta_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_venta_look = "";
 if (in_array("1", $this->impuestos_venta_1))  { $impuestos_venta_look .= "Calcular INC<br />";} 
 if (in_array("2", $this->impuestos_venta_1))  { $impuestos_venta_look .= "Calcular Otros Imp<br />";} 
?>
<span id="id_read_on_impuestos_venta" class="css_impuestos_venta_line" style="<?php echo $sStyleReadLab_impuestos_venta; ?>"><?php echo $this->form_format_readonly("impuestos_venta", $this->form_encode_input($impuestos_venta_look)); ?></span><span id="id_read_off_impuestos_venta" class="css_read_off_impuestos_venta css_impuestos_venta_line" style="<?php echo $sStyleReadInp_impuestos_venta; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos_venta\" style=\"display: inline-block\" class=\"css_impuestos_venta_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_venta_line"><?php $tempOptionId = "id-opt-impuestos_venta" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_venta sc-ui-checkbox-impuestos_venta sc-js-input" name="impuestos_venta[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_venta'][] = '1'; ?>
<?php  if (in_array("1", $this->impuestos_venta_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular INC</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_venta_line"><?php $tempOptionId = "id-opt-impuestos_venta" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos_venta sc-ui-checkbox-impuestos_venta sc-js-input" name="impuestos_venta[]" value="2"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_categories_mob']['Lookup_impuestos_venta'][] = '2'; ?>
<?php  if (in_array("2", $this->impuestos_venta_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Calcular Otros Imp</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_venta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_venta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
