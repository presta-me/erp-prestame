<div id="analisis_accidentes_form1" style='<?php echo ($this->tabCssClass["analisis_accidentes_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_3"><!-- bloco_c -->
<?php
   if (!isset($this->nmgp_cmp_hidden['id_accidente']))
   {
       $this->nmgp_cmp_hidden['id_accidente'] = 'off';
   }
   if (!isset($this->nmgp_cmp_hidden['id_trabajador']))
   {
       $this->nmgp_cmp_hidden['id_trabajador'] = 'off';
   }
?>
<TABLE align="center" id="hidden_bloco_3" class="scFormTable" width="100%" style="height: 100%;"><?php
           if ('novo' != $this->nmgp_opcao && !isset($this->nmgp_cmp_readonly['id_accidente']))
           {
               $this->nmgp_cmp_readonly['id_accidente'] = 'on';
           }
?>
   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf3\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Causas Básicas<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php $sStyleHidden_observaciones_dumb = ('' == $sStyleHidden_observaciones) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_observaciones_dumb" style="<?php echo $sStyleHidden_observaciones_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['factores_personales']))
   {
       $this->nm_new_label['factores_personales'] = "Factores Personales";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factores_personales = $this->factores_personales;
   $sStyleHidden_factores_personales = '';
   if (isset($this->nmgp_cmp_hidden['factores_personales']) && $this->nmgp_cmp_hidden['factores_personales'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factores_personales']);
       $sStyleHidden_factores_personales = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factores_personales = 'display: none;';
   $sStyleReadInp_factores_personales = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factores_personales']) && $this->nmgp_cmp_readonly['factores_personales'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factores_personales']);
       $sStyleReadLab_factores_personales = '';
       $sStyleReadInp_factores_personales = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factores_personales']) && $this->nmgp_cmp_hidden['factores_personales'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factores_personales" value="<?php echo $this->form_encode_input($this->factores_personales) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factores_personales_line" id="hidden_field_data_factores_personales" style="<?php echo $sStyleHidden_factores_personales; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factores_personales_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factores_personales_label"><span id="id_label_factores_personales"><?php echo $this->nm_new_label['factores_personales']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factores_personales"]) &&  $this->nmgp_cmp_readonly["factores_personales"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_factper, factoresper  FROM factores_personales  ORDER BY factoresper";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'][] = $rs->fields[0];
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
   $factores_personales_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factores_personales_1))
          {
              foreach ($this->factores_personales_1 as $tmp_factores_personales)
              {
                  if (trim($tmp_factores_personales) === trim($cadaselect[1])) { $factores_personales_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factores_personales) === trim($cadaselect[1])) { $factores_personales_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="factores_personales" value="<?php echo $this->form_encode_input($factores_personales) . "\">" . $factores_personales_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_factores_personales();
   $x = 0 ; 
   $factores_personales_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factores_personales_1))
          {
              foreach ($this->factores_personales_1 as $tmp_factores_personales)
              {
                  if (trim($tmp_factores_personales) === trim($cadaselect[1])) { $factores_personales_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factores_personales) === trim($cadaselect[1])) { $factores_personales_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($factores_personales_look))
          {
              $factores_personales_look = $this->factores_personales;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_factores_personales\" class=\"css_factores_personales_line\" style=\"" .  $sStyleReadLab_factores_personales . "\">" . $this->form_encode_input($factores_personales_look) . "</span><span id=\"id_read_off_factores_personales\" style=\"" . $sStyleReadInp_factores_personales . "\">";
   echo " <span id=\"idAjaxSelect_factores_personales\"><select class=\"sc-js-input scFormObjectOdd css_factores_personales_obj\" style=\"\" id=\"id_sc_field_factores_personales\" name=\"factores_personales\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_personales'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->factores_personales) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->factores_personales)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factores_personales_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factores_personales_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['comentarios1']))
    {
        $this->nm_new_label['comentarios1'] = "Comentarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comentarios1 = $this->comentarios1;
   $sStyleHidden_comentarios1 = '';
   if (isset($this->nmgp_cmp_hidden['comentarios1']) && $this->nmgp_cmp_hidden['comentarios1'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comentarios1']);
       $sStyleHidden_comentarios1 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comentarios1 = 'display: none;';
   $sStyleReadInp_comentarios1 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comentarios1']) && $this->nmgp_cmp_readonly['comentarios1'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comentarios1']);
       $sStyleReadLab_comentarios1 = '';
       $sStyleReadInp_comentarios1 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comentarios1']) && $this->nmgp_cmp_hidden['comentarios1'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comentarios1" value="<?php echo $this->form_encode_input($comentarios1) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comentarios1_line" id="hidden_field_data_comentarios1" style="<?php echo $sStyleHidden_comentarios1; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comentarios1_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comentarios1_label"><span id="id_label_comentarios1"><?php echo $this->nm_new_label['comentarios1']; ?></span></span><br>
<?php
$comentarios1_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($comentarios1));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comentarios1"]) &&  $this->nmgp_cmp_readonly["comentarios1"] == "on") { 

 ?>
<input type="hidden" name="comentarios1" value="<?php echo $this->form_encode_input($comentarios1) . "\">" . $comentarios1_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_comentarios1" class="sc-ui-readonly-comentarios1 css_comentarios1_line" style="<?php echo $sStyleReadLab_comentarios1; ?>"><?php echo $this->form_encode_input($comentarios1_val); ?></span><span id="id_read_off_comentarios1" style="white-space: nowrap;<?php echo $sStyleReadInp_comentarios1; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_comentarios1_obj" style="white-space: pre-wrap;" name="comentarios1" id="id_sc_field_comentarios1" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $comentarios1; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comentarios1_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comentarios1_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_factores_personales_dumb = ('' == $sStyleHidden_factores_personales) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_factores_personales_dumb" style="<?php echo $sStyleHidden_factores_personales_dumb; ?>"></TD>
<?php $sStyleHidden_comentarios1_dumb = ('' == $sStyleHidden_comentarios1) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_comentarios1_dumb" style="<?php echo $sStyleHidden_comentarios1_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['factores_trabajo']))
   {
       $this->nm_new_label['factores_trabajo'] = "Factores Trabajo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $factores_trabajo = $this->factores_trabajo;
   $sStyleHidden_factores_trabajo = '';
   if (isset($this->nmgp_cmp_hidden['factores_trabajo']) && $this->nmgp_cmp_hidden['factores_trabajo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['factores_trabajo']);
       $sStyleHidden_factores_trabajo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_factores_trabajo = 'display: none;';
   $sStyleReadInp_factores_trabajo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['factores_trabajo']) && $this->nmgp_cmp_readonly['factores_trabajo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['factores_trabajo']);
       $sStyleReadLab_factores_trabajo = '';
       $sStyleReadInp_factores_trabajo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['factores_trabajo']) && $this->nmgp_cmp_hidden['factores_trabajo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="factores_trabajo" value="<?php echo $this->form_encode_input($this->factores_trabajo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_factores_trabajo_line" id="hidden_field_data_factores_trabajo" style="<?php echo $sStyleHidden_factores_trabajo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_factores_trabajo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_factores_trabajo_label"><span id="id_label_factores_trabajo"><?php echo $this->nm_new_label['factores_trabajo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["factores_trabajo"]) &&  $this->nmgp_cmp_readonly["factores_trabajo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_facttra, factorestra  FROM factores_trabajo  ORDER BY factorestra";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'][] = $rs->fields[0];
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
   $factores_trabajo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factores_trabajo_1))
          {
              foreach ($this->factores_trabajo_1 as $tmp_factores_trabajo)
              {
                  if (trim($tmp_factores_trabajo) === trim($cadaselect[1])) { $factores_trabajo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factores_trabajo) === trim($cadaselect[1])) { $factores_trabajo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="factores_trabajo" value="<?php echo $this->form_encode_input($factores_trabajo) . "\">" . $factores_trabajo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_factores_trabajo();
   $x = 0 ; 
   $factores_trabajo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->factores_trabajo_1))
          {
              foreach ($this->factores_trabajo_1 as $tmp_factores_trabajo)
              {
                  if (trim($tmp_factores_trabajo) === trim($cadaselect[1])) { $factores_trabajo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->factores_trabajo) === trim($cadaselect[1])) { $factores_trabajo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($factores_trabajo_look))
          {
              $factores_trabajo_look = $this->factores_trabajo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_factores_trabajo\" class=\"css_factores_trabajo_line\" style=\"" .  $sStyleReadLab_factores_trabajo . "\">" . $this->form_encode_input($factores_trabajo_look) . "</span><span id=\"id_read_off_factores_trabajo\" style=\"" . $sStyleReadInp_factores_trabajo . "\">";
   echo " <span id=\"idAjaxSelect_factores_trabajo\"><select class=\"sc-js-input scFormObjectOdd css_factores_trabajo_obj\" style=\"\" id=\"id_sc_field_factores_trabajo\" name=\"factores_trabajo\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_factores_trabajo'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->factores_trabajo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->factores_trabajo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_factores_trabajo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_factores_trabajo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['comentarios2']))
    {
        $this->nm_new_label['comentarios2'] = "Comentarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comentarios2 = $this->comentarios2;
   $sStyleHidden_comentarios2 = '';
   if (isset($this->nmgp_cmp_hidden['comentarios2']) && $this->nmgp_cmp_hidden['comentarios2'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comentarios2']);
       $sStyleHidden_comentarios2 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comentarios2 = 'display: none;';
   $sStyleReadInp_comentarios2 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comentarios2']) && $this->nmgp_cmp_readonly['comentarios2'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comentarios2']);
       $sStyleReadLab_comentarios2 = '';
       $sStyleReadInp_comentarios2 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comentarios2']) && $this->nmgp_cmp_hidden['comentarios2'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comentarios2" value="<?php echo $this->form_encode_input($comentarios2) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comentarios2_line" id="hidden_field_data_comentarios2" style="<?php echo $sStyleHidden_comentarios2; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comentarios2_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comentarios2_label"><span id="id_label_comentarios2"><?php echo $this->nm_new_label['comentarios2']; ?></span></span><br>
<?php
$comentarios2_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($comentarios2));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comentarios2"]) &&  $this->nmgp_cmp_readonly["comentarios2"] == "on") { 

 ?>
<input type="hidden" name="comentarios2" value="<?php echo $this->form_encode_input($comentarios2) . "\">" . $comentarios2_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_comentarios2" class="sc-ui-readonly-comentarios2 css_comentarios2_line" style="<?php echo $sStyleReadLab_comentarios2; ?>"><?php echo $this->form_encode_input($comentarios2_val); ?></span><span id="id_read_off_comentarios2" style="white-space: nowrap;<?php echo $sStyleReadInp_comentarios2; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_comentarios2_obj" style="white-space: pre-wrap;" name="comentarios2" id="id_sc_field_comentarios2" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $comentarios2; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comentarios2_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comentarios2_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_factores_trabajo_dumb = ('' == $sStyleHidden_factores_trabajo) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_factores_trabajo_dumb" style="<?php echo $sStyleHidden_factores_trabajo_dumb; ?>"></TD>
<?php $sStyleHidden_comentarios2_dumb = ('' == $sStyleHidden_comentarios2) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_comentarios2_dumb" style="<?php echo $sStyleHidden_comentarios2_dumb; ?>"></TD>
   </tr>
<?php $sc_hidden_no = 1; ?>
</TABLE></div><!-- bloco_f -->
   </td>
   </tr></table>
   <a name="bloco_4"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_4"><!-- bloco_c -->
<TABLE align="center" id="hidden_bloco_4" class="scFormTable" width="100%" style="height: 100%;">   <tr>


    <TD colspan="2" height="20" class="scFormBlock">
     <TABLE style="padding: 0px; spacing: 0px; border-width: 0px;" width="100%" height="100%">
      <TR>
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf4\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Causas Inmediatas<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['actos_inseguros']))
   {
       $this->nm_new_label['actos_inseguros'] = "Actos Inseguros";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $actos_inseguros = $this->actos_inseguros;
   $sStyleHidden_actos_inseguros = '';
   if (isset($this->nmgp_cmp_hidden['actos_inseguros']) && $this->nmgp_cmp_hidden['actos_inseguros'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['actos_inseguros']);
       $sStyleHidden_actos_inseguros = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_actos_inseguros = 'display: none;';
   $sStyleReadInp_actos_inseguros = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['actos_inseguros']) && $this->nmgp_cmp_readonly['actos_inseguros'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['actos_inseguros']);
       $sStyleReadLab_actos_inseguros = '';
       $sStyleReadInp_actos_inseguros = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['actos_inseguros']) && $this->nmgp_cmp_hidden['actos_inseguros'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="actos_inseguros" value="<?php echo $this->form_encode_input($this->actos_inseguros) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_actos_inseguros_line" id="hidden_field_data_actos_inseguros" style="<?php echo $sStyleHidden_actos_inseguros; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_actos_inseguros_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_actos_inseguros_label"><span id="id_label_actos_inseguros"><?php echo $this->nm_new_label['actos_inseguros']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["actos_inseguros"]) &&  $this->nmgp_cmp_readonly["actos_inseguros"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_actoinseg, actoinseg  FROM acto_inseguro  ORDER BY actoinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'][] = $rs->fields[0];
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
   $actos_inseguros_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->actos_inseguros_1))
          {
              foreach ($this->actos_inseguros_1 as $tmp_actos_inseguros)
              {
                  if (trim($tmp_actos_inseguros) === trim($cadaselect[1])) { $actos_inseguros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->actos_inseguros) === trim($cadaselect[1])) { $actos_inseguros_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="actos_inseguros" value="<?php echo $this->form_encode_input($actos_inseguros) . "\">" . $actos_inseguros_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_actos_inseguros();
   $x = 0 ; 
   $actos_inseguros_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->actos_inseguros_1))
          {
              foreach ($this->actos_inseguros_1 as $tmp_actos_inseguros)
              {
                  if (trim($tmp_actos_inseguros) === trim($cadaselect[1])) { $actos_inseguros_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->actos_inseguros) === trim($cadaselect[1])) { $actos_inseguros_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($actos_inseguros_look))
          {
              $actos_inseguros_look = $this->actos_inseguros;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_actos_inseguros\" class=\"css_actos_inseguros_line\" style=\"" .  $sStyleReadLab_actos_inseguros . "\">" . $this->form_encode_input($actos_inseguros_look) . "</span><span id=\"id_read_off_actos_inseguros\" style=\"" . $sStyleReadInp_actos_inseguros . "\">";
   echo " <span id=\"idAjaxSelect_actos_inseguros\"><select class=\"sc-js-input scFormObjectOdd css_actos_inseguros_obj\" style=\"\" id=\"id_sc_field_actos_inseguros\" name=\"actos_inseguros\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_actos_inseguros'][] = ''; 
   echo "  <option value=\"\"></option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->actos_inseguros) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->actos_inseguros)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_actos_inseguros_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_actos_inseguros_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['comentarios3']))
    {
        $this->nm_new_label['comentarios3'] = "Comentarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comentarios3 = $this->comentarios3;
   $sStyleHidden_comentarios3 = '';
   if (isset($this->nmgp_cmp_hidden['comentarios3']) && $this->nmgp_cmp_hidden['comentarios3'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comentarios3']);
       $sStyleHidden_comentarios3 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comentarios3 = 'display: none;';
   $sStyleReadInp_comentarios3 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comentarios3']) && $this->nmgp_cmp_readonly['comentarios3'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comentarios3']);
       $sStyleReadLab_comentarios3 = '';
       $sStyleReadInp_comentarios3 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comentarios3']) && $this->nmgp_cmp_hidden['comentarios3'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comentarios3" value="<?php echo $this->form_encode_input($comentarios3) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comentarios3_line" id="hidden_field_data_comentarios3" style="<?php echo $sStyleHidden_comentarios3; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comentarios3_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comentarios3_label"><span id="id_label_comentarios3"><?php echo $this->nm_new_label['comentarios3']; ?></span></span><br>
<?php
$comentarios3_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($comentarios3));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comentarios3"]) &&  $this->nmgp_cmp_readonly["comentarios3"] == "on") { 

 ?>
<input type="hidden" name="comentarios3" value="<?php echo $this->form_encode_input($comentarios3) . "\">" . $comentarios3_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_comentarios3" class="sc-ui-readonly-comentarios3 css_comentarios3_line" style="<?php echo $sStyleReadLab_comentarios3; ?>"><?php echo $this->form_encode_input($comentarios3_val); ?></span><span id="id_read_off_comentarios3" style="white-space: nowrap;<?php echo $sStyleReadInp_comentarios3; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_comentarios3_obj" style="white-space: pre-wrap;" name="comentarios3" id="id_sc_field_comentarios3" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $comentarios3; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comentarios3_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comentarios3_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php $sStyleHidden_actos_inseguros_dumb = ('' == $sStyleHidden_actos_inseguros) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_actos_inseguros_dumb" style="<?php echo $sStyleHidden_actos_inseguros_dumb; ?>"></TD>
<?php $sStyleHidden_comentarios3_dumb = ('' == $sStyleHidden_comentarios3) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_comentarios3_dumb" style="<?php echo $sStyleHidden_comentarios3_dumb; ?>"></TD>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['condicion_insegura']))
   {
       $this->nm_new_label['condicion_insegura'] = "Condicion Insegura";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $condicion_insegura = $this->condicion_insegura;
   $sStyleHidden_condicion_insegura = '';
   if (isset($this->nmgp_cmp_hidden['condicion_insegura']) && $this->nmgp_cmp_hidden['condicion_insegura'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['condicion_insegura']);
       $sStyleHidden_condicion_insegura = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_condicion_insegura = 'display: none;';
   $sStyleReadInp_condicion_insegura = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['condicion_insegura']) && $this->nmgp_cmp_readonly['condicion_insegura'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['condicion_insegura']);
       $sStyleReadLab_condicion_insegura = '';
       $sStyleReadInp_condicion_insegura = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['condicion_insegura']) && $this->nmgp_cmp_hidden['condicion_insegura'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="condicion_insegura" value="<?php echo $this->form_encode_input($this->condicion_insegura) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_condicion_insegura_line" id="hidden_field_data_condicion_insegura" style="<?php echo $sStyleHidden_condicion_insegura; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_condicion_insegura_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_condicion_insegura_label"><span id="id_label_condicion_insegura"><?php echo $this->nm_new_label['condicion_insegura']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["condicion_insegura"]) &&  $this->nmgp_cmp_readonly["condicion_insegura"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura'] = array(); 
    }

   $old_value_id_accidente = $this->id_accidente;
   $old_value_id_trabajador = $this->id_trabajador;
   $old_value_fecha_investigacion = $this->fecha_investigacion;
   $old_value_fecha_ini_incap = $this->fecha_ini_incap;
   $old_value_fecha_fin_incap = $this->fecha_fin_incap;
   $old_value_dias_perdidos = $this->dias_perdidos;
   $old_value_costo_productivo = $this->costo_productivo;
   $old_value_costo_gastos = $this->costo_gastos;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_id_accidente = $this->id_accidente;
   $unformatted_value_id_trabajador = $this->id_trabajador;
   $unformatted_value_fecha_investigacion = $this->fecha_investigacion;
   $unformatted_value_fecha_ini_incap = $this->fecha_ini_incap;
   $unformatted_value_fecha_fin_incap = $this->fecha_fin_incap;
   $unformatted_value_dias_perdidos = $this->dias_perdidos;
   $unformatted_value_costo_productivo = $this->costo_productivo;
   $unformatted_value_costo_gastos = $this->costo_gastos;

   $nm_comando = "SELECT id_condinseg, condinseg  FROM condicion_inseg  ORDER BY condinseg";

   $this->id_accidente = $old_value_id_accidente;
   $this->id_trabajador = $old_value_id_trabajador;
   $this->fecha_investigacion = $old_value_fecha_investigacion;
   $this->fecha_ini_incap = $old_value_fecha_ini_incap;
   $this->fecha_fin_incap = $old_value_fecha_fin_incap;
   $this->dias_perdidos = $old_value_dias_perdidos;
   $this->costo_productivo = $old_value_costo_productivo;
   $this->costo_gastos = $old_value_costo_gastos;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['analisis_accidentes']['Lookup_condicion_insegura'][] = $rs->fields[0];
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
   $condicion_insegura_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->condicion_insegura_1))
          {
              foreach ($this->condicion_insegura_1 as $tmp_condicion_insegura)
              {
                  if (trim($tmp_condicion_insegura) === trim($cadaselect[1])) { $condicion_insegura_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->condicion_insegura) === trim($cadaselect[1])) { $condicion_insegura_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="condicion_insegura" value="<?php echo $this->form_encode_input($condicion_insegura) . "\">" . $condicion_insegura_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_condicion_insegura();
   $x = 0 ; 
   $condicion_insegura_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->condicion_insegura_1))
          {
              foreach ($this->condicion_insegura_1 as $tmp_condicion_insegura)
              {
                  if (trim($tmp_condicion_insegura) === trim($cadaselect[1])) { $condicion_insegura_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->condicion_insegura) === trim($cadaselect[1])) { $condicion_insegura_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($condicion_insegura_look))
          {
              $condicion_insegura_look = $this->condicion_insegura;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_condicion_insegura\" class=\"css_condicion_insegura_line\" style=\"" .  $sStyleReadLab_condicion_insegura . "\">" . $this->form_encode_input($condicion_insegura_look) . "</span><span id=\"id_read_off_condicion_insegura\" style=\"" . $sStyleReadInp_condicion_insegura . "\">";
   echo " <span id=\"idAjaxSelect_condicion_insegura\"><select class=\"sc-js-input scFormObjectOdd css_condicion_insegura_obj\" style=\"\" id=\"id_sc_field_condicion_insegura\" name=\"condicion_insegura\" size=\"1\" alt=\"{type: 'select', enterTab: false}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->condicion_insegura) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->condicion_insegura)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_condicion_insegura_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_condicion_insegura_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>

   <?php
    if (!isset($this->nm_new_label['comentarios4']))
    {
        $this->nm_new_label['comentarios4'] = "Comentarios";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $comentarios4 = $this->comentarios4;
   $sStyleHidden_comentarios4 = '';
   if (isset($this->nmgp_cmp_hidden['comentarios4']) && $this->nmgp_cmp_hidden['comentarios4'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['comentarios4']);
       $sStyleHidden_comentarios4 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_comentarios4 = 'display: none;';
   $sStyleReadInp_comentarios4 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['comentarios4']) && $this->nmgp_cmp_readonly['comentarios4'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['comentarios4']);
       $sStyleReadLab_comentarios4 = '';
       $sStyleReadInp_comentarios4 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['comentarios4']) && $this->nmgp_cmp_hidden['comentarios4'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="comentarios4" value="<?php echo $this->form_encode_input($comentarios4) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_comentarios4_line" id="hidden_field_data_comentarios4" style="<?php echo $sStyleHidden_comentarios4; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_comentarios4_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_comentarios4_label"><span id="id_label_comentarios4"><?php echo $this->nm_new_label['comentarios4']; ?></span></span><br>
<?php
$comentarios4_val = str_replace('<br />', '__SC_BREAK_LINE__', nl2br($comentarios4));

?>

<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["comentarios4"]) &&  $this->nmgp_cmp_readonly["comentarios4"] == "on") { 

 ?>
<input type="hidden" name="comentarios4" value="<?php echo $this->form_encode_input($comentarios4) . "\">" . $comentarios4_val . ""; ?>
<?php } else { ?>
<span id="id_read_on_comentarios4" class="sc-ui-readonly-comentarios4 css_comentarios4_line" style="<?php echo $sStyleReadLab_comentarios4; ?>"><?php echo $this->form_encode_input($comentarios4_val); ?></span><span id="id_read_off_comentarios4" style="white-space: nowrap;<?php echo $sStyleReadInp_comentarios4; ?>">
 <textarea  class="sc-js-input scFormObjectOdd css_comentarios4_obj" style="white-space: pre-wrap;" name="comentarios4" id="id_sc_field_comentarios4" rows="2" cols="50"
 alt="{datatype: 'text', maxLength: 32767, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: false, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php echo $comentarios4; ?>
</textarea>
</span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_comentarios4_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_comentarios4_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
