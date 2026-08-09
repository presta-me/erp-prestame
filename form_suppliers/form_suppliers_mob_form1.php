<div id="form_suppliers_mob_form1" style='<?php echo ($this->tabCssClass["form_suppliers_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['asesor_ventas']))
   {
       $this->nmgp_cmp_hidden['asesor_ventas'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['usuario']))
   {
       $this->nmgp_cmp_hidden['usuario'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_4" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_cuenta_compra']))
   {
       $this->nm_new_label['tipo_cuenta_compra'] = "Tipo de cuenta";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_cuenta_compra = $this->tipo_cuenta_compra;
   $sStyleHidden_tipo_cuenta_compra = '';
   if (isset($this->nmgp_cmp_hidden['tipo_cuenta_compra']) && $this->nmgp_cmp_hidden['tipo_cuenta_compra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_cuenta_compra']);
       $sStyleHidden_tipo_cuenta_compra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_cuenta_compra = 'display: none;';
   $sStyleReadInp_tipo_cuenta_compra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_cuenta_compra']) && $this->nmgp_cmp_readonly['tipo_cuenta_compra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_cuenta_compra']);
       $sStyleReadLab_tipo_cuenta_compra = '';
       $sStyleReadInp_tipo_cuenta_compra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_cuenta_compra']) && $this->nmgp_cmp_hidden['tipo_cuenta_compra'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_cuenta_compra" value="<?php echo $this->form_encode_input($this->tipo_cuenta_compra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_cuenta_compra_line" id="hidden_field_data_tipo_cuenta_compra" style="<?php echo $sStyleHidden_tipo_cuenta_compra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_cuenta_compra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_cuenta_compra_label" style=""><span id="id_label_tipo_cuenta_compra"><?php echo $this->nm_new_label['tipo_cuenta_compra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_cuenta_compra"]) &&  $this->nmgp_cmp_readonly["tipo_cuenta_compra"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'] = array(); 
    }

   $old_value_fecha = $this->fecha;
   $old_value_pais = $this->pais;
   $old_value_departamento = $this->departamento;
   $old_value_municipio = $this->municipio;
   $old_value_actividad_ciiu = $this->actividad_ciiu;
   $old_value_porce_ventas = $this->porce_ventas;
   $old_value_tiempoentrega = $this->tiempoentrega;
   $old_value_cupo_credito = $this->cupo_credito;
   $old_value_termino_pago = $this->termino_pago;
   $old_value_dsctopronto = $this->dsctopronto;
   $old_value_tiempocompra = $this->tiempocompra;
   $old_value_proveedores_aiu = $this->proveedores_aiu;
   $old_value_calificacion = $this->calificacion;
   $old_value_asesor_ventas = $this->asesor_ventas;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_fecha = $this->fecha;
   $unformatted_value_pais = $this->pais;
   $unformatted_value_departamento = $this->departamento;
   $unformatted_value_municipio = $this->municipio;
   $unformatted_value_actividad_ciiu = $this->actividad_ciiu;
   $unformatted_value_porce_ventas = $this->porce_ventas;
   $unformatted_value_tiempoentrega = $this->tiempoentrega;
   $unformatted_value_cupo_credito = $this->cupo_credito;
   $unformatted_value_termino_pago = $this->termino_pago;
   $unformatted_value_dsctopronto = $this->dsctopronto;
   $unformatted_value_tiempocompra = $this->tiempocompra;
   $unformatted_value_proveedores_aiu = $this->proveedores_aiu;
   $unformatted_value_calificacion = $this->calificacion;
   $unformatted_value_asesor_ventas = $this->asesor_ventas;

   $nm_comando = "SELECT DISTINCT tipo_cuenta, (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta)  FROM relacion_tcuenta_tmovimiento  ORDER BY tipo_cuenta";

   $this->fecha = $old_value_fecha;
   $this->pais = $old_value_pais;
   $this->departamento = $old_value_departamento;
   $this->municipio = $old_value_municipio;
   $this->actividad_ciiu = $old_value_actividad_ciiu;
   $this->porce_ventas = $old_value_porce_ventas;
   $this->tiempoentrega = $old_value_tiempoentrega;
   $this->cupo_credito = $old_value_cupo_credito;
   $this->termino_pago = $old_value_termino_pago;
   $this->dsctopronto = $old_value_dsctopronto;
   $this->tiempocompra = $old_value_tiempocompra;
   $this->proveedores_aiu = $old_value_proveedores_aiu;
   $this->calificacion = $old_value_calificacion;
   $this->asesor_ventas = $old_value_asesor_ventas;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'][] = $rs->fields[0];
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
   $tipo_cuenta_compra_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_compra_1))
          {
              foreach ($this->tipo_cuenta_compra_1 as $tmp_tipo_cuenta_compra)
              {
                  if (trim($tmp_tipo_cuenta_compra) === trim($cadaselect[1])) { $tipo_cuenta_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta_compra) === trim($cadaselect[1])) { $tipo_cuenta_compra_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_cuenta_compra" value="<?php echo $this->form_encode_input($tipo_cuenta_compra) . "\">" . $tipo_cuenta_compra_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_cuenta_compra();
   $x = 0 ; 
   $tipo_cuenta_compra_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_cuenta_compra_1))
          {
              foreach ($this->tipo_cuenta_compra_1 as $tmp_tipo_cuenta_compra)
              {
                  if (trim($tmp_tipo_cuenta_compra) === trim($cadaselect[1])) { $tipo_cuenta_compra_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_cuenta_compra) === trim($cadaselect[1])) { $tipo_cuenta_compra_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_cuenta_compra_look))
          {
              $tipo_cuenta_compra_look = $this->tipo_cuenta_compra;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_cuenta_compra\" class=\"css_tipo_cuenta_compra_line\" style=\"" .  $sStyleReadLab_tipo_cuenta_compra . "\">" . $this->form_format_readonly("tipo_cuenta_compra", $this->form_encode_input($tipo_cuenta_compra_look)) . "</span><span id=\"id_read_off_tipo_cuenta_compra\" class=\"css_read_off_tipo_cuenta_compra" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_cuenta_compra . "\">";
   echo " <span id=\"idAjaxSelect_tipo_cuenta_compra\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_cuenta_compra_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_cuenta_compra\" name=\"tipo_cuenta_compra\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_tipo_cuenta_compra'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_cuenta_compra) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_cuenta_compra)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_cuenta_compra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_cuenta_compra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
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
 if ($this->impuestos == "6") { $impuestos_look .= "INC" ;} 
 if ($this->impuestos == "7") { $impuestos_look .= "SOBRETASA" ;} 
 if (empty($impuestos_look)) { $impuestos_look = $this->impuestos; }
?>
<input type="hidden" name="impuestos" value="<?php echo $this->form_encode_input($impuestos) . "\">" . $impuestos_look . ""; ?>
<?php } else { ?>

<?php

$impuestos_look = "";
 if ($this->impuestos == "4") { $impuestos_look .= "RET. FUENTE" ;} 
 if ($this->impuestos == "5") { $impuestos_look .= "RET. ICA" ;} 
 if ($this->impuestos == "3") { $impuestos_look .= "RET. IVA" ;} 
 if ($this->impuestos == "6") { $impuestos_look .= "INC" ;} 
 if ($this->impuestos == "7") { $impuestos_look .= "SOBRETASA" ;} 
 if (empty($impuestos_look)) { $impuestos_look = $this->impuestos; }
?>
<span id="id_read_on_impuestos" class="css_impuestos_line" style="<?php echo $sStyleReadLab_impuestos; ?>"><?php echo $this->form_format_readonly("impuestos", $this->form_encode_input($impuestos_look)); ?></span><span id="id_read_off_impuestos" class="css_read_off_impuestos css_impuestos_line" style="<?php echo $sStyleReadInp_impuestos; ?>"><?php echo "<div id=\"idAjaxCheckbox_impuestos\" style=\"display: inline-block\" class=\"css_impuestos_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="4"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_impuestos'][] = '4'; ?>
<?php  if (in_array("4", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. FUENTE</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-2"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="5"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_impuestos'][] = '5'; ?>
<?php  if (in_array("5", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. ICA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-3"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="3"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_impuestos'][] = '3'; ?>
<?php  if (in_array("3", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">RET. IVA</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-4"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="6"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_impuestos'][] = '6'; ?>
<?php  if (in_array("6", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">INC</label> </div>
</TD>
</TR>
<TR>
  <TD class="scFormDataFontOdd css_impuestos_line"><?php $tempOptionId = "id-opt-impuestos" . $sc_seq_vert . "-5"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-impuestos sc-ui-checkbox-impuestos sc-js-input" name="impuestos[]" value="7"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_impuestos'][] = '7'; ?>
<?php  if (in_array("7", $this->impuestos_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SOBRETASA</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_impuestos_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_impuestos_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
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

    <TD class="scFormDataOdd css_tiempoentrega_line" id="hidden_field_data_tiempoentrega" style="<?php echo $sStyleHidden_tiempoentrega; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempoentrega_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempoentrega_label" style=""><span id="id_label_tiempoentrega"><?php echo $this->nm_new_label['tiempoentrega']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempoentrega"]) &&  $this->nmgp_cmp_readonly["tiempoentrega"] == "on") { 

 ?>
<input type="hidden" name="tiempoentrega" value="<?php echo $this->form_encode_input($tiempoentrega) . "\">" . $tiempoentrega . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempoentrega" class="sc-ui-readonly-tiempoentrega css_tiempoentrega_line" style="<?php echo $sStyleReadLab_tiempoentrega; ?>"><?php echo $this->form_format_readonly("tiempoentrega", $this->form_encode_input($this->tiempoentrega)); ?></span><span id="id_read_off_tiempoentrega" class="css_read_off_tiempoentrega<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempoentrega; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempoentrega_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempoentrega" type=text name="tiempoentrega" value="<?php echo $this->form_encode_input($tiempoentrega) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempoentrega']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempoentrega']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempoentrega']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempoentrega_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempoentrega_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cupo_credito']))
    {
        $this->nm_new_label['cupo_credito'] = "Cupo de credito";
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

    <TD class="scFormDataOdd css_cupo_credito_line" id="hidden_field_data_cupo_credito" style="<?php echo $sStyleHidden_cupo_credito; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cupo_credito_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cupo_credito_label" style=""><span id="id_label_cupo_credito"><?php echo $this->nm_new_label['cupo_credito']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cupo_credito"]) &&  $this->nmgp_cmp_readonly["cupo_credito"] == "on") { 

 ?>
<input type="hidden" name="cupo_credito" value="<?php echo $this->form_encode_input($cupo_credito) . "\">" . $cupo_credito . ""; ?>
<?php } else { ?>
<span id="id_read_on_cupo_credito" class="sc-ui-readonly-cupo_credito css_cupo_credito_line" style="<?php echo $sStyleReadLab_cupo_credito; ?>"><?php echo $this->form_format_readonly("cupo_credito", $this->form_encode_input($this->cupo_credito)); ?></span><span id="id_read_off_cupo_credito" class="css_read_off_cupo_credito<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_cupo_credito; ?>">
 <input class="sc-js-input scFormObjectOdd css_cupo_credito_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_cupo_credito" type=text name="cupo_credito" value="<?php echo $this->form_encode_input($cupo_credito) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'integer', maxLength: 12, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['cupo_credito']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['cupo_credito']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['cupo_credito']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cupo_credito_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cupo_credito_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['termino_pago']))
    {
        $this->nm_new_label['termino_pago'] = "Termino de pago (días)";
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

    <TD class="scFormDataOdd css_termino_pago_line" id="hidden_field_data_termino_pago" style="<?php echo $sStyleHidden_termino_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_termino_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_termino_pago_label" style=""><span id="id_label_termino_pago"><?php echo $this->nm_new_label['termino_pago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["termino_pago"]) &&  $this->nmgp_cmp_readonly["termino_pago"] == "on") { 

 ?>
<input type="hidden" name="termino_pago" value="<?php echo $this->form_encode_input($termino_pago) . "\">" . $termino_pago . ""; ?>
<?php } else { ?>
<span id="id_read_on_termino_pago" class="sc-ui-readonly-termino_pago css_termino_pago_line" style="<?php echo $sStyleReadLab_termino_pago; ?>"><?php echo $this->form_format_readonly("termino_pago", $this->form_encode_input($this->termino_pago)); ?></span><span id="id_read_off_termino_pago" class="css_read_off_termino_pago<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_termino_pago; ?>">
 <input class="sc-js-input scFormObjectOdd css_termino_pago_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_termino_pago" type=text name="termino_pago" value="<?php echo $this->form_encode_input($termino_pago) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['termino_pago']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['termino_pago']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['termino_pago']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_termino_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_termino_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['dsctopronto']))
    {
        $this->nm_new_label['dsctopronto'] = "Dscto. pronto pago (%)";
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

    <TD class="scFormDataOdd css_dsctopronto_line" id="hidden_field_data_dsctopronto" style="<?php echo $sStyleHidden_dsctopronto; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_dsctopronto_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_dsctopronto_label" style=""><span id="id_label_dsctopronto"><?php echo $this->nm_new_label['dsctopronto']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["dsctopronto"]) &&  $this->nmgp_cmp_readonly["dsctopronto"] == "on") { 

 ?>
<input type="hidden" name="dsctopronto" value="<?php echo $this->form_encode_input($dsctopronto) . "\">" . $dsctopronto . ""; ?>
<?php } else { ?>
<span id="id_read_on_dsctopronto" class="sc-ui-readonly-dsctopronto css_dsctopronto_line" style="<?php echo $sStyleReadLab_dsctopronto; ?>"><?php echo $this->form_format_readonly("dsctopronto", $this->form_encode_input($this->dsctopronto)); ?></span><span id="id_read_off_dsctopronto" class="css_read_off_dsctopronto<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_dsctopronto; ?>">
 <input class="sc-js-input scFormObjectOdd css_dsctopronto_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_dsctopronto" type=text name="dsctopronto" value="<?php echo $this->form_encode_input($dsctopronto) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'decimal', maxLength: 12, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopronto']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['dsctopronto']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['dsctopronto']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['dsctopronto']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_dsctopronto_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_dsctopronto_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tiempocompra']))
    {
        $this->nm_new_label['tiempocompra'] = "Periodicidad de compra (días)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tiempocompra = $this->tiempocompra;
   $sStyleHidden_tiempocompra = '';
   if (isset($this->nmgp_cmp_hidden['tiempocompra']) && $this->nmgp_cmp_hidden['tiempocompra'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tiempocompra']);
       $sStyleHidden_tiempocompra = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tiempocompra = 'display: none;';
   $sStyleReadInp_tiempocompra = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tiempocompra']) && $this->nmgp_cmp_readonly['tiempocompra'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tiempocompra']);
       $sStyleReadLab_tiempocompra = '';
       $sStyleReadInp_tiempocompra = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tiempocompra']) && $this->nmgp_cmp_hidden['tiempocompra'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tiempocompra" value="<?php echo $this->form_encode_input($tiempocompra) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tiempocompra_line" id="hidden_field_data_tiempocompra" style="<?php echo $sStyleHidden_tiempocompra; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tiempocompra_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tiempocompra_label" style=""><span id="id_label_tiempocompra"><?php echo $this->nm_new_label['tiempocompra']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tiempocompra"]) &&  $this->nmgp_cmp_readonly["tiempocompra"] == "on") { 

 ?>
<input type="hidden" name="tiempocompra" value="<?php echo $this->form_encode_input($tiempocompra) . "\">" . $tiempocompra . ""; ?>
<?php } else { ?>
<span id="id_read_on_tiempocompra" class="sc-ui-readonly-tiempocompra css_tiempocompra_line" style="<?php echo $sStyleReadLab_tiempocompra; ?>"><?php echo $this->form_format_readonly("tiempocompra", $this->form_encode_input($this->tiempocompra)); ?></span><span id="id_read_off_tiempocompra" class="css_read_off_tiempocompra<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_tiempocompra; ?>">
 <input class="sc-js-input scFormObjectOdd css_tiempocompra_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tiempocompra" type=text name="tiempocompra" value="<?php echo $this->form_encode_input($tiempocompra) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['tiempocompra']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['tiempocompra']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['tiempocompra']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tiempocompra_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tiempocompra_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['actualiza_lista']))
   {
       $this->nm_new_label['actualiza_lista'] = "Lista de precios mensual ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actualiza_lista = $this->actualiza_lista;
   $sStyleHidden_actualiza_lista = '';
   if (isset($this->nmgp_cmp_hidden['actualiza_lista']) && $this->nmgp_cmp_hidden['actualiza_lista'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actualiza_lista']);
       $sStyleHidden_actualiza_lista = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actualiza_lista = 'display: none;';
   $sStyleReadInp_actualiza_lista = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actualiza_lista']) && $this->nmgp_cmp_readonly['actualiza_lista'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actualiza_lista']);
       $sStyleReadLab_actualiza_lista = '';
       $sStyleReadInp_actualiza_lista = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actualiza_lista']) && $this->nmgp_cmp_hidden['actualiza_lista'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="actualiza_lista" value="<?php echo $this->form_encode_input($this->actualiza_lista) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->actualiza_lista_1 = explode(";", trim($this->actualiza_lista));
  } 
  else
  {
      if (empty($this->actualiza_lista))
      {
          $this->actualiza_lista_1= array(); 
          $this->actualiza_lista= "";
      } 
      else
      {
          $this->actualiza_lista_1= $this->actualiza_lista; 
          $this->actualiza_lista= ""; 
          foreach ($this->actualiza_lista_1 as $cada_actualiza_lista)
          {
             if (!empty($actualiza_lista))
             {
                 $this->actualiza_lista.= ";"; 
             } 
             $this->actualiza_lista.= $cada_actualiza_lista; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_actualiza_lista_line" id="hidden_field_data_actualiza_lista" style="<?php echo $sStyleHidden_actualiza_lista; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actualiza_lista_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actualiza_lista_label" style=""><span id="id_label_actualiza_lista"><?php echo $this->nm_new_label['actualiza_lista']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actualiza_lista"]) &&  $this->nmgp_cmp_readonly["actualiza_lista"] == "on") { 

$actualiza_lista_look = "";
 if ($this->actualiza_lista == "1") { $actualiza_lista_look .= "NO" ;} 
 if (empty($actualiza_lista_look)) { $actualiza_lista_look = $this->actualiza_lista; }
?>
<input type="hidden" name="actualiza_lista" value="<?php echo $this->form_encode_input($actualiza_lista) . "\">" . $actualiza_lista_look . ""; ?>
<?php } else { ?>

<?php

$actualiza_lista_look = "";
 if ($this->actualiza_lista == "1") { $actualiza_lista_look .= "NO" ;} 
 if (empty($actualiza_lista_look)) { $actualiza_lista_look = $this->actualiza_lista; }
?>
<span id="id_read_on_actualiza_lista" class="css_actualiza_lista_line" style="<?php echo $sStyleReadLab_actualiza_lista; ?>"><?php echo $this->form_format_readonly("actualiza_lista", $this->form_encode_input($actualiza_lista_look)); ?></span><span id="id_read_off_actualiza_lista" class="css_read_off_actualiza_lista css_actualiza_lista_line" style="<?php echo $sStyleReadInp_actualiza_lista; ?>"><?php echo "<div id=\"idAjaxCheckbox_actualiza_lista\" style=\"display: inline-block\" class=\"css_actualiza_lista_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_actualiza_lista_line"><?php $tempOptionId = "id-opt-actualiza_lista" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-actualiza_lista sc-ui-checkbox-actualiza_lista sc-js-input" name="actualiza_lista[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_actualiza_lista'][] = '1'; ?>
<?php  if (in_array("1", $this->actualiza_lista_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actualiza_lista_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actualiza_lista_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['proveedores_aiu']))
    {
        $this->nm_new_label['proveedores_aiu'] = "AIU (%)";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $proveedores_aiu = $this->proveedores_aiu;
   $sStyleHidden_proveedores_aiu = '';
   if (isset($this->nmgp_cmp_hidden['proveedores_aiu']) && $this->nmgp_cmp_hidden['proveedores_aiu'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['proveedores_aiu']);
       $sStyleHidden_proveedores_aiu = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_proveedores_aiu = 'display: none;';
   $sStyleReadInp_proveedores_aiu = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['proveedores_aiu']) && $this->nmgp_cmp_readonly['proveedores_aiu'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['proveedores_aiu']);
       $sStyleReadLab_proveedores_aiu = '';
       $sStyleReadInp_proveedores_aiu = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['proveedores_aiu']) && $this->nmgp_cmp_hidden['proveedores_aiu'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="proveedores_aiu" value="<?php echo $this->form_encode_input($proveedores_aiu) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_proveedores_aiu_line" id="hidden_field_data_proveedores_aiu" style="<?php echo $sStyleHidden_proveedores_aiu; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_proveedores_aiu_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_proveedores_aiu_label" style=""><span id="id_label_proveedores_aiu"><?php echo $this->nm_new_label['proveedores_aiu']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["proveedores_aiu"]) &&  $this->nmgp_cmp_readonly["proveedores_aiu"] == "on") { 

 ?>
<input type="hidden" name="proveedores_aiu" value="<?php echo $this->form_encode_input($proveedores_aiu) . "\">" . $proveedores_aiu . ""; ?>
<?php } else { ?>
<span id="id_read_on_proveedores_aiu" class="sc-ui-readonly-proveedores_aiu css_proveedores_aiu_line" style="<?php echo $sStyleReadLab_proveedores_aiu; ?>"><?php echo $this->form_format_readonly("proveedores_aiu", $this->form_encode_input($this->proveedores_aiu)); ?></span><span id="id_read_off_proveedores_aiu" class="css_read_off_proveedores_aiu<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_proveedores_aiu; ?>">
 <input class="sc-js-input scFormObjectOdd css_proveedores_aiu_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_proveedores_aiu" type=text name="proveedores_aiu" value="<?php echo $this->form_encode_input($proveedores_aiu) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=12"; } ?> alt="{datatype: 'decimal', maxLength: 11, precision: 2, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedores_aiu']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['proveedores_aiu']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['proveedores_aiu']['symbol_fmt']; ?>, manualDecimals: true, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['proveedores_aiu']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_proveedores_aiu_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_proveedores_aiu_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['exento_iva']))
    {
        $this->nm_new_label['exento_iva'] = "Excento de IVA";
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

    <TD class="scFormDataOdd css_exento_iva_line" id="hidden_field_data_exento_iva" style="<?php echo $sStyleHidden_exento_iva; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_exento_iva_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_exento_iva_label" style=""><span id="id_label_exento_iva"><?php echo $this->nm_new_label['exento_iva']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['php_cmp_required']['exento_iva']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['php_cmp_required']['exento_iva'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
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
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_exento_iva'][] = '1'; ?>
<?php  if ("1" == $this->exento_iva)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_exento_iva_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-exento_iva" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-exento_iva sc-ui-radio-exento_iva sc-js-input" type=radio name="exento_iva" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_exento_iva'][] = '2'; ?>
<?php  if ("2" == $this->exento_iva)  { echo " checked" ;} ?><?php  if (empty($this->exento_iva)) { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">NO</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_exento_iva_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_exento_iva_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['back_order']))
   {
       $this->nm_new_label['back_order'] = "Back Order";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $back_order = $this->back_order;
   $sStyleHidden_back_order = '';
   if (isset($this->nmgp_cmp_hidden['back_order']) && $this->nmgp_cmp_hidden['back_order'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['back_order']);
       $sStyleHidden_back_order = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_back_order = 'display: none;';
   $sStyleReadInp_back_order = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['back_order']) && $this->nmgp_cmp_readonly['back_order'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['back_order']);
       $sStyleReadLab_back_order = '';
       $sStyleReadInp_back_order = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['back_order']) && $this->nmgp_cmp_hidden['back_order'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="back_order" value="<?php echo $this->form_encode_input($this->back_order) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->back_order_1 = explode(";", trim($this->back_order));
  } 
  else
  {
      if (empty($this->back_order))
      {
          $this->back_order_1= array(); 
          $this->back_order= "";
      } 
      else
      {
          $this->back_order_1= $this->back_order; 
          $this->back_order= ""; 
          foreach ($this->back_order_1 as $cada_back_order)
          {
             if (!empty($back_order))
             {
                 $this->back_order.= ";"; 
             } 
             $this->back_order.= $cada_back_order; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_back_order_line" id="hidden_field_data_back_order" style="<?php echo $sStyleHidden_back_order; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_back_order_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_back_order_label" style=""><span id="id_label_back_order"><?php echo $this->nm_new_label['back_order']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["back_order"]) &&  $this->nmgp_cmp_readonly["back_order"] == "on") { 

$back_order_look = "";
 if ($this->back_order == "1") { $back_order_look .= "SI" ;} 
 if (empty($back_order_look)) { $back_order_look = $this->back_order; }
?>
<input type="hidden" name="back_order" value="<?php echo $this->form_encode_input($back_order) . "\">" . $back_order_look . ""; ?>
<?php } else { ?>

<?php

$back_order_look = "";
 if ($this->back_order == "1") { $back_order_look .= "SI" ;} 
 if (empty($back_order_look)) { $back_order_look = $this->back_order; }
?>
<span id="id_read_on_back_order" class="css_back_order_line" style="<?php echo $sStyleReadLab_back_order; ?>"><?php echo $this->form_format_readonly("back_order", $this->form_encode_input($back_order_look)); ?></span><span id="id_read_off_back_order" class="css_read_off_back_order css_back_order_line" style="<?php echo $sStyleReadInp_back_order; ?>"><?php echo "<div id=\"idAjaxCheckbox_back_order\" style=\"display: inline-block\" class=\"css_back_order_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_back_order_line"><?php $tempOptionId = "id-opt-back_order" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-back_order sc-ui-checkbox-back_order sc-js-input" name="back_order[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['Lookup_back_order'][] = '1'; ?>
<?php  if (in_array("1", $this->back_order_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_back_order_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_back_order_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['calificacion']))
    {
        $this->nm_new_label['calificacion'] = "CALIFICACION";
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

    <TD class="scFormDataOdd css_calificacion_line" id="hidden_field_data_calificacion" style="<?php echo $sStyleHidden_calificacion; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_calificacion_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_calificacion_label" style=""><span id="id_label_calificacion"><?php echo $this->nm_new_label['calificacion']; ?></span></span><br><input type="hidden" name="calificacion" value="<?php echo $this->form_encode_input($calificacion); ?>"><span id="id_ajax_label_calificacion"><?php echo nl2br($calificacion); ?></span>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_calificacion_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_calificacion_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['asesor_ventas']))
    {
        $this->nm_new_label['asesor_ventas'] = "Asesor de ventas externo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $asesor_ventas = $this->asesor_ventas;
   if (!isset($this->nmgp_cmp_hidden['asesor_ventas']))
   {
       $this->nmgp_cmp_hidden['asesor_ventas'] = 'off';
   }
   $sStyleHidden_asesor_ventas = '';
   if (isset($this->nmgp_cmp_hidden['asesor_ventas']) && $this->nmgp_cmp_hidden['asesor_ventas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['asesor_ventas']);
       $sStyleHidden_asesor_ventas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_asesor_ventas = 'display: none;';
   $sStyleReadInp_asesor_ventas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['asesor_ventas']) && $this->nmgp_cmp_readonly['asesor_ventas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['asesor_ventas']);
       $sStyleReadLab_asesor_ventas = '';
       $sStyleReadInp_asesor_ventas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['asesor_ventas']) && $this->nmgp_cmp_hidden['asesor_ventas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="asesor_ventas" value="<?php echo $this->form_encode_input($asesor_ventas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_asesor_ventas_line" id="hidden_field_data_asesor_ventas" style="<?php echo $sStyleHidden_asesor_ventas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_asesor_ventas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_asesor_ventas_label" style=""><span id="id_label_asesor_ventas"><?php echo $this->nm_new_label['asesor_ventas']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["asesor_ventas"]) &&  $this->nmgp_cmp_readonly["asesor_ventas"] == "on") { 

 ?>
<input type="hidden" name="asesor_ventas" value="<?php echo $this->form_encode_input($asesor_ventas) . "\">" . $asesor_ventas . ""; ?>
<?php } else { ?>
<span id="id_read_on_asesor_ventas" class="sc-ui-readonly-asesor_ventas css_asesor_ventas_line" style="<?php echo $sStyleReadLab_asesor_ventas; ?>"><?php echo $this->form_format_readonly("asesor_ventas", $this->form_encode_input($this->asesor_ventas)); ?></span><span id="id_read_off_asesor_ventas" class="css_read_off_asesor_ventas<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_asesor_ventas; ?>">
 <input class="sc-js-input scFormObjectOdd css_asesor_ventas_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_asesor_ventas" type=text name="asesor_ventas" value="<?php echo $this->form_encode_input($asesor_ventas) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=1"; } ?> alt="{datatype: 'integer', maxLength: 1, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['asesor_ventas']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['asesor_ventas']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['asesor_ventas']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_asesor_ventas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_asesor_ventas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_asesor_ventas_dumb = ('' == $sStyleHidden_asesor_ventas) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_asesor_ventas_dumb" style="<?php echo $sStyleHidden_asesor_ventas_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf5\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Descuentos pronto pago<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['desctod']))
    {
        $this->nm_new_label['desctod'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $desctod = $this->desctod;
   $sStyleHidden_desctod = '';
   if (isset($this->nmgp_cmp_hidden['desctod']) && $this->nmgp_cmp_hidden['desctod'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['desctod']);
       $sStyleHidden_desctod = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_desctod = 'display: none;';
   $sStyleReadInp_desctod = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['desctod']) && $this->nmgp_cmp_readonly['desctod'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['desctod']);
       $sStyleReadLab_desctod = '';
       $sStyleReadInp_desctod = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['desctod']) && $this->nmgp_cmp_hidden['desctod'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="desctod" value="<?php echo $this->form_encode_input($desctod) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_desctod_line" id="hidden_field_data_desctod" style="<?php echo $sStyleHidden_desctod; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_desctod_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_desctod_label" style=""><span id="id_label_desctod"><?php echo $this->nm_new_label['desctod']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_desctod'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_desctod'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_desctod'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_qtd_reg'] = '10';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['embutida_parms'] = "NM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['foreign_key']['id_prove'] = $this->nmgp_dados_form['idproveedores'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['where_filter'] = "id_prove = " . $this->nmgp_dados_form['idproveedores'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['where_detal']  = "id_prove = " . $this->nmgp_dados_form['idproveedores'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_suppliers_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_suppliers_mob_empty.htm' : $this->Ini->link_form_proveedores_prontopago_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init'] ]['form_proveedores_prontopago'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_desctod']) && 'nmsc_iframe_liga_form_proveedores_prontopago_mob' != $this->Ini->sc_lig_target['C_@scinf_desctod'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_desctod'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['form_proveedores_prontopago_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_desctod'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_form_proveedores_prontopago_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="100" width="100%" name="nmsc_iframe_liga_form_proveedores_prontopago_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_desctod_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_desctod_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_desctod_dumb = ('' == $sStyleHidden_desctod) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_desctod_dumb" style="<?php echo $sStyleHidden_desctod_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf6\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Cuentas Bancarias<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['cuentas']))
    {
        $this->nm_new_label['cuentas'] = "";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cuentas = $this->cuentas;
   $sStyleHidden_cuentas = '';
   if (isset($this->nmgp_cmp_hidden['cuentas']) && $this->nmgp_cmp_hidden['cuentas'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cuentas']);
       $sStyleHidden_cuentas = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cuentas = 'display: none;';
   $sStyleReadInp_cuentas = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cuentas']) && $this->nmgp_cmp_readonly['cuentas'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cuentas']);
       $sStyleReadLab_cuentas = '';
       $sStyleReadInp_cuentas = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cuentas']) && $this->nmgp_cmp_hidden['cuentas'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="cuentas" value="<?php echo $this->form_encode_input($cuentas) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cuentas_line" id="hidden_field_data_cuentas" style="<?php echo $sStyleHidden_cuentas; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td width="100%" class="scFormDataFontOdd css_cuentas_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cuentas_label" style=""><span id="id_label_cuentas"><?php echo $this->nm_new_label['cuentas']; ?></span></span><br>
<?php
 if (isset($_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas'] ]) && '' != $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas'] ]) {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] = $_SESSION['scriptcase']['dashboard_scinit'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] ][ $this->Ini->sc_lig_target['C_@scinf_cuentas'] ];
 }
 else {
     $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] = $this->Ini->sc_page;
 }
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_proc']  = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_form']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_call']  = true;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_multi'] = false;
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_form_insert'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_form_update'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_form_delete'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_form_btn_nav'] = 'off';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_grid_edit'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_grid_edit_link'] = 'on';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_qtd_reg'] = '5';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_liga_tp_pag'] = 'parcial';
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['embutida_parms'] = "cta_prov*scin2*scoutNM_btn_insert*scinS*scoutNM_btn_update*scinS*scoutNM_btn_delete*scinS*scoutNM_btn_navega*scinN*scout";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['foreign_key']['id_provee'] = $this->nmgp_dados_form['idproveedores'];
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['where_filter'] = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
 $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['where_detal']  = "id_provee = " . $this->nmgp_dados_form['idproveedores'] . "";
 if ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['form_suppliers_mob']['total'] < 0)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob']['where_filter'] = "1 <> 1";
 }
 $sDetailSrc = ('novo' == $this->nmgp_opcao) ? 'form_suppliers_mob_empty.htm' : $this->Ini->link_cuentas_bancarias_proveedor_mob_edit . '?script_case_init=' . $this->form_encode_input($this->Ini->sc_page) . '&script_case_detail=Y&sc_ifr_height=300';
 foreach ($_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor_mob'] as $i => $v)
 {
     $_SESSION['sc_session'][ $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init'] ]['cuentas_bancarias_proveedor'][$i] = $v;
 }
if (isset($this->Ini->sc_lig_target['C_@scinf_cuentas']) && 'nmsc_iframe_liga_cuentas_bancarias_proveedor_mob' != $this->Ini->sc_lig_target['C_@scinf_cuentas'])
{
    if ('novo' != $this->nmgp_opcao)
    {
        $sDetailSrc .= '&under_dashboard=1&dashboard_app=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['dashboard_app'] . '&own_widget=' . $this->Ini->sc_lig_target['C_@scinf_cuentas'] . '&parent_widget=' . $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['dashboard_info']['own_widget'];
        $sDetailSrc  = $this->addUrlParam($sDetailSrc, 'script_case_init', $_SESSION['sc_session'][$this->Ini->sc_page]['form_suppliers_mob']['cuentas_bancarias_proveedor_mob_script_case_init']);
    }
?>
<script type="text/javascript">
$(function() {
    scOpenMasterDetail("<?php echo $this->Ini->sc_lig_target['C_@scinf_cuentas'] ?>", "<?php echo $sDetailSrc; ?>");
});
</script>
<?php
}
else
{
?>
<iframe border="0" id="nmsc_iframe_liga_cuentas_bancarias_proveedor_mob"  marginWidth="0" marginHeight="0" frameborder="0" valign="top" height="300" width="1000" name="nmsc_iframe_liga_cuentas_bancarias_proveedor_mob"  scrolling="auto" src="<?php echo $sDetailSrc; ?>"></iframe>
<?php
}
?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cuentas_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cuentas_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
