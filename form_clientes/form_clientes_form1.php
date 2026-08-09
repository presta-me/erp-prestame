<div id="form_clientes_form1" style='<?php echo ($this->tabCssClass["form_clientes_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['cod_fidelizar']))
   {
       $this->nmgp_cmp_hidden['cod_fidelizar'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['zona']))
   {
       $this->nmgp_cmp_hidden['zona'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php $sStyleHidden_asesor_int_dumb = ('' == $sStyleHidden_asesor_int) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_asesor_int_dumb" style="<?php echo $sStyleHidden_asesor_int_dumb; ?>"></TD>
<?php $sStyleHidden_zona_dumb = ('' == $sStyleHidden_zona) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_zona_dumb" style="<?php echo $sStyleHidden_zona_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipocuenta']))
   {
       $this->nm_new_label['tipocuenta'] = "Tipo Cuenta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipocuenta = $this->tipocuenta;
   $sStyleHidden_tipocuenta = '';
   if (isset($this->nmgp_cmp_hidden['tipocuenta']) && $this->nmgp_cmp_hidden['tipocuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipocuenta']);
       $sStyleHidden_tipocuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipocuenta = 'display: none;';
   $sStyleReadInp_tipocuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipocuenta']) && $this->nmgp_cmp_readonly['tipocuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipocuenta']);
       $sStyleReadLab_tipocuenta = '';
       $sStyleReadInp_tipocuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipocuenta']) && $this->nmgp_cmp_hidden['tipocuenta'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipocuenta" value="<?php echo $this->form_encode_input($this->tipocuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipocuenta_line" id="hidden_field_data_tipocuenta" style="<?php echo $sStyleHidden_tipocuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipocuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipocuenta_label" style=""><span id="id_label_tipocuenta"><?php echo $this->nm_new_label['tipocuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipocuenta"]) &&  $this->nmgp_cmp_readonly["tipocuenta"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

   $nm_comando = "SELECT DISTINCT tipo_cuenta, (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento  ORDER BY tipo_cuenta";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'][] = $rs->fields[0];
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
   $tipocuenta_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipocuenta_1))
          {
              foreach ($this->tipocuenta_1 as $tmp_tipocuenta)
              {
                  if (trim($tmp_tipocuenta) === trim($cadaselect[1])) { $tipocuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipocuenta) === trim($cadaselect[1])) { $tipocuenta_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipocuenta" value="<?php echo $this->form_encode_input($tipocuenta) . "\">" . $tipocuenta_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipocuenta();
   $x = 0 ; 
   $tipocuenta_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipocuenta_1))
          {
              foreach ($this->tipocuenta_1 as $tmp_tipocuenta)
              {
                  if (trim($tmp_tipocuenta) === trim($cadaselect[1])) { $tipocuenta_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipocuenta) === trim($cadaselect[1])) { $tipocuenta_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipocuenta_look))
          {
              $tipocuenta_look = $this->tipocuenta;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipocuenta\" class=\"css_tipocuenta_line\" style=\"" .  $sStyleReadLab_tipocuenta . "\">" . $this->form_format_readonly("tipocuenta", $this->form_encode_input($tipocuenta_look)) . "</span><span id=\"id_read_off_tipocuenta\" class=\"css_read_off_tipocuenta" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipocuenta . "\">";
   echo " <span id=\"idAjaxSelect_tipocuenta\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipocuenta_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipocuenta\" name=\"tipocuenta\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tipocuenta'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipocuenta) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipocuenta)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipocuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipocuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['impuestos']))
   {
       $this->nm_new_label['impuestos'] = "Impuestos";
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
          $this->impuestos= "";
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

    <TD class="scFormDataOdd css_impuestos_line" id="hidden_field_data_impuestos" style="<?php echo $sStyleHidden_impuestos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_impuestos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_impuestos_label" style=""><span id="id_label_impuestos"><?php echo $this->nm_new_label['impuestos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["impuestos"]) &&  $this->nmgp_cmp_readonly["impuestos"] == "on") { 

$impuestos_look = "";
 if ($this->impuestos == "4") { $impuestos_look .= "RET. FUENTE" ;} 
 if ($this->impuestos == "5") { $impuestos_look .= "RET. ICA" ;} 
 if ($this->impuestos == "3") { $impuestos_look .= "RET. IVA" ;} 
 if ($this->impuestos == "6") { $impuestos_look .= "RET.GARANTIA" ;} 
 if ($this->impuestos == "7") { $impuestos_look .= "INC y SOBRETASA" ;} 
 if (empty($impuestos_look)) { $impuestos_look = $this->impuestos; }
?>
<input type="hidden" name="impuestos" value="<?php echo $this->form_encode_input($impuestos) . "\">" . $impuestos_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_look = "";
 if ($this->impuestos == "4") { $impuestos_look .= "RET. FUENTE" ;} 
 if ($this->impuestos == "5") { $impuestos_look .= "RET. ICA" ;} 
 if ($this->impuestos == "3") { $impuestos_look .= "RET. IVA" ;} 
 if ($this->impuestos == "6") { $impuestos_look .= "RET.GARANTIA" ;} 
 if ($this->impuestos == "7") { $impuestos_look .= "INC y SOBRETASA" ;} 
 if (empty($impuestos_look)) { $impuestos_look = $this->impuestos; }
?>
<span id="id_read_on_impuestos" class="css_impuestos_line" style="<?php echo $sStyleReadLab_impuestos; ?>"><?php echo $this->form_format_readonly("impuestos", $this->form_encode_input($impuestos_look)); ?></span><span id="id_read_off_impuestos" class="css_read_off_impuestos css_impuestos_line" style="<?php echo $sStyleReadInp_impuestos; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos\" style=\"display: inline-block\" class=\"css_impuestos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="4"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_impuestos'][] = '4'; ?>
<?php  if (in_array("4", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. FUENTE</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="5"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_impuestos'][] = '5'; ?>
<?php  if (in_array("5", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. ICA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="3"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_impuestos'][] = '3'; ?>
<?php  if (in_array("3", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. IVA</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="6"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_impuestos'][] = '6'; ?>
<?php  if (in_array("6", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET.GARANTIA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="7"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_impuestos'][] = '7'; ?>
<?php  if (in_array("7", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">INC y SOBRETASA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['actividad_eco']))
    {
        $this->nm_new_label['actividad_eco'] = "Actividad Eco. Principal";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actividad_eco = $this->actividad_eco;
   $sStyleHidden_actividad_eco = '';
   if (isset($this->nmgp_cmp_hidden['actividad_eco']) && $this->nmgp_cmp_hidden['actividad_eco'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actividad_eco']);
       $sStyleHidden_actividad_eco = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actividad_eco = 'display: none;';
   $sStyleReadInp_actividad_eco = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actividad_eco']) && $this->nmgp_cmp_readonly['actividad_eco'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actividad_eco']);
       $sStyleReadLab_actividad_eco = '';
       $sStyleReadInp_actividad_eco = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actividad_eco']) && $this->nmgp_cmp_hidden['actividad_eco'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="actividad_eco" value="<?php echo $this->form_encode_input($actividad_eco) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_actividad_eco_line" id="hidden_field_data_actividad_eco" style="<?php echo $sStyleHidden_actividad_eco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actividad_eco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actividad_eco_label" style=""><span id="id_label_actividad_eco"><?php echo $this->nm_new_label['actividad_eco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actividad_eco"]) &&  $this->nmgp_cmp_readonly["actividad_eco"] == "on") { 

 ?>
<input type="hidden" name="actividad_eco" value="<?php echo $this->form_encode_input($actividad_eco) . "\">" . $actividad_eco . ""; ?>
<?php } else { ?>

<?php
$aRecData['actividad_eco'] = $this->actividad_eco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("actividad_eco");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' - ',descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_eco), 1, -1) . " ORDER BY codigo_ciiu";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->actividad_eco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_eco])) ? $aLookup[0][$unformatted_value_actividad_eco] : $this->actividad_eco;
$actividad_eco_look = (isset($aLookup[0][$unformatted_value_actividad_eco])) ? $aLookup[0][$unformatted_value_actividad_eco] : $this->actividad_eco;
?>
<span id="id_read_on_actividad_eco" class="sc-ui-readonly-actividad_eco css_actividad_eco_line" style="<?php echo $sStyleReadLab_actividad_eco; ?>"><?php echo $this->form_format_readonly("actividad_eco", str_replace("<", "&lt;", $actividad_eco_look)); ?></span><span id="id_read_off_actividad_eco" class="css_read_off_actividad_eco<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_actividad_eco; ?>">
 <input class="sc-js-input scFormObjectOdd css_actividad_eco_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_actividad_eco" type=text name="actividad_eco" value="<?php echo $this->form_encode_input($actividad_eco) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['actividad_eco']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['actividad_eco']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['actividad_eco']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['actividad_eco'] = $this->actividad_eco;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("actividad_eco");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT idactividad, concat(codigo_ciiu,' - ',descripcion_ciiu) FROM actividad_economica WHERE idactividad = " . substr($this->Db->qstr($this->actividad_eco), 1, -1) . " ORDER BY codigo_ciiu";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->actividad_eco)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_actividad_eco'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_actividad_eco])) ? $aLookup[0][$unformatted_value_actividad_eco] : '';
$actividad_eco_look = (isset($aLookup[0][$unformatted_value_actividad_eco])) ? $aLookup[0][$unformatted_value_actividad_eco] : '';
?>
<select id="id_ac_actividad_eco" class="scFormObjectOdd sc-ui-autocomp-actividad_eco css_actividad_eco_obj sc-js-input"><?php if ('' != $unformatted_value_actividad_eco) { ?><option value="<?php echo $unformatted_value_actividad_eco ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actividad_eco_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actividad_eco_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_tipocuenta_dumb = ('' == $sStyleHidden_tipocuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tipocuenta_dumb" style="<?php echo $sStyleHidden_tipocuenta_dumb; ?>"></TD>
<?php $sStyleHidden_impuestos_dumb = ('' == $sStyleHidden_impuestos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_impuestos_dumb" style="<?php echo $sStyleHidden_impuestos_dumb; ?>"></TD>
<?php $sStyleHidden_actividad_eco_dumb = ('' == $sStyleHidden_actividad_eco) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_actividad_eco_dumb" style="<?php echo $sStyleHidden_actividad_eco_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['regimen']))
   {
       $this->nm_new_label['regimen'] = "Régimen Tributario";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $regimen = $this->regimen;
   $sStyleHidden_regimen = '';
   if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['regimen']);
       $sStyleHidden_regimen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_regimen = 'display: none;';
   $sStyleReadInp_regimen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['regimen']) && $this->nmgp_cmp_readonly['regimen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['regimen']);
       $sStyleReadLab_regimen = '';
       $sStyleReadInp_regimen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['regimen']) && $this->nmgp_cmp_hidden['regimen'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="regimen" value="<?php echo $this->form_encode_input($this->regimen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_regimen_line" id="hidden_field_data_regimen" style="<?php echo $sStyleHidden_regimen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_regimen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_regimen_label" style=""><span id="id_label_regimen"><?php echo $this->nm_new_label['regimen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["regimen"]) &&  $this->nmgp_cmp_readonly["regimen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM regimen  ORDER BY descripcion";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'][] = $rs->fields[0];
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
   $regimen_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="regimen" value="<?php echo $this->form_encode_input($regimen) . "\">" . $regimen_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_regimen();
   $x = 0 ; 
   $regimen_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->regimen_1))
          {
              foreach ($this->regimen_1 as $tmp_regimen)
              {
                  if (trim($tmp_regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->regimen) === trim($cadaselect[1])) { $regimen_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($regimen_look))
          {
              $regimen_look = $this->regimen;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_regimen\" class=\"css_regimen_line\" style=\"" .  $sStyleReadLab_regimen . "\">" . $this->form_format_readonly("regimen", $this->form_encode_input($regimen_look)) . "</span><span id=\"id_read_off_regimen\" class=\"css_read_off_regimen" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_regimen . "\">";
   echo " <span id=\"idAjaxSelect_regimen\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_regimen_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_regimen\" name=\"regimen\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_regimen'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->regimen) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->regimen)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_regimen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_regimen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['dscto_pago']))
    {
        $this->nm_new_label['dscto_pago'] = "Dscto. general (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $dscto_pago = $this->dscto_pago;
   $sStyleHidden_dscto_pago = '';
   if (isset($this->nmgp_cmp_hidden['dscto_pago']) && $this->nmgp_cmp_hidden['dscto_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['dscto_pago']);
       $sStyleHidden_dscto_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_dscto_pago = 'display: none;';
   $sStyleReadInp_dscto_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['dscto_pago']) && $this->nmgp_cmp_readonly['dscto_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['dscto_pago']);
       $sStyleReadLab_dscto_pago = '';
       $sStyleReadInp_dscto_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['dscto_pago']) && $this->nmgp_cmp_hidden['dscto_pago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="dscto_pago" value="<?php echo $this->form_encode_input($dscto_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_dscto_pago_line" id="hidden_field_data_dscto_pago" style="<?php echo $sStyleHidden_dscto_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dscto_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dscto_pago_label" style=""><span id="id_label_dscto_pago"><?php echo $this->nm_new_label['dscto_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dscto_pago"]) &&  $this->nmgp_cmp_readonly["dscto_pago"] == "on") { 

 ?>
<input type="hidden" name="dscto_pago" value="<?php echo $this->form_encode_input($dscto_pago) . "\">" . $dscto_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_dscto_pago" class="sc-ui-readonly-dscto_pago css_dscto_pago_line" style="<?php echo $sStyleReadLab_dscto_pago; ?>"><?php echo $this->form_format_readonly("dscto_pago", $this->form_encode_input($this->dscto_pago)); ?></span><span id="id_read_off_dscto_pago" class="css_read_off_dscto_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dscto_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_dscto_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dscto_pago" type=text name="dscto_pago" value="<?php echo $this->form_encode_input($dscto_pago) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_pago']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dscto_pago']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dscto_pago']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dscto_pago']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dscto_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dscto_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['new_dsctopp']))
   {
       $this->nm_new_label['new_dsctopp'] = "Dscto. pronto pago (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $new_dsctopp = $this->new_dsctopp;
   $sStyleHidden_new_dsctopp = '';
   if (isset($this->nmgp_cmp_hidden['new_dsctopp']) && $this->nmgp_cmp_hidden['new_dsctopp'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['new_dsctopp']);
       $sStyleHidden_new_dsctopp = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_new_dsctopp = 'display: none;';
   $sStyleReadInp_new_dsctopp = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['new_dsctopp']) && $this->nmgp_cmp_readonly['new_dsctopp'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['new_dsctopp']);
       $sStyleReadLab_new_dsctopp = '';
       $sStyleReadInp_new_dsctopp = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['new_dsctopp']) && $this->nmgp_cmp_hidden['new_dsctopp'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="new_dsctopp" value="<?php echo $this->form_encode_input($this->new_dsctopp) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->new_dsctopp_1 = explode(",", trim($this->new_dsctopp)) ; ?>
    <TD class="scFormDataOdd css_new_dsctopp_line" id="hidden_field_data_new_dsctopp" style="<?php echo $sStyleHidden_new_dsctopp; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_new_dsctopp_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_new_dsctopp_label" style=""><span id="id_label_new_dsctopp"><?php echo $this->nm_new_label['new_dsctopp']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["new_dsctopp"]) &&  $this->nmgp_cmp_readonly["new_dsctopp"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, concat('Antes de ',num_dias,' días ',(truncate(porcentaje,2)),'%')  FROM descuentos_pp  ORDER BY num_dias, porcentaje";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_new_dsctopp'][] = $rs->fields[0];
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
   $new_dsctopp_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->new_dsctopp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $new_dsctopp_look .= $cadaselect[0] . "&nbsp;";
                  break;
              }
          }
          $x++; 
   }

?>
<input type="hidden" name="new_dsctopp" value="<?php echo $this->form_encode_input($new_dsctopp) . "\">" . $new_dsctopp_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_new_dsctopp();
   $x = 0 ; 
   $new_dsctopp_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->new_dsctopp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  $new_dsctopp_look .= $cadaselect[0] . "<br>";
                  break;
              }
          }
          $x++; 
   }
          if (empty($new_dsctopp_look))
          {
              $new_dsctopp_look = $this->new_dsctopp;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_new_dsctopp\" class=\"css_new_dsctopp_line\" style=\"" .  $sStyleReadLab_new_dsctopp . "\">" . $this->form_format_readonly("new_dsctopp", $this->form_encode_input($new_dsctopp_look)) . "</span><span id=\"id_read_off_new_dsctopp\" class=\"css_read_off_new_dsctopp" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_new_dsctopp . "\">";
   echo " <span id=\"idAjaxSelect_new_dsctopp\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_new_dsctopp_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_new_dsctopp\" name=\"new_dsctopp[]\" size=\"1\" alt=\"{type: 'select', enterTab: true}\" multiple>" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->new_dsctopp_1 as $Dados)
          {
              if ($Dados === $cadaselect[1])
              {
                  echo " selected" ; 
                  break;
              }
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->new_dsctopp)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_new_dsctopp_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_new_dsctopp_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_regimen_dumb = ('' == $sStyleHidden_regimen) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_regimen_dumb" style="<?php echo $sStyleHidden_regimen_dumb; ?>"></TD>
<?php $sStyleHidden_dscto_pago_dumb = ('' == $sStyleHidden_dscto_pago) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_dscto_pago_dumb" style="<?php echo $sStyleHidden_dscto_pago_dumb; ?>"></TD>
<?php $sStyleHidden_new_dsctopp_dumb = ('' == $sStyleHidden_new_dsctopp) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_new_dsctopp_dumb" style="<?php echo $sStyleHidden_new_dsctopp_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cupo']))
    {
        $this->nm_new_label['cupo'] = "Cupo Crédito";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cupo = $this->cupo;
   $sStyleHidden_cupo = '';
   if (isset($this->nmgp_cmp_hidden['cupo']) && $this->nmgp_cmp_hidden['cupo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cupo']);
       $sStyleHidden_cupo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cupo = 'display: none;';
   $sStyleReadInp_cupo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cupo']) && $this->nmgp_cmp_readonly['cupo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cupo']);
       $sStyleReadLab_cupo = '';
       $sStyleReadInp_cupo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cupo']) && $this->nmgp_cmp_hidden['cupo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cupo" value="<?php echo $this->form_encode_input($cupo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cupo_line" id="hidden_field_data_cupo" style="<?php echo $sStyleHidden_cupo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cupo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cupo_label" style=""><span id="id_label_cupo"><?php echo $this->nm_new_label['cupo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cupo"]) &&  $this->nmgp_cmp_readonly["cupo"] == "on") { 

 ?>
<input type="hidden" name="cupo" value="<?php echo $this->form_encode_input($cupo) . "\">" . $cupo . ""; ?>
<?php } else { ?>
<span id="id_read_on_cupo" class="sc-ui-readonly-cupo css_cupo_line" style="<?php echo $sStyleReadLab_cupo; ?>"><?php echo $this->form_format_readonly("cupo", $this->form_encode_input($this->cupo)); ?></span><span id="id_read_off_cupo" class="css_read_off_cupo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cupo; ?>">
 <input class="sc-js-input scFormObjectOdd css_cupo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cupo" type=text name="cupo" value="<?php echo $this->form_encode_input($cupo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['cupo']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['cupo']['format_pos'] || 3 == $this->field_config['cupo']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cupo']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cupo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cupo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cupo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['plazo']))
    {
        $this->nm_new_label['plazo'] = "Plazo de Crédito (Max. 100 días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $plazo = $this->plazo;
   $sStyleHidden_plazo = '';
   if (isset($this->nmgp_cmp_hidden['plazo']) && $this->nmgp_cmp_hidden['plazo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['plazo']);
       $sStyleHidden_plazo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_plazo = 'display: none;';
   $sStyleReadInp_plazo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['plazo']) && $this->nmgp_cmp_readonly['plazo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['plazo']);
       $sStyleReadLab_plazo = '';
       $sStyleReadInp_plazo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['plazo']) && $this->nmgp_cmp_hidden['plazo'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="plazo" value="<?php echo $this->form_encode_input($plazo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_plazo_line" id="hidden_field_data_plazo" style="<?php echo $sStyleHidden_plazo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_plazo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_plazo_label" style=""><span id="id_label_plazo"><?php echo $this->nm_new_label['plazo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["plazo"]) &&  $this->nmgp_cmp_readonly["plazo"] == "on") { 

 ?>
<input type="hidden" name="plazo" value="<?php echo $this->form_encode_input($plazo) . "\">" . $plazo . ""; ?>
<?php } else { ?>
<span id="id_read_on_plazo" class="sc-ui-readonly-plazo css_plazo_line" style="<?php echo $sStyleReadLab_plazo; ?>"><?php echo $this->form_format_readonly("plazo", $this->form_encode_input($this->plazo)); ?></span><span id="id_read_off_plazo" class="css_read_off_plazo<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_plazo; ?>">
 <input class="sc-js-input scFormObjectOdd css_plazo_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_plazo" type=text name="plazo" value="<?php echo $this->form_encode_input($plazo) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['plazo']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['plazo']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['plazo']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_plazo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_plazo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['id_mandante']))
    {
        $this->nm_new_label['id_mandante'] = "Mandante";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $id_mandante = $this->id_mandante;
   $sStyleHidden_id_mandante = '';
   if (isset($this->nmgp_cmp_hidden['id_mandante']) && $this->nmgp_cmp_hidden['id_mandante'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['id_mandante']);
       $sStyleHidden_id_mandante = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_id_mandante = 'display: none;';
   $sStyleReadInp_id_mandante = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['id_mandante']) && $this->nmgp_cmp_readonly['id_mandante'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['id_mandante']);
       $sStyleReadLab_id_mandante = '';
       $sStyleReadInp_id_mandante = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['id_mandante']) && $this->nmgp_cmp_hidden['id_mandante'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="id_mandante" value="<?php echo $this->form_encode_input($id_mandante) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_id_mandante_line" id="hidden_field_data_id_mandante" style="<?php echo $sStyleHidden_id_mandante; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_id_mandante_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_id_mandante_label" style=""><span id="id_label_id_mandante"><?php echo $this->nm_new_label['id_mandante']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["id_mandante"]) &&  $this->nmgp_cmp_readonly["id_mandante"] == "on") { 

 ?>
<input type="hidden" name="id_mandante" value="<?php echo $this->form_encode_input($id_mandante) . "\">" . $id_mandante . ""; ?>
<?php } else { ?>

<?php
$aRecData['id_mandante'] = $this->id_mandante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_mandante");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_mandante), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->id_mandante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_mandante])) ? $aLookup[0][$unformatted_value_id_mandante] : $this->id_mandante;
$id_mandante_look = (isset($aLookup[0][$unformatted_value_id_mandante])) ? $aLookup[0][$unformatted_value_id_mandante] : $this->id_mandante;
?>
<span id="id_read_on_id_mandante" class="sc-ui-readonly-id_mandante css_id_mandante_line" style="<?php echo $sStyleReadLab_id_mandante; ?>"><?php echo $this->form_format_readonly("id_mandante", str_replace("<", "&lt;", $id_mandante_look)); ?></span><span id="id_read_off_id_mandante" class="css_read_off_id_mandante<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_id_mandante; ?>">
 <input class="sc-js-input scFormObjectOdd css_id_mandante_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_id_mandante" type=text name="id_mandante" value="<?php echo $this->form_encode_input($id_mandante) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['id_mandante']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['id_mandante']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['id_mandante']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['id_mandante'] = $this->id_mandante;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("id_mandante");

   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id_cliente, razon_social FROM clientes WHERE id_cliente = " . substr($this->Db->qstr($this->id_mandante), 1, -1) . " ORDER BY razon_social";
   if ($this->NM_case_insensitive)
   {
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres) && strpos($nm_comando, " LIKE ") !== false) {
           $nm_comando = str_replace(array(" LIKE ","#upperI#","#upperF#"), array(" ilike ","",""), $nm_comando);
       }
       if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access)) {
           $nm_comando = str_replace("#upperI#", "UCase(", $nm_comando);
       }
       $nm_comando = str_replace("#upperI#", "Upper(", $nm_comando);
       $nm_comando = str_replace("#upperF#", ")", $nm_comando);
   }
   else
   {
       $nm_comando = str_replace("#upperI#", "", $nm_comando);
       $nm_comando = str_replace("#upperF#", "", $nm_comando);
   }

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   if ('' != $this->id_mandante)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_id_mandante'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_id_mandante])) ? $aLookup[0][$unformatted_value_id_mandante] : '';
$id_mandante_look = (isset($aLookup[0][$unformatted_value_id_mandante])) ? $aLookup[0][$unformatted_value_id_mandante] : '';
?>
<input type="text" id="id_ac_id_mandante" name="id_mandante_autocomp" class="scFormObjectOdd sc-ui-autocomp-id_mandante sc-js-input css_id_mandante_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="30" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_id_mandante_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_id_mandante_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_cupo_dumb = ('' == $sStyleHidden_cupo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cupo_dumb" style="<?php echo $sStyleHidden_cupo_dumb; ?>"></TD>
<?php $sStyleHidden_plazo_dumb = ('' == $sStyleHidden_plazo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_plazo_dumb" style="<?php echo $sStyleHidden_plazo_dumb; ?>"></TD>
<?php $sStyleHidden_id_mandante_dumb = ('' == $sStyleHidden_id_mandante) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_id_mandante_dumb" style="<?php echo $sStyleHidden_id_mandante_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['lista_precios']))
   {
       $this->nm_new_label['lista_precios'] = "Lista Precios";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $lista_precios = $this->lista_precios;
   $sStyleHidden_lista_precios = '';
   if (isset($this->nmgp_cmp_hidden['lista_precios']) && $this->nmgp_cmp_hidden['lista_precios'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['lista_precios']);
       $sStyleHidden_lista_precios = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_lista_precios = 'display: none;';
   $sStyleReadInp_lista_precios = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['lista_precios']) && $this->nmgp_cmp_readonly['lista_precios'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['lista_precios']);
       $sStyleReadLab_lista_precios = '';
       $sStyleReadInp_lista_precios = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['lista_precios']) && $this->nmgp_cmp_hidden['lista_precios'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="lista_precios" value="<?php echo $this->form_encode_input($this->lista_precios) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_lista_precios_line" id="hidden_field_data_lista_precios" style="<?php echo $sStyleHidden_lista_precios; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_lista_precios_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_lista_precios_label" style=""><span id="id_label_lista_precios"><?php echo $this->nm_new_label['lista_precios']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["lista_precios"]) &&  $this->nmgp_cmp_readonly["lista_precios"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM lista_precio_cli  ORDER BY descripcion";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'][] = $rs->fields[0];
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
   $lista_precios_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_precios_1))
          {
              foreach ($this->lista_precios_1 as $tmp_lista_precios)
              {
                  if (trim($tmp_lista_precios) === trim($cadaselect[1])) { $lista_precios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_precios) === trim($cadaselect[1])) { $lista_precios_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="lista_precios" value="<?php echo $this->form_encode_input($lista_precios) . "\">" . $lista_precios_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_lista_precios();
   $x = 0 ; 
   $lista_precios_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->lista_precios_1))
          {
              foreach ($this->lista_precios_1 as $tmp_lista_precios)
              {
                  if (trim($tmp_lista_precios) === trim($cadaselect[1])) { $lista_precios_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->lista_precios) === trim($cadaselect[1])) { $lista_precios_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($lista_precios_look))
          {
              $lista_precios_look = $this->lista_precios;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_lista_precios\" class=\"css_lista_precios_line\" style=\"" .  $sStyleReadLab_lista_precios . "\">" . $this->form_format_readonly("lista_precios", $this->form_encode_input($lista_precios_look)) . "</span><span id=\"id_read_off_lista_precios\" class=\"css_read_off_lista_precios" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_lista_precios . "\">";
   echo " <span id=\"idAjaxSelect_lista_precios\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_lista_precios_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_lista_precios\" name=\"lista_precios\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_lista_precios'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->lista_precios) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->lista_precios)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_lista_precios_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_lista_precios_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['exento_iva']))
    {
        $this->nm_new_label['exento_iva'] = "Exento IVA";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $exento_iva = $this->exento_iva;
   $sStyleHidden_exento_iva = '';
   if (isset($this->nmgp_cmp_hidden['exento_iva']) && $this->nmgp_cmp_hidden['exento_iva'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['exento_iva']);
       $sStyleHidden_exento_iva = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_exento_iva = 'display: none;';
   $sStyleReadInp_exento_iva = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['exento_iva']) && $this->nmgp_cmp_readonly['exento_iva'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['exento_iva']);
       $sStyleReadLab_exento_iva = '';
       $sStyleReadInp_exento_iva = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['exento_iva']) && $this->nmgp_cmp_hidden['exento_iva'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="exento_iva" value="<?php echo $this->form_encode_input($exento_iva) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_exento_iva_line" id="hidden_field_data_exento_iva" style="<?php echo $sStyleHidden_exento_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exento_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exento_iva_label" style=""><span id="id_label_exento_iva"><?php echo $this->nm_new_label['exento_iva']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["exento_iva"]) &&  $this->nmgp_cmp_readonly["exento_iva"] == "on") { 

 if ("1" == $this->exento_iva) { $exento_iva_look = "SI";} 
 if ("2" == $this->exento_iva) { $exento_iva_look = "NO";} 
?>
<input type="hidden" name="exento_iva" value="<?php echo $this->form_encode_input($exento_iva) . "\">" . $exento_iva_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->exento_iva) { $exento_iva_look = "SI";} 
 if ("2" == $this->exento_iva) { $exento_iva_look = "NO";} 
?>
<span id="id_read_on_exento_iva"  class="css_exento_iva_line" style="<?php echo $sStyleReadLab_exento_iva; ?>"><?php echo $this->form_format_readonly("exento_iva", $this->form_encode_input($exento_iva_look)); ?></span><span id="id_read_off_exento_iva" class="css_read_off_exento_iva css_exento_iva_line" style="<?php echo $sStyleReadInp_exento_iva; ?>"><div id="idAjaxRadio_exento_iva" style="display: inline-block"  class="css_exento_iva_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_exento_iva_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-exento_iva" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-exento_iva sc-ui-radio-exento_iva sc-js-input" type=radio name="exento_iva" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_exento_iva'][] = '1'; ?>
<?php  if ("1" == $this->exento_iva)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_exento_iva_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-exento_iva" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-exento_iva sc-ui-radio-exento_iva sc-js-input" type=radio name="exento_iva" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_exento_iva'][] = '2'; ?>
<?php  if ("2" == $this->exento_iva)  { echo " checked" ;} ?><?php  if (empty($this->exento_iva)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exento_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exento_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['sinanimodelucro']))
    {
        $this->nm_new_label['sinanimodelucro'] = "Entidad sin animo de lucro ";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $sinanimodelucro = $this->sinanimodelucro;
   $sStyleHidden_sinanimodelucro = '';
   if (isset($this->nmgp_cmp_hidden['sinanimodelucro']) && $this->nmgp_cmp_hidden['sinanimodelucro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['sinanimodelucro']);
       $sStyleHidden_sinanimodelucro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_sinanimodelucro = 'display: none;';
   $sStyleReadInp_sinanimodelucro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['sinanimodelucro']) && $this->nmgp_cmp_readonly['sinanimodelucro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['sinanimodelucro']);
       $sStyleReadLab_sinanimodelucro = '';
       $sStyleReadInp_sinanimodelucro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['sinanimodelucro']) && $this->nmgp_cmp_hidden['sinanimodelucro'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="sinanimodelucro" value="<?php echo $this->form_encode_input($sinanimodelucro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_sinanimodelucro_line" id="hidden_field_data_sinanimodelucro" style="<?php echo $sStyleHidden_sinanimodelucro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_sinanimodelucro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_sinanimodelucro_label" style=""><span id="id_label_sinanimodelucro"><?php echo $this->nm_new_label['sinanimodelucro']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["sinanimodelucro"]) &&  $this->nmgp_cmp_readonly["sinanimodelucro"] == "on") { 

 if ("1" == $this->sinanimodelucro) { $sinanimodelucro_look = "SI";} 
 if ("2" == $this->sinanimodelucro) { $sinanimodelucro_look = "NO";} 
?>
<input type="hidden" name="sinanimodelucro" value="<?php echo $this->form_encode_input($sinanimodelucro) . "\">" . $sinanimodelucro_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->sinanimodelucro) { $sinanimodelucro_look = "SI";} 
 if ("2" == $this->sinanimodelucro) { $sinanimodelucro_look = "NO";} 
?>
<span id="id_read_on_sinanimodelucro"  class="css_sinanimodelucro_line" style="<?php echo $sStyleReadLab_sinanimodelucro; ?>"><?php echo $this->form_format_readonly("sinanimodelucro", $this->form_encode_input($sinanimodelucro_look)); ?></span><span id="id_read_off_sinanimodelucro" class="css_read_off_sinanimodelucro css_sinanimodelucro_line" style="<?php echo $sStyleReadInp_sinanimodelucro; ?>"><div id="idAjaxRadio_sinanimodelucro" style="display: inline-block"  class="css_sinanimodelucro_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_sinanimodelucro_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-sinanimodelucro" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-sinanimodelucro sc-ui-radio-sinanimodelucro sc-js-input" type=radio name="sinanimodelucro" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_sinanimodelucro'][] = '1'; ?>
<?php  if ("1" == $this->sinanimodelucro)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_sinanimodelucro_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-sinanimodelucro" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-sinanimodelucro sc-ui-radio-sinanimodelucro sc-js-input" type=radio name="sinanimodelucro" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_sinanimodelucro'][] = '2'; ?>
<?php  if ("2" == $this->sinanimodelucro)  { echo " checked" ;} ?><?php  if (empty($this->sinanimodelucro)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_sinanimodelucro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_sinanimodelucro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_lista_precios_dumb = ('' == $sStyleHidden_lista_precios) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_lista_precios_dumb" style="<?php echo $sStyleHidden_lista_precios_dumb; ?>"></TD>
<?php $sStyleHidden_exento_iva_dumb = ('' == $sStyleHidden_exento_iva) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_exento_iva_dumb" style="<?php echo $sStyleHidden_exento_iva_dumb; ?>"></TD>
<?php $sStyleHidden_sinanimodelucro_dumb = ('' == $sStyleHidden_sinanimodelucro) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_sinanimodelucro_dumb" style="<?php echo $sStyleHidden_sinanimodelucro_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['aplica_aiu']))
    {
        $this->nm_new_label['aplica_aiu'] = "Aplica A.I.U";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aplica_aiu = $this->aplica_aiu;
   $sStyleHidden_aplica_aiu = '';
   if (isset($this->nmgp_cmp_hidden['aplica_aiu']) && $this->nmgp_cmp_hidden['aplica_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aplica_aiu']);
       $sStyleHidden_aplica_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aplica_aiu = 'display: none;';
   $sStyleReadInp_aplica_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aplica_aiu']) && $this->nmgp_cmp_readonly['aplica_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aplica_aiu']);
       $sStyleReadLab_aplica_aiu = '';
       $sStyleReadInp_aplica_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aplica_aiu']) && $this->nmgp_cmp_hidden['aplica_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="aplica_aiu" value="<?php echo $this->form_encode_input($aplica_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_aplica_aiu_line" id="hidden_field_data_aplica_aiu" style="<?php echo $sStyleHidden_aplica_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aplica_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aplica_aiu_label" style=""><span id="id_label_aplica_aiu"><?php echo $this->nm_new_label['aplica_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aplica_aiu"]) &&  $this->nmgp_cmp_readonly["aplica_aiu"] == "on") { 

 if ("1" == $this->aplica_aiu) { $aplica_aiu_look = "SI";} 
 if ("0" == $this->aplica_aiu) { $aplica_aiu_look = "NO";} 
?>
<input type="hidden" name="aplica_aiu" value="<?php echo $this->form_encode_input($aplica_aiu) . "\">" . $aplica_aiu_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->aplica_aiu) { $aplica_aiu_look = "SI";} 
 if ("0" == $this->aplica_aiu) { $aplica_aiu_look = "NO";} 
?>
<span id="id_read_on_aplica_aiu"  class="css_aplica_aiu_line" style="<?php echo $sStyleReadLab_aplica_aiu; ?>"><?php echo $this->form_format_readonly("aplica_aiu", $this->form_encode_input($aplica_aiu_look)); ?></span><span id="id_read_off_aplica_aiu" class="css_read_off_aplica_aiu css_aplica_aiu_line" style="<?php echo $sStyleReadInp_aplica_aiu; ?>"><div id="idAjaxRadio_aplica_aiu" style="display: inline-block"  class="css_aplica_aiu_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aplica_aiu_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aplica_aiu" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aplica_aiu sc-ui-radio-aplica_aiu sc-js-input" type=radio name="aplica_aiu" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_aplica_aiu'][] = '1'; ?>
<?php  if ("1" == $this->aplica_aiu)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_aplica_aiu_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-aplica_aiu" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-aplica_aiu sc-ui-radio-aplica_aiu sc-js-input" type=radio name="aplica_aiu" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_aplica_aiu'][] = '0'; ?>
<?php  if ("0" == $this->aplica_aiu)  { echo " checked" ;} ?><?php  if (empty($this->aplica_aiu)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aplica_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aplica_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['enviar_saldos']))
    {
        $this->nm_new_label['enviar_saldos'] = "¿Enviar saldos por Email?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enviar_saldos = $this->enviar_saldos;
   $sStyleHidden_enviar_saldos = '';
   if (isset($this->nmgp_cmp_hidden['enviar_saldos']) && $this->nmgp_cmp_hidden['enviar_saldos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enviar_saldos']);
       $sStyleHidden_enviar_saldos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enviar_saldos = 'display: none;';
   $sStyleReadInp_enviar_saldos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enviar_saldos']) && $this->nmgp_cmp_readonly['enviar_saldos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enviar_saldos']);
       $sStyleReadLab_enviar_saldos = '';
       $sStyleReadInp_enviar_saldos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enviar_saldos']) && $this->nmgp_cmp_hidden['enviar_saldos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enviar_saldos" value="<?php echo $this->form_encode_input($enviar_saldos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enviar_saldos_line" id="hidden_field_data_enviar_saldos" style="<?php echo $sStyleHidden_enviar_saldos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enviar_saldos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enviar_saldos_label" style=""><span id="id_label_enviar_saldos"><?php echo $this->nm_new_label['enviar_saldos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enviar_saldos"]) &&  $this->nmgp_cmp_readonly["enviar_saldos"] == "on") { 

 if ("1" == $this->enviar_saldos) { $enviar_saldos_look = "SI";} 
 if ("0" == $this->enviar_saldos) { $enviar_saldos_look = "NO";} 
?>
<input type="hidden" name="enviar_saldos" value="<?php echo $this->form_encode_input($enviar_saldos) . "\">" . $enviar_saldos_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->enviar_saldos) { $enviar_saldos_look = "SI";} 
 if ("0" == $this->enviar_saldos) { $enviar_saldos_look = "NO";} 
?>
<span id="id_read_on_enviar_saldos"  class="css_enviar_saldos_line" style="<?php echo $sStyleReadLab_enviar_saldos; ?>"><?php echo $this->form_format_readonly("enviar_saldos", $this->form_encode_input($enviar_saldos_look)); ?></span><span id="id_read_off_enviar_saldos" class="css_read_off_enviar_saldos css_enviar_saldos_line" style="<?php echo $sStyleReadInp_enviar_saldos; ?>"><div id="idAjaxRadio_enviar_saldos" style="display: inline-block"  class="css_enviar_saldos_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_enviar_saldos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-enviar_saldos" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-enviar_saldos sc-ui-radio-enviar_saldos sc-js-input" type=radio name="enviar_saldos" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_enviar_saldos'][] = '1'; ?>
<?php  if ("1" == $this->enviar_saldos)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_enviar_saldos_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-enviar_saldos" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-enviar_saldos sc-ui-radio-enviar_saldos sc-js-input" type=radio name="enviar_saldos" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_enviar_saldos'][] = '0'; ?>
<?php  if ("0" == $this->enviar_saldos)  { echo " checked" ;} ?><?php  if (empty($this->enviar_saldos)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enviar_saldos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enviar_saldos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['enviar_factura']))
    {
        $this->nm_new_label['enviar_factura'] = "¿Enviar docs electrónicos por correo?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $enviar_factura = $this->enviar_factura;
   $sStyleHidden_enviar_factura = '';
   if (isset($this->nmgp_cmp_hidden['enviar_factura']) && $this->nmgp_cmp_hidden['enviar_factura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['enviar_factura']);
       $sStyleHidden_enviar_factura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_enviar_factura = 'display: none;';
   $sStyleReadInp_enviar_factura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['enviar_factura']) && $this->nmgp_cmp_readonly['enviar_factura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['enviar_factura']);
       $sStyleReadLab_enviar_factura = '';
       $sStyleReadInp_enviar_factura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['enviar_factura']) && $this->nmgp_cmp_hidden['enviar_factura'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="enviar_factura" value="<?php echo $this->form_encode_input($enviar_factura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_enviar_factura_line" id="hidden_field_data_enviar_factura" style="<?php echo $sStyleHidden_enviar_factura; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_enviar_factura_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_enviar_factura_label" style=""><span id="id_label_enviar_factura"><?php echo $this->nm_new_label['enviar_factura']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["enviar_factura"]) &&  $this->nmgp_cmp_readonly["enviar_factura"] == "on") { 

 if ("1" == $this->enviar_factura) { $enviar_factura_look = "SI";} 
 if ("0" == $this->enviar_factura) { $enviar_factura_look = "NO";} 
?>
<input type="hidden" name="enviar_factura" value="<?php echo $this->form_encode_input($enviar_factura) . "\">" . $enviar_factura_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->enviar_factura) { $enviar_factura_look = "SI";} 
 if ("0" == $this->enviar_factura) { $enviar_factura_look = "NO";} 
?>
<span id="id_read_on_enviar_factura"  class="css_enviar_factura_line" style="<?php echo $sStyleReadLab_enviar_factura; ?>"><?php echo $this->form_format_readonly("enviar_factura", $this->form_encode_input($enviar_factura_look)); ?></span><span id="id_read_off_enviar_factura" class="css_read_off_enviar_factura css_enviar_factura_line" style="<?php echo $sStyleReadInp_enviar_factura; ?>"><div id="idAjaxRadio_enviar_factura" style="display: inline-block"  class="css_enviar_factura_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_enviar_factura_line"><?php $tempOptionId = "id-opt-enviar_factura" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-enviar_factura sc-ui-radio-enviar_factura sc-js-input" type=radio name="enviar_factura" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_enviar_factura'][] = '1'; ?>
<?php  if ("1" == $this->enviar_factura)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">SI</label></TD>
  <TD class="scFormDataFontOdd css_enviar_factura_line"><?php $tempOptionId = "id-opt-enviar_factura" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-enviar_factura sc-ui-radio-enviar_factura sc-js-input" type=radio name="enviar_factura" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_enviar_factura'][] = '0'; ?>
<?php  if ("0" == $this->enviar_factura)  { echo " checked" ;} ?>  onClick="" ><label for="<?php echo $tempOptionId ?>">NO</label></TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_enviar_factura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_enviar_factura_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_aplica_aiu_dumb = ('' == $sStyleHidden_aplica_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_aplica_aiu_dumb" style="<?php echo $sStyleHidden_aplica_aiu_dumb; ?>"></TD>
<?php $sStyleHidden_enviar_saldos_dumb = ('' == $sStyleHidden_enviar_saldos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_enviar_saldos_dumb" style="<?php echo $sStyleHidden_enviar_saldos_dumb; ?>"></TD>
<?php $sStyleHidden_enviar_factura_dumb = ('' == $sStyleHidden_enviar_factura) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_enviar_factura_dumb" style="<?php echo $sStyleHidden_enviar_factura_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_5"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_5"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_5" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="3" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>A.I.U<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['admon_aiu']))
    {
        $this->nm_new_label['admon_aiu'] = "Administración (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $admon_aiu = $this->admon_aiu;
   $sStyleHidden_admon_aiu = '';
   if (isset($this->nmgp_cmp_hidden['admon_aiu']) && $this->nmgp_cmp_hidden['admon_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['admon_aiu']);
       $sStyleHidden_admon_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_admon_aiu = 'display: none;';
   $sStyleReadInp_admon_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['admon_aiu']) && $this->nmgp_cmp_readonly['admon_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['admon_aiu']);
       $sStyleReadLab_admon_aiu = '';
       $sStyleReadInp_admon_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['admon_aiu']) && $this->nmgp_cmp_hidden['admon_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="admon_aiu" value="<?php echo $this->form_encode_input($admon_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_admon_aiu_line" id="hidden_field_data_admon_aiu" style="<?php echo $sStyleHidden_admon_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_admon_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_admon_aiu_label" style=""><span id="id_label_admon_aiu"><?php echo $this->nm_new_label['admon_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["admon_aiu"]) &&  $this->nmgp_cmp_readonly["admon_aiu"] == "on") { 

 ?>
<input type="hidden" name="admon_aiu" value="<?php echo $this->form_encode_input($admon_aiu) . "\">" . $admon_aiu . ""; ?>
<?php } else { ?>
<span id="id_read_on_admon_aiu" class="sc-ui-readonly-admon_aiu css_admon_aiu_line" style="<?php echo $sStyleReadLab_admon_aiu; ?>"><?php echo $this->form_format_readonly("admon_aiu", $this->form_encode_input($this->admon_aiu)); ?></span><span id="id_read_off_admon_aiu" class="css_read_off_admon_aiu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_admon_aiu; ?>">
 <input class="sc-js-input scFormObjectOdd css_admon_aiu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_admon_aiu" type=text name="admon_aiu" value="<?php echo $this->form_encode_input($admon_aiu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['admon_aiu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['admon_aiu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['admon_aiu']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['admon_aiu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_admon_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_admon_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['imprev_aiu']))
    {
        $this->nm_new_label['imprev_aiu'] = "Imprevistos (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $imprev_aiu = $this->imprev_aiu;
   $sStyleHidden_imprev_aiu = '';
   if (isset($this->nmgp_cmp_hidden['imprev_aiu']) && $this->nmgp_cmp_hidden['imprev_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['imprev_aiu']);
       $sStyleHidden_imprev_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_imprev_aiu = 'display: none;';
   $sStyleReadInp_imprev_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['imprev_aiu']) && $this->nmgp_cmp_readonly['imprev_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['imprev_aiu']);
       $sStyleReadLab_imprev_aiu = '';
       $sStyleReadInp_imprev_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['imprev_aiu']) && $this->nmgp_cmp_hidden['imprev_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="imprev_aiu" value="<?php echo $this->form_encode_input($imprev_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_imprev_aiu_line" id="hidden_field_data_imprev_aiu" style="<?php echo $sStyleHidden_imprev_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_imprev_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_imprev_aiu_label" style=""><span id="id_label_imprev_aiu"><?php echo $this->nm_new_label['imprev_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["imprev_aiu"]) &&  $this->nmgp_cmp_readonly["imprev_aiu"] == "on") { 

 ?>
<input type="hidden" name="imprev_aiu" value="<?php echo $this->form_encode_input($imprev_aiu) . "\">" . $imprev_aiu . ""; ?>
<?php } else { ?>
<span id="id_read_on_imprev_aiu" class="sc-ui-readonly-imprev_aiu css_imprev_aiu_line" style="<?php echo $sStyleReadLab_imprev_aiu; ?>"><?php echo $this->form_format_readonly("imprev_aiu", $this->form_encode_input($this->imprev_aiu)); ?></span><span id="id_read_off_imprev_aiu" class="css_read_off_imprev_aiu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_imprev_aiu; ?>">
 <input class="sc-js-input scFormObjectOdd css_imprev_aiu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_imprev_aiu" type=text name="imprev_aiu" value="<?php echo $this->form_encode_input($imprev_aiu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['imprev_aiu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['imprev_aiu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['imprev_aiu']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['imprev_aiu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_imprev_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_imprev_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['utilidad_aiu']))
    {
        $this->nm_new_label['utilidad_aiu'] = "Utilidad (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $utilidad_aiu = $this->utilidad_aiu;
   $sStyleHidden_utilidad_aiu = '';
   if (isset($this->nmgp_cmp_hidden['utilidad_aiu']) && $this->nmgp_cmp_hidden['utilidad_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['utilidad_aiu']);
       $sStyleHidden_utilidad_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_utilidad_aiu = 'display: none;';
   $sStyleReadInp_utilidad_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['utilidad_aiu']) && $this->nmgp_cmp_readonly['utilidad_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['utilidad_aiu']);
       $sStyleReadLab_utilidad_aiu = '';
       $sStyleReadInp_utilidad_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['utilidad_aiu']) && $this->nmgp_cmp_hidden['utilidad_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="utilidad_aiu" value="<?php echo $this->form_encode_input($utilidad_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_utilidad_aiu_line" id="hidden_field_data_utilidad_aiu" style="<?php echo $sStyleHidden_utilidad_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_utilidad_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_utilidad_aiu_label" style=""><span id="id_label_utilidad_aiu"><?php echo $this->nm_new_label['utilidad_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["utilidad_aiu"]) &&  $this->nmgp_cmp_readonly["utilidad_aiu"] == "on") { 

 ?>
<input type="hidden" name="utilidad_aiu" value="<?php echo $this->form_encode_input($utilidad_aiu) . "\">" . $utilidad_aiu . ""; ?>
<?php } else { ?>
<span id="id_read_on_utilidad_aiu" class="sc-ui-readonly-utilidad_aiu css_utilidad_aiu_line" style="<?php echo $sStyleReadLab_utilidad_aiu; ?>"><?php echo $this->form_format_readonly("utilidad_aiu", $this->form_encode_input($this->utilidad_aiu)); ?></span><span id="id_read_off_utilidad_aiu" class="css_read_off_utilidad_aiu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_utilidad_aiu; ?>">
 <input class="sc-js-input scFormObjectOdd css_utilidad_aiu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_utilidad_aiu" type=text name="utilidad_aiu" value="<?php echo $this->form_encode_input($utilidad_aiu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=5"; } ?> alt="{datatype: 'decimal', maxLength: 5, precision: 4, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['utilidad_aiu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['utilidad_aiu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['utilidad_aiu']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['utilidad_aiu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_utilidad_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_utilidad_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_admon_aiu_dumb = ('' == $sStyleHidden_admon_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_admon_aiu_dumb" style="<?php echo $sStyleHidden_admon_aiu_dumb; ?>"></TD>
<?php $sStyleHidden_imprev_aiu_dumb = ('' == $sStyleHidden_imprev_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_imprev_aiu_dumb" style="<?php echo $sStyleHidden_imprev_aiu_dumb; ?>"></TD>
<?php $sStyleHidden_utilidad_aiu_dumb = ('' == $sStyleHidden_utilidad_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_utilidad_aiu_dumb" style="<?php echo $sStyleHidden_utilidad_aiu_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['iva_aiu']))
   {
       $this->nm_new_label['iva_aiu'] = "Porcentaje de IVA (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $iva_aiu = $this->iva_aiu;
   $sStyleHidden_iva_aiu = '';
   if (isset($this->nmgp_cmp_hidden['iva_aiu']) && $this->nmgp_cmp_hidden['iva_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['iva_aiu']);
       $sStyleHidden_iva_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_iva_aiu = 'display: none;';
   $sStyleReadInp_iva_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['iva_aiu']) && $this->nmgp_cmp_readonly['iva_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['iva_aiu']);
       $sStyleReadLab_iva_aiu = '';
       $sStyleReadInp_iva_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['iva_aiu']) && $this->nmgp_cmp_hidden['iva_aiu'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="iva_aiu" value="<?php echo $this->form_encode_input($this->iva_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_iva_aiu_line" id="hidden_field_data_iva_aiu" style="<?php echo $sStyleHidden_iva_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_iva_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_iva_aiu_label" style=""><span id="id_label_iva_aiu"><?php echo $this->nm_new_label['iva_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["iva_aiu"]) &&  $this->nmgp_cmp_readonly["iva_aiu"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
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

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'][] = $rs->fields[0];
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
   $iva_aiu_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_aiu_1))
          {
              foreach ($this->iva_aiu_1 as $tmp_iva_aiu)
              {
                  if (trim($tmp_iva_aiu) === trim($cadaselect[1])) { $iva_aiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_aiu) === trim($cadaselect[1])) { $iva_aiu_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="iva_aiu" value="<?php echo $this->form_encode_input($iva_aiu) . "\">" . $iva_aiu_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_iva_aiu();
   $x = 0 ; 
   $iva_aiu_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->iva_aiu_1))
          {
              foreach ($this->iva_aiu_1 as $tmp_iva_aiu)
              {
                  if (trim($tmp_iva_aiu) === trim($cadaselect[1])) { $iva_aiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->iva_aiu) === trim($cadaselect[1])) { $iva_aiu_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($iva_aiu_look))
          {
              $iva_aiu_look = $this->iva_aiu;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_iva_aiu\" class=\"css_iva_aiu_line\" style=\"" .  $sStyleReadLab_iva_aiu . "\">" . $this->form_format_readonly("iva_aiu", $this->form_encode_input($iva_aiu_look)) . "</span><span id=\"id_read_off_iva_aiu\" class=\"css_read_off_iva_aiu" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_iva_aiu . "\">";
   echo " <span id=\"idAjaxSelect_iva_aiu\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_iva_aiu_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_iva_aiu\" name=\"iva_aiu\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_iva_aiu'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->iva_aiu) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->iva_aiu)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_iva_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_iva_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
   if (!isset($this->nm_new_label['reteiva_aiu']))
   {
       $this->nm_new_label['reteiva_aiu'] = "Reteiva AIU (%)";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $reteiva_aiu = $this->reteiva_aiu;
   $sStyleHidden_reteiva_aiu = '';
   if (isset($this->nmgp_cmp_hidden['reteiva_aiu']) && $this->nmgp_cmp_hidden['reteiva_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['reteiva_aiu']);
       $sStyleHidden_reteiva_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_reteiva_aiu = 'display: none;';
   $sStyleReadInp_reteiva_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['reteiva_aiu']) && $this->nmgp_cmp_readonly['reteiva_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['reteiva_aiu']);
       $sStyleReadLab_reteiva_aiu = '';
       $sStyleReadInp_reteiva_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['reteiva_aiu']) && $this->nmgp_cmp_hidden['reteiva_aiu'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="reteiva_aiu" value="<?php echo $this->form_encode_input($this->reteiva_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_reteiva_aiu_line" id="hidden_field_data_reteiva_aiu" style="<?php echo $sStyleHidden_reteiva_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_reteiva_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_reteiva_aiu_label" style=""><span id="id_label_reteiva_aiu"><?php echo $this->nm_new_label['reteiva_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["reteiva_aiu"]) &&  $this->nmgp_cmp_readonly["reteiva_aiu"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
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

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'][] = $rs->fields[0];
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
   $reteiva_aiu_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reteiva_aiu_1))
          {
              foreach ($this->reteiva_aiu_1 as $tmp_reteiva_aiu)
              {
                  if (trim($tmp_reteiva_aiu) === trim($cadaselect[1])) { $reteiva_aiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reteiva_aiu) === trim($cadaselect[1])) { $reteiva_aiu_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="reteiva_aiu" value="<?php echo $this->form_encode_input($reteiva_aiu) . "\">" . $reteiva_aiu_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_reteiva_aiu();
   $x = 0 ; 
   $reteiva_aiu_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->reteiva_aiu_1))
          {
              foreach ($this->reteiva_aiu_1 as $tmp_reteiva_aiu)
              {
                  if (trim($tmp_reteiva_aiu) === trim($cadaselect[1])) { $reteiva_aiu_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->reteiva_aiu) === trim($cadaselect[1])) { $reteiva_aiu_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($reteiva_aiu_look))
          {
              $reteiva_aiu_look = $this->reteiva_aiu;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_reteiva_aiu\" class=\"css_reteiva_aiu_line\" style=\"" .  $sStyleReadLab_reteiva_aiu . "\">" . $this->form_format_readonly("reteiva_aiu", $this->form_encode_input($reteiva_aiu_look)) . "</span><span id=\"id_read_off_reteiva_aiu\" class=\"css_read_off_reteiva_aiu" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_reteiva_aiu . "\">";
   echo " <span id=\"idAjaxSelect_reteiva_aiu\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_reteiva_aiu_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_reteiva_aiu\" name=\"reteiva_aiu\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_reteiva_aiu'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->reteiva_aiu) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->reteiva_aiu)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_reteiva_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_reteiva_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['compra_aiu']))
    {
        $this->nm_new_label['compra_aiu'] = "Compra Materiales ?";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $compra_aiu = $this->compra_aiu;
   $sStyleHidden_compra_aiu = '';
   if (isset($this->nmgp_cmp_hidden['compra_aiu']) && $this->nmgp_cmp_hidden['compra_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['compra_aiu']);
       $sStyleHidden_compra_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_compra_aiu = 'display: none;';
   $sStyleReadInp_compra_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['compra_aiu']) && $this->nmgp_cmp_readonly['compra_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['compra_aiu']);
       $sStyleReadLab_compra_aiu = '';
       $sStyleReadInp_compra_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['compra_aiu']) && $this->nmgp_cmp_hidden['compra_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="compra_aiu" value="<?php echo $this->form_encode_input($compra_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_compra_aiu_line" id="hidden_field_data_compra_aiu" style="<?php echo $sStyleHidden_compra_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_compra_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_compra_aiu_label" style=""><span id="id_label_compra_aiu"><?php echo $this->nm_new_label['compra_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["compra_aiu"]) &&  $this->nmgp_cmp_readonly["compra_aiu"] == "on") { 

 if ("0" == $this->compra_aiu) { $compra_aiu_look = "NO";} 
 if ("1" == $this->compra_aiu) { $compra_aiu_look = "SI";} 
?>
<input type="hidden" name="compra_aiu" value="<?php echo $this->form_encode_input($compra_aiu) . "\">" . $compra_aiu_look . ""; ?>
<?php } else { ?>

<?php

 if ("0" == $this->compra_aiu) { $compra_aiu_look = "NO";} 
 if ("1" == $this->compra_aiu) { $compra_aiu_look = "SI";} 
?>
<span id="id_read_on_compra_aiu"  class="css_compra_aiu_line" style="<?php echo $sStyleReadLab_compra_aiu; ?>"><?php echo $this->form_format_readonly("compra_aiu", $this->form_encode_input($compra_aiu_look)); ?></span><span id="id_read_off_compra_aiu" class="css_read_off_compra_aiu css_compra_aiu_line" style="<?php echo $sStyleReadInp_compra_aiu; ?>"><div id="idAjaxRadio_compra_aiu" style="display: inline-block"  class="css_compra_aiu_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_compra_aiu_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-compra_aiu" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-compra_aiu sc-ui-radio-compra_aiu sc-js-input" type=radio name="compra_aiu" value="0"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_compra_aiu'][] = '0'; ?>
<?php  if ("0" == $this->compra_aiu)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_compra_aiu_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-compra_aiu" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-compra_aiu sc-ui-radio-compra_aiu sc-js-input" type=radio name="compra_aiu" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_compra_aiu'][] = '1'; ?>
<?php  if ("1" == $this->compra_aiu)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_compra_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_compra_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_iva_aiu_dumb = ('' == $sStyleHidden_iva_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_iva_aiu_dumb" style="<?php echo $sStyleHidden_iva_aiu_dumb; ?>"></TD>
<?php $sStyleHidden_reteiva_aiu_dumb = ('' == $sStyleHidden_reteiva_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_reteiva_aiu_dumb" style="<?php echo $sStyleHidden_reteiva_aiu_dumb; ?>"></TD>
<?php $sStyleHidden_compra_aiu_dumb = ('' == $sStyleHidden_compra_aiu) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_compra_aiu_dumb" style="<?php echo $sStyleHidden_compra_aiu_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cod_fidelizar']))
    {
        $this->nm_new_label['cod_fidelizar'] = "Cod Fidelizar";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cod_fidelizar = $this->cod_fidelizar;
   if (!isset($this->nmgp_cmp_hidden['cod_fidelizar']))
   {
       $this->nmgp_cmp_hidden['cod_fidelizar'] = 'off';
   }
   $sStyleHidden_cod_fidelizar = '';
   if (isset($this->nmgp_cmp_hidden['cod_fidelizar']) && $this->nmgp_cmp_hidden['cod_fidelizar'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cod_fidelizar']);
       $sStyleHidden_cod_fidelizar = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cod_fidelizar = 'display: none;';
   $sStyleReadInp_cod_fidelizar = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cod_fidelizar']) && $this->nmgp_cmp_readonly['cod_fidelizar'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cod_fidelizar']);
       $sStyleReadLab_cod_fidelizar = '';
       $sStyleReadInp_cod_fidelizar = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cod_fidelizar']) && $this->nmgp_cmp_hidden['cod_fidelizar'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cod_fidelizar" value="<?php echo $this->form_encode_input($cod_fidelizar) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cod_fidelizar_line" id="hidden_field_data_cod_fidelizar" style="<?php echo $sStyleHidden_cod_fidelizar; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cod_fidelizar_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cod_fidelizar_label" style=""><span id="id_label_cod_fidelizar"><?php echo $this->nm_new_label['cod_fidelizar']; ?></span></span><br><input type="hidden" name="cod_fidelizar" value="<?php echo $this->form_encode_input($cod_fidelizar); ?>"><span id="id_ajax_label_cod_fidelizar"><?php echo nl2br($cod_fidelizar); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cod_fidelizar_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cod_fidelizar_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['usuario']))
    {
        $this->nm_new_label['usuario'] = "Usuario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $usuario = $this->usuario;
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
   $sStyleHidden_usuario = '';
   if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['usuario']);
       $sStyleHidden_usuario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_usuario = 'display: none;';
   $sStyleReadInp_usuario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['usuario']) && $this->nmgp_cmp_readonly['usuario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['usuario']);
       $sStyleReadLab_usuario = '';
       $sStyleReadInp_usuario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['usuario']) && $this->nmgp_cmp_hidden['usuario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_usuario_line" id="hidden_field_data_usuario" style="<?php echo $sStyleHidden_usuario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_usuario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_usuario_label" style=""><span id="id_label_usuario"><?php echo $this->nm_new_label['usuario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["usuario"]) &&  $this->nmgp_cmp_readonly["usuario"] == "on") { 

 ?>
<input type="hidden" name="usuario" value="<?php echo $this->form_encode_input($usuario) . "\">" . $usuario . ""; ?>
<?php } else { ?>
<span id="id_read_on_usuario" class="sc-ui-readonly-usuario css_usuario_line" style="<?php echo $sStyleReadLab_usuario; ?>"><?php echo $this->form_format_readonly("usuario", $this->form_encode_input($this->usuario)); ?></span><span id="id_read_off_usuario" class="css_read_off_usuario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_usuario; ?>">
 <input class="sc-js-input scFormObjectOdd css_usuario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_usuario" type=text name="usuario" value="<?php echo $this->form_encode_input($usuario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=50"; } ?> maxlength=50 alt="{datatype: 'text', maxLength: 50, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_usuario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_usuario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

    <TD class="scFormDataOdd" colspan="1" >&nbsp;</TD>




<?php if ($sc_hidden_yes > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } ?>
<?php $sStyleHidden_cod_fidelizar_dumb = ('' == $sStyleHidden_cod_fidelizar) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_cod_fidelizar_dumb" style="<?php echo $sStyleHidden_cod_fidelizar_dumb; ?>"></TD>
<?php $sStyleHidden_usuario_dumb = ('' == $sStyleHidden_usuario) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_usuario_dumb" style="<?php echo $sStyleHidden_usuario_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Tributos<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tributos']))
    {
        $this->nm_new_label['tributos'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tributos = $this->tributos;
   $sStyleHidden_tributos = '';
   if (isset($this->nmgp_cmp_hidden['tributos']) && $this->nmgp_cmp_hidden['tributos'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tributos']);
       $sStyleHidden_tributos = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tributos = 'display: none;';
   $sStyleReadInp_tributos = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tributos']) && $this->nmgp_cmp_readonly['tributos'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tributos']);
       $sStyleReadLab_tributos = '';
       $sStyleReadInp_tributos = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tributos']) && $this->nmgp_cmp_hidden['tributos'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tributos" value="<?php echo $this->form_encode_input($tributos) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tributos_line" id="hidden_field_data_tributos" style="<?php echo $sStyleHidden_tributos; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tributos_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tributos_label" style=""><span id="id_label_tributos"><?php echo $this->nm_new_label['tributos']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tributos"]) &&  $this->nmgp_cmp_readonly["tributos"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigo, descripcion  FROM tributos WHERE id IN (1, 4, 16, 15) ORDER BY codigo";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_tributos'][] = $rs->fields[0];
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
   $tributos_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tributos_1))
          {
              foreach ($this->tributos_1 as $tmp_tributos)
              {
                  if (trim($tmp_tributos) === trim($cadaselect[1])) { $tributos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tributos) === trim($cadaselect[1])) { $tributos_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tributos" value="<?php echo $this->form_encode_input($tributos) . "\">" . $tributos_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tributos();
   $x = 0 ; 
   $tributos_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tributos_1))
          {
              foreach ($this->tributos_1 as $tmp_tributos)
              {
                  if (trim($tmp_tributos) === trim($cadaselect[1])) { $tributos_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tributos) === trim($cadaselect[1])) { $tributos_look .= $cadaselect[0]; } 
          $x++; 
   }
   $x = 0; 
   echo "<span id=\"id_read_on_tributos\" class=\"css_tributos_line\" style=\"" .  $sStyleReadLab_tributos . "\">" . $this->form_format_readonly("tributos", $this->form_encode_input($tributos_look)) . "</span><span id=\"id_read_off_tributos\" class=\"css_read_off_tributos css_tributos_line\" style=\"" . $sStyleReadInp_tributos . "\">";
   echo "<div id=\"idAjaxRadio_tributos\" class=\"css_tributos_line\" style=\"display: inline-block\">\r\n";
   $y = 0 ; 
   echo "<table cellspacing=0 cellpadding=0 border=0>\r\n";
   echo " <tr>\r\n";
   while (!empty($todo[$x])) 
   {
          $cadaradio = explode("?#?", $todo[$x]) ; 
          if ($cadaradio[1] == "@ ") {$cadaradio[1]= trim($cadaradio[1]); } ; 
          if ($y == 1)
          {
              echo " </tr>\r\n";
              echo " <tr>\r\n";
              $y = 0;
          }
          echo "  <td class=\"scFormDataFontOdd css_tributos_line\">\r\n";
          $tempOptionId = "id-opt-tributos-" . $x;
          echo "    <input id=\"" . $tempOptionId . "\" type=radio name=\"tributos\" value=\"$cadaradio[1]\" class=\"sc-ui-radio-tributos sc-ui-radio-tributos sc-js-input\"";
          echo " alt=\"{type: 'radio', enterTab: true}\"";
          if (trim($this->tributos) === trim($cadaradio[1])) 
          { 
              echo " checked" ; 
          } 
          if (strtoupper($cadaradio[2]) == "S") 
          { 
              if (empty($this->tributos)) 
              { 
                  echo " checked" ; 
              } 
          } 
          echo "  onClick=\"" . $sCheckInsert . "\" >" ; 
          echo "<label for=\"" . $tempOptionId . "\">" . $cadaradio[0] . "</label>";
          $x++ ; 
          $y++ ; 
          echo "  </font></td>\r\n";
   } 
   echo " </tr>\r\n";
   echo "</table>";
   echo "</div>\r\n";
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tributos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tributos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_tributos_dumb = ('' == $sStyleHidden_tributos) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_tributos_dumb" style="<?php echo $sStyleHidden_tributos_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_7"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_7"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_7" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Obligaciones<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['obligaciones']))
   {
       $this->nm_new_label['obligaciones'] = "";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $obligaciones = $this->obligaciones;
   $sStyleHidden_obligaciones = '';
   if (isset($this->nmgp_cmp_hidden['obligaciones']) && $this->nmgp_cmp_hidden['obligaciones'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['obligaciones']);
       $sStyleHidden_obligaciones = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_obligaciones = 'display: none;';
   $sStyleReadInp_obligaciones = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['obligaciones']) && $this->nmgp_cmp_readonly['obligaciones'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['obligaciones']);
       $sStyleReadLab_obligaciones = '';
       $sStyleReadInp_obligaciones = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['obligaciones']) && $this->nmgp_cmp_hidden['obligaciones'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="obligaciones" value="<?php echo $this->form_encode_input($this->obligaciones) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php  $this->obligaciones_1 = explode(";", trim($this->obligaciones)) ; ?>
    <TD class="scFormDataOdd css_obligaciones_line" id="hidden_field_data_obligaciones" style="<?php echo $sStyleHidden_obligaciones; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_obligaciones_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_obligaciones_label" style=""><span id="id_label_obligaciones"><?php echo $this->nm_new_label['obligaciones']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["obligaciones"]) &&  $this->nmgp_cmp_readonly["obligaciones"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones'] = array(); 
    }

   $old_value_fecha_ingreso = $this->fecha_ingreso;
   $old_value_pais = $this->pais;
   $old_value_barrio = $this->barrio;
   $old_value_fecha_nacimiento = $this->fecha_nacimiento;
   $old_value_actividad_eco = $this->actividad_eco;
   $old_value_dscto_pago = $this->dscto_pago;
   $old_value_cupo = $this->cupo;
   $old_value_plazo = $this->plazo;
   $old_value_id_mandante = $this->id_mandante;
   $old_value_admon_aiu = $this->admon_aiu;
   $old_value_imprev_aiu = $this->imprev_aiu;
   $old_value_utilidad_aiu = $this->utilidad_aiu;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha_ingreso = $this->fecha_ingreso;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_barrio = $this->barrio;
   $unformatted_value_fecha_nacimiento = $this->fecha_nacimiento;
   $unformatted_value_actividad_eco = $this->actividad_eco;
   $unformatted_value_dscto_pago = $this->dscto_pago;
   $unformatted_value_cupo = $this->cupo;
   $unformatted_value_plazo = $this->plazo;
   $unformatted_value_id_mandante = $this->id_mandante;
   $unformatted_value_admon_aiu = $this->admon_aiu;
   $unformatted_value_imprev_aiu = $this->imprev_aiu;
   $unformatted_value_utilidad_aiu = $this->utilidad_aiu;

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
   $obligaciones_val_str = "''";
   if (!empty($this->obligaciones))
   {
       if (is_array($this->obligaciones))
       {
           $Tmp_array = $this->obligaciones;
       }
       else
       {
           $Tmp_array = explode(";", $this->obligaciones);
       }
       $obligaciones_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $obligaciones_val_str)
          {
             $obligaciones_val_str .= ", ";
          }
          $obligaciones_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $new_dsctopp_val_str = "''";
   if (!empty($this->new_dsctopp))
   {
       if (is_array($this->new_dsctopp))
       {
           $Tmp_array = $this->new_dsctopp;
       }
       else
       {
           $Tmp_array = explode(",", $this->new_dsctopp);
       }
       $new_dsctopp_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $new_dsctopp_val_str)
          {
             $new_dsctopp_val_str .= ", ";
          }
          $new_dsctopp_val_str .= "'$Tmp_val_cmp'";
       }
   }
   $nm_comando = "SELECT codigo, concat(codigo,' | ',descripcion)  FROM resp_fiscales  ORDER BY id";

   $this->fecha_ingreso = $old_value_fecha_ingreso;
   $this->pais = $old_value_pais;
   $this->barrio = $old_value_barrio;
   $this->fecha_nacimiento = $old_value_fecha_nacimiento;
   $this->actividad_eco = $old_value_actividad_eco;
   $this->dscto_pago = $old_value_dscto_pago;
   $this->cupo = $old_value_cupo;
   $this->plazo = $old_value_plazo;
   $this->id_mandante = $old_value_id_mandante;
   $this->admon_aiu = $old_value_admon_aiu;
   $this->imprev_aiu = $old_value_imprev_aiu;
   $this->utilidad_aiu = $old_value_utilidad_aiu;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['Lookup_obligaciones'][] = $rs->fields[0];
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
   $obligaciones_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->obligaciones_1))
          {
              foreach ($this->obligaciones_1 as $tmp_obligaciones)
              {
                  if (trim($tmp_obligaciones) === trim($cadaselect[1])) { $obligaciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->obligaciones) === trim($cadaselect[1])) { $obligaciones_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="obligaciones" value="<?php echo $this->form_encode_input($obligaciones) . "\">" . $obligaciones_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_obligaciones();
   $x = 0 ; 
   $obligaciones_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->obligaciones_1))
          {
              foreach ($this->obligaciones_1 as $tmp_obligaciones)
              {
                  if (trim($tmp_obligaciones) === trim($cadaselect[1])) { $obligaciones_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->obligaciones) === trim($cadaselect[1])) { $obligaciones_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($obligaciones_look))
          {
              $obligaciones_look = $this->obligaciones;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_obligaciones\" class=\"css_obligaciones_line\" style=\"" .  $sStyleReadLab_obligaciones . "\">" . $this->form_format_readonly("obligaciones", $this->form_encode_input($obligaciones_look)) . "</span><span id=\"id_read_off_obligaciones\" class=\"css_read_off_obligaciones" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_obligaciones . "\">";
   echo "<table style=\"display: inline-block\"><tr><td>" ; 
   echo " <span id=\"idAjaxSelect_obligaciones\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_obligaciones_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_obligaciones\" name=\"obligaciones_orig\" size=\"7\" multiple onDblClick=\"nm_add_sel('obligaciones_orig', 'obligaciones_dest', null);  \" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          foreach ($this->obligaciones_1 as $Dados)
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
   echo "<div class='scBtnPassField' id='obligaciones_all_right'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_rightall", "nm_add_all('obligaciones_orig', 'obligaciones_dest', null);    return false;", "nm_add_all('obligaciones_orig', 'obligaciones_dest', null);    return false;", "Bbpassfld_rightall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_right", "nm_add_sel('obligaciones_orig', 'obligaciones_dest', null);    return false;", "nm_add_sel('obligaciones_orig', 'obligaciones_dest', null);    return false;", "Bbpassfld_righ", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_left", "nm_del_sel('obligaciones_dest', 'obligaciones_orig', null);    return false;", "nm_del_sel('obligaciones_dest', 'obligaciones_orig', null);    return false;", "Bbpassfld_left", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "<div class='scBtnPassField' id='obligaciones_all_left'>";
   echo         $sCondStyle = '';
?>
       <?php echo nmButtonOutput($this->arr_buttons, "bpassfld_leftall", "nm_del_all('obligaciones_dest', 'obligaciones_orig', null);    return false;", "nm_del_all('obligaciones_dest', 'obligaciones_orig', null);    return false;", "Bbpassfld_leftall", "", "", "" . $sCondStyle . "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
 
<?php
;
   echo "</div>";
   echo "</td>";
   echo "<td>";
   echo " <select class=\"sc-js-input scFormObjectOdd css_obligaciones_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" name=\"obligaciones_dest\"  onBlur=\"scCssBlur(this);\"  onFocus=\"scCssFocus(this);\"  size=7 multiple onDblClick=\"nm_del_sel('obligaciones_dest', 'obligaciones_orig', null);  \" alt=\"{type: 'select', enterTab: true}\">";
   $x = 0 ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          foreach ($this->obligaciones_1 as $Dados)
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
   echo " <input type=\"hidden\" name=\"obligaciones\" value=\"\">" ; 
   echo "</td></tr></table>";
   echo " <script>document.F1.obligaciones_dest.selectedIndex = -1;</script>" ; 
   echo "\r" ; 
   echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_obligaciones_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_obligaciones_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_obligaciones_dumb = ('' == $sStyleHidden_obligaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_obligaciones_dumb" style="<?php echo $sStyleHidden_obligaciones_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_8"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_8"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_8" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;">   <tr>


    <TD colspan="1" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Cuentas bancarias<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuentas_banc']))
    {
        $this->nm_new_label['cuentas_banc'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuentas_banc = $this->cuentas_banc;
   $sStyleHidden_cuentas_banc = '';
   if (isset($this->nmgp_cmp_hidden['cuentas_banc']) && $this->nmgp_cmp_hidden['cuentas_banc'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuentas_banc']);
       $sStyleHidden_cuentas_banc = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuentas_banc = 'display: none;';
   $sStyleReadInp_cuentas_banc = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuentas_banc']) && $this->nmgp_cmp_readonly['cuentas_banc'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuentas_banc']);
       $sStyleReadLab_cuentas_banc = '';
       $sStyleReadInp_cuentas_banc = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuentas_banc']) && $this->nmgp_cmp_hidden['cuentas_banc'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuentas_banc" value="<?php echo $this->form_encode_input($cuentas_banc) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuentas_banc_line" id="hidden_field_data_cuentas_banc" style="<?php echo $sStyleHidden_cuentas_banc; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_cuentas_banc_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuentas_banc_label" style=""><span id="id_label_cuentas_banc"><?php echo $this->nm_new_label['cuentas_banc']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_qtd_reg'] = '5';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['embutida_parms'] = "cta_cli*scin1*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['foreign_key']['id_provee'] = $this->nmgp_dados_form['id_cliente'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['where_filter'] = "id_provee = " . $this->nmgp_dados_form['id_cliente'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['where_detal']  = "id_provee = " . $this->nmgp_dados_form['id_cliente'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['form_clientes']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init'] ]['cuentas_bancarias_cliente']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_clientes_empty.htm' : $this->Ini->link_cuentas_bancarias_cliente_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
if (isset($this->Ini->sc_lig_target['C_@scinf_cuentas_banc']) && 'nmsc_iframe_liga_cuentas_bancarias_cliente' != $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_clientes']['cuentas_bancarias_cliente_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_cuentas_banc'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_cuentas_bancarias_cliente"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_cuentas_bancarias_cliente"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuentas_banc_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuentas_banc_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
