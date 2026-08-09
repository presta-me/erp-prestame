<div id="form_empleados_mob_form1" style='<?php echo ($this->tabCssClass["form_empleados_mob_form1"]['class'] == 'scTabInactive' ? 'display: none; width: 1px; height: 0px; overflow: scroll' : ''); ?>'>
<?php $sc_hidden_no = 1; $sc_hidden_yes = 0; ?>
   <a name="bloco_0"></a>
   <table width="100%" height="100%" cellpadding="0" cellspacing=0><tr valign="top"><td width="100%" height="">
<div id="div_hidden_bloco_6"><!-- bloco_c -->
<?php
?>
<TABLE align="center" id="hidden_bloco_6" class="scFormTable<?php echo $this->classes_100perc_fields['table'] ?>" width="100%" style="height: 100%;"><?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fecha_ing']))
    {
        $this->nm_new_label['fecha_ing'] = "Fecha de Inicio Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fecha_ing = $this->fecha_ing;
   $sStyleHidden_fecha_ing = '';
   if (isset($this->nmgp_cmp_hidden['fecha_ing']) && $this->nmgp_cmp_hidden['fecha_ing'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fecha_ing']);
       $sStyleHidden_fecha_ing = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fecha_ing = 'display: none;';
   $sStyleReadInp_fecha_ing = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fecha_ing']) && $this->nmgp_cmp_readonly['fecha_ing'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fecha_ing']);
       $sStyleReadLab_fecha_ing = '';
       $sStyleReadInp_fecha_ing = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fecha_ing']) && $this->nmgp_cmp_hidden['fecha_ing'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fecha_ing" value="<?php echo $this->form_encode_input($fecha_ing) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fecha_ing_line" id="hidden_field_data_fecha_ing" style="<?php echo $sStyleHidden_fecha_ing; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fecha_ing_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fecha_ing_label" style=""><span id="id_label_fecha_ing"><?php echo $this->nm_new_label['fecha_ing']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['fecha_ing']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['fecha_ing'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fecha_ing"]) &&  $this->nmgp_cmp_readonly["fecha_ing"] == "on") { 

 ?>
<input type="hidden" name="fecha_ing" value="<?php echo $this->form_encode_input($fecha_ing) . "\">" . $fecha_ing . ""; ?>
<?php } else { ?>
<span id="id_read_on_fecha_ing" class="sc-ui-readonly-fecha_ing css_fecha_ing_line" style="<?php echo $sStyleReadLab_fecha_ing; ?>"><?php echo $this->form_format_readonly("fecha_ing", $this->form_encode_input($fecha_ing)); ?></span><span id="id_read_off_fecha_ing" class="css_read_off_fecha_ing<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fecha_ing; ?>"><?php
$tmp_form_data = $this->field_config['fecha_ing']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fecha_ing_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fecha_ing" type=text name="fecha_ing" value="<?php echo $this->form_encode_input($fecha_ing) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fecha_ing']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fecha_ing']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
<span class="scFormDataHelpOdd" style="display: block"><?php echo $tmp_form_data; ?></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fecha_ing_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fecha_ing_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechafin']))
    {
        $this->nm_new_label['fechafin'] = "Fecha Finalización Contrato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechafin = $this->fechafin;
   $sStyleHidden_fechafin = '';
   if (isset($this->nmgp_cmp_hidden['fechafin']) && $this->nmgp_cmp_hidden['fechafin'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechafin']);
       $sStyleHidden_fechafin = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechafin = 'display: none;';
   $sStyleReadInp_fechafin = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechafin']) && $this->nmgp_cmp_readonly['fechafin'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechafin']);
       $sStyleReadLab_fechafin = '';
       $sStyleReadInp_fechafin = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechafin']) && $this->nmgp_cmp_hidden['fechafin'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechafin" value="<?php echo $this->form_encode_input($fechafin) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechafin_line" id="hidden_field_data_fechafin" style="<?php echo $sStyleHidden_fechafin; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechafin_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechafin_label" style=""><span id="id_label_fechafin"><?php echo $this->nm_new_label['fechafin']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechafin"]) &&  $this->nmgp_cmp_readonly["fechafin"] == "on") { 

 ?>
<input type="hidden" name="fechafin" value="<?php echo $this->form_encode_input($fechafin) . "\">" . $fechafin . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechafin" class="sc-ui-readonly-fechafin css_fechafin_line" style="<?php echo $sStyleReadLab_fechafin; ?>"><?php echo $this->form_format_readonly("fechafin", $this->form_encode_input($fechafin)); ?></span><span id="id_read_off_fechafin" class="css_read_off_fechafin<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechafin; ?>"><?php
$tmp_form_data = $this->field_config['fechafin']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechafin_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechafin" type=text name="fechafin" value="<?php echo $this->form_encode_input($fechafin) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechafin']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechafin']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
</span><?php } ?>
<span class="scFormDataHelpOdd" style="display: block"><?php echo $tmp_form_data; ?></span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechafin_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechafin_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipocont']))
   {
       $this->nm_new_label['tipocont'] = "Modalidad de Contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipocont = $this->tipocont;
   $sStyleHidden_tipocont = '';
   if (isset($this->nmgp_cmp_hidden['tipocont']) && $this->nmgp_cmp_hidden['tipocont'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipocont']);
       $sStyleHidden_tipocont = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipocont = 'display: none;';
   $sStyleReadInp_tipocont = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipocont']) && $this->nmgp_cmp_readonly['tipocont'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipocont']);
       $sStyleReadLab_tipocont = '';
       $sStyleReadInp_tipocont = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipocont']) && $this->nmgp_cmp_hidden['tipocont'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipocont" value="<?php echo $this->form_encode_input($this->tipocont) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipocont_line" id="hidden_field_data_tipocont" style="<?php echo $sStyleHidden_tipocont; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipocont_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipocont_label" style=""><span id="id_label_tipocont"><?php echo $this->nm_new_label['tipocont']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipocont']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipocont'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipocont"]) &&  $this->nmgp_cmp_readonly["tipocont"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM rh_tipo_contrato  ORDER BY descripcion";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'][] = $rs->fields[0];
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
   $tipocont_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipocont_1))
          {
              foreach ($this->tipocont_1 as $tmp_tipocont)
              {
                  if (trim($tmp_tipocont) === trim($cadaselect[1])) { $tipocont_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipocont) === trim($cadaselect[1])) { $tipocont_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipocont" value="<?php echo $this->form_encode_input($tipocont) . "\">" . $tipocont_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipocont();
   $x = 0 ; 
   $tipocont_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipocont_1))
          {
              foreach ($this->tipocont_1 as $tmp_tipocont)
              {
                  if (trim($tmp_tipocont) === trim($cadaselect[1])) { $tipocont_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipocont) === trim($cadaselect[1])) { $tipocont_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipocont_look))
          {
              $tipocont_look = $this->tipocont;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipocont\" class=\"css_tipocont_line\" style=\"" .  $sStyleReadLab_tipocont . "\">" . $this->form_format_readonly("tipocont", $this->form_encode_input($tipocont_look)) . "</span><span id=\"id_read_off_tipocont\" class=\"css_read_off_tipocont" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipocont . "\">";
   echo " <span id=\"idAjaxSelect_tipocont\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipocont_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipocont\" name=\"tipocont\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocont'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipocont) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipocont)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipocont_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipocont_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_tra_minsalud']))
   {
       $this->nm_new_label['tipo_tra_minsalud'] = "Tipo Trabajador MIN. SALUD";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_tra_minsalud = $this->tipo_tra_minsalud;
   $sStyleHidden_tipo_tra_minsalud = '';
   if (isset($this->nmgp_cmp_hidden['tipo_tra_minsalud']) && $this->nmgp_cmp_hidden['tipo_tra_minsalud'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_tra_minsalud']);
       $sStyleHidden_tipo_tra_minsalud = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_tra_minsalud = 'display: none;';
   $sStyleReadInp_tipo_tra_minsalud = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_tra_minsalud']) && $this->nmgp_cmp_readonly['tipo_tra_minsalud'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_tra_minsalud']);
       $sStyleReadLab_tipo_tra_minsalud = '';
       $sStyleReadInp_tipo_tra_minsalud = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_tra_minsalud']) && $this->nmgp_cmp_hidden['tipo_tra_minsalud'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_tra_minsalud" value="<?php echo $this->form_encode_input($this->tipo_tra_minsalud) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_tra_minsalud_line" id="hidden_field_data_tipo_tra_minsalud" style="<?php echo $sStyleHidden_tipo_tra_minsalud; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_tra_minsalud_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_tra_minsalud_label" style=""><span id="id_label_tipo_tra_minsalud"><?php echo $this->nm_new_label['tipo_tra_minsalud']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_tra_minsalud']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_tra_minsalud'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_tra_minsalud"]) &&  $this->nmgp_cmp_readonly["tipo_tra_minsalud"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT idtipo, nombre  FROM rh_tipo_trabajador  ORDER BY idtipo";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'][] = $rs->fields[0];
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
   $tipo_tra_minsalud_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_tra_minsalud_1))
          {
              foreach ($this->tipo_tra_minsalud_1 as $tmp_tipo_tra_minsalud)
              {
                  if (trim($tmp_tipo_tra_minsalud) === trim($cadaselect[1])) { $tipo_tra_minsalud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_tra_minsalud) === trim($cadaselect[1])) { $tipo_tra_minsalud_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_tra_minsalud" value="<?php echo $this->form_encode_input($tipo_tra_minsalud) . "\">" . $tipo_tra_minsalud_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_tra_minsalud();
   $x = 0 ; 
   $tipo_tra_minsalud_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_tra_minsalud_1))
          {
              foreach ($this->tipo_tra_minsalud_1 as $tmp_tipo_tra_minsalud)
              {
                  if (trim($tmp_tipo_tra_minsalud) === trim($cadaselect[1])) { $tipo_tra_minsalud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_tra_minsalud) === trim($cadaselect[1])) { $tipo_tra_minsalud_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_tra_minsalud_look))
          {
              $tipo_tra_minsalud_look = $this->tipo_tra_minsalud;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_tra_minsalud\" class=\"css_tipo_tra_minsalud_line\" style=\"" .  $sStyleReadLab_tipo_tra_minsalud . "\">" . $this->form_format_readonly("tipo_tra_minsalud", $this->form_encode_input($tipo_tra_minsalud_look)) . "</span><span id=\"id_read_off_tipo_tra_minsalud\" class=\"css_read_off_tipo_tra_minsalud" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_tra_minsalud . "\">";
   echo " <span id=\"idAjaxSelect_tipo_tra_minsalud\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_tra_minsalud_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_tra_minsalud\" name=\"tipo_tra_minsalud\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_tra_minsalud'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_tra_minsalud) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_tra_minsalud)) 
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
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('tipo_tra_minsalud')", "nm_mostra_mens('tipo_tra_minsalud')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_tra_minsalud_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_tra_minsalud_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['subtipo_minsalud']))
   {
       $this->nm_new_label['subtipo_minsalud'] = "Subtipo Minsalud";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $subtipo_minsalud = $this->subtipo_minsalud;
   $sStyleHidden_subtipo_minsalud = '';
   if (isset($this->nmgp_cmp_hidden['subtipo_minsalud']) && $this->nmgp_cmp_hidden['subtipo_minsalud'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['subtipo_minsalud']);
       $sStyleHidden_subtipo_minsalud = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_subtipo_minsalud = 'display: none;';
   $sStyleReadInp_subtipo_minsalud = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['subtipo_minsalud']) && $this->nmgp_cmp_readonly['subtipo_minsalud'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['subtipo_minsalud']);
       $sStyleReadLab_subtipo_minsalud = '';
       $sStyleReadInp_subtipo_minsalud = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['subtipo_minsalud']) && $this->nmgp_cmp_hidden['subtipo_minsalud'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="subtipo_minsalud" value="<?php echo $this->form_encode_input($this->subtipo_minsalud) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_subtipo_minsalud_line" id="hidden_field_data_subtipo_minsalud" style="<?php echo $sStyleHidden_subtipo_minsalud; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_subtipo_minsalud_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_subtipo_minsalud_label" style=""><span id="id_label_subtipo_minsalud"><?php echo $this->nm_new_label['subtipo_minsalud']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["subtipo_minsalud"]) &&  $this->nmgp_cmp_readonly["subtipo_minsalud"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, descripcion  FROM rh_subtipo_min_salud  ORDER BY id";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_subtipo_minsalud'][] = $rs->fields[0];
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
   $subtipo_minsalud_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subtipo_minsalud_1))
          {
              foreach ($this->subtipo_minsalud_1 as $tmp_subtipo_minsalud)
              {
                  if (trim($tmp_subtipo_minsalud) === trim($cadaselect[1])) { $subtipo_minsalud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subtipo_minsalud) === trim($cadaselect[1])) { $subtipo_minsalud_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="subtipo_minsalud" value="<?php echo $this->form_encode_input($subtipo_minsalud) . "\">" . $subtipo_minsalud_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_subtipo_minsalud();
   $x = 0 ; 
   $subtipo_minsalud_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->subtipo_minsalud_1))
          {
              foreach ($this->subtipo_minsalud_1 as $tmp_subtipo_minsalud)
              {
                  if (trim($tmp_subtipo_minsalud) === trim($cadaselect[1])) { $subtipo_minsalud_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->subtipo_minsalud) === trim($cadaselect[1])) { $subtipo_minsalud_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($subtipo_minsalud_look))
          {
              $subtipo_minsalud_look = $this->subtipo_minsalud;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_subtipo_minsalud\" class=\"css_subtipo_minsalud_line\" style=\"" .  $sStyleReadLab_subtipo_minsalud . "\">" . $this->form_format_readonly("subtipo_minsalud", $this->form_encode_input($subtipo_minsalud_look)) . "</span><span id=\"id_read_off_subtipo_minsalud\" class=\"css_read_off_subtipo_minsalud" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_subtipo_minsalud . "\">";
   echo " <span id=\"idAjaxSelect_subtipo_minsalud\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_subtipo_minsalud_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_subtipo_minsalud\" name=\"subtipo_minsalud\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->subtipo_minsalud) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->subtipo_minsalud)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_subtipo_minsalud_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_subtipo_minsalud_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['termino_contrato']))
   {
       $this->nm_new_label['termino_contrato'] = "Tipo  del Contrato";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $termino_contrato = $this->termino_contrato;
   $sStyleHidden_termino_contrato = '';
   if (isset($this->nmgp_cmp_hidden['termino_contrato']) && $this->nmgp_cmp_hidden['termino_contrato'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['termino_contrato']);
       $sStyleHidden_termino_contrato = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_termino_contrato = 'display: none;';
   $sStyleReadInp_termino_contrato = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['termino_contrato']) && $this->nmgp_cmp_readonly['termino_contrato'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['termino_contrato']);
       $sStyleReadLab_termino_contrato = '';
       $sStyleReadInp_termino_contrato = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['termino_contrato']) && $this->nmgp_cmp_hidden['termino_contrato'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="termino_contrato" value="<?php echo $this->form_encode_input($this->termino_contrato) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_termino_contrato_line" id="hidden_field_data_termino_contrato" style="<?php echo $sStyleHidden_termino_contrato; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_termino_contrato_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_termino_contrato_label" style=""><span id="id_label_termino_contrato"><?php echo $this->nm_new_label['termino_contrato']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['termino_contrato']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['termino_contrato'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["termino_contrato"]) &&  $this->nmgp_cmp_readonly["termino_contrato"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_term, descripcion  FROM rh_termino_contrato  ORDER BY descripcion";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_termino_contrato'][] = $rs->fields[0];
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
   $termino_contrato_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->termino_contrato_1))
          {
              foreach ($this->termino_contrato_1 as $tmp_termino_contrato)
              {
                  if (trim($tmp_termino_contrato) === trim($cadaselect[1])) { $termino_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->termino_contrato) === trim($cadaselect[1])) { $termino_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="termino_contrato" value="<?php echo $this->form_encode_input($termino_contrato) . "\">" . $termino_contrato_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_termino_contrato();
   $x = 0 ; 
   $termino_contrato_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->termino_contrato_1))
          {
              foreach ($this->termino_contrato_1 as $tmp_termino_contrato)
              {
                  if (trim($tmp_termino_contrato) === trim($cadaselect[1])) { $termino_contrato_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->termino_contrato) === trim($cadaselect[1])) { $termino_contrato_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($termino_contrato_look))
          {
              $termino_contrato_look = $this->termino_contrato;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_termino_contrato\" class=\"css_termino_contrato_line\" style=\"" .  $sStyleReadLab_termino_contrato . "\">" . $this->form_format_readonly("termino_contrato", $this->form_encode_input($termino_contrato_look)) . "</span><span id=\"id_read_off_termino_contrato\" class=\"css_read_off_termino_contrato" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_termino_contrato . "\">";
   echo " <span id=\"idAjaxSelect_termino_contrato\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_termino_contrato_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_termino_contrato\" name=\"termino_contrato\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->termino_contrato) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->termino_contrato)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_termino_contrato_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_termino_contrato_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['empresa']))
   {
       $this->nm_new_label['empresa'] = "Linea de Negocio";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $empresa = $this->empresa;
   $sStyleHidden_empresa = '';
   if (isset($this->nmgp_cmp_hidden['empresa']) && $this->nmgp_cmp_hidden['empresa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['empresa']);
       $sStyleHidden_empresa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_empresa = 'display: none;';
   $sStyleReadInp_empresa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['empresa']) && $this->nmgp_cmp_readonly['empresa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['empresa']);
       $sStyleReadLab_empresa = '';
       $sStyleReadInp_empresa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['empresa']) && $this->nmgp_cmp_hidden['empresa'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="empresa" value="<?php echo $this->form_encode_input($this->empresa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_empresa_line" id="hidden_field_data_empresa" style="<?php echo $sStyleHidden_empresa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_empresa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_empresa_label" style=""><span id="id_label_empresa"><?php echo $this->nm_new_label['empresa']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['empresa']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['empresa'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["empresa"]) &&  $this->nmgp_cmp_readonly["empresa"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT codigoempresa, nomcomercial  FROM empresa  ORDER BY nomcomercial";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'][] = $rs->fields[0];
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
   $empresa_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->empresa_1))
          {
              foreach ($this->empresa_1 as $tmp_empresa)
              {
                  if (trim($tmp_empresa) === trim($cadaselect[1])) { $empresa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->empresa) === trim($cadaselect[1])) { $empresa_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="empresa" value="<?php echo $this->form_encode_input($empresa) . "\">" . $empresa_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_empresa();
   $x = 0 ; 
   $empresa_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->empresa_1))
          {
              foreach ($this->empresa_1 as $tmp_empresa)
              {
                  if (trim($tmp_empresa) === trim($cadaselect[1])) { $empresa_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->empresa) === trim($cadaselect[1])) { $empresa_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($empresa_look))
          {
              $empresa_look = $this->empresa;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_empresa\" class=\"css_empresa_line\" style=\"" .  $sStyleReadLab_empresa . "\">" . $this->form_format_readonly("empresa", $this->form_encode_input($empresa_look)) . "</span><span id=\"id_read_off_empresa\" class=\"css_read_off_empresa" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_empresa . "\">";
   echo " <span id=\"idAjaxSelect_empresa\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_empresa_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_empresa\" name=\"empresa\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_empresa'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->empresa) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->empresa)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_empresa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_empresa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['ccost']))
   {
       $this->nm_new_label['ccost'] = "Subcentro de costos";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ccost = $this->ccost;
   $sStyleHidden_ccost = '';
   if (isset($this->nmgp_cmp_hidden['ccost']) && $this->nmgp_cmp_hidden['ccost'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ccost']);
       $sStyleHidden_ccost = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ccost = 'display: none;';
   $sStyleReadInp_ccost = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ccost']) && $this->nmgp_cmp_readonly['ccost'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ccost']);
       $sStyleReadLab_ccost = '';
       $sStyleReadInp_ccost = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ccost']) && $this->nmgp_cmp_hidden['ccost'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="ccost" value="<?php echo $this->form_encode_input($this->ccost) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ccost_line" id="hidden_field_data_ccost" style="<?php echo $sStyleHidden_ccost; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ccost_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ccost_label" style=""><span id="id_label_ccost"><?php echo $this->nm_new_label['ccost']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['ccost']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['ccost'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ccost"]) &&  $this->nmgp_cmp_readonly["ccost"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, concat(codigo ,'  ', nombre)  FROM empresa_subcentrocosto  " . $_SESSION['buscar_sub_newb'] . " ORDER BY nombre, codigo";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'][] = $rs->fields[0];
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
   $ccost_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ccost_1))
          {
              foreach ($this->ccost_1 as $tmp_ccost)
              {
                  if (trim($tmp_ccost) === trim($cadaselect[1])) { $ccost_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ccost) === trim($cadaselect[1])) { $ccost_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="ccost" value="<?php echo $this->form_encode_input($ccost) . "\">" . $ccost_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_ccost();
   $x = 0 ; 
   $ccost_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->ccost_1))
          {
              foreach ($this->ccost_1 as $tmp_ccost)
              {
                  if (trim($tmp_ccost) === trim($cadaselect[1])) { $ccost_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->ccost) === trim($cadaselect[1])) { $ccost_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($ccost_look))
          {
              $ccost_look = $this->ccost;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_ccost\" class=\"css_ccost_line\" style=\"" .  $sStyleReadLab_ccost . "\">" . $this->form_format_readonly("ccost", $this->form_encode_input($ccost_look)) . "</span><span id=\"id_read_off_ccost\" class=\"css_read_off_ccost" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_ccost . "\">";
   echo " <span id=\"idAjaxSelect_ccost\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_ccost_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_ccost\" name=\"ccost\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_ccost'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->ccost) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->ccost)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ccost_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ccost_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['cargo']))
   {
       $this->nm_new_label['cargo'] = "Cargo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $cargo = $this->cargo;
   $sStyleHidden_cargo = '';
   if (isset($this->nmgp_cmp_hidden['cargo']) && $this->nmgp_cmp_hidden['cargo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['cargo']);
       $sStyleHidden_cargo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_cargo = 'display: none;';
   $sStyleReadInp_cargo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['cargo']) && $this->nmgp_cmp_readonly['cargo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['cargo']);
       $sStyleReadLab_cargo = '';
       $sStyleReadInp_cargo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['cargo']) && $this->nmgp_cmp_hidden['cargo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="cargo" value="<?php echo $this->form_encode_input($this->cargo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_cargo_line" id="hidden_field_data_cargo" style="<?php echo $sStyleHidden_cargo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_cargo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_cargo_label" style=""><span id="id_label_cargo"><?php echo $this->nm_new_label['cargo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['cargo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['cargo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["cargo"]) &&  $this->nmgp_cmp_readonly["cargo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_cargo, Nombre  FROM cargos  ORDER BY Nombre";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'][] = $rs->fields[0];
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
   $cargo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo_1))
          {
              foreach ($this->cargo_1 as $tmp_cargo)
              {
                  if (trim($tmp_cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="cargo" value="<?php echo $this->form_encode_input($cargo) . "\">" . $cargo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_cargo();
   $x = 0 ; 
   $cargo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->cargo_1))
          {
              foreach ($this->cargo_1 as $tmp_cargo)
              {
                  if (trim($tmp_cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->cargo) === trim($cadaselect[1])) { $cargo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($cargo_look))
          {
              $cargo_look = $this->cargo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_cargo\" class=\"css_cargo_line\" style=\"" .  $sStyleReadLab_cargo . "\">" . $this->form_format_readonly("cargo", $this->form_encode_input($cargo_look)) . "</span><span id=\"id_read_off_cargo\" class=\"css_read_off_cargo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_cargo . "\">";
   echo " <span id=\"idAjaxSelect_cargo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_cargo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_cargo\" name=\"cargo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_cargo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->cargo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->cargo)) 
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
   if (isset($this->Ini->sc_lig_md5["form_cargos"]) && $this->Ini->sc_lig_md5["form_cargos"] == "S") {
       $Parms_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_cargo*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
       $Md5_Lig    = "@SC_par@" . $this->form_encode_input($this->Ini->sc_page) . "@SC_par@form_empleados_mob@SC_par@" . md5($Parms_Lig);
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lig_Md5'][md5($Parms_Lig)] = $Parms_Lig;
   } else {
       $Md5_Lig  = "nm_evt_ret_edit*scindo_ajax_form_empleados_mob_lkpedt_refresh_cargo*scoutnmgp_url_saida*scin*scoutsc_redir_atualiz*scinok*scout";
   }
 ?><?php echo nmButtonOutput($this->arr_buttons, "bform_lookuplink", "nm_submit_cap('" . $this->Ini->link_form_cargos_edit. "', '" . $Md5_Lig . "')", "nm_submit_cap('" . $this->Ini->link_form_cargos_edit. "', '" . $Md5_Lig . "')", "fldedt_cargo", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
<?php    echo "</span>";
?> 
<?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_cargo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_cargo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['salario']))
    {
        $this->nm_new_label['salario'] = "Sueldo";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $salario = $this->salario;
   $sStyleHidden_salario = '';
   if (isset($this->nmgp_cmp_hidden['salario']) && $this->nmgp_cmp_hidden['salario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['salario']);
       $sStyleHidden_salario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_salario = 'display: none;';
   $sStyleReadInp_salario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['salario']) && $this->nmgp_cmp_readonly['salario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['salario']);
       $sStyleReadLab_salario = '';
       $sStyleReadInp_salario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['salario']) && $this->nmgp_cmp_hidden['salario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="salario" value="<?php echo $this->form_encode_input($salario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_salario_line" id="hidden_field_data_salario" style="<?php echo $sStyleHidden_salario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_salario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_salario_label" style=""><span id="id_label_salario"><?php echo $this->nm_new_label['salario']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["salario"]) &&  $this->nmgp_cmp_readonly["salario"] == "on") { 

 ?>
<input type="hidden" name="salario" value="<?php echo $this->form_encode_input($salario) . "\">" . $salario . ""; ?>
<?php } else { ?>
<span id="id_read_on_salario" class="sc-ui-readonly-salario css_salario_line" style="<?php echo $sStyleReadLab_salario; ?>"><?php echo $this->form_format_readonly("salario", $this->form_encode_input($this->salario)); ?></span><span id="id_read_off_salario" class="css_read_off_salario<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_salario; ?>">
 <input class="sc-js-input scFormObjectOdd css_salario_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_salario" type=text name="salario" value="<?php echo $this->form_encode_input($salario) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'currency', currencySymbol: '<?php echo $this->field_config['salario']['symbol_mon']; ?>', currencyPosition: '<?php echo ((1 == $this->field_config['salario']['format_pos'] || 3 == $this->field_config['salario']['format_pos']) ? 'left' : 'right'); ?>', maxLength: 11, precision: 0, decimalSep: '<?php echo str_replace("'", "\'", $this->field_config['salario']['symbol_dec']); ?>', thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['salario']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['salario']['symbol_fmt']; ?>, manualDecimals: false, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['salario']['format_neg'] ? "'suffix'" : "'prefix'") ?>, enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_salario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_salario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['tipo_salario']))
    {
        $this->nm_new_label['tipo_salario'] = "Tipo Salario";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_salario = $this->tipo_salario;
   $sStyleHidden_tipo_salario = '';
   if (isset($this->nmgp_cmp_hidden['tipo_salario']) && $this->nmgp_cmp_hidden['tipo_salario'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_salario']);
       $sStyleHidden_tipo_salario = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_salario = 'display: none;';
   $sStyleReadInp_tipo_salario = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_salario']) && $this->nmgp_cmp_readonly['tipo_salario'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_salario']);
       $sStyleReadLab_tipo_salario = '';
       $sStyleReadInp_tipo_salario = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_salario']) && $this->nmgp_cmp_hidden['tipo_salario'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="tipo_salario" value="<?php echo $this->form_encode_input($tipo_salario) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_salario_line" id="hidden_field_data_tipo_salario" style="<?php echo $sStyleHidden_tipo_salario; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_salario_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_salario_label" style=""><span id="id_label_tipo_salario"><?php echo $this->nm_new_label['tipo_salario']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_salario']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_salario'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_salario"]) &&  $this->nmgp_cmp_readonly["tipo_salario"] == "on") { 

 if ("1" == $this->tipo_salario) { $tipo_salario_look = "FIJO";} 
 if ("2" == $this->tipo_salario) { $tipo_salario_look = "VARIABLE";} 
?>
<input type="hidden" name="tipo_salario" value="<?php echo $this->form_encode_input($tipo_salario) . "\">" . $tipo_salario_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->tipo_salario) { $tipo_salario_look = "FIJO";} 
 if ("2" == $this->tipo_salario) { $tipo_salario_look = "VARIABLE";} 
?>
<span id="id_read_on_tipo_salario"  class="css_tipo_salario_line" style="<?php echo $sStyleReadLab_tipo_salario; ?>"><?php echo $this->form_format_readonly("tipo_salario", $this->form_encode_input($tipo_salario_look)); ?></span><span id="id_read_off_tipo_salario" class="css_read_off_tipo_salario css_tipo_salario_line" style="<?php echo $sStyleReadInp_tipo_salario; ?>"><div id="idAjaxRadio_tipo_salario" style="display: inline-block"  class="css_tipo_salario_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_tipo_salario_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_salario" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_salario sc-ui-radio-tipo_salario sc-js-input" type=radio name="tipo_salario" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_salario'][] = '1'; ?>
<?php  if ("1" == $this->tipo_salario)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">FIJO</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_tipo_salario_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-tipo_salario" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-tipo_salario sc-ui-radio-tipo_salario sc-js-input" type=radio name="tipo_salario" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_salario'][] = '2'; ?>
<?php  if ("2" == $this->tipo_salario)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">VARIABLE</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_salario_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_salario_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['formapago']))
    {
        $this->nm_new_label['formapago'] = "Forma de Pago";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $formapago = $this->formapago;
   $sStyleHidden_formapago = '';
   if (isset($this->nmgp_cmp_hidden['formapago']) && $this->nmgp_cmp_hidden['formapago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['formapago']);
       $sStyleHidden_formapago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_formapago = 'display: none;';
   $sStyleReadInp_formapago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['formapago']) && $this->nmgp_cmp_readonly['formapago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['formapago']);
       $sStyleReadLab_formapago = '';
       $sStyleReadInp_formapago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['formapago']) && $this->nmgp_cmp_hidden['formapago'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="formapago" value="<?php echo $this->form_encode_input($formapago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_formapago_line" id="hidden_field_data_formapago" style="<?php echo $sStyleHidden_formapago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_formapago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_formapago_label" style=""><span id="id_label_formapago"><?php echo $this->nm_new_label['formapago']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["formapago"]) &&  $this->nmgp_cmp_readonly["formapago"] == "on") { 

 if ("1" == $this->formapago) { $formapago_look = "Quincenal";} 
 if ("2" == $this->formapago) { $formapago_look = "Mensual";} 
?>
<input type="hidden" name="formapago" value="<?php echo $this->form_encode_input($formapago) . "\">" . $formapago_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->formapago) { $formapago_look = "Quincenal";} 
 if ("2" == $this->formapago) { $formapago_look = "Mensual";} 
?>
<span id="id_read_on_formapago"  class="css_formapago_line" style="<?php echo $sStyleReadLab_formapago; ?>"><?php echo $this->form_format_readonly("formapago", $this->form_encode_input($formapago_look)); ?></span><span id="id_read_off_formapago" class="css_read_off_formapago css_formapago_line" style="<?php echo $sStyleReadInp_formapago; ?>"><div id="idAjaxRadio_formapago" style="display: inline-block"  class="css_formapago_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_formapago_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-formapago" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-formapago sc-ui-radio-formapago sc-js-input" type=radio name="formapago" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_formapago'][] = '1'; ?>
<?php  if ("1" == $this->formapago)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Quincenal</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_formapago_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-formapago" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-formapago sc-ui-radio-formapago sc-js-input" type=radio name="formapago" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_formapago'][] = '2'; ?>
<?php  if ("2" == $this->formapago)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Mensual</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_formapago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_formapago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['pago_auxilio']))
   {
       $this->nm_new_label['pago_auxilio'] = "Auxilio de Transporte";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $pago_auxilio = $this->pago_auxilio;
   $sStyleHidden_pago_auxilio = '';
   if (isset($this->nmgp_cmp_hidden['pago_auxilio']) && $this->nmgp_cmp_hidden['pago_auxilio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['pago_auxilio']);
       $sStyleHidden_pago_auxilio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_pago_auxilio = 'display: none;';
   $sStyleReadInp_pago_auxilio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['pago_auxilio']) && $this->nmgp_cmp_readonly['pago_auxilio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['pago_auxilio']);
       $sStyleReadLab_pago_auxilio = '';
       $sStyleReadInp_pago_auxilio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['pago_auxilio']) && $this->nmgp_cmp_hidden['pago_auxilio'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="pago_auxilio" value="<?php echo $this->form_encode_input($this->pago_auxilio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->pago_auxilio_1 = explode(";", trim($this->pago_auxilio));
  } 
  else
  {
      if (empty($this->pago_auxilio))
      {
          $this->pago_auxilio_1= array(); 
          $this->pago_auxilio= "0";
      } 
      else
      {
          $this->pago_auxilio_1= $this->pago_auxilio; 
          $this->pago_auxilio= ""; 
          foreach ($this->pago_auxilio_1 as $cada_pago_auxilio)
          {
             if (!empty($pago_auxilio))
             {
                 $this->pago_auxilio.= ";"; 
             } 
             $this->pago_auxilio.= $cada_pago_auxilio; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_pago_auxilio_line" id="hidden_field_data_pago_auxilio" style="<?php echo $sStyleHidden_pago_auxilio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_pago_auxilio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_pago_auxilio_label" style=""><span id="id_label_pago_auxilio"><?php echo $this->nm_new_label['pago_auxilio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["pago_auxilio"]) &&  $this->nmgp_cmp_readonly["pago_auxilio"] == "on") { 

$pago_auxilio_look = "";
 if ($this->pago_auxilio == "1") { $pago_auxilio_look .= "Pagar" ;} 
 if (empty($pago_auxilio_look)) { $pago_auxilio_look = $this->pago_auxilio; }
?>
<input type="hidden" name="pago_auxilio" value="<?php echo $this->form_encode_input($pago_auxilio) . "\">" . $pago_auxilio_look . ""; ?>
<?php } else { ?>

<?php

$pago_auxilio_look = "";
 if ($this->pago_auxilio == "1") { $pago_auxilio_look .= "Pagar" ;} 
 if (empty($pago_auxilio_look)) { $pago_auxilio_look = $this->pago_auxilio; }
?>
<span id="id_read_on_pago_auxilio" class="css_pago_auxilio_line" style="<?php echo $sStyleReadLab_pago_auxilio; ?>"><?php echo $this->form_format_readonly("pago_auxilio", $this->form_encode_input($pago_auxilio_look)); ?></span><span id="id_read_off_pago_auxilio" class="css_read_off_pago_auxilio css_pago_auxilio_line" style="<?php echo $sStyleReadInp_pago_auxilio; ?>"><?php echo "<div id=\"idAjaxCheckbox_pago_auxilio\" style=\"display: inline-block\" class=\"css_pago_auxilio_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_pago_auxilio_line"><?php $tempOptionId = "id-opt-pago_auxilio" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-pago_auxilio sc-ui-checkbox-pago_auxilio sc-js-input" name="pago_auxilio[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_pago_auxilio'][] = '1'; ?>
<?php  if (in_array("1", $this->pago_auxilio_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Pagar</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_pago_auxilio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_pago_auxilio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['quincena_auxilio']))
    {
        $this->nm_new_label['quincena_auxilio'] = "Pago de Auxilio Transporte";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $quincena_auxilio = $this->quincena_auxilio;
   $sStyleHidden_quincena_auxilio = '';
   if (isset($this->nmgp_cmp_hidden['quincena_auxilio']) && $this->nmgp_cmp_hidden['quincena_auxilio'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['quincena_auxilio']);
       $sStyleHidden_quincena_auxilio = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_quincena_auxilio = 'display: none;';
   $sStyleReadInp_quincena_auxilio = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['quincena_auxilio']) && $this->nmgp_cmp_readonly['quincena_auxilio'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['quincena_auxilio']);
       $sStyleReadLab_quincena_auxilio = '';
       $sStyleReadInp_quincena_auxilio = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['quincena_auxilio']) && $this->nmgp_cmp_hidden['quincena_auxilio'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="quincena_auxilio" value="<?php echo $this->form_encode_input($quincena_auxilio) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_quincena_auxilio_line" id="hidden_field_data_quincena_auxilio" style="<?php echo $sStyleHidden_quincena_auxilio; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_quincena_auxilio_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_quincena_auxilio_label" style=""><span id="id_label_quincena_auxilio"><?php echo $this->nm_new_label['quincena_auxilio']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["quincena_auxilio"]) &&  $this->nmgp_cmp_readonly["quincena_auxilio"] == "on") { 

 if ("1" == $this->quincena_auxilio) { $quincena_auxilio_look = "Segunda Quincena";} 
 if ("2" == $this->quincena_auxilio) { $quincena_auxilio_look = "Ambas Quincenas";} 
?>
<input type="hidden" name="quincena_auxilio" value="<?php echo $this->form_encode_input($quincena_auxilio) . "\">" . $quincena_auxilio_look . ""; ?>
<?php } else { ?>

<?php

 if ("1" == $this->quincena_auxilio) { $quincena_auxilio_look = "Segunda Quincena";} 
 if ("2" == $this->quincena_auxilio) { $quincena_auxilio_look = "Ambas Quincenas";} 
?>
<span id="id_read_on_quincena_auxilio"  class="css_quincena_auxilio_line" style="<?php echo $sStyleReadLab_quincena_auxilio; ?>"><?php echo $this->form_format_readonly("quincena_auxilio", $this->form_encode_input($quincena_auxilio_look)); ?></span><span id="id_read_off_quincena_auxilio" class="css_read_off_quincena_auxilio css_quincena_auxilio_line" style="<?php echo $sStyleReadInp_quincena_auxilio; ?>"><div id="idAjaxRadio_quincena_auxilio" style="display: inline-block"  class="css_quincena_auxilio_line">
<TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_quincena_auxilio_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-quincena_auxilio" . $sc_seq_vert . "-1"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-quincena_auxilio sc-ui-radio-quincena_auxilio sc-js-input" type=radio name="quincena_auxilio" value="1"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_quincena_auxilio'][] = '1'; ?>
<?php  if ("1" == $this->quincena_auxilio)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Segunda Quincena</label> </div>
</TD>
  <TD class="scFormDataFontOdd css_quincena_auxilio_line"> <div class="sc radio">
<?php $tempOptionId = "id-opt-quincena_auxilio" . $sc_seq_vert . "-2"; ?>
    <input id="<?php echo $tempOptionId ?>"  class="sc-ui-radio-quincena_auxilio sc-ui-radio-quincena_auxilio sc-js-input" type=radio name="quincena_auxilio" value="2"
 alt="{type: 'radio', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_quincena_auxilio'][] = '2'; ?>
<?php  if ("2" == $this->quincena_auxilio)  { echo " checked" ;} ?>  onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">Ambas Quincenas</label> </div>
</TD>
</TR></TABLE>
</div>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_quincena_auxilio_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_quincena_auxilio_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipo_parametro']))
   {
       $this->nm_new_label['tipo_parametro'] = "Tipo Parametro";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $tipo_parametro = $this->tipo_parametro;
   $sStyleHidden_tipo_parametro = '';
   if (isset($this->nmgp_cmp_hidden['tipo_parametro']) && $this->nmgp_cmp_hidden['tipo_parametro'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['tipo_parametro']);
       $sStyleHidden_tipo_parametro = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_tipo_parametro = 'display: none;';
   $sStyleReadInp_tipo_parametro = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['tipo_parametro']) && $this->nmgp_cmp_readonly['tipo_parametro'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['tipo_parametro']);
       $sStyleReadLab_tipo_parametro = '';
       $sStyleReadInp_tipo_parametro = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['tipo_parametro']) && $this->nmgp_cmp_hidden['tipo_parametro'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="tipo_parametro" value="<?php echo $this->form_encode_input($this->tipo_parametro) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_tipo_parametro_line" id="hidden_field_data_tipo_parametro" style="<?php echo $sStyleHidden_tipo_parametro; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_tipo_parametro_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_tipo_parametro_label" style=""><span id="id_label_tipo_parametro"><?php echo $this->nm_new_label['tipo_parametro']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_parametro']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['tipo_parametro'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["tipo_parametro"]) &&  $this->nmgp_cmp_readonly["tipo_parametro"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT  DISTINCT(tipo_cuenta),  (SELECT tipo FROM tipo_cuenta WHERE id_t=tipo_cuenta) FROM relacion_tcuenta_tmovimiento WHERE movimiento=23 ORDER BY tipo_cuenta";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   $_SESSION['scriptcase']['sc_sql_ult_comando'] = $nm_comando;
   $_SESSION['scriptcase']['sc_sql_ult_conexao'] = '';
   if ($nm_comando != "" && $rs = $this->Db->Execute($nm_comando))
   {
       while (!$rs->EOF) 
       { 
              $nmgp_def_dados .= $rs->fields[1] . "?#?" ; 
              $nmgp_def_dados .= $rs->fields[0] . "?#?N?@?" ; 
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'][] = $rs->fields[0];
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
   $tipo_parametro_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_parametro_1))
          {
              foreach ($this->tipo_parametro_1 as $tmp_tipo_parametro)
              {
                  if (trim($tmp_tipo_parametro) === trim($cadaselect[1])) { $tipo_parametro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_parametro) === trim($cadaselect[1])) { $tipo_parametro_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="tipo_parametro" value="<?php echo $this->form_encode_input($tipo_parametro) . "\">" . $tipo_parametro_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_tipo_parametro();
   $x = 0 ; 
   $tipo_parametro_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->tipo_parametro_1))
          {
              foreach ($this->tipo_parametro_1 as $tmp_tipo_parametro)
              {
                  if (trim($tmp_tipo_parametro) === trim($cadaselect[1])) { $tipo_parametro_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->tipo_parametro) === trim($cadaselect[1])) { $tipo_parametro_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($tipo_parametro_look))
          {
              $tipo_parametro_look = $this->tipo_parametro;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_tipo_parametro\" class=\"css_tipo_parametro_line\" style=\"" .  $sStyleReadLab_tipo_parametro . "\">" . $this->form_format_readonly("tipo_parametro", $this->form_encode_input($tipo_parametro_look)) . "</span><span id=\"id_read_off_tipo_parametro\" class=\"css_read_off_tipo_parametro" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_tipo_parametro . "\">";
   echo " <span id=\"idAjaxSelect_tipo_parametro\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_tipo_parametro_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_tipo_parametro\" name=\"tipo_parametro\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipo_parametro'][] = '0'; 
   echo "  <option value=\"0\">" . str_replace("<", "&lt;","Seleccionar...") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->tipo_parametro) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->tipo_parametro)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipo_parametro_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipo_parametro_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['immediate_boss']))
    {
        $this->nm_new_label['immediate_boss'] = "Jefe Inmediato";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $immediate_boss = $this->immediate_boss;
   $sStyleHidden_immediate_boss = '';
   if (isset($this->nmgp_cmp_hidden['immediate_boss']) && $this->nmgp_cmp_hidden['immediate_boss'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['immediate_boss']);
       $sStyleHidden_immediate_boss = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_immediate_boss = 'display: none;';
   $sStyleReadInp_immediate_boss = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['immediate_boss']) && $this->nmgp_cmp_readonly['immediate_boss'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['immediate_boss']);
       $sStyleReadLab_immediate_boss = '';
       $sStyleReadInp_immediate_boss = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['immediate_boss']) && $this->nmgp_cmp_hidden['immediate_boss'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="immediate_boss" value="<?php echo $this->form_encode_input($immediate_boss) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_immediate_boss_line" id="hidden_field_data_immediate_boss" style="<?php echo $sStyleHidden_immediate_boss; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_immediate_boss_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_immediate_boss_label" style=""><span id="id_label_immediate_boss"><?php echo $this->nm_new_label['immediate_boss']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["immediate_boss"]) &&  $this->nmgp_cmp_readonly["immediate_boss"] == "on") { 

 ?>
<input type="hidden" name="immediate_boss" value="<?php echo $this->form_encode_input($immediate_boss) . "\">" . $immediate_boss . ""; ?>
<?php } else { ?>

<?php
$aRecData['immediate_boss'] = $this->immediate_boss;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("immediate_boss");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_immediate_boss])) ? $aLookup[0][$unformatted_value_immediate_boss] : $this->immediate_boss;
$immediate_boss_look = (isset($aLookup[0][$unformatted_value_immediate_boss])) ? $aLookup[0][$unformatted_value_immediate_boss] : $this->immediate_boss;
?>
<span id="id_read_on_immediate_boss" class="sc-ui-readonly-immediate_boss css_immediate_boss_line" style="<?php echo $sStyleReadLab_immediate_boss; ?>"><?php echo $this->form_format_readonly("immediate_boss", str_replace("<", "&lt;", $immediate_boss_look)); ?></span><span id="id_read_off_immediate_boss" class="css_read_off_immediate_boss<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_immediate_boss; ?>">
 <input class="sc-js-input scFormObjectOdd css_immediate_boss_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_immediate_boss" type=text name="immediate_boss" value="<?php echo $this->form_encode_input($immediate_boss) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['immediate_boss']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['immediate_boss']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['immediate_boss']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['immediate_boss'] = $this->immediate_boss;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("immediate_boss");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id_t, concat(primer_nombre,' ',segundo_nombre,' ',primer_apellido,' ',segundo_apellido) FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id_t, primer_nombre&' '&segundo_nombre&' '&primer_apellido&' '&segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id_t, primer_nombre + ' ' + segundo_nombre + ' ' + primer_apellido + ' ' + segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }
   else
   {
       $nm_comando = "SELECT id_t, primer_nombre||' '||segundo_nombre||' '||primer_apellido||' '||segundo_apellido FROM empleados WHERE id_t = " . substr($this->Db->qstr($this->immediate_boss), 1, -1) . " ORDER BY primer_nombre, segundo_nombre, primer_apellido, segundo_nombre";
   }

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss && '' != $this->immediate_boss)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_immediate_boss'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_immediate_boss])) ? $aLookup[0][$unformatted_value_immediate_boss] : '';
$immediate_boss_look = (isset($aLookup[0][$unformatted_value_immediate_boss])) ? $aLookup[0][$unformatted_value_immediate_boss] : '';
?>
<input type="text" id="id_ac_immediate_boss" name="immediate_boss_autocomp" class="scFormObjectOdd sc-ui-autocomp-immediate_boss sc-js-input css_immediate_boss_obj<?php echo $this->classes_100perc_fields['input'] ?>" size="45" value="<?php echo $sAutocompValue; ?>" alt="{type: 'checkbox', enterTab: true}" /></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_immediate_boss_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_immediate_boss_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['aprobar_sol_empleado']))
   {
       $this->nm_new_label['aprobar_sol_empleado'] = "Aprueba solicitud de empleados ?";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $aprobar_sol_empleado = $this->aprobar_sol_empleado;
   $sStyleHidden_aprobar_sol_empleado = '';
   if (isset($this->nmgp_cmp_hidden['aprobar_sol_empleado']) && $this->nmgp_cmp_hidden['aprobar_sol_empleado'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['aprobar_sol_empleado']);
       $sStyleHidden_aprobar_sol_empleado = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_aprobar_sol_empleado = 'display: none;';
   $sStyleReadInp_aprobar_sol_empleado = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['aprobar_sol_empleado']) && $this->nmgp_cmp_readonly['aprobar_sol_empleado'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['aprobar_sol_empleado']);
       $sStyleReadLab_aprobar_sol_empleado = '';
       $sStyleReadInp_aprobar_sol_empleado = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['aprobar_sol_empleado']) && $this->nmgp_cmp_hidden['aprobar_sol_empleado'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="aprobar_sol_empleado" value="<?php echo $this->form_encode_input($this->aprobar_sol_empleado) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->aprobar_sol_empleado_1 = explode(";", trim($this->aprobar_sol_empleado));
  } 
  else
  {
      if (empty($this->aprobar_sol_empleado))
      {
          $this->aprobar_sol_empleado_1= array(); 
          $this->aprobar_sol_empleado= "";
      } 
      else
      {
          $this->aprobar_sol_empleado_1= $this->aprobar_sol_empleado; 
          $this->aprobar_sol_empleado= ""; 
          foreach ($this->aprobar_sol_empleado_1 as $cada_aprobar_sol_empleado)
          {
             if (!empty($aprobar_sol_empleado))
             {
                 $this->aprobar_sol_empleado.= ";"; 
             } 
             $this->aprobar_sol_empleado.= $cada_aprobar_sol_empleado; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_aprobar_sol_empleado_line" id="hidden_field_data_aprobar_sol_empleado" style="<?php echo $sStyleHidden_aprobar_sol_empleado; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_aprobar_sol_empleado_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_aprobar_sol_empleado_label" style=""><span id="id_label_aprobar_sol_empleado"><?php echo $this->nm_new_label['aprobar_sol_empleado']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["aprobar_sol_empleado"]) &&  $this->nmgp_cmp_readonly["aprobar_sol_empleado"] == "on") { 

$aprobar_sol_empleado_look = "";
 if ($this->aprobar_sol_empleado == "1") { $aprobar_sol_empleado_look .= "SI" ;} 
 if (empty($aprobar_sol_empleado_look)) { $aprobar_sol_empleado_look = $this->aprobar_sol_empleado; }
?>
<input type="hidden" name="aprobar_sol_empleado" value="<?php echo $this->form_encode_input($aprobar_sol_empleado) . "\">" . $aprobar_sol_empleado_look . ""; ?>
<?php } else { ?>

<?php

$aprobar_sol_empleado_look = "";
 if ($this->aprobar_sol_empleado == "1") { $aprobar_sol_empleado_look .= "SI" ;} 
 if (empty($aprobar_sol_empleado_look)) { $aprobar_sol_empleado_look = $this->aprobar_sol_empleado; }
?>
<span id="id_read_on_aprobar_sol_empleado" class="css_aprobar_sol_empleado_line" style="<?php echo $sStyleReadLab_aprobar_sol_empleado; ?>"><?php echo $this->form_format_readonly("aprobar_sol_empleado", $this->form_encode_input($aprobar_sol_empleado_look)); ?></span><span id="id_read_off_aprobar_sol_empleado" class="css_read_off_aprobar_sol_empleado css_aprobar_sol_empleado_line" style="<?php echo $sStyleReadInp_aprobar_sol_empleado; ?>"><?php echo "<div id=\"idAjaxCheckbox_aprobar_sol_empleado\" style=\"display: inline-block\" class=\"css_aprobar_sol_empleado_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_aprobar_sol_empleado_line"><?php $tempOptionId = "id-opt-aprobar_sol_empleado" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-aprobar_sol_empleado sc-ui-checkbox-aprobar_sol_empleado sc-js-input" name="aprobar_sol_empleado[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_aprobar_sol_empleado'][] = '1'; ?>
<?php  if (in_array("1", $this->aprobar_sol_empleado_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>">SI</label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_aprobar_sol_empleado_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_aprobar_sol_empleado_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['prima_minimo']))
   {
       $this->nm_new_label['prima_minimo'] = "Prima servicio y Cesantías  base SMLV";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $prima_minimo = $this->prima_minimo;
   $sStyleHidden_prima_minimo = '';
   if (isset($this->nmgp_cmp_hidden['prima_minimo']) && $this->nmgp_cmp_hidden['prima_minimo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['prima_minimo']);
       $sStyleHidden_prima_minimo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_prima_minimo = 'display: none;';
   $sStyleReadInp_prima_minimo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['prima_minimo']) && $this->nmgp_cmp_readonly['prima_minimo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['prima_minimo']);
       $sStyleReadLab_prima_minimo = '';
       $sStyleReadInp_prima_minimo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['prima_minimo']) && $this->nmgp_cmp_hidden['prima_minimo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="prima_minimo" value="<?php echo $this->form_encode_input($this->prima_minimo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>
<?php 
  if ($this->nmgp_opcao != "recarga") 
  {
      $this->prima_minimo_1 = explode(";", trim($this->prima_minimo));
  } 
  else
  {
      if (empty($this->prima_minimo))
      {
          $this->prima_minimo_1= array(); 
      } 
      else
      {
          $this->prima_minimo_1= $this->prima_minimo; 
          $this->prima_minimo= ""; 
          foreach ($this->prima_minimo_1 as $cada_prima_minimo)
          {
             if (!empty($prima_minimo))
             {
                 $this->prima_minimo.= ";"; 
             } 
             $this->prima_minimo.= $cada_prima_minimo; 
          } 
      } 
  } 
?> 

    <TD class="scFormDataOdd css_prima_minimo_line" id="hidden_field_data_prima_minimo" style="<?php echo $sStyleHidden_prima_minimo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_prima_minimo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_prima_minimo_label" style=""><span id="id_label_prima_minimo"><?php echo $this->nm_new_label['prima_minimo']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["prima_minimo"]) &&  $this->nmgp_cmp_readonly["prima_minimo"] == "on") { 

$prima_minimo_look = "";
 if (in_array("1", $this->prima_minimo_1))  { $prima_minimo_look .= "<br />";} 
?>
<input type="hidden" name="prima_minimo" value="<?php echo $this->form_encode_input($prima_minimo) . "\">" . $prima_minimo_look . ""; ?>
<?php } else { ?>

<?php

$prima_minimo_look = "";
 if (in_array("1", $this->prima_minimo_1))  { $prima_minimo_look .= "<br />";} 
?>
<span id="id_read_on_prima_minimo" class="css_prima_minimo_line" style="<?php echo $sStyleReadLab_prima_minimo; ?>"><?php echo $this->form_format_readonly("prima_minimo", $this->form_encode_input($prima_minimo_look)); ?></span><span id="id_read_off_prima_minimo" class="css_read_off_prima_minimo css_prima_minimo_line" style="<?php echo $sStyleReadInp_prima_minimo; ?>"><?php echo "<div id=\"idAjaxCheckbox_prima_minimo\" style=\"display: inline-block\" class=\"css_prima_minimo_line\">\r\n"; ?><TABLE cellspacing=0 cellpadding=0 border=0><TR>
  <TD class="scFormDataFontOdd css_prima_minimo_line"><?php $tempOptionId = "id-opt-prima_minimo" . $sc_seq_vert . "-1"; ?>
 <div class="sc switch">
 <input type=checkbox id="<?php echo $tempOptionId ?>" class="sc-ui-checkbox-prima_minimo sc-ui-checkbox-prima_minimo sc-js-input" name="prima_minimo[]" value="1"
 alt="{type: 'checkbox', enterTab: true}"<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_prima_minimo'][] = '1'; ?>
<?php  if (in_array("1", $this->prima_minimo_1))  { echo " checked" ;} ?> onClick="" ><span></span>
<label for="<?php echo $tempOptionId ?>"></label> </div>
</TD>
</TR></TABLE>
<?php echo "</div>\r\n"; ?></span><?php  }?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('prima_minimo')", "nm_mostra_mens('prima_minimo')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_prima_minimo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_prima_minimo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['metodo_pago']))
   {
       $this->nm_new_label['metodo_pago'] = "Metodo Pago";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $metodo_pago = $this->metodo_pago;
   $sStyleHidden_metodo_pago = '';
   if (isset($this->nmgp_cmp_hidden['metodo_pago']) && $this->nmgp_cmp_hidden['metodo_pago'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['metodo_pago']);
       $sStyleHidden_metodo_pago = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_metodo_pago = 'display: none;';
   $sStyleReadInp_metodo_pago = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['metodo_pago']) && $this->nmgp_cmp_readonly['metodo_pago'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['metodo_pago']);
       $sStyleReadLab_metodo_pago = '';
       $sStyleReadInp_metodo_pago = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['metodo_pago']) && $this->nmgp_cmp_hidden['metodo_pago'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="metodo_pago" value="<?php echo $this->form_encode_input($this->metodo_pago) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_metodo_pago_line" id="hidden_field_data_metodo_pago" style="<?php echo $sStyleHidden_metodo_pago; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_metodo_pago_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_metodo_pago_label" style=""><span id="id_label_metodo_pago"><?php echo $this->nm_new_label['metodo_pago']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['metodo_pago']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['metodo_pago'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["metodo_pago"]) &&  $this->nmgp_cmp_readonly["metodo_pago"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, nombre  FROM rh_metodo_pago_emp  ORDER BY nombre";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'][] = $rs->fields[0];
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
   $metodo_pago_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->metodo_pago_1))
          {
              foreach ($this->metodo_pago_1 as $tmp_metodo_pago)
              {
                  if (trim($tmp_metodo_pago) === trim($cadaselect[1])) { $metodo_pago_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->metodo_pago) === trim($cadaselect[1])) { $metodo_pago_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="metodo_pago" value="<?php echo $this->form_encode_input($metodo_pago) . "\">" . $metodo_pago_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_metodo_pago();
   $x = 0 ; 
   $metodo_pago_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->metodo_pago_1))
          {
              foreach ($this->metodo_pago_1 as $tmp_metodo_pago)
              {
                  if (trim($tmp_metodo_pago) === trim($cadaselect[1])) { $metodo_pago_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->metodo_pago) === trim($cadaselect[1])) { $metodo_pago_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($metodo_pago_look))
          {
              $metodo_pago_look = $this->metodo_pago;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_metodo_pago\" class=\"css_metodo_pago_line\" style=\"" .  $sStyleReadLab_metodo_pago . "\">" . $this->form_format_readonly("metodo_pago", $this->form_encode_input($metodo_pago_look)) . "</span><span id=\"id_read_off_metodo_pago\" class=\"css_read_off_metodo_pago" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_metodo_pago . "\">";
   echo " <span id=\"idAjaxSelect_metodo_pago\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_metodo_pago_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_metodo_pago\" name=\"metodo_pago\" size=\"2\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_metodo_pago'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->metodo_pago) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->metodo_pago)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_metodo_pago_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_metodo_pago_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['operador_pila']))
    {
        $this->nm_new_label['operador_pila'] = "Operador Pila";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $operador_pila = $this->operador_pila;
   $sStyleHidden_operador_pila = '';
   if (isset($this->nmgp_cmp_hidden['operador_pila']) && $this->nmgp_cmp_hidden['operador_pila'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['operador_pila']);
       $sStyleHidden_operador_pila = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_operador_pila = 'display: none;';
   $sStyleReadInp_operador_pila = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['operador_pila']) && $this->nmgp_cmp_readonly['operador_pila'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['operador_pila']);
       $sStyleReadLab_operador_pila = '';
       $sStyleReadInp_operador_pila = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['operador_pila']) && $this->nmgp_cmp_hidden['operador_pila'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="operador_pila" value="<?php echo $this->form_encode_input($operador_pila) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_operador_pila_line" id="hidden_field_data_operador_pila" style="<?php echo $sStyleHidden_operador_pila; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_operador_pila_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_operador_pila_label" style=""><span id="id_label_operador_pila"><?php echo $this->nm_new_label['operador_pila']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['operador_pila']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['operador_pila'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["operador_pila"]) &&  $this->nmgp_cmp_readonly["operador_pila"] == "on") { 

 ?>
<input type="hidden" name="operador_pila" value="<?php echo $this->form_encode_input($operador_pila) . "\">" . $operador_pila . ""; ?>
<?php } else { ?>

<?php
$aRecData['operador_pila'] = $this->operador_pila;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("operador_pila");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_operador_pila])) ? $aLookup[0][$unformatted_value_operador_pila] : $this->operador_pila;
$operador_pila_look = (isset($aLookup[0][$unformatted_value_operador_pila])) ? $aLookup[0][$unformatted_value_operador_pila] : $this->operador_pila;
?>
<span id="id_read_on_operador_pila" class="sc-ui-readonly-operador_pila css_operador_pila_line" style="<?php echo $sStyleReadLab_operador_pila; ?>"><?php echo $this->form_format_readonly("operador_pila", str_replace("<", "&lt;", $operador_pila_look)); ?></span><span id="id_read_off_operador_pila" class="css_read_off_operador_pila<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_operador_pila; ?>">
 <input class="sc-js-input scFormObjectOdd css_operador_pila_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="display: none;" id="id_sc_field_operador_pila" type=text name="operador_pila" value="<?php echo $this->form_encode_input($operador_pila) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> style="display: none" alt="{datatype: 'integer', maxLength: 11, thousandsSep: '<?php echo str_replace("'", "\'", $this->field_config['operador_pila']['symbol_grp']); ?>', thousandsFormat: <?php echo $this->field_config['operador_pila']['symbol_fmt']; ?>, allowNegative: false, onlyNegative: false, negativePos: <?php echo (4 == $this->field_config['operador_pila']['format_neg'] ? "'suffix'" : "'prefix'") ?>, alignment: 'left', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" >
<?php
$aRecData['operador_pila'] = $this->operador_pila;
$aLookup = array();
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);

   $this->nm_clear_val("operador_pila");

   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_sybase))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mysql))
   {
       $nm_comando = "SELECT id, concat(identificacion,' ', razonsocial) FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_access))
   {
       $nm_comando = "SELECT id, identificacion&' '&razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_postgres))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_mssql))
   {
       $nm_comando = "SELECT id, identificacion + ' ' + razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   elseif (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_db2))
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }
   else
   {
       $nm_comando = "SELECT id, identificacion||' '||razonsocial FROM terceros WHERE id = " . substr($this->Db->qstr($this->operador_pila), 1, -1) . " ORDER BY identificacion, razonsocial";
   }

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

   if ('' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila && '' != $this->operador_pila)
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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_operador_pila'][] = $rs->fields[0];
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
$sAutocompValue = (isset($aLookup[0][$unformatted_value_operador_pila])) ? $aLookup[0][$unformatted_value_operador_pila] : '';
$operador_pila_look = (isset($aLookup[0][$unformatted_value_operador_pila])) ? $aLookup[0][$unformatted_value_operador_pila] : '';
?>
<select id="id_ac_operador_pila" class="scFormObjectOdd sc-ui-autocomp-operador_pila css_operador_pila_obj sc-js-input"><?php if ('' != $unformatted_value_operador_pila) { ?><option value="<?php echo $unformatted_value_operador_pila ?>" selected><?php echo $sAutocompValue ?></option><?php } ?></select></span><?php } ?>
<span style="display: inline-block"><?php echo nmButtonOutput($this->arr_buttons, "bfieldhelp", "nm_mostra_mens('operador_pila')", "nm_mostra_mens('operador_pila')", "", "", "", "", "", "", "", $this->Ini->path_botoes, "", "", "", "", "");?>
</span></td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_operador_pila_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_operador_pila_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_operador_pila_dumb = ('' == $sStyleHidden_operador_pila) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_operador_pila_dumb" style="<?php echo $sStyleHidden_operador_pila_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf7\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Datos Bancarios<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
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

    <TD class="scFormDataOdd css_banco_line" id="hidden_field_data_banco" style="<?php echo $sStyleHidden_banco; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_banco_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_banco_label" style=""><span id="id_label_banco"><?php echo $this->nm_new_label['banco']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["banco"]) &&  $this->nmgp_cmp_readonly["banco"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, razon_social  FROM entidad_banco  ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'][] = $rs->fields[0];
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
   echo "<span id=\"id_read_on_banco\" class=\"css_banco_line\" style=\"" .  $sStyleReadLab_banco . "\">" . $this->form_format_readonly("banco", $this->form_encode_input($banco_look)) . "</span><span id=\"id_read_off_banco\" class=\"css_read_off_banco" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_banco . "\">";
   echo " <span id=\"idAjaxSelect_banco\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_banco_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_banco\" name=\"banco\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_banco'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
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
          echo ">" . str_replace('<', '&lt;',$cadaselect[0]) . "</option>" ; 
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





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['tipocuenta']))
   {
       $this->nm_new_label['tipocuenta'] = "Tipo de Cuenta";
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

$tipocuenta_look = "";
 if ($this->tipocuenta == "1") { $tipocuenta_look .= "AHORROS" ;} 
 if ($this->tipocuenta == "2") { $tipocuenta_look .= "CORRIENTE" ;} 
 if ($this->tipocuenta == "3") { $tipocuenta_look .= "DEPOSITO ELECTRÓNICO" ;} 
 if (empty($tipocuenta_look)) { $tipocuenta_look = $this->tipocuenta; }
?>
<input type="hidden" name="tipocuenta" value="<?php echo $this->form_encode_input($tipocuenta) . "\">" . $tipocuenta_look . ""; ?>
<?php } else { ?>
<?php

$tipocuenta_look = "";
 if ($this->tipocuenta == "1") { $tipocuenta_look .= "AHORROS" ;} 
 if ($this->tipocuenta == "2") { $tipocuenta_look .= "CORRIENTE" ;} 
 if ($this->tipocuenta == "3") { $tipocuenta_look .= "DEPOSITO ELECTRÓNICO" ;} 
 if (empty($tipocuenta_look)) { $tipocuenta_look = $this->tipocuenta; }
?>
<span id="id_read_on_tipocuenta" class="css_tipocuenta_line"  style="<?php echo $sStyleReadLab_tipocuenta; ?>"><?php echo $this->form_format_readonly("tipocuenta", $this->form_encode_input($tipocuenta_look)); ?></span><span id="id_read_off_tipocuenta" class="css_read_off_tipocuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap; <?php echo $sStyleReadInp_tipocuenta; ?>">
 <span id="idAjaxSelect_tipocuenta" class="<?php echo $this->classes_100perc_fields['span_select'] ?>"><select class="sc-js-input scFormObjectOdd css_tipocuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_tipocuenta" name="tipocuenta" size="1" alt="{type: 'select', enterTab: true}">
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocuenta'][] = ''; ?>
 <option value=""></option>
 <option  value="1" <?php  if ($this->tipocuenta == "1") { echo " selected" ;} ?>>AHORROS</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocuenta'][] = '1'; ?>
 <option  value="2" <?php  if ($this->tipocuenta == "2") { echo " selected" ;} ?>>CORRIENTE</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocuenta'][] = '2'; ?>
 <option  value="3" <?php  if ($this->tipocuenta == "3") { echo " selected" ;} ?>>DEPOSITO ELECTRÓNICO</option>
<?php $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_tipocuenta'][] = '3'; ?>
 </select></span>
</span><?php  }?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_tipocuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_tipocuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['ncuenta']))
    {
        $this->nm_new_label['ncuenta'] = "No de Cuenta";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $ncuenta = $this->ncuenta;
   $sStyleHidden_ncuenta = '';
   if (isset($this->nmgp_cmp_hidden['ncuenta']) && $this->nmgp_cmp_hidden['ncuenta'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['ncuenta']);
       $sStyleHidden_ncuenta = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_ncuenta = 'display: none;';
   $sStyleReadInp_ncuenta = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['ncuenta']) && $this->nmgp_cmp_readonly['ncuenta'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['ncuenta']);
       $sStyleReadLab_ncuenta = '';
       $sStyleReadInp_ncuenta = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['ncuenta']) && $this->nmgp_cmp_hidden['ncuenta'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="ncuenta" value="<?php echo $this->form_encode_input($ncuenta) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_ncuenta_line" id="hidden_field_data_ncuenta" style="<?php echo $sStyleHidden_ncuenta; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_ncuenta_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_ncuenta_label" style=""><span id="id_label_ncuenta"><?php echo $this->nm_new_label['ncuenta']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["ncuenta"]) &&  $this->nmgp_cmp_readonly["ncuenta"] == "on") { 

 ?>
<input type="hidden" name="ncuenta" value="<?php echo $this->form_encode_input($ncuenta) . "\">" . $ncuenta . ""; ?>
<?php } else { ?>
<span id="id_read_on_ncuenta" class="sc-ui-readonly-ncuenta css_ncuenta_line" style="<?php echo $sStyleReadLab_ncuenta; ?>"><?php echo $this->form_format_readonly("ncuenta", $this->form_encode_input($this->ncuenta)); ?></span><span id="id_read_off_ncuenta" class="css_read_off_ncuenta<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_ncuenta; ?>">
 <input class="sc-js-input scFormObjectOdd css_ncuenta_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_ncuenta" type=text name="ncuenta" value="<?php echo $this->form_encode_input($ncuenta) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=45"; } ?> maxlength=45 alt="{datatype: 'text', maxLength: 45, allowedChars: '<?php echo $this->allowedCharsCharset("") ?>', lettersCase: '', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_ncuenta_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_ncuenta_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






<?php $sStyleHidden_ncuenta_dumb = ('' == $sStyleHidden_ncuenta) ? 'display: none' : ''; ?>
    <TD class="scFormDataOdd" id="hidden_field_data_ncuenta_dumb" style="<?php echo $sStyleHidden_ncuenta_dumb; ?>"></TD>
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
       <TD align="" valign="" class="scFormBlockFont"><?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "<table style=\"border-collapse: collapse; height: 100%; width: 100%\"><tr><td style=\"vertical-align: middle; border-width: 0px; padding: 0px 2px 0px 0px\"><img id=\"SC_blk_pdf8\" src=\"" . $this->Ini->path_icones . "/" . $this->Ini->Block_img_col . "\" style=\"border: 0px; float: left\" class=\"sc-ui-block-control\"></td><td style=\"border-width: 0px; padding: 0px; width: 100%;\" class=\"scFormBlockAlign\">"; } ?>Información adicional<?php if ('' != $this->Ini->Block_img_exp && '' != $this->Ini->Block_img_col && !$this->Ini->Export_img_zip) { echo "</td></tr></table>"; } ?></TD>
       
      </TR>
     </TABLE>
    </TD>




   </tr>
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['eps']))
   {
       $this->nm_new_label['eps'] = "E.P.S";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $eps = $this->eps;
   $sStyleHidden_eps = '';
   if (isset($this->nmgp_cmp_hidden['eps']) && $this->nmgp_cmp_hidden['eps'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['eps']);
       $sStyleHidden_eps = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_eps = 'display: none;';
   $sStyleReadInp_eps = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['eps']) && $this->nmgp_cmp_readonly['eps'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['eps']);
       $sStyleReadLab_eps = '';
       $sStyleReadInp_eps = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['eps']) && $this->nmgp_cmp_hidden['eps'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="eps" value="<?php echo $this->form_encode_input($this->eps) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_eps_line" id="hidden_field_data_eps" style="<?php echo $sStyleHidden_eps; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_eps_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_eps_label" style=""><span id="id_label_eps"><?php echo $this->nm_new_label['eps']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["eps"]) &&  $this->nmgp_cmp_readonly["eps"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, razon_social  FROM entidad_nomina  WHERE tipo_entidad=1 ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'][] = $rs->fields[0];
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
   $eps_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->eps_1))
          {
              foreach ($this->eps_1 as $tmp_eps)
              {
                  if (trim($tmp_eps) === trim($cadaselect[1])) { $eps_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->eps) === trim($cadaselect[1])) { $eps_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="eps" value="<?php echo $this->form_encode_input($eps) . "\">" . $eps_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_eps();
   $x = 0 ; 
   $eps_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->eps_1))
          {
              foreach ($this->eps_1 as $tmp_eps)
              {
                  if (trim($tmp_eps) === trim($cadaselect[1])) { $eps_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->eps) === trim($cadaselect[1])) { $eps_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($eps_look))
          {
              $eps_look = $this->eps;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_eps\" class=\"css_eps_line\" style=\"" .  $sStyleReadLab_eps . "\">" . $this->form_format_readonly("eps", $this->form_encode_input($eps_look)) . "</span><span id=\"id_read_off_eps\" class=\"css_read_off_eps" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_eps . "\">";
   echo " <span id=\"idAjaxSelect_eps\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_eps_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_eps\" name=\"eps\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_eps'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->eps) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->eps)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_eps_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_eps_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechaeps']))
    {
        $this->nm_new_label['fechaeps'] = "F. Ingreso E.P.S";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechaeps = $this->fechaeps;
   $sStyleHidden_fechaeps = '';
   if (isset($this->nmgp_cmp_hidden['fechaeps']) && $this->nmgp_cmp_hidden['fechaeps'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechaeps']);
       $sStyleHidden_fechaeps = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechaeps = 'display: none;';
   $sStyleReadInp_fechaeps = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechaeps']) && $this->nmgp_cmp_readonly['fechaeps'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechaeps']);
       $sStyleReadLab_fechaeps = '';
       $sStyleReadInp_fechaeps = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechaeps']) && $this->nmgp_cmp_hidden['fechaeps'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechaeps" value="<?php echo $this->form_encode_input($fechaeps) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechaeps_line" id="hidden_field_data_fechaeps" style="<?php echo $sStyleHidden_fechaeps; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechaeps_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechaeps_label" style=""><span id="id_label_fechaeps"><?php echo $this->nm_new_label['fechaeps']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechaeps"]) &&  $this->nmgp_cmp_readonly["fechaeps"] == "on") { 

 ?>
<input type="hidden" name="fechaeps" value="<?php echo $this->form_encode_input($fechaeps) . "\">" . $fechaeps . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechaeps" class="sc-ui-readonly-fechaeps css_fechaeps_line" style="<?php echo $sStyleReadLab_fechaeps; ?>"><?php echo $this->form_format_readonly("fechaeps", $this->form_encode_input($fechaeps)); ?></span><span id="id_read_off_fechaeps" class="css_read_off_fechaeps<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechaeps; ?>"><?php
$tmp_form_data = $this->field_config['fechaeps']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechaeps_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechaeps" type=text name="fechaeps" value="<?php echo $this->form_encode_input($fechaeps) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechaeps']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechaeps']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechaeps_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechaeps_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['arl']))
   {
       $this->nm_new_label['arl'] = "A.R.L";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $arl = $this->arl;
   $sStyleHidden_arl = '';
   if (isset($this->nmgp_cmp_hidden['arl']) && $this->nmgp_cmp_hidden['arl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['arl']);
       $sStyleHidden_arl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_arl = 'display: none;';
   $sStyleReadInp_arl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['arl']) && $this->nmgp_cmp_readonly['arl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['arl']);
       $sStyleReadLab_arl = '';
       $sStyleReadInp_arl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['arl']) && $this->nmgp_cmp_hidden['arl'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="arl" value="<?php echo $this->form_encode_input($this->arl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_arl_line" id="hidden_field_data_arl" style="<?php echo $sStyleHidden_arl; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_arl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_arl_label" style=""><span id="id_label_arl"><?php echo $this->nm_new_label['arl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["arl"]) &&  $this->nmgp_cmp_readonly["arl"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, razon_social  FROM entidad_nomina  WHERE tipo_entidad=5 ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'][] = $rs->fields[0];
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
   $arl_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->arl_1))
          {
              foreach ($this->arl_1 as $tmp_arl)
              {
                  if (trim($tmp_arl) === trim($cadaselect[1])) { $arl_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->arl) === trim($cadaselect[1])) { $arl_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="arl" value="<?php echo $this->form_encode_input($arl) . "\">" . $arl_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_arl();
   $x = 0 ; 
   $arl_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->arl_1))
          {
              foreach ($this->arl_1 as $tmp_arl)
              {
                  if (trim($tmp_arl) === trim($cadaselect[1])) { $arl_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->arl) === trim($cadaselect[1])) { $arl_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($arl_look))
          {
              $arl_look = $this->arl;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_arl\" class=\"css_arl_line\" style=\"" .  $sStyleReadLab_arl . "\">" . $this->form_format_readonly("arl", $this->form_encode_input($arl_look)) . "</span><span id=\"id_read_off_arl\" class=\"css_read_off_arl" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_arl . "\">";
   echo " <span id=\"idAjaxSelect_arl\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_arl_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_arl\" name=\"arl\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_arl'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->arl) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->arl)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_arl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_arl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechaarl']))
    {
        $this->nm_new_label['fechaarl'] = "F. Ingreso A.R.L";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechaarl = $this->fechaarl;
   $sStyleHidden_fechaarl = '';
   if (isset($this->nmgp_cmp_hidden['fechaarl']) && $this->nmgp_cmp_hidden['fechaarl'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechaarl']);
       $sStyleHidden_fechaarl = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechaarl = 'display: none;';
   $sStyleReadInp_fechaarl = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechaarl']) && $this->nmgp_cmp_readonly['fechaarl'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechaarl']);
       $sStyleReadLab_fechaarl = '';
       $sStyleReadInp_fechaarl = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechaarl']) && $this->nmgp_cmp_hidden['fechaarl'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechaarl" value="<?php echo $this->form_encode_input($fechaarl) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechaarl_line" id="hidden_field_data_fechaarl" style="<?php echo $sStyleHidden_fechaarl; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechaarl_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechaarl_label" style=""><span id="id_label_fechaarl"><?php echo $this->nm_new_label['fechaarl']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechaarl"]) &&  $this->nmgp_cmp_readonly["fechaarl"] == "on") { 

 ?>
<input type="hidden" name="fechaarl" value="<?php echo $this->form_encode_input($fechaarl) . "\">" . $fechaarl . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechaarl" class="sc-ui-readonly-fechaarl css_fechaarl_line" style="<?php echo $sStyleReadLab_fechaarl; ?>"><?php echo $this->form_format_readonly("fechaarl", $this->form_encode_input($fechaarl)); ?></span><span id="id_read_off_fechaarl" class="css_read_off_fechaarl<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechaarl; ?>"><?php
$tmp_form_data = $this->field_config['fechaarl']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechaarl_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechaarl" type=text name="fechaarl" value="<?php echo $this->form_encode_input($fechaarl) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechaarl']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechaarl']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechaarl_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechaarl_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fpen']))
   {
       $this->nm_new_label['fpen'] = "Fondo de Pensiones";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fpen = $this->fpen;
   $sStyleHidden_fpen = '';
   if (isset($this->nmgp_cmp_hidden['fpen']) && $this->nmgp_cmp_hidden['fpen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fpen']);
       $sStyleHidden_fpen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fpen = 'display: none;';
   $sStyleReadInp_fpen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fpen']) && $this->nmgp_cmp_readonly['fpen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fpen']);
       $sStyleReadLab_fpen = '';
       $sStyleReadInp_fpen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fpen']) && $this->nmgp_cmp_hidden['fpen'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fpen" value="<?php echo $this->form_encode_input($this->fpen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fpen_line" id="hidden_field_data_fpen" style="<?php echo $sStyleHidden_fpen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fpen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fpen_label" style=""><span id="id_label_fpen"><?php echo $this->nm_new_label['fpen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fpen"]) &&  $this->nmgp_cmp_readonly["fpen"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, razon_social  FROM entidad_nomina  WHERE tipo_entidad=6 ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'][] = $rs->fields[0];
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
   $fpen_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fpen_1))
          {
              foreach ($this->fpen_1 as $tmp_fpen)
              {
                  if (trim($tmp_fpen) === trim($cadaselect[1])) { $fpen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fpen) === trim($cadaselect[1])) { $fpen_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fpen" value="<?php echo $this->form_encode_input($fpen) . "\">" . $fpen_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fpen();
   $x = 0 ; 
   $fpen_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fpen_1))
          {
              foreach ($this->fpen_1 as $tmp_fpen)
              {
                  if (trim($tmp_fpen) === trim($cadaselect[1])) { $fpen_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fpen) === trim($cadaselect[1])) { $fpen_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($fpen_look))
          {
              $fpen_look = $this->fpen;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_fpen\" class=\"css_fpen_line\" style=\"" .  $sStyleReadLab_fpen . "\">" . $this->form_format_readonly("fpen", $this->form_encode_input($fpen_look)) . "</span><span id=\"id_read_off_fpen\" class=\"css_read_off_fpen" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_fpen . "\">";
   echo " <span id=\"idAjaxSelect_fpen\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_fpen_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_fpen\" name=\"fpen\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fpen'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->fpen) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->fpen)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fpen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fpen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechapen']))
    {
        $this->nm_new_label['fechapen'] = "F. Ingreso Fondo de Pensión";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechapen = $this->fechapen;
   $sStyleHidden_fechapen = '';
   if (isset($this->nmgp_cmp_hidden['fechapen']) && $this->nmgp_cmp_hidden['fechapen'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechapen']);
       $sStyleHidden_fechapen = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechapen = 'display: none;';
   $sStyleReadInp_fechapen = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechapen']) && $this->nmgp_cmp_readonly['fechapen'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechapen']);
       $sStyleReadLab_fechapen = '';
       $sStyleReadInp_fechapen = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechapen']) && $this->nmgp_cmp_hidden['fechapen'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechapen" value="<?php echo $this->form_encode_input($fechapen) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechapen_line" id="hidden_field_data_fechapen" style="<?php echo $sStyleHidden_fechapen; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechapen_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechapen_label" style=""><span id="id_label_fechapen"><?php echo $this->nm_new_label['fechapen']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechapen"]) &&  $this->nmgp_cmp_readonly["fechapen"] == "on") { 

 ?>
<input type="hidden" name="fechapen" value="<?php echo $this->form_encode_input($fechapen) . "\">" . $fechapen . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechapen" class="sc-ui-readonly-fechapen css_fechapen_line" style="<?php echo $sStyleReadLab_fechapen; ?>"><?php echo $this->form_format_readonly("fechapen", $this->form_encode_input($fechapen)); ?></span><span id="id_read_off_fechapen" class="css_read_off_fechapen<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechapen; ?>"><?php
$tmp_form_data = $this->field_config['fechapen']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechapen_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechapen" type=text name="fechapen" value="<?php echo $this->form_encode_input($fechapen) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechapen']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechapen']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechapen_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechapen_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['fondocesan']))
   {
       $this->nm_new_label['fondocesan'] = "Fondo de Cesantias";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fondocesan = $this->fondocesan;
   $sStyleHidden_fondocesan = '';
   if (isset($this->nmgp_cmp_hidden['fondocesan']) && $this->nmgp_cmp_hidden['fondocesan'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fondocesan']);
       $sStyleHidden_fondocesan = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fondocesan = 'display: none;';
   $sStyleReadInp_fondocesan = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fondocesan']) && $this->nmgp_cmp_readonly['fondocesan'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fondocesan']);
       $sStyleReadLab_fondocesan = '';
       $sStyleReadInp_fondocesan = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fondocesan']) && $this->nmgp_cmp_hidden['fondocesan'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="fondocesan" value="<?php echo $this->form_encode_input($this->fondocesan) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fondocesan_line" id="hidden_field_data_fondocesan" style="<?php echo $sStyleHidden_fondocesan; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fondocesan_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fondocesan_label" style=""><span id="id_label_fondocesan"><?php echo $this->nm_new_label['fondocesan']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fondocesan"]) &&  $this->nmgp_cmp_readonly["fondocesan"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, razon_social  FROM entidad_nomina  WHERE tipo_entidad=4 ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'][] = $rs->fields[0];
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
   $fondocesan_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fondocesan_1))
          {
              foreach ($this->fondocesan_1 as $tmp_fondocesan)
              {
                  if (trim($tmp_fondocesan) === trim($cadaselect[1])) { $fondocesan_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fondocesan) === trim($cadaselect[1])) { $fondocesan_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="fondocesan" value="<?php echo $this->form_encode_input($fondocesan) . "\">" . $fondocesan_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_fondocesan();
   $x = 0 ; 
   $fondocesan_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->fondocesan_1))
          {
              foreach ($this->fondocesan_1 as $tmp_fondocesan)
              {
                  if (trim($tmp_fondocesan) === trim($cadaselect[1])) { $fondocesan_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->fondocesan) === trim($cadaselect[1])) { $fondocesan_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($fondocesan_look))
          {
              $fondocesan_look = $this->fondocesan;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_fondocesan\" class=\"css_fondocesan_line\" style=\"" .  $sStyleReadLab_fondocesan . "\">" . $this->form_format_readonly("fondocesan", $this->form_encode_input($fondocesan_look)) . "</span><span id=\"id_read_off_fondocesan\" class=\"css_read_off_fondocesan" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_fondocesan . "\">";
   echo " <span id=\"idAjaxSelect_fondocesan\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_fondocesan_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_fondocesan\" name=\"fondocesan\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_fondocesan'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->fondocesan) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->fondocesan)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fondocesan_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fondocesan_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechafondocesa']))
    {
        $this->nm_new_label['fechafondocesa'] = "F. Ingreso Fondo Cesantias";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechafondocesa = $this->fechafondocesa;
   $sStyleHidden_fechafondocesa = '';
   if (isset($this->nmgp_cmp_hidden['fechafondocesa']) && $this->nmgp_cmp_hidden['fechafondocesa'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechafondocesa']);
       $sStyleHidden_fechafondocesa = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechafondocesa = 'display: none;';
   $sStyleReadInp_fechafondocesa = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechafondocesa']) && $this->nmgp_cmp_readonly['fechafondocesa'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechafondocesa']);
       $sStyleReadLab_fechafondocesa = '';
       $sStyleReadInp_fechafondocesa = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechafondocesa']) && $this->nmgp_cmp_hidden['fechafondocesa'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechafondocesa" value="<?php echo $this->form_encode_input($fechafondocesa) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechafondocesa_line" id="hidden_field_data_fechafondocesa" style="<?php echo $sStyleHidden_fechafondocesa; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechafondocesa_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechafondocesa_label" style=""><span id="id_label_fechafondocesa"><?php echo $this->nm_new_label['fechafondocesa']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechafondocesa"]) &&  $this->nmgp_cmp_readonly["fechafondocesa"] == "on") { 

 ?>
<input type="hidden" name="fechafondocesa" value="<?php echo $this->form_encode_input($fechafondocesa) . "\">" . $fechafondocesa . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechafondocesa" class="sc-ui-readonly-fechafondocesa css_fechafondocesa_line" style="<?php echo $sStyleReadLab_fechafondocesa; ?>"><?php echo $this->form_format_readonly("fechafondocesa", $this->form_encode_input($fechafondocesa)); ?></span><span id="id_read_off_fechafondocesa" class="css_read_off_fechafondocesa<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechafondocesa; ?>"><?php
$tmp_form_data = $this->field_config['fechafondocesa']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechafondocesa_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechafondocesa" type=text name="fechafondocesa" value="<?php echo $this->form_encode_input($fechafondocesa) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=11"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechafondocesa']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechafondocesa']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechafondocesa_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechafondocesa_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['caja']))
   {
       $this->nm_new_label['caja'] = "Caja de Compensación";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $caja = $this->caja;
   $sStyleHidden_caja = '';
   if (isset($this->nmgp_cmp_hidden['caja']) && $this->nmgp_cmp_hidden['caja'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['caja']);
       $sStyleHidden_caja = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_caja = 'display: none;';
   $sStyleReadInp_caja = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['caja']) && $this->nmgp_cmp_readonly['caja'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['caja']);
       $sStyleReadLab_caja = '';
       $sStyleReadInp_caja = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['caja']) && $this->nmgp_cmp_hidden['caja'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="caja" value="<?php echo $this->form_encode_input($this->caja) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_caja_line" id="hidden_field_data_caja" style="<?php echo $sStyleHidden_caja; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_caja_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_caja_label" style=""><span id="id_label_caja"><?php echo $this->nm_new_label['caja']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["caja"]) &&  $this->nmgp_cmp_readonly["caja"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $nm_comando = "SELECT id, razon_social  FROM entidad_nomina  WHERE tipo_entidad=3 ORDER BY razon_social";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'][] = $rs->fields[0];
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
   $caja_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->caja_1))
          {
              foreach ($this->caja_1 as $tmp_caja)
              {
                  if (trim($tmp_caja) === trim($cadaselect[1])) { $caja_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->caja) === trim($cadaselect[1])) { $caja_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="caja" value="<?php echo $this->form_encode_input($caja) . "\">" . $caja_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_caja();
   $x = 0 ; 
   $caja_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->caja_1))
          {
              foreach ($this->caja_1 as $tmp_caja)
              {
                  if (trim($tmp_caja) === trim($cadaselect[1])) { $caja_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->caja) === trim($cadaselect[1])) { $caja_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($caja_look))
          {
              $caja_look = $this->caja;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_caja\" class=\"css_caja_line\" style=\"" .  $sStyleReadLab_caja . "\">" . $this->form_format_readonly("caja", $this->form_encode_input($caja_look)) . "</span><span id=\"id_read_off_caja\" class=\"css_read_off_caja" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_caja . "\">";
   echo " <span id=\"idAjaxSelect_caja\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_caja_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_caja\" name=\"caja\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_caja'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->caja) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->caja)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_caja_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_caja_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
    if (!isset($this->nm_new_label['fechacaja']))
    {
        $this->nm_new_label['fechacaja'] = "F. Ingreso Caja de Compensación";
    }
?>
<?php
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $fechacaja = $this->fechacaja;
   $sStyleHidden_fechacaja = '';
   if (isset($this->nmgp_cmp_hidden['fechacaja']) && $this->nmgp_cmp_hidden['fechacaja'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['fechacaja']);
       $sStyleHidden_fechacaja = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_fechacaja = 'display: none;';
   $sStyleReadInp_fechacaja = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['fechacaja']) && $this->nmgp_cmp_readonly['fechacaja'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['fechacaja']);
       $sStyleReadLab_fechacaja = '';
       $sStyleReadInp_fechacaja = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['fechacaja']) && $this->nmgp_cmp_hidden['fechacaja'] == 'off') { $sc_hidden_yes++;  ?>
<input type="hidden" name="fechacaja" value="<?php echo $this->form_encode_input($fechacaja) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_fechacaja_line" id="hidden_field_data_fechacaja" style="<?php echo $sStyleHidden_fechacaja; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_fechacaja_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_fechacaja_label" style=""><span id="id_label_fechacaja"><?php echo $this->nm_new_label['fechacaja']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["fechacaja"]) &&  $this->nmgp_cmp_readonly["fechacaja"] == "on") { 

 ?>
<input type="hidden" name="fechacaja" value="<?php echo $this->form_encode_input($fechacaja) . "\">" . $fechacaja . ""; ?>
<?php } else { ?>
<span id="id_read_on_fechacaja" class="sc-ui-readonly-fechacaja css_fechacaja_line" style="<?php echo $sStyleReadLab_fechacaja; ?>"><?php echo $this->form_format_readonly("fechacaja", $this->form_encode_input($fechacaja)); ?></span><span id="id_read_off_fechacaja" class="css_read_off_fechacaja<?php echo $this->classes_100perc_fields['span_input'] ?>" style="white-space: nowrap;<?php echo $sStyleReadInp_fechacaja; ?>"><?php
$tmp_form_data = $this->field_config['fechacaja']['date_format'];
$tmp_form_data = str_replace('yyyy', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('aaaa', $this->Ini->Nm_lang['lang_srch_year'], $tmp_form_data);
$tmp_form_data = str_replace('dd'  , $this->Ini->Nm_lang['lang_srch_days'], $tmp_form_data);
$tmp_form_data = str_replace('mm'  , $this->Ini->Nm_lang['lang_srch_mnth'], $tmp_form_data);
$tmp_form_data = str_replace('hh'  , $this->Ini->Nm_lang['lang_srch_time'], $tmp_form_data);
$tmp_form_data = str_replace('ii'  , $this->Ini->Nm_lang['lang_srch_mint'], $tmp_form_data);
$tmp_form_data = str_replace('ss'  , $this->Ini->Nm_lang['lang_srch_scnd'], $tmp_form_data);
$tmp_form_data = str_replace(';'   , ' '                                       , $tmp_form_data);
?>
<?php
$miniCalendarButton = $this->jqueryButtonText('calendar');
if ('scButton_' == substr($miniCalendarButton[1], 0, 9)) {
    $miniCalendarButton[1] = substr($miniCalendarButton[1], 9);
}
?>
<span class='trigger-picker-<?php echo $miniCalendarButton[1]; ?>' style='display: inherit; width: 100%'>

 <input class="sc-js-input scFormObjectOdd css_fechacaja_obj<?php echo $this->classes_100perc_fields['input'] ?>" style="" id="id_sc_field_fechacaja" type=text name="fechacaja" value="<?php echo $this->form_encode_input($fechacaja) ?>"
 <?php if ($this->classes_100perc_fields['keep_field_size']) { echo "size=10"; } ?> alt="{datatype: 'date', dateSep: '<?php echo $this->field_config['fechacaja']['date_sep']; ?>', dateFormat: '<?php echo $this->field_config['fechacaja']['date_format']; ?>', enterTab: true, enterSubmit: false, autoTab: false, selectOnFocus: true, watermark: '', watermarkClass: 'scFormObjectOddWm', maskChars: '(){}[].,;:-+/ '}" ></span>
&nbsp;<span class="scFormDataHelpOdd"><?php echo $tmp_form_data; ?></span></span><?php } ?>
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_fechacaja_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_fechacaja_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['act_decreto_2090']))
   {
       $this->nm_new_label['act_decreto_2090'] = "Act Decreto 2090";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $act_decreto_2090 = $this->act_decreto_2090;
   $sStyleHidden_act_decreto_2090 = '';
   if (isset($this->nmgp_cmp_hidden['act_decreto_2090']) && $this->nmgp_cmp_hidden['act_decreto_2090'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['act_decreto_2090']);
       $sStyleHidden_act_decreto_2090 = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_act_decreto_2090 = 'display: none;';
   $sStyleReadInp_act_decreto_2090 = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['act_decreto_2090']) && $this->nmgp_cmp_readonly['act_decreto_2090'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['act_decreto_2090']);
       $sStyleReadLab_act_decreto_2090 = '';
       $sStyleReadInp_act_decreto_2090 = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['act_decreto_2090']) && $this->nmgp_cmp_hidden['act_decreto_2090'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="act_decreto_2090" value="<?php echo $this->form_encode_input($this->act_decreto_2090) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_act_decreto_2090_line" id="hidden_field_data_act_decreto_2090" style="<?php echo $sStyleHidden_act_decreto_2090; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_act_decreto_2090_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_act_decreto_2090_label" style=""><span id="id_label_act_decreto_2090"><?php echo $this->nm_new_label['act_decreto_2090']; ?></span></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["act_decreto_2090"]) &&  $this->nmgp_cmp_readonly["act_decreto_2090"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id, actividad  FROM rh_act_decreto_2090_2003  ORDER BY actividad";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'][] = $rs->fields[0];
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
   $act_decreto_2090_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->act_decreto_2090_1))
          {
              foreach ($this->act_decreto_2090_1 as $tmp_act_decreto_2090)
              {
                  if (trim($tmp_act_decreto_2090) === trim($cadaselect[1])) { $act_decreto_2090_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->act_decreto_2090) === trim($cadaselect[1])) { $act_decreto_2090_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="act_decreto_2090" value="<?php echo $this->form_encode_input($act_decreto_2090) . "\">" . $act_decreto_2090_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_act_decreto_2090();
   $x = 0 ; 
   $act_decreto_2090_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->act_decreto_2090_1))
          {
              foreach ($this->act_decreto_2090_1 as $tmp_act_decreto_2090)
              {
                  if (trim($tmp_act_decreto_2090) === trim($cadaselect[1])) { $act_decreto_2090_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->act_decreto_2090) === trim($cadaselect[1])) { $act_decreto_2090_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($act_decreto_2090_look))
          {
              $act_decreto_2090_look = $this->act_decreto_2090;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_act_decreto_2090\" class=\"css_act_decreto_2090_line\" style=\"" .  $sStyleReadLab_act_decreto_2090 . "\">" . $this->form_format_readonly("act_decreto_2090", $this->form_encode_input($act_decreto_2090_look)) . "</span><span id=\"id_read_off_act_decreto_2090\" class=\"css_read_off_act_decreto_2090" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_act_decreto_2090 . "\">";
   echo " <span id=\"idAjaxSelect_act_decreto_2090\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_act_decreto_2090_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_act_decreto_2090\" name=\"act_decreto_2090\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_act_decreto_2090'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->act_decreto_2090) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->act_decreto_2090)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_act_decreto_2090_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_act_decreto_2090_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 
<?php if ($sc_hidden_no > 0) { echo "<tr>"; }; 
      $sc_hidden_yes = 0; $sc_hidden_no = 0; ?>


   <?php
   if (!isset($this->nm_new_label['riesgo']))
   {
       $this->nm_new_label['riesgo'] = "Clase Riesgo";
   }
   $nm_cor_fun_cel  = ($nm_cor_fun_cel  == $this->Ini->cor_grid_impar ? $this->Ini->cor_grid_par : $this->Ini->cor_grid_impar);
   $nm_img_fun_cel  = ($nm_img_fun_cel  == $this->Ini->img_fun_imp    ? $this->Ini->img_fun_par  : $this->Ini->img_fun_imp);
   $riesgo = $this->riesgo;
   $sStyleHidden_riesgo = '';
   if (isset($this->nmgp_cmp_hidden['riesgo']) && $this->nmgp_cmp_hidden['riesgo'] == 'off')
   {
       unset($this->nmgp_cmp_hidden['riesgo']);
       $sStyleHidden_riesgo = 'display: none;';
   }
   $bTestReadOnly = true;
   $sStyleReadLab_riesgo = 'display: none;';
   $sStyleReadInp_riesgo = '';
   if (/*$this->nmgp_opcao != "novo" && */isset($this->nmgp_cmp_readonly['riesgo']) && $this->nmgp_cmp_readonly['riesgo'] == 'on')
   {
       $bTestReadOnly = false;
       unset($this->nmgp_cmp_readonly['riesgo']);
       $sStyleReadLab_riesgo = '';
       $sStyleReadInp_riesgo = 'display: none;';
   }
?>
<?php if (isset($this->nmgp_cmp_hidden['riesgo']) && $this->nmgp_cmp_hidden['riesgo'] == 'off') { $sc_hidden_yes++; ?>
<input type=hidden name="riesgo" value="<?php echo $this->form_encode_input($this->riesgo) . "\">"; ?>
<?php } else { $sc_hidden_no++; ?>

    <TD class="scFormDataOdd css_riesgo_line" id="hidden_field_data_riesgo" style="<?php echo $sStyleHidden_riesgo; ?>vertical-align: top;"> <table style="border-width: 0px; border-collapse: collapse; width: 100%"><tr><td  class="scFormDataFontOdd css_riesgo_line" style="vertical-align: top;padding: 0px"><span class="scFormLabelOddFormat css_riesgo_label" style=""><span id="id_label_riesgo"><?php echo $this->nm_new_label['riesgo']; ?></span><?php if (!isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['riesgo']) || $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['php_cmp_required']['riesgo'] == "on") { ?> <span class="scFormRequiredOdd">*</span> <?php }?></span><br>
<?php if ($bTestReadOnly && $this->nmgp_opcao != "novo" && isset($this->nmgp_cmp_readonly["riesgo"]) &&  $this->nmgp_cmp_readonly["riesgo"] == "on") { 
 
$nmgp_def_dados = "" ; 
if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo']))
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo']); 
}
else
{
    $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'] = array(); 
}
   if (in_array(strtolower($this->Ini->nm_tpbanco), $this->Ini->nm_bases_ibase))
   { 
       $GLOBALS["NM_ERRO_IBASE"] = 1;  
   } 
   $nm_nao_carga = false;
   $nmgp_def_dados = "" ; 
   if (isset($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo']))
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'] = array_unique($_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo']); 
   }
   else
   {
       $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'] = array(); 
    }

   $old_value_pais = $this->pais;
   $old_value_fnacimiento = $this->fnacimiento;
   $old_value_lugarnac = $this->lugarnac;
   $old_value_fecha_ing = $this->fecha_ing;
   $old_value_fechafin = $this->fechafin;
   $old_value_salario = $this->salario;
   $old_value_immediate_boss = $this->immediate_boss;
   $old_value_operador_pila = $this->operador_pila;
   $old_value_fechaeps = $this->fechaeps;
   $old_value_fechaarl = $this->fechaarl;
   $old_value_fechapen = $this->fechapen;
   $old_value_fechafondocesa = $this->fechafondocesa;
   $old_value_fechacaja = $this->fechacaja;
   $old_value_personas_acargo = $this->personas_acargo;
   $old_value_num_hijos = $this->num_hijos;
   $old_value_fexpcarnet = $this->fexpcarnet;
   $old_value_fvencecarnet = $this->fvencecarnet;
   $this->nm_tira_formatacao();
   $this->nm_converte_datas(false);


   $unformatted_value_pais = $this->pais;
   $unformatted_value_fnacimiento = $this->fnacimiento;
   $unformatted_value_lugarnac = $this->lugarnac;
   $unformatted_value_fecha_ing = $this->fecha_ing;
   $unformatted_value_fechafin = $this->fechafin;
   $unformatted_value_salario = $this->salario;
   $unformatted_value_immediate_boss = $this->immediate_boss;
   $unformatted_value_operador_pila = $this->operador_pila;
   $unformatted_value_fechaeps = $this->fechaeps;
   $unformatted_value_fechaarl = $this->fechaarl;
   $unformatted_value_fechapen = $this->fechapen;
   $unformatted_value_fechafondocesa = $this->fechafondocesa;
   $unformatted_value_fechacaja = $this->fechacaja;
   $unformatted_value_personas_acargo = $this->personas_acargo;
   $unformatted_value_num_hijos = $this->num_hijos;
   $unformatted_value_fexpcarnet = $this->fexpcarnet;
   $unformatted_value_fvencecarnet = $this->fvencecarnet;

   $pago_auxilio_val_str = "";
   if (!empty($this->pago_auxilio))
   {
       if (is_array($this->pago_auxilio))
       {
           $Tmp_array = $this->pago_auxilio;
       }
       else
       {
           $Tmp_array = explode(";", $this->pago_auxilio);
       }
       $pago_auxilio_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $pago_auxilio_val_str)
          {
             $pago_auxilio_val_str .= ", ";
          }
          $pago_auxilio_val_str .= $Tmp_val_cmp;
       }
   }
   $prima_minimo_val_str = "";
   if (!empty($this->prima_minimo))
   {
       if (is_array($this->prima_minimo))
       {
           $Tmp_array = $this->prima_minimo;
       }
       else
       {
           $Tmp_array = explode(";", $this->prima_minimo);
       }
       $prima_minimo_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $prima_minimo_val_str)
          {
             $prima_minimo_val_str .= ", ";
          }
          $prima_minimo_val_str .= $Tmp_val_cmp;
       }
   }
   $aprobar_sol_empleado_val_str = "";
   if (!empty($this->aprobar_sol_empleado))
   {
       if (is_array($this->aprobar_sol_empleado))
       {
           $Tmp_array = $this->aprobar_sol_empleado;
       }
       else
       {
           $Tmp_array = explode(";", $this->aprobar_sol_empleado);
       }
       $aprobar_sol_empleado_val_str = "";
       foreach ($Tmp_array as $Tmp_val_cmp)
       {
          if ("" != $aprobar_sol_empleado_val_str)
          {
             $aprobar_sol_empleado_val_str .= ", ";
          }
          $aprobar_sol_empleado_val_str .= $Tmp_val_cmp;
       }
   }
   $nm_comando = "SELECT id_clasearp, clase  FROM rh_clasearp  ORDER BY clase";

   $this->pais = $old_value_pais;
   $this->fnacimiento = $old_value_fnacimiento;
   $this->lugarnac = $old_value_lugarnac;
   $this->fecha_ing = $old_value_fecha_ing;
   $this->fechafin = $old_value_fechafin;
   $this->salario = $old_value_salario;
   $this->immediate_boss = $old_value_immediate_boss;
   $this->operador_pila = $old_value_operador_pila;
   $this->fechaeps = $old_value_fechaeps;
   $this->fechaarl = $old_value_fechaarl;
   $this->fechapen = $old_value_fechapen;
   $this->fechafondocesa = $old_value_fechafondocesa;
   $this->fechacaja = $old_value_fechacaja;
   $this->personas_acargo = $old_value_personas_acargo;
   $this->num_hijos = $old_value_num_hijos;
   $this->fexpcarnet = $old_value_fexpcarnet;
   $this->fvencecarnet = $old_value_fvencecarnet;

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
              $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'][] = $rs->fields[0];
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
   $riesgo_look = ""; 
   $todox = str_replace("?#?@?#?", "?#?@ ?#?", trim($nmgp_def_dados)) ; 
   $todo  = explode("?@?", $todox) ; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->riesgo_1))
          {
              foreach ($this->riesgo_1 as $tmp_riesgo)
              {
                  if (trim($tmp_riesgo) === trim($cadaselect[1])) { $riesgo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->riesgo) === trim($cadaselect[1])) { $riesgo_look .= $cadaselect[0]; } 
          $x++; 
   }

?>
<input type="hidden" name="riesgo" value="<?php echo $this->form_encode_input($riesgo) . "\">" . $riesgo_look . ""; ?>
<?php } else { ?>
<?php
   $todo = $this->Form_lookup_riesgo();
   $x = 0 ; 
   $riesgo_look = ""; 
   while (!empty($todo[$x])) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          if (isset($this->Embutida_ronly) && $this->Embutida_ronly && isset($this->riesgo_1))
          {
              foreach ($this->riesgo_1 as $tmp_riesgo)
              {
                  if (trim($tmp_riesgo) === trim($cadaselect[1])) { $riesgo_look .= $cadaselect[0] . '__SC_BREAK_LINE__'; }
              }
          }
          elseif (trim($this->riesgo) === trim($cadaselect[1])) { $riesgo_look .= $cadaselect[0]; } 
          $x++; 
   }
          if (empty($riesgo_look))
          {
              $riesgo_look = $this->riesgo;
          }
   $x = 0; 
   echo "<span id=\"id_read_on_riesgo\" class=\"css_riesgo_line\" style=\"" .  $sStyleReadLab_riesgo . "\">" . $this->form_format_readonly("riesgo", $this->form_encode_input($riesgo_look)) . "</span><span id=\"id_read_off_riesgo\" class=\"css_read_off_riesgo" . $this->classes_100perc_fields['span_input'] . "\" style=\"white-space: nowrap; " . $sStyleReadInp_riesgo . "\">";
   echo " <span id=\"idAjaxSelect_riesgo\" class=\"" . $this->classes_100perc_fields['span_select'] . "\"><select class=\"sc-js-input scFormObjectOdd css_riesgo_obj" . $this->classes_100perc_fields['input'] . "\" style=\"\" id=\"id_sc_field_riesgo\" name=\"riesgo\" size=\"1\" alt=\"{type: 'select', enterTab: true}\">" ; 
   echo "\r" ; 
   $_SESSION['sc_session'][$this->Ini->sc_page]['form_empleados_mob']['Lookup_riesgo'][] = ''; 
   echo "  <option value=\"\">" . str_replace("<", "&lt;"," ") . "</option>" ; 
   while (!empty($todo[$x]) && !$nm_nao_carga) 
   {
          $cadaselect = explode("?#?", $todo[$x]) ; 
          if ($cadaselect[1] == "@ ") {$cadaselect[1]= trim($cadaselect[1]); } ; 
          echo "  <option value=\"$cadaselect[1]\"" ; 
          if (trim($this->riesgo) === trim($cadaselect[1])) 
          {
              echo " selected" ; 
          }
          if (strtoupper($cadaselect[2]) == "S") 
          {
              if (empty($this->riesgo)) 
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
</td></tr><tr><td style="vertical-align: top; padding: 0"><table class="scFormFieldErrorTable" style="display: none" id="id_error_display_riesgo_frame"><tr><td class="scFormFieldErrorMessage"><span id="id_error_display_riesgo_text"></span></td></tr></table></td></tr></table> </TD>
   <?php }?>





<?php if ($sc_hidden_yes > 0 && $sc_hidden_no > 0) { ?>


    <TD class="scFormDataOdd" colspan="<?php echo $sc_hidden_yes * 1; ?>" >&nbsp;</TD>




<?php } 
?> 






   </tr>
</TABLE></div><!-- bloco_f -->
   </td></tr></table>
   </div>
