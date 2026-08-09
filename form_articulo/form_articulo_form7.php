<div id="form_articulo_form7" style='<?php echo ($this->tabCssClass["form_articulo_form7"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_16"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['centrocost']))
   {
       $this->nmgp_cmp_hidden['centrocost'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_16" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf16\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Modelos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>
   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['modelos']))
   {
       $this->nm_new_label['modelos'] = "Modelos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $modelos = $this->modelos;
   $sStyleHidden_modelos = '';
   if (isset($this->nmgp_cmp_hidden['modelos']) && $this->nmgp_cmp_hidden['modelos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['modelos']);
       $sStyleHidden_modelos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_modelos = 'display: none;';
   $sStyleReadInp_modelos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['modelos']) && $this->nmgp_cmp_readonly['modelos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['modelos']);
       $sStyleReadLab_modelos = '';
       $sStyleReadInp_modelos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['modelos']) && $this->nmgp_cmp_hidden['modelos'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="modelos" value="<?php echo $this->form_encode_input($this->modelos_hidden) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->modelos_1 = explode("@?@", $this->modelos) ; ?>
    <TD class="scFormLabelOdd scUiLabelWidthFix css_modelos_label" id="hidden_field_label_modelos" style="<?php echo $sStyleHidden_modelos; ?>"><span id="id_label_modelos"><?php echo $this->nm_new_label['modelos']; ?></span></TD>
    <TD class="scFormDataOdd css_modelos_line" id="hidden_field_data_modelos" style="<?php echo $sStyleHidden_modelos; ?>vertical-align: top;"> 
<?php  
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_fecha_compra = $this->fecha_compra;
   $old_value_ultimo_costo = $this->ultimo_costo;
   $old_value_cant_tmp = $this->cant_tmp;
   $old_value_referencia_anter = $this->referencia_anter;
   $old_value_inc_valor = $this->inc_valor;
   $old_value_inc_porcentaje = $this->inc_porcentaje;
   $old_value_sobretasa = $this->sobretasa;
   $old_value_garantia = $this->garantia;
   $old_value_peso = $this->peso;
   $old_value_centrocost = $this->centrocost;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_fecha_compra = $this->fecha_compra;
   $unformatted_value_ultimo_costo = $this->ultimo_costo;
   $unformatted_value_cant_tmp = $this->cant_tmp;
   $unformatted_value_referencia_anter = $this->referencia_anter;
   $unformatted_value_inc_valor = $this->inc_valor;
   $unformatted_value_inc_porcentaje = $this->inc_porcentaje;
   $unformatted_value_sobretasa = $this->sobretasa;
   $unformatted_value_garantia = $this->garantia;
   $unformatted_value_peso = $this->peso;
   $unformatted_value_centrocost = $this->centrocost;

   $kit_inventario_val_str = "";
   if (!empty($this->kit_inventario))
   {
       if (is_array($this->kit_inventario))
       {
           $Tmp_array = $this->kit_inventario;
       }
       else
       {
           $Tmp_array = explode(";", $this->kit_inventario);
       }
       $kit_inventario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $kit_inventario_val_str)
          {
             $kit_inventario_val_str .= ", ";
          }
          $kit_inventario_val_str .= $Tmp_val_cmp;
       }
   }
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
   $modelo_val_str = "''";
   if (!empty($this->modelo))
   {
       if (is_array($this->modelo))
       {
           $Tmp_array = $this->modelo;
       }
       else
       {
           $Tmp_array = explode(",", $this->modelo);
       }
       $modelo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $modelo_val_str)
          {
             $modelo_val_str .= ", ";
          }
          $modelo_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $prioritario_val_str = "";
   if (!empty($this->prioritario))
   {
       if (is_array($this->prioritario))
       {
           $Tmp_array = $this->prioritario;
       }
       else
       {
           $Tmp_array = explode(";", $this->prioritario);
       }
       $prioritario_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prioritario_val_str)
          {
             $prioritario_val_str .= ", ";
          }
          $prioritario_val_str .= $Tmp_val_cmp;
       }
   }
   $es_equivalente_val_str = "";
   if (!empty($this->es_equivalente))
   {
       if (is_array($this->es_equivalente))
       {
           $Tmp_array = $this->es_equivalente;
       }
       else
       {
           $Tmp_array = explode(";", $this->es_equivalente);
       }
       $es_equivalente_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $es_equivalente_val_str)
          {
             $es_equivalente_val_str .= ", ";
          }
          $es_equivalente_val_str .= $Tmp_val_cmp;
       }
   }
   $color_val_str = "''";
   if (!empty($this->color))
   {
       if (is_array($this->color))
       {
           $Tmp_array = $this->color;
       }
       else
       {
           $Tmp_array = explode(";", $this->color);
       }
       $color_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $color_val_str)
          {
             $color_val_str .= ", ";
          }
          $color_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $aplica_conv_val_str = "";
   if (!empty($this->aplica_conv))
   {
       if (is_array($this->aplica_conv))
       {
           $Tmp_array = $this->aplica_conv;
       }
       else
       {
           $Tmp_array = explode(";", $this->aplica_conv);
       }
       $aplica_conv_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aplica_conv_val_str)
          {
             $aplica_conv_val_str .= ", ";
          }
          $aplica_conv_val_str .= $Tmp_val_cmp;
       }
   }
   $art_descontinuado_val_str = "";
   if (!empty($this->art_descontinuado))
   {
       if (is_array($this->art_descontinuado))
       {
           $Tmp_array = $this->art_descontinuado;
       }
       else
       {
           $Tmp_array = explode(";", $this->art_descontinuado);
       }
       $art_descontinuado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $art_descontinuado_val_str)
          {
             $art_descontinuado_val_str .= ", ";
          }
          $art_descontinuado_val_str .= $Tmp_val_cmp;
       }
   }
   $caracteristica_cotizacion_val_str = "";
   if (!empty($this->caracteristica_cotizacion))
   {
       if (is_array($this->caracteristica_cotizacion))
       {
           $Tmp_array = $this->caracteristica_cotizacion;
       }
       else
       {
           $Tmp_array = explode(";", $this->caracteristica_cotizacion);
       }
       $caracteristica_cotizacion_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $caracteristica_cotizacion_val_str)
          {
             $caracteristica_cotizacion_val_str .= ", ";
          }
          $caracteristica_cotizacion_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "select id_modelos, nombre from modelos order by nombre";

   $this->fecha = $old_value_fecha;
   $this->fecha_compra = $old_value_fecha_compra;
   $this->ultimo_costo = $old_value_ultimo_costo;
   $this->cant_tmp = $old_value_cant_tmp;
   $this->referencia_anter = $old_value_referencia_anter;
   $this->inc_valor = $old_value_inc_valor;
   $this->inc_porcentaje = $old_value_inc_porcentaje;
   $this->sobretasa = $old_value_sobretasa;
   $this->garantia = $old_value_garantia;
   $this->peso = $old_value_peso;
   $this->centrocost = $old_value_centrocost;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_articulo']['Lookup_modelos'][] = $rs->fields[0];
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
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   $x = 0 ; 
   echo " <input type=\"hidden\" name=\"modelos_1\" value=\"" . $this->form_encode_input($modelos) . "\">" ; 
   echo "<table style=\"border-width: 0px; border-collapse: collapse\"><tr><td>" ; 
   echo " <span class=\"scFormDataOdd\"></span><input type=\"text\" name=\"nombre_modelos\" value=\"\" size=15 class=\"scFormObjectOdd\" onFocus=\"scCssFocus(this)\" onBlur=\"scCssBlur(this)\">";
   echo " <input type=\"image\" src=\"" . $this->Ini->path_img_global . "/nm_busca.gif\" title=\"" . $this->Ini->Nm_lang['lang_othr_slct'] . "\" ALIGN=\"absmiddle\" onClick=\"lookup_modelos(1); return false;\";\">";
   echo "</td></tr></table>"; 
   $modelos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->modelos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $modelos_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
          if (empty($modelos_look))
          {
              $modelos_look = $this->modelos;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_modelos\" class=\"css_modelos_line\" style=\"" .  $sStyleReadLab_modelos . "\">" . $this->form_format_readonly("modelos", $this->form_encode_input($modelos_look)) . "</span><span id=\"id_read_off_modelos\" class=\"css_read_off_modelos" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_modelos . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_modelos\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_modelos_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_modelos\" name=\"modelos_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('modelos_orig', 'modelos_dest', null);  \" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->modelos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " disabled=\"disabled\" style=\"color: #A0A0A0\"";
                  break;
              }
          }
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
          echo "\r" ; 
          $x++ ; 
   }  ; 
   echo " </select></span>" ; 
   echo "</td>";
   echo "<td align=\"center\">";
   echo "<div class='scBtnPassField' id='modelos_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('modelos_orig', 'modelos_dest', null);    return false;", "nm_add_all('modelos_orig', 'modelos_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('modelos_orig', 'modelos_dest', null);    return false;", "nm_add_sel('modelos_orig', 'modelos_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('modelos_dest', 'modelos_orig', null);    return false;", "nm_del_sel('modelos_dest', 'modelos_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='modelos_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('modelos_dest', 'modelos_orig', null);    return false;", "nm_del_all('modelos_dest', 'modelos_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_modelos_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"modelos_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('modelos_dest', 'modelos_orig', null);  \" alt=\"{type: 'select', enterTab: false}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->modelos_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo "  <option value=\"$cadaselect[1]\" selected>" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>"; 
                  break;
              }
          }
          $x++ ; 
   }  ; 
   echo " </select>" ; 
   echo " <input type=\"hidden\" name=\"modelos\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.modelos_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</TD>
   
<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 2; ?>" >&nbsp;</TD>
<?php } 
?> 


   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
